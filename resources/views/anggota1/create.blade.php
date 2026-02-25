@extends('layouts.index')
@section('content')
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $title }}</h3>
            </div>
            <div class="card-body">
                @if ($message = Session::get('Gagal'))
                <div class="alert alert-danger">
                    <p>{{ $message }}</p>
                </div>
                @endif
                <form class="row g-3" action="{{ route('anggota.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')

                    <div class="form-group mb-2 col-md-4">
                        <label for="">Email</label>
                        <input type="email" class="form-control" placeholder="Masukkan email disini..." name="email" value="{{ old('email') }}">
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
                        <input type="text" class="form-control" placeholder="Masukkan nama disini..." name="name" value="{{ old('name') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Status</label>
                        <select name="id_kategori_anggota" id="dropdown" class="form-control">
                            <option value=""></option>
                            @foreach ($kategori_anggota as $row)
                            <option value="{{ $row->id_kategori_anggota }}">{{ $row->nama_kategori_anggota }}
                            </option>
                            @endforeach
                        </select>
                    </div>


                    <div class="form-group mb-2 col-md-4">
                        <label for="">Jabatan</label>
                        <select name="jabatan" class="form-control">
                            <option value="">Pilih Jabatan</option>
                            <option value="Ketua">Ketua</option>
                            <option value="Sekretaris">Sekretaris</option>
                            <option value="Bendahara">Bendahara</option>
                            <option value="Bendahara I">Bendahara I</option>
                            <option value="Bendahara II">Bendahara II</option>
                            <option value="Ketua Bidang I">Ketua Bidang I</option>
                            <option value="Ketua Bidang II">Ketua Bidang II</option>
                            <option value="Ketua Bidang III">Ketua Bidang III</option>
                            <option value="Ketua Bidang IV">Ketua Bidang IV</option>
                            <option value="Ketua Bidang v">Ketua Bidang v</option>
                            <option value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option value="Sekretaris Bidang II">Sekretaris Bidang II</option>
                            <option value="Sekretaris Bidang III">Sekretaris Bidang III</option>
                            <option value="Sekretaris Bidang IV">Sekretaris Bidang IV</option>
                            <option value="Sekretaris Bidang V">Sekretaris Bidang V</option>
                            <option value="Anggota">Anggota</option>
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">No. Hp</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="number" class="form-control" placeholder="Masukkan nomor hp disini tanpa '0' di awal ..." name="no_hp" value="{{ old('no_hp') }}">
                        </div>
                    </div>

                    <div class="form-group mb-2 col-md-4">
                        <label for="">Alamat</label>
                        <input type="text" name="alamat" placeholder="Silahkan masukkan alamat disini..." class="form-control" value="{{ old('alamat') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="" class="form-control" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">NIK</label>
                        <input type="number" name="nik" placeholder="Silahkan masukkan nik disini" class="form-control" value="{{ old('nik') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Foto </label>
                        <input id="inputImg" type="file" accept="image/*" name="foto" class="form-control" />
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
@endsection
@section('script')
<script>
    document.getElementById('inputImg').addEventListener('change', function() {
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
@endsection