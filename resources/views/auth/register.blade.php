<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Profesional Perpustakaan Digital</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #ffffff; overflow-x: hidden; }
        .auth-wrapper { min-height: 100vh; }

        /* Bagian Gambar Kiri */
        .bg-image-side {
            background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=2000&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            position: relative;
        }
        .bg-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.85) 0%, rgba(17, 24, 39, 0.95) 100%);
        }

        /* Bagian Form Kanan */
        .form-container { max-width: 600px; width: 100%; padding: 3rem 2rem; }
        .form-floating > label { color: #6b7280; font-size: 0.9rem; }
        .form-control { border-radius: 10px; border: 1px solid #e5e7eb; }
        .form-control:focus { border-color: #10b981; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }

        .btn-success {
            background-color: #10b981; border-color: #10b981; border-radius: 10px; padding: 12px;
            font-weight: 600; letter-spacing: 0.5px; transition: all 0.3s ease;
        }
        .btn-success:hover {
            background-color: #059669; transform: translateY(-2px); box-shadow: 0 8px 15px rgba(16, 185, 129, 0.3);
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0 auth-wrapper">

            <div class="col-lg-5 d-none d-lg-flex bg-image-side align-items-center justify-content-center">
                <div class="bg-overlay"></div>
                <div class="position-relative text-white px-5 z-1" data-aos="fade-up" data-aos-duration="1000">
                    <h1 class="display-5 fw-bold mb-3">Bergabung Bersama Kami.</h1>
                    <p class="lead fw-light opacity-75">Daftarkan diri Anda untuk mendapatkan akses penuh ke fasilitas perpustakaan digital BacaAja.</p>
                </div>
            </div>

            <div class="col-lg-7 d-flex align-items-center justify-content-center bg-white py-5">
                <div class="form-container" data-aos="fade-left" data-aos-duration="1000">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-dark">Buat Akun Baru</h2>
                        <p class="text-muted">Lengkapi data diri Anda di bawah ini</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-3 p-3 text-sm border-0 shadow-sm">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="usernameInput" name="Username" placeholder="Username" required autofocus>
                                    <label for="usernameInput">Username</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="namaInput" name="NamaLengkap" placeholder="Nama Lengkap" required>
                                    <label for="namaInput">Nama Lengkap</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="email" class="form-control" id="emailInput" name="email" placeholder="nama@email.com" required>
                            <label for="emailInput">Alamat Email</label>
                        </div>

                        <div class="form-floating mb-3">
                            <textarea class="form-control" id="alamatInput" name="Alamat" placeholder="Alamat Lengkap" style="height: 100px" required></textarea>
                            <label for="alamatInput">Alamat Tempat Tinggal</label>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="passInput" name="password" placeholder="Password" required>
                                    <label for="passInput">Kata Sandi</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="passConfirmInput" name="password_confirmation" placeholder="Konfirmasi Password" required>
                                    <label for="passConfirmInput">Konfirmasi Sandi</label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-4">Daftar Akun Sekarang <i class="fa-solid fa-user-plus ms-2"></i></button>

                        <div class="text-center">
                            <span class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: #10b981;">Masuk di sini</a></span>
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