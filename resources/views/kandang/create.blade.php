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
                    <form action="{{ route('kandang.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('POST')

                        <div class="form-group mb-2">
                            <label for="">Nama kandang</label>
                            <input type="text" class="form-control" placeholder="Masukkan nama kandang disini..." name="nama_kandang" value="{{ old('nama_kandang') }}">
                        </div>

                        <div class="form-group mb-2">
                            <label for="">Lokasi kandang</label>
                            <input type="text" class="form-control" placeholder="Masukkan lokasi kandang disini..." name="lokasi_kandang" value="{{ old('lokasi_kandang') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">kapasitas kandang </label>
                            <input type="number" name="kapasitas_kandang" class="form-control" value="{{ old('kapasitas_kandang') }}">
                        </div>
                        <div class="form-group mb-2">
                            <label for="">Kondisi</label>
                            <select class="form-control" name="kondisi_kandang" required>
                                <option value="">-- Pilih Kondisi --</option>
                                <option value="Rusak" {{ old('kondisi_kandang') == 'Rusak' ? 'selected' : '' }}>Rusak</option>
                                <option value="Baik" {{ old('kondisi_kandang') == 'Baik' ? 'selected' : '' }}>Baik</option>
                                <option value="Sangat Baik" {{ old('kondisi_kandang') == 'Sangat Baik' ? 'selected' : '' }}>Sangat Baik</option>
                            </select>
                        </div>

                        <div class="form-group mb-2">
                            <label for="gambar_kandang_input" class="form-label">Foto <abbr title="" style="color: black">*</abbr></label>
                            <div class="input-group">
                                <label class="input-group-text btn btn-secondary" for="gambar_kandang_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                                <span class="form-control text-muted" id="gambar_kandang_label">Belum ada file dipilih</span>
                            </div>
                            <input type="file" accept="image/*" name="gambar_kandang" id="gambar_kandang_input" class="d-none" required
                                onchange="document.getElementById('gambar_kandang_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih'; var r=new FileReader(); r.onload=function(e){var p=document.getElementById('previewImg'); p.src=e.target.result; p.classList.remove('d-none'); p.classList.add('d-block');}; r.readAsDataURL(this.files[0]);" />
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
@endsection
@section('script')
@section('script')
<script>
    document.getElementById('gambar_kandang_input').addEventListener('change', function() {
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
    document.addEventListener('DOMContentLoaded', function() {
        ClassicEditor
            .create(document.querySelector('#editor'), {
                ckfinder: {
                    uploadUrl: '{{ route("image.upload") }}?_token={{ csrf_token() }}'
                }
            })
            .then(editor => {
                console.log('Editor was initialized', editor);
            })
            .catch(error => {
                console.error('Error initializing editor', error);
            });
    });
</script>




<script>
    CKEDITOR.replace('editor', {
        filebrowserUploadUrl: "{{route('image.upload', ['_token' => csrf_token() ])}}",
        filebrowserUploadMethod: 'form'
    });
</script>
@endsection
@endsection