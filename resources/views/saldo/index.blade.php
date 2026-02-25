@extends('layouts.index')
@section('content')

{{-- Tombol Export --}}
<div class="container-fluid px-4 pt-4">
    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('laporan.export.excel') }}" class="btn btn-outline-success">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('laporan.export.pdf') }}" class="btn btn-outline-danger">
            <i class="fas fa-file-pdf me-1"></i> Export PDF
        </a>
    </div>
</div>


<div class="container-fluid pt-4 px-4">
  <div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
      <div class="saldo-card">
        <div class="saldo-label">
          <i class="fas fa-search-dollar"></i> Saldo {{ $setting->instansi_setting }}
        </div>
        <div class="saldo-sub">
          {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
        </div>
        <div class="saldo-amount">
          <u>Rp. {{ number_format($saldo, 0, ',', '.') }}</u>
        </div>
        <div class="vibrate">
          <span class="badge-hutang">Hutang: Rp. {{ number_format($hutang, 0, ',', '.') }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
