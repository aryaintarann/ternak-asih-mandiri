@extends('layouts.index')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ $title }}</h3>
          <a href="{{ route('catatan_vitamin.create') }}" class="btn btn-dark btn-sm" style="float: right"><i class="fas fa-plus"></i> Tambah</a>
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
                <th>Pakan</th>
                <th>Jenis</th>
                <th>Dosis</th>
                <th>Jumlah</th>
                <th>Waktu</th>
                
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="overflow-x-auto">
              @foreach ($catatan_vitamin as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_vitamin }}</td>
                <td>{{ $row->jenis_vitamin }}</td>
                <td>{{ $row->dosis }}</td>
                <td>{{ $row->jumlah }}</td>
                <td>{{ $row->waktu }}</td>
                
                
                <td><a href="{{ route('catatan_vitamin.edit', $row->id_catatan_vitamin) }}" class="btn btn-primary btn-xs" role="button" style="display: inline-block"><i class="fas fa-edit">Ubah</i></a>
                  <form action="{{ route('catatan_vitamin.destroy', $row->id_catatan_vitamin) }}" method="POST" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" value="Button" title="Hapus" class="btn btn-danger btn-xs btn-flat show_confirm"><i class="fas fa-trash">Hapus</i></button>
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