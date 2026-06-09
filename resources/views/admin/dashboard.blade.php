<x-layout>

    <div class="container-fluid small-hero d-flex align-items-center justify-content-center text-center"
         style="background-image:linear-gradient(rgba(15,17,21,0.78), rgba(15,17,21,0.95)), url('https://images.unsplash.com/photo-1553877522-43269d4ea984?q=80&w=2070'); background-size: cover; background-position: center;">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Dashboard Amministratore</h1>
                <p class="hero-subtitle mx-auto">Bentornato, {{ Auth::user()->name }}. Gestisci le richieste di
                    lavoro.</p>
            </div>
        </div>
    </div>
    @if(session('message'))
        <div class="container mt-4">
            <div class="alert alert-success">{{ session('message') }}</div>
        </div>
    @endif
    @if(session('alert'))
        <div class="container mt-4">
            <div class="alert alert-danger">{{ session('alert') }}</div>
        </div>
    @endif

    <div class="container" style="margin-top: 128px !important; margin-bottom: 0 !important;">
        <div class="row justify-content-center">
            <div class="col-12 mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-shield-lock me-2 icon-primary"></i>Richieste per
                    amministratore</h2>
                <x-requests-table :roleRequests="$adminRequests" role="admin"/>
            </div>

            <div class="col-12 mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-check-circle me-2 icon-primary"></i>Richieste per revisore
                </h2>
                <x-requests-table :roleRequests="$revisorRequests" role="revisor"/>
            </div>

            <div class="col-12 mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-pencil me-2 icon-primary"></i>Richieste per redattore</h2>
                <x-requests-table :roleRequests="$writerRequests" role="writer"/>
            </div>

            <div class="col-12 mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-tags me-2 icon-primary"></i>Tutti i tags</h2>
                <x-metainfo-table :metaInfos="$tags" metaType="tags"/>
            </div>

            <div class="col-12" style="margin-bottom: 110px !important;">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-bookmarks me-2 icon-primary"></i>Tutte le categorie</h2>

                <form action="{{ route('admin.storeCategory') }}" method="post" class="d-flex gap-3 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nuova categoria" class="form-control form-control-sm"
                           style="max-width: 260px; height: 42px !important;">
                    <button type="submit" class="btn btn-custom">Inserisci</button>
                </form>

                <x-metainfo-table :metaInfos="$categories" metaType="categorie"/>
            </div>
        </div>
    </div>
</x-layout>
