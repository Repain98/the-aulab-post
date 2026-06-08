<x-layout>

    <div class="container-fluid small-hero d-flex align-items-center justify-content-center text-center"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('https://images.unsplash.com/photo-1743796055664-3473eedab36e?q=80&w=2070'); background-size: cover; background-position: center;">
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

    <section class="container" style="margin-top: 128px !important; margin-bottom: 110px !important;">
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
                                @else
                                    <p class="small text-muted">Nessuna categoria</p>
                                @endif

                                <h3 class="article-title">{{ $article->title }}</h3>

                                <p class="article-subtitle">{{ $article->subtitle }}</p>

                                <p class="my-0">
                                    @foreach($article->tags as $tag)
                                        <span class="tag-badge">#{{ $tag->name }}</span>
                                    @endforeach
                                </p>

                                <div class="mt-auto d-flex justify-content-between align-items-center">

                                    <p class="article-meta d-flex align-items-center flex-wrap mb-0">
                                        <span>{{ ($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                                        <span class="article-meta-sep">•</span>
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
                        <i class="bi bi-search d-block mb-5 icon-primary fs-1"></i>
                        <p class="text-light fs-5 mt-3">Nessun articolo trovato per "{{ $query }}".</p>
                        <p class="text-secondary">Prova con altri termini.</p>
                    </div>
                @endforelse
            </div>
        @endif
    </section>
</x-layout>
