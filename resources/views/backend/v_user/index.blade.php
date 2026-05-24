@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

                <div class="row">
                    <div class="col-12">
                        <div class="bg-white rounded h-100 p-4">
                            <h3 class="mb-4">{{ $judul }}</h3>
                            <a href="{{ route('backend.user.create') }}"> 
                            <button type="button" class="btn btn-success"><i class="fas fa-plus"></i> Create</button> </a> 
                            <br>
                            <table id="myTable" class="table">
                                <br>
                                <thead>
                                    <tr>
                                        <th scope="col">No.</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">No Telp</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                     @foreach ($index as $row) 
                                    <tr>
                                        <th scope="row"> {{ $loop->iteration }}</th>
                                        <td> {{$row->email}}</td>
                                        <td> {{$row->nama}} </td>
                                        <td> {{$row->hp}} </td>
                                         <td> 
                                    @if ($row->role == 1) 
                                    <span class=""></i> 
                                        Staff</span> 
                                    @elseif($row->role == 0) 
                                    <span class=""></i> 
                                        Magang</span> 
                                    @endif 
                                </td> 
                                 <td> 
                                    <a href="{{ route('backend.user.edit', $row->id) }}" title="Ubah Data"> 
                                        <button type="button" class="btn btn-info btn-sm"><i class="far fa-edit"></i> Ubah</button> 
                                    </a> 
 
                                    <form method="POST" action="{{ route('backend.user.destroy', $row->id) }}" style="display: inline-block;"> 
                                        @method('delete') 
                                        @csrf 
                                        <button type="submit" class="btn btn-danger btn-sm show_confirm" title='Hapus Data' data-konf-delete="{{ $row->nama }}"> 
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