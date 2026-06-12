<x-layout>

    <div
        class="container-fluid small-hero hero-base hero-overlay d-flex align-items-center justify-content-center text-center"
        style="--hero-bg: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?q=80&w=2070');">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Dashboard Amministratore</h1>
                <p class="hero-subtitle mx-auto">Bentornato, {{ Auth::user()->name }}. Gestisci richieste di lavoro,
                    tag e categorie.</p>
            </div>
        </div>
    </div>
    @if(session('message'))
        <div class="container mt-4">
            <div class="alert alert-success text-center">{{ session('message') }}</div>
        </div>
    @endif
    @if(session('alert'))
        <div class="container mt-4">
            <div class="alert alert-danger text-center">{{ session('alert') }}</div>
        </div>
    @endif

    <div class="container page-section-no-bottom">
        <div class="row justify-content-center">
            <div class="col-12 s-mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-shield-lock me-2 icon-primary"></i>Richieste per
                    amministratore</h2>
                <x-requests-table :roleRequests="$adminRequests" role="admin"/>
            </div>

            <div class="col-12 s-mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-check-circle me-2 icon-primary"></i>Richieste per revisore
                </h2>
                <x-requests-table :roleRequests="$revisorRequests" role="revisor"/>
            </div>

            <div class="col-12 s-mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-pencil me-2 icon-primary"></i>Richieste per redattore</h2>
                <x-requests-table :roleRequests="$writerRequests" role="writer"/>
            </div>

            <div class="col-12  s-mb-6">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-bookmarks me-2 icon-primary"></i>Tutte le categorie</h2>
                <form action="{{ route('admin.storeCategory') }}" method="post" class="d-flex gap-3 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Nuova categoria"
                           class="form-control form-control-sm h-42"
                           style="max-width: 260px;">
                    <button type="submit" class="btn btn-custom">Inserisci</button>
                </form>
                <x-metainfo-table :metaInfos="$categories" metaType="categorie"/>
            </div>

            <div class="col-12 mb-section">
                <h2 class="fs-2 fw-bold mb-4"><i class="bi bi-tags me-2 icon-primary"></i>Tutti i tags</h2>
                <x-metainfo-table :metaInfos="$tags" metaType="tags"/>
            </div>
        </div>
    </div>
</x-layout>
