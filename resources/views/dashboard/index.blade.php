@extends('layouts.index')
@section('content')


    @php
        $user = Auth::user();
        $isAdmin = $user->id == 1;
        $isAnakKandang = $user->id_kategori_user == 4;
        $isOwner = $user->id_kategori_user == 5;
    @endphp

    {{-- ==================== NOTIFIKASI STOK ==================== --}}

    @if ($isAdmin || $isAnakKandang || $isOwner)
        <div class="container-fluid pt-2 px-4">
            <div class="alert alert-warning d-flex align-items-start" role="alert">
                <i class="fa fa-exclamation-triangle me-3 fa-2x mt-1"></i>

                <div class="flex-grow-1">
                    <strong>Perhatian:</strong>

                    <div class="accordion mt-2" id="accordionStok">

                        {{-- ================= PAKAN ================= --}}
                        <div class="accordion-item">

                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapsePakan">

                                    Stok Pakan
                                </button>
                            </h2>

                            <div id="collapsePakan" class="accordion-collapse collapse">
                                <div class="accordion-body">

                                    <ul class="mb-0">

                                        @foreach ($stok_pakan as $pakan)
                                            @php
                                                $isKritis = $pakan->stok_pakan <= 25;
                                            @endphp

                                            <div class="col-12 col-md-6">
                                                <div class="card shadow-sm">

                                                    {{-- HEADER CARD (CLICKABLE) --}}
                                                    <div class="card-header bg-light d-flex justify-content-between align-items-center"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#pakan-{{ $pakan->id_pakan }}"
                                                        style="cursor:pointer">

                                                        <div>
                                                            <i class="fa fa-box text-primary me-2"></i>
                                                            <strong>{{ $pakan->nama_pakan }}</strong>
                                                        </div>

                                                        {{-- INDIKATOR MERAH --}}
                                                        @if ($isKritis)
                                                            <span class="badge bg-danger">
                                                                ⚠ Stok Rendah
                                                            </span>
                                                        @else
                                                            <span class="badge bg-success">
                                                                Aman
                                                            </span>
                                                        @endif
                                                    </div>

                                                    {{-- DROPDOWN CONTENT --}}
                                                    <div id="pakan-{{ $pakan->id_pakan }}" class="collapse">
                                                        <div class="card-body">
                                                            <p>Jumlah Stok: <strong>{{ $pakan->stok_pakan }}</strong></p>

                                                            @if ($isKritis && $isAnakKandang)
                                                                <a href="{{ route('pengadaan.create', ['jenis' => 'pakan']) }}"
                                                                    class="btn btn-sm btn-danger">
                                                                    Ajukan Pengadaan
                                                                </a>
                                                            @elseif ($isKritis && $isOwner)
                                                                <span class="text-muted">Menunggu pengajuan</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach


                                    </ul>

                                </div>
                            </div>

                        </div>

                        {{-- ================= VITAMIN ================= --}}
                        <div class="accordion-item">

                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseVitamin">

                                    Stok Vitamin
                                </button>
                            </h2>

                            <div id="collapseVitamin" class="accordion-collapse collapse">
                                <div class="accordion-body">

                                    <ul class="mb-0">

                                        @foreach ($stok_vitamin as $vitamin)
                                            @php
                                                $isKritis = $vitamin->stok_vitamin <= 25;
                                            @endphp

                                            <div class="col-12 col-md-6">
                                                <div class="card shadow-sm">

                                                    <div class="card-header bg-light d-flex justify-content-between align-items-center"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#vitamin-{{ $vitamin->id_vitamin }}"
                                                        style="cursor:pointer">

                                                        <div>
                                                            <i class="fa fa-medkit text-success me-2"></i>
                                                            <strong>{{ $vitamin->nama_vitamin }}</strong>
                                                        </div>

                                                        @if ($isKritis)
                                                            <span class="badge bg-danger">
                                                                ⚠ Stok Rendah
                                                            </span>
                                                        @else
                                                            <span class="badge bg-success">
                                                                Aman
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <div id="vitamin-{{ $vitamin->id_vitamin }}" class="collapse">
                                                        <div class="card-body">
                                                            <p>Jumlah Stok: <strong>{{ $vitamin->stok_vitamin }}</strong>
                                                            </p>

                                                            @if ($isKritis && $isAnakKandang)
                                                                <a href="{{ route('pengadaan.create', ['jenis' => 'vitamin']) }}"
                                                                    class="btn btn-sm btn-danger">
                                                                    Ajukan Pengadaan
                                                                </a>
                                                            @elseif ($isKritis && $isOwner)
                                                                <span class="text-muted">Menunggu pengajuan</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        @endforeach


                                    </ul>

                                </div>
                            </div>

                        </div>

                    </div>


                    {{-- Tombol Admin / Owner --}}
                    @if ($isAdmin || $isOwner)
                        <div class="mt-2 text-end">
                            <a href="{{ route('pengadaan.index') }}" class="btn btn-sm btn-outline-primary">
                                Lihat Pengajuan Stok
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    @endif




    {{-- ==================== RINGKASAN STOK ==================== --}}
    @if ($isAdmin || $isAnakKandang || $isOwner)
        <div class="container-fluid pt-3 px-4">

            {{-- BUTTON DROPDOWN --}}
            <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#dropdownRingkasanStok">

                Lihat Ringkasan Stok
            </button>

            {{-- COLLAPSE AREA --}}
            <div class="collapse" id="dropdownRingkasanStok">

                <div class="row g-4">

                    {{-- LOOP STOK PAKAN --}}
                    @foreach ($stok_pakan as $pakan)
                        <div class="col-12 col-md-6">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">

                                <i class="fa fa-box fa-3x text-primary"></i>

                                <div class="ms-3">
                                    <p class="mb-2">Stok {{ $pakan->nama_pakan }}</p>
                                    <h6 class="mb-0">{{ $pakan->stok_pakan }}</h6>
                                </div>

                            </div>
                        </div>
                    @endforeach


                    {{-- LOOP STOK VITAMIN --}}
                    @foreach ($stok_vitamin as $vitamin)
                        <div class="col-12 col-md-6">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">

                                <i class="fa fa-medkit fa-3x text-success"></i>

                                <div class="ms-3">
                                    <p class="mb-2">Stok {{ $vitamin->nama_vitamin }}</p>
                                    <h6 class="mb-0">{{ $vitamin->stok_vitamin }}</h6>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>

            </div>

        </div>
    @endif



    {{-- ==================== RINGKASAN KEUANGAN ==================== --}}
    @if ($isAdmin || $isOwner)
        <div class="container-fluid pt-3 px-4">
            <div class="row g-4">
                @php
                    $cardsKeuangan = [
                        [
                            'icon' => 'fa-arrow-up',
                            'color' => 'info',
                            'label' => 'Pemasukan',
                            'value' => 'Rp' . number_format($nominal_pemasukan, 0, ',', '.'),
                        ],
                        [
                            'icon' => 'fa-arrow-down',
                            'color' => 'danger',
                            'label' => 'Pengeluaran',
                            'value' => 'Rp' . number_format($nominal_pengeluaran, 0, ',', '.'),
                        ],
                        [
                            'icon' => 'fa-wallet',
                            'color' => 'warning',
                            'label' => 'Saldo',
                            'value' => 'Rp' . number_format($saldo, 0, ',', '.'),
                        ],
                    ];
                @endphp

                @foreach ($cardsKeuangan as $card)
                    <div class="col-12 col-md-6 col-xl-4"> {{-- Full di mobile, 2 di tablet, 3 di desktop --}}
                        <div class="bg-light rounded d-flex align-items-center justify-content-between p-4 h-100">
                            <i class="fa {{ $card['icon'] }} fa-3x text-{{ $card['color'] }}"></i>
                            <div class="ms-3 text-end">
                                <p class="mb-2">{{ $card['label'] }}</p>
                                <h6 class="mb-0">{{ $card['value'] }}</h6>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif


    {{-- ==================== GRAFIK & KONDISI KANDANG ==================== --}}
    @if ($isAdmin || $isOwner)
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">
                {{-- Grafik Pemasukan Bulanan --}}
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-light text-center rounded p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Pemasukan Bulanan</h6>

                        </div>
                        <canvas id="grafik-pemasukan"></canvas>
                    </div>
                </div>

                {{-- Grafik Pemasukan vs Pengeluaran --}}
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-light text-center rounded p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Pemasukan vs Pengeluaran</h6>

                        </div>
                        <canvas id="grafik-pemasukan-pengeluaran"></canvas>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                {{-- Grafik Kematian Ayam --}}
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-light text-center rounded p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Jumlah Kematian Ayam</h6>

                        </div>
                        <canvas id="grafik-kematian-ayam"></canvas>
                    </div>
                </div>

                {{-- Grafik Kapasitas Kandang --}}
                <div class="col-sm-12 col-xl-6">
                    <div class="bg-light text-center rounded p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Kapasitas Kandang</h6>

                        </div>
                        <canvas id="grafik-kapasitas-kandang"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kondisi Kandang --}}
        <div class="container-fluid pt-4 px-4">
            <div class="row g-4">
                <div class="col-12">
                    <div class="bg-light text-start rounded p-4">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h6 class="mb-0">Grafik Kondisi Kandang</h6>
                        </div>
                        <canvas id="kondisiKandangChart" height="100"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endif




    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('kondisiKandangChart').getContext('2d');

            const kondisiData = @json($kondisi_kandang);

            const counts = {
                'Rusak': 0,
                'Baik': 0,
                'Sangat Baik': 0
            };

            kondisiData.forEach(item => {
                const kondisi = item.kondisi_kandang;
                if (counts.hasOwnProperty(kondisi)) {
                    counts[kondisi]++;
                }
            });

            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: Object.keys(counts),
                    datasets: [{
                        label: 'Jumlah Kandang',
                        data: Object.values(counts),
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.7)', // Rusak
                            'rgba(255, 206, 86, 0.7)', // Baik
                            'rgba(75, 192, 192, 0.7)' // Sangat Baik
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Jumlah: ${context.parsed.y}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }
                }
            });
        });
    </script>
    <script>
        {{-- Array Bulan Indonesia --}}
        @php
            $bulanIndo = [
                'January' => 'Januari',
                'February' => 'Februari',
                'March' => 'Maret',
                'April' => 'April',
                'May' => 'Mei',
                'June' => 'Juni',
                'July' => 'Juli',
                'August' => 'Agustus',
                'September' => 'September',
                'October' => 'Oktober',
                'November' => 'November',
                'December' => 'Desember'
            ];
        @endphp

        const bulanLabels = {!! json_encode(
            array_map(function ($key) use ($bulanIndo) {
                $dt = DateTime::createFromFormat('Y-m', $key);
                $month = $dt->format('F');
                $year = $dt->format('Y');
                return ($bulanIndo[$month] ?? $month) . ' ' . $year;
            }, array_keys($monthly_pemasukan->toArray())),
        ) !!};


        const pemasukanData = {!! json_encode(array_values($monthly_pemasukan->toArray())) !!};
        const pengeluaranData = {!! json_encode(array_values($monthly_pengeluaran->toArray())) !!};

        // Grafik Pemasukan Bulanan
        const ctx1 = document.getElementById('grafik-pemasukan').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: bulanLabels,
                datasets: [{
                    label: 'Pemasukan',
                    data: pemasukanData,
                    backgroundColor: 'rgba(0, 123, 255, .5)',
                    borderColor: 'rgba(0, 123, 255, 1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Grafik Pemasukan vs Pengeluaran
        const ctx2 = document.getElementById('grafik-pemasukan-pengeluaran').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: bulanLabels,
                datasets: [{
                        label: 'Pemasukan',
                        data: pemasukanData,
                        backgroundColor: 'rgba(40, 167, 69, 0.7)'
                    },
                    {
                        label: 'Pengeluaran',
                        data: pengeluaranData,
                        backgroundColor: 'rgba(220, 53, 69, 0.7)'
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        // Grafik Kapasitas Kandang
        const kandangLabels = {!! json_encode($kapasitas_kandang->pluck('nama_kandang')) !!};
        const kapasitasData = {!! json_encode($kapasitas_kandang->pluck('kapasitas_kandang')) !!};


        const ctx3 = document.getElementById('grafik-kapasitas-kandang').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: kandangLabels,
                datasets: [{
                    label: 'Kapasitas Kandang',
                    data: kapasitasData,
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + ' Ekor';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 10
                        }
                    }
                }
            }
        });
    </script>

    <script>
        const kematianLabels = {!! json_encode(
            $all_months->map(function ($key) use ($bulanIndo) {
                $dt = DateTime::createFromFormat('Y-m', $key);
                $month = $dt->format('F');
                $year = $dt->format('Y');
                return ($bulanIndo[$month] ?? $month) . ' ' . $year;
            }),
        ) !!};


        const rawKematianData = {!! json_encode($chart_kematian_data) !!};

        // Function generator warna random/fixed
        function getColor(index) {
            const colors = [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ];
            return colors[index % colors.length];
        }

        const datasetsKematian = rawKematianData.map((item, index) => {
            const color = getColor(index);
            return {
                label: item.label,
                data: item.data,
                backgroundColor: color.replace('1)', '0.5)'),
                borderColor: color,
                borderWidth: 1 // Add border width for bars
            };
        });

        const ctx4 = document.getElementById('grafik-kematian-ayam').getContext('2d');
        new Chart(ctx4, {
            type: 'bar',
            data: {
                labels: kematianLabels,
                datasets: datasetsKematian
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                    }
                },
                hover: {
                    mode: 'nearest',
                    intersect: true
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

@endsection
