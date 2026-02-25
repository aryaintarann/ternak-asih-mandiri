@extends('layouts.index')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $title }}</h3>
          @if (Auth::user()->id == 1)
                        
                                @else if (Auth::user()->id > 1)
                                 <a href="{{ route('pemasukan.create') }}" class="btn btn-dark btn-sm" style="float: right;" ><i
                                class="fas fa-plus"></i> Tambah</a>
                                @endif
                    </div>
                    <div class="card-body table table-responsive">
                        @if ($message = Session::get('Sukses'))
                            <div class="alert alert-success">
                                <p>{{ $message }}</p>
                            </div>
                        @endif

                        <table class="table table-bordered mt-3">
                            <thead>
                                <tr>
                                    <th>Pengaju</th>
                                    <th>Jenis</th>
                                    <th>Nama Item</th>
                                    <th>Jumlah</th>
                                    <th>Keterangan</th>
                                    <th>Tanggal</th>
                                    <th>Bukti</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pengadaan as $item)
                                    @php
                                        $namaItem = '-';
                                        if ($item->jenis === 'pakan') {
                                            $pakan = DB::table('pakan')->where('id_pakan', $item->item_id)->first();
                                            $namaItem = $pakan->nama_pakan ?? 'Pakan tidak ditemukan';
                                        } elseif ($item->jenis === 'vitamin') {
                                            $vitamin = DB::table('vitamin')
                                                ->where('id_vitamin', $item->item_id)
                                                ->first();
                                            $namaItem = $vitamin->nama_vitamin ?? 'Vitamin tidak ditemukan';
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $item->user->name ?? 'User tidak ditemukan' }}</td>
                                        <td>{{ ucfirst($item->jenis) }}</td>
                                        <td>{{ $namaItem }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                                        <td>
                                            @if($item->bukti)
                                                <a href="{{ asset('file/pengadaan/'.$item->bukti) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('pengadaan.approve', $item->id) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm"
                                                    onclick="return confirm('Yakin setujui pengadaan ini?')">Setujui</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">Tidak ada pengajuan pending.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
