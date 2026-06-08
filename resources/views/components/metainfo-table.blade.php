<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col" style="width:8%">#</th>
            <th scope="col" style="width:24%">Nome</th>
            <th scope="col" style="width:40%">Articoli collegati</th>
            <th scope="col" style="width:28%">Aggiorna</th>
            <th scope="col" style="width:28%">Cancella</th>
        </tr>
        </thead>

        <tbody>
        @foreach($metaInfos as $metaInfo)

            <tr>
                <th scope="row">{{ $metaInfo->id }}</th>
                <td>{{ $metaInfo->name }}</td>
                <td>{{ count($metaInfo->articles) }}</td>

                @if ($metaType == 'tags')
                    <td>
                        <form action="{{ route('admin.editTag', ['tag' => $metaInfo]) }}" method="post"
                              class="d-flex gap-3 align-items-center">
                            @csrf
                            @method('put')
                            <input type="text" value="{{ $metaInfo->name }}" name="name" placeholder="Nuovo nome"
                                   class="form-control form-control-sm"
                                   style="height: 42px !important;">
                            <button type="submit" class="btn btn-outline-light btn-sm fw-semibold"
                                    style="height: 42px !important;">Modifica
                            </button>
                        </form>
                    </td>

                    <td>
                        <form action="{{ route('admin.deleteTag', ['tag' => $metaInfo]) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-reject btn-sm"
                                    style="height: 42px !important;">Elimina
                            </button>
                        </form>
                    </td>

                @else
                    <td>
                        <form action="{{ route('admin.editCategory', ['category' => $metaInfo]) }}" method="post"
                              class="d-flex gap-3 align-items-center">
                            @csrf
                            @method('put')
                            <input type="text" value="{{ $metaInfo->name }}" name="name"
                                   placeholder="Nuovo nome"
                                   class="form-control form-control-sm" style="height: 42px !important;">
                            <button type="submit" class="btn btn-outline-light btn-sm fw-semibold"
                                    style="height: 42px !important;">Modifica
                            </button>
                        </form>
                    </td>

                    <td>
                        <form action="{{ route('admin.deleteCategory', ['category' => $metaInfo]) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-reject btn-sm"
                                    style="height: 42px !important;">Elimina
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
