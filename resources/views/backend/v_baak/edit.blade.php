@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

    <div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>
            <form action="{{ route('backend.baak.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                             <label class="form-label">Tanggal</label>
                             <input type="date" name="tanggal"
                            value="{{ old('tanggal', $edit->tanggal?->format('Y-m-d')) }}"
                                class="form-control bg-white @error('tanggal') is-invalid @enderror">
                                @error('tanggal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sumber Data</label>
                            <input type="text" name="sumber_data"
                                value="{{ old('sumber_data', $edit->sumber_data) }}"
                                class="form-control bg-white @error('sumber_data') is-invalid @enderror"
                                required>
                            @error('sumber_data')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Detail Data</label>
                            <input type="text" name="detail_data"
                                value="{{ old('detail_data', $edit->detail_data) }}"
                                class="form-control bg-white @error('detail_data') is-invalid @enderror"
                                required>
                            @error('detail_data')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                         

                        <div class="mb-3">
                            <label class="form-label">Informasi</label>
                            <input type="text" name="informasi"
                                value="{{ old('informasi', $edit->informasi) }}"
                                class="form-control bg-white @error('informasi') is-invalid @enderror"
                                required>
                            @error('informasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Total</label>
                            <input type="number" name="total_data"
                                value="{{ old('total_data', $edit->total_data) }}"
                                class="form-control bg-white @error('total_data') is-invalid @enderror"
                                required>
                            @error('total_data')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-2"></i> Simpan Data
                </button>
                <a href="{{ route('backend.baak.index') }}" class="btn btn-outline-light ms-2">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection 

