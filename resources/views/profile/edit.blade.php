@extends('layouts.app-sidebar')

@section('content')

<div class="container-fluid">

    @if (session('status') === 'profile-updated')

        <div class="alert alert-success">

            Profile berhasil diperbarui.

        </div>

    @endif

    <!-- Profile -->
    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                Profile User
            </h3>

        </div>

        <div class="card-body">

            <div class="row">

                <!-- Foto -->
                <div class="col-md-3 text-center">

                    @if(Auth::user()->photo)

                        <img src="{{ asset('storage/profile/' . Auth::user()->photo) }}"
                            class="rounded-circle shadow"
                            width="180"
                            height="180"
                            style="object-fit: cover;
                            style="object-fit: cover; border: 4px solid #007bff;">

                    @else

                        <img src="https://via.placeholder.com/180"
                            class="rounded-circle shadow"
                            width="180"
                            height="180"
                            style="object-fit: cover;
                            style="object-fit: cover; border: 4px solid #007bff;">                            >

                    @endif

                </div>

                <!-- Form -->
                <div class="col-md-9">

                    <form method="POST"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('patch')

                        <div class="mb-3">

                            <label>Foto Profile</label>

                            <input type="file"
                                   name="photo"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>Nama</label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name', Auth::user()->name) }}"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email"
                                   name="email"
                                   value="{{ old('email', Auth::user()->email) }}"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>Role</label>

                            <input type="text"
                                   value="{{ Auth::user()->role }}"
                                   class="form-control"
                                   readonly>

                        </div>

                        <button type="submit"
                                class="btn btn-primary">

                            Update Profile

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- Update Password -->
    <div class="card mt-4">

        <div class="card-header">

            <h3 class="card-title">
                Update Password
            </h3>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('password.update') }}">

                @csrf
                @method('put')

                <div class="mb-3">

                    <label>Password Lama</label>

                    <input type="password"
                           name="current_password"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Password Baru</label>

                    <input type="password"
                           name="password"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label>Konfirmasi Password Baru</label>

                    <input type="password"
                           name="password_confirmation"
                           class="form-control">

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Update Password

                </button>

            </form>

        </div>

    </div>

</div>

@endsection