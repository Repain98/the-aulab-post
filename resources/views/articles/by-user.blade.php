<x-layout>

    <div
        class="container-fluid small-hero hero-base hero-overlay d-flex align-items-center justify-content-center text-center"
        style="--hero-bg: url('https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=2070');">
        <div class="row justify-content-center">
            <div class="col-12">

                <h1 class="display-1">{{ $user->name }}</h1>

                <p class="hero-subtitle mx-auto">Tutti gli articoli scritti da {{ $user->name }}.</p>
            </div>
        </div>
    </div>

    <section class="container page-section">
        <div class="row g-4">

            @forelse ($articles as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <x-article-card :article="$article"/>
                </div>
            @empty
                <p class="text-secondary text-center fs-5">Nessun articolo scritto da questo redattore.</p>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('articles.index') }}" class="btn btn-custom">
                <i class="bi bi-arrow-left me-2"></i>Torna agli articoli
            </a>
        </div>
    </section>
</x-layout>
