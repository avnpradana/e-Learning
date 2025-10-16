@extends('layoutfrontend')
@section('kontenfrontend')
<!-- Header Start -->
<div class="container-fluid bg-primary px-0 px-md-5 mb-5">
    <div class="row align-items-center px-3">
        <div class="col-lg-6 text-center text-lg-left">
            <h4 class="text-white mb-4 mt-5 mt-lg-0">KelasKita</h4>
            <h1 class="display-3 font-weight-bold text-white">Ruang Belajar <br> Kita Semua.</h1>
            <p class="text-white mb-4">
                KelasKita adalah platform e-learning interaktif yang dirancang untuk membangun pengalaman belajar yang kolaboratif, menyenangkan, dan mudah diakses oleh siapa saja. 
                Belajar jadi lebih seru dengan materi berkualitas, latihan soal, video pembelajaran, dan forum diskusi yang mendukung semangat tumbuh bersama.
            </p>
            <a href="" class="btn btn-secondary mt-1 py-3 px-5">Pelajari Lebih Lanjut</a>
        </div>
        <div class="col-lg-6 text-center text-lg-right">
            <img class="img-fluid mt-5" src="assets2/img/elearning2.png" alt="Header Image">
        </div>
    </div>
</div>

<!-- Header End -->

<!-- Soal Belum Dikerjakan Start -->
<div class="container-fluid pt-5">
    <div class="container pb-3">
        <div class="text-center pb-2">
            <p class="section-title px-5"><span class="px-2">Soal Belum Dikerjakan</span></p>
            <h1 class="mb-4">Tugas Ujian yang Belum Kamu Kerjakan</h1>
        </div>
        <div class="row">
            @forelse($soalBelumDikerjakan as $soal)
                <div class="col-lg-4 col-md-6 pb-1">
                    <div class="d-flex bg-light shadow-sm border-top rounded mb-4" style="padding: 30px;">
                        <i class="flaticon-047-backpack h1 font-weight-normal text-primary mb-3"></i>
                        <div class="pl-4">
                            <h4>{{ $soal->judul_soal }}</h4>
                            <p class="m-0">Mapel: {{ $soal->mapel->nama ?? '-' }}<br>
                            Durasi: {{ $soal->waktu_ujian }} menit</p>
                            <a href="{{ route('kerjakanSoal', $soal->id) }}" class="btn btn-sm btn-primary mt-2">Kerjakan Sekarang</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada soal yang belum dikerjakan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Soal Belum Dikerjakan End -->



@if($kelasDisetujui->count())
<div class="container-fluid pt-5">
    <div class="container">
        <div class="text-center pb-4">
            <p class="section-title px-5"><span class="px-2">Kelas Saya</span></p>
            {{-- <h1 class="mb-4">Kelas Saya</h1> --}}
        </div>
        <div class="row">
            @foreach($kelasDisetujui as $kelas)
            <div class="col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <img class="card-img-top rounded-top"
                        src="{{ $kelas->avatar ? asset('storage/'.$kelas->avatar) : asset('assets/img/default-avatar.png') }}"
                        alt="Kelas {{ $kelas->nama_kelas }}">

                    <div class="card-body bg-light text-center p-4 d-flex flex-column">
                        <h4 class="mb-3">{{ $kelas->nama_kelas }}</h4>

                        <div class="d-flex justify-content-center mb-3">
                            <small class="me-3">
                                <i class="fa fa-user text-primary me-1"></i>
                                {{ $kelas->wali_kelas ?? 'Belum ditentukan' }}
                            </small>

                            <small class="me-3">
                                <i class="fa fa-users text-primary me-1"></i>
                                {{ $kelas->jumlah_siswa }} Siswa
                            </small>
                        </div>

                        <p class="mb-4 text-muted">
                            {{ \Illuminate\Support\Str::limit($kelas->deskripsi, 100) }}
                        </p>

                        <a href="{{ route('detailkelas', ['id' => $kelas->id]) }}" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-1"></i> Masuk Kelas
                        </a>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>
</div>
@endif

