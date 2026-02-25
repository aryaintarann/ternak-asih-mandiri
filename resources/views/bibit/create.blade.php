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
                    <form action="{{ route('bibit.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <div class="form-group mb-2">
                            <label for="">Kategori bibit</label>
                            <select name="id_kategori_bibit" id="bibit-dd" class="form-control">
                                <option value=""></option>
                                @foreach ($kategori_bibit as $row)
                                <option value="{{ $row->id_kategori_bibit }}">{{ $row->nama_kategori_bibit }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Nama bibit</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama bibit disini..." name="nama_bibit" value="{{ old('nama_bibit') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Deskripsi bibit</label>
                            <textarea name="deskripsi_bibit" id="editor" cols="30" rows="10">{{ old('deskripsi_bibit') }}</textarea>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Biaya bibit </label>
                            <input type="number" name="biaya_bibit" class="form-control" value="{{ old('biaya_bibit') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Supplier</label>
                            <input type="text" class="form-control" placeholder="Masukkan supplier disini..." name="supplier" value="{{ old('supplier') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="gambar_bibit_input" class="form-label">Foto <abbr title="" style="color: black">*</abbr></label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="gambar_bibit_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="gambar_bibit_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="gambar_bibit" id="gambar_bibit_input" class="d-none" required
                                onchange="document.getElementById('gambar_bibit_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
                            <img class="d-none w-25 h-25 my-2" id="previewImg" src="#" alt="Pratinjau gambar">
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
    