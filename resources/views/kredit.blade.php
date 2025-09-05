<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/logo.png" type="image/x-icon">
    <title>Rockie Smart Credit-Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<x-navbar></x-navbar>
<script>
    function formatRibuan(input) {
        let value = input.value;
        value = value.replace(/[^\d]/g, '')
        let formattedValue = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        input.value = formattedValue;
    }
</script>
<body>

    <div class="container mt-4">
        <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="/img/Mobil 1.jpg" class="d-block w-100" alt="" style="object-fit: cover; height: 400px;">
                </div>
                <div class="carousel-item">
                    <img src="/img/Mobil 2.jpg" class="d-block w-100" alt="" style="object-fit: cover; height: 400px;">
                </div>
                <div class="carousel-item">
                    <img src="/img/Mobil 3.jpg" class="d-block w-100" alt="" style="object-fit: cover; height: 400px;">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <br>
    <br>

    <form action="/hitung" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mx-auto">
                <div class="mb-3">
                    <label for="harga_mobil" class="form-label">Harga Mobil</label>
                    <input type="text" class="form-control" id="harga_mobil" name="harga_mobil" oninput="formatRibuan(this)" required>
                </div>
                <div class="mb-3">
                    <label for="dp" class="form-label">DP (%)</label>
                    <input type="text" class="form-control" id="dp" name="dp" required>
                </div>
                <div class="mb-3">
                    <label for="tenor" class="form-label">Tenor (Tahun)</label>
                    <input type="number" class="form-control" id="tenor" name="tenor" required>
                </div>
                <button type="submit" class="btn btn-primary">Hitung</button>
            </div>
        </div>
    </form>

    @if(isset($hargaMobil))
        <hr>
        <div class="text-center" id="hasilPerhitungan">
            <h3>Hasil Perhitungan</h3>
            <p>Harga Mobil: Rp. {{ number_format($hargaMobil, 0, ',', '.') }}</p>
            <p>DP: {{ $dpPersen }}% (Rp. {{ number_format($dp, 0, ',', '.') }})</p>
            <p>Tenor: {{ $tenorTahun }} Tahun ({{ $tenorBulan }} Bulan)</p>
            <p>Bunga: 20% (Rp. {{ number_format($bunga, 0, ',', '.') }})</p>
            <p>Jumlah Angsuran: Rp. {{ number_format($jumlahAngsuran, 0, ',', '.') }} / Bulan</p>
        </div>
    @endif

    <hr>

    <x-footer></x-footer>

    <style>
        body {
            padding-bottom: 500px; /* Memberikan ruang bawah untuk footer */
        }
    </style>
</body>
</html>

{{-- 1. Jika $menu dichecklist, maka $submenu,$subsubmenu,$subsubsubmenu juga wajib ikutan terchecklist, 
pengecualian untuk poli umum dan gigi dengan id 46 dan 47, jika parentnya dichecklist, antara id 46,47 itu terdefault di 46 aja keceklisnya
hal ini dikarenakan poin kedua
2. id 46 dan 47 tidak bisa mencheckbox dua2nya, jadi harus pilih salah satu khusus id tersebut, jika id 46 dicheck, maka checkboxnya yg 47 gabisa diceklis, begitu juga sebaliknya
3. mengenai poin 1, bukan cuman $menu aja, kalo $submenu dichecklist, maka otomatis $subsubmenu juga terceklis dan $menu sebagai parent juga harus terceklis, 
hal yang sama juga untuk $subsubmenu, jika ia diceklis, $subsubsubmenu harus otomatis terceklis, begitu juga untuk $submenu dan $menu, sebagai parent, mereka juga wajib terceklis
4. semua ketentuan ini juga berlaku untuk unchecknya --}}
