@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>
            <form action="{{ route('backend.blasting.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Tanggal</label>
                        <input type="date"
                            name="tanggal"
                            class="form-control bg-white @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal', $edit->tanggal?->format('Y-m-d')) }}"
                            required>
                        @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="col-6">
                        <label class="form-label">Sumber</label>
                        <select name="sumber_data"
                            class="form-select bg-white @error('sumber_data') is-invalid @enderror"
                            required>

                            <option value="">-- Pilih Sumber Data --</option>

                            @foreach ($sumber_data as $sumber)
                                <option value="{{ $sumber }}" {{ old('sumber_data', $edit->sumber_data) == $sumber ? 'selected' : '' }}>
                                    {{ ucfirst($sumber) }}
                                </option>
                            @endforeach
                        </select>
                        @error('sumber')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Detail Data</label>
                        <input type="text"
                            name="detail_data"
                            class="form-control bg-white @error('detail_data') is-invalid @enderror"
                            value="{{ old('detail_data', $edit->detail_data) }}">
                        @error('detail_data')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="col-6">
                        <label class="form-label">Valid</label>
                        <input type="number"
                            name="valid"
                            class="form-control bg-white @error('valid') is-invalid @enderror"
                            value="{{ old('valid', $edit->valid) }}">
                        @error('valid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Total Data</label>
                        <input type="number"
                            name="total_data"
                            class="form-control bg-white @error('total_data') is-invalid @enderror"
                            value="{{ old('total_data', $edit->total_data) }}">
                        @error('total_data')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Tidak Valid</label>
                        <input type="number"
                            name="tidak_valid"
                            class="form-control bg-white @error('tidak_valid') is-invalid @enderror"
                            value="{{ old('tidak_valid', $edit->tidak_valid) }}">
                        @error('tidak_valid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Berhasil Diblasting</label>
                        <input type="number"
                            name="berhasil"
                            class="form-control bg-white @error('berhasil') is-invalid @enderror"
                            value="{{ old('berhasil', $edit->berhasil) }}">
                        @error('berhasil')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Keterangan</label>
                        <input type="text"
                            name="keterangan"
                            class="form-control bg-white @error('keterangan') is-invalid @enderror"
                            value="{{ old('keterangan', $edit->keterangan) }}">
                        @error('keterangan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Sisa Data</label>
                        <input type="number"
                            name="sisa_data"
                            class="form-control bg-white @error('sisa_data') is-invalid @enderror"
                            value="{{ old('sisa_data', $edit->sisa_data) }}">
                        @error('sisa_data')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('backend.blasting.index') }}" class="btn btn-outline-light ms-2">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection