@extends('layouts.index')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $title }}</h3>
                        <a href="{{ route('bibit.create') }}" class="btn btn-dark btn-sm" style="float: right;"><i
                                class="fas fa-plus"></i> Tambah</a>
                    </div>
                    <div class="card-body table table-responsive">
                        @if ($message = Session::get('Sukses'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif
                        <table id="example3" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Jenis</th>
                                    <th>Bibit Ayam</th>
                                    <th>Deskripsi</th>
                                    <th>Supplier</th>
                                    <th>Biaya</th>

                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="overflow-x-auto">
                                @foreach ($bibit as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            {{ $row->nama_kategori_bibit }}

                                        </td>
                                        <td>{{ $row->nama_bibit }}</td>
                                        <td>{!! $row->deskripsi_bibit !!}</td>
                                        <td>{{ $row->supplier }}</td>
                                        <td>Rp. {{ number_format($row->biaya_bibit, 0, ',', '.') }}</td>

                                        <td><img src="{{ asset('file/bibit/' . $row->gambar_bibit) }}" alt=""
                                                class="img-fluid" style="width:200px; height:200px; max-width:100%;"></td>
                                        <td><a href="{{ route('bibit.edit', $row->id_bibit) }}"
                                                class="btn btn-primary btn-xs" role="button"
                                                style="display: inline-block"><i class="fas fa-edit">Ubah</i></a>
                                            <form action="{{ route('bibit.destroy', $row->id_bibit) }}" method="POST"
                                                style="display: inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" value="Button" title="Hapus"
                                                    class="btn btn-danger btn-xs btn-flat show_confirm"><i
                                                        class="fas fa-trash">Hapus</i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
@endsection
