<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-8 mx-auto">

        <div class="card-header bg-success text-white">
            <h4>Tambah Buku</h4>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('buku.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- Judul Buku -->
                <div class="mb-3">
                    <label class="form-label">Judul Buku</label>

                    <input type="text"
                           name="judul"
                           value="{{ old('judul') }}"
                           class="form-control @error('judul') is-invalid @enderror">

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Pengarang -->
                <div class="mb-3">
                    <label class="form-label">Pengarang</label>

                    <input type="text"
                           name="pengarang"
                           value="{{ old('pengarang') }}"
                           class="form-control @error('pengarang') is-invalid @enderror">

                    @error('pengarang')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Tahun Terbit -->
                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>

                    <input type="number"
                           name="tahun_terbit"
                           value="{{ old('tahun_terbit') }}"
                           class="form-control @error('tahun_terbit') is-invalid @enderror">

                    @error('tahun_terbit')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Sinopsis -->
                <div class="mb-3">
                    <label class="form-label">Sinopsis</label>

                    <textarea name="sinopsis"
                              rows="4"
                              class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>

                    @error('sinopsis')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Cover Buku -->
                <div class="mb-3">
                    <label class="form-label">Cover Buku</label>

                    <input type="file"
                           name="cover"
                           accept="image/*"
                           class="form-control @error('cover') is-invalid @enderror">

                    @error('cover')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Format: JPG, JPEG, PNG (maksimal 2 MB)
                    </small>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>