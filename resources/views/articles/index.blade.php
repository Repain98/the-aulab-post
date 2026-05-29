<x-layout>

    <div class="container-fluid small-hero"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('https://images.unsplash.com/photo-1499750310107-5fef28a66643?q=80&w=2070'); background-size: cover; background-position: center;">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Tutti gli articoli</h1>
                <p class="hero-subtitle mx-auto">Esplora tutte le categorie e resta aggiornato.</p>
            </div>
        </div>
    </div>

    <section class="container my-5">

        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="article-card d-flex flex-column h-100">

                        <img
                            src="{{ Storage::url($article->image) }}"
                            class="article-image w-100 object-fit-cover"
                            alt="{{ $article->title }}"
                        >

                        <div class="card-body d-flex flex-column h-100 p-4">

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

                                <p class="article-meta d-flex align-items-center flex-wrap mb-0">
                                    {{ $article->created_at->format('d/m/Y') }}
                                    •
                                    {{ $article->user->name }}
                                </p>

                                <a href="{{ route('articles.show', $article) }}" class="btn btn-custom">
                                    Leggi
                                </a>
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
