<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store oleh Muhamad Afif</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            display: flex;
            height: 100vh;
            background: #800000;
            color: #e0e0e0;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            padding: 20px;
        }

        .content-wrapper {
            display: flex;
            background: rgba(30, 30, 30, 0.9);
            border-radius: 16px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
            overflow: hidden;
            animation: fadeIn 1s ease-in-out forwards;
        }

        .left, .right {
            flex: 1;
            padding: 40px;
        }

        .left {
            text-align: center;
        }

        .left h1 {
            font-size: 42px;
            font-weight: 700;
            color: #FFD700;
            margin-bottom: 15px;
            opacity: 0;
            animation: fadeInText 1s ease-in-out forwards;
            animation-delay: 0.3s;
        }

        .left p {
            font-size: 18px;
            color: #ccc;
            margin-bottom: 20px;
            opacity: 0;
            animation: fadeInText 1s ease-in-out forwards;
            animation-delay: 0.5s;
        }

        .right {
            background: #1e1e1e;
            text-align: center;
        }

        .form-container {
            max-width: 300px;
            margin: 0 auto;
            opacity: 0;
            animation: fadeInText 1s ease-in-out forwards;
            animation-delay: 0.7s;
        }

        .form-container h3 {
            font-size: 22px;
            font-weight: 600;
            color: #FFD700;
            margin-bottom: 30px;
        }

        .btn-auth {
            display: block;
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
            text-align: center;
        }

        .btn-login {
            background-color: #FFD700;
            color: #000;
        }

        .btn-login:hover {
            background-color: #e6c200;
        }

        .btn-register {
            background-color: #800000;
        }

        .btn-register:hover {
            background-color: #660000;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInText {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content-wrapper">
            <div class="left">
                <h1>Selamat Datang di Game Store</h1>
                <p>Nikmati pengalaman bermain game terbaik dengan penawaran harga terjangkau!</p>
            </div>
            <div class="right">
                <div class="form-container">
                    <h3>Login atau Daftar</h3>
                    <a href="{{ route('login') }}" class="btn-auth btn-login">Login</a>
                    <a href="{{ route('register') }}" class="btn-auth btn-register">Daftar</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        Swal.fire({
            icon: 'info',
            title: 'Selamat Datang di Game Store!',
            text: 'Ayo mulai petualangan gamemu sekarang.',
            confirmButtonText: 'Mulai',
            confirmButtonColor: '#FFD700'
        });
    </script>
</body>
</html>
