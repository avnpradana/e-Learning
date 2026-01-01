@extends('layoutfrontend')
@section('kontenfrontend')

<div class="container-fluid bg-primary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
        <h3 class="display-3 font-weight-bold text-white">Our Classes</h3>
        <div class="d-inline-flex text-white">
            <p class="m-0"><a class="text-white" href="assets2/index.html">Home</a></p>
            <p class="m-0 px-2">/</p>
            <p class="m-0">Our Classes</p>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- About Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <img class="img-fluid rounded mb-5 mb-lg-0"
                    src="{{ $kelas->avatar ? asset('storage/'.$kelas->avatar) : asset('assets/img/default-avatar.png') }}"
                    alt="">
            </div>

            <div class="col-lg-7">
                <p class="section-title pr-5"><span class="pr-2">Learn About Us</span></p>
                <h1 class="mb-4">{{ $kelas->nama_kelas }}</h1>
                <p>{{ $kelas->deskripsi }}</p>
                {{-- <div class="row pt-2 pb-4">
                    <div class="col-6 col-md-4">
                        <img class="img-fluid rounded" src="{{ asset('assets2/img/about-2.jpg') }}" alt="">
            </div>
            <div class="col-6 col-md-8">
                <ul class="list-inline m-0">
                    <li class="py-2 border-top border-bottom"><i class="fa fa-check text-primary mr-3"></i>Labore eos
                        amet dolor amet diam</li>
                    <li class="py-2 border-bottom"><i class="fa fa-check text-primary mr-3"></i>Etsea et sit
                        dolor amet ipsum</li>
                    <li class="py-2 border-bottom"><i class="fa fa-check text-primary mr-3"></i>Diam dolor diam
                    </li>
                </ul>
            </div>
        </div> --}}
    </div>


</div>
</div>
</div>
<!-- About End -->

<!-- Facilities Start -->
<div class="container-fluid pt-5">

    <div class="container pb-3">
        <div class="row">
            @foreach ($kelasmapel as $mapel)
            <div class="col-lg-4 col-md-6 pb-4">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body d-flex">
                        <div class="mr-3 d-flex align-items-start">
                           <i class="flaticon-047-backpack h1 font-weight-normal text-primary mb-3"></i>
                        </div>
                        <div>
                            <h5 class="card-title text-dark font-weight-bold mb-2">{{ $mapel->nama_mapel }}</h5>
                            <p class="text-muted small mb-3">{{ $mapel->deskripsi }}</p>
                        </div>
                    </div>

                   <div class="card-footer bg-light px-4 py-3 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user-tie text-primary me-2"></i>
                                <span class="text-muted small">Guru Pengampu</span>
                            </div>
                            <span class="text-dark fw-semibold small">
                                {{ $mapel->guru->name ?? 'Guru Tidak Diketahui' }}
                            </span>
                        </div>
                    </div>



                    <div class="px-4 pb-4">
                        <a href="{{ route('kelas.detail', ['id' => $mapel->id]) }}" class="btn btn-primary btn-block mt-3">Lihat detail mapel</a>
                    </div>
                </div>
            </div>

            @endforeach
        </div>

    </div>
</div>
<!-- Facilities Start -->

<!-- Team Start -->
<div class="container-fluid pt-5">
    <div class="container">
        <div class="text-center pb-2">
            <p class="section-title px-5"><span class="px-2">Our Teachers</span></p>
            <h1 class="mb-4">Meet Our Teachers</h1>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 text-center team mb-5">
                <div class="position-relative overflow-hidden mb-4" style="border-radius: 100%;">
                    <img class="img-fluid w-100" src="{{ asset('assets2/img/team-1.jpg') }}" alt="">
                    <div
                        class="team-social d-flex align-items-center justify-content-center w-100 h-100 position-absolute">
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light text-center px-0" style="width: 38px; height: 38px;" href="#"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <h4>Julia Smith</h4>
                <i>Music Teacher</i>
            </div>
            <div class="col-md-6 col-lg-3 text-center team mb-5">
                <div class="position-relative overflow-hidden mb-4" style="border-radius: 100%;">
                    <img class="img-fluid w-100" src="{{ asset('assets2/img/team-2.jpg') }}" alt="">
                    <div
                        class="team-social d-flex align-items-center justify-content-center w-100 h-100 position-absolute">
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light text-center px-0" style="width: 38px; height: 38px;" href="#"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <h4>Jhon Doe</h4>
                <i>Language Teacher</i>
            </div>
            <div class="col-md-6 col-lg-3 text-center team mb-5">
                <div class="position-relative overflow-hidden mb-4" style="border-radius: 100%;">
                    <img class="img-fluid w-100" src="{{ asset('assets2/img/team-3.jpg') }}" alt="">
                    <div
                        class="team-social d-flex align-items-center justify-content-center w-100 h-100 position-absolute">
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light text-center px-0" style="width: 38px; height: 38px;" href="#"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <h4>Mollie Ross</h4>
                <i>Dance Teacher</i>
            </div>
            <div class="col-md-6 col-lg-3 text-center team mb-5">
                <div class="position-relative overflow-hidden mb-4" style="border-radius: 100%;">
                    <img class="img-fluid w-100" src="{{ asset('assets2/img/team-4.jpg') }}" alt="">
                    <div
                        class="team-social d-flex align-items-center justify-content-center w-100 h-100 position-absolute">
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light text-center mr-2 px-0" style="width: 38px; height: 38px;"
                            href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light text-center px-0" style="width: 38px; height: 38px;" href="#"><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <h4>Donald John</h4>
                <i>Art Teacher</i>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->
@endsection
