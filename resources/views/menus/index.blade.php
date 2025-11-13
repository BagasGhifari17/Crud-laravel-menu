@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-list-ul"></i> Daftar Menu</h3>
        <a href="{{ route('menus.create') }}" class="btn btn-nusantara">
            <i class="bi bi-plus-circle"></i> Tambah Menu
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Grid Menu -->
    <div class="row">
        @forelse($menus as $menu)
        <div class="col-md-4 mb-4">
            <div class="card-nusantara position-relative h-100 overflow-hidden">
                @if($menu->foto)
                    <img src="{{ asset('storage/'.$menu->foto) }}" class="img-fluid w-100" style="height:200px;object-fit:cover;">
                @else
                    <img src="https://via.placeholder.com/400x200?text=No+Image" class="img-fluid w-100" style="height:200px;object-fit:cover;">
                @endif

                <div class="p-3">
                    <h5 class="fw-bold mb-1">{{ $menu->nama_menu }}</h5>
                    <span class="badge 
                        {{ $menu->kategori=='Makanan' ? 'bg-danger' : 
                           ($menu->kategori=='Minuman' ? 'bg-success' : 'bg-warning text-dark') }}">
                        {{ $menu->kategori ?? 'Tidak ada' }}
                    </span>
                    <p class="mt-2 fw-semibold">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                </div>

                <!-- Overlay Action -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center gap-2 overlay-actions" 
                     style="background:rgba(0,0,0,0.55);opacity:0;transition:0.4s;">
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#detail{{ $menu->id }}">
                        <i class="bi bi-eye"></i>
                    </button>
                    <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Detail -->
        <div class="modal fade" id="detail{{ $menu->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content card-nusantara">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">{{ $menu->nama_menu }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body text-center">
                        @if($menu->foto)
                            <img src="{{ asset('storage/'.$menu->foto) }}" class="img-fluid rounded mb-3" style="max-height:250px;object-fit:cover;">
                        @endif
                        <p><strong>Kategori:</strong> {{ $menu->kategori ?? '-' }}</p>
                        <p><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        @empty
        <p class="text-center text-muted">Belum ada menu yang ditambahkan.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $menus->links() }}
    </div>
</div>

<script>
document.querySelectorAll('.card-nusantara').forEach(card => {
    card.addEventListener('mouseenter', () => {
        const overlay = card.querySelector('.overlay-actions');
        if(overlay) overlay.style.opacity = '1';
    });
    card.addEventListener('mouseleave', () => {
        const overlay = card.querySelector('.overlay-actions');
        if(overlay) overlay.style.opacity = '0';
    });
});
</script>
@endsection
