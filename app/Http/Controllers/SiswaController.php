<?php

namespace App\Http\Controllers;

use App\Exports\SiswaExport;
use App\Imports\SiswaImport;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::orderBy('nama_siswa', 'asc')->get();
        return view('backend.v_siswa.index', [
            'judul' => 'Data Siswa',
            'index' => $siswa,
            'sumber_list' => Siswa::SUMBER,
            'status_list'  => Siswa::STATUS,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.v_siswa.create', [
            'judul'        => 'Tambah Data Siswa',
            'sumber'       => Siswa::SUMBER,
            'hasil'        => Siswa::HASIL,
            'respon'       => Siswa::RESPON,
            'status'       => Siswa::STATUS,
            'jenis_market' => Siswa::JENIS,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_blasting' => 'required|date',
            'sumber'           => 'required',
            'detail_data'      => 'required|max:50',
            'informasi'        => 'required|max:50',
            'nama_siswa'       => 'required|max:50',
            'hp'               => 'required|digits_between:10,15|unique:siswa,hp',
            'hasil'            => 'required',
            'respon'           => 'required',
            'status'           => 'required',
            'jenis_market'     => 'nullable',
            'keterangan'       => 'nullable|max:50',
        ], [
            'hp.unique' => 'Nomer Hp Sudah Terdaftar',
        ]);

        Siswa::create($validated);

        return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil tersimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('backend.v_siswa.edit', [
            'judul'        => 'Edit Data Siswa',
            'edit'         => $siswa,
            'sumber'       => Siswa::SUMBER,
            'hasil'        => Siswa::HASIL,
            'respon'       => Siswa::RESPON,
            'status'       => Siswa::STATUS,
            'jenis_market' => Siswa::JENIS,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'tanggal_blasting' => 'required|date',
            'sumber'           => 'required',
            'detail_data'      => 'required|max:50',
            'informasi'        => 'required|max:50',
            'nama_siswa'       => 'required|max:50',
            'hp'               => 'required|digits_between:10,15|unique:siswa,hp,' . $id,
            'hasil'            => 'required',
            'respon'           => 'required',
            'status'           => 'required',
            'jenis_market'     => 'nullable',
            'keterangan'       => 'nullable|max:50',
        ], [
            'hp.unique' => 'Nomer Hp Sudah Terdaftar',
        ]);

        $siswa->update($validated);

        return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->route('backend.siswa.index')->with('success', 'Data berhasil dihapus');
    }

    // ─────────────────────────────────────────
    //  EXPORT
    // ─────────────────────────────────────────

    /**
     * Export data siswa ke Excel (.xlsx)
     * Mendukung filter opsional: sumber, status, tanggal_from, tanggal_to
     */
    public function export(Request $request)
    {
        $filters = $request->only(['sumber', 'status', 'tanggal_from', 'tanggal_to']);

        $filename = 'data-siswa-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new SiswaExport($filters), $filename);
    }

    // ─────────────────────────────────────────
    //  IMPORT
    // ─────────────────────────────────────────

    /**
     * Tampilkan halaman import beserta template download
     */
    public function importForm()
    {
        return view('backend.v_siswa.import', [
            'judul' => 'Import Data Siswa',
        ]);
    }

    /**
     * Proses upload & import file Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:20480', // max 20 MB
        ], [
            'file.required' => 'File wajib dipilih.',
            'file.mimes'    => 'Format file harus .xlsx, .xls, atau .csv.',
            'file.max'      => 'Ukuran file maksimal 20 MB.',
        ]);

        $import = new SiswaImport();

        Excel::import($import, $request->file('file'));

        $imported = $import->getRowsImported();
        $skipped  = $import->getRowsSkipped();
        $failures = $import->failures();
        $errors   = $import->errors();

        $message = "Import selesai: {$imported} data berhasil ditambahkan";
        if ($skipped > 0) {
            $message .= ", {$skipped} data dilewati (duplikat/kosong)";
        }
        if (count($failures) > 0) {
            $message .= ', ' . count($failures) . ' baris gagal validasi';
        }

        return redirect()->route('backend.siswa.index')
            ->with('success', $message)
            ->with('import_failures', $failures);
    }

    /**
     * Download template Excel untuk import
     */
    public function downloadTemplate()
    {
        $filename = 'template-import-siswa.xlsx';

        return Excel::download(new \App\Exports\SiswaTemplateExport(), $filename);
    }
}