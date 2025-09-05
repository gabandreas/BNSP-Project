<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/logo.png" type="image/x-icon">
    <title>Rockie Smart Credit-Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<x-navbar></x-navbar>
<div id="kontak-perusahaan" class="container py-5">
    <h2 class="text-center mb-5">Kontak Perusahaan</h2>
    <p class="text-center mb-4">Hubungi kami untuk informasi lebih lanjut atau jika Anda memiliki pertanyaan seputar layanan kami. Kami selalu siap membantu Anda!</p>
    <div class="row text-center">
        <div class="col-md-5">
            <h5>Informasi Kontak</h5>
            <p><strong>Alamat Kantor:</strong><br> Jl. Raya No. 123, Jakarta, Indonesia</p>
            <p><strong>Telepon:</strong> (021) 123-4567</p>
            <p><strong>Email:</strong> <a href="mailto:support@rockiesmartcredit.com">support@rockiesmartcredit.com</a></p>
            <p><strong>Jam Operasional:</strong><br> Senin - Jumat, 09:00 - 17:00 WIB</p>
        </div>
        <div class="col-md-2 d-flex align-items-center justify-content-center">
            <div style="border-left: 1px solid #ddd; height: 100%;"></div>
        </div>
        <div class="col-md-5 text-start">
            <h5 class="text-center">Formulir Kontak</h5>
            <form action="/kirim-pesan" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="telepon" class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" required>
                </div>
                <div class="mb-3">
                    <label for="pesan" class="form-label">Pesan Anda</label>
                    <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>
    <x-footer></x-footer>
    <style>
        body {
            padding-bottom: 500px; /* Memberikan ruang bawah untuk footer */
        }
    </style>
</div>

