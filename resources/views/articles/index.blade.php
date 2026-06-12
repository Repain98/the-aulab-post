<x-layout>

    <div
        class="container-fluid small-hero hero-base hero-overlay d-flex align-items-center justify-content-center text-center"
        style="--hero-bg: url('https://images.unsplash.com/photo-1457369804613-52c61a468e7d?q=80&w=2070');">
        <div class="row justify-content-center">
            <div class="col-12">

                <h1 class="display-1">Tutti gli articoli</h1>

                <p class="hero-subtitle mx-auto">Esplora tutte le categorie e resta aggiornato.</p>
            </div>
        </div>
    </div>

    <section class="container page-section">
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
