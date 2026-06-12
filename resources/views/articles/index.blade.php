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
                    <x-article-card :article="$article"/>
                </div>
            @empty
                <p class="text-secondary text-center fs-5">Nessun articolo ancora pubblicato.</p>
            @endforelse
        </div>
    </section>
</x-layout>
