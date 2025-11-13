@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="text-center mb-5">
        <h3 class="fw-bold mb-2">Selamat Datang di <span style="color:#b85c38;">Dapur Nusantara</span></h3>
        <p class="text-muted">Kelola dan nikmati koleksi menu khas Indonesia dengan cita rasa nusantara 🍛</p>
    </div>

    <!-- Statistik -->
    <div class="row text-center mb-5">
        <div class="col-md-4 mb-3">
            <div class="card-nusantara p-4">
                <h5 class="fw-bold">Total Menu</h5>
                <h2 class="fw-bold" style="color:#b85c38;">{{ $totalMenus ?? 0 }}</h2>
                <p class="text-muted m-0">Jumlah semua menu tersimpan</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card-nusantara p-4">
                <h5 class="fw-bold">Kategori</h5>
                <h2 class="fw-bold" style="color:#356859;">{{ $totalKategori ?? 0 }}</h2>
                <p class="text-muted m-0">Jenis kategori makanan & minuman</p>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card-nusantara p-4">
                <h5 class="fw-bold">Rata-rata Harga</h5>
                <h2 class="fw-bold" style="color:#d6ad60;">Rp {{ number_format($rataHarga ?? 0, 0, ',', '.') }}</h2>
                <p class="text-muted m-0">Dari seluruh menu terdaftar</p>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="card-nusantara p-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-pie-chart"></i> Statistik Menu Berdasarkan Kategori</h5>
        <canvas id="kategoriChart" height="100"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('kategoriChart');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($chartData->toArray() ?? [])) !!},
            datasets: [{
                data: {!! json_encode(array_values($chartData->toArray() ?? [])) !!},
                backgroundColor: ['#b85c38', '#356859', '#d6ad60', '#e0a458'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endsection
