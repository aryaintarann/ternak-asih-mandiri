@extends('layouts.index')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-2 mx-3">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-2 mx-3">
        {{ session('error') }}
    </div>
@endif

<div class="container">
    <h3>Ajukan Pengadaan Stok {{ ucfirst($jenis) }}</h3>

    <form method="POST" action="{{ route('pengadaan.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="jenis" value="{{ $jenis }}">

        <div class="mb-3">
            <label for="item_id" class="form-label">Pilih {{ ucfirst($jenis) }}</label>
            <select class="form-control" name="item_id" required>
                <option value="">-- Pilih --</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="number" class="form-control" name="jumlah" id="jumlah" required min="1">
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
            <textarea name="keterangan" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label for="bukti_pengadaan_input" class="form-label">Bukti Foto</label>
            <div class="input-group">
                <label class="input-group-text btn btn-secondary" for="bukti_pengadaan_input" style="cursor:pointer;"><i class="fas fa-upload me-1"></i> Pilih File</label>
                <span class="form-control text-muted" id="bukti_pengadaan_label">Belum ada file dipilih</span>
            </div>
            <input type="file" name="bukti" id="bukti_pengadaan_input" accept="image/*" class="d-none" required
                onchange="document.getElementById('bukti_pengadaan_label').textContent = this.files[0] ? this.files[0].name : 'Belum ada file dipilih';" />
            <small class="text-muted">Format: jpg, jpeg, png. Maks: 2MB</small>
        </div>

        <button type="submit" class="btn btn-primary">Ajukan</button>
    </form>
</div>

@endsection
