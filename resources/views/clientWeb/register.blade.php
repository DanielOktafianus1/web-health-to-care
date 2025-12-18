<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care to Share - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f7f8fa;
            font-family: 'Roboto', sans-serif;
        }

        .register-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .form-floating input:focus,
        .form-floating textarea:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.25);
        }

        .btn-primary {
            background-color: #1a73e8;
            border-color: #1a73e8;
        }

        .btn-primary:hover {
            background-color: #155ab6;
            border-color: #155ab6;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <h2 class="text-center fw-bold" style="color:#1a73e8;">Register</h2>
        <p class="mb-4 text-center">
            Selamat datang! Silakan isi data di bawah untuk membuat akun Anda dan mulai menikmati layanan kami dengan
            mudah dan aman.
        </p>
        <br>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form id="registerForm" method="POST" action="{{ route('actRegisterClient') }}">
            @csrf
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="fullname" name="name"
                            placeholder="Nama Lengkap" required>
                        <label for="fullname">Nama Lengkap</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Email Aktif" required>
                        <label for="email">Email Aktif</label>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6 position-relative">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Password" required>
                        <label for="password">Password</label>
                    </div>
                    <button type="button" class="btn btn-sm  position-absolute top-50 end-0 translate-middle-y me-2"
                        onclick="togglePassword('password')">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="col-md-6 position-relative">
                    <div class="form-floating">
                        <input type="password" class="form-control" id="confirmPassword" name="password_confirmation"
                            placeholder="Konfirmasi Password" required>
                        <label for="confirmPassword">Konfirmasi Password</label>
                    </div>
                    <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2"
                        onclick="togglePassword('confirmPassword')">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>


            <div class="mb-3">
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Alamat" id="address" name="alamat" style="height: 100px;" required></textarea>
                    <label for="address">Alamat</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 p-3">Daftar</button>
        </form>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = event.currentTarget.querySelector('i');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Alert sukses --}}
    @if (session('successRegister'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `{{ session('successRegister') }}`,
                showCancelButton: true, // tombol tambahan
                confirmButtonText: 'OK', // tombol utama
                cancelButtonText: 'Hubungi Admin', // tombol kedua
                confirmButtonColor: '#1a73e8',
                cancelButtonColor: '#25D366'
            }).then((result) => {
                if (result.isDismissed) {
                    window.open('https://wa.me/6285718447093', '_blank');
                }

                if (result.isConfirmed) {
                    window.open("{{ route('loginClient') }}", '_blank');
                }
            });
        </script>
    @endif

    {{-- Alert gagal dari controller --}}
    @if (session('failedRegister'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('failedRegister') }}',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif

</body>

</html>
