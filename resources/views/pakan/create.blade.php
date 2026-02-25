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
                    <form action="{{ route('pakan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')
                        <div class="form-group mb-2">
                            <label for="">Kategori pakan</label>
                            <select name="id_kategori_pakan" id="pakan-dd" class="form-control">
                                <option value=""></option>
                                @foreach ($kategori_pakan as $row)
                                <option value="{{ $row->id_kategori_pakan }}">{{ $row->nama_kategori_pakan }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Nama pakan</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama pakan disini..." name="nama_pakan" value="{{ old('nama_pakan') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Deskripsi Pakan</label>
                            <textarea name="deskripsi_pakan" id="editor" cols="30" rows="10" class="form-control">{{ old('deskripsi_pakan') }}</textarea>
                        </div>


                        <div class="form-group mb-2">
                            <label for="">Biaya pakan </label>
                            <input type="number" name="biaya_pakan" class="form-control" value="{{ old('biaya_pakan') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Supplier</label>
                            <input type="text" class="form-control" placeholder="Masukkan supplier disini..." name="supplier" value="{{ old('supplier') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Stok</label>
                            <input type="text" class="form-control" placeholder="Masukkan stok disini..." name="stok_pakan" value="{{ old('stok_pakan') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="bukti_pakan_input" class="form-label">Bukti Pengeluaran</label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="bukti_pakan_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="bukti_pakan_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="bukti_pengeluaran" id="bukti_pakan_input" class="d-none"
                                onchange="document.getElementById('bukti_pakan_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewBuktiPakan'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
                            <img class="d-none w-25 h-25 my-2" id="previewBuktiPakan" src="#" alt="Pratinjau bukti">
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