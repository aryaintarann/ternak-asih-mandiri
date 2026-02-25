@extends('layouts.index')
@section('content')

<!-- Add these script tags in your HTML file -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="anggota">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <!-- <h3 class="card-title">{{ $title }} </h3> -->
                <a href="{{ route('anggota.index') }}" class="btn btn-warning float-right"><i class="fas fa-eye"></i> Kembali</a>
            </div>
            <div class="card-body table-responsive">
                <table class="table">

                    <td>
                        <button class="btn btn-success" data-toggle="modal" data-target="#qrCodeModal"><i class="fas fa-eye"></i> QR Code</button>
                        <button class="btn btn-success" data-toggle="modal" data-target="#fotoCodeModal"><i class="fas fa-eye"></i> Foto</button><br><br>
                        <h4>
                            <span class="badge badge-success"><a href="tel:{{ $anggota->no_hp }}" class="fas fa-phone" style="color: white;" target="_blank"></a></span>
                            <span class="badge badge-success"><a href="mailto:{{ $anggota->email }}" class="fas fa-envelope" style="color: white;" target="_blank"></a></span>
                            <span class="badge badge-success"><a href="https://instagram.com/{{ $anggota->instagram }}" class="fab fa-instagram-square" style="color: white;" target="_blank"></a></span>
                            <span class="badge badge-success"><a href="https://www.facebook.com/{{ $anggota->facebook }}" class="fab fa-facebook-square" style="color: white;" target="_blank"></a></span>
                            <span class="badge badge-success"><a href="https://wa.me/+62{{ $anggota->whatsapp }}" class="fab fa-whatsapp-square" style="color: white;" target="_blank"></a></span>
                        </h4>
                    </td>
                    <tr>
                        <th style="width: 30%;">Tingkatan</th>
                        <th style="width: 20px;">:</th>
                        <td>
                            <span class="badge badge-secondary" style="font-size: 20px;">{{ $anggota->nama_pusat }}</span> <span class="badge badge-secondary" style="font-size: 18px;">Daerah {{ $anggota->nama_daerah }}</span> <span class="badge badge-secondary" style="font-size: 16px;">Cabang {{ $anggota->nama_cabang }}</span> <span class="badge badge-secondary" style="font-size: 14px;">{{ $anggota->nama_ranting }}</span>
                        </td>
                        </td>
                    </tr>
                    <tr>
                        <th style="width: 30%;">No. Anggota</th>
                        <th style="width: 20px;">:</th>
                        <td>
                            @if ($anggota->id_kategori_anggota == 1)
                            A - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}/ {{ $anggota->nama_kategori_anggota }}/ {{ $anggota->nik }}
                            @elseif($anggota->id_kategori_anggota == 2)
                            B - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}/ {{ $anggota->nama_kategori_anggota }}/ {{ $anggota->nik }}
                            @else
                            K - {{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}/ {{ $anggota->nama_kategori_anggota }}/ {{ $anggota->nik }}
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <th style="width: 30%;">Nama</th>
                        <th style="width: 20px;">:</th>
                        <td>{{ $anggota->name }}</td>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Tempat Tanggal Lahir</th>
                        <th style="width: 20px;">:</th>
                        <td>{{$anggota->tempat_lahir}}, {{ Carbon\Carbon::parse($anggota->tanggal_lahir)->isoFormat('D MMMM Y')  }}</td>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Jabatan</th>
                        <th style="width: 20px;">:</th>
                        <td>{{ $anggota->jabatan }}</td>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Alamat</th>
                        <th style="width: 20px;">:</th>
                        <td>{{ $anggota->alamat }}</td>
                    </tr>
                    <tr>
                        <th style="width: 30%;">Pekerjaan</th>
                        <th style="width: 20px;">:</th>
                        <td>{{ $anggota->pekerjaan }}</td>
                    </tr>
                    <tr>
                        <th>
                            <a href="{{ url('anggota/cetak-kartu', $anggota->id) }}" target="_blank"><span class="badge badge-success fas fa-print" style="font-size: 14px;"> Kartu Tanda Anggota</span></a>
                        </th>

                    </tr>

                </table>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Modal -->
<div class="modal fade" id="qrCodeModal" tabindex="-1" role="dialog" aria-labelledby="qrCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrCodeModalLabel">QR Code</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                {!! QrCode::size(200)->generate($anggota->name) !!}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Foto Modal -->
<div class="modal fade" id="fotoCodeModal" tabindex="-1" role="dialog" aria-labelledby="fotoCodeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fotoCodeModalLabel">Foto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('file/foto/'.$anggota->foto) }}" alt="Photo" style="width: 50%;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection