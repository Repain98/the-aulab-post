<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Email</th>
            <th scope="col">Azioni</th>
        </tr>
        </thead>

        <tbody>
        @forelse($roleRequests as $user)

            <tr>
                <th scope="row">{{ $user->id }}</th>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @switch($role)
                        @case('amministratore')
                            <form action="{{ route('admin.setAdmin', $user) }}" method="post">
                                @csrf
                                @method('patch')
                                <button class="btn btn-custom btn-sm">Attiva {{ $role }}</button>
                            </form>
                            @break
                        @case('revisore')
                            <form action="{{ route('admin.setRevisor', $user) }}" method="post">
                                @csrf
                                @method('patch')
                                <button class="btn btn-custom btn-sm">Attiva {{ $role }}</button>
                            </form>
                            @break
                        @case('redattore')
                            <form action="{{ route('admin.setWriter', $user) }}" method="post">
                                @csrf
                                @method('patch')
                                <button class="btn btn-custom btn-sm">Attiva {{ $role }}</button>
                            </form>
                            @break
                    @endswitch
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="4" class="text-center text-secondary py-4">Nessuna richiesta per questo ruolo.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
