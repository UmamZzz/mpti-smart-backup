@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">
        Pendapatan Toko
    </h1>

    <!-- Card Pendapatan -->
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Hari Ini
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($hariIni,0,',','.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Minggu Ini
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($mingguIni,0,',','.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Bulan Ini
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($bulanIni,0,',','.') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Total Pendapatan
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Ringkasan Pendapatan -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h5 class="m-0 font-weight-bold text-primary">
                Ringkasan Pendapatan
            </h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-3 text-center">
                    <h6>Total Pendapatan</h6>
                    <h4 class="text-success">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </h4>
                </div>

                <div class="col-md-3 text-center">
                    <h6>Total Pesanan</h6>
                    <h4 class="text-primary">
                        {{ $totalPesanan }}
                    </h4>
                </div>

                <div class="col-md-3 text-center">
                    <h6>Pesanan Selesai</h6>
                    <h4 class="text-info">
                        {{ $pesananSelesai }}
                    </h4>
                </div>

                <div class="col-md-3 text-center">
                    <h6>Rata-rata / Pesanan</h6>
                    <h4 class="text-warning">
                        Rp {{ number_format($rataRataPesanan,0,',','.') }}
                    </h4>
                </div>

            </div>

        </div>
    </div>

    <!-- Grafik Pendapatan -->
    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h5 class="m-0 font-weight-bold text-primary">
                Grafik Pendapatan
            </h5>
        </div>

        <div class="card-body">
            <canvas id="grafikPendapatan" height="100"></canvas>
        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const canvas = document.getElementById('grafikPendapatan');

const pendapatanData = [
    parseFloat(canvas.dataset.hari || 0),
    parseFloat(canvas.dataset.minggu || 0),
    parseFloat(canvas.dataset.bulan || 0),
    parseFloat(canvas.dataset.total || 0)
];

new Chart(canvas, {
    type: 'bar',
    data: {
        labels: [
            'Hari Ini',
            'Minggu Ini',
            'Bulan Ini',
            'Total'
        ],
        datasets: [{
            label: 'Pendapatan',
            data: pendapatanData,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});
</script>
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});
</script>

@endsection