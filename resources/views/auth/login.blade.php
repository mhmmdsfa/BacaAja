<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Profesional Perpustakaan Digital</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            overflow-x: hidden;
        }
        .auth-wrapper {
            min-height: 100vh;
        }
        /* Bagian Gambar Kiri */
        .bg-image-side {
            background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2000&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            position: relative;
        }
        .bg-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(37,99,235,0.85) 0%, rgba(17,24,39,0.95) 100%);
        }
        /* Bagian Form Kanan */
        .form-container {
            max-width: 450px;
            width: 100%;
            padding: 2rem;
        }
        .form-floating > label {
            color: #6b7280;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 1rem 0.75rem;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }
        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(37, 99, 235, 0.3);
        }
        .brand-logo {
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 auth-wrapper">

            <div class="col-lg-6 d-none d-lg-flex bg-image-side align-items-center justify-content-center">
                <div class="bg-overlay"></div>
                <div class="position-relative text-white px-5 z-1" data-aos="fade-up" data-aos-duration="1000">
                    <a href="#" class="brand-logo mb-4 d-block"><i class="fa-solid fa-book-open-reader me-2"></i>BacaAja.</a>
                    <h1 class="display-5 fw-bold mb-3">Jendela Dunia<br>di Ujung Jari Anda.</h1>
                    <p class="lead fw-light opacity-75">Akses ribuan koleksi buku digital dengan mudah dan cepat. Tingkatkan literasi di mana saja dan kapan saja.</p>
                </div>
            </div>

            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="form-container" data-aos="fade-left" data-aos-duration="1000">

                    <div class="text-center mb-5">
                        <h2 class="fw-bold text-dark">Selamat Datang!</h2>
                        <p class="text-muted">Silakan masuk menggunakan akun Anda.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 p-3 text-sm border-0 shadow-sm">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>Kredensial tidak valid. Silakan coba lagi.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-floating mb-4">
                            <input type="email" class="form-control" id="emailInput" name="email" placeholder="nama@email.com" required autofocus>
                            <label for="emailInput"><i class="fa-regular fa-envelope me-2"></i>Alamat Email</label>
                        </div>

                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="passwordInput" name="password" placeholder="Password" required>
                            <label for="passwordInput"><i class="fa-solid fa-lock me-2"></i>Kata Sandi</label>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label text-muted small" for="rememberMe">Ingat Saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-4">Masuk ke Dashboard <i class="fa-solid fa-arrow-right ms-2"></i></button>

                        <div class="text-center">
                            <span class="text-muted">Belum memiliki akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold" style="color: #2563eb;">Daftar Sekarang</a></span>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init();</script>
</body>
</html>