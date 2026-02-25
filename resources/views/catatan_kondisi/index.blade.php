@extends('layouts.index')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ $title }}</h3>
          <a href="{{ route('catatan_kondisi.create') }}" class="btn btn-dark btn-sm" style="float: right"><i class="fas fa-plus"></i> Tambah</a>
        </div>
        <div class="card-body">
          @if ($message = Session::get('Sukses'))
          <div class="alert alert-success">
            <p class="m-0">{{ $message }}</p>
          </div>
          @endif
          <table id="example3" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Kandang</th>
                <th>Tanggal</th>
                <th>Kesehatan</th>
                <th>Pertumbuhan</th>
                <th>Kematian</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="overflow-x-auto">
              @foreach ($catatan_kondisi as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_kandang }}</td>
                <td>{{ $row->waktu }}</td>
                <td>{{ $row->kesehatan }}</td>
                <td>{{ $row->pertumbuhan }}</td>
                <td>{{ $row->jumlah_kematian }}</td>
                <td>
                  <a href="{{ route('catatan_kondisi.edit', $row->id_catatan_kondisi) }}" class="btn btn-primary btn-xs"><i class="fas fa-edit"> Ubah</i></a>
                  <form action="{{ route('catatan_kondisi.destroy', $row->id_catatan_kondisi) }}" method="POST" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-xs show_confirm"><i class="fas fa-trash"> Hapus</i></button>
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
</div>
@endsection
