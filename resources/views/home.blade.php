<x-layouts.homepage title="Beranda Sekolah">

    <style>
        .info-section-title {
            font-weight: 700;
            letter-spacing: 0.04em;
            font-size: 2.2rem;
        }

        .info-card {
            background: rgba(255, 255, 255, 0.97);
            border: none;
            border-radius: 1.25rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            transition: 0.25s ease;
            min-height: 260px;
        }

        .info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.35);
        }

        .info-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            font-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            color: #fff;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
        }

        .info-card h3 {
            font-weight: 700;
            margin-bottom: 0.7rem;
        }

        .info-card p {
            color: #4b5563;
            margin-bottom: 1.4rem;
        }

        .btn-info-link {
            border-radius: 30px;
            padding: 8px 32px;
            font-weight: 600;
        }
    </style>

    <div class="container my-5">
        <h2 class="text-center mb-4 text-white info-section-title">Informasi Sekolah</h2>

        <div class="row g-4 text-center justify-content-center">

            {{-- BIODATA --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h3>Biodata</h3>
                    <p>Profil lengkap sekolah, meliputi identitas, sejarah, akreditasi, dan fasilitas.</p>
                    <a href="/biodata" class="btn btn-primary btn-info-link">Buka</a>
                </div>
            </div>

            {{-- SEJARAH --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3>Sejarah</h3>
                    <p>Perjalanan sekolah dari masa awal berdiri hingga berkembang menjadi unggul.</p>
                    <a href="/sejarah" class="btn btn-primary btn-info-link">Buka</a>
                </div>
            </div>

            {{-- KONTAK --}}
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h3>Kontak</h3>
                    <p>Alamat resmi, nomor telepon, email, dan informasi hubungan sekolah.</p>
                    <a href="/contact" class="btn btn-primary btn-info-link">Buka</a>
                </div>
            </div>

        </div>
    </div>

</x-layouts.homepage>
