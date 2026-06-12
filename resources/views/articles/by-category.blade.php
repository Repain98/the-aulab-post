<x-layout>

    @php $heroImage = $heroImages[$category->name] ?? $heroImages['Tech']; @endphp

    <div
        class="container-fluid small-hero hero-base hero-overlay d-flex align-items-center justify-content-center text-center"
        style="--hero-bg: url('{{ $heroImage }}');">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1 text-capitalize">{{ $category->name }}</h1>

                <p class="hero-subtitle mx-auto">Scopri tutti gli articoli nella categoria {{ $category->name }}.</p>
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
                <p class="text-secondary text-center fs-5">Nessun articolo in questa categoria.</p>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('articles.index') }}" class="btn btn-custom">
                <i class="bi bi-arrow-left me-2"></i>Torna agli articoli
            </a>
        </div>
    </section>
</x-layout>
