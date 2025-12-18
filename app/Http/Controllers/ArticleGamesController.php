<?php

namespace App\Http\Controllers;

use App\Models\articleGames;
use Illuminate\Http\Request;

class ArticleGamesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(articleGames $articleGames)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(articleGames $articleGames)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, articleGames $articleGames)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $article = ArticleGames::findOrFail($id);
            $article->delete();

            return response()->json([
                'success' => true,
                'message' => 'Artikel berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus artikel.'
            ]);
        }
    }
}
