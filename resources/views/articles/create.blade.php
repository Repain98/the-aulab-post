<x-layout>

    <div class="container-fluid small-hero d-flex align-items-center justify-content-center text-center"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=2070'); background-size: cover; background-position: center;">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Inserisci un articolo</h1>
                <p class="hero-subtitle mx-auto">Condividi le tue storie con la community.</p>
            </div>
        </div>
    </div>

    <div class="container" style="margin-top: 128px !important; margin-bottom: 110px !important;">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form action="{{ route('articles.store') }}" method="post" class="custom-form"
                      enctype="multipart/form-data">

                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input type="text" name="title" class="form-control" id="title" value="{{ old('title') }}"
                               placeholder="Titolo dell'articolo">
                        @error('title')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo</label>
                        <input type="text" name="subtitle" class="form-control" id="subtitle"
                               value="{{ old('subtitle') }}" placeholder="Breve descrizione dell'articolo">
                        @error('subtitle')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Immagine</label>
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" class="btn btn-outline-light btn-sm"
                                    onclick="document.getElementById('image').click()">Scegli file
                            </button>
                            <span class="text-white-50" id="file-name">Nessun file selezionato</span>
                        </div>
                        <input type="file" name="image" id="image" class="d-none"
                               onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Nessun file selezionato'">
                        @error('image')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="" selected disabled hidden>
                                Seleziona categoria
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category') == $category->id)>{{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label">Corpo del testo</label>
                        <textarea name="body" class="form-control" id="body" cols="30"
                                  rows="7"
                                  placeholder="Scrivi qui il contenuto dell'articolo...">{{ old('body') }}</textarea>
                        @error('body')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <input type="text" name="tags" class="form-control" id="tags" value="{{ old('tags') }}"
                               placeholder="Dividi ogni tag con una virgola">
                        @error('tags')
                        <div class="alert alert-danger py-2 mt-1 mb-0">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-5 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn btn-custom"><i class="bi bi-send me-2"></i>Inserisci articolo
                        </button>
                        <a href="{{ route('homepage') }}" class="text-light mt-2 opacity-75"><i
                                class="bi bi-arrow-left me-2"></i>Torna alla home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
