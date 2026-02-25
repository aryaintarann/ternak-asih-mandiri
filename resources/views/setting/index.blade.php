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
                    @if ($message = Session::get('Sukses'))
                    <div class="alert alert-success">
                        <p>{{ $message }}</p>
                    </div>
                    @endif
                    <form class="row g-3" method="POST" action="{{ route('setting.update', $setting->id_setting) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6 mb-3">
                            <label for="" class="form-label">Nama Komunitas</label>
                            <input type="text" name="instansi_setting" class="form-control" value="{{ $setting->instansi_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="" class="form-label">Pimpinan</label>
                            <input type="text" name="pimpinan_setting" class="form-control" value="{{ $setting->pimpinan_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="" class="form-label">Meta Keyword</label>
                            <input type="text" name="keyword_setting" class="form-control" value="{{ $setting->keyword_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="" class="form-label">Alamat</label>
                            <input type="text" name="alamat_setting" class="form-control" value="{{ $setting->alamat_setting }}">
                        </div>
                        <div class="col-12 mb-3">
                            <label for="">Tentang Komunitas</label>
                            <textarea name="tentang_setting" class="form-control" id="editor" cols="30" rows="5">{{ $setting->tentang_setting }}</textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="">Misi Komunitas</label>
                            <textarea name="misi_setting" class="form-control" id="editor1" cols="30" rows="5">{{ $setting->misi_setting }}</textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="">Visi Komunitas</label>
                            <textarea name="visi_setting" class="form-control" id="editor2" cols="30" rows="10">{{ $setting->visi_setting }}</textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Youtube</label>
                            <input type="text" class="form-control" name="youtube_setting" placeholder="Masukkan Channel Youtube disini" value="{{ $setting->youtube_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Instagram</label>
                            <input type="text" name="instagram_setting" class="form-control" placeholder="Masukkan akun instagram disini..." value="{{ $setting->instagram_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">Email</label>
                            <input type="email" class="form-control" name="email_setting" placeholder="Masukkan email disini" value="{{ $setting->email_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="">No. HP</label>
                            <input type="text" name="no_hp_setting" class="form-control" placeholder="Masukkan No HP disini..." value="{{ $setting->no_hp_setting }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="logo_setting" class="form-label">Logo Komunitas</label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="logo_setting" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="logo_setting_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" name="logo_setting" accept="image/*" id="logo_setting" class="d-none"
                                onchange="document.getElementById('logo_setting_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; if(this.files[0]){ var r=new FileReader(); r.onload=function(e){document.getElementById('gambar_nodin').src=e.target.result;}; r.readAsDataURL(this.files[0]); }" />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pratinjau Logo</label>
                            <div>
                                <img src="{{ asset('logo/'.$setting->logo_setting) }}" alt="Logo" style="width: 200px; border-radius: 6px;" id="gambar_nodin">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="favicon_setting" class="form-label">Favicon</label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="favicon_setting" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="favicon_setting_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" name="favicon_setting" accept="image/*" id="favicon_setting" class="d-none"
                                onchange="document.getElementById('favicon_setting_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; if(this.files[0]){ var r=new FileReader(); r.onload=function(e){document.getElementById('gambar_favicon').src=e.target.result;}; r.readAsDataURL(this.files[0]); }" />
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pratinjau Favicon</label>
                            <div>
                                <img src="{{ asset('favicon/'.$setting->favicon_setting) }}" alt="Favicon" style="width: 200px; border-radius: 6px;" id="gambar_favicon">
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="">Link Maps</label>
                            <textarea name="maps_setting" class="form-control" rows="3">{{ $setting->maps_setting }}</textarea>
                        </div>
                        <iframe class="w-100 rounded" src="{{ $setting->maps_setting }}" frameborder="0" style="min-height: 300px; border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-dark" style="float: right"> <i class="fas fa-save"> </i> Simpan</button>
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
            ClassicEditor
                .create(document.querySelector('#editor1'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#editor2'))
                .catch(error => {
                    console.error(error);
                });
        </script>

        @endsection