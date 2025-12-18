@extends('clientWeb.base')
@section('clientContent')
    <section class="hero">
        <div class="hero-content">
            <br>
            <h1> <span id="dinamisTime"></span>, {{ Auth::user()->name }}</h1>
            <p>Terima kasih telah menjadi bagian dari Care To Share. Mari mulai aktivitas positif hari ini.</p>
        </div>
        <div class="hero-image">
            <img src="{{ asset('staticImages/CARETO.png') }}" alt="Ilustrasi Keluarga Bahagia">
        </div>
    </section>

    <section class="about" id="about">
        <div class="section-header">
            <h2>Program</h2>
            <p>Temukan berbagai program inovatif yang dirancang untuk mendukung kesehatan dan keharmonisan keluarga.</p>
        </div>

        <div class="features-grid">


            @if (Auth::user()->parent()->first() && Auth::user()->healthChecker->first())
                <a href="{{ route('healthTrackers') }}" class="text-decoration-none h-100">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/healthTracker.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Memantau kondisi kesehatan keluarga secara real-time untuk membantu pengambilan keputusan yang
                            lebih
                            tepat dan terukur.</p>
                    </div>
                </a>
            @elseif (Auth::user()->parent()->first() && !Auth::user()->healthChecker->first())
                <a style="cursor: pointer" onclick="gameNotPlayed()" class="h-100 text-decoration-none">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/healthTracker.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Memantau kondisi kesehatan keluarga secara real-time untuk membantu pengambilan keputusan yang
                            lebih
                            tepat dan terukur.</p>
                    </div>
                </a>
            @else
                <a style="cursor: pointer" onclick="patientDataNotYetAvailable()" class="h-100 text-decoration-none">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/healthTracker.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Memantau kondisi kesehatan keluarga secara real-time untuk membantu pengambilan keputusan yang
                            lebih
                            tepat dan terukur.</p>
                    </div>
                </a>
            @endif

            @if (Auth::user()->parent()->first())
                <a href="{{ route('gameChallengeClient') }}" class="text-decoration-none h-100">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/gameChallenge.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Aktivitas permainan interaktif yang menyenangkan untuk meningkatkan kebugaran sekaligus
                            mempererat ikatan
                            keluarga.</p>
                    </div>
                </a>
            @else
                <a style="cursor: pointer" onclick="patientDataNotYetAvailable()" class="h-100 text-decoration-none">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/gameChallenge.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Aktivitas permainan interaktif yang menyenangkan untuk meningkatkan kebugaran sekaligus
                            mempererat ikatan
                            keluarga.</p>
                    </div>
                </a>
            @endif

            @if (Auth::user()->parent()->first())
                <a href="" class="text-decoration-none h-100">
                    <div class="feature-card ">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/smartRemainder.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Pengingat otomatis untuk jadwal terapi, latihan harian, dan aktivitas penting keluarga agar tetap
                            konsisten.</p>
                    </div>
                </a>
            @else
                <a style="cursor: pointer" onclick="patientDataNotYetAvailable()" class="h-100 text-decoration-none">
                    <div class="feature-card">
                        <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                            <img src="{{ asset('staticImages/smartRemainder.png') }}" alt=""
                                style="object-fit: cover; height:100%; width:100%">
                        </div>
                        <p>Pengingat otomatis untuk jadwal terapi, latihan harian, dan aktivitas penting keluarga agar tetap
                            konsisten.</p>
                    </div>
                </a>
            @endif

            <a href="{{ route('socialIntraction') }}" class="text-decoration-none h-100">
                <div class="feature-card">
                    <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                        <img src="{{ asset('staticImages/socialInteraction.png') }}" alt=""
                            style="object-fit: cover; height:100%; width:100%">
                    </div>
                    <p>Berinteraksi, berbagi aktivitas, dan berkomunikasi satu sama lain.</p>
                </div>
            </a>

        </div>
    </section>


    <section class="gallery" id="gallery">
        <div class="section-header">
            <h2>Galeri Aktivitas Keluarga</h2>
            <p>Momen berharga keluarga dalam program Care to Share</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('staticImages/terapi.jpg') }}" alt="Aktivitas Terapi">
                <div class="gallery-overlay">
                    <h3>Sesi Terapi Sensorik</h3>
                </div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('staticImages/aktivitas keluarga.jpg') }}" alt="Kegiatan Bersama">
                <div class="gallery-overlay">
                    <h3>Aktivitas Keluarga</h3>
                </div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('staticImages/games.jpg') }}" alt="Game Challenge">
                <div class="gallery-overlay">
                    <h3>Game Challenge Bersama</h3>
                </div>
            </div>
        </div>
    </section>

    <script>
        function greetingTime() {
            const now = new Date();
            const hour = now.getHours();
            let greeting = "";

            if (hour >= 4 && hour < 11) {
                greeting = "Selamat Pagi";
            } else if (hour >= 11 && hour < 15) {
                greeting = "Selamat Siang";
            } else if (hour >= 15 && hour < 18) {
                greeting = "Selamat Sore";
            } else {
                greeting = "Selamat Malam";
            }

            document.getElementById("dinamisTime").textContent = greeting;
        }

        greetingTime();
    </script>
@endsection
