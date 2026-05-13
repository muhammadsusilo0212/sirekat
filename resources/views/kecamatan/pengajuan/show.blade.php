@extends('layouts.app-sidebar')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4 class="fw-bold mb-0">

            <i class="fas fa-folder-open me-2 text-info"></i>

            Detail Pengajuan

        </h4>

        <span class="badge bg-success px-3 py-2">

            {{ $pengajuan->status }}

        </span>

    </div>

    <div class="card-body">

        <div class="row">

            <!-- KIRI -->
            <div class="col-md-6">

                <table class="table table-borderless">

                    <tr>
                        <th width="40%">NIK</th>
                        <td>{{ $pengajuan->nik }}</td>
                    </tr>

                    <tr>
                        <th>Nama Anak</th>
                        <td>{{ $pengajuan->nama }}</td>
                    </tr>

                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>{{ $pengajuan->jenis_kelamin }}</td>
                    </tr>

                    <tr>
                        <th>Tempat Lahir</th>
                        <td>{{ $pengajuan->tempat_lahir }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $pengajuan->tanggal_lahir }}</td>
                    </tr>

                    <tr>
                        <th>Anak Ke</th>
                        <td>{{ $pengajuan->anak_ke }}</td>
                    </tr>

                    <tr>
                        <th>Nama Ayah</th>
                        <td>{{ $pengajuan->nama_ayah }}</td>
                    </tr>

                    <tr>
                        <th>NIK Ayah</th>
                        <td>{{ $pengajuan->nik_ayah }}</td>
                    </tr>

                </table>

            </div>

            <!-- KANAN -->
            <div class="col-md-6">

                <table class="table table-borderless">

                    <tr>
                        <th width="40%">Nama Ibu</th>
                        <td>{{ $pengajuan->nama_ibu }}</td>
                    </tr>

                    <tr>
                        <th>NIK Ibu</th>
                        <td>{{ $pengajuan->nik_ibu }}</td>
                    </tr>

                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pengajuan->alamat }}</td>
                    </tr>

                    <tr>
                        <th>Desa/Kelurahan</th>
                        <td>{{ $pengajuan->desa_kelurahan }}</td>
                    </tr>

                    <tr>
                        <th>Kecamatan</th>
                        <td>{{ $pengajuan->kecamatan }}</td>
                    </tr>

                    <tr>
                        <th>Nomor Surat UPT</th>
                        <td>{{ $pengajuan->nomor_surat_upt }}</td>
                    </tr>

                    <tr>
                        <th>Tanggal Surat</th>
                        <td>{{ $pengajuan->tanggal_surat_upt }}</td>
                    </tr>

                    <tr>
                        <th>Dibuat Oleh</th>
                        <td>

                            {{ $pengajuan->creator->name ?? '-' }}

                            <small class="text-muted">

                                (Operator {{ $pengajuan->creator->kecamatan ?? '-' }})

                            </small>

                        </td>
                    </tr>

                </table>

            </div>

        </div>

        <hr>

        <!-- Dokumen -->
        <h5 class="fw-bold mb-3">

            <i class="fas fa-file-pdf text-danger me-2"></i>

            Dokumen Upload

        </h5>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>

                        <th>Jenis Dokumen</th>

                        <th>File</th>

                        <th>Status OCR</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($pengajuan->dokumen as $item)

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

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3"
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

<div class="mt-4">

    <a href="{{ route('pengajuan.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left me-1"></i>

        Kembali

    </a>

</div>

@endsection