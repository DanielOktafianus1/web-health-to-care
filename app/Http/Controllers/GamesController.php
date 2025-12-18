<?php

namespace App\Http\Controllers;

use App\Models\ArticleGames;
use App\Models\Games;
use App\Models\HealthTracker;
use Illuminate\Http\Request;

class GamesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Games::get();
        return view('adminWeb.game.index', compact('games'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $game = Games::orderBy('endTime', 'desc')->first();
        $lastEndTime = $game->endTime ?? null;
        $healthTrackers = HealthTracker::get();
        return view('adminWeb.game.create', compact('lastEndTime', 'healthTrackers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        // return;
        $request->validate([
            'ttlGame' => 'required|string|max:100',
            'gameDesc' => 'required|string',
            'gameThmbnl' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2028',
            'startTime' => 'required|date',
            'endTime' => 'required|date|after_or_equal:startTime',

            'artclThmbnl.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2028',
            'titleGame.*' => 'required|string|max:100',
            'linkGame.*' => 'nullable|string|max:255',
            'artclDesc.*' => 'required|string',
            'healthTracker.*' => 'nullable|string',
        ]);

        try {

            $gameThumbnail = null;

            if ($request->hasFile('gameThmbnl')) {
                $file = $request->file('gameThmbnl');
                $gameThumbnail = time() . '-' . $file->getClientOriginalName();
                $file->move(public_path('images/games'), $gameThumbnail);
            }

            $startTime = str_replace('T', ' ', $request->startTime);
            $endTime = str_replace('T', ' ', $request->endTime);

            $game = Games::create([
                'ttlGame' => $request->ttlGame,
                'startTime' => $startTime,
                'endTime' => $endTime,
                'desc' => $request->gameDesc,
                'thumbnail' => $gameThumbnail,
            ]);

            if ($request->has('titleGame')) {
                foreach ($request->titleGame as $index => $artcTitle) {
                    $artcThmbnl = null;
                    if ($request->hasFile('artclThmbnl') && isset($request->file('artclThmbnl')[$index])) {
                        $file = $request->file('artclThmbnl')[$index];
                        $artcThmbnl = time() . '-' . uniqid() . '-' . $file->getClientOriginalName();
                        $file->move(public_path('images/articles'), $artcThmbnl);
                    }

                    ArticleGames::create([
                        'id_game' => $game->id,
                        'titleGame' => $artcTitle,
                        'desc' => $request->artclDesc[$index],
                        'thumbnail' => $artcThmbnl,
                        'linkGame' => $request->linkGame[$index],
                        'healthTracker' => $request->healthTracker[$index],
                    ]);
                }
            }

            return redirect()->route('games.index')->with('success', 'Game and Articles created successfully!');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->route('games.create')
                ->with('fail', 'Game and Articles creation failed!')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Games $games)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $game = Games::findOrFail($id);


        $articleGame = ArticleGames::where('id_game', $id)->get();

        $time = Games::orderBy('endTime', 'desc')->first();
        $lastEndTime = $time->endTime;

        $healthTrackers = HealthTracker::get();
        return view('adminWeb.game.edit', compact('articleGame', 'game', 'lastEndTime', 'healthTrackers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // dd($request->all());
        $request->validate([
            'ttlGame' => 'required|string|max:100',
            'gameDesc' => 'required|string',
            'gameThmbnl' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2028',
            'startTime' => 'nullable|date',
            'endTime' => 'nullable|date|after_or_equal:startTime',

            'artclThmbnl.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2028',
            'titleGame.*' => 'required|string|max:100',
            'linkGame.*' => 'nullable|string|max:255',
            'artclDesc.*' => 'required|string',
            'healthTracker.*' => 'nullable|string',

            'articleId.*' => 'nullable|integer',
        ]);

        try {

            $gameThumbnail = null;

            if (empty($request->gameThmbnl)) {
                $gameThumbnailLast = Games::findOrFail($id);
                $gameThumbnail = $gameThumbnailLast->thumbnail;
            } else {

                if ($request->hasFile('gameThmbnl')) {
                    $file = $request->file('gameThmbnl');
                    $gameThumbnail = time() . '-' . $file->getClientOriginalName();
                    $file->move(public_path('images/games'), $gameThumbnail);
                }
            }

            $game = Games::findOrFail($id);

            $startTime = str_replace('T', ' ', $request->startTime);

            if (empty($request->startTime)) {
                $startTime = $game->startTime;
            }

            $endTime = str_replace('T', ' ', $request->endTime);
            if (empty($request->endTime)) {
                $endTime = $game->endTime;
            }

            $game->update([
                'ttlGame' => $request->ttlGame,
                'startTime' => $startTime,
                'endTime' => $endTime,
                'desc' => $request->gameDesc,
                'thumbnail' => $gameThumbnail,
            ]);

            if ($request->has('titleGame')) {
                foreach ($request->titleGame as $index => $artcTitle) {

                    $articleId = $request->articleId[$index] ?? null;

                    if (!$articleId) {
                        $artcThmbnl = null;
                        if ($request->hasFile('artclThmbnl') && isset($request->file('artclThmbnl')[$index])) {
                            $file = $request->file('artclThmbnl')[$index];
                            $artcThmbnl = time() . '-' . uniqid() . '-' . $file->getClientOriginalName();
                            $file->move(public_path('images/articles'), $artcThmbnl);
                        }

                        ArticleGames::create([
                            'id_game' => $game->id,
                            'titleGame' => $artcTitle,
                            'desc' => $request->artclDesc[$index],
                            'thumbnail' => $artcThmbnl,
                            'linkGame' => $request->linkGame[$index],
                            'healthTracker' => $request->healthTracker[$index],
                        ]);
                    } else {
                        // $articleId = $request->articleId[$index];
                        $articleGame = ArticleGames::findOrFail($articleId);
                        $artcThmbnl = $articleGame->thumbnail;

                        if ($request->hasFile('artclThmbnl') && isset($request->file('artclThmbnl')[$index])) {
                            $file = $request->file('artclThmbnl')[$index];
                            $artcThmbnl = time() . '-' . uniqid() . '-' . $file->getClientOriginalName();
                            $file->move(public_path('images/articles'), $artcThmbnl);
                        }


                        $articleGame->update([
                            'id_game' => $game->id,
                            'titleGame' => $artcTitle,
                            'desc' => $request->artclDesc[$index],
                            'thumbnail' => $artcThmbnl,
                            'linkGame' => $request->linkGame[$index],
                            'healthTracker' => $request->healthTracker[$index],
                        ]);
                    }
                }
            }

            return redirect()->route('games.index')->with('success', 'Game and Articles updated successfully!');
        } catch (\Exception $e) {
            // jika error, bisa lihat pesan
            dd($e->getMessage());

            return back()
                ->with('fail', 'Game and Articles update failed!')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $game = Games::findOrFail($id);
        $articleGames =  ArticleGames::where('id_game', $id)->get();

        foreach ($articleGames as $articleGame) {
            $articleGame->delete();
        }

        $game->delete();

        return redirect()->back()->with('success', 'Game deleted successfully!');
    }
}
