<x-layout>
    <div class="container-fluid small-hero careers-hero d-flex align-items-center justify-content-center text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Lavora con noi</h1>
                <p class="hero-subtitle mx-auto">Entra a far parte del team e dai voce alle storie che contano.</p>
            </div>
        </div>
    </div>

    <div class="container my-6">
        <div class="row justify-content-center align-items-md-center">

            <div class="col-12 col-md-6">
                <form action="{{ route('careers.submit') }}" method="POST" class="custom-form">
                    @csrf

                    <div class="mb-3">
                        <label for="role" class="form-label">Per quale ruolo ti stai candidando?</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="" selected disabled hidden>Seleziona il ruolo</option>
                            @if (!Auth::user()->is_admin)
                                <option value="admin" @selected(old('role') == 'admin')>Amministratore</option>
                            @endif
                            @if (!Auth::user()->is_revisor)
                                <option value="revisor" @selected(old('role') == 'revisor')>Revisore</option>
                            @endif
                            @if (!Auth::user()->is_writer)
                                <option value="writer" @selected(old('role') == 'writer')>Redattore</option>
                            @endif
                        </select>
                        @error('role')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="{{ Auth::user()->email }}" readonly>
                        @error('email')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label">Perché vuoi candidarti per questo ruolo?
                            Raccontacelo</label>
                        <textarea name="message" id="message" cols="30" rows="7"
                                  class="form-control"
                                  placeholder="Scrivi qui la tua presentazione...">{{ old('message') }}</textarea>
                        @error('message')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-5 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-send me-2"></i>Invia candidatura
                        </button>
                        <a href="{{ route('homepage') }}" class="text-light mt-2 opacity-75"><i
                                class="bi bi-arrow-left me-2"></i>Torna alla home</a>
                    </div>
                </form>
            </div>

            <div class="col-12 col-md-6 px-4 py-4 px-md-5">
                <div class="mb-6">
                    <h2><i class="bi bi-shield-lock me-2" style="color: var(--primary)"></i> Lavora come <span
                            style="color: var(--primary)">amministratore</span></h2>
                    <p class="mb-0" style="max-width: 38ch">Scegliendo di lavorare come amministratore, ti occuperai di
                        gestire le richieste di lavoro e di aggiungere e modificare le categorie.</p>
                </div>

                <div class="mb-6">
                    <h2><i class="bi bi-check-circle me-2" style="color: var(--primary)"></i> Lavora come <span
                            style="color: var(--primary)">revisore</span></h2>
                    <p class="mb-0" style="max-width: 38ch">Scegliendo di lavorare come revisore, deciderai se un
                        articolo può essere pubblicato o meno in piattaforma.</p>
                </div>

                <div>
                    <h2><i class="bi bi-pencil me-2" style="color: var(--primary)"></i> Lavora come <span
                            style="color: var(--primary)">redattore</span></h2>
                    <p class="mb-0" style="max-width: 38ch">Scegliendo di lavorare come redattore, potrai scrivere gli
                        articoli che saranno pubblicati.</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>
