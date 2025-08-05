<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TypedeBien;

class TypedeBienController extends Controller
{
    //

    /**
     * Display a listing of the resource.
     */
    public function index()
    {        $typedeBiens = TypedeBien::all();
        return view('typedeBiens.index', compact('typedeBiens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {        return view('typedeBiens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
        TypedeBien::create($request->all());
        return redirect()->route('typedeBiens.index')->with('success', 'Type de bien créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(TypedeBien $typedeBien)
    {
        return view('typedeBien.show', compact('typedeBien'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TypedeBien $typedeBien)
    {
        return view('typedeBiens.edit', compact('typedeBien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TypedeBien $typedeBien)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
        $typedeBien->update($request->all());
        return redirect()->route('typedeBiens.index')->with('success', 'Type de bien mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TypedeBien $typedeBien)
    {
        $typedeBien->delete();
        return redirect()->route('typedeBiens.index')->with('success', 'Type de bien supprimé avec succès.');
    }


}
