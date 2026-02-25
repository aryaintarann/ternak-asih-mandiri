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
                    <form action="{{ route('catatan_vitamin.update', $catatan_vitamin->id_catatan_vitamin) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Vitamin</label>
                            <select name="id_vitamin" class="form-control" id="vitamin-dd">
                                <option value=""></option>
                                @foreach ($vitamin as $row)
                                <option @if ($catatan_vitamin->id_vitamin == $row->id_vitamin) selected @endif value="{{ $row->id_vitamin }}">{{ $row->nama_vitamin }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jenis </label>
                            <input type="text" class="form-control" placeholder="Masukkan nama catatan disini..." name="jenis_vitamin" value="{{ $catatan_vitamin->jenis_vitamin }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" value="{{ $catatan_vitamin->jumlah }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Dosis</label>
                            <input type="text" class="form-control" name="dosis" value="{{ $catatan_vitamin->dosis }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Waktu </label>
                            <input type="date" name="waktu" class="form-control" value="{{ $catatan_vitamin->waktu }}">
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