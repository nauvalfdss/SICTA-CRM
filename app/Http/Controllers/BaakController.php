<?php

namespace App\Http\Controllers;

use App\Models\Baak;
use Illuminate\Http\Request;

class BaakController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $baak = Baak::orderBy('updated_at', 'desc')->get(); 
        return view('backend.v_baak.index', [ 
            'judul' => 'Data BAAK', 
            'index' => $baak 
        ]); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_baak.create', [
            'judul' => 'Data BAAK'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_data' => 'required|max:50',
            'detail_data' => 'required|max:50',
            'informasi' => 'required|max:50',
            'total_data' => 'required|max:10'
        ]);

        Baak::create($validated);

        return redirect()->route('backend.baak.index')->with('success', 'Data Berhasil Disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Baak $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $baak = Baak::findOrFail($id);
        return view('backend.v_baak.edit', [
            'judul' => 'Ubah Data BAAK',
            'edit' => $baak
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $baak = Baak::findOrFail($id);

         $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_data' => 'required|max:50',
            'detail_data' => 'required|max:50',
            'informasi' => 'required|max:50',
            'total_data' => 'required|max:10'
        ]);

        $baak->update($validated);
        return redirect()->route('backend.baak.index')->with('success', 'Data Berhasil Diperbarui');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Baak::findOrFail($id);
        $user->delete();
        return redirect()->route('backend.baak.index')->with('success', 'Data Berhasil Dihapus');
    }
}
