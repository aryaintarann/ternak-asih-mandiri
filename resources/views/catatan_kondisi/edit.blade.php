@extends('layouts.index')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $title }}</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terjadi Kesalahan!</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('catatan_kondisi.update', $catatan_kondisi->id_catatan_kondisi) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Kandang</label>
                            <select name="id_kandang" class="form-control" id="kandang-dd">
                                <option value=""></option>
                                @foreach ($kandang as $row)
                                <option @if ($catatan_kondisi->id_kandang == $row->id_kandang) selected @endif value="{{ $row->id_kandang }}">{{ $row->nama_kandang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Tanggal</label>
                            <input type="date" class="form-control" name="waktu" value="{{ $catatan_kondisi->waktu }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Kesehatan</label>
                            <input type="text" class="form-control" name="kesehatan" value="{{ $catatan_kondisi->kesehatan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Pertumbuhan</label>
                            <input type="text" class="form-control" name="pertumbuhan" value="{{ $catatan_kondisi->pertumbuhan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Jumlah Kematian</label>
                            <input type="number" class="form-control" name="jumlah_kematian" value="{{ $catatan_kondisi->jumlah_kematian }}">
                        </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dark">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
