@extends('layouts.app-sidebar')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-3 col-6">

            <div class="small-box bg-warning">

                <div class="inner">

                    <h3>0</h3>

                    <p>Verifikasi</p>

                </div>

                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>

            </div>

        </div>

        <div class="col-lg-3 col-6">

            <div class="small-box bg-danger">

                <div class="inner">

                    <h3>0</h3>

                    <p>Tolak/Revisi</p>

                </div>

                <div class="icon">
                    <i class="fas fa-times"></i>
                </div>

            </div>

        </div>

    </div>

    <div class="card">

        <div class="card-body">

            <h4>
                Dashboard Operator Dinas
            </h4>

            <p>
                Verifikasi rekomendasi akta kelahiran.
            </p>

        </div>

    </div>

</div>

@endsection