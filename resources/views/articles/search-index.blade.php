<x-layout>

    <div
        class="container-fluid small-hero hero-base hero-overlay d-flex align-items-center justify-content-center text-center"
        style="--hero-bg: url('https://images.unsplash.com/photo-1743796055664-3473eedab36e?q=80&w=2070');">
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

    <section class="container page-section">
        @if ($query)
            <div class="row g-4">

                @forelse ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-4">
                        <x-article-card :article="$article"/>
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
