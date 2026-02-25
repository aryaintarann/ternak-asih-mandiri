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
                    <form action="{{ route('catatan_vitamin.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="form-group mb-2">
                            <label for=""> vitamin</label>
                            <select name="id_vitamin" id="vitamin-dd" class="form-control">
                                <option value=""></option>
                                @foreach ($vitamin as $row)
                                <option value="{{ $row->id_vitamin }}">{{ $row->nama_vitamin }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jenis</label>
                            <input type="text" class="form-control" placeholder="Masukkan jenis pakan disini..." name="jenis_vitamin" value="{{ old('jenis_vitamin') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" placeholder="Masukkan jumlah disini..." name="jumlah" value="{{ old('jumlah') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Dosis</label>
                            <input type="text" class="form-control" placeholder="Masukkan dosis disini..." name="dosis" value="{{ old('dosis') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Waktu </label>
                            <input type="date" name="waktu" class="form-control" value="{{ old('waktu') }}">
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
