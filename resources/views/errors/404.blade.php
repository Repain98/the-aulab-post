<x-layout>
    <div class="container min-vh-100 d-flex flex-column align-items-center justify-content-center text-center">
        <h1 class="display-1 fw-bold" style="color: var(--primary);">404</h1>
        <p class="fs-3 mt-3">Pagina non trovata</p>
        <p class="text-secondary mt-2 mb-4">La pagina che stai cercando non esiste o è stata spostata.</p>
        <a href="{{ route('homepage') }}" class="btn btn-custom">Torna alla home</a>
    </div>
</x-layout>
