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
                    <form action="{{ route('bibit.update', $bibit->id_bibit) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group mb-2">
                            <label for="">Kategori bibit</label>
                            <select name="id_kategori_bibit" class="form-control" id="bibit-dd">
                                <option value=""></option>
                                @foreach ($kategori_bibit as $row)
                                <option @if ($bibit->id_kategori_bibit == $row->id_kategori_bibit) selected @endif value="{{ $row->id_kategori_bibit }}">{{ $row->nama_kategori_bibit }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Nama bibit</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama bibit disini..." name="nama_bibit" value="{{ $bibit->nama_bibit }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Supplier</label>
                            <input type="text" class="form-control" placeholder="Masukkan supplier disini..." name="supplier" value="{{ $bibit->supplier }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Deskripsi bibit</label>
                            <textarea name="deskripsi_bibit" id="editor" cols="30" rows="10">{{ $bibit->deskripsi_bibit }}</textarea>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Biaya bibit</label>
                            <input type="number" name="biaya_bibit" class="form-control" value="{{ $bibit->biaya_bibit }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="gambar_bibit_edit_input" class="form-label">Foto <abbr title="" style="color: black">*</abbr></label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="gambar_bibit_edit_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="gambar_bibit_edit_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="gambar_bibit" id="gambar_bibit_edit_input" class="d-none"
                                onchange="document.getElementById('gambar_bibit_edit_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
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
   
    <script>
        document.getElementById('gambar_bibit_edit_input').addEventListener('change', function() {
            // Get the file input value and create a URL for the selected image
            var input = this;
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').setAttribute('src', e.target.result);
                    document.getElementById('previewImg').classList.add("d-block");
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    </script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });
</script>

    <script>
        CKEDITOR.replace('editor', {
            filebrowserUploadUrl: "{{route('image.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form'
        });
    </script>
    @endsection
