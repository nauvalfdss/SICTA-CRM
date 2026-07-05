<?php

namespace App\Http\Controllers;

use App\Exports\DetailExport;
use App\Imports\DetailImport;
use App\Models\Detail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DetailController extends Controller
{
    public function index()
    {
        $detail = Detail::orderBy('nama_siswa', 'asc')->get();
        return view('backend.v_detail.index', [
            'judul' => 'Data Detail Blasting',
            'index' => $detail,
        ]);
    }

    public function create()
    {
        return view('backend.v_detail.create', [
            'judul'        => 'Tambah Data Detail Hasil Blasting',
            'sumber'       => Detail::SUMBER,
            'hasil'        => Detail::HASIL,
            'respon'       => Detail::RESPON,
            'status'       => Detail::STATUS,
            'jenis_market' => Detail::JENIS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_blasting' => 'required|date',
            'sumber'           => 'required',
            'detail_data'      => 'required|max:50',
            'informasi'        => 'required|max:50',
            'nama_siswa'       => 'required|max:50',
            'hp'               => 'required|digits_between:10,15|unique:detail,hp',
            'hasil'            => 'required',
            'respon'           => 'required',
            'status'           => 'required',
            'jenis_market'     => 'nullable',
            'keterangan'       => 'nullable|max:50',
        ]);

        Detail::create($validated);

        return redirect()->route('backend.detail.index')->with('success', 'Data berhasil tersimpan');
    }

    public function show(string $id) {}

    public function edit(string $id)
    {
        $detail = Detail::findOrFail($id);
        return view('backend.v_detail.edit', [
            'judul'        => 'Ubah Data Detail Blasting',
            'edit'         => $detail,
            'sumber'       => Detail::SUMBER,
            'hasil'        => Detail::HASIL,
            'respon'       => Detail::RESPON,
            'status'       => Detail::STATUS,
            'jenis_market' => Detail::JENIS,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $detail = Detail::findOrFail($id);

        $validated = $request->validate([
            'tanggal_blasting' => 'required|date',
            'sumber'           => 'required',
            'detail_data'      => 'required|max:50',
            'informasi'        => 'required|max:50',
            'nama_siswa'       => 'required|max:50',
            'hp'               => 'required|digits_between:10,15|unique:detail,hp,' . $id,
            'hasil'            => 'required',
            'respon'           => 'required',
            'status'           => 'required',
            'jenis_market'     => 'nullable',
            'keterangan'       => 'nullable|max:50',
        ]);

        $detail->update($validated);

        return redirect()->route('backend.detail.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        Detail::findOrFail($id)->delete();
        return redirect()->route('backend.detail.index')->with('success', 'Data berhasil dihapus');
    }

    // ─────────────────────────────────────────────────────────────────
    //  EXPORT
    // ─────────────────────────────────────────────────────────────────

    public function export()
    {
        $filename = 'data-detail-blasting-' . now()->format('Ymd-His') . '.xlsx';
        return Excel::download(new DetailExport(), $filename);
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

        $import = new DetailImport();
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

        return redirect()->route('backend.detail.index')
            ->with('success', $message)
            ->with('import_failures', $failures);
    }
}