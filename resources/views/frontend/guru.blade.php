@extends('layoutfrontend')

@section('kontenfrontend')
<div class="container-fluid bg-primary mb-5">
      <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
        <h3 class="display-3 font-weight-bold text-white">Our Teachers</h3>
        <div class="d-inline-flex text-white">
          <p class="m-0"><a class="text-white" href="">Home</a></p>
          <p class="m-0 px-2">/</p>
          <p class="m-0">Our Teachers</p>
        </div>
      </div>
    </div>
<div class="container-fluid pt-5">
    <div class="container">
        <div class="text-center pb-2">
            <p class="section-title px-5">
                <span class="px-2">Our Teachers</span>
            </p>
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
@endsection
