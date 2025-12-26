@extends('layout')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Users</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <div class="col-md-11">
            <div class="card">
              <div class="card-header">
                <div class="float-sm-right">
                  <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Tambah</a>
                </div>
              </div>
              <div class="card-body table-responsive">
                <table id="example" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Nama</th>
                      <th>Email</th>
                      <th>Alamat</th>
                      <th>No.Rumah</th>
                      <th>No.hp</th>
                      <th>Kota</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @php $no = 1; @endphp
                    @forelse ($data as $dt)
                      <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $dt->name }}</td>
                        <td>{{ $dt->email }}</td>
                        <td>{{ $dt->address }}</td>
                        <td>{{ $dt->house_number }}</td>
                        <td>{{ $dt->phone_number }}</td>
                        <td>{{ $dt->city }}</td>
                        <td>
                          <form onsubmit="return confirm('Apakah Anda Yakin {{ $dt->name }}?');" action="{{ route('users.destroy', $dt->id) }}" method="POST">
                            <a href="{{ route('users.show', $dt->id) }}" class="btn btn-warning btn-xs">EDIT</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs">HAPUS</button>
                          </form>
                        </td>
                      </tr>
                    @empty
                      <div class="alert alert-danger">Data User belum tersedia.</div>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
@endsection