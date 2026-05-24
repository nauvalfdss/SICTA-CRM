@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive bg-white rounded h-100 p-4">
                            <h3 class="mb-4">{{ $judul }}</h3>
                            <a href="{{ route('backend.detail.create') }}"> 
                            <button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Create</button> </a> 
                            <br>
                            <table id="myTable" class="table text-nowrap">
                                <br>
                                <thead>
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Tanggal Blasting</th>
                                        <th scope="col">Sumber Data Blasting </th>
                                        <th scope="col">Detail Data </th>
                                        <th scope="col">Informasi</th>
                                        <th scope="col">Nama Siwa</th>
                                        <th scope="col">No Hp</th>
                                        <th scope="col">Hasil Validasi</th>
                                        <th scope="col">Respon Respoden</th>
                                        <th scope="col">Status Registrasi</th>
                                        <th scope="col">Jenis Market</th>
                                        <th scope="col">Keterangan</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                     @foreach ($index as $row) 
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td> {{$row->tanggal_blasting}}</td>
                                        <td> {{$row->sumber}} </td>
                                        <td> {{$row->detail_data}} </td>
                                        <td> {{$row->informasi}} </td>
                                        <td> {{$row->nama_siswa}}</td>
                                        <td> {{$row->hp}}</td>
                                        <td> {{$row->hasil}}</td>
                                        <td> {{$row->respon}}</td>
                                        <td> {{$row->status}}</td>
                                        <td> {{$row->jenis_market}}</td>
                                        <td> {{$row->keterangan}}</td>
                                 <td> 
                                    <a href="{{ route('backend.detail.edit', $row->id) }}" title="Ubah Data"> 
                                        <button type="button" class="btn btn-info btn-sm"><i class="far fa-edit"></i> Ubah</button> 
                                    </a> 
 
                                    <form method="POST" action="{{ route('backend.detail.destroy', $row->id) }}" style="display: inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" title='Hapus Data' data-konf-delete="{{ $row->nama_siswa }}"> 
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