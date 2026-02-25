@extends('layouts.index')
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                    <a href="{{ route('kategori_bibit.create') }}" class="btn btn-dark btn-sm" style="float: right;"><i class="fas fa-plus"></i> Tambah</a>
                </div>
                <div class="card-body table table-responsive">
                    @if ($message = Session::get('Sukses'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                    @endif
                    <table class="table table-bordered" id="example1">
                        <thead>
                            <tr>
                                <th>No</th>
                                <!-- <th>ID Kategori</th> -->
                                <th>Nama Kategori Bibit</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori_bibit as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <!-- <td>{{ $row->id_kategori_bibit }}</td> -->
                                <td>{{ $row->nama_kategori_bibit }}</td>
                                <td>
                                    <a href="{{ route('kategori_bibit.edit', $row->id_kategori_bibit) }}" class="btn btn-primary btn-xs" style="display: inline-block"><i class="fas fa-edit">Ubah</i></a>
                                    <form action="{{ route('kategori_bibit.destroy', $row->id_kategori_bibit) }}" method="POST" style="display: inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-xs btn-flat show_confirm"><i class="fas fa-trash"> Hapus</i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection