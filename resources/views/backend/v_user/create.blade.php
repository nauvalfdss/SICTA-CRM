@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

    <div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>
            <form action="{{ route('backend.user.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama"
                                value="{{ old('nama') }}"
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
                                value="{{ old('email') }}"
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
                                value="{{ old('hp') }}"
                                maxlength="15"
                                inputmode="numeric"
                                placeholder="08xxxxxxxxxx"
                                class="form-control bg-white @error('hp') is-invalid @enderror"
                                required>
                            @error('hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto"
                                class="form-control bg-white @error('foto') is-invalid @enderror"
                                accept="image/*">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role"
                                class="form-select bg-white @error('role') is-invalid @enderror" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="0" {{ old('role') === '0' ? 'selected' : '' }}>Magang</option>
                                <option value="1" {{ old('role') === '1' ? 'selected' : '' }}>Staff</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                class="form-control bg-white @error('password') is-invalid @enderror"
                                required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation"
                                class="form-control bg-white"
                                required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-2"></i> Simpan User
                </button>
                <a href="{{ route('backend.user.index') }}" class="btn btn-outline-light ms-2">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection 

