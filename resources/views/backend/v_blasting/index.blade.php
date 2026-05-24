@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive bg-white rounded h-100 p-4">
                            <h3 class="mb-4">{{ $judul }}</h3>
                            <a href="{{ route('backend.blasting.create') }}"> 
                            <button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Create</button> </a> 
                            <br>
                            <table id="myTable" class="table text-nowrap">
                                <br>
                                <thead>
                                    <tr>
                                        <th rowspan="2">No.</th>
                                        <th rowspan="2">Eksekutor</th>
                                        <th rowspan="2">Tanggal</th>
                                        <th rowspan="2">Sumber Data</th>
                                        <th rowspan="2">Detail Data</th>
                                        <th rowspan="2">Total Data</th>
                                        <th rowspan="2">Berhasil Diblasting</th>
                                        <th rowspan="2">Sisa Data</th>
                                        <th colspan="2" class="text-center">HASIL</th>
                                        <th rowspan="2">Keterangan</th>
                                        <th rowspan="2">Aksi</th>
                                    </tr>
                                    <tr>
                                        <th>Valid</th>
                                        <th>Tidak Valid</th>
                                    </tr>
                                </thead>

                                <tbody>
                                     @foreach ($index as $row) 
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td> {{$row->user->nama}}</td>
                                        <td> {{$row->tanggal}}</td>
                                        <td> {{$row->sumber_data}} </td>
                                        <td> {{$row->detail_data}} </td>
                                        <td> {{$row->total_data}}</td>
                                        <td> {{$row->berhasil}} </td>
                                        <td> {{$row->sisa_data}} </td>
                                        <td> {{$row->valid}}</td>
                                        <td> {{$row->tidak_valid}}</td>
                                        
                                        <td> {{$row->keterangan}}</td>
                                 <td> 
                                    <a href="{{ route('backend.blasting.edit', $row->id) }}" title="Ubah Data"> 
                                        <button type="button" class="btn btn-info btn-sm"><i class="far fa-edit"></i> Ubah</button> 
                                    </a> 
 
                                    <form method="POST" action="{{ route('backend.blasting.destroy', $row->id) }}" style="display: inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" title='Hapus Data' data-konf-delete="{{ $row->user->nama }}"> 
                                            <i class="fas fa-trash"></i> Hapus</button> 
                                    </form> 
                                </td>
                                    </tr>
                                     @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
@endsection 