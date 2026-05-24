<?php

namespace App\Http\Controllers;

use App\Models\Blasting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlastingController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $index = Blasting::with('user')->latest()->get();
        $judul = "Data Hasil Blasting";

            return view('backend.v_blasting.index', compact('judul', 'index'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $judul = "Tambah Laporan Blasting";
        $sumber_data = Blasting::SUMBER;
        return view('backend.v_blasting.create', compact(
            'judul',
            'sumber_data'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_data' => 'required',
            'detail_data' => 'required|max:50',
            'berhasil' => 'required',
            'valid' => 'required',
            'tidak_valid' => 'required',
            'total_data' => 'required',
            'sisa_data' => 'required',
            'keterangan' => 'required|max:50'
        ]);

        $validated['user_id'] = Auth::user()->id;

        Blasting::create($validated);
        return redirect()->route('backend.blasting.index')->with('success', 'Data Berhasil Tersimpan');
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
    public function edit(string $id)
    {
        $blasting = Blasting::findOrFail($id);

        return view('backend.v_blasting.edit', [
            'judul' => 'Ubah Laporan Blasting',
            'edit' => $blasting,
            'sumber_data' => Blasting::SUMBER
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $blasting = Blasting::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'sumber_data' => 'required',
            'detail_data' => 'required|max:50',
            'berhasil' => 'required',
            'valid' => 'required',
            'tidak_valid' => 'required',
            'total_data' => 'required',
            'sisa_data' => 'required',
            'keterangan' => 'required|max:50'
        ]);

        $validated['user_id'] = Auth::user()->id;

        $blasting->update($validated);

        return redirect()->route('backend.blasting.index')->with('success', 'Data Berhasil Diperbarui');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Blasting::findOrFail($id); 
        $user->delete(); 
        return redirect()->route('backend.blasting.index')->with('success', 'Data berhasil Dihapus');
    }
}
