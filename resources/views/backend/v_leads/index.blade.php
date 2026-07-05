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

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('backend.leads.create') }}">
                    <button type="button" class="btn btn-success shadow-sm">
                        <i class="fas fa-plus"></i> Create
                    </button>
                </a>

                {{-- Hapus button di dalam a, jadikan a sebagai button --}}
<a href="{{ route('backend.leads.export') }}" 
   id="btnExport" 
   class="btn btn-outline-success shadow-sm">
    <i class="fas fa-file-excel"></i> Export Excel
</a>

                <button type="button" class="btn btn-outline-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import"></i> Import Excel
                </button>
            </div>

            <table id="myTable" class="table text-nowrap">
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Nama Admin</th>
                        <th scope="col">Tanggal Chat Awal</th>
                        <th scope="col">Nomer Telpon Camaba </th>
                        <th scope="col">Informasi Yang di Butuhkan</th>
                        <th scope="col">Proses Registrasi</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">Sumber</th>
                        <th scope="col">Banyak Follow Up</th>
                        <th scope="col">Tanggal Follow Up Terakhir</th>
                        <th scope="col">Jenis Market</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($index as $row) 
                    <tr>
                        <th scope="row"> {{ $loop->iteration }}</th>
                        <td><span class="badge bg-light text-dark">{{ $row->user->nama ?? 'N/A' }}</span></td>
                        <td> {{ $row->tanggal_awal }} </td>
                        <td> {{ $row->hp }} </td>
                        <td> {{ $row->informasi }} </td>
                        <td> {{ $row->status }}</td>
                        <td> {{ $row->keterangan }}</td>
                        <td> {{ $row->sumber }}</td>
                        <td> {{ $row->followup }}</td>
                        <td> {{ $row->tanggal_followup }}</td>
                        <td> {{ $row->jenis_market }}</td>
                        <td> 
                            <a href="{{ route('backend.leads.edit', $row->leads_id) }}" title="Ubah Data"> 
                                <button type="button" class="btn btn-info btn-sm"><i class="far fa-edit"></i> Ubah</button> 
                            </a> 
                            <form method="POST" action="{{ route('backend.leads.destroy', $row->leads_id) }}" style="display: inline-block;"> 
                                @method('delete') 
                                @csrf 
                                <button type="submit" class="btn btn-danger btn-sm show_confirm" title='Hapus Data' data-konf-delete="{{ $row->user->nama }}"> 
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

<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('backend.leads.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="importModalLabel">
                        <i class="fas fa-file-import me-2"></i> Import Data Excel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info">
                        <small>
                            Format kolom baris pertama (Header) di Excel wajib seperti ini:<br>
                            <b>tanggal_chat_awal</b> | <b>nomor_telpon_camaba</b> | <b>informasi_yang_di_butuhkan</b> | <b>proses_registrasi</b> | <b>keterangan</b> | <b>sumber</b> | <b>banyak_follow_up</b> | <b>tanggal_follow_up_terakhir</b> | <b>jenis_market</b> | <b>nama_admin</b>
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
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
    // Script loading untuk Import
    document.getElementById('importForm').addEventListener('submit', function() {
        let btn = document.getElementById('btnSubmitImport');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses Ribuan Data...';
    });

    document.getElementById('btnExport').addEventListener('click', function(e) {
    let linkElement = this;
    let originalHtml = linkElement.innerHTML;

    linkElement.classList.add('disabled');
    linkElement.innerHTML = '<i class="fas fa-circle-notch fa-spin me-1"></i> Downloading...';

    setTimeout(function() {
        linkElement.classList.remove('disabled');
        linkElement.innerHTML = originalHtml;
    }, 5000);
});
</script>

@endsection