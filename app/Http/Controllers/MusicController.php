<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    public function index()
    {
        $music = Music::all();
        return view('music.index', compact('music'));
    }

    public function create()
    {
        return view('music.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'artists' => 'required|string|max:255',
            'genre'   => 'required|string|max:255',
        ]);

        Music::create($request->only('title', 'artists', 'genre'));

        return redirect()->route('music.index')
                         ->with('success', 'Music created successfully.');
    }

    public function show(Music $music)
    {
        return view('music.show', compact('music'));
    }

    public function edit(Music $music)
    {
        return view('music.edit', compact('music'));
    }

    public function update(Request $request, Music $music)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'artists' => 'required|string|max:255',
            'genre'   => 'required|string|max:255',
        ]);

        $music->update($request->only('title', 'artists', 'genre'));

        return redirect()->route('music.index')
                         ->with('success', 'Music updated successfully.');
    }

    public function destroy(Music $music)
    {
        $music->delete();
        return redirect()->route('music.index')
                         ->with('success', 'Music deleted successfully.');
    }
}