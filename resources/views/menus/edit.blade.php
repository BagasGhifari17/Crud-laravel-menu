@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Menu</h3>
        <a href="{{ route('menus.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-nusantara p-4">
        <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Menu</label>
                <input type="text" name="nama_menu" class="form-control @error('nama_menu') is-invalid @enderror" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                @error('nama_menu') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Makanan" {{ old('kategori', $menu->kategori)=='Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ old('kategori', $menu->kategori)=='Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Dessert" {{ old('kategori', $menu->kategori)=='Dessert' ? 'selected' : '' }}>Dessert</option>
                </select>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $menu->harga) }}" required>
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Foto Menu</label><br>
                @if($menu->foto)
                    <img src="{{ asset('storage/'.$menu->foto) }}" id="currentPhoto" class="img-fluid rounded mb-2 shadow-sm" style="max-height:180px;object-fit:cover;">
                @endif
                <input type="file" name="foto" id="fotoEdit" class="form-control @error('foto') is-invalid @enderror" accept="image/*" onchange="previewImageEdit(event)">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="mt-3 text-center">
                    <img id="previewEdit" src="#" alt="preview" class="img-fluid rounded shadow-sm" style="display:none;max-height:220px;object-fit:cover;">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button class="btn btn-nusantara"><i class="bi bi-save"></i> Update</button>
                <a href="{{ route('menus.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImageEdit(event) {
    const img = document.getElementById('previewEdit');
    const file = event.target.files[0];
    if (!file) { img.style.display = 'none'; return; }
    img.src = URL.createObjectURL(file);
    img.style.display = 'block';
    const current = document.getElementById('currentPhoto');
    if (current) current.style.opacity = 0.35;
}
</script>
@endsection
