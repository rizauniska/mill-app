<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIKA Millennia</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(circle at 75% 25%, rgba(163, 29, 73, 0.35) 0%, transparent 55%),
                radial-gradient(circle at 15% 45%, rgba(99, 102, 241, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 45% 90%, rgba(147, 197, 253, 0.30) 0%, transparent 60%),
                radial-gradient(circle at 90% 95%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
                #120c1f;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            width: 400px;
            max-width: 90%;
        }

        .card {
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 28px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        .card-header {
            background: transparent;
            border-bottom: none;
            padding-top: 2.5rem;
            padding-bottom: 1.0rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #440b2b 0%, #5865f2 100%);
            border: none;
            padding: 0.85rem;
            border-radius: 12px;
            font-weight: 600;
            color: #fff;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #570f37 0%, #6d79ff 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(88, 101, 242, 0.25);
        }

        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
            color: #f1f5f9;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            box-shadow: none;
            color: #fff;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35);
        }

        .input-group-text {
            border-radius: 0 10px 10px 0;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-left: none;
            cursor: pointer;
        }

        .input-group-text i {
            color: rgba(255, 255, 255, 0.45);
        }

        .input-group .form-control {
            border-right: none;
        }

        .form-check-label {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.4) !important;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        .card-header h3 {
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <div class="card">
            <div class="card-header text-center">
                <div class="mb-3">
                    <img src="{{ asset('images/logo_millennia.png') }}" alt="Logo Klinik Millennia"
                        style="height: 85px; width: auto; object-fit: contain;">
                </div>
                <h3 class="fw-bold mb-1 text-primary"
                    style="font-family: 'Outfit', sans-serif; letter-spacing: -0.5px;">SIKA Millennia</h3>
                <p class="text-muted mb-0" style="font-size: 0.85rem;">Sistem Informasi Klinik & Apotek</p>
            </div>
            <div class="card-body px-4 pb-4">
                {{-- <p class="text-center text-secondary mb-4">Silakan masuk untuk mengakses sistem</p> --}}

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"
                        style="border-radius: 8px;">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        {{-- <label for="login" class="form-label text-secondary fw-medium">Username atau Email</label> --}}
                        <div class="input-group">
                            <span class="input-group-text text-secondary"
                                style="border-radius: 10px 0 0 10px; border-right: none;"><i
                                    class="bi bi-person-fill"></i></span>
                            <input type="text" class="form-control" id="login" name="login"
                                value="{{ old('login') }}" placeholder="username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        {{-- <label for="password" class="form-label text-secondary fw-medium">Kata Sandi</label> --}}
                        <div class="input-group">
                            <span class="input-group-text text-secondary"
                                style="border-radius: 10px 0 0 10px; border-right: none;"><i
                                    class="bi bi-lock-fill"></i></span>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="password" required>
                            <span class="input-group-text text-secondary" id="togglePassword"><i
                                    class="bi bi-eye-slash-fill"></i></span>
                        </div>
                    </div>

                    <div class="d-flex justify-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-secondary fs-7" for="remember">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Password Visibility Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const passwordInput = document.querySelector('#password');
            const toggleIcon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'text') {
                    toggleIcon.classList.remove('bi-eye-slash-fill');
                    toggleIcon.classList.add('bi-eye-fill');
                } else {
                    toggleIcon.classList.remove('bi-eye-fill');
                    toggleIcon.classList.add('bi-eye-slash-fill');
                }
            });
        });
    </script>
</body>

</html>
