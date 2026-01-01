<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">

    <title>Register Guru | E-Learning</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />

    <!-- Icons -->
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- CSS -->
    <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
</head>

<body>

<main class="main-content mt-0">
    <section class="min-vh-100 mb-8">

        {{-- HEADER --}}
        <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg"
             style="background-image: url('../assets/img/curved-images/curved14.jpg');">
            <span class="mask bg-gradient-info opacity-6"></span>

            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center mx-auto">
                        <h2 class="text-white mb-2 mt-5">Daftar Sebagai Guru</h2>
                        <p class="text-lead text-white">
                            Buat akun guru untuk mengelola kelas, membagikan materi,
                            dan membimbing siswa secara online.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM --}}
        <div class="container">
            <div class="row mt-lg-n10 mt-md-n11 mt-n10">
                <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
                    <div class="card z-index-0">
                        <div class="card-body">

                            <form action="{{ route('register.guru') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <input type="text"
                                           class="form-control"
                                           placeholder="Nama Guru"
                                           name="name"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="email"
                                           class="form-control"
                                           placeholder="Email"
                                           name="email"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="password"
                                           class="form-control"
                                           placeholder="Password"
                                           name="password"
                                           required>
                                </div>

                                <div class="text-center">
                                    <button type="submit"
                                            class="btn bg-gradient-info w-100 my-4 mb-2">
                                        Daftar Guru
                                    </button>
                                </div>

                                <p class="text-sm mt-3 mb-0 text-center">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}"
                                       class="text-info font-weight-bolder">
                                        Login di sini
                                    </a>
                                </p>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</main>

<!-- Core JS -->
<script src="../assets/js/core/popper.min.js"></script>
<script src="../assets/js/core/bootstrap.min.js"></script>
<script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
<script src="../assets/js/soft-ui-dashboard.min.js?v=1.1.0"></script>

</body>
</html>
