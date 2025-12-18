@extends('adminWeb.base')
@section('content')

    <style>
        .cardGame {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5));
            padding: 10px;
            height: 225px;
            transition: all 0.3s ease-in-out
        }

        .cardGame:hover {
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5), black);
        }

        .settingGame {
            transform: translateY(200%);
            transition: all 0.3s ease-in-out
        }

        .cardGame:hover .settingGame {
            transform: translateY(0%)
        }

        .settingGame .btn-detail:hover {
            background-color: #28a7463b;
            /* hijau */
            color: #fff;
            border-color: #28a746;
        }

        .settingGame .btn-edit:hover {
            background-color: #ffc10734;
            /* kuning */
            color: #fff;
            border-color: #ffc107;
        }

        .settingGame .btn-delete:hover {
            background-color: #dc354644;
            /* merah */
            color: #fff;
            border-color: #dc3545;
        }

        .settingGame .btn {
            transition: all 0.3s ease;
        }
    </style>

    <section class="game-section container py-4">

        <!-- Header + Create Button -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="text-white fw-bold">Game List</h2>
            <a href="{{ route('games.create') }}" class="btn btn-primary p-2">+ Create Game</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <br>
        <!-- Cards Wrapper -->
        <div class="row g-4">

            <!-- Game Card -->
            {{-- <div class="col-md-4 col-sm-6">
                <div class="game-card">
                  
                    <div class="game-card-body">
                        <h4 class="game-title">Nama Game</h4>
                        <p class="game-desc">Deskripsi singkat game ini. Teks otomatis hanya 1 baris...</p>

                        <div class="mt-3 d-flex justify-content-between">
                            <a href="#" class="btn btn-sm btn-outline-light">Detail</a>
                            <a href="#" class="btn btn-sm btn-danger">Delete</a>
                        </div>
                    </div>
                </div>
            </div> --}}

            <!-- Tambah card lainnya dengan loop Blade -->

            @if ($games->isEmpty())
                <div class="m-auto text-center text-secondary w-50">
                    <h1>Game Not Available Yet</h1>
                    <p>There are currently no games available. Please <a href="{{ route('games.create') }}">create</a> a new
                        game.</p>
                </div>
            @else
                @foreach ($games as $g)
                    <div class="col-md-4 col-sm-6 position-relative overflow-hidden">
                        <div class="game-card overflow-hidden"
                            style="background-image: url('{{ $g->thumbnail ? asset('images/games/' . $g->thumbnail) : asset('staticImages/imgIconGame.jpg') }}'); 
                                background-size: cover; 
                                background-position: center; 
                                height: 220px;">
                            <div class="game-card-body cardGame">
                                <h4 class="game-title"
                                    style=" 
                                        display: -webkit-box;
                                        -webkit-box-orient: vertical;
                                        -webkit-line-clamp: 1;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    ">
                                    {{ $g->ttlGame }}</h4>
                                <p class="game-desc"
                                    style="
                                display: -webkit-box;
                                -webkit-box-orient: vertical;
                                -webkit-line-clamp: 4; 
                                overflow: hidden;
                                text-overflow: ellipsis;
                                ">
                                    {{ $g->desc }}</p>

                                <div class="mt-3 d-flex justify-content-between position-absolute settingGame"
                                    style="bottom:10px">
                                    <a href="{{ route('games.show', $g->id) }}"
                                        class="btn btn-outline-light btn-detail">Detail</a>
                                    <a href="{{ route('games.edit', $g->id) }}"
                                        class="btn btn-outline-light btn-edit">Edit</a>
                                    <form method="POST" action="{{ route('games.destroy', $g->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-light btn-delete">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

    </section>
@endsection
