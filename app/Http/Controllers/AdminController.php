<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $adminRequests = User::where('is_admin', null)->get();
        $revisorRequests = User::where('is_revisor', null)->get();
        $writerRequests = User::where('is_writer', null)->get();
        $categories = Category::withCount('articles')->get();
        $tags = Tag::withCount('articles')->get();

        return view('admin.dashboard', compact('adminRequests', 'revisorRequests', 'writerRequests', 'categories', 'tags'));
    }

    public function setAdmin(User $user)
    {
        $user->is_admin = true;
        $user->save();

        return redirect(route('admin.dashboard'))->with('message', "Hai reso $user->name amministratore");
    }

    public function setRevisor(User $user)
    {
        $user->is_revisor = true;
        $user->save();

        return redirect(route('admin.dashboard'))->with('message', "Hai reso $user->name revisore");

    }

    public function setWriter(User $user)
    {
        $user->is_writer = true;
        $user->save();

        return redirect(route('admin.dashboard'))->with('message', "Hai reso $user->name redattore");

    }

    public function editTag(Request $request, Tag $tag)
    {
        $request->validate(['name' => 'required|unique:tags']);
        $tag->update(['name' => $request->name]);

        return redirect()->back()->with('message', 'Tag aggiornato correttamente');
    }

    public function deleteTag(Tag $tag)
    {
        $tag->articles()->detach();
        $tag->delete();

        return redirect()->back()->with('message', 'Tag eliminato correttamente');
    }

    public function editCategory(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|unique:categories',]);
        $category->update(['name' => $request->name,]);

        return redirect()->back()->with('message', 'Categoria aggiornata correttamente');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();

        return redirect()->back()->with('message', 'Categoria eliminata correttamente');
    }

    public function storeCategory(Request $request)
    {
        $request->validate(['name' => 'required|unique:categories']);
        Category::create(['name' => $request->name]);

        return redirect()->back()->with('message', 'Categoria inserita correttamente');
    }
}
