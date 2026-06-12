<x-layout>

    <header class="hero-section hero-base d-flex align-items-center position-relative">
        <div class="container h-100">
            <div class="row h-100 justify-content-center align-items-center text-center">
                <div class="col-12 col-lg-8">
                    <h1 class="hero-title">The Aulab Post</h1>
                    <p class="hero-subtitle mt-4">
                        Tecnologia, sport, politica, intrattenimento e cultura raccontati con stile moderno.
                    </p>
                </div>
            </div>
        </div>
    </header>

    @if(session('message'))
        <div class="container mt-4">
            <div class="alert alert-success text-center">{{ session('message') }}</div>
        </div>
    @endif

    @if (session('alert'))
        <div class="container mt-4">
            <div class="alert alert-danger text-center">{{ session('alert') }}</div>
        </div>
    @endif

    <section class="container s-my-6">

        <h2 class="fs-2 fw-bold mb-4">Ultimi articoli</h2>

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
