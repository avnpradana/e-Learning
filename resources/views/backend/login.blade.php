<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>E-Learning | Login</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Icons -->
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Soft UI CSS -->
    <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css?v=1.1.0') }}" rel="stylesheet" />
</head>

<body class="bg-gray-100">

<main class="main-content mt-0">
    <section>
        <div class="page-header min-vh-100">
            <div class="container">
                <div class="row">

                    <!-- LOGIN FORM -->
                    <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                        <div class="card card-plain mt-8">

                            <div class="card-header pb-0 text-start bg-transparent">
                                <h3 class="fw-bold text-info text-gradient">
                                    E-Learning
                                </h3>
                                <p class="mb-0 text-muted">
                                    Masuk untuk mengakses kelas dan materi pembelajaran
                                </p>
                            </div>

                            <div class="card-body">

                                <form method="POST" action="{{ route('login.simpan') }}">
                                    @csrf

                                    {{-- ALERT ERROR --}}
                                    @if(session('alert'))
                                        <div class="alert alert-danger text-sm">
                                            {{ session('alert') }}
                                        </div>
                                    @endif

                                    {{-- EMAIL --}}
                                    <label class="form-label">Email</label>
                                    <div class="mb-3">
                                        <input type="email"
                                               name="email"
                                               class="form-control"
                                               placeholder="contoh@email.com"
                                               required>
                                        @error('email')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    {{-- PASSWORD --}}
                                    <label class="form-label">Password</label>
                                    <div class="mb-3">
                                        <input type="password"
                                               name="password"
                                               class="form-control"
                                               placeholder="********"
                                               required>
                                        @error('password')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    {{-- REMEMBER --}}
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" name="remember">
                                        <label class="form-check-label text-sm">Ingat saya</label>
                                    </div>

                                    {{-- BUTTON LOGIN --}}
                                    <div class="text-center">
                                        <button type="submit"
                                                class="btn bg-gradient-info w-100 mt-2">
                                            Masuk
                                        </button>
                                    </div>

                                </form>
                            </div>

                            {{-- FOOTER REGISTER --}}
                            <div class="card-footer text-center pt-0">

                                <p class="text-sm mb-2">
                                    Belum punya akun?
                                </p>

                                {{-- DAFTAR SISWA --}}
                                <a href="{{ route('register') }}"
                                   class="btn btn-outline-info w-100 mb-2">
                                    Daftar sebagai Siswa
                                </a>

                                {{-- DAFTAR GURU --}}
                                <a href="{{ route('register.guru') }}"
                                   class="text-info text-gradient fw-semibold small">
                                    Daftar sebagai Guru
                                </a>

                            </div>

                        </div>
                    </div>

                    <!-- IMAGE / ILLUSTRATION -->
                    <div class="col-md-6">
                        <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                            <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                                 style="background-image:url('{{ asset('assets/img/curved-images/curved6.jpg') }}')">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</main>

<!-- JS -->
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/soft-ui-dashboard.min.js?v=1.1.0') }}"></script>

</body>
</html>
