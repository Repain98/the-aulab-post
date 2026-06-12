<div class="table-container">
    <table class="custom-table">

        <thead>
        <tr>
            <th scope="col" style="width:8%">#</th>
            <th scope="col" style="width:24%">Nome</th>
            <th scope="col" style="width:40%">Email</th>
            <th scope="col" style="width:28%">Azioni</th>
        </tr>
        </thead>

        <tbody>
        @forelse($roleRequests as $user)

            <tr>
                <th scope="row">{{ $user->id }}</th>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    @php
                        $labels = ['admin' => 'amministratore', 'revisor' => 'revisore', 'writer' => 'redattore'];
                        $routes = ['admin' => 'admin.setAdmin', 'revisor' => 'admin.setRevisor', 'writer' => 'admin.setWriter'];
                    @endphp
                    @if (isset($routes[$role]))
                        <form action="{{ route($routes[$role], $user) }}" method="post">
                            @csrf
                            @method('patch')
                            <button class="btn btn-accept btn-sm px-2" style="width: 11rem">Attiva {{ $labels[$role] }}</button>
                        </form>
                    @endif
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
