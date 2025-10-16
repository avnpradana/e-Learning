<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Home</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="{{ asset('assets2/img/favicon.ico') }}" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Handlee&family=Nunito&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="{{ asset('assets2/lib/flaticon/font/flaticon.css') }}" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets2/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets2/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">

    <!-- Bootstrap JS Bundle (include Popper.js) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets2/css/style.css') }}" rel="stylesheet">
    <style>
        .modal-content {
            border-radius: 10px;
            /* Rounded corners */
        }

        .modal-header {
            background-color: #f8f9fa;
            /* Light background for header */
        }

        .modal-body {
            padding: 20px;
            /* More padding for body */
        }

        .list-group-item {
            border: none;
            /* Remove border from list items */
        }

    </style>
    <!-- Tambahkan di <head> -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Navbar Start -->
    <div class="container-fluid bg-light position-relative shadow">
        <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0 px-lg-5">


            <!-- Aplikasikan ke elemen -->
            <a href="" class="navbar-brand text-secondary"
                style="font-family: 'Poppins', sans-serif; font-size: 32px; font-weight:600;">
                <span class="text-primary">KelasKita</span>
            </a>

            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav font-weight-bold mx-auto py-0">
                    <a href="{{ route('home.index') }}"
                        class="nav-item nav-link {{ Request::is('/') ? 'active' : '' }}">Home</a>

                    <a href="{{ route('kelass.index') }}"
                        class="nav-item nav-link {{ Request::is('kelas*') ? 'active' : '' }}">Classes</a>

                    <a href="{{ route('guru.index') }}"
                        class="nav-item nav-link {{ Request::is('guru*') ? 'active' : '' }}">Teachers</a>

                    <a href="{{ route('frontend.podcast') }}" class="nav-item nav-link">Gallery</a>
                </div>

                @guest
                <a href="{{ route('login') }}" class="btn btn-primary px-4">Join Class</a>
                @else
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger px-4">Logout</button>
                </form>
                @endauth

            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    @yield('kontenfrontend')

    <!-- Footer Start -->
    <div class="container-fluid bg-secondary text-white mt-5 py-5 px-sm-3 px-md-5">
        <div class="row pt-5">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="/" class="navbar-brand font-weight-bold text-primary m-0 mb-4 p-0"
                    style="font-size: 40px; line-height: 40px;">
                    <i class="fas fa-graduation-cap"></i>
                    <span class="text-white">Kelaskita</span>
                </a>
                <p>Kelaskita adalah platform e-learning modern yang dirancang untuk mendukung pembelajaran online secara
                    interaktif dan mudah diakses kapan saja dan di mana saja.</p>
                <div class="d-flex justify-content-start mt-4">
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px;" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px;" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px;" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary rounded-circle text-center mr-2 px-0"
                        style="width: 38px; height: 38px;" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="text-primary mb-4">Kontak Kami</h3>
                <div class="d-flex">
                    <h4 class="fa fa-map-marker-alt text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Alamat</h5>
                        <p>Jl. Pendidikan No.123, Karanganyar, Indonesia</p>
                    </div>
                </div>
                <div class="d-flex">
                    <h4 class="fa fa-envelope text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Email</h5>
                        <p>support@kelaskita.com</p>
                    </div>
                </div>
                <div class="d-flex">
                    <h4 class="fa fa-phone-alt text-primary"></h4>
                    <div class="pl-3">
                        <h5 class="text-white">Telepon</h5>
                        <p>+62 812 3456 7890</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="text-primary mb-4">Navigasi Cepat</h3>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white mb-2" href="/"><i class="fa fa-angle-right mr-2"></i>Beranda</a>
                    <a class="text-white mb-2" href="/tentang"><i class="fa fa-angle-right mr-2"></i>Tentang Kami</a>
                    <a class="text-white mb-2" href="/kelas"><i class="fa fa-angle-right mr-2"></i>Kelas</a>
                    <a class="text-white mb-2" href="/pengajar"><i class="fa fa-angle-right mr-2"></i>Pengajar</a>
                    <a class="text-white mb-2" href="/blog"><i class="fa fa-angle-right mr-2"></i>Blog</a>
                    <a class="text-white" href="/kontak"><i class="fa fa-angle-right mr-2"></i>Kontak</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h3 class="text-primary mb-4">Newsletter</h3>
                <form action="#">
                    <div class="form-group">
                        <input type="text" class="form-control border-0 py-4" placeholder="Nama Anda" required />
                    </div>
                    <div class="form-group">
                        <input type="email" class="form-control border-0 py-4" placeholder="Email Anda" required />
                    </div>
                    <div>
                        <button class="btn btn-primary btn-block border-0 py-3" type="submit">Langganan</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="container-fluid pt-5" style="border-top: 1px solid rgba(23, 162, 184, .2);">
            <p class="m-0 text-center text-white">
                &copy; <a class="text-primary font-weight-bold" href="#">Kelaskita</a>. All Rights Reserved.
                Dibuat dengan ❤ oleh <a class="text-primary font-weight-bold" href="https://htmlcodex.com"
                    target="_blank">HTML Codex</a>
            </p>
        </div>
    </div>

    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary p-3 back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets2/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets2/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets2/lib/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets2/lib/lightbox/js/lightbox.min.js') }}"></script>

    <!-- Contact Javascript File -->
    <script src="{{ asset('assets2/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('assets2/mail/contact.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('assets2/js/main.js') }}"></script>
</body>

</html>
