@extends('clientWeb.base')

@section('clientContent')
    <div style="height: 100px"></div>
    <div class="container py-4 " style="min-height:100vh">
        {{-- <h2 class="mb-4">Notifikasi</h2> --}}

        @if ($notifications->isEmpty())
            <div class="alert alert-info shadow-sm"> <i class="bi bi-bell-slash fs-4"></i> Tidak ada pemberitahuan terbaru.
            </div>
        @else
            <ul class="notification-list">
                @foreach ($notifications as $notif)
                    @php
                        $icon = '';
                        $class = '';
                        $link = null; // default tidak ada link

                        switch ($notif['type']) {
                            case 'health':
                                $icon = '💓';
                                $class = 'health';
                                $link = route('healthTrackers');
                                break;

                            case 'article':
                                $icon = '📘';
                                $class = 'article';
                                $link = route('gameChallengeClient');
                                break;

                            case 'game':
                                $icon = '🎮';
                                $class = 'game';
                                $link = route('gameChallengeClient');
                                break;

                            case 'post':
                                $icon = '📝';
                                $class = 'post';
                                $link = route('socialIntraction');
                                break;
                        }
                    @endphp

                    <li class="notification-item {{ $class }}">
                        <div class="icon">{!! $icon !!}</div>

                        @if ($link)
                            <a href="{{ $link }}" class="content text-decoration-none text-dark d-block">
                                <p class="message">{{ $notif['message'] }}</p>
                                <small class="time">{{ \Carbon\Carbon::parse($notif['time'])->diffForHumans() }}</small>
                            </a>
                        @else
                            <div class="content">
                                <p class="message">{{ $notif['message'] }}</p>
                                <small class="time">{{ \Carbon\Carbon::parse($notif['time'])->diffForHumans() }}</small>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <style>
        /* Container notifikasi */
        .notification-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            background-color: #fff;
        }

        .notification-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .notification-item .icon {
            font-size: 24px;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .notification-item .content {
            flex-grow: 1;
        }

        .notification-item .message {
            margin: 0 0 5px;
            font-weight: 600;
            font-size: 16px;
            line-height: 1.4;
        }

        .notification-item .time {
            color: #888;
            font-size: 13px;
        }

        /* Warna berdasarkan type */
        .notification-item.health {
            border-left: 5px solid #dc3545;
            background-color: #fde2e2;
        }

        .notification-item.article {
            border-left: 5px solid #6f42c1;
            background-color: #f3e8ff;
        }

        .notification-item.game {
            border-left: 5px solid #ffc107;
            background-color: #fff8e1;
        }

        .notification-item.post {
            border-left: 5px solid #0d6efd;
            background-color: #e7f1ff;
        }
    </style>
@endsection
