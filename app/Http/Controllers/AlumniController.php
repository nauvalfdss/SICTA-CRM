<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alumni = Alumni::OrderBy('nama_alumni', 'asc')->get();
        return view('backend.v_alumni.index', [
            'judul' => 'Data Alumni',
            'index' => $alumni
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $judul = "Tambah Data Alumni";
        $sumber_data = Alumni::SUMBER;
        $detail_data = Alumni::DETAIL;
        $hasil_validasi = Alumni::HASIL;
        $respon_responden = Alumni::RESPON;
        $status_registrasi = Alumni::STATUS;
        $jenis_market = Alumni::JENIS;

        return view('backend.v_alumni.create', compact(
            'judul',
            'sumber_data',
            'detail_data',
            'hasil_validasi',
            'respon_responden',
            'status_registrasi',
            'jenis_market'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sumber_data' => 'required',
            'detail_data' => 'required',
            'informasi' => 'required|max:50',
            'nama_alumni' => 'required|max:50',
            'hp' => 'required|max:15',
            'email_alumni' => 'required|email',
            'tanggal_yudisium' => 'required|date',
            'hasil_validasi' => 'required',
            'respon_responden' => 'required',
            'status_registrasi' => 'required',
            'jenis_market' => 'required',
            'keterangan' => 'required|max:50'
        ]);

        Alumni::create($validated);

        return redirect()->route('backend.alumni.index')->with('success', 'Data Berhasil DItambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumni $alumni)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $alumni = Alumni::findOrFail($id);
        return view('backend.v_alumni.edit', [
            'judul' => 'Ubah Data Alumni',
            'edit' => $alumni,
            'sumber_data' => Alumni::SUMBER,
            'detail_data' => Alumni::DETAIL,
            'hasil_validasi' => Alumni::HASIL,
            'respon_responden' => Alumni::RESPON,
            'status_registrasi' => Alumni::STATUS,
            'jenis_market' => Alumni::JENIS
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $alumni = Alumni::findOrFail($id);
        $validated = $request->validate([
            'sumber_data' => 'required',
            'detail_data' => 'required',
            'informasi' => 'required|max:50',
            'nama_alumni' => 'required|max:50',
            'hp' => 'required|max:15',
            'email_alumni' => 'required|email',
            'tanggal_yudisium' => 'required|date',
            'hasil_validasi' => 'required',
            'respon_responden' => 'required',
            'status_registrasi' => 'required',
            'jenis_market' => 'required',
            'keterangan' => 'required|max:50'
        ]);

        $alumni->update($validated);
        return redirect()->route('backend.alumni.index')->with('success', 'Data Berhasil Diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Alumni::findOrFail($id);
        $user -> delete();
        return redirect()->route('backend.alumni.index')->with('success', 'Data Berhasil Dihapus');
    }
}
