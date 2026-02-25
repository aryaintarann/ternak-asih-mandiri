@extends('layouts.index')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                    <a href="{{ route('pemasukan.create') }}" class="btn btn-dark btn-sm" style="float: right;"><i class="fas fa-plus"></i> Tambah</a>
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
                                <th>Keterangan Pendapatan</th>
                                <th>Nominal Pendapatan</th>
                                <th>Tanggal Pendapatan</th>
                                <th>Bukti Pendapatan</th>
                                <th>Aksi</th>
                            </tr>
                        <tbody>
                            @foreach ($pemasukan as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <!-- <td>{{ $row->id_pemasukan }}</td> -->
                                <td>{{ $row->keterangan_pemasukan }}</td>
                                <td>Rp. {{ number_format($row->nominal_pemasukan) }}</td>
                                <td>{{ Carbon\Carbon::parse($row->tanggal_pemasukan)->isoFormat('dddd, D MMMM Y')  }}</td>
                                <td>
                                    @if($row->bukti_pemasukan)
                                        <a href="{{ asset('file/pemasukan/' . $row->bukti_pemasukan) }}" target="_blank"><i class="fas fa-eye"></i> Bukti</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('pemasukan.edit', $row->id_pemasukan) }}" class="btn btn-primary btn-xs" style="display: inline-block"><i class="fas fa-edit">Ubah</i></a>
                                    <form action="{{ route('pemasukan.destroy', $row->id_pemasukan) }}" method="POST" style="display: inline-block">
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
</div>
@endsection