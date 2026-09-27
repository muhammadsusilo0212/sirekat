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
            <hr>


                            
                <!-- Hasil OCR -->
                <h5 class="fw-bold mb-3">

                    <i class="fas fa-robot me-2 text-primary"></i>

                    Hasil OCR

                </h5>

                @foreach($pengajuan->dokumen as $dokumen)
                @php

                        $ocr = $dokumen->hasilOcr->first();

                    @endphp

                <div class="card shadow-sm border-0 mb-3">

                    <div class="card-header bg-light">

                        <strong>

                            {{ $dokumen->jenis_dokumen }}

                        </strong>

                    </div>

                    <div class="card-body">

                        @if($ocr)

                            <!-- STATUS -->
                            <span class="badge bg-success mb-3">

                                {{ $ocr->status }}

                            </span>

                            <!-- OCR TEXT -->
                            <div class="bg-light p-3 rounded"
                                style="max-height:300px;
                                        overflow:auto;
                                        white-space:pre-wrap;">

                                {{ $ocr->hasil_text }}

                            </div>

                        @else

                            <div class="alert alert-warning mb-0">

                                OCR belum diproses

                            </div>

                        @endif

                    </div>

                </div>

                @endforeach


                <!-- Hasil Extraction -->

                <hr>

                <h5 class="fw-bold mb-3">

                    <i class="fas fa-brain me-2 text-success"></i>

                    Hasil Extraction

                </h5>
                    
                @foreach($pengajuan->dokumen as $dokumen)
                @php

                $ocr = $dokumen->hasilOcr->first();

                @endphp

                    @if($ocr)

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-light">

                                <strong>

                                    {{ $dokumen->jenis_dokumen }}

                                </strong>

                            </div>

                            <div class="card-body p-0">

                                <table class="table mb-0">

                                    <thead class="table-light">

                                        <tr>

                                            <th width="35%">

                                                Field

                                            </th>

                                            <th>

                                                Value

                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse(
                                            $ocr->extraction
                                            as $extract
                                        )

                                            <tr>

                                                <td>

                                                    <strong>

                                                        {{ $extract->field_name }}

                                                    </strong>

                                                </td>

                                                <td>

                                                    {{ $extract->field_value }}

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>

                                                <td colspan="2"
                                                    class="text-center text-muted">

                                                    Tidak ada extraction

                                                </td>

                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    @endif

                @endforeach

                        </div>

                    </div>

                </div>



                <!--
                |--------------------------------------------------------------------------
                | HASIL VALIDASI DATA IDENTITAS
                |--------------------------------------------------------------------------
                -->.
                

                <div class="card mt-3">

                    <div class="card-header bg-success text-white">

                        <strong>
                            Hasil Validasi Data Identitas
                        </strong>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead class="table-success">

                                    <tr>

                                        <th width="20%">Field</th>

                                        <th width="30%">Input Operator</th>

                                        <th width="30%">Hasil OCR (Surat Pengantar)</th>

                                        <th width="20%" class="text-center">
                                            Similarity
                                        </th>
                                        <th width="15%" class="text-center">
                                            Confidence
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                @foreach($validasi['identitas'] as $item)

                                    <tr>

                                        <td>{{ $item['label'] }}</td>

                                        <td>{{ $item['operator'] }}</td>

                                        <td>{{ $item['ocr'] }}</td>

                                        <td class="text-center">

                                            {{ $item['similarity'] }} %

                                        </td>
                                        <td class="text-center">

                                            {{ $item['confidence'] }} %

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                <!--
                |--------------------------------------------------------------------------
                | HASIL VALIDASI DATA ADMINISTRASI
                |--------------------------------------------------------------------------
                -->

                <div class="card mt-3">

                    <div class="card-header bg-primary text-white">

                        <strong>
                            Hasil Validasi Data Administrasi
                        </strong>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead class="table-primary">

                                    <tr>

                                        <th width="20%">Field</th>

                                        <th width="30%">Input Operator</th>

                                        <th width="30%">Hasil OCR (Surat Pengantar)</th>

                                        <th width="20%" class="text-center">
                                            Similarity
                                        </th>
                                        <th width="15%" class="text-center">
                                            Confidence
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                @foreach($validasi['administrasi'] as $item)

                                    <tr>

                                        <td>{{ $item['label'] }}</td>

                                        <td>{{ $item['operator'] }}</td>

                                        <td>{{ $item['ocr'] }}</td>

                                        <td class="text-center">

                                            {{ $item['similarity'] }} %

                                        </td>
                                        <td class="text-center">

                                            {{ $item['confidence'] }} %

                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="mt-4">

                    <a href="{{ route('dinas.pengajuan.index') }}"
                    class="btn btn-secondary">

                        <i class="fas fa-arrow-left me-1"></i>

                        Kembali

                    </a>

                </div>

@endsection