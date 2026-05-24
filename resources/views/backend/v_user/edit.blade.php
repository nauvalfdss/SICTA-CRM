@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

    <div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h6 class="mb-4">{{ $judul }}</h6>
            <form action="{{ route('backend.user.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                value="{{ old('nama', $edit->nama) }}"
                                maxlength="50"
                                class="form-control bg-white @error('nama') is-invalid @enderror"
                                required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                value="{{ old('email', $edit->email ) }}"
                                maxlength="50"
                                class="form-control bg-white @error('email') is-invalid @enderror"
                                required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No HP</label>
                            <input type="text" name="hp"
                                value="{{ old('hp', $edit->hp) }}"
                                maxlength="15"
                                inputmode="numeric"
                                placeholder="08xxxxxxxxxx"
                                class="form-control bg-white @error('hp') is-invalid @enderror"
                                required>
                            @error('hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role"
                                class="form-select bg-white @error('role') is-invalid @enderror">
                                <option value="">-- Pilih Role --</option>
                                <option value="0" {{ old('role', $edit->role) === '0' ? 'selected' : '' }}>Magang</option>
                                <option value="1" {{ old('role',  $edit->role) === '1' ? 'selected' : '' }}>Staff</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                             <label>Foto</label> 
                             <br>
                                    @if ($edit->foto) 
                                    <img src="{{ asset('storage/img-user/' . $edit->foto) }}" class="foto-preview" width="20%"> 
                                    <p></p> 
                                    @else 
                                    <img src="{{ asset('storage/img-user/img-default.jpg') }}" class="foto-preview" width="20%"> 
                                    <p></p> 
                                    @endif 
                                    <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" onchange="previewFoto()"> 
                                    @error('foto') 
                                    <div class="invalid-feedback alert-danger">{{ $message }}</div> 
                                    @enderror 
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-2"></i> Perbarui User
                </button>
                <a href="{{ route('backend.user.index') }}" class="btn btn-outline-light ms-2">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection 

