@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>
            <form action="{{ route('backend.leads.update', $edit->leads_id) }}" method="POST" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Tanggal Chat Awal</label>
                        <input type="date"
                            name="tanggal_awal"
                            class="form-control bg-white @error('tanggal_awal') is-invalid @enderror"
                            value="{{ old('tanggal_awal',  $edit->tanggal_awal?->format('Y-m-d')) }}"
                            required>
                        @error('tanggal_awal')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                     <div class="col-6">
                        <label class="form-label">Sumber Data</label>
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

                    <div class="col-6">
                        <label class="form-label">Nomor Telpon Camaba</label>
                        <input type="text"
                            name="hp"
                            class="form-control bg-white @error('hp') is-invalid @enderror"
                            value="{{ old('hp', $edit->hp) }}"
                            inputmode="numeric"
                            placeholder="08xxxxxxxxxx"
                            maxlength="15"
                            required>
                        @error('hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Follow Up</label>
                        <input type="text"
                            name="followup"
                            class="form-control bg-white @error('followup') is-invalid @enderror"
                            value="{{ old('followup', $edit->followup) }}">
                        @error('followup')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Informasi</label>
                        <select name="informasi"
                            class="form-select bg-white @error('informasi') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Informasi --</option>
                            @foreach ($informasi as $info)
                                <option value="{{ $info }}" 
                                {{ old('informasi', $edit->informasi) == $info ? 'selected' : '' }}>
                                    {{ $info }}
                                </option>
                                @endforeach
                        </select>
                        @error('informasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Tanggal Follow Up</label>
                        <input type="date"
                            name="tanggal_followup"
                            class="form-control @error('tanggal_followup') is-invalid @enderror"
                            value="{{ old('tanggal_followup', $edit->tanggal_followup?->format('Y-m-d')) }}">
                        @error('tanggal_followup')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Status Registrasi</label>
                        <select name="status"
                            class="form-select bg-white @error('status') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Status --</option>
                            @foreach ($status as $s)
                                <option value="{{ $s }}" {{ old('status', $edit->status) == $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-6">
                        <label class="form-label">Jenis Market</label>
                        <select name="jenis_market"
                            class="form-select bg-white @error('jenis_market') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Jenis Market --</option>
                            @foreach ($jenis_market as $jenis)
                                <option value="{{ $jenis }}" {{ old('jenis_market', $edit->jenis_market) == $jenis ? 'selected' : '' }}>
                                    {{ ucfirst($jenis) }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_market')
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
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('backend.leads.index') }}" class="btn btn-outline-light ms-2">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection