<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        .history-card, .visi-misi-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
        }
        .history-card:hover,
        .visi-misi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .history-title, .visi-misi-title {
            font-weight: 700;
            font-size: 1.7rem;
        }
        .history-text, .visi-misi-text {
            text-align: justify;
            line-height: 1.7;
            font-size: 1.05rem;
        }
        ul.misi-list li {
            margin-bottom: 8px;
            line-height: 1.7;
        }
    </style>

    <div class="container py-5">

        {{-- Card Sejarah --}}
        <div class="row justify-content-center mb-3">
            <div class="col-lg-10">
                <div class="card shadow history-card">

                    <h2 class="history-title mb-4 text-center">
                        Sejarah SMA Negeri 7 Depok
                    </h2>

                    <p class="history-text">
                        Pesatnya perkembangan permukiman baru di daerah Depok dan sekitarnya, sudah barang tentu membutuhkan pula sarana pendukung bagi kebutuhan masyarakat, terutama dalam bidang pendidikan kesehatan, sosial dan sebagainya.
Untuk sarana pendidikan, khususnya Sekolah Menengah Umum Negeri sampai pertengahan tahun 2010, Depok dan sekitarnya baru memiliki 6 buah Sekolah Menengah Umum Negeri yakni : SMA Negeri 1 Depok berkedudukan di Jl. Nusantara Depok I, SMA Negeri 2 Depok berkedudukan di Jl. Gede Raya Perumnas Depok II Timur, SMA Negeri 3 Depok berkedudukan di Jl. Raden Saleh Depok II Tengah, SMAN 4 Depok di Perumahan Pondok Sukatani Permai Tapos, SMAN 5 Depok di Komplek Perumahan Rivaria Bedahan  Sawangan dan SMAN 6 Depok di Jl. Raya Limo Meruyung Limo
                    </p>

                    <p class="history-text mt-3">
                     Dari 6 buah SMA Negeri di Depok belum mampu menampung minat siswa lulusan SLTP di wilayah Depok yang ingin melanjutkan pendidikannya di SMA Negeri. Untuk itulah maka pada tahun 2010, melalui Surat Keputusan Wali Kota Depok (H. Nur Mahmudi Isma’il) Nomor :421/300/Kpts/disdik/ Huk/2010, secara resmi berdirilah SMA Negeri 7 Depok.
                    </p>

                </div>
            </div>
        </div>

        {{-- Card Visi dan Misi --}}
        <div class="row justify-content-center g-4">

            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Visi SMA Negeri 7 Depok</h2>

                    <p class="visi-misi-text">
                        Terwujudnya peserta didik yang religius, berkarakter unggul, dan berwawasan lingkungan. 
                    </p>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow visi-misi-card h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Misi SMA Negeri 7 Depok</h2>

                    <ul class="misi-list">
                        <li>Meningkatkan Keimanan dan Ketaqwaan.</li>
                        <li>Membentuk Karakter Unggul.</li>
                        <li>Menciptakan Lingkungan Kondusif.</li>
                        <li>Mengembangkan Potensi Siswa.</li>
                        <li>Meningkatkan Kualitas Pembelajaran.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
