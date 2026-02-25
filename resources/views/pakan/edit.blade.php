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
                    <form action="{{ route('pakan.update', $pakan->id_pakan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Kategori pakan</label>
                            <select name="id_kategori_pakan" class="form-control" id="pakan-dd">
                                <option value=""></option>
                                @foreach ($kategori_pakan as $row)
                                <option @if ($pakan->id_kategori_pakan == $row->id_kategori_pakan) selected @endif value="{{ $row->id_kategori_pakan }}">{{ $row->nama_kategori_pakan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Nama pakan</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama pakan disini..." name="nama_pakan" value="{{ $pakan->nama_pakan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Supplier</label>
                            <input type="text" class="form-control" placeholder="Masukkan supplier disini..." name="supplier" value="{{ $pakan->supplier }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Stok</label>
                            <input type="text" class="form-control" name="stok_pakan" value="{{ $pakan->stok_pakan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Deskripsi pakan</label>
                            <textarea name="deskripsi_pakan" id="editor" cols="30" rows="10">{{ $pakan->deskripsi_pakan }}</textarea>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Biaya pakan</label>
                            <input type="number" name="biaya_pakan" class="form-control" value="{{ $pakan->biaya_pakan }}">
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
    
