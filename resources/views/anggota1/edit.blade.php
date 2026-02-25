@extends('layouts.index')
@section('content')
<div class="row">
    <div class="col">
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
                <form action="{{ route('anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label for="">Nama</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama disini..." name="name" value="{{ $anggota->name }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Email</label>
                        <input type="email" class="form-control" placeholder="Masukkan email disini..." name="email" value="{{ $anggota->email }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Masukkan password disini..">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Konfirmasi Password</label>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Masukkan konfirmasi password disini...">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Jabatan</label>
                        <select name="jabatan" class="form-control">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua')
                                selected
                                @endif value="Ketua">Ketua</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris')
                                selected
                                @endif value="Sekretaris">Sekretaris</option>
                            <option @if ($anggota->kategori_anggota == 'Bendahara')
                                selected
                                @endif value="Bendahara">Bendahara</option>
                            <option @if ($anggota->kategori_anggota == 'Bendahara 1')
                                selected
                                @endif value="Bendahara 1">Bendahara 1</option>
                            <option @if ($anggota->kategori_anggota == 'Bendahara 2')
                                selected
                                @endif value="Bendahara 2">Bendahara 2</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua Bidang I')
                                selected
                                @endif value="Ketua Bidang I">Ketua Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua Bidang II')
                                selected
                                @endif value="Ketua Bidang II">Ketua Bidang II</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua Bidang III')
                                selected
                                @endif value="Ketua Bidang III">Ketua Bidang III</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua Bidang IV')
                                selected
                                @endif value="Ketua Bidang IV">Ketua Bidang IV</option>
                            <option @if ($anggota->kategori_anggota == 'Ketua Bidang V')
                                selected
                                @endif value="Ketua Bidang V">Ketua Bidang V</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->kategori_anggota == 'Anggota')
                                selected
                                @endif value="Anggota">Anggota</option>
                        </select>
                    </div>


                    <div class="form-group mb-3">
                        <label for="">No. Hp</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="number" class="form-control" placeholder="Masukkan nomor hp disini tanpa 0 di awal..." name="no_hp" value="{{ $anggota->no_hp }}">
                        </div>
                    </div>


                    <div class="form-group mb-3">
                        <label for="">Alamat</label>
                        <input type="text" name="alamat" placeholder="Silahkan masukkan alamat disini..." class="form-control" value="{{ $anggota->alamat }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option @if ($anggota->jenis_kelamin == 'Laki-laki')
                                selected
                                @endif value="Laki-laki">Laki-laki</option>
                            <option @if ($anggota->jenis_kelamin == 'Perempuan')
                                selected
                                @endif value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="" class="form-control" value="{{ $anggota->tanggal_lahir }}">
                    </div>
                    <div class="form-group mb-3">
                        <label for="">NIK</label>
                        <input type="number" name="nik" placeholder="Silahkan masukkan nik disini" class="form-control" value="{{ $anggota->nik }}">
                    </div>
                    <div class="form-group mb-2">
                        <label for="">Foto *(Jika tidak ada silahkan kosongkan saja)</label>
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