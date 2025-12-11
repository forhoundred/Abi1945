<x-layouts.homepage title="Kontak Sekolah">

    <style>
        .contact-card {
            border-radius: 16px;
            padding: 25px;
            background: white;
            transition: all 0.3s ease;
            text-align: center;
        }
        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .contact-icon {
            font-size: 2.8rem;
            margin-bottom: 10px;
            color: #0d6efd;
        }
    </style>

    <div class="container py-5">
        <h2 class="mb-3 text-center fw-bold text-white">Kontak Sekolah</h2>

        <div class="row g-4 justify-content-center">

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card">
                    <i class="bi bi-geo-alt-fill contact-icon"></i>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="mb-0">Jl. Masjid Al-Amsir, Leuwinanggung, Kec. Tapos, Kota Depok, Jawa Barat 16456</p>
                </div>
            </div>

            {{-- Telepon --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card">
                    <i class="bi bi-telephone-fill contact-icon"></i>
                    <h5 class="fw-bold">Telepon</h5>
                    <p class="mb-0">0811-1133-007</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card">
                    <i class="bi bi-envelope-fill contact-icon"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="mb-0">smantujuhdepok@gmail.com</p>
                </div>
            </div>

            {{-- Website --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card">
                    <i class="bi bi-globe2 contact-icon"></i>
                    <h5 class="fw-bold">Website</h5>
                    <a href="http://www.sman7depok.sch.id" target="_blank">
                        sman7depok.sch.id
                    </a>
                </div>
            </div>

        </div>

        {{-- Google Maps --}}
        <div class="mt-5">
            <h3 class="text-center fw-bold mb-3 text-white">Lokasi Sekolah</h3>

            <div class="map-container shadow rounded" style="overflow:hidden; height:400px;">
                <iframe 
                    width="100%" 
                    height="100%" 
                    frameborder="0" 
                    style="border:0;"
                    allowfullscreen
                    loading="lazy"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.000000000000!2d106.9102033!3d-6.397125!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e9abcdef1234%3A0xabcdef9876543210!2sSMA%20Negeri%207%20Kota%20Depok!5e0!3m2!1sid!2sid!4v0000000000000
">
                </iframe>
            </div>
        </div>

    </div>

</x-layouts.homepage>
