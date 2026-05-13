@extends('layouts.app-sidebar')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header">

        <h4 class="fw-bold mb-0">

            <i class="fas fa-edit me-2 text-warning"></i>

            Edit Pengajuan

        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('pengajuan.update', $pengajuan->id) }}"
                method="POST">

            @csrf
            @method('PUT')
            <div class="row">

                <!-- Nomor Surat UPT -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Nomor Surat UPT

                    </label>

                    <input type="text"
                           name="nomor_surat_upt"
                           class="form-control"
                           value="{{ $pengajuan->nomor_surat_upt }}"
                           required>

                </div>

                <!-- Tanggal Surat -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Tanggal Surat UPT

                    </label>

                    <input type="date"
                           name="tanggal_surat_upt"
                           class="form-control"
                           value="{{ $pengajuan->tanggal_surat_upt }}"
                           required>

                </div>

                <!-- NIK -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        NIK

                    </label>

                   <input type="text"
                    name="nik"
                    class="form-control"
                    value="{{ $pengajuan->nik }}"
                    required>

                </div>

                <!-- Nama -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Nama Anak

                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ $pengajuan->nama }}"
                           required>

                </div>

                <!-- Jenis Kelamin -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Jenis Kelamin

                    </label>

                    <select name="jenis_kelamin"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih --
                        </option>

                        <option value="LAKI-LAKI" {{ $pengajuan->jenis_kelamin == 'LAKI-LAKI' ? 'selected' : '' }}>
                            LAKI-LAKI
                        </option>

                        <option value="PEREMPUAN" {{ $pengajuan->jenis_kelamin == 'PEREMPUAN' ? 'selected' : '' }}>
                            PEREMPUAN
                        </option>

                    </select>

                </div>

                <!-- Tempat Lahir -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Tempat Lahir

                    </label>

                    <input type="text"
                           name="tempat_lahir"
                           class="form-control"
                           value="{{ $pengajuan->tempat_lahir }}"
                           required>

                </div>

                <!-- Tanggal Lahir -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Tanggal Lahir

                    </label>

                    <input type="date"
                           name="tanggal_lahir"
                           class="form-control"
                           value="{{ $pengajuan->tanggal_lahir }}"
                           required>

                </div>

                <!-- Anak Ke -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Anak Ke

                    </label>

                    <input type="number"
                           name="anak_ke"
                           class="form-control"
                           value="{{ $pengajuan->anak_ke }}"
                           required>

                </div>

                <!-- Nama Ayah -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Nama Ayah

                    </label>

                    <input type="text"
                           name="nama_ayah"
                           class="form-control"
                           value="{{ $pengajuan->nama_ayah }}"  
                           required>

                </div>

                <!-- NIK Ayah -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        NIK Ayah

                    </label>

                    <input type="text"
                           name="nik_ayah"
                           class="form-control"
                           value="{{ $pengajuan->nik_ayah }}"
                           required>

                </div>

                <!-- Nama Ibu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Nama Ibu

                    </label>

                    <input type="text"
                           name="nama_ibu"
                           class="form-control"
                           value="{{ $pengajuan->nama_ibu }}"
                           required>

                </div>

                <!-- NIK Ibu -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        NIK Ibu

                    </label>

                    <input type="text"
                           name="nik_ibu"
                           class="form-control"
                           value="{{ $pengajuan->nik_ibu }}"
                           required>

                </div>

                <!-- Alamat -->
                <div class="col-md-12 mb-3">

                    <label class="form-label fw-semibold">

                        Alamat

                    </label>

                    <textarea name="alamat"
                              rows="3"
                              class="form-control"
                              required>{{ $pengajuan->alamat }}</textarea>

                </div>

                <!-- Desa -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Desa / Kelurahan

                    </label>

                    <input type="text"
                           name="desa_kelurahan"
                           class="form-control"
                           value="{{ $pengajuan->desa_kelurahan }}"
                           required>

                </div>

                <!-- Kecamatan -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Kecamatan

                    </label>

                    <input type="text"
                           name="kecamatan"
                           class="form-control"
                           value="{{ $pengajuan->kecamatan }}"
                           required>

                </div>

            </div>

            <div class="text-end mt-4">

                <a href="{{ route('pengajuan.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

                <button type="submit"
                        class="btn btn-success">

                    <i class="fas fa-save me-1"></i>
                    Edit Pengajuan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection