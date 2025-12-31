@extends('layouts.backend.app')

@section('title','Dashboard')

@section('content')

<!-- CARD INFO (TIDAK DIUBAH) -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <small>Total Mobil</small>
                    <h3 class="mb-0">15</h3>
                </div>
                <i class="fa fa-car fa-2x opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <small>Mobil Tersedia</small>
                    <h3 class="mb-0">10</h3>
                </div>
                <i class="fa fa-check-circle fa-2x opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <small>Booking Hari Ini</small>
                    <h3 class="mb-0">5</h3>
                </div>
                <i class="fa fa-calendar fa-2x opacity-75"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <small>Pendapatan Bulan Ini</small>
                    <h5 class="mb-0">Rp 12.500.000</h5>
                </div>
                <i class="fa fa-wallet fa-2x opacity-75"></i>
            </div>
        </div>
    </div>
</div>

<!-- ROW UTAMA: CHART + BOOKING TERBARU DAN STATUS MOBIL -->
<div class="row g-4">
    <!-- KIRI: CHART + BOOKING TERBARU -->
    <div class="col-md-8">
        <!-- CHART -->
        <div class="card shadow mb-4">
            <div class="card-header fw-bold">
                Booking Per Bulan
            </div>
            <div class="card-body" style="height: 350px;">
                <canvas id="bookingChart"></canvas>
            </div>
        </div>

        <!-- Booking Terbaru -->
        <div class="card shadow">
            <div class="card-header fw-bold">
                Booking Terbaru
            </div>
            <div class="card-body">
                <table class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Mobil</th>
                            <th>Tanggal Booking</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestBookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->car_name }}</td>
                            <td>{{ $booking->booking_date->format('d-m-Y') }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success">Confirmed</span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($latestBookings->isEmpty())
                    <p class="text-center mt-3">Belum ada booking terbaru.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- KANAN: STATUS MOBIL -->
    <div class="col-md-4">
        <div class="card shadow h-100">
            <div class="card-header fw-bold">
                Status Mobil
            </div>
            <div class="card-body">
                <small>Tersedia</small>
                <div class="progress mb-3">
                    <div class="progress-bar bg-success" style="width: 67%">
                        10 Mobil
                    </div>
                </div>

                <small>Dipakai</small>
                <div class="progress mb-3">
                    <div class="progress-bar bg-primary" style="width: 33%">
                        5 Mobil
                    </div>
                </div>

                <small>Maintenance</small>
                <div class="progress">
                    <div class="progress-bar bg-danger" style="width: 13%">
                        2 Mobil
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const ctx = document.getElementById('bookingChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun'],
        datasets: [{
            label: 'Booking',
            data: [5,8,6,10,12,15],
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
@endpush
