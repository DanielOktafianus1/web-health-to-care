@extends('clientWeb.base')
@section('clientContent')
    <style>
        .modal-dialog-centered {
            min-height: calc(100% - 1rem);
            display: flex;
            align-items: center;
        }
    </style>

    <div style="height: 100px"></div>
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-8">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-4 p-4">

                    <!-- Profile Header -->
                    <div class="text-center mb-4">
                        <div class="rounded-circle overflow-hidden mx-auto"
                            style="width: 120px; height:120px; border:4px solid #0d6efd;">
                            <img src="{{ Auth::user()->prflImg ? asset('images/users/' . Auth::user()->prflImg) : asset('staticImages/noprofile.jpeg') }}"
                                class="w-100 h-100 object-fit-cover" alt="Profile Picture">
                        </div>

                        <h3 class="mt-3 fw-semibold">{{ Auth::user()->name }}</h3>
                        <p class="text-muted mb-0">
                            <i class="mdi mdi-email-outline text-primary"></i> {{ Auth::user()->email }}
                        </p>
                    </div>

                    <hr>

                    <!-- Profile Info -->
                    <div class="row g-4">

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <label class="fw-semibold text-secondary small">Full Name</label>
                                <p class="mb-0">{{ Auth::user()->name }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <label class="fw-semibold text-secondary small">Address</label>
                                <p class="mb-0">{{ Auth::user()->alamat ?? 'No Address' }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <label class="fw-semibold text-secondary small">Phone</label>
                                <p class="mb-0">{{ Auth::user()->phone ?? 'Belum Tercantum' }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 border rounded-3 bg-light h-100">
                                <label class="fw-semibold text-secondary small">Status</label>
                                <p class="mb-0">
                                    @if (Auth::user()->isActive == 1)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak aktif</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- Edit Button -->
                    <div class="text-center mt-4 d-flex justify-content-between">
                        <a href="{{ route('logoutAct') }}" class="btn btn-danger px-4">
                            <i class="mdi mdi-account-edit"></i> Keluar Akun
                        </a>

                        <a href="{{ route('editProfileClient', Auth::user()->id) }}" class="btn btn-primary px-4">
                            <i class="mdi mdi-account-edit"></i> Edit Profil
                        </a>
                    </div>

                </div>

                <br>


                <div class=" py-5">
                    <div class="d-flex justify-content-between align-items-center " id="patient">
                        <div>
                            <h2 class="fw-bold mb-0">Data Orang Tua / Pasien</h2>
                            <p class="text-muted">Kelola informasi kesehatan anggota keluarga dengan mudah.</p>
                        </div>

                        @if (!$patient)
                            <a href="#" class="btn btn-success my-auto px-4 py-2 shadow-sm fw-semibold"
                                data-bs-toggle="modal" data-bs-target="#createPatientModal">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Data
                            </a>

                            <div class="modal fade  w-100" id="createPatientModal" tabindex="-1" aria-hidden="true"
                                style="scrollbar-width: none">
                                <div
                                    class="modal-dialog modal-dialog-centered modal-lg d-flex justify-content-center align-items-center">
                                    <div class="modal-content border-0 rounded-4 shadow-lg w-100"
                                        style="scrollbar-width: thin">

                                        <!-- Header -->
                                        <div class="modal-header border-0 text-center d-block position-relative pt-4">
                                            <h4 class="fw-bold">Tambah Data Orang Tua / Pasien</h4>
                                            <p class="text-muted small">Lengkapi informasi berikut dengan benar.</p>
                                            <button type="button" class="btn-close position-absolute end-0 top-0 m-3"
                                                data-bs-dismiss="modal"></button>
                                        </div>

                                        <!-- Form -->
                                        <form method="POST" action="{{ route('patients.store') }}" class="px-4 pb-4">
                                            @csrf
                                            <input type="hidden" name="id_user" value="{{ Auth::user()->id }}">

                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" class="form-control" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Status Keluarga</label>
                                                    <select name="status_keluarga" class="form-select" required>
                                                        <option value="">Pilih Status</option>
                                                        <option>Ayah</option>
                                                        <option>Ibu</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                                                    <select name="jenis_kelamin" class="form-select" required>
                                                        <option value="">Pilih Jenis Kelamin</option>
                                                        <option value="Laki-laki">Laki-laki</option>
                                                        <option value="Perempuan">Perempuan</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                                                    <input type="date" name="tanggal_lahir" class="form-control"
                                                        required>
                                                </div>

                                                <div class="col-md-12">
                                                    <label class="form-label fw-semibold">Alamat</label>
                                                    <textarea class="form-control" name="address" id="" cols="30" rows="5">{{ Auth::user()->alamat }}</textarea>
                                                </div>

                                            </div>

                                            <div class="text-center mt-4">
                                                <button type="submit"
                                                    class="btn btn-primary px-5 py-2 rounded-pill fw-bold">
                                                    Simpan Data
                                                </button>
                                            </div>

                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong>Terjadi kesalahan!</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($patient)
                        <div class="card shadow-sm border-0 rounded-4">
                            <div class="card-body p-4">
                                <div class="d-flex gap-2 mb-3">

                                    <h4 class="fw-bold my-auto">{{ $patient->nama_lengkap }}</h4>
                                    <span class="badge bg-primary my-auto">{{ $patient->status_keluarga }}</span>
                                </div>

                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th class="text-muted" style="width:180px;">Jenis Kelamin</th>
                                        <td>{{ $patient->jenis_kelamin }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Tanggal Lahir / Usia</th>
                                        <td>
                                            {{ \Carbon\Carbon::parse($patient->tanggal_lahir)->translatedFormat('d F Y') }}
                                            ({{ \Carbon\Carbon::parse($patient->tanggal_lahir)->age }} tahun)
                                        </td>
                                    </tr>

                                </table>

                                <div class="d-flex gap-2 mt-4">
                                    <a href="{{ route('editProfileClient', Auth::user()->id) }}#patient"
                                        class="btn btn-outline-primary px-4">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    <form action="{{ route('patients.destroy', $patient->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger px-4">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    @endif

                </div>



            </div>
        </div>

    </div>
@endsection
