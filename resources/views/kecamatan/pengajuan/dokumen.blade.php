@extends('layouts.app-sidebar')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header">

        <h4 class="fw-bold mb-0">

            <i class="fas fa-file-upload me-2 text-success"></i>

            Upload Dokumen

        </h4>

    </div>

    <div class="card-body">

        <!-- Info Pengajuan -->
        <div class="alert alert-light border">

            <strong>Nama:</strong>
            {{ $pengajuan->nama }}

            <br>

            <strong>NIK:</strong>
            {{ $pengajuan->nik }}

        </div>

        <!-- Form Upload -->
        <form action="{{ route('pengajuan.uploadDokumen', $pengajuan->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <!-- Jenis Dokumen -->
                <div class="col-md-4 mb-3">

                    <label class="form-label fw-semibold">

                        Jenis Dokumen

                    </label>

                    <select name="jenis_dokumen"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih --
                        </option>

                        <option value="SURAT_PENGANTAR_UPT">
                            Surat Pengantar UPT
                        </option>

                        <option value="KK">
                            Kartu Keluarga
                        </option>

                        <option value="SURAT_KELAHIRAN">
                            Surat Kelahiran
                        </option>

                        <option value="SPTJM_KELAHIRAN">
                            SPTJM Kelahiran
                        </option>

                        <option value="BUKU_NIKAH">
                            Buku Nikah
                        </option>

                        <option value="SPTJM_PERKAWINAN">
                            SPTJM Perkawinan
                        </option>

                    </select>

                </div>

                <!-- File -->
                <div class="col-md-8 mb-3">

                    <label class="form-label fw-semibold">

                        Upload Berkas

                    </label>

                    <input type="file"
                           name="file"
                           class="form-control"
                           accept=".pdf, .jpg, .jpeg, .png"
                           required>

                    <small class="text-muted">
                         
                        Maksimal ukuran file 1MB.
                        Gunakan hasil scanner PDF
                        agar OCR lebih akurat.

                    </small>

                </div>

            </div>

            <button type="submit"
                    class="btn btn-success">

                <i class="fas fa-upload me-1"></i>
                Upload Dokumen

            </button>

        </form>

        <hr>

        <!-- List Dokumen -->
        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>

                        <th>Jenis Dokumen</th>

                        <th>Nama File</th>

                        <th>Status OCR</th>

                        <th width="10%">Aksi</th>
                        

                    </tr>

                </thead>

                <tbody>

                @forelse($dokumen as $item)

                    <tr>

                        <td>
                            {{ $item->jenis_dokumen }}
                        </td>

                        <td>

                            <a href="{{ asset('storage/' . $item->file) }}"
                            target="_blank">

                                {{ $item->original_name }}

                            </a>

                        </td>

                        <td>

                            <span class="badge bg-secondary">

                                {{ $item->status_ocr }}

                            </span>

                        </td>

                        <td>

                            @if(
                                    $pengajuan->status == 'DRAFT' ||
                                    $pengajuan->status == 'DITOLAK'
                                )

                                    <!-- Tombol Hapus -->
                                    <button type="button"
                                            class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusModal{{ $item->id }}">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                    <!-- Modal Hapus -->
                                    <div class="modal fade"
                                        id="hapusModal{{ $item->id }}"
                                        tabindex="-1"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-dialog-centered">

                                            <div class="modal-content border-0 shadow">

                                                <div class="modal-header bg-danger text-white border-0">

                                                    <h5 class="modal-title fw-bold">

                                                        <i class="fas fa-trash-alt me-2"></i>
                                                        Konfirmasi Hapus

                                                    </h5>

                                                    <button type="button"
                                                            class="btn-close btn-close-white"
                                                            data-bs-dismiss="modal">

                                                    </button>

                                                </div>

                                                <div class="modal-body text-center p-4">

                                                    <i class="fas fa-file-pdf text-danger"
                                                    style="font-size:70px;">

                                                    </i>

                                                    <h5 class="mt-3 fw-bold">

                                                        Hapus Dokumen?

                                                    </h5>

                                                    <p class="text-muted mb-0">

                                                        Dokumen yang dihapus
                                                        tidak dapat dikembalikan.

                                                    </p>

                                                </div>

                                                <div class="modal-footer border-0">

                                                    <button type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal">

                                                        Batal

                                                    </button>

                                                    <form action="{{ route('dokumen.destroy', $item->id) }}"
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

                                @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4"
                            class="text-center text-muted">

                            Belum ada dokumen

                        </td>

                    </tr>

                @endforelse

            </tbody>

            </table>

        </div>

    </div>

</div>

@endsection