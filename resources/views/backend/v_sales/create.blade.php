@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

    <div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>
            <form action="{{ route('backend.sales.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Periode</label>
                            <input type="text" name="bulan"
                                value="{{ old('bulan') }}"
                                maxlength="15"
                                class="form-control bg-white @error('bulan') is-invalid @enderror"
                                required>
                            @error('bulan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sales Person</label>
                            <input type="text" name="nama_sales"
                                value="{{ old('nama_sales') }}"
                                maxlength="25"
                                class="form-control bg-white @error('nama_sales') is-invalid @enderror"
                                required>
                            @error('nama_sales')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Target</label>
                            <input type="text" name="target"
                                value="{{ old('target') }}"
                                maxlength="10"
                                class="form-control bg-white @error('target') is-invalid @enderror"
                                required>
                            @error('target')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Awal</label>
                            <input type="date" name="tanggal_awal"
                                value="{{ old('tanggal_awal') }}"
                                class="form-control bg-white @error('tanggal_awal') is-invalid @enderror"
                                required>
                            @error('tanggal_awal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir"
                                value="{{ old('tanggal_akhir') }}"
                                class="form-control bg-white @error('tanggal_akhir') is-invalid @enderror"
                                required>
                            @error('tanggal_akhir')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-2"></i> Simpan
                </button>
                <a href="{{ route('backend.sales.index') }}" class="btn btn-outline-light ms-2">
                    Batal
                </a>

            </form>
        </div>
    </div>
</div>
@endsection 