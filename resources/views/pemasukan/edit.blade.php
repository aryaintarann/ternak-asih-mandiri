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
                    <form action="{{ route('pemasukan.update', $pemasukan->id_pemasukan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="">Keterangan Pendapatan</label>
                            <input type="text" class="form-control" name="keterangan_pemasukan" value="{{ $pemasukan->keterangan_pemasukan }}">
                        </div>
                        <div class="form-group">
                            <label for="">Nominal Pendapatan</label>
                            <input type="number" class="form-control" name="nominal_pemasukan" value="{{ $pemasukan->nominal_pemasukan }}">
                        </div>
                        <div class="form-group">
                            <label for="">Tanggal Pendapatan</label>
                            <input type="date" class="form-control" name="tanggal_pemasukan" value="{{ $pemasukan->tanggal_pemasukan }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="bukti_pemasukan_edit" class="form-label">Bukti Pemasukan <abbr title="" style="color: black">*</abbr></label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="bukti_pemasukan_edit" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="bukti_pemasukan_edit_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="bukti_pemasukan" id="bukti_pemasukan_edit" class="d-none"
                                onchange="document.getElementById('bukti_pemasukan_edit_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
                            <img class="d-none w-25 h-25 my-2" id="previewImg" src="#" alt="Pratinjau bukti">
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
    @section('script')
    <script>
        document.getElementById('bukti_pemasukan_edit').addEventListener('change', function() {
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
    @endsection