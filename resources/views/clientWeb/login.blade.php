<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Care to Share - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #ffffff;
        }

        .field-group {
            position: relative;
            margin-bottom: 24px;

        }

        .float-label {
            position: absolute;
            left: 16px;
            top: 14px;
            font-size: 16px;
            color: #6c757d;
            pointer-events: none;
            transition: all .2s ease;
        }

        .form-control:focus+.float-label,
        .form-control:not(:placeholder-shown)+.float-label {
            top: -10px;
            left: 12px;
            font-size: 12px;
            background: white;
            padding: 0 4px;
            color: #0d6efd;
        }

        .login-box {
            width: 400px;
            max-width: 90%;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="login-box p-4">

        <div class="text-center mb-4">
            <h1 class="fw-bold fs-2 mb-1">Masuk</h1>
            <p class="text-muted">Gunakan akun Anda</p>
        </div>


        <form method="POST" action="{{ route('actLoginClient') }}">
            @csrf
            <div class="field-group">
                <input type="email" name="email" class="form-control form-control-lg" placeholder=" " required />
                <label class="float-label">Email</label>
            </div>

            <div class="field-group">
                <input type="password" name="password" class="form-control form-control-lg" placeholder=" " required />
                <label class="float-label">Kata Sandi</label>
            </div>

            <button class="btn btn-primary btn-lg w-100 mb-3">Masuk</button>

            <div>
                <p>Belum punya akun? <a href="{{ route('registerClient') }}"
                        class="text-primary text-decoration-none">Daftar</a> sekarang.
                </p>
            </div>

        </form>

        {{-- Login gagal --}}
        @if ($errors->has('loginFailed'))
            <div class="alert alert-danger">
                {{ $errors->first('loginFailed') }}
            </div>
        @endif

        {{-- Validasi input --}}
        @if ($errors->any() && !$errors->has('loginFailed'))
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @if ($errors->has('accountNotConfirmedYet'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                html: `{{ $errors->first('accountNotConfirmedYet') }}`,
                showCancelButton: true, // tombol tambahan
                confirmButtonText: 'OK', // tombol utama
                cancelButtonText: 'Hubungi Admin', // tombol kedua
                confirmButtonColor: '#1a73e8', // biru
                cancelButtonColor: '#25D366' // hijau WhatsApp
            }).then((result) => {
                if (result.isDismissed) {
                    // Arahkan ke WhatsApp admin
                    window.open('https://wa.me/6285880057519', '_blank');
                }

            });
        </script>
    @endif

</body>

</html>
