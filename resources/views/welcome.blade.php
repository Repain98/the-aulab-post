<x-layout>

    <header class="hero-section hero-base d-flex align-items-center position-relative">
        <div class="container h-100">
            <div class="row h-100 justify-content-center align-items-center text-center">
                <div class="col-12 col-lg-8">
                    <h1 class="hero-title">The Aulab Post</h1>
                    <p class="hero-subtitle mt-4">
                        Tecnologia, sport, politica, intrattenimento e cultura raccontati con stile moderno.
                    </p>
                </div>
            </div>
        </div>
    </header>

    @if(session('message'))
        <div class="container mt-4">
            <div class="alert alert-success text-center">{{ session('message') }}</div>
        </div>
    @endif

    @if (session('alert'))
        <div class="container mt-4">
            <div class="alert alert-danger text-center">{{ session('alert') }}</div>
        </div>
    @endif

    <section class="container s-my-6">

        <h2 class="fs-2 fw-bold mb-4">Ultimi articoli</h2>

        <div class="row g-4">

            @forelse ($articles as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="article-card d-flex flex-column h-100">

                        <img src="{{ Storage::url($article->image) }}" class="article-image w-100 object-fit-cover"
                             alt="{{ $article->title }}">

                        <div class="card-body d-flex flex-column h-100 p-4">

                            @if ($article->category)
                                <div class="mb-3">
                                    <a href="{{ route('articles.byCategory', $article->category) }}"
                                       class="category-badge text-capitalize d-inline-block">{{ $article->category->name }}
                                    </a>
                                </div>
                            @else
                                <p class="small text-muted">Nessuna categoria</p>
                            @endif

                            <h3 class="article-title">{{ $article->title }}</h3>

                            <p class="article-subtitle">{{ $article->subtitle }}</p>

                            <p class="mt-1 mb-5 text-truncate" style="color: var(--text-muted)">
                                @foreach($article->tags as $tag)
                                    <span class="tag-badge">#{{ $tag->name }}</span>
                                @endforeach
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                <div class="article-meta d-flex align-items-center flex-wrap">
                                    <span>{{ ($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                                    <span class="article-meta-sep">•</span>
                                    <a href="{{ route('articles.byUser', $article->user) }}"
                                       class="text-light">{{ $article->user?->name ?? 'Anonimo' }}</a>
                                </div>

                                <a href="{{ route('articles.show', $article) }}" class="btn btn-custom">Leggi</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-secondary text-center fs-5">Nessun articolo ancora pubblicato.</p>
            @endforelse
        </div>
    </section>
</x-layout>
