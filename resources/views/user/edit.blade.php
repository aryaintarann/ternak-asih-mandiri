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
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form class="row g-3" action="{{ route('user.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group mb-2 col-md-4">
                            <label for="">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ $user->email }}">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Password</label>
                            <input type="password" class="form-control" name="password" placeholder="Masukkan password disini..">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Konfirmasi Password</label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Masukkan konfirmasi password disini...">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Nama</label>
                            <input type="text" class="form-control" name="name" value="{{ $user->name }}">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Jenis user</label>
                            <select name="id_kategori_user" id="dropdown7" class="form-control">
                                <option value=""></option>
                                @foreach ($kategori_user as $row)
                                <option @if ($user->id_kategori_user == $row->id_kategori_user) selected @endif value="{{ $row->id_kategori_user }}">{{ $row->nama_kategori_user }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="" class="form-control" value="{{ $user->tempat_lahir }}">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="" class="form-control" value="{{ $user->tanggal_lahir }}">
                        </div>

                        <div class="form-group mb-2 col-md-4">
                            <label for="">No telepon</label>
                            <input type="text" class="form-control" name="no_hp" value="{{ $user->no_hp }}">
                        </div>

                        <div class="form-group mb-2 col-md-4">
                            <label for="">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="{{ $user->alamat }}">
                        </div>
                        <div class="form-group mb-2 col-md-4">
                            <label for="">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-control">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option @if ($user->jenis_kelamin == 'Laki-laki')
                                    selected
                                    @endif value="Laki-laki">Laki-laki</option>
                                <option @if ($user->jenis_kelamin == 'Perempuan')
                                    selected
                                    @endif value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <div class="form-group mb-2 col-md-4">
                            <label for="foto_input_edit" class="form-label">Foto</label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="foto_input_edit" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="foto_input_edit_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="foto" id="foto_input_edit" class="d-none"
                                onchange="document.getElementById('foto_input_edit_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
                            <img class="d-none w-25 h-25 my-2" id="previewImg" src="#" alt="Pratinjau foto">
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
        document.getElementById('pekerjaan').addEventListener('change', function() {
            var pekerjaan = this.value;
            if (pekerjaan === 'Lainnya') {
                document.getElementById('divPekerjaanLainnya').style.display = 'block';
            } else {
                document.getElementById('divPekerjaanLainnya').style.display = 'none';
            }
        });
    </script>

    @endsection