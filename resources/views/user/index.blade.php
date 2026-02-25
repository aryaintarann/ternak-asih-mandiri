@extends('layouts.index')
@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                    @if (Auth::user()->id == 1)
                    <a href="{{ route('user.create') }}" class="btn btn-dark btn-sm" style="float: right;"><i class="fas fa-plus"></i> Tambah</a>
                    @endif
                </div>
                <div class="card-body table table-responsive">
                    @if ($message = Session::get('Sukses'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                    @endif
                    <table class="table table-bordered table-striped" id="example3">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">ID User</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($user as $row)
                            @if ($row->id == 1)
                            <tr>
                            </tr>
                            @elseif ($row->id >1)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($row->id_kategori_user == 4)
                                    ANKNDG - {{ str_pad($row->id, 5, '0', STR_PAD_LEFT) }}
                                    @elseif($row->id_kategori_user == 5)
                                    OWN - {{ str_pad($row->id, 5, '0', STR_PAD_LEFT) }}
                                    @else
                                    K - {{ str_pad($row->id, 5, '0', STR_PAD_LEFT) }}
                                    @endif
                                </td>
                                <td>{{ $row->name }}</td>
                                <td>
                                    <a href="{{ route('user.edit', $row->id) }}" class="btn btn-primary btn-xs" style="display: inline-block"><i class="fas fa-edit">Ubah</i></a>
                                    <a href="{{ route('user.show', $row->id) }}" class="btn btn-warning btn-xs" style="display: inline-block"><i class="fas fa-eye"> Lihat</i></a>
                                    @if (Auth::user()->id == 1)
                                    <a href="{{ url('user/cetak-kartu', $row->id) }}" class="btn btn-success btn-xs" style="display: inline-block" target="_blank"><i class="fas fa-print"> Cetak KTA</i></a>
                                    @endif
                                    <form action="{{ route('user.destroy', $row->id) }}" method="POST" style="display: inline-block">
                                        @csrf
                                        @method('DELETE')
                                        @if (Auth::user()->id == 1)
                                        <button class="btn btn-danger btn-xs btn-flat show_confirm"><i class="fas fa-trash"> Hapus</i></button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection