@extends('layouts.index')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ $title }}</h3>
          <a href="{{ route('pakan.create') }}" class="btn btn-dark btn-sm" style="float: right">
            <i class="fas fa-plus"></i> Tambah
          </a>
        </div>

        <!-- Tambahan Catatan Penting -->
        <div class="card-body">
          <div class="alert alert-warning">
            <strong>Catatan Penting:</strong><br>
            Jika Anda ingin <strong>menambah stok</strong> pakan, <span class="text-danger">jangan lakukan melalui tombol Edit</span>. <br>
            Gunakan fitur <strong>Tambah Data</strong> agar sistem dapat <strong>menghitung total biaya secara otomatis</strong> dan mencatat ke dalam tabel <strong>pengeluaran</strong>. <br>
            Fitur Edit hanya untuk memperbaiki data yang salah, bukan untuk menambah/ update stok.
          </div>

          @if ($message = Session::get('Sukses'))
          <div class="alert alert-success">
            <p class="m-0">{{ $message }}</p>
          </div>
          @endif

          <table id="example3" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Pakan Ayam</th>
                <th>Deskripsi</th>
                <th>Supplier</th>
                <th>Biaya</th>
                <th>Stok</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody class="overflow-x-auto">
              @foreach ($pakan as $row)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->nama_kategori_pakan }}</td>
                <td>{{ $row->nama_pakan }}</td>
                <td>{!! $row->deskripsi_pakan !!}</td>
                <td>{{ $row->supplier }}</td>
                <td>Rp. {{ number_format($row->biaya_pakan, 0, ',', '.') }}</td>
                <td>{{ $row->stok_pakan }}</td>
                <td>
                  <a href="{{ route('pakan.edit', $row->id_pakan) }}" class="btn btn-primary btn-xs" role="button">
                    <i class="fas fa-edit"></i> Ubah
                  </a>
                  <form action="{{ route('pakan.destroy', $row->id_pakan) }}" method="POST" style="display: inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" title="Hapus" class="btn btn-danger btn-xs btn-flat show_confirm">
                      <i class="fas fa-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div> <!-- /.card-body -->
      </div> <!-- /.card -->
    </div> <!-- /.col -->
  </div> <!-- /.row -->
</div>
@endsection
