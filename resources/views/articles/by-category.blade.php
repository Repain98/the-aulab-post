<x-layout>

    @php
        $heroImages = [
            'Tech' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2070',
            'Politica' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?q=80&w=2070',
            'Sport' => 'https://images.unsplash.com/photo-1574680178050-55c6a6a96e0a',
            'Food & Drink' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070',
            'Intrattenimento' => 'https://images.unsplash.com/photo-1603190287605-e6ade32fa852',
            'Economia' => 'https://plus.unsplash.com/premium_photo-1681487769650-a0c3fbaed85a',
        ];

        $heroImage = $heroImages[$category->name] ?? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=2070';
    @endphp

    <div class="container-fluid small-hero"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('{{ $heroImage }}'); background-size: cover; background-position: center;">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1 text-capitalize">{{ $category->name }}</h1>

                <p class="hero-subtitle mx-auto">Scopri tutti gli articoli nella categoria {{ $category->name }}.</p>
            </div>
        </div>
    </div>

    <section class="container my-5">
        <div class="row g-4">

            @forelse ($articles as $article)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="article-card d-flex flex-column h-100">

                        <img src="{{ Storage::url($article->image) }}"
                             class="article-image w-100 object-fit-cover"
                             alt="Immagine dell'articolo: {{ $article->title }}">

                        <div class="card-body d-flex flex-column h-100 p-4">

                            <h3 class="article-title">{{ $article->title }}</h3>

                            <p class="article-subtitle">{{ $article->subtitle }}</p>

                            <div class="mt-auto d-flex justify-content-between align-items-center">

                                <p class="article-meta d-flex align-items-center flex-wrap mb-0">
                                    {{ $article->created_at->format('d/m/Y') }}
                                    •
                                    <a href="{{ route('articles.byUser', $article->user) }}"
                                       class="text-light">{{ $article->user->name }}</a>
                                </p>

                                <a href="{{ route('articles.show', $article) }}" class="btn btn-custom">Leggi</a>
                            </div>
                        </div>
                    </div>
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
