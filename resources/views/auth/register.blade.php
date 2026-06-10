<x-layout>
    <div class="container-fluid small-hero hero-base auth-hero d-flex align-items-center justify-content-center text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Registrati</h1>
                <p class="hero-subtitle mx-auto">Crea il tuo account e unisciti alla redazione.</p>
            </div>
        </div>
    </div>

    <div class="container s-my-6">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form action="{{ route('register') }}" method="POST" class="custom-form">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome utente</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                               placeholder="Scegli un nome utente">

                        @error('name')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                               placeholder="Inserisci la tua email">

                        @error('email')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Crea una password">

                        @error('password')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Conferma password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                               name="password_confirmation" placeholder="Conferma la password">
                    </div>
                    <div class="mt-5 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn btn-custom">Registrati</button>
                        <p class="mt-3">Sei già registrato?
                            <a href="{{ route('login') }}" class="text-secondary">Clicca qui</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
