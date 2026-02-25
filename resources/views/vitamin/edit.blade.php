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
                    <form action="{{ route('vitamin.update', $vitamin->id_vitamin) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Kategori vitamin</label>
                            <select name="id_kategori_vitamin" class="form-control" id="vitamin-dd">
                                <option value=""></option>
                                @foreach ($kategori_vitamin as $row)
                                <option @if ($vitamin->id_kategori_vitamin == $row->id_kategori_vitamin) selected @endif value="{{ $row->id_kategori_vitamin }}">{{ $row->nama_kategori_vitamin }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Nama vitamin</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama vitamin disini..." name="nama_vitamin" value="{{ $vitamin->nama_vitamin }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Supplier</label>
                            <input type="text" class="form-control" placeholder="Masukkan supplier disini..." name="supplier" value="{{ $vitamin->supplier }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Stok</label>
                            <input type="text" class="form-control" name="stok_vitamin" value="{{ $vitamin->stok_vitamin }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Deskripsi vitamin</label>
                            <textarea name="deskripsi_vitamin" id="editor" cols="30" rows="10">{{ $vitamin->deskripsi_vitamin }}</textarea>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Biaya vitamin</label>
                            <input type="number" name="biaya_vitamin" class="form-control" value="{{ $vitamin->biaya_vitamin }}">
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

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>
    @endsection
    
