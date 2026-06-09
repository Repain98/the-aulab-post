<x-layout>

    <x-slot:metadata>
        @if ($article->tags->isNotEmpty())
            <meta name="keywords" content="{{ $article->tags->pluck('name')->implode(', ') }}">
        @endif
    </x-slot:metadata>

    @php $heroImage = $heroImages[$article->category?->name] ?? $heroImages['Tech']; @endphp

    <header class="small-hero hero-base d-flex align-items-center justify-content-center text-center"
            style="background-image:linear-gradient(rgba(15,17,21,0.8), rgba(15,17,21,0.95)), url('{{ $heroImage }}');">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12 col-lg-8">

                    @if ($article->category)
                        <a href="{{ route('articles.byCategory', $article->category) }}"
                           class="category-badge text-capitalize mb-4 d-inline-block">
                            {{ $article->category->name }}
                        </a>

                        <h1 class="hero-title fs-1 mb-4">{{ $article->title }}</h1>

                        <p class="hero-subtitle">{{ $article->subtitle }}</p>

                    @else
                        <p class="small text-muted">Nessuna categoria</p>
                    @endif

                    <div class="article-meta d-flex align-items-center flex-wrap justify-content-center mt-4">
                        <span>{{ ($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                        <span class="article-meta-sep">•</span>
                        <a href="{{ route('articles.byUser', $article->user) }}"
                           class="text-light">{{ $article->user?->name ?? 'Anonimo' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="container page-section">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="row g-5 align-items-start">

                    <div class="col-12 col-lg-7">
                        <img src="{{ Storage::url($article->image) }}" class="article-show-image"
                             alt="Immagine dell'articolo: {{ $article->title }}">
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="article-content">
                            <div class="article-text">{{ $article->body }}</div>

                            @if ($article->tags->isNotEmpty())
                                <div class="mt-4 pt-3 border-top border-secondary">
                                    @foreach($article->tags as $tag)
                                        <span class="tag-badge">#{{ $tag->name }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                @if (Auth::user() && Auth::user()->is_revisor)
                    <div class="d-flex justify-content-center gap-4 mt-5">
                        @if (is_null($article->is_accepted))
                            <form action="{{ route('revisor.acceptArticle', $article) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-accept"><i class="bi bi-check-circle me-2"></i>Accetta
                                </button>
                            </form>

                            <form action="{{ route('revisor.rejectArticle', $article) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-reject"><i class="bi bi-x-circle me-2"></i>Rifiuta
                                </button>
                            </form>
                        @else
                            <form action="{{ route('revisor.undoArticle', $article) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-outline-light fw-semibold"><i
                                        class="bi bi-arrow-counterclockwise me-2"></i>Riporta in revisione
                                </button>
                            </form>
                        @endif
                    </div>
                @endif

                <div class="text-center mt-section">
                    <a href="{{ route('articles.index') }}" class="btn btn-custom">
                        <i class="bi bi-arrow-left me-2"></i>Torna agli articoli
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
