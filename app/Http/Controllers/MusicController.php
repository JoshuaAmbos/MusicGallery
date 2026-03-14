<?php

namespace App\Http\Controllers;

use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $musics = Music::latest()->get();
        return view('musics.index', compact('musics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('musics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'artist'=>'required',
            'genre'=>'required',   
        ]);

        Music::create($request->all());
        return redirect()->route('musics.index')->with('success','Music added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Music $music)
    {
        return view('musics.edit', compact('music'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Music $music)
    {
        $request->validate([
            'name'=>'required',
            'artist'=>'required',
            'genre'=>'required',
        ]);

        $music->update($request->all());
        return redirect()->route('musics.index')->with('success','Music updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Music $music)
    {
        $music->delete();
        return redirect()->route('musics.index')->with('success','Music deleted successfully!');
    }
}
