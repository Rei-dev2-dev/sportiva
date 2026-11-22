@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show sp-card border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
            <div>
                <strong>Berhasil!</strong>
                <p class="mb-0 text-muted small">{{ session('success') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show sp-card border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-3"></i>
            <div>
                <strong>Perhatian!</strong>
                <p class="mb-0 text-muted small">{{ session('error') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show sp-card border-0 shadow-sm mb-4" role="alert">
        <div class="d-flex">
            <i class="bi bi-x-circle-fill text-danger fs-4 me-3 mt-1"></i>
            <div>
                <strong>Terjadi kesalahan input:</strong>
                <ul class="mb-0 ps-3 mt-1 small text-muted">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
