@extends('layouts.index')
@section('content')
<style>
    /* Tambahkan gaya CSS sesuai kebutuhan Anda */
    .hidden {
        display: none;
    }
</style>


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
                    <form class="row g-3" action="{{route('user.store') }}" method="POST" enctype="multipart/form-data">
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
                            <label for="">Jenis user</label>
                            <select name="id_kategori_user" id="dropdown7" class="form-control">
                                <option value=""></option>
                                @foreach ($kategori_user as $row)
                                <option value="{{ $row->id_kategori_user }}">{{ $row->nama_kategori_user }}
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
                            <label for="">No Telepon</label>
                            <input type="text" class="form-control" placeholder="08123456789" name="no_hp" value="{{ old('no_hp') }}">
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
                            <label for="foto_input" class="form-label">Foto</label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="foto_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="foto_input_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="foto" id="foto_input" class="d-none"
                                onchange="document.getElementById('foto_input_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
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
    @endsection
    @section('script')
    <script>
        document.getElementById('foto_input').addEventListener('change', function() {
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