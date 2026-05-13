@extends('layouts.app-sidebar')

@section('content')

<div class="card shadow-sm border-0 rounded-4">

    <div class="card-header bg-white border-0 py-3">

        <div class="d-flex
                    justify-content-between
                    align-items-center
                    flex-wrap
                    gap-3">

            <!-- Judul -->
            <div>

                <h4 class="mb-1 fw-bold text-dark">

                    <i class="fas fa-folder-open text-success me-2"></i>

                    Data Pengajuan

                </h4>

                <small class="text-muted">

                    Kelola data pengajuan akta kelahiran terlambat

                </small>

            </div>

            <!-- Kanan -->
            <div class="d-flex gap-2 flex-wrap">

                <!-- Search -->
                <form method="GET"
                      action="{{ route('pengajuan.index') }}">

                    <div class="input-group shadow-sm">

                        <span class="input-group-text bg-white border-end-0">

                            <i class="fas fa-search text-muted"></i>

                        </span>

                        <input type="text"
                               name="search"
                               class="form-control border-start-0"
                               placeholder="Cari nama / NIK..."
                               value="{{ request('search') }}">

                        <button class="btn btn-primary px-4"
                                type="submit">

                            Cari

                        </button>
                        <a href="{{ route('pengajuan.index') }}"
                        class="btn btn-secondary px-3">

                            <i class="fas fa-sync-alt"></i>

                        </a>

                    </div>

                </form>

                <!-- Tombol Tambah -->
                <a href="{{ route('pengajuan.create') }}"
                   class="btn btn-success shadow-sm px-4">

                    <i class="fas fa-plus-circle me-1"></i>

                    Tambah

                </a>

            </div>

        </div>

    </div>


    
  <!-- Tabel Pengajuan -->

    <div class="card-body">

        <table class="table align-middle table-hover">

            <table class="table table-bordered table-hover align-middle">

                <thead
                style="
                    background:#f8fafc;
                    border-bottom:2px solid #e5e7eb;
                ">

                    <tr>

                        <th width="5%">No</th>

                        <th>Nama</th>

                        <th>NIK</th>

                        <th>Kecamatan</th>

                        <th>Status</th>

                        <th width="15%">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pengajuan as $item)

                        <tr>

                            <td>{{ $pengajuan->firstItem() + $loop->index }}</td>

                            <td>{{ $item->nama }}</td>

                            <td>{{ $item->nik }}</td>

                            <td>{{ $item->kecamatan }}</td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $item->status }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('pengajuan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>
                                <a href="{{ route('dinas.pengajuan.show', $item->id) }}"
                                    class="btn btn-info btn-sm">

                                        <i class="fas fa-eye"></i>

                                    </a>
                                <!-- Tombol Tolak -->
                                <button type="button"
                                        class="btn btn-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#tolakModal{{ $item->id }}">

                                    <i class="fas fa-times"></i>

                                </button>
                                <!-- Modal Tolak -->
                                <div class="modal fade"
                                    id="tolakModal{{ $item->id }}"
                                    tabindex="-1"
                                    aria-hidden="true">

                                    <div class="modal-dialog">

                                        <div class="modal-content border-0 shadow">

                                            <div class="modal-header bg-danger text-white">

                                                <h5 class="modal-title">

                                                    <i class="fas fa-times-circle me-2"></i>

                                                    Tolak Pengajuan

                                                </h5>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">

                                                </button>

                                            </div>

                                            <form action="{{ route('dinas.pengajuan.tolak', $item->id) }}"
                                                method="POST">

                                                @csrf

                                                <div class="modal-body">

                                                    <div class="mb-3">

                                                        <label class="form-label fw-bold">

                                                            Catatan Penolakan

                                                        </label>

                                                        <textarea
                                                            name="catatan_penolakan"
                                                            class="form-control"
                                                            rows="4"
                                                            required></textarea>

                                                    </div>

                                                </div>

                                                <div class="modal-footer border-0">

                                                    <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">

                                                        Batal

                                                    </button>

                                                    <button type="submit"
                                                            class="btn btn-danger">

                                                        <i class="fas fa-times me-1"></i>

                                                        Tolak Pengajuan

                                                    </button>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                </div>

                                <!-- Tombol Hapus -->
                                @if(
                                        $item->status == 'DRAFT' ||
                                        $item->status == 'DITOLAK'
                                    )

                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusPengajuan{{ $item->id }}">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                    @endif

                                    <!-- Modal Hapus Pengajuan -->
                                <div class="modal fade"
                                    id="hapusPengajuan{{ $item->id }}"
                                    tabindex="-1"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 shadow">

                                            <div class="modal-header bg-danger text-white border-0">

                                                <h5 class="modal-title fw-bold">

                                                    <i class="fas fa-trash-alt me-2"></i>

                                                    Hapus Pengajuan

                                                </h5>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">

                                                </button>

                                            </div>

                                            <div class="modal-body text-center p-4">

                                                <i class="fas fa-folder-open text-danger"
                                                style="font-size:70px;">

                                                </i>

                                                <h5 class="mt-3 fw-bold">

                                                    Yakin ingin menghapus?

                                                </h5>

                                                <p class="text-muted mb-0">

                                                    Semua dokumen pengajuan
                                                    juga akan ikut terhapus.

                                                </p>

                                            </div>

                                            <div class="modal-footer border-0">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">

                                                    Batal

                                                </button>

                                                <form action="{{ route('pengajuan.destroy', $item->id) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger">

                                                        <i class="fas fa-trash me-1"></i>

                                                        Ya, Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- Tombol Ajukan -->
                                @if($item->status == 'DRAFT')

                                    <button type="button"
                                            class="btn btn-success btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#ajukanModal{{ $item->id }}">

                                        <i class="fas fa-paper-plane"></i>

                                    </button>

                                    @endif
                     
                                <!-- Modal Ajukan -->
                                <div class="modal fade"
                                    id="ajukanModal{{ $item->id }}"
                                    tabindex="-1"
                                    aria-hidden="true">

                                    <div class="modal-dialog modal-dialog-centered">

                                        <div class="modal-content border-0 shadow">

                                            <div class="modal-header bg-success text-white border-0">

                                                <h5 class="modal-title fw-bold">

                                                    <i class="fas fa-paper-plane me-2"></i>

                                                    Ajukan Pengajuan

                                                </h5>

                                                <button type="button"
                                                        class="btn-close btn-close-white"
                                                        data-bs-dismiss="modal">

                                                </button>

                                            </div>

                                            <div class="modal-body text-center p-4">

                                                <i class="fas fa-folder-open text-success"
                                                style="font-size:70px;">

                                                </i>

                                                <h5 class="mt-3 fw-bold">

                                                    Ajukan Pengajuan Ini?

                                                </h5>

                                                <p class="text-muted mb-0">

                                                    Setelah diajukan,
                                                    data tidak dapat diedit lagi.

                                                </p>

                                            </div>

                                            <div class="modal-footer border-0">

                                                <button type="button"
                                                        class="btn btn-secondary"
                                                        data-bs-dismiss="modal">

                                                    Batal

                                                </button>

                                                <form action="{{ route('pengajuan.ajukan', $item->id) }}"
                                                    method="POST">

                                                    @csrf

                                                    <button type="submit"
                                                            class="btn btn-success">

                                                        <i class="fas fa-paper-plane me-1"></i>

                                                        Ya, Ajukan

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- Tombol Proses OCR -->
                            @if($item->status == 'DIPROSES_SISTEM')

                            <form action="{{ route('dinas.pengajuan.ocr', $item->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                <button type="submit"
                                        class="btn btn-warning btn-sm">

                                    <i class="fas fa-search"></i>
                                </button>

                            </form>

                            @endif



                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted">

                                Belum ada data pengajuan

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


   
    <div class="mt-4 d-flex justify-content-center">

    {{ $pengajuan->links() }}

    </div>

</div>

@endsection