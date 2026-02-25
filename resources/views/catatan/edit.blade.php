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
                    <form action="{{ route('catatan.update', $catatan->id_catatan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Pakan</label>
                            <select name="id_pakan" class="form-control" id="pakan-dd">
                                <option value=""></option>
                                @foreach ($pakan as $row)
                                <option @if ($catatan->id_pakan == $row->id_pakan) selected @endif value="{{ $row->id_pakan }}">{{ $row->nama_pakan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jenis </label>
                            <input type="text" class="form-control" placeholder="Masukkan nama catatan disini..." name="jenis_pakan" value="{{ $catatan->jenis_pakan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{ $catatan->jumlah }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Waktu </label>
                            <input type="date" name="waktu" class="form-control" value="{{ $catatan->waktu }}">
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