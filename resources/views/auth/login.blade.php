<x-layout>
    <div class="container-fluid small-hero hero-base auth-hero d-flex align-items-center justify-content-center text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Accedi</h1>
                <p class="hero-subtitle mx-auto">Bentornato, accedi al tuo account per continuare.</p>
            </div>
        </div>
    </div>

    <div class="container s-my-6">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form action="{{ route('login') }}" method="POST" class="custom-form">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               placeholder="Inserisci la tua email">
                        @error('email')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                               placeholder="Inserisci la password">
                        @error('password')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-5 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn btn-custom">Accedi</button>
                        <p class="mt-3">Non sei registrato?
                            <a href="{{ route('register') }}" class="text-secondary">Clicca qui</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
