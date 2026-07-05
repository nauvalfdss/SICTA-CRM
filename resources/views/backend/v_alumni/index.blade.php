@extends('backend.v_layouts.app')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="table-responsive bg-white rounded h-100 p-4">
            <h3 class="mb-4">{{ $judul }}</h3>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('import_failures') && count(session('import_failures')) > 0)
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <strong><i class="fas fa-exclamation-triangle me-1"></i> Beberapa baris gagal diimpor:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach(session('import_failures') as $failure)
                            <li>Baris {{ $failure->row() }}: {{ implode(', ', $failure->errors()) }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('backend.alumni.create') }}">
                    <button type="button" class="btn btn-success shadow-sm">
                        <i class="fas fa-plus"></i> Create
                    </button>
                </a>

                <a href="{{ route('backend.alumni.export') }}"
                   id="btnExport"
                   class="btn btn-outline-success shadow-sm">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>

                <button type="button" class="btn btn-outline-primary shadow-sm"
                        data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import"></i> Import Excel
                </button>

                {{-- <a href="{{ route('backend.alumni.template') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-download"></i> Download Template
                </a> --}}
            </div>

            <table id="myTable" class="table text-nowrap">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Sumber Data</th>
                        <th scope="col">Detail Data</th>
                        <th scope="col">Informasi</th>
                        <th scope="col">Nama Alumni</th>
                        <th scope="col">No HP</th>
                        <th scope="col">Email Alumni</th>
                        <th scope="col">Tanggal Yudisium</th>
                        <th scope="col">Hasil Validasi</th>
                        <th scope="col">Respon Responden</th>
                        <th scope="col">Status Registrasi</th>
                        <th scope="col">Jenis Market</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($index as $row)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $row->sumber_data }}</td>
                        <td>{{ $row->detail_data }}</td>
                        <td>{{ $row->informasi }}</td>
                        <td>{{ $row->nama_alumni }}</td>
                        <td>{{ $row->hp }}</td>
                        <td>{{ $row->email_alumni }}</td>
                        <td>{{ $row->tanggal_yudisium }}</td>
                        <td>{{ $row->hasil_validasi }}</td>
                        <td>{{ $row->respon_responden }}</td>
                        <td>{{ $row->status_registrasi }}</td>
                        <td>{{ $row->jenis_market }}</td>
                        <td>{{ $row->keterangan }}</td>
                        <td>
                            <a href="{{ route('backend.alumni.edit', $row->id) }}" title="Ubah Data">
                                <button type="button" class="btn btn-info btn-sm">
                                    <i class="far fa-edit"></i> Ubah
                                </button>
                            </a>
                            <form method="POST" action="{{ route('backend.alumni.destroy', $row->id) }}" style="display: inline-block;">
                                @method('delete')
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm show_confirm"
                                        title="Hapus Data" data-konf-delete="{{ $row->nama_alumni }}">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════ --}}
{{-- MODAL IMPORT                              --}}
{{-- ══════════════════════════════════════════ --}}
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('backend.alumni.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="importModalLabel">
                        <i class="fas fa-file-import me-2"></i> Import Data Alumni
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info">
                        <small>
                            Format kolom baris pertama (Header) di Excel wajib seperti ini:<br>
                            <b>sumber_data</b> | <b>detail_data</b> | <b>informasi</b> |
                            <b>nama_alumni</b> | <b>no_hp</b> | <b>email_alumni</b> |
                            <b>tanggal_yudisium</b> | <b>hasil_validasi</b> | <b>respon_responden</b> |
                            <b>status_registrasi</b> | <b>jenis_market</b> | <b>keterangan</b>
                        </small>
                    </div>

                    <div class="alert alert-warning py-2">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            Data dengan <b>No HP duplikat</b> akan otomatis dilewati.
                            Kolom wajib: <b>nama_alumni</b> dan <b>no_hp</b>.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Excel</label>
                        <input type="file" name="file"
                               class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx,.xls,.csv" required>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="text-end">
                        <a href="{{ route('backend.alumni.template') }}" class="text-decoration-none small">
                            <i class="fas fa-download me-1"></i> Belum punya template? Download di sini
                        </a>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmitImport">
                        <i class="fas fa-upload me-1"></i> Import Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Loading state saat import di-submit
    document.getElementById('importForm').addEventListener('submit', function () {
        let btn = document.getElementById('btnSubmitImport');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses Ribuan Data...';
    });

    // Loading state saat export di-klik
    document.getElementById('btnExport').addEventListener('click', function () {
        let link = this;
        let originalHtml = link.innerHTML;
        link.classList.add('disabled');
        link.innerHTML = '<i class="fas fa-circle-notch fa-spin me-1"></i> Downloading...';
        setTimeout(function () {
            link.classList.remove('disabled');
            link.innerHTML = originalHtml;
        }, 5000);
    });

    // Buka kembali modal jika ada error validasi file
    @if($errors->has('file'))
        var importModal = new bootstrap.Modal(document.getElementById('importModal'));
        importModal.show();
    @endif
</script>

@endsection