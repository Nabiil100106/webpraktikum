@extends('layout')
@section('content')

<div class="content-wrapper">
    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit User</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Card -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Form Edit User</h3>
                        </div>

                        <!-- Form -->
                        <form action="{{ route('users.update', $data['id']) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="card-body">
                                <div class="form-group">
                                    <label for="name">Nama <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        name="name" id="name"
                                        value="{{ old('name', $data['name'] ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" id="email"
                                        value="{{ old('email', $data['email'] ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="password">Password (Opsional)</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        name="password" id="password" placeholder="Kosongkan jika tidak diubah">
                                </div>

                                <div class="form-group">
                                    <label for="address">Alamat <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        name="address" id="address"
                                        value="{{  $data['address'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="house_number">No. Rumah <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('house_number') is-invalid @enderror"
                                        name="house_number" id="house_number"
                                        value="{{ old('house_number', $data['house_number'] ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="phone_number">No. Hp <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror"
                                        name="phone_number" id="phone_number"
                                        value="{{ old('phone_number', $data['phone_number'] ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="city">Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                        name="city" id="city"
                                        value="{{ old('city', $data['city'] ?? '') }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="roles">Roles <span class="text-danger">*</span></label>
                                    <select class="custom-select @error('roles') is-invalid @enderror" name="roles" required>
                                        <option value="">Pilih</option>
                                        <option value="1" {{ old('roles', $data['roles'] ?? '') == '1' ? 'selected' : '' }}>Admin</option>
                                        <option value="2" {{ old('roles', $data['roles'] ?? '') == '2' ? 'selected' : '' }}>User</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                    <!-- End Card -->
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
