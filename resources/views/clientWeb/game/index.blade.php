@extends('clientWeb.base')

@section('clientContent')
    <style>
        .flip-container {
            width: 330px;
            height: 510px;
            margin: auto;
            perspective: 1200px;
            cursor: pointer;
        }

        .flip-card {
            width: 100%;
            height: 100%;
            transition: transform 1s;
            transform-style: preserve-3d;
            position: relative;

        }

        .flip-container:hover .flip-card {
            transform: rotateY(-180deg);
        }

        .card-side {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 30px;

            outline: 3px solid #d6198e;
            border: 20px solid white;
            /* outline-offset: -10px; */

            overflow: hidden;
            backface-visibility: hidden;
            background: linear-gradient(180deg, #f6b8ff, #d84e9c);
            box-shadow: 0px 9px 25px rgba(0, 0, 0, 0.25);
            padding: 25px;
            text-align: center;
            overflow-y: auto;
            scrollbar-width: none;
        }

        /* Judul bubble */
        .bubble-title {
            background: linear-gradient(135deg, #da0d84, #a50465);
            display: inline-block;
            position: relative;
            padding: 12px 35px;
            border-radius: 50%;
            height: 100px;
            width: 100%;
            /* font-size: 28px; */
            /* font-weight: 900; */
            color: #fff;
            text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
            transform: rotate(-10deg);
        }

        .bubble-title h1 {
            font-weight: bold;
            position: absolute;
            font-size: 40px;
            line-height: 30px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .bubble-container {
            display: flex;
            gap: 20px;
            /* jarak antar bubble */
        }

        /* Bubble kuning miring kiri */
        .bubble-report1 {
            background-color: #FFD700;
            /* kuning */
            color: #000;
            padding: 10px 20px;
            border-radius: 50%;
            transform: rotate(-10deg);
            /* miring ke kiri */
            display: inline-block;
            font-weight: bold;
            font-size: 20px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }

        /* Bubble pink miring kanan */
        .bubble-report2 {
            background-color: #FF69B4;
            /* pink */
            color: #fff;
            padding: 10px 20px;
            border-radius: 50%;
            transform: rotate(10deg);
            /* miring ke kanan */
            display: inline-block;
            font-weight: bold;
            font-size: 20px;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }


        .card-back {
            transform: rotateY(180deg);
        }

        .face-text {
            color: white;
            font-size: 14px;
            line-height: 1rem;
            font-weight: 500;
        }

        .reflection-box {
            background: white;
            color: black;
            border-radius: 10px;
            padding: 10px;
        }

        hr {
            border: 1.5px solid #fff;
            margin: 8px 0;
        }

        .slider-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 15px;
            padding: 15px 20px;
            backdrop-filter: blur(6px);
            margin-top: 10px;
        }

        .slider-box span {
            font-weight: 800;
            font-size: 18px;
            color: #fff;
        }

        /* STYLE RANGE SLIDER */
        .slider-input {
            -webkit-appearance: none;
            width: 65%;
            height: 10px;
            border-radius: 10px;
            background: linear-gradient(135deg, #b30069, #6a0040);
            outline: none;
            cursor: pointer;
        }

        /* thumb / bulatan */
        .slider-input::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ffffff;
            border: 4px solid #b30069;
            box-shadow: 0 0 10px rgba(255, 0, 128, 0.7);
            cursor: pointer;
            transition: 0.2s ease;
        }

        .slider-input::-webkit-slider-thumb:hover {
            transform: scale(1.2);
        }

        .paper-textarea {
            width: 100%;
            padding: 20px 30px;
            font-size: 16px;
            line-height: 28px;
            border: 1px solid #d1d1d1;
            border-radius: 12px;
            scrollbar-width: none;
            background: repeating-linear-gradient(to bottom,
                    #ffffff 0px,
                    #ffffff 26px,
                    #e4f0ff 27px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            resize: none;
            outline: none;
        }

        .file-upload-box {
            border: 2px dashed rgba(255, 255, 255, 0.6);
            border-radius: 15px;
            padding: 18px;
            text-align: center;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
        }

        .upload-btn {
            cursor: pointer;
            border: 2px solid #fff;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 16px;
            display: inline-block;
            color: #fff;
            transition: 0.25s;
        }

        .upload-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .file-name {
            font-size: 14px;
            font-weight: 600;
            color: #fff;
        }

        .left-wrapper {
            padding: 20px 15px;
            border-radius: 25px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .main-title {
            font-size: 46px;
            font-weight: 800;
            color: #004aad;
            margin-bottom: 15px;
        }

        .time-info {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .time-tag {
            background: rgba(255, 255, 255, 0.328);
            color: #004aad;
            padding: 6px 14px;
            font-size: 14px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .description {
            padding: 0;
            margin-top: 10px;
            font-size: 18px;
            line-height: 1.6rem;
            color: #333;
            max-width: 525px;
            max-height: 300px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #ffffff transparent;
        }

        .description::-webkit-scrollbar {
            width: 6px;
        }

        .description::-webkit-scrollbar-thumb {
            background: #007bff;
            border-radius: 10px;
        }

        .description::-webkit-scrollbar-track {
            background: transparent;
        }


        .cd-box {
            margin-top: 35px;
            text-align: center;
        }

        .cd-title {
            font-weight: 700;
            font-size: 18px;
            color: #004aad;
            margin-bottom: 10px;
        }

        .cd-display {
            font-size: 38px;
            font-weight: 800;
            letter-spacing: 2px;
            background: rgba(255, 255, 255, 0.328);
            border-radius: 18px;
            padding: 12px 28px;
            box-shadow: 0 0 12px rgba(0, 106, 255, 0.18);
            color: #004aad;
        }

        .bg-game {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .bg-game img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bg-game::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgb(0, 110, 255), rgba(255, 255, 255, 0.846));
            pointer-events: none;
            z-index: 1;
        }

        .containerGame {
            padding: 150px 0;
            padding-top: 250px;
            margin: 0;
            position: relative
        }

        .btn-glass-submit {
            padding: 6px 22px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border: 1.5px solid #ffffff;
            backdrop-filter: blur(8px);
            transition: all .25s ease;
            letter-spacing: 0.5px;
        }

        .btn-glass-submit:hover {
            background: #006BFF;
            color: #ffffff;
            box-shadow: 0 0 13px rgba(0, 107, 255, 0.5);
            transform: translateY(-2px);
            border: 1.5px solid #006BFF;
        }

        .btn-glass-submit:active {
            transform: scale(0.96);
            box-shadow: 0 0 6px rgba(0, 107, 255, 0.4);
        }

        .offline-game-text {
            font-size: 16px;
            color: #333;
            background: #fff3cd;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid #ffeeba;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .game-link-btn {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, #4e9eff, #0066ff);
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 102, 255, 0.4);
        }

        .game-link-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 102, 255, 0.6);
            background: linear-gradient(135deg, #6aa0ff, #005ce6);
            text-decoration: none;
            color: #fff;
        }

        .game-link-btn:active {
            transform: scale(0.98);
            box-shadow: 0 2px 6px rgba(0, 102, 255, 0.4);
        }

        @media screen and (max-width:750px) {
            .bg-game {
                position: relative;
            }

            .bg-game::after {
                background: linear-gradient(to bottom, rgb(0, 110, 255), rgba(255, 255, 255, 0.846));
            }

            .containerGame {
                padding: 0 0;
                padding-bottom: 50px;
                padding-top: 100px;
                position: relative
            }
        }
    </style>


    @if (empty($game))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: "info",
                    title: "Saat ini game belum tersedia",
                    text: "Silakan coba beberapa saat lagi.",
                    showCancelButton: true,
                    confirmButtonText: "Kembali",
                    cancelButtonText: "Tutup",
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        history.back();
                    }
                });
            });
        </script>

        <div style="height: 100px"></div>
        <div class="vh-100 d-flex justify-content-center align-items-center">
            <h4 class="text-muted">Game belum tersedia</h4>
        </div>
    @else
        <div class="row overflow-hidden containerGame">

            <div class="  overflow-hidden bg-game" style="z-index: -1; top:0; left:0; position:absolute">

                @if (empty($game->thumbnail))
                    <img src="{{ asset('staticImages/imgIconGame.jpg') }}" alt="" class="object-cover object-center"
                        style="height:auto ">
                @else
                    <img src="{{ asset('images/games/' . $game->thumbnail) }}" alt="" class="object-cover"
                        style="height: auto ">
                @endif
            </div>

            <div class="col-12 col-xl-6">
                <div class="left-wrapper">
                    <div class="header-info">
                        <h1 class="main-title">{{ $game->ttlGame }}</h1>

                        <div class="time-info mb-3 ">
                            <div class="time-tag">Mulai: {{ $game->startTime }}</div>
                            <div class="time-tag">Berakhir: {{ $game->endTime }}</div>
                        </div>


                        <div class="mb-3 d-flex justify-content-center">
                            @foreach ($articleGames as $articleGame)
                                @if (empty($articleGame->thumbnail))
                                    <div style="height: 50px; width:50px; overflow:hidden; border-radius:50%; border:2px solid white;  margin-left: -20px;"
                                        class="shadow-sm">
                                        <img src="{{ asset('staticImages/imgIconGame.jpg') }}" alt=""
                                            style="height: 100%; width:100%;" class=" object-cover">
                                    </div>
                                @else
                                    <div style="height: 50px; width:50px; overflow:hidden; border-radius:50%; border:2px solid white;  margin-left: -20px;"
                                        class="shadow-sm">
                                        <img src="{{ asset('images/articles/' . $articleGame->thumbnail) }}" alt=""
                                            style="height: 100%; width:100%;" class=" object-cover">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <p class="description text-white">{!! nl2br(e($game->desc)) !!}</p>

                    <div class="cd-box">
                        <p class="cd-title">Waktu Tersisa</p>
                        <div id="countdown" class="cd-display">
                            <span>00</span> : <span>00</span> : <span>00</span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="flip-container  col-12 col-md-6" id="flipCardContainer">

                @php
                    $durationMs = $durationPerCard * 60 * 1000;
                @endphp

                @foreach ($articleGames as $index => $article)
                    <div class="flip-card" style="display: {{ $index === 0 ? 'block' : 'none' }}"
                        data-index="{{ $index }}">

                        <!-- FRONT -->
                        <div class="card-side">
                            <div class="bubble-title">
                                <h1>{{ $article->titleGame }}</h1>
                            </div>

                            <p class="face-text">
                                {{ $article->desc }}
                            </p>
                        </div>

                        <!-- BACK -->
                        <div class="card-side card-back">
                            <form action="{{ route('gameChallengeClientAct') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="mb-2">
                                    <div class="bubble-report1">REFLECTION</div>
                                    <div class="bubble-report2">SECTION</div>
                                </div>

                                @php
                                    $alreadySubmitted = $scoreGames->where('id_artclGame', $article->id)->isNotEmpty();
                                @endphp

                                @if (!$alreadySubmitted)
                                    <!-- Form submit -->
                                    <label for="" class="m-0 fw-bold text-white">Nilai:</label>
                                    <div class="reflection-box slider-box">
                                        <span class="slider-value-min">0</span>
                                        <input type="range" min="0" max="100" value="0"
                                            class="slider-input" name="score">
                                        <span class="slider-value-max">100</span>
                                    </div>

                                    <div class="file-upload-box mt-3">
                                        <label for="reflectionFile" class="upload-btn">+ Upload File</label>
                                        <input type="file" id="reflectionFile" class="d-none" name="img">
                                        <p id="fileName" class="file-name mt-2"></p>
                                    </div>
                                    <br>

                                    <textarea name="desc" class="paper-textarea" rows="10" placeholder="Tulis catatanmu di sini..."></textarea>
                                    <br><br>

                                    <input type="hidden" value="{{ $article->id }}" name="id_artclGame">
                                    <input type="hidden" value="{{ $article->healthTracker }}" name="id_hlthtrckr">
                                    <input type="hidden" value="{{ Auth::user()->parent->first()->id }}" name="id_user">
                                    <input type="hidden" value="{{ $article->titleGame }}" name="titleArticle">

                                    <button class="btn-glass-submit" type="submit">
                                        <i class="bi bi-send"></i> Submit
                                    </button>
                                @else
                                    <div class="completed-message text-center">
                                        <h1>Selamat! 🌟</h1>
                                        <p>Setiap langkah kecilmu membawa kemajuan besar. Lanjutkan semangatmu!<br>
                                            Nantikan permainan selanjutnya 🎯</p>
                                    </div>
                                @endif


                            </form>
                        </div>
                    </div>
                @endforeach

                @foreach ($articleGames as $index => $article)
                    <div class="my-3 text-center " style="display: {{ $index === 0 ? 'block' : 'none' }}"
                        data-index="{{ $index }}">

                        @php
                            $alreadySubmitted = $scoreGames->where('id_artclGame', $article->id)->isNotEmpty();
                        @endphp

                        @if (!$alreadySubmitted)
                            @if (empty($article->linkGame))
                                <p class="offline-game-text">
                                    🎮 Game ini dimainkan secara <b>offline</b>. Pastikan kamu siap untuk tantangan
                                    hari ini!
                                </p>
                            @else
                                <a href="{{ $article->linkGame }}" target="_blank"
                                    class="btn btn-primary btn-lg game-link-btn">
                                    🚀 Mainkan Game Sekarang
                                </a>
                            @endif
                        @else
                            {{ '' }}
                        @endif

                    </div>
                @endforeach
            </div>

        </div>
        <!-- SweetAlert2 JS -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
        <script>
            // ======================
            // Countdown Game
            // ======================
            const startTime = new Date("{{ $game->startTime }}").getTime();
            const endTime = new Date("{{ $game->endTime }}").getTime();
            const timer = document.getElementById("countdown");

            const countdownInterval = setInterval(() => {
                const now = Date.now();
                const diff = endTime - now;

                if (diff <= 0) {
                    clearInterval(countdownInterval);
                    timer.innerHTML = "<span>TIME UP</span>";
                    timer.style.color = "#ff0033";
                    return;
                }

                const h = String(Math.floor(diff / 3600000)).padStart(2, "0");
                const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, "0");
                const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, "0");

                timer.innerHTML = `<span>${h}</span> : <span>${m}</span> : <span>${s}</span>`;
            }, 1000);

            // ======================
            // Flip-card otomatis sesuai durasi total game
            // ======================
            const cards = document.querySelectorAll('#flipCardContainer .flip-card');
            const totalCards = cards.length;
            const totalDuration = endTime - startTime; // total durasi ms
            const durationPerCard = totalDuration / totalCards;

            function updateActiveCard() {
                const now = Date.now();

                if (now >= endTime) {
                    // Waktu habis, tampilkan card terakhir
                    cards.forEach(c => c.style.display = 'none');
                    cards[totalCards - 1].style.display = 'block';
                    return;
                }

                const elapsed = now - startTime;
                let index = Math.floor(elapsed / durationPerCard);
                if (index >= totalCards) index = totalCards - 1;

                cards.forEach((c, i) => c.style.display = (i === index ? 'block' : 'none'));
            }

            // Jalankan sekali dulu
            updateActiveCard();

            // Update setiap detik
            setInterval(updateActiveCard, 1000);

            // ======================
            // Slider & File Upload per card
            // ======================
            cards.forEach(card => {
                // Slider
                const slider = card.querySelector('.slider-input');
                const min = card.querySelector('.slider-value-min');
                if (slider && min) {
                    slider.addEventListener('input', e => {
                        min.textContent = e.target.value;
                    });
                }

                // File upload
                const fileInput = card.querySelector('input[type="file"]');
                const fileName = card.querySelector('.file-name');
                if (fileInput && fileName) {
                    fileInput.addEventListener('change', function() {
                        fileName.textContent = this.files.length > 0 ? 'File berhasil dipilih' : '';
                    });
                }
            });

            // ======================
            // SweetAlert2 Notifications
            // ======================
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: {!! json_encode(session('success')) !!},
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: '{{ session('error') }}',
                    timer: 3000,
                    showConfirmButton: false
                });
            @endif

            @if ($errors->any())
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    html: `@foreach ($errors->all() as $error) {{ $error }}<br> @endforeach`,
                    timer: 5000,
                    showConfirmButton: true
                });
            @endif
        </script>
    @endif
@endsection
