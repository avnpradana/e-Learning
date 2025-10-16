<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $ujian->judul_soal }}</title>
    <!-- Styles tetap sama seperti yang kamu punya -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter&family=Poppins:wght@700&display=swap');

        :root {
            --color-bg: #ffffff;
            --color-text: #6b7280;
            --color-primary: #111827;
            --color-accent: #111827;
            --color-accent-hover: #374151;
            --color-card-bg: #f9fafb;
            --color-shadow: rgba(0, 0, 0, 0.05);
            --border-radius: 0.75rem;
            --transition-fast: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --max-width: 1200px;
        }

        /* Reset */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen,
                Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
            font-size: 17px;
        }

        a {
            color: var(--color-accent);
            text-decoration: none;
            transition: color var(--transition-fast);
        }

        a:hover,
        a:focus {
            color: var(--color-accent-hover);
            outline: none;
        }

        /* Container */
        .container {
            max-width: var(--max-width);
            margin-left: auto;
            margin-right: auto;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        /* Header */
        header {
            position: sticky;
            top: 0;
            background: var(--color-bg);
            border-bottom: 1px solid #e5e7eb;
            z-index: 1000;
        }

        nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: var(--max-width);
            margin: 0 auto;
            padding: 1rem 1rem;
        }

        .logo {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--color-primary);
            user-select: none;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
        }

        .nav-links a {
            font-weight: 600;
            font-size: 1rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
            transition: background-color var(--transition-fast), color var(--transition-fast);
        }

        .nav-links a:hover,
        .nav-links a:focus {
            background-color: #f3f4f6;
            color: var(--color-primary);
            outline: none;
        }

        /* Hero */
        .hero {
            text-align: center;
            padding: 6rem 1rem 4rem;
        }

        .hero h1 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 48px;
            color: var(--color-primary);
            margin-bottom: 1rem;
            line-height: 1.1;
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--color-text);
            max-width: 640px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 2.5rem;
        }

        .btn-primary {
            background-color: var(--color-primary);
            color: white;
            font-weight: 700;
            font-size: 1.125rem;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            user-select: none;
            transition: background-color var(--transition-fast), transform var(--transition-fast);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--color-accent-hover);
            outline: none;
            transform: scale(1.05);
        }

        /* Quiz card */
        main {
            padding-bottom: 4rem;
        }

        .quiz-card {
            background-color: var(--color-card-bg);
            box-shadow: 0 15px 25px var(--color-shadow);
            border-radius: var(--border-radius);
            max-width: 720px;
            margin: 2rem auto 0 auto;
            padding: 2.5rem 3rem;
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        fieldset {
            border: none;
            padding: 0;
            margin: 0;
        }

        legend {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            color: var(--color-primary);
            margin-bottom: 1rem;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        input[type="radio"] {
            display: none;
        }

        label {
            background-color: white;
            border: 2px solid #d1d5db;
            border-radius: var(--border-radius);
            padding: 0.85rem 1.5rem;
            font-size: 1rem;
            color: var(--color-primary);
            cursor: pointer;
            user-select: none;
            transition:
                background-color var(--transition-fast),
                border-color var(--transition-fast),
                color var(--transition-fast),
                transform var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 1rem;
        }

        label:hover,
        label:focus-within {
            border-color: var(--color-primary);
            background-color: #e0e7ff;
            outline: none;
            transform: scale(1.03);
        }

        input[type="radio"]:checked+label {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
            color: white;
            cursor: default;
            transform: none;
        }

        /* Submit button */
        .submit-btn {
            align-self: flex-start;
            background-color: var(--color-primary);
            color: white;
            font-weight: 700;
            padding: 0.75rem 2rem;
            font-size: 1.125rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            user-select: none;
            transition: background-color var(--transition-fast), transform var(--transition-fast);
        }

        .submit-btn:hover,
        .submit-btn:focus {
            background-color: var(--color-accent-hover);
            outline: none;
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 640px) {
            .hero h1 {
                font-size: 36px;
            }

            .quiz-card {
                padding: 2rem;
                margin: 1.5rem 1rem 2rem;
            }

            label {
                font-size: 0.95rem;
                padding: 0.75rem 1rem;
            }

            .submit-btn {
                padding: 0.6rem 1.5rem;
                font-size: 1rem;
            }
        }



        .timer-box {
            background-color: #fef3c7;
            border: 2px solid #fcd34d;
            color: #92400e;
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            font-weight: bold;
            font-size: 1.25rem;
            margin: 1rem auto 0;
            max-width: 720px;
            text-align: center;
        }

        .expired {
            background-color: #fee2e2;
            border-color: #f87171;
            color: #991b1b;
        }

        .navbar-time {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            color: var(--color-primary);
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            background-color: #f3f4f6;
            /* Warna latar belakang */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            /* Bayangan */
            transition: background-color var(--transition-fast);
        }

        .navbar-time:hover {
            background-color: #e0e7ff;
            /* Warna saat hover */
        }

    </style>
</head>

<body>

    <header>
        <nav class="container" aria-label="Primary Navigation">
            <div class="logo" aria-label="Site Logo">QuizMaster</div>
            <div class="nav-links" role="menubar">
                <a href="#" role="menuitem" tabindex="0">Home</a>
                <a href="#" role="menuitem" tabindex="0">About</a>
                <a href="#" role="menuitem" tabindex="0">Contact</a>
            </div>
            <div class="navbar-time" id="timer" data-duration="{{ $ujian->waktu_ujian * 60 }}"
                data-ujian-id="{{ $ujian->id }}">
                Sisa waktu: <span id="time"></span>


    </header>

    <section class="hero container" aria-labelledby="hero-title">
        <h1 id="hero-title">{{ $ujian->judul_soal }}</h1>
        <p>Selamat Mengerjakan</p>
    </section>

    <main class="container" role="main">
        <form id="quizForm" class="quiz-card" action="{{ route('submitJawaban', $ujian->id) }}" method="POST"
            aria-label="Quiz Form">
            @csrf
            @foreach ($ujian->soalDetails as $index => $soal)
            <fieldset>
                <legend>{{ $loop->iteration }}. {{ $soal->pertanyaan }}</legend>
                <div class="options">
                    <input type="radio" id="soal{{ $soal->id }}a" name="jawaban[{{ $soal->id }}]" value="a" required>
                    <label for="soal{{ $soal->id }}a">{{ $soal->pilihan_a }}</label>

                    <input type="radio" id="soal{{ $soal->id }}b" name="jawaban[{{ $soal->id }}]" value="b">
                    <label for="soal{{ $soal->id }}b">{{ $soal->pilihan_b }}</label>

                    <input type="radio" id="soal{{ $soal->id }}c" name="jawaban[{{ $soal->id }}]" value="c">
                    <label for="soal{{ $soal->id }}c">{{ $soal->pilihan_c }}</label>

                    <input type="radio" id="soal{{ $soal->id }}d" name="jawaban[{{ $soal->id }}]" value="d">
                    <label for="soal{{ $soal->id }}d">{{ $soal->pilihan_d }}</label>
                </div>
            </fieldset>
            @endforeach

            <button type="submit" class="submit-btn" aria-label="Submit Quiz">Submit Answers</button>
        </form>
    </main>

    <!-- TIMER SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const timerElement = document.getElementById('timer');
            const timeDisplay = document.getElementById('time');
            const form = document.getElementById('quizForm');

            const durationInSeconds = parseInt(timerElement.dataset.duration); // total waktu ujian (detik)
            const ujianId = "{{ $ujian->id }}"; // ID ujian untuk kunci unik localStorage
            const storageKey = `ujian-start-${ujianId}`;

            // Ambil waktu mulai dari localStorage atau set baru
            let startTime = localStorage.getItem(storageKey);
            if (!startTime) {
                startTime = Date.now(); // waktu sekarang dalam ms
                localStorage.setItem(storageKey, startTime);
            }

            function updateTimer() {
                const now = Date.now();
                const elapsed = Math.floor((now - startTime) / 1000); // dalam detik
                const remaining = durationInSeconds - elapsed;

                if (remaining <= 0) {
                    clearInterval(countdown);
                    timerElement.classList.add('expired');
                    timerElement.textContent = "⏱️ Waktu Habis! Mengirim jawaban...";
                    localStorage.removeItem(storageKey);
                    form.submit();
                } else {
                    const min = String(Math.floor(remaining / 60)).padStart(2, '0');
                    const sec = String(remaining % 60).padStart(2, '0');
                    timeDisplay.textContent = `${min}:${sec}`;
                }
            }

            updateTimer();
            const countdown = setInterval(updateTimer, 1000);
        });

    </script>

</body>

</html>
