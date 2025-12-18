@extends('clientWeb.base')
@section('clientContent')
    <div style="height: 150px"></div>
    <div class="mx-auto mb-3" style="max-width: 700px; width: 100%;">
        <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3 border-white rounded-pill px-4">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        {{-- Alert Error --}}
        @if (session('fail'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('fail') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                <strong>Periksa kembali inputan Anda:</strong>
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>
    <div class="d-flex justify-content-center mb-5">
        <div class="card shadow-sm border-0 rounded-4 p-4" style="max-width: 700px; width: 100%;">

            <form id="editUserForm" action="{{ route('editProfileClientAct', $user->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <h4 class="fw-bold mb-4 text-center">Edit Profil Pengguna</h4>

                <div class="text-center mb-4">
                    {{-- Foto Profil --}}
                    <div class="rounded-circle overflow-hidden mx-auto border" style="width: 120px; height: 120px;">
                        <img id="previewImage"
                            src="{{ $user->prflImg ? asset('images/users/' . $user->prflImg) : asset('staticImages/noprofile.jpeg') }}"
                            class="img-fluid" style="object-fit: cover; width:100%; height:100%;">
                    </div>

                    {{-- Tombol Ganti Foto --}}
                    <label class="btn btn-outline-primary btn-sm mt-3">
                        <i class="bi bi-camera"></i> Ganti Foto
                        <input type="file" name="prflImg" id="imageInput" form="editUserForm" hidden accept="image/*">
                    </label>
                </div>

                {{-- Form --}}

                <div class="">

                    <div class="row mb-4">
                        {{-- Name --}}
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                                required>
                        </div>

                        {{-- Email --}}
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}" required>
                        </div>

                    </div>

                    <div class="row mb-4">

                        {{-- Password --}}
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Kosongkan jika tidak diganti">

                                <span class="input-group-text" onclick="togglePassword('password', 'iconPassword')"
                                    style="cursor:pointer;">
                                    <i class="bi bi-eye-slash" id="iconPassword"></i>
                                </span>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="form-control" placeholder="Ulangi password baru">

                                <span class="input-group-text"
                                    onclick="togglePassword('password_confirmation', 'iconPassword2')"
                                    style="cursor:pointer;">
                                    <i class="bi bi-eye-slash" id="iconPassword2"></i>
                                </span>
                            </div>
                        </div>

                    </div>

                    <div class="row mb-4">
                        {{-- Phone --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">No. Telepon</label>
                            <input type="number" min="0" name="phone" class="form-control"
                                value="{{ old('phone', $user->phone) }}">
                        </div>
                    </div>

                    <div class="row mb-4 ">
                        {{-- Address --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                    </div>

                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-primary px-5 py-2 rounded-pill fw-bold">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

    @if ($patient)
        <div class="d-flex justify-content-center mt-5 mb-5 " id="patient">
            <div class="card shadow-sm border-0 rounded-4 w-100 p-4" style="max-width: 700px; width: 100%;">

                <h4 class="fw-bold mb-4 text-center">Edit Data Pasien</h4>

                <form action="{{ route('patients.update', $patient->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama & Status --}}
                    <div class="row mb-4">
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control"
                                value="{{ old('nama_lengkap', $patient->nama_lengkap) }}" required>
                            @error('nama_lengkap')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Status Keluarga</label>
                            <select name="status_keluarga" class="form-select" required>
                                <option value="">Pilih Status</option>
                                <option value="Ayah" {{ $patient->status_keluarga == 'Ayah' ? 'selected' : '' }}>Ayah
                                </option>
                                <option value="Ibu" {{ $patient->status_keluarga == 'Ibu' ? 'selected' : '' }}>Ibu
                                </option>
                            </select>
                            @error('status_keluarga')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Gender & Birthdate --}}
                    <div class="row mb-4">
                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $patient->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="Perempuan" {{ $patient->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-12 col-lg-6">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control"
                                value="{{ old('tanggal_lahir', $patient->tanggal_lahir) }}" required>
                            @error('tanggal_lahir')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Address --}}
                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Alamat</label>
                            <textarea name="address" class="form-control" rows="3">{{ old('address', $patient->address) }}</textarea>
                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button class="btn btn-primary px-5 py-2 rounded-pill fw-bold">
                            Simpan Perubahan
                        </button>
                    </div>

                    <input type="hidden" name="id_user" class="form-control" value="{{ $user->id }}" required>
                </form>

            </div>
        </div>
    @endif
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const imageInput = document.getElementById("imageInput");
            const previewImage = document.getElementById("previewImage");

            imageInput.addEventListener("change", function() {
                const file = this.files[0];
                if (file) {
                    previewImage.src = URL.createObjectURL(file);
                }
            });
        });

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = "password";
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
@endsection
