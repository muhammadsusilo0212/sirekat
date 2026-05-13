@extends('layouts.app-sidebar')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-header">

        <h4 class="mb-0 fw-bold">

            <i class="fas fa-plus-circle me-2 text-success"></i>
            Tambah Pengajuan

        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('pengajuan.store') }}"
              method="POST">

            @csrf

            <div class="row">

                <!-- Nomor Surat UPT -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Nomor Surat UPT

                    </label>

                    <input type="text"
                           name="nomor_surat_upt"
                           class="form-control"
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

                        <option value="LAKI-LAKI">
                            LAKI-LAKI
                        </option>

                        <option value="PEREMPUAN">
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
                              required></textarea>

                </div>

                <!-- Desa -->
                <div class="col-md-6 mb-3">

                    <label class="form-label fw-semibold">

                        Desa / Kelurahan

                    </label>

                    <input type="text"
                           name="desa_kelurahan"
                           class="form-control"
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
                    Simpan Draft

                </button>

            </div>

        </form>

    </div>

</div>

@endsection