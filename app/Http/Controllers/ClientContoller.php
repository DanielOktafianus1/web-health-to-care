<?php

namespace App\Http\Controllers;

use App\Models\ArticleGames;
use App\Models\Comments;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Games;
use App\Models\HealthTracker;
use App\Models\Likes;
use GuzzleHttp\Client;

use App\Models\Patients;
use App\Models\Post;
use App\Models\ScoreGame;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;
use PHPUnit\Metadata\Group;

use function Symfony\Component\Clock\now;

class ClientContoller extends Controller
{
    public function dashboardClient()
    {
        return view('clientWeb.dashboard');
    }

    public function profileClient()
    {
        $userId = Auth::user()->id;
        $patient = Patients::where('id_user', $userId)->first();
        return view('clientWeb.profile.index', compact('patient'));
    }

    public function editProfileClient($id)
    {
        $user = User::findOrFail($id);
        $patient = Patients::where('id_user', $id)->first();
        return view('clientWeb.profile.edit', compact('user', 'patient'));
    }

    public function editProfileClientAct(Request $request, $id)
    {

        $user = User::findOrFail($id);

        // VALIDASI
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
            'prflImg' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // UPDATE DATA BIASA
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->alamat = $request->alamat;

        // UPDATE PASSWORD JIKA DIISI
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // UPLOAD FOTO BARU JIKA ADA
        if ($request->hasFile('prflImg')) {

            // HAPUS FOTO LAMA
            if ($user->prflImg && file_exists(public_path('uploads/users/' . $user->prflImg))) {
                unlink(public_path('images/users/' . $user->prflImg));
            }

            // SIMPAN FOTO BARU
            $file = $request->file('prflImg');
            $filename = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/users'), $filename);

            $user->prflImg = $filename;
        }


        $save = $user->save();

        if ($save) {
            return redirect()->route('profileClient')->with('success', 'Profil berhasil diperbarui.');
        }

        return redirect()->back()->with('fail', 'Gagal memperbarui profil.');
    }

    public function gameChallengeClient()
    {
        $dateNow = Carbon::now('Asia/Jakarta');

        // Ambil game yang aktif saat ini
        $game = Games::where('startTime', '<=', $dateNow)
            ->where('endTime', '>=', $dateNow)
            ->orderBy('startTime', 'asc')
            ->first();

        // Jika tidak ada game aktif
        if (!$game) {
            return view('clientWeb.game.index', [
                'game' => null,
                'articleGames' => collect(),
                'durationPerCard' => 0,
                'scoreGames' => collect()
            ]);
        }

        // Ambil artikel terkait game
        $articleGames = ArticleGames::with('game')->where('id_game', $game->id)->get();

        $countArticles = $articleGames->count();

        // Hitung total menit game
        $start = strtotime($game->startTime);
        $end = strtotime($game->endTime);
        $totalMinutes = ($end - $start) / 60;

        // Durasi per kartu (minimal 10 detik)
        $durationPerCard = $countArticles > 0 ? max($totalMinutes / $countArticles, 0.1667) : 0;

        // Ambil user parent jika ada
        $parentUsers = Auth::user()->parent;
        $scoreGames = collect();

        if ($parentUsers->isNotEmpty()) {
            // Ambil parent pertama
            $parent = $parentUsers->first();
            $scoreGames = ScoreGame::where('id_user', $parent->id)->get();
        }


        return view('clientWeb.game.index', [
            'game' => $game,
            'articleGames' => $articleGames,
            'durationPerCard' => $durationPerCard, // menit per kartu
            'scoreGames' => $scoreGames
        ]);
    }

