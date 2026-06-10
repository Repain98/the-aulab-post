<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col" style="width:5%">#</th>
            <th scope="col" style="width:22%">Titolo</th>
            <th scope="col" style="width:18%">Sottotitolo</th>
            <th scope="col" style="width:12%">Categoria</th>
            <th scope="col" style="width:12%">Tags</th>
            <th scope="col" style="width:11%">Inserito il</th>
            <th scope="col" style="width:18%">Azioni</th>
        </tr>
        </thead>

        <tbody>
        @foreach($articles as $article)
            <tr>
                <th scope="row">{{ $article->id }}</th>
                <td>{{ $article->title }}</td>
                <td>{{ $article->subtitle }}</td>
                <td>{{ $article->category?->name }}</td>
                <td>
                    @if($article->tags->isNotEmpty())
                        <div class="line-clamp-2">
                            @foreach($article->tags as $tag)
                                <span class="tag-badge-sm">#{{ $tag->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </td>
                <td>{{ $article->created_at->format('d/m/y') }}</td>
                <td>
                    <div class="d-flex flex-column align-items-center" style="width: fit-content; margin: 0 auto;">
                        <a href="{{ route('articles.show', $article) }}"
                           class="btn btn-custom btn-sm d-flex align-items-center justify-content-center mb-3"
                           style="width: 65%;">Leggi</a>
                        <div class="d-flex" style="width: 100%;">
                            <a href="{{ route('articles.edit', $article) }}"
                               class="btn btn-outline-light btn-sm fw-semibold d-inline-flex align-items-center justify-content-center"
                               style="width: 45%; padding: 0.4rem 0.9rem;">Modifica</a>
                            <span style="width: 10%;"></span>
                            <form action="{{ route('articles.destroy', $article) }}" method="post" class="m-0"
                                  style="width: 45%;">

                                @csrf
                                @method('delete')
                                <button type="submit"
                                        class="btn btn-reject btn-sm w-100 d-flex align-items-center justify-content-center"
                                        style="padding: 0.4rem 0.9rem;">Elimina
                                </button>
                            </form>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
