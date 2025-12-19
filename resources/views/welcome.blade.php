<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- bootstrap css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- box icons --}}
    <link href='https://cdn.boxicons.com/3.0.3/fonts/basic/boxicons.min.css' rel='stylesheet'>
    {{-- my css --}}
    <link rel="stylesheet" href="{{ asset('assets/dist/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/img/BINA CIPTA.png') }}" type="image/x-icon">
</head>
<body>
    {{-- Notif --}}
    <div class="notif">
        <div class="container">
            <div class="row">
                <div class="col">
                    <ul class="text-end">
                        <li><a href=""><i class='bxr  bx-envelope-alt'></i> smkbinacipta1@gmail.com</a></li>
                        <li><a href=""><i class='bxr  bx-phone'></i>  0896 8075 8385</a></li>
                        <li><a href=""><i class='bxr  bx-location'></i>  Jl. Bina Cipta No.18, kalidoni, Palembang 30114</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- End Notif --}}

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href=""><img src="{{ asset('assets/img/logo.png') }}" alt=""></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="#">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Profil Sekolah
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Sejarah</a></li>
                    <li><a class="dropdown-item" href="#">Visi dan Misi</a></li>
                    <li><a class="dropdown-item" href="#">Sarana & Prasarana</a></li>
                    <li><a class="dropdown-item" href="#">Ekstrakurikuler</a></li>
                </ul>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#">Agenda</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#">Prestasi</a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="#">Kontak</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>
    {{-- End Navbar --}}

    {{-- Hero --}}
    <div class="hero">
        <div class="container">
            <div class="row">
                <div class="col">
                    <img src="{{ asset('assets/img/smk bina cipta palembang 1.png') }}" width="100%" alt="">
                </div>
            </div>
        </div>
    </div>
    {{-- End Hero --}}

    {{-- Partner --}}
    <div class="partner">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4 class="judul text-center">Our Partner</h4>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/honda.png') }}" width="100%" alt="">
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/pusri.png') }}" width="100%" alt="">
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/pemda.png') }}" width="100%" alt="">
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/pln.png') }}" width="100%" alt="">
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/pu.png') }}" width="100%" alt="">
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <img src="{{ asset('assets/img/pemkot.png') }}" width="100%" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Partner --}}

    {{-- Roadmap --}}
    <div class="roadmap">
        <div class="container">
            <div class="row">
                <div class="col">
                   <h4 class="judul2 text-center">Road Map</h4>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="text-center">2025 - 2026 "Menanam"</h6>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Penguatan identitas kualitas lembaga</li>
                                <li>Penyusunan value Yayasan Bina Cipta</li>
                                <li>Inventasi tim struktural yang berkemajuan dan berkelanjutan</li>
                                <li>Penyusunan program kerja unggulan</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="text-center">2025 - 2026 "Menanam"</h6>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Penguatan identitas kualitas lembaga</li>
                                <li>Penyusunan value Yayasan Bina Cipta</li>
                                <li>Inventasi tim struktural yang berkemajuan dan berkelanjutan</li>
                                <li>Penyusunan program kerja unggulan</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card shadow">
                        <div class="card-header">
                            <h6 class="text-center">2025 - 2026 "Menanam"</h6>
                        </div>
                        <div class="card-body">
                            <ol>
                                <li>Penguatan identitas kualitas lembaga</li>
                                <li>Penyusunan value Yayasan Bina Cipta</li>
                                <li>Inventasi tim struktural yang berkemajuan dan berkelanjutan</li>
                                <li>Penyusunan program kerja unggulan</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- roadmap --}}

    {{-- jurusan --}}
    <div class="jurusan">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h4 class="judul text-center">Kompetensi Keahlian</h4>
                </div>
            </div>
            <div class="row ">
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('assets/img/ak.png') }}" width="100%" alt="">
                        <div class="card-body">
                            <div class="card-title">Akuntansi</div>
                            <div class="card-text">
                                <ul>
                                    <li>Staf Akuntan</li>
                                    <li>Internal Auditor</li>
                                    <li>Prencana keuangan</li>
                                    <li>Teller Bank</li>
                                    <li>Kasir dan staf di perusahaan</li>
                                    <li>Credit Analyst</li>
                                <ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('assets/img/bd.png') }}" width="100%" alt="">
                        <div class="card-body">
                            <div class="card-title">Bisnis Digital</div>
                            <div class="card-text">
                                <ul>
                                    <li>Staf Akuntan</li>
                                    <li>Tenaga Pemasaran Digital</li>
                                    <li>Sosial Media Marketing</li>
                                    <li>Product Manager</li>
                                    <li>Enterpreneur</li>
                                    <li>Digital Marketing Specialist</li>
                                    <li>Staf Administrasi Penjualan & Pembelian</li>
                                <ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('assets/img/rpl.png') }}" width="100%" alt="">
                        <div class="card-body">
                            <div class="card-title">Akuntansi</div>
                            <div class="card-text">
                                <ul>
                                    <li>Staf Akuntan</li>
                                    <li>Internal Auditor</li>
                                    <li>Prencana keuangan</li>
                                    <li>Teller Bank</li>
                                    <li>Kasir dan staf di perusahaan</li>
                                    <li>Credit Analyst</li>
                                <ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card">
                        <img src="{{ asset('assets/img/tsm.png') }}" width="100%" alt="">
                        <div class="card-body">
                            <div class="card-title">Akuntansi</div>
                            <div class="card-text">
                                <ul>
                                    <li>Staf Akuntan</li>
                                    <li>Internal Auditor</li>
                                    <li>Prencana keuangan</li>
                                    <li>Teller Bank</li>
                                    <li>Kasir dan staf di perusahaan</li>
                                    <li>Credit Analyst</li>
                                <ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Jurusan --}}

    {{-- Iklan --}}
    <div class="iklan">
        <div class="container">
            <div class="row">
                <div class="col">
                    <img src="{{ asset('assets/img/smk bina cipta palembang 1.png') }}" width="100%" alt="">
                </div>
                <div class="col">
                    <h5>SMPB Gelombang I</h5>
                    <h6>Desember - Maret 2026</h6>
                    <p>Penerimaan peserta didik baru tahun ajaran 2025 - 2056 telah dibuka ! Penerimaan Peserta Didik Baru (PPDB) tahun ajaran 2025-2026 untuk Sekolah Menengah Kejuruan (SMK) kembali dibuka! Bagi para siswa lulusan SMP/sederajat yang ingin langsung terjun ke dunia kerja atau melanjutkan pendidikan ke jenjang lebih tinggi, memilih SMK adalah langkah tepat untuk masa depan yang cerah.</p>
                    <a href="" class="btn btn-light">Read more</a>
                </div>
            </div>
        </div>
    </div>
    {{-- End Iklan --}}

    {{-- komen --}}
    <div class="komen">
        <div class="container">
            <div class="row">
                <div class="card p-4">
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>No. Telepon</label>
                                <input type="email" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Judul</label>
                                <input type="email" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label>Pesan</label>
                                <input type="email" class="form-control">
                            </div>
                        </div>
                        <div class="col text-center">
                            <h5>SMK Bina Cipta Palembang</h5>
                            <p>Jl. Bina Cipta No.18, RT.022, Bukit Sangkal, Kec. Kalidoni, Kota Palembang, Sumatera Selatan 30114</p>
                            <div class="embed-map-responsive"><div class="embed-map-container"><iframe class="embed-map-frame" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=600&height=400&hl=en&q=smk%20bina%20cipta%20palembang&t=&z=14&ie=UTF8&iwloc=B&output=embed"></iframe><a href="https://sprunkiretake.net" style="font-size:2px!important;color:gray!important;position:absolute;bottom:0;left:0;z-index:1;max-height:1px;overflow:hidden">sprunki retake</a></div><style>.embed-map-responsive{position:relative;text-align:right;width:100%;height:0;padding-bottom:66.66666666666666%;}.embed-map-container{overflow:hidden;background:none!important;width:100%;height:100%;position:absolute;top:0;left:0;}.embed-map-frame{width:100%!important;height:100%!important;position:absolute;top:0;left:0;}</style></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End komen --}}

    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="col-3 mr-3">
                    <img src="{{ asset('assets/img/logo.png') }}" class="mb-3" width="100%" alt="">
                    <p>Jl. Bina Cipta No. 18, RT. 022, Bukit Sangkal, Kec. Kalidoni, Kota Palembang, Sumatera Selatan 30114</p>
                </div>
                <div class="col-2">
                    <h5 class="mb-3">Tentang Kami</h5>
                    <ul>
                        <li><a href="">Profil Sekolah</a></li>
                        <li><a href="">Karir</a></li>
                        <li><a href="">Program Beasiswa</a></li>
                    </ul>
                </div>
                <div class="col-2">
                    <h5 class="mb-3">Bantuan</h5>
                    <ul>
                        <li><a href="">FAQ</a></li>
                        <li><a href="">Pusat Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-2">
                    <h5 class="mb-3">Kontak</h5>
                    <ul>
                        <li><a href=""><i class='bxr  bx-phone'></i>  0896 8075 8385</a></li>
                        <li><a href=""><i class='bxr  bx-envelope-alt'></i> smkbina@gmail.com</a></li>
                    </ul>
                </div>
                <div class="col-3">
                    <h5 class="mb-3">Kontak</h5>
                    <ul>
                        <li><a href=""><i class='bxr  bx-phone'></i>  @SMKBinaCipta_</a></li>
                        <li><a href=""><i class='bxr  bx-envelope-alt'></i> SMK Bina Cipta Palembang</a></li>
                        <li><a href=""><i class='bxr  bx-phone'></i>  binacipta</a></li>
                        <li><a href=""><i class='bxr  bx-envelope-alt'></i> SMK Bina Cipta Palembang</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>