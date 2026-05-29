<x-layout>

    <header class="hero-section">
        <div class="container h-100">
            <div class="row h-100 justify-content-center align-items-center text-center">
                <div class="col-12 col-lg-8">

                    <h1 class="hero-title">
                        The Aulab Post
                    </h1>

                    <p class="hero-subtitle mt-4">
                        Tecnologia, sport, politica, intrattenimento e cultura
                        raccontati con stile moderno.
                    </p>
                </div>
            </div>
        </div>
    </header>

    @if(session('message'))
        <div class="container mt-4">
            <div class="alert alert-success">
                {{ session('message') }}
            </div>
        </div>
    @endif

    <section class="container my-5">

        <h2 class="fs-2 fw-bold mb-4">
            Ultimi articoli
        </h2>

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
