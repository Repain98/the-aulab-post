<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col" style="width:6%">#</th>
            <th scope="col" style="width:30%">Titolo</th>
            <th scope="col" style="width:30%">Sottotitolo</th>
            <th scope="col" style="width:16%">Redattore</th>
            <th scope="col" style="width:18%">Azioni</th>
        </tr>
        </thead>

        <tbody>
        @forelse($articles as $article)

            <tr>
                <th scope="row">{{ $article->id }}</th>
                <td>{{ $article->title }}</td>
                <td>{{ $article->subtitle }}</td>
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
                <td colspan="5" class="text-center text-secondary py-4">Nessun articolo presente.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
