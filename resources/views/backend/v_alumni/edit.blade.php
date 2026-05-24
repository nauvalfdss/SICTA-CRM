@extends('backend.v_layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="bg-white rounded h-100 p-4">

            <h3 class="mb-4">{{ $judul }}</h3>

            <form action="{{ route('backend.alumni.update', $edit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- KOLOM KIRI --}}
                    <div class="col-md-6">

                        {{-- Sumber --}}
                        <div class="mb-3">
                            <label class="form-label">Sumber</label>
                            <select name="sumber_data"
                                class="form-select bg-white @error('sumber_data') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Sumber Data --</option>

                                @foreach ($sumber_data as $sumber)
                                    <option value="{{ $sumber }}"
                                        {{ old('sumber_data', $edit->sumber_data) == $sumber ? 'selected' : '' }}>
                                        {{ ucfirst($sumber) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('sumber_data')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Detail Data --}}
                        <div class="mb-3">
                            <label class="form-label">Detail Data</label>

                            <select name="detail_data"
                                class="form-select bg-white @error('detail_data') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Detail Data --</option>

                                @foreach ($detail_data as $detail)
                                    <option value="{{ $detail }}"
                                        {{ old('detail_data', $edit->detail_data) == $detail ? 'selected' : '' }}>
                                        {{ ucfirst($detail) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('detail_data')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Informasi --}}
                        <div class="mb-3">
                            <label class="form-label">Informasi</label>

                            <input type="text"
                                name="informasi"
                                class="form-control bg-white @error('informasi') is-invalid @enderror"
                                value="{{ old('informasi', $edit->informasi) }}">

                            @error('informasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nama Alumni --}}
                        <div class="mb-3">
                            <label class="form-label">Nama Alumni</label>

                            <input type="text"
                                name="nama_alumni"
                                class="form-control bg-white @error('nama_alumni') is-invalid @enderror"
                                value="{{ old('nama_alumni', $edit->nama_alumni) }}"
                                required>

                            @error('nama_alumni')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- HP --}}
                        <div class="mb-3">
                            <label class="form-label">No HP</label>

                            <input type="text"
                                name="hp"
                                class="form-control bg-white @error('hp') is-invalid @enderror"
                                value="{{ old('hp', $edit->hp) }}">

                            @error('hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label">Email Alumni</label>

                            <input type="email"
                                name="email_alumni"
                                class="form-control bg-white @error('email_alumni') is-invalid @enderror"
                                value="{{ old('email_alumni', $edit->email_alumni) }}">

                            @error('email_alumni')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="col-md-6">

                        {{-- Tanggal Yudisium --}}
                        <div class="mb-3">
                            <label class="form-label">Tanggal Yudisium</label>

                            <input type="date"
                                name="tanggal_yudisium"
                                class="form-control bg-white @error('tanggal_yudisium') is-invalid @enderror"
                                value="{{ old('tanggal_yudisium', $edit->tanggal_yudisium) }}">

                            @error('tanggal_yudisium')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Hasil Validasi --}}
                        <div class="mb-3">
                            <label class="form-label">Hasil Validasi</label>

                            <select name="hasil_validasi"
                                class="form-select bg-white @error('hasil_validasi') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Hasil --</option>

                                @foreach ($hasil_validasi as $hasil)
                                    <option value="{{ $hasil }}"
                                        {{ old('hasil_validasi', $edit->hasil_validasi) == $hasil ? 'selected' : '' }}>
                                        {{ ucfirst($hasil) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('hasil_validasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Respon Responden --}}
                        <div class="mb-3">
                            <label class="form-label">Respon Responden</label>

                            <select name="respon_responden"
                                class="form-select bg-white @error('respon_responden') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Respon --</option>

                                @foreach ($respon_responden as $respon)
                                    <option value="{{ $respon }}"
                                        {{ old('respon_responden', $edit->respon_responden) == $respon ? 'selected' : '' }}>
                                        {{ ucfirst($respon) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('respon_responden')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status Registrasi --}}
                        <div class="mb-3">
                            <label class="form-label">Status Registrasi</label>

                            <select name="status_registrasi"
                                class="form-select bg-white @error('status_registrasi') is-invalid @enderror"
                                required>

                                <option value="">-- Pilih Status --</option>

                                @foreach ($status_registrasi as $status)
                                    <option value="{{ $status }}"
                                        {{ old('status_registrasi', $edit->status_registrasi) == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('status_registrasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jenis Market --}}
                        <div class="mb-3">
                            <label class="form-label">Jenis Market</label>

                            <select name="jenis_market"
                                class="form-select bg-white @error('jenis_market') is-invalid @enderror">

                                <option value="">-- Pilih Jenis Market --</option>

                                @foreach ($jenis_market as $jenis)
                                    <option value="{{ $jenis }}"
                                        {{ old('jenis_market', $edit->jenis_market) == $jenis ? 'selected' : '' }}>
                                        {{ ucfirst($jenis) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('jenis_market')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Keterangan --}}
                        <div class="mb-3">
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

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="{{ route('backend.alumni.index') }}"
                        class="btn btn-secondary ms-2">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection