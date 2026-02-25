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
                <form class="row g-3" action="{{ route('anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-2 col-md-4">
                        <label for="">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ $anggota->email }}">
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
                        <input type="text" class="form-control" name="name" value="{{ $anggota->name }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Jenis Anggota</label>
                        <select name="id_kategori_anggota" id="dropdown7" class="form-control">
                            <option value=""></option>
                            @foreach ($kategori_anggota as $row)
                            <option @if ($anggota->id_kategori_anggota == $row->id_kategori_anggota) selected @endif value="{{ $row->id_kategori_anggota }}">{{ $row->nama_kategori_anggota }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="" class="form-control" value="{{ $anggota->tempat_lahir }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="" class="form-control" value="{{ $anggota->tanggal_lahir }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Jabatan</label>
                        <select name="jabatan" class="form-control">
                            <option value="">Pilih Jabatan</option>
                            <option @if ($anggota->jabatan == 'Ketua Ranting')
                                selected
                                @endif value="Ketua Ranting">Ketua Ranting</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Ranting')
                                selected
                                @endif value="Sekretaris Ranting">Sekretaris Ranting</option>
                            <option @if ($anggota->jabatan == 'Bendahara Ranting')
                                selected
                                @endif value="Bendahara Ranting">Bendahara Ranting</option>
                            <option @if ($anggota->jabatan == 'Bendahara 1')
                                selected
                                @endif value="Bendahara 1">Bendahara 1</option>
                            <option @if ($anggota->jabatan == 'Bendahara 2')
                                selected
                                @endif value="Bendahara 2">Bendahara 2</option>
                            <option @if ($anggota->jabatan == 'Ketua Bidang I')
                                selected
                                @endif value="Ketua Bidang I">Ketua Bidang I</option>
                            <option @if ($anggota->jabatan == 'Ketua Bidang II')
                                selected
                                @endif value="Ketua Bidang II">Ketua Bidang II</option>
                            <option @if ($anggota->jabatan == 'Ketua Bidang III')
                                selected
                                @endif value="Ketua Bidang III">Ketua Bidang III</option>
                            <option @if ($anggota->jabatan == 'Ketua Bidang IV')
                                selected
                                @endif value="Ketua Bidang IV">Ketua Bidang IV</option>
                            <option @if ($anggota->jabatan == 'Ketua Bidang V')
                                selected
                                @endif value="Ketua Bidang V">Ketua Bidang V</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->jabatan == 'Sekretaris Bidang I')
                                selected
                                @endif value="Sekretaris Bidang I">Sekretaris Bidang I</option>
                            <option @if ($anggota->jabatan == 'Anggota')
                                selected
                                @endif value="Anggota">Anggota</option>
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">No telepon</label>
                        <input type="text" class="form-control" name="no_hp" value="{{ $anggota->no_hp }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Instagram</label>
                        <input type="text" class="form-control" name="instagram" value="{{ $anggota->instagram }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Whatsapp</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="number" class="form-control" name="whatsapp" value="{{ $anggota->whatsapp }}">
                        </div>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Facebook</label>
                        <input type="text" class="form-control" name="facebook" value="{{ $anggota->facebook }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Alamat</label>
                        <input type="text" name="alamat" class="form-control" value="{{ $anggota->alamat }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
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
                    <div class="form-group mb-2 col-md-4">
                        <label for="pekerjaan">Pekerjaan</label>
                        <select name="pekerjaan" id="pekerjaan" class="form-control">
                            <option value="">Pilih Pekerjaan</option>
                            <option @if ($anggota->pekerjaan == 'TNI/ Polri') selected @endif value="TNI/ Polri">TNI/ Polri</option>
                            <option @if ($anggota->pekerjaan == 'PNS') selected @endif value="PNS">PNS</option>
                            <option @if ($anggota->pekerjaan == 'Karyawan Perusahaan') selected @endif value="Karyawan Perusahaan">Karyawan Perusahaan</option>
                            <option @if ($anggota->pekerjaan == 'Wiraswasta') selected @endif value="Wiraswasta">Wiraswasta</option>
                            <option @if ($anggota->pekerjaan == 'Pengusaha') selected @endif value="Pengusaha">Pengusaha</option>
                            <option @if ($anggota->pekerjaan == 'Guru/ Dosen/ Pengajar') selected @endif value="Guru/ Dosen/ Pengajar">Guru/ Dosen/ Pengajar</option>
                            <option @if ($anggota->pekerjaan == 'Mahasiswa/ Pelajar') selected @endif value="Mahasiswa/ Pelajar">Mahasiswa/ Pelajar</option>
                            <option @if ($anggota->pekerjaan == 'Freelancer') selected @endif value="Freelancer">Freelancer</option>
                            <option @if ($anggota->pekerjaan == 'Lainnya') selected @endif value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group mb-2 col-md-4" id="divPekerjaanLainnya" style="display:none;">
                        <label for="pekerjaan_lainnya">Pekerjaan Lainnya</label>
                        <input type="text" name="pekerjaan_lainnya" id="pekerjaan_lainnya" class="form-control">
                    </div>


                    <div class="form-group mb-2 col-md-4">
                        <label for="">Pusat</label>
                        <select name="id_pusat" id="pusat-dd" class="form-control">
                            <option value="">Pilih Pusat</option>
                            @foreach ($pusat as $row)
                            <option value="{{ $row->id_pusat }}">{{ $row->nama_pusat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Pilih Daerah</label>
                        <select name="id_daerah" id="daerah-dd" class="form-control">
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Pilih Cabang</label>
                        <select name="id_cabang" id="cabang-dd" class="form-control">
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Pilih Ranting</label>
                        <select name="id_ranting" id="dropdown7" class="form-control">
                            <option value=""></option>
                            @foreach ($ranting as $com)
                            <option @if ($anggota->id_ranting == $com->id_ranting) selected @endif value="{{ $com->id_ranting }}">{{ $com->nama_ranting }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">NIK</label>
                        <input type="number" name="nik" class="form-control" value="{{ $anggota->nik }}">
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

<script>
    document.getElementById('pekerjaan').addEventListener('change', function () {
        var pekerjaan = this.value;
        if (pekerjaan === 'Lainnya') {
            document.getElementById('divPekerjaanLainnya').style.display = 'block';
        } else {
            document.getElementById('divPekerjaanLainnya').style.display = 'none';
        }
    });
</script>

@endsection