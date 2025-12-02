<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Reset & Font */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: #0d0f18 url('/images/bg-game-dark.jpg') no-repeat center/cover;
            color: #e0e6f0;
        }

        /* Overlay (optional untuk kegelapan ekstra) */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: 0;
        }

        /* Container Tengah */
        .auth-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Kartu Otentikasi */
        .auth-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 12px;
            background: rgba(15, 17, 28, 0.95);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
            color: #e0e6f0;
            text-align: center;
        }

        .auth-card h1 {
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
            color: #00ffff;
            text-shadow: 0 0 6px #00ffff88;
        }

        /* Animasi Masuk (opsional) */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-card {
            animation: fadeInUp 0.4s ease-out;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="auth-container">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
