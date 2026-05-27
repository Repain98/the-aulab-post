<x-layout>

    <section class="container py-5">

        <div class="mb-5 text-center">

            <h1 class="hero-title fs-1">
                Tutti gli articoli
            </h1>

            <p class="hero-subtitle mx-auto">
                Esplora tutte le categorie e resta aggiornato.
            </p>
        </div>

        <div class="row g-4">
            @foreach ($articles as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="article-card d-flex flex-column h-100">

                        <img
                            src="{{ Storage::url($article->image) }}"
                            class="article-image"
                            alt="{{ $article->title }}"
                        >

                        <div class="card-body d-flex flex-column h-100">

                            <div class="mb-3">
                                <span class="category-badge text-capitalize">
                                    {{ $article->category->name }}
                                </span>
                            </div>

                            <h3 class="article-title">
                                {{ $article->title }}
                            </h3>

                            <p class="article-subtitle">
                                {{ $article->subtitle }}
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                <p class="article-meta mb-0">
                                    {{ $article->created_at->format('d/m/Y') }}
                                    •
                                    {{ $article->user->name }}
                                </p>

                                <a href="#" class="btn btn-custom">
                                    Leggi
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