    public function gameChallengeClientAct(Request $request)
    {
        $request->validate([
            'score' => 'required|integer|min:0|max:100',
            'img' => 'nullable|image|max:2048',
            'desc' => 'nullable|string|max:1000',
            'id_artclGame' => 'required|integer',
            'id_hlthtrckr' => 'required|integer',
            'id_user' => 'required|integer',

            'titleArticle' => 'required|string',
        ], [
            'score.required' => 'Nilai score wajib diisi.',
            'score.integer' => 'Score harus berupa angka.',
            'score.min' => 'Score minimal 0.',
            'score.max' => 'Score maksimal 100.',
            'img.image' => 'File harus berupa gambar.',
            'img.max' => 'Ukuran gambar maksimal 2MB.',
            'desc.string' => 'Deskripsi harus berupa teks.',
            'desc.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $filename = null;
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/scores'), $filename);
        }

        $scoreGames = ScoreGame::create([
            'score' => $request->score,
            'img' => $filename,
            'desc' => $request->desc,
            'id_artclGame' => $request->id_artclGame,
            'id_hlthtrckr' => $request->id_hlthtrckr,
            'id_user' => $request->id_user,
        ]);


        if ($scoreGames) {
            return back()->with('success', 'Selamat! Anda berhasil menyelesaikan Game "' . $request->titleArticle . '"');
        }

        return back()->with('error', 'Terjadi kesalahan, silakan coba lagi.');
    }

    public function healthTrackers()
    {
        $parent = Auth::user()->parent->first();
        $now = Carbon::now('Asia/Jakarta');

        // Ambil semua score untuk grafik
        $scoreGames = ScoreGame::with('targetCheck')
            ->where('id_user', $parent->id)
            ->orderBy('created_at')
            ->get();

        // Weekly data
        $weeklyData = $scoreGames->groupBy(function ($item) {
            return Carbon::parse($item->created_at)->weekOfYear;
        })->map(fn($week) => round($week->avg('score'), 2));

        $labels = $weeklyData->keys()->map(fn($week) => "Minggu $week");
        $data = $weeklyData->values();

        // Rata-rata organ
        $organData = $scoreGames->groupBy('id_hlthtrckr')->map(function ($group) {
            return [
                'organ' => $group->first()->targetCheck->organ,
                'average_score' => round($group->avg('score'), 2)
            ];
        });

        // Game aktif
        $game = Games::where('startTime', '<=', $now)
            ->where('endTime', '>=', $now)
            ->orderBy('startTime', 'asc')
            ->first();

        // Jika tidak ada game aktif → berhenti
        if (!$game) {
            return view('clientWeb.healthTracker.index', [
                'labels' => $labels,
                'game' => null,
                'data' => $data,
                'scoreGames' => $organData,
                'articleGames' => collect(),
                'scoreGamesByArticle' => collect(),
            ]);
        }

        // Ambil artikel game
        $articleGames = ArticleGames::with('game')
            ->where('id_game', $game->id)
            ->orderBy('id', 'asc') // penting supaya slot sesuai urutan
            ->get();

        // Hitung slot durasi per artikel
        $totalTime = Carbon::parse($game->startTime)->diffInSeconds(Carbon::parse($game->endTime));
        $articleCount = max($articleGames->count(), 1);
        $slotSeconds = (int) ($totalTime / $articleCount);

        // Tentukan article yang aktif sesuai waktu slot saat ini
        $activeArticle = null;
        foreach ($articleGames as $index => $article) {

            $slotStart = Carbon::parse($game->startTime)->addSeconds($slotSeconds * $index);
            $slotEnd   = $slotStart->copy()->addSeconds($slotSeconds);

            if ($now->between($slotStart, $slotEnd)) {
                $activeArticle = $article;
                break;
            }
        }

        // Hanya tampilkan article yang sedang aktif
        $filteredArticles = collect();
        $scoreGamesByArticle = $scoreGames->keyBy('id_artclGame');

        if ($activeArticle) {
            $alreadyPlayed = $scoreGamesByArticle->has($activeArticle->id);

            if (!$alreadyPlayed) {
                $filteredArticles->push($activeArticle);
            }
        }

        // Return view
        return view('clientWeb.healthTracker.index', [
            'labels' => $labels,
            'game' => $game,
            'data' => $data,
            'scoreGames' => $organData,
            'articleGames' => $filteredArticles,
            'scoreGamesByArticle' => $scoreGamesByArticle,
        ]);
    }


    public function socialIntraction()
    {
        // dd(Post::inRandomOrder()->take(5)->pluck('id'));
        $now = Carbon::now();
        $limitTime = $now->subMinutes(60);

        $recentPosts = Post::with('comments.user')
            ->where('created_at', '>=', $limitTime)
            ->orderBy('created_at', 'desc')
            ->get();

        $oldPosts  = Post::with('comments.user')
            ->where('created_at', '<', $limitTime)
            ->inRandomOrder()
            ->get();

        $posts = $recentPosts->merge($oldPosts);
        return view('clientWeb.socialIntraction.index', compact('posts'));
    }

    public function LikesAct(Request $request)
    {
        $idUser = Auth::user()->id;
        $idPost = $request->id_post;

        $existingLike  = Likes::where('id_user', $idUser)
            ->where('id_post', $idPost)
            ->first();


        if ($existingLike) {
            $existingLike->delete();

            return response()->json([
                'status' => 'unliked',
                'message' => 'Like removed'
            ]);
        }

        Likes::create([
            'id_user' => Auth::user()->id,
            'id_post' => $request->id_post,
        ]);

        return response()->json([
            'status' => 'liked',
            'message' => 'Liked'
        ]);
    }

    public function commentsAct(Request $request)
    {
        $request->validate([
            'comment' => 'required',
            'id_post' => 'required'
        ]);

        $comment = Comments::create([
            'id_user'       => Auth::id(),
            'id_post'       => $request->id_post,
            'id_comment'    => $request->id_comment,
            'id_user_reply' => $request->id_user_reply,
            'comment'       => $request->comment
        ]);

        return response()->json([
            'id' => $comment->id,
            'id_post' => $comment->id_post,
            'id_comment' => $comment->id_comment,
            'user_id' => $comment->user->id,
            'username' => $comment->user->name,
            'comment' => $comment->comment,
            'avatar' => empty($comment->user->prflImg)
                ? asset('staticImages/noprofile.jpeg')
                : asset('images/users/' . $comment->user->prflImg),

        ]);
    }

    public function smartReminder()
    {
        $user = Auth::user()->parent->first();
        $now = Carbon::now('Asia/Jakarta');

        // -------------------------------------------------
        // 1️⃣ Ambil semua ScoreGame user
        // -------------------------------------------------
        $scoreGames = ScoreGame::with('targetCheck')
            ->where('id_user', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // -------------------------------------------------
        // 2️⃣ Notifikasi Kesehatan
        // -------------------------------------------------
        $organData = $scoreGames->groupBy('id_hlthtrckr')->map(function ($group) {

            $averageScore = round($group->avg('score'), 2);

            return [
                'organ' => $group->first()->targetCheck->organ ?? 'Unknown',
                'average_score' => $averageScore,
                'last_update' => $group->first()->created_at,
                'score_type' => match (true) {
                    $averageScore < 50 => 'buruk',
                    $averageScore <= 70 => 'cukup',
                    default => null,
                }
            ];
        })->filter(fn($item) => $item['score_type'] !== null);

        $notificationsArticle = collect();

        $currentGame = Games::where('startTime', '<=', $now)
            ->where('endTime', '>=', $now)
            ->orderBy('startTime', 'asc')
            ->first();

        $scoreGamesByArticle = $scoreGames->keyBy('id_artclGame');

        if ($currentGame) {

            // Ambil artikel game aktif
            $articleGames = ArticleGames::where('id_game', $currentGame->id)
                ->orderBy('id', 'asc')
                ->get();

            $totalArticles = $articleGames->count();

            if ($totalArticles > 0) {

                $gameStart = Carbon::parse($currentGame->startTime);
                $gameEnd   = Carbon::parse($currentGame->endTime);

                // total durasi game
                $totalSeconds = $gameEnd->diffInSeconds($gameStart);

                // durasi per artikel (slot)
                $slotDuration = $totalSeconds / $totalArticles;

                // cari slot ke-berapa sekarang
                $elapsedSeconds = $now->diffInSeconds($gameStart);
                $currentSlot = floor($elapsedSeconds / $slotDuration);

                // batasi slot max
                if ($currentSlot >= $totalArticles) {
                    $currentSlot = $totalArticles - 1;
                }

                // ambil artikel sesuai slot
                $targetArticle = $articleGames[$currentSlot];

                $alreadySubmitted = $scoreGamesByArticle->has($targetArticle->id);

                // Kalau belum dimainkan → kasih notif
                if (!$alreadySubmitted) {
                    $slotStart = $gameStart->copy()->addSeconds($slotDuration * $currentSlot);

                    $notificationsArticle->push([
                        'type' => 'article',
                        'message' => "{$targetArticle->titleGame} — Anda belum memainkan game ini. Silakan mainkan!",
                        'time' => $slotStart
                    ]);
                }
            }
        }


        $timeLimit = $now->copy()->subHours(5);

        $posts = Post::with('user')
            ->where('created_at', '>=', $timeLimit)
            ->where('id_user', '!=', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $notificationsPosts = $posts->map(function ($post) {
            return [
                'type' => 'post',
                'message' => "{$post->user->name} baru saja menambahkan sebuah postingan",
                'time' => $post->created_at
            ];
        });


        $notifications = collect();

        // Kesehatan
        foreach ($organData as $item) {

            $msg = match ($item['score_type']) {
                'buruk' => "Kesehatan {$item['organ']} BURUK! Harap segera perhatikan kesehatan pasien.",
                'cukup' => "Kesehatan {$item['organ']} CUKUP. Tolong perhatikan kesehatan pasien.",
            };

            $notifications->push([
                'type' => 'health',
                'message' => $msg,
                'time' => $item['last_update']
            ]);
        }

        // Game aktif
        $notifications = $notifications->merge($notificationsArticle);

        // Postingan
        $notifications = $notifications->merge($notificationsPosts);

        // Urutkan terbaru → terlama
        $notifications = $notifications->sortByDesc('time')->values();


        return view('clientWeb.smartReminder.index', [
            'notifications' => $notifications
        ]);
    }
}
