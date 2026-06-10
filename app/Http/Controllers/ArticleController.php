<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('auth', except: ['index', 'show', 'byCategory', 'byUser', 'articleSearch']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::where('is_accepted', true)->orderBy('published_at', 'desc')->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Mostra gli articoli filtrati per categoria.
     */
    public function byCategory(Category $category)
    {
        $articles = $category->articles()->where('is_accepted', true)->orderBy('published_at', 'desc')->get();

        return view('articles.by-category', compact('category', 'articles'));
    }

    /**
     * Mostra gli articoli filtrati per redattore.
     */
    public function byUser(User $user)
    {
        $articles = $user->articles()->where('is_accepted', true)->orderBy('published_at', 'desc')->get();

        return view('articles.by-user', compact('user', 'articles'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        if (Auth::user()->id == $article->user_id) {
            return view('articles.edit', compact('article'));
        }

        return redirect()->route('homepage')->with('alert', 'Accesso non consentito');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        if (Auth::user()->id !== $article->user_id) {
            return redirect()->route('homepage')->with('alert', 'Accesso non consentito');
        }

        $request->validate([
            'title' => 'required|min:5|unique:articles,title,' . $article->id,
            'subtitle' => 'required|min:5',
            'body' => 'required|min:10',
            'image' => 'image|mimes:jpeg,png,webp|max:2048',
            'category' => 'required',
            'tags' => 'nullable|string|max:255',
        ]);

        $article->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'body' => $request->body,
            'category_id' => $request->category,
            'is_accepted' => null,
            'published_at' => null,
            'slug' => Str::slug($request->title),
        ]);

        if ($request->image) {
            Storage::disk('public')->delete($article->image);
            $article->update([
                'image' => $request->file('image')->store('images', 'public'),
            ]);
        }

        $tags = explode(',', $request->tags);

        foreach ($tags as $i => $tag) {
            $tags[$i] = trim($tag);
        }

        $newTags = [];

        foreach ($tags as $tag) {
            $newTag = Tag::updateOrCreate(['name' => strtolower($tag)]);
            $newTags[] = $newTag->id;
        }

        $article->tags()->sync($newTags);

        return redirect(route('writer.dashboard'))->with('message', 'Articolo modificato con successo');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:articles|min:5',
            'subtitle' => 'required|min:5',
            'body' => 'required|min:10',
            'image' => 'required|image|mimes:jpeg,png,webp|max:2048',
            'category' => 'required',
            'tags' => 'nullable|string|max:255',
        ]);

        $article = Article::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'body' => $request->body,
            'image' => $request->file('image')->store('images', 'public'),
            'category_id' => $request->category,
            'user_id' => Auth::user()->id,
            'slug' => Str::slug($request->title),
        ]);

        if ($request->filled('tags')) {
            $tagNames = array_filter(array_map('trim', explode(',', $request->tags)));

            foreach ($tagNames as $name) {
                $tag = Tag::firstOrCreate(['name' => strtolower($name)]);
                $article->tags()->syncWithoutDetaching($tag);
            }
        }

        return redirect(route('homepage'))->with('message', 'Articolo creato con successo');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('articles.create', compact('categories'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        if (Auth::user()->id !== $article->user_id) {
            return redirect()->route('homepage')->with('alert', 'Accesso non consentito');
        }

        $article->tags()->detach();

        Storage::disk('public')->delete($article->image);

        $article->delete();

        return redirect()->back()->with('message', 'Articolo eliminato con successo');
    }

    public function articleSearch(Request $request)
    {
        $query = $request->input('q');

        $articles = blank($query)
            ? collect()
            : Article::search($query)->where('is_accepted', true)->orderBy('published_at', 'desc')->get();

        return view('articles.search-index', compact('articles', 'query'));
    }
}
