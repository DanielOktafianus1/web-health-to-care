@extends('clientWeb.base')

@section('clientContent')
    <div style="height: 100px"></div>
    <div style="min-height: 100vh" class="row px-0 py-4  m-0">
        <div class="col-12 col-lg-6 mb-4 mb-lg-0">
            <div style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 30px 10px;"
                class="mb-4">
                <div align="center" class="mb-3">
                    <h4 class="fw-bold text-decoration-underline">Grafik Kesehatan</h4>
                </div>
                <canvas id="waveChart" width="600" height="400"></canvas>
            </div>

            <div class=""
                style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 30px;">
                <div align="center" class="mb-5">
                    <h4 class="fw-bold text-decoration-underline">Detail Pemeriksaan</h4>
                </div>
                <table>
                    <tbody>

                        @foreach ($scoreGames as $scoreGame)
                            <tr class="w-100">
                                @if ($scoreGame['average_score'] <= 50)
                                    <td class="px-2 fw-bold m-0 py-0 text-danger">{{ $scoreGame['organ'] }}</td>
                                    <td class="fw-bold m-0 py-0 px-2 text-danger">:</td>
                                    <td class="m-0 py-0 px-2 text-danger"> {{ $scoreGame['average_score'] }}%</td>
                                @elseif ($scoreGame['average_score'] <= 70)
                                    <td class="px-2 fw-bold m-0 py-0 text-warning">{{ $scoreGame['organ'] }}</td>
                                    <td class="fw-bold m-0 py-0 px-2 text-warning">:</td>
                                    <td class="m-0 py-0 px-2 text-warning"> {{ $scoreGame['average_score'] }}%</td>
                                @else
                                    <td class="px-2 fw-bold m-0 py-0 text-success">{{ $scoreGame['organ'] }}</td>
                                    <td class="fw-bold m-0 py-0 px-2 text-success">:</td>
                                    <td class="m-0 py-0 px-2 text-success"> {{ $scoreGame['average_score'] }}%</td>
                                @endif
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
        <div class="col-12 col-lg-6 ">
            <div class=""
                style="background: #ffffff; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 30px;">
                <div align="center">
                    <h4 class="fw-bold text-decoration-underline mb-5">Pemberitahuan</h4>
                </div>

                @php
                    // Cek apakah ada notifikasi kesehatan
                    $hasHealthNotif = false;
                    foreach ($scoreGames as $sg) {
                        if ($sg['average_score'] <= 70) {
                            $hasHealthNotif = true;
                            break;
                        }
                    }

                    $now = \Carbon\Carbon::now('Asia/Jakarta');
                    $hasUnplayed = false;

                    if ($game) {
                        foreach ($articleGames as $articleGame) {
                            if (!$scoreGamesByArticle->has($articleGame->id)) {
                                $hasUnplayed = true;
                                break;
                            }
                        }
                    }

                    $hasNotif = $hasHealthNotif || $hasUnplayed;
                @endphp

                @if (!$hasNotif)
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-bell-slash fs-4"></i>
                        <br>
                        <small>Tidak ada pemberitahuan</small>
                    </div>
                @endif

                @foreach ($scoreGames as $index => $scoreGame)
                    @if ($scoreGame['average_score'] <= 50)
                        <div class="btn btn-danger rounded-2 w-100 text-start d-flex align-items-center  mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            Kesehatan {{ $scoreGame['organ'] }}
                            ({{ optional(Auth::user()->parent->first())->status_keluarga ?? '-' }})
                            berada dalam kondisi **buruk**. Harap segera perhatikan.
                        </div>
                    @elseif ($scoreGame['average_score'] <= 70)
                        <div class="btn btn-warning rounded-2 w-100 text-start d-flex align-items-center  mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            Kesehatan {{ $scoreGame['organ'] }}
                            ({{ optional(Auth::user()->parent->first())->status_keluarga ?? '-' }})
                            berada dalam kondisi **kurang baik**. Disarankan untuk tetap menjaga kesehatan.
                        </div>
                    @else
                    @endif
                @endforeach
                <br>
                @php
                    $now = \Carbon\Carbon::now('Asia/Jakarta');
                @endphp
                @php
                    $hasUnplayed = false;
                    if ($game) {
                        foreach ($articleGames as $articleGame) {
                            if (!$scoreGamesByArticle->has($articleGame->id)) {
                                $hasUnplayed = true;
                                break;
                            }
                        }
                    }
                @endphp

                @if (
                    $game &&
                        $hasUnplayed &&
                        $now->between(\Carbon\Carbon::parse($game->startTime), \Carbon\Carbon::parse($game->endTime)))
                    <h5 class="">Game Mingguan</h5>
                    <hr class="mt-0 fw-bold">

                    @foreach ($articleGames as $articleGame)
                        @php
                            $alreadySubmitted = $scoreGamesByArticle->has($articleGame->id);
                        @endphp

                        @if (!$alreadySubmitted)
                            <a href="{{ route('gameChallengeClient') }}"
                                class="btn btn-warning rounded-2 w-100 text-start d-flex  mb-2 fw-light">
                                <div class="m-auto">
                                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                </div>
                                <div>
                                    <b class="fw-bold">{{ $articleGame->titleGame }}</b> — Anda belum memainkan game ini.
                                    Silahkan mainkan dan pantau terus hasilnya!
                                </div>
                            </a>
                        @endif
                    @endforeach
                @endif

            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('waveChart').getContext('2d');

            // Gradient fill bawah garis
            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, 'rgba(75, 192, 192, 0.4)');
            gradient.addColorStop(1, 'rgba(75, 192, 192, 0)');

            const data = {
                labels: @json($labels),
                datasets: [{
                    label: '',
                    data: @json($data),
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: gradient,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgb(75, 192, 192)',
                    pointBorderColor: '#fff',
                    pointHoverRadius: 7,
                    borderWidth: 3,
                    hoverBorderWidth: 4
                }]
            };

            const config = {
                type: 'line',
                data: data,
                options: {
                    responsive: true,
                    animation: {
                        duration: 1500,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: {
                            display: true,
                            labels: {
                                font: {
                                    size: 14,
                                    family: 'Segoe UI',
                                    weight: '600'
                                },
                                color: '#1f1f26'
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleFont: {
                                size: 14,
                                family: 'Segoe UI',
                                weight: '600'
                            },
                            bodyFont: {
                                size: 13,
                                family: 'Segoe UI'
                            },
                            padding: 10,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(200,200,200,0.1)'
                            },
                            ticks: {
                                color: '#333',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            min: 0,
                            max: 100,
                            grid: {
                                color: 'rgba(200,200,200,0.1)'
                            },
                            ticks: {
                                color: '#333',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    layout: {
                        padding: 20
                    }
                }
            };

            new Chart(ctx, config);
        </script>
    @endsection
