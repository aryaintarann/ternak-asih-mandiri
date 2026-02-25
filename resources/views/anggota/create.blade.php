@extends('layouts.index')
@section('content')
<style>
    /* Tambahkan gaya CSS sesuai kebutuhan Anda */
    .hidden {
        display: none;
    }
</style>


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
                <form class="row g-3" action="{{route('anggota.store') }}" method="POST" enctype="multipart/form-data">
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
                        <label for="">Jenis Anggota</label>
                        <select name="id_kategori_anggota" id="dropdown7" class="form-control">
                            <option value=""></option>
                            @foreach ($kategori_anggota as $row)
                            <option value="{{ $row->id_kategori_anggota }}">{{ $row->nama_kategori_anggota }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="" class="form-control" value="{{ old('tempat_lahir') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="" class="form-control" value="{{ old('tanggal_lahir') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Jabatan</label>
                        <select name="jabatan" class="form-control">
                            <option value="">Pilih Jabatan</option>
                            <option value="Ketua Ranting">Ketua Ranting</option>
                            <option value="Sekretaris Ranting">Sekretaris Ranting</option>
                            <option value="Bendahara Ranting">Bendahara Ranting</option>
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
                        <label for="">No Telepon</label>
                        <input type="text" class="form-control" placeholder="08123456789" name="no_hp" value="{{ old('no_hp') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Instagram</label>
                        <input type="text" class="form-control" placeholder="Masukkan instagram disini..." name="instagram" value="{{ old('instagram') }}">
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Whatsapp</label>
                        <div class="input-group mb-3">
                            <span class="input-group-text" id="basic-addon1">+62</span>
                            <input type="number" class="form-control" placeholder="Masukkan whatsapp disini tanpa 0 di awal..." name="whatsapp" value="{{ old('whatsapp') }}">
                        </div>
                    </div>
                    <div class="form-group mb-2 col-md-4">
                        <label for="">Facebokk</label>
                        <input type="text" class="form-control" placeholder="Masukkan facebook disini..." name="facebook" value="{{ old('facebook') }}">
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
                        <label for="">Pekerjaan</label>
                        <select id="pekerjaan" name="pekerjaan" class="form-control" onchange="showHideForm()">
                            <option value="">Pilih Pekerjaan</option>
                            <option value="TNI/ Polri">TNI/ Polri</option>
                            <option value="PNS">PNS</option>
                            <option value="Karyawan Perusahan">Karyawan Perusahan</option>
                            <option value="Wiraswasta">Wiraswasta</option>
                            <option value="Pengusaha">Pengusaha</option>
                            <option value="Guru/ Dosen/ Pengajar">Guru/ Dosen/ Pengajar</option>
                            <option value="Dokter/ Bidan/ Perawat">Dokter/ Bidan/ Perawat</option>
                            <option value="Mahasiswa/ Pelajar">Mahasiswa/ Pelajar</option>
                            <option value="Freelancer">Freelancer</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div id="divLainnya" style="display: none;" class="form-group mb-2 col-md-4">
                        <label for="pekerjaan_lainnya">Pekerjaan Lainnya</label>
                        <input type="text" id="pekerjaan_lainnya" name="pekerjaan_lainnya" class="form-control">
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
                            <option value="{{ $com->id_ranting }}">{{ $com->nama_ranting }}</option>
                            @endforeach
                        </select>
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
<script>
    function showHideForm() {
        var selectedValue = document.getElementById("pekerjaan").value;
        var divLainnya = document.getElementById("divLainnya");

        if (selectedValue === "Lainnya") {
            divLainnya.style.display = "block";
        } else {
            divLainnya.style.display = "none";
        }
    }
</script>


@endsection