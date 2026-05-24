@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

                <div class="row">
                    <div class="col-12">
                        <div class="bg-white rounded h-100 p-4">
                            <h3 class="mb-4">{{ $judul }}</h3>
                            <a href="{{ route('backend.baak.create') }}"> 
                            <button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Create</button> </a> 
                            <br>
                            <table id="myTable" class="table">
                                <br>
                                <thead>
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Sumber Data</th>
                                        <th scope="col">Detail Data</th>
                                        <th scope="col">Informasi</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                     @foreach ($index as $row) 
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td> {{$row->tanggal}}</td>
                                        <td> {{$row->sumber_data}} </td>
                                        <td> {{$row->detail_data}} </td>
                                        <td> {{$row->informasi}} </td>
                                        <td> {{$row->total_data}} </td>
                                 <td> 
                                    <a href="{{ route('backend.baak.edit', $row->id) }}" title="Ubah Data"> 
                                        <button type="button" class="btn btn-info btn-sm"><i class="far fa-edit"></i> Ubah</button> 
                                    </a> 
 
                                    <form method="POST" action="{{ route('backend.baak.destroy', $row->id) }}" style="display: inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" title='Hapus Data' data-konf-delete=""> 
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

                   {{-- contentAkhir --}}
@endsection 