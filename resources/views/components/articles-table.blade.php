<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col" style="width:5%">#</th>
            <th scope="col" style="width:27%">Titolo</th>
            <th scope="col" style="width:22%">Sottotitolo</th>
            <th scope="col" style="width:14%">Tags</th>
            <th scope="col" style="width:14%">Redattore</th>
            <th scope="col" style="width:18%">Azioni</th>
        </tr>
        </thead>

        <tbody>
        @forelse($articles as $article)

            <tr>
                <th scope="row">{{ $article->id }}</th>
                <td class="text-start">{{ $article->title }}</td>
                <td class="text-start">{{ $article->subtitle }}</td>
                <td>
                    @if($article->tags->isNotEmpty())
                        <div style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            @foreach($article->tags as $tag)
                                <span class="tag-badge-sm">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </td>
                <td>{{ $article->user?->name ?? 'Anonimo' }}</td>
                <td>
                    @if(is_null($article->is_accepted))
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-custom btn-sm">Leggi
                            l'articolo
                        </a>
                    @else
                        <form action="{{ route('revisor.undoArticle', $article) }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-custom btn-sm">Riporta in revisione</button>
                        </form>
                    @endif
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="6" class="text-center text-secondary py-4">Nessun articolo presente.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
