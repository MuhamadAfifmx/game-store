<x-guest-layout>
    <style>
        /* Global Reset & Font */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: #800000; /* maroon background */
            display: flex; justify-content: center; align-items: center;
        }

        /* Login Container */
        .login-container {
            width: 100%; max-width: 400px;
            padding: 40px 32px;
            background: rgba(0, 0, 0, 0.85);
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            color: #e0e6f0;
            animation: fadeInUp 0.8s ease-out;
        }

        /* Title */
        .login-container h2 {
            font-size: 2rem;
            color: #FFD700;
            font-weight: 700;
            text-align: center;
            margin-bottom: 24px;
            text-shadow: 0 0 6px #FFD70088;
        }

        /* Labels & Inputs */
        .login-container label {
            display: block; font-size: 0.9rem; margin-bottom: 6px;
            color: #ccc;
        }
        .login-container input[type="email"],
        .login-container input[type="password"] {
            width: 100%; padding: 12px 14px; margin-bottom: 16px;
            border: none; border-radius: 8px;
            background: #1e1e1e; color: #fff;
            outline: 2px solid transparent;
            transition: outline 0.2s;
        }
        .login-container input:focus {
            outline: 2px solid #FFD700;
            background: #222;
        }

        /* Error Message */
        .error-message { color: #ff6b6b; font-size: 0.8rem; margin-top: -12px; margin-bottom: 12px; }

        /* Remember & Forgot */
        .options {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 20px; font-size: 0.9rem;
        }
        .options label { display: flex; align-items: center; gap: 6px; color: #ccc; }
        .options input[type="checkbox"] { accent-color: #FFD700; }
        .forgot-password { color: #FFD700; text-decoration: none; }
        .forgot-password:hover { color: #fff; }

        /* Login Button */
        .btn-login {
            width: 100%; padding: 12px 0;
            background: #FFD700; color: #000;
            border: none; border-radius: 12px;
            font-weight: 600; font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-login:hover {
            transform: scale(1.03);
            box-shadow: 0 0 20px #FFD70088;
        }

        /* Footer */
        .form-footer { margin-top: 20px; text-align: center; font-size: 0.9rem; color: #ccc; }
        .form-footer a { color: #FFD700; font-weight: 600; text-decoration: none; }
        .form-footer a:hover { color: #fff; }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="login-container">
        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf
            <h2>Login Game Store</h2>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Email -->
            <div>
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="error-message" />
            </div>

            <!-- Password -->
            <div>
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="error-message" />
            </div>

          

            <!-- Login Button -->
            <button type="submit" class="btn-login">Login</button>

            <!-- Register Link -->
            <div class="form-footer">
                Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
            </div>
        </form>
    </div>
</x-guest-layout>
