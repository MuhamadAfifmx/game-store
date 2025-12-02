<x-guest-layout>
    <style>
        /* Reset & Base */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; font-family: 'Poppins', sans-serif; }
        body {
            background: #800000; /* Maroon background */
            display: flex; justify-content: center; align-items: center;
        }

        /* Register Container */
        .register-container {
            width: 100%; max-width: 400px;
            padding: 40px 32px;
            background: rgba(0, 0, 0, 0.85);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            color: #e0e6f0;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Heading */
        .register-container h2 {
            font-size: 2rem;
            color: #FFD700; /* Yellow accent */
            font-weight: 700;
            text-align: center;
            margin-bottom: 24px;
            text-shadow: 0 0 6px #FFD70088;
        }

        /* Labels & Inputs */
        .register-container label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: #ccc;
        }
        .register-container input[type="text"],
        .register-container input[type="email"],
        .register-container input[type="password"] {
            width: 100%; padding: 12px 14px; margin-bottom: 16px;
            border: none; border-radius: 8px;
            background: #1e1e1e; color: #fff;
            outline: 2px solid transparent;
            transition: outline 0.2s;
        }
        .register-container input:focus {
            outline: 2px solid #FFD700;
            background: #222;
        }

        /* Error Message */
        .error-message { color: #ff6b6b; font-size: 0.8rem; margin-top: -12px; margin-bottom: 12px; }

        /* Register Button */
        .btn-register {
            width: 100%; padding: 12px 0;
            background: #FFD700; /* Yellow button */
            color: #000;
            border: none; border-radius: 12px;
            font-weight: 600; font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-register:hover {
            transform: scale(1.03);
            box-shadow: 0 0 20px #FFD70088;
        }

        /* Footer */
        .form-footer { margin-top: 20px; text-align: center; font-size: 0.9rem; color: #ccc; }
        .form-footer a { color: #FFD700; font-weight: 600; text-decoration: none; }
        .form-footer a:hover { color: #fff; }

        /* Animation */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="register-container">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <h2>Daftar Game Store</h2>

            <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4" :errors="$errors" />

            <!-- Name -->
            <div>
                <label for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="error-message" />
            </div>

            <!-- Email -->
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="error-message" />
            </div>

            <!-- Password -->
            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="error-message" />
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="error-message" />
            </div>

            <!-- Register Button -->
            <button type="submit" class="btn-register">Daftar</button>

            <!-- Login Link -->
            <div class="form-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </form>
    </div>
</x-guest-layout>
