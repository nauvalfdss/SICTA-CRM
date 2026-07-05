<?php

namespace App\Http\Controllers;

use App\Exports\LeadsExport;
use App\Imports\LeadsImport;
use App\Models\Leads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class LeadsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $judul = "Data Leads";

        $index = Leads::with('user')->latest()->get();

        return view('backend.v_leads.index', compact('judul','index'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $judul = "Tambah Leads";
        $informasi = Leads::INFORMASI;
        $status = Leads::STATUS;
        $sumber = Leads::SUMBER;
        $jenis_market = Leads::JENIS;

        return view('backend.v_leads.create', compact(
            'judul',
            'informasi',
            'status',
            'sumber',
            'jenis_market'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_awal' => 'required|date',
            'hp' => 'required|digits_between:10,15|unique:leads,hp',            
            'informasi' => 'required',
            'status' => 'required',
            'keterangan' => 'nullable|max:100',
            'sumber' => 'required',
            'followup' => 'nullable|max:10',
            'tanggal_followup' => 'nullable|date',
            'jenis_market' => 'nullable'
        ],[
        'hp.unique' => 'Nomer Hp Sudah Terdaftar',
        ]);
        $validated['user_id'] = Auth::user()->id;
        Leads::create($validated);
        return redirect()->route('backend.leads.index')->with('success', 'Data berhasil tersimpan'); 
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
    $leads = Leads::findOrFail($id);

    return view('backend.v_leads.edit', [
        'judul' => 'Target Sales',
        'edit' => $leads,
        'informasi' => Leads::INFORMASI,
        'status' => Leads::STATUS,
        'sumber' => Leads::SUMBER,
        'jenis_market' => Leads::JENIS
    ]);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    $lead = Leads::findOrFail($id);

    $validated = $request->validate([
        'tanggal_awal' => 'required|date',
        'hp' => 'required|digits_between:10,15|unique:leads,hp,' . $id. ',leads_id',
        'informasi' => 'required',
        'status' => 'required',
        'keterangan' => 'nullable|max:100',
        'sumber' => 'required',
        'followup' => 'nullable|max:10',
        'tanggal_followup' => 'nullable|date',
        'jenis_market' => 'required'
    ],[
        'hp.unique' => 'Nomer Hp Sudah Terdaftar',
        ]);

    $validated['user_id'] = Auth::user()->id;

    $lead->update($validated);

    return redirect()->route('backend.leads.index')
        ->with('success', 'Data berhasil diperbarui');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Leads::findOrFail($id); 
        $user->delete(); 
        return redirect()->route('backend.leads.index')->with('success', 'Data berhasil dihapus');
    }

    public function import(Request $request)
{

    ini_set('memory_limit', '512M');
    ini_set('max_execution_time', 300);
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv|max:10240', // max 10MB
    ]);

    try {
        $import = new LeadsImport();
        Excel::import($import, $request->file('file'));

        $errorCount = count($import->errors());
        $message = 'Import berhasil dilakukan!';
        if ($errorCount > 0) {
            $message .= " ({$errorCount} baris dilewati karena error)";
        }

        return redirect()->route('backend.leads.index')
            ->with('success', $message);

    } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
        $failures = $e->failures();
        $errorMsg = 'Import gagal. Error pada baris: ';
        foreach ($failures as $failure) {
            $errorMsg .= 'Baris ' . $failure->row() . ' - ' . implode(', ', $failure->errors()) . '. ';
        }
        return redirect()->back()->with('error', $errorMsg);

    } catch (\Exception $e) {
        return redirect()->back()
            ->with('error', 'Import gagal: ' . $e->getMessage());
    }
    }

    public function export()
{
    return Excel::download(
        new LeadsExport,
        'data-leads.xlsx',
        \Maatwebsite\Excel\Excel::XLSX,
        [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]
    );
}
}
