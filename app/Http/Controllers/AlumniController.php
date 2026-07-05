<?php

namespace App\Http\Controllers;

use App\Exports\AlumniExport;
use App\Exports\AlumniTemplateExport;
use App\Imports\AlumniImport;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AlumniController extends Controller
{
    public function index()
    {
        $alumni = Alumni::orderBy('nama_alumni', 'asc')->get();
        return view('backend.v_alumni.index', [
            'judul' => 'Data Alumni',
            'index' => $alumni,
        ]);
    }

    public function create()
    {
        return view('backend.v_alumni.create', [
            'judul'             => 'Tambah Data Alumni',
            'sumber_data'       => Alumni::SUMBER,
            'detail_data'       => Alumni::DETAIL,
            'hasil_validasi'    => Alumni::HASIL,
            'respon_responden'  => Alumni::RESPON,
            'status_registrasi' => Alumni::STATUS,
            'jenis_market'      => Alumni::JENIS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sumber_data'       => 'required',
            'detail_data'       => 'required',
            'informasi'         => 'required|max:50',
            'nama_alumni'       => 'required|max:50',
            'hp'                => 'required|max:15',
            'email_alumni'      => 'required|email',
            'tanggal_yudisium'  => 'required|date',
            'hasil_validasi'    => 'required',
            'respon_responden'  => 'required',
            'status_registrasi' => 'required',
            'jenis_market'      => 'required',
            'keterangan'        => 'required|max:50',
        ]);

        Alumni::create($validated);

        return redirect()->route('backend.alumni.index')->with('success', 'Data berhasil ditambah');
    }

    public function show(Alumni $alumni) {}

    public function edit(string $id)
    {
        $alumni = Alumni::findOrFail($id);
        return view('backend.v_alumni.edit', [
            'judul'             => 'Ubah Data Alumni',
            'edit'              => $alumni,
            'sumber_data'       => Alumni::SUMBER,
            'detail_data'       => Alumni::DETAIL,
            'hasil_validasi'    => Alumni::HASIL,
            'respon_responden'  => Alumni::RESPON,
            'status_registrasi' => Alumni::STATUS,
            'jenis_market'      => Alumni::JENIS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $alumni = Alumni::findOrFail($id);

        $validated = $request->validate([
            'sumber_data'       => 'required',
            'detail_data'       => 'required',
            'informasi'         => 'required|max:50',
            'nama_alumni'       => 'required|max:50',
            'hp'                => 'required|max:15',
            'email_alumni'      => 'required|email',
            'tanggal_yudisium'  => 'required|date',
            'hasil_validasi'    => 'required',
            'respon_responden'  => 'required',
            'status_registrasi' => 'required',
            'jenis_market'      => 'required',
            'keterangan'        => 'required|max:50',
        ]);

        $alumni->update($validated);
        return redirect()->route('backend.alumni.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy(string $id)
    {
        Alumni::findOrFail($id)->delete();
        return redirect()->route('backend.alumni.index')->with('success', 'Data berhasil dihapus');
    }

    // ─────────────────────────────────────────────────────────────────
    //  EXPORT
    // ─────────────────────────────────────────────────────────────────

    public function export()
    {
        $filename = 'data-alumni-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new AlumniExport(), $filename);
    }

    // ─────────────────────────────────────────────────────────────────
    //  IMPORT
    // ─────────────────────────────────────────────────────────────────

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:20480',
        ], [
            'file.required' => 'File wajib dipilih.',
            'file.mimes'    => 'Format file harus .xlsx, .xls, atau .csv.',
            'file.max'      => 'Ukuran file maksimal 20 MB.',
        ]);

        $import = new AlumniImport();
        Excel::import($import, $request->file('file'));

        $imported = $import->getRowsImported();
        $skipped  = $import->getRowsSkipped();
        $failures = $import->failures();

        $message = "Import selesai: {$imported} data berhasil ditambahkan";
        if ($skipped > 0) {
            $message .= ", {$skipped} data dilewati (duplikat/kosong)";
        }
        if (count($failures) > 0) {
            $message .= ', ' . count($failures) . ' baris gagal validasi';
        }

        return redirect()->route('backend.alumni.index')
            ->with('success', $message)
            ->with('import_failures', $failures);
    }

    // ─────────────────────────────────────────────────────────────────
    //  DOWNLOAD TEMPLATE
    // ─────────────────────────────────────────────────────────────────

    public function downloadTemplate()
    {
        return Excel::download(new AlumniTemplateExport(), 'template-import-alumni.xlsx');
    }
}