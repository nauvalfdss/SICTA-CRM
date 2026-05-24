<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $sales = Sales::orderBy('nama_sales', 'asc')->get(); 
            return view('backend.v_sales.index', [ 
            'judul' => 'Target Sales', 
            'index' => $sales 
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('backend.v_sales.create', [ 
            'judul' => 'Sales', 
        ]); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // dd($request); 
        $validatedData = $request->validate([ 
            'bulan' => 'required|max:15', 
            'nama_sales' => 'required|max:25', 
            'tanggal_awal' => 'required', 
            'tanggal_akhir' => 'required', 
            'target' => 'required|max:10', 
        ]); 
        Sales::create($validatedData); 
        return redirect()->route('backend.sales.index')->with('success', 'Data berhasil tersimpan'); 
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
        $sales = Sales::find($id); 
        return view('backend.v_sales.edit', [ 
                    'judul' => 'Target Sales', 
                    'edit' => $sales 
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $rules = [ 
            'bulan' => 'required|max:15', 
            'nama_sales' => 'required|max:25', 
            'tanggal_awal' => 'required', 
            'tanggal_akhir' => 'required', 
            'target' => 'required|max:10',

        ]; 
        $validatedData = $request->validate($rules); 
        Sales::where('id', $id)->update($validatedData); 
        return redirect()->route('backend.sales.index')->with('success', 'Data berhasil diperbaharui'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Sales::findOrFail($id); 
        $user->delete(); 
        return redirect()->route('backend.sales.index')->with('success', 'Data berhasil dihapus');
    }
}
