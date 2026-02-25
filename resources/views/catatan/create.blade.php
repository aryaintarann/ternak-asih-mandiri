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
                    @if ($message = Session::get('error'))
                    <div class="alert alert-danger">
                        <p class="m-0">{{ $message }}</p>
                    </div>
                    @endif
                    <form action="{{ route('catatan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="form-group mb-2">
                            <label for=""> pakan</label>
                            <select name="id_pakan" id="pakan-dd" class="form-control">
                                <option value=""></option>
                                @foreach ($pakan as $row)
                                <option value="{{ $row->id_pakan }}">{{ $row->nama_pakan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jenis</label>
                            <input type="text" class="form-control" placeholder="Masukkan jenis pakan disini..." name="jenis_pakan" value="{{ old('jenis_pakan') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Jumlah</label>
                            <input type="number" class="form-control" placeholder="Masukkan jumlah disini..." name="jumlah" value="{{ old('jumlah') }}">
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