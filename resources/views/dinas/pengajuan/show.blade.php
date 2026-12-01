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

                <!-- HASIL VALIDASI OTOMATIS -->
                {{-- HASIL KEPUTUSAN OTOMATIS --}}
                <div class="card mt-3 shadow-sm">

                    <div class="card-header
                        {{ $keputusanOtomatis['lolos_otomatis'] ? 'bg-success' : 'bg-warning' }}
                        text-white">

                        <strong>
                            <i class="fas fa-robot me-2"></i>
                            Hasil Keputusan Otomatis
                        </strong>

                    </div>

                    <div class="card-body">

                        @if($keputusanOtomatis['lolos_otomatis'])

                            <div class="alert alert-success mb-3">

                                <h5 class="fw-bold">
                                    <i class="fas fa-check-circle me-2"></i>
                                    LOLOS OTOMATIS
                                </h5>

                                Seluruh hasil validasi memenuhi ambang batas.
                                Pengajuan dapat dilanjutkan ke tahap pembuatan SK.

                            </div>

                        @else

                            <div class="alert alert-warning mb-3">

                                <h5 class="fw-bold">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    PERLU PEMERIKSAAN MANUAL
                                </h5>

                                Terdapat data yang belum memenuhi ketentuan
                                validasi otomatis dan perlu diperiksa Operator Dinas.

                            </div>

                            <h6 class="fw-bold">
                                Alasan Pemeriksaan Manual:
                            </h6>

                            <ul class="mb-0">

                                @foreach($keputusanOtomatis['alasan'] as $alasan)

                                    <li>{{ $alasan }}</li>

                                @endforeach

                            </ul>

                        @endif

                        <hr>

                        <h6 class="fw-bold">
                            Ambang Batas Validasi
                        </h6>

                        <table class="table table-sm table-bordered mb-0">

                            <tr>
                                <th>Similarity Umum</th>
                                <td>
                                    {{ $keputusanOtomatis['ambang_batas']['similarity'] }}%
                                </td>
                            </tr>

                            <tr>
                                <th>Similarity NIK</th>
                                <td>
                                    {{ $keputusanOtomatis['ambang_batas']['similarity_nik'] }}%
                                </td>
                            </tr>

                            <tr>
                                <th>Confidence OCR</th>
                                <td>
                                    {{ $keputusanOtomatis['ambang_batas']['confidence_ocr'] }}%
                                </td>
                            </tr>

                        </table>

                    </div>

                </div>


               <!--
                |--------------------------------------------------------------------------
                | HASIL VALIDASI DOKUMEN
                |--------------------------------------------------------------------------
                -->

                <div class="card mt-3">

                    <div class="card-header bg-success text-white">

                        <strong>
                            Hasil Validasi Dokumen
                        </strong>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped">

                                <thead class="table-success">

                                    <tr>

                                        <th width="15%">Sumber Dokumen</th>

                                        <th width="15%">Field</th>

                                        <th width="25%">Input Operator</th>

                                        <th width="25%">Hasil OCR</th>

                                        <th width="10%" class="text-center">
                                            Similarity
                                        </th>

                                        <th width="10%" class="text-center">
                                            Confidence
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    {{-- =========================================================
                                    | IDENTITAS
                                    |========================================================= --}}

                                    <tr class="table-light">

                                        <td colspan="6">
                                            <strong>Data Identitas</strong>
                                        </td>

                                    </tr>

                                    @foreach($validasi['identitas'] as $item)

                                        <tr>

                                            <td>
                                                Surat Pengantar
                                            </td>

                                            <td>
                                                {{ $item['label'] }}
                                            </td>

                                            <td>
                                                {{ $item['operator'] }}
                                            </td>

                                            <td>
                                                {{ $item['ocr'] }}
                                            </td>

                                            <td class="text-center">
                                                {{ $item['similarity'] }} %
                                            </td>

                                            <td class="text-center">
                                                {{ $item['confidence'] }} %
                                            </td>

                                        </tr>

                                    @endforeach


                                    {{-- =========================================================
                                    | ADMINISTRASI
                                    |========================================================= --}}

                                    <tr class="table-light">

                                        <td colspan="6">
                                            <strong>Data Administrasi</strong>
                                        </td>

                                    </tr>

                                    @foreach($validasi['administrasi'] as $item)

                                        <tr>

                                            <td>
                                                Surat Pengantar
                                            </td>

                                            <td>
                                                {{ $item['label'] }}
                                            </td>

                                            <td>
                                                {{ $item['operator'] }}
                                            </td>

                                            <td>
                                                {{ $item['ocr'] }}
                                            </td>

                                            <td class="text-center">
                                                {{ $item['similarity'] !== null ? $item['similarity'] . ' %' : '-' }}
                                            </td>

                                            <td class="text-center">
                                                {{ $item['confidence'] !== null ? $item['confidence'] . ' %' : '-' }}
                                            </td>

                                        </tr>

                                    @endforeach


                                    {{-- =========================================================
                                        | KK
                                        |========================================================= --}}

                                        <tr class="table-light">

                                            <td colspan="6">
                                                <strong>Data Kartu Keluarga</strong>
                                            </td>

                                        </tr>

                                        @php
                                        $fieldKk = [
                                            'nama_bayi' => 'Nama Anak',
                                            'nik_bayi' => 'NIK Anak',
                                            'jenis_kelamin' => 'Jenis Kelamin',
                                            'tempat_lahir' => 'Tempat Lahir',
                                            'tanggal_lahir' => 'Tanggal Lahir',
                                            'anak_ke' => 'Anak Ke',
                                            'nik_ayah' => 'NIK Ayah',
                                            'nama_ayah' => 'Nama Ayah',
                                            'nik_ibu' => 'NIK Ibu',
                                            'nama_ibu' => 'Nama Ibu',
                                            'alamat' => 'Alamat',
                                            'desa_kelurahan' => 'Desa/Kelurahan',
                                            'kecamatan' => 'Kecamatan'
                                        ];
                                        @endphp

                                        @foreach($fieldKk as $key => $label)

                                        @if($key === 'anak_ke')

                                            <tr>
                                                <td>Kartu Keluarga</td>
                                                <td>{{ $label }}</td>
                                                <td>{{ $pengajuan->anak_ke ?? '-' }}</td>
                                                <td>-</td>
                                                <td class="text-center">-</td>
                                                <td class="text-center">-</td>
                                            </tr>

                                        @elseif(isset($validasi['kk'][$key]))

                                            <tr>
                                                <td>Kartu Keluarga</td>
                                                <td>{{ $label }}</td>
                                                <td>{{ $validasi['kk'][$key]['operator'] ?? '-' }}</td>
                                                <td>{{ $validasi['kk'][$key]['ocr'] ?? '-' }}</td>
                                                <td class="text-center">
                                                    {{ $validasi['kk'][$key]['similarity'] ?? 0 }} %
                                                </td>
                                                <td class="text-center">
                                                    {{ $validasi['kk'][$key]['confidence'] ?? 0 }} %
                                                </td>
                                            </tr>

                                        @endif

                                    @endforeach

                                                                        
                                    {{-- =========================================================
                                        | SURAT KETERANGAN KELAHIRAN
                                        |========================================================= --}}

                                    <tr class="table-light">
                                    <td colspan="6">
                                        <strong>Data Kelahiran</strong>
                                    </td>
                                </tr>

                                @php
                                    // Tentukan jenis dokumen kelahiran
                                    $dokumenKelahiran = $pengajuan->dokumen
                                        ->first(function ($item) {
                                            return in_array(
                                                strtoupper(trim($item->jenis_dokumen ?? '')),
                                                ['SURAT_KELAHIRAN', 'SPTJM_KELAHIRAN']
                                            );
                                        });

                                    $jenisKelahiran = strtoupper(
                                        trim($dokumenKelahiran->jenis_dokumen ?? '')
                                    );

                                    // Field menyesuaikan jenis dokumen
                                    if ($jenisKelahiran === 'SPTJM_KELAHIRAN') {

                                        $namaDokumenKelahiran = 'SPTJM Kelahiran';

                                        $fieldKelahiran = [
                                            'nama_bayi' => 'Nama Bayi',
                                            'tempat_lahir' => 'Tempat Lahir',
                                            'tanggal_lahir' => 'Tanggal Lahir',
                                            'nama_ibu' => 'Nama Ibu',
                                            'nik_ibu' => 'NIK Ibu'
                                        ];

                                    } else {

                                        $namaDokumenKelahiran = 'Surat Kelahiran';

                                        $fieldKelahiran = [
                                            'tempat_lahir' => 'Tempat Lahir',
                                            'tanggal_lahir' => 'Tanggal Lahir',
                                            'nama_ibu' => 'Nama Ibu',
                                            'nama_ayah' => 'Nama Ayah'
                                        ];
                                    }
                                @endphp

                                @foreach($fieldKelahiran as $key => $label)

                                    @if(isset($validasi['kelahiran'][$key]))

                                        <tr>

                                            <td>{{ $namaDokumenKelahiran }}</td>

                                            <td>{{ $label }}</td>

                                            <td>
                                                {{ $validasi['kelahiran'][$key]['operator'] ?? '-' }}
                                            </td>

                                            <td>
                                                {{ $validasi['kelahiran'][$key]['ocr'] ?? '-' }}
                                            </td>

                                            <td class="text-center">
                                                {{ $validasi['kelahiran'][$key]['similarity'] !== null
                                                    ? $validasi['kelahiran'][$key]['similarity'] . ' %'
                                                    : '-' }}
                                            </td>

                                            <td class="text-center">
                                                {{ $validasi['kelahiran'][$key]['confidence'] !== null
                                                    ? $validasi['kelahiran'][$key]['confidence'] . ' %'
                                                    : '-' }}
                                            </td>

                                        </tr>

                                    @endif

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