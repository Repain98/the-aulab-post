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

        $heroImage = $heroImages[$article->category->name] ?? $heroImages['Tech'];
    @endphp

    <header class="small-hero article-hero"
            style="background-image:linear-gradient(rgba(15,17,21,0.8), rgba(15,17,21,0.95)), url('{{ $heroImage }}'); background-size: cover; background-position: center;">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-12 col-lg-8">

                    <span class="category-badge text-capitalize mb-4 d-inline-block">
                        {{ $article->category->name }}
                    </span>

                    <h1 class="hero-title fs-1 mb-4">
                        {{ $article->title }}
                    </h1>

                    <p class="hero-subtitle">
                        {{ $article->subtitle }}
                    </p>

                    <div class="article-meta d-flex align-items-center flex-wrap justify-content-center mt-4">

                        <span>
                            {{ $article->created_at->format('d/m/Y') }}
                        </span>

                        <span>
                            • {{ $article->user->name }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">

                <div class="row g-5 align-items-start">

                    <div class="col-12 col-lg-7">
                        <img
                            src="{{ Storage::url($article->image) }}"
                            class="article-show-image"
                            alt="Immagine dell'articolo: {{ $article->title }}"
                        >
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="article-content">
                            <div class="article-text">
                                {{ $article->body }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('articles.index') }}" class="btn btn-custom">
                        <i class="bi bi-arrow-left me-2"></i>Torna agli articoli
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layout>
