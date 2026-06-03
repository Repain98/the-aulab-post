<x-layout>

    <div class="container-fluid small-hero d-flex align-items-center justify-content-center text-center"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('https://images.unsplash.com/photo-1457369804613-52c61a468e7d?q=80&w=2070'); background-size: cover; background-position: center;">
        <div class="row justify-content-center">
            <div class="col-12">

                <h1 class="display-1">Ricerca</h1>

                <p class="hero-subtitle mx-auto">
                    @if ($query)
                        Risultati per "{{ $query }}"
                    @else
                        Cosa stai cercando?
                    @endif
                </p>
            </div>
        </div>
    </div>

    <section class="container my-6">
        @if ($query)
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
                                @endif

                                <h3 class="article-title">{{ $article->title }}</h3>

                                <p class="article-subtitle">{{ $article->subtitle }}</p>

                                <div class="mt-auto d-flex justify-content-between align-items-center">

                                    <p class="article-meta d-flex align-items-center flex-wrap mb-0">
                                        {{ $article->created_at->format('d/m/Y') }}
                                        •
                                        <a href="{{ route('articles.byUser', $article->user) }}"
                                           class="text-light">{{ $article->user?->name ?? 'Anonimo' }}</a>
                                    </p>

                                    <a href="{{ route('articles.show', $article) }}" class="btn btn-custom">Leggi</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bi bi-search text-secondary d-block" style="font-size: 3rem;"></i>
                        <p class="text-secondary fs-5 mt-3">Nessun articolo trovato per "{{ $query }}".</p>
                        <p class="text-muted small">Prova con altri termini.</p>
                    </div>
                @endforelse
            </div>
        @endif

        <div class="text-center mt-5">
            <form action="{{ route('articles.search') }}" method="GET" class="d-flex justify-content-center">
                <div class="search-wrapper" style="width: 100%; max-width: 400px;">
                    <i class="bi bi-search search-icon"></i>
                    <input class="form-control nav-search-input w-100" type="search" name="q"
                           value="{{ $query }}" placeholder="Cerca articoli..." aria-label="Cerca">
                </div>
                <button class="btn btn-custom ms-2" type="submit">Cerca</button>
            </form>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('articles.index') }}" class="btn btn-custom">
                <i class="bi bi-arrow-left me-2"></i>Tutti gli articoli
            </a>
        </div>
    </section>
</x-layout>
