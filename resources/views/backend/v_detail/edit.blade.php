@extends('backend.v_layouts.app') 
@section('content') 
<!-- contentAwal --> 

    <div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h6 class="mb-4">{{ $judul }}</h6>
            <form action="{{ route('backend.detail.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="row">
                    <div class="col-md-6">
                         <div class="mb-3">
                            <label class="form-label">Tanggal Blasting</label>
                            <input type="date" name="tanggal_blasting"
                            value="{{ old('tanggal_blasting', $edit->tanggal_blasting?->format('Y-m-d')) }}"   
                                class="form-control bg-white @error('tanggal_blasting') is-invalid @enderror"
                                required>
                            @error('tanggal_blasting')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="md-3">
                            <label class="form-label">Sumber Data Blasting</label>
                            <select name="sumber"
                                class="form-select bg-white @error('sumber') is-invalid @enderror"
                                required>
                                <option value="">-- Pilih Sumber Data --</option>
                                @foreach ($sumber as $su)
                                    <option value="{{ $su }}" {{ old('sumber', $edit->sumber) == $su ? 'selected' : '' }}>
                                        {{ ucfirst($su) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('sumber')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Detail Data</label>
                            <input type="text" name="detail_data"
                                value="{{ old('detail_data', $edit->detail_data ) }}"
                                maxlength="50"
                                class="form-control bg-white @error('detail_data') is-invalid @enderror"
                                required>
                            @error('detail_data')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Informasi</label>
                            <input type="text" name="informasi"
                                value="{{ old('informasi', $edit->informasi) }}"
                                maxlength="50"
                                class="form-control bg-white @error('informasi') is-invalid @enderror"
                                required>
                            @error('informasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    
                        <div class="mb-3">
                            <label class="form-label">Nama Siswa</label>
                            <input type="text" name="nama_siswa"
                                value="{{ old('nama_siswa', $edit->nama_siswa) }}"
                                maxlength="50"
                                class="form-control bg-white @error('nama_siswa') is-invalid @enderror"
                                required>
                            @error('nama_siswa')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No Hp</label>
                            <input type="text" name="hp"
                                value="{{ old('hp', $edit->hp) }}"
                                maxlength="15"
                                placeholder="08xxxxxxxxxx"
                                inputmode="numeric"
                                class="form-control bg-white @error('hp') is-invalid @enderror"
                                required>
                            @error('hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="md-3">
                        <label class="form-label">Hasil Validasi</label>
                        <select name="hasil"
                            class="form-select bg-white @error('hasil') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Hasil Validasi --</option>
                            @foreach ($hasil as $ha)
                                <option value="{{ $ha }}" {{ old('hasil', $edit->hasil) == $ha ? 'selected' : '' }}>
                                    {{ ucfirst($ha) }}
                                </option>
                            @endforeach
                        </select>
                        @error('hasil')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        </div>

                    <div class="md-3">
                        <label class="form-label">Respon Responden</label>
                        <select name="respon"
                            class="form-select bg-white @error('respon') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Respon Responden --</option>
                            @foreach ($respon as $re)
                                <option value="{{ $re }}" {{ old('respon', $edit->respon) == $re ? 'selected' : '' }}>
                                    {{ ucfirst($re) }}
                                </option>
                            @endforeach
                        </select>
                        @error('respon')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md-3">
                        <label class="form-label">Status Registrasi</label>
                        <select name="status"
                            class="form-select bg-white @error('status') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Status Regitrasi --</option>
                            @foreach ($status as $sta)
                                <option value="{{ $sta }}" {{ old('status', $edit->status) == $sta ? 'selected' : '' }}>
                                    {{ ucfirst($sta) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="md-3">
                        <label class="form-label">Jenis Market</label>
                        <select name="jenis_market"
                            class="form-select bg-white @error('jenis_market') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Jenis Market --</option>
                            @foreach ($jenis_market as $je)
                                <option value="{{ $je }}" {{ old('jenis_market', $edit->jenis_market) == $je ? 'selected' : '' }}>
                                    {{ ucfirst($je) }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_market')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan"
                                value="{{ old('keterangan', $edit->keterangan) }}"
                                maxlength="50"
                                class="form-control bg-white @error('keterangan') is-invalid @enderror">
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                    </div>
                </div>

                <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save me-2"></i> Perbarui
                </button>
                <a href="{{ route('backend.detail.index') }}" class="btn btn-outline-light ms-2">
                    Kembali
                </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 