<div class="article-card d-flex flex-column h-100">

    <img src="{{ Storage::url($article->image) }}" class="article-image w-100 object-fit-cover"
         alt="{{ $article->title }}">

    <div class="card-body d-flex flex-column h-100">

        @if ($article->category)
            <div class="mb-3 d-flex align-items-center justify-content-between">
                <a href="{{ route('articles.byCategory', $article->category) }}"
                   class="category-badge text-capitalize d-inline-block">{{ $article->category->name }}
                </a>
                <span class="small text-muted-custom">{{ $article->readDuration() }} min lettura</span>
            </div>
        @else
            <p class="small text-muted">Nessuna categoria</p>
        @endif

        <h3 class="article-title">{{ $article->title }}</h3>

        <p class="article-subtitle">{{ $article->subtitle }}</p>

        <p class="mt-1 mb-5 text-truncate text-muted-custom">
            @foreach($article->tags as $tag)
                <span class="tag-badge">#{{ $tag->name }}</span>
            @endforeach
        </p>

        <div class="mt-auto d-flex justify-content-between align-items-center">

            <div class="article-meta d-flex align-items-center flex-wrap">
                <span>{{ ($article->published_at ?? $article->created_at)->format('d/m/Y') }}</span>
                <span class="article-meta-sep">•</span>
                <a href="{{ route('articles.byUser', $article->user) }}"
                   class="text-light">{{ $article->user?->name ?? 'Anonimo' }}</a>
            </div>

            <a href="{{ route('articles.show', $article) }}" class="btn btn-custom">Leggi</a>
        </div>
    </div>
</div>