<!-- Team Start -->
<div class="container-fluid pt-5">
    <div class="container">
        <div class="text-center pb-2">
            <p class="section-title px-5"><span class="px-2">Our Teachers</span></p>
            <h1 class="mb-4">Meet Our Teachers</h1>
        </div>
        <div class="row">
           @forelse($guru as $g)
            <div class="col-md-6 col-lg-3 text-center mb-5">
                <div class="position-relative mx-auto mb-4" style="width: 200px; height: 200px;">
                    <img class="img-fluid rounded-circle"
                        src="{{ $g->avatar ? asset('storage/' . $g->avatar) : asset('assets/img/default-avatar.png') }}"
                        alt="{{ $g->name }}"
                        style="width: 200px; height: 200px; object-fit: cover; aspect-ratio: 1 / 1;">

                    <div
                        class="team-social d-flex align-items-center justify-content-center w-100 h-100 position-absolute">
                        @if($g->twitter)
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px"
                            href="{{ $g->twitter }}">
                            <i class="fab fa-twitter"></i>
                        </a>
                        @endif
                        @if($g->facebook)
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px"
                            href="{{ $g->facebook }}">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        @endif
                        @if($g->linkedin)
                        <a class="btn btn-outline-light text-center px-0" style="width: 38px; height: 38px"
                            href="{{ $g->linkedin }}">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        @endif
                    </div>

                </div>
                <h4>{{ $g->name }}</h4>
                <i>Guru</i>
            </div>

            @empty\
            <div class="col-12 text-center text-muted">
                <p>Belum ada data guru.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Team End -->

<!-- Testimonial Start -->
<div class="container-fluid py-5 bg-white">
    <div class="container p-0">
        <div class="text-center pb-2">
            <p class="section-title px-5"><span class="px-2">Testimoni</span></p>
            <h1 class="mb-4">Apa Kata Orang Tua?</h1>
        </div>
        <div class="owl-carousel testimonial-carousel">
            <div class="testimonial-item px-3">
                <div class="bg-light shadow-sm rounded mb-4 p-4">
                    <h3 class="fas fa-quote-left text-primary mr-3"></h3>
                    Platform Kelaskita sangat membantu anak saya belajar dari rumah. Materi mudah dipahami dan soal-soalnya melatih logika.
                </div>
                <div class="d-flex align-items-center">
                    <img class="rounded-circle" src="assets2/img/testimonial-1.jpg" style="width: 70px; height: 70px;" alt="Image">
                    <div class="pl-3">
                        <h5>Rina Pratiwi</h5>
                        <i>Ibu Rumah Tangga</i>
                    </div>
                </div>
            </div>
            <div class="testimonial-item px-3">
                <div class="bg-light shadow-sm rounded mb-4 p-4">
                    <h3 class="fas fa-quote-left text-primary mr-3"></h3>
                    Saya bisa pantau perkembangan anak lewat fitur soal dan video materi. Sangat interaktif dan edukatif!
                </div>
                <div class="d-flex align-items-center">
                    <img class="rounded-circle" src="assets2/img/testimonial-2.jpg" style="width: 70px; height: 70px;" alt="Image">
                    <div class="pl-3">
                        <h5>Andi Susanto</h5>
                        <i>Guru & Orang Tua</i>
                    </div>
                </div>
            </div>
            <div class="testimonial-item px-3">
                <div class="bg-light shadow-sm rounded mb-4 p-4">
                    <h3 class="fas fa-quote-left text-primary mr-3"></h3>
                    Anak saya lebih semangat belajar karena tampilan kelasnya menarik. Nilai ujian juga bisa langsung dilihat.
                </div>
                <div class="d-flex align-items-center">
                    <img class="rounded-circle" src="assets2/img/testimonial-3.jpg" style="width: 70px; height: 70px;" alt="Image">
                    <div class="pl-3">
                        <h5>Sri Wahyuni</h5>
                        <i>Pegawai Negeri</i>
                    </div>
                </div>
            </div>
            <div class="testimonial-item px-3">
                <div class="bg-light shadow-sm rounded mb-4 p-4">
                    <h3 class="fas fa-quote-left text-primary mr-3"></h3>
                    Sangat cocok untuk pendidikan anak usia dini sampai SD. Fitur videonya sangat membantu saat anak belajar mandiri.
                </div>
                <div class="d-flex align-items-center">
                    <img class="rounded-circle" src="assets2/img/testimonial-4.jpg" style="width: 70px; height: 70px;" alt="Image">
                    <div class="pl-3">
                        <h5>Budi Hartono</h5>
                        <i>Wiraswasta</i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Testimonial End -->


@endsection
