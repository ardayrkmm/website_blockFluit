@if (session('success'))
    <div class="container pt-4">
        <div class="alert alert-success mb-0" role="alert">
            {{ session('success') }}
        </div>
    </div>
@endif

@if (session('error'))
    <div class="container pt-4">
        <div class="alert alert-danger mb-0" role="alert">
            {{ session('error') }}
        </div>
    </div>
@endif

@if (isset($errors) && $errors->any())
    <div class="container pt-4">
        <div class="alert alert-danger mb-0" role="alert">
            <strong>Terjadi kesalahan.</strong> Silakan cek input kamu.
        </div>
    </div>
@endif
