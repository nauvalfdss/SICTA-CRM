<?php

namespace App\Http\Controllers;

use App\Models\Detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail = Detail::OrderBy('nama_siswa', 'asc')->get();
        return view('backend.v_detail.index', [
            'judul' => 'Data Detail Blasting',
            'index' => $detail
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $judul = "Tambah Data Detail Hasil Blasting";
        $sumber = Detail::SUMBER;
        $hasil = Detail::HASIL;
        $respon = Detail::RESPON;
        $status = Detail::STATUS;
        $jenis_market = Detail::JENIS;

        return view('backend.v_detail.create', compact(
            'judul',
            'sumber',
            'hasil',
            'respon',
            'status',
            'jenis_market',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

        'tanggal_blasting' => 'required|date',
        'sumber' => 'required',
        'detail_data' => 'required|max:50',
        'informasi' => 'required|max:50',
        'nama_siswa' => 'required|max:50',
        'hp' => 'required|digits_between:10,15|unique:detail,hp',            
        'hasil' => 'required',
        'respon' => 'required',
        'status' => 'required',
        'jenis_market' => 'nullable',
        'keterangan' => 'nullable|max:50'

        ]);

        Detail::create($validated);


        return redirect()->route('backend.detail.index')->with('success', 'Data berhasil tersimpan'); 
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
        $detail = Detail::findOrFail($id);
        return view('backend.v_detail.edit', [
            'judul' => 'Data Siswa',
            'edit' => $detail,
            'sumber' => Detail::SUMBER,
            'hasil' => Detail::HASIL,
            'respon' => Detail::RESPON,
            'status' => Detail::STATUS,
            'jenis_market' => Detail::JENIS
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $detail = Detail::findOrFail($id);

        $validated = $request->validate([
        'tanggal_blasting' => 'required|date',
        'sumber' => 'required',
        'detail_data' => 'required|max:50',
        'informasi' => 'required|max:50',
        'nama_siswa' => 'required|max:50',
        'hp' => 'required|digits_between:10,15|unique:detail,hp,' . $id,
        'hasil' => 'required',
        'respon' => 'required',
        'status' => 'required',
        'jenis_market' => 'nullable',
        'keterangan' => 'nullable|max:50'
    ]);

     $validated['user_id'] = Auth::user()->id;
     $detail->update($validated);

     return redirect()->route('backend.detail.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Detail::findOrFail($id); 
        $user->delete(); 
        return redirect()->route('backend.detail.index')->with('success', 'Data berhasil dihapus');
    }
}
