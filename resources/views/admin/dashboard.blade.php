@extends('layouts.header')
@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome to the admin dashboard!</p>
    <div class="row g-4">
        <!-- Total Sales Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Sales</h5>
                    <h2 class="text-success">${{ number_format($totalSales, 2) }}</h2>
                </div>
            </div>
        </div>
        <!-- GoGlobal Bookings Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title">GoGlobal Bookings</h5>
                    <h2 class="text-primary">{{ $goglobal->count() }}</h2>
                </div>
            </div>
        </div>
        <!-- OnBooking Bookings Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title">Vetrius Bookings</h5>
                    <h2 class="text-info">{{ $onbooking->count() }}</h2>
                </div>
            </div>
        </div>
        <!-- Vetrius Bookings Card -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5 class="card-title">Hotel Bookings</h5>
                    <h2 class="text-warning">{{ $hotelbooking->count() }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <h4 class="mb-3">Booking Analytics</h4>
    <canvas id="bookingChart" height="100"></canvas>
</div>
<div class="container mt-5">
    <h4 class="mb-3">Monthly Sales Analytics</h4>
    <canvas id="monthlySalesChart" height="100"></canvas>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('bookingChart').getContext('2d');
    const bookingChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Hotel', 'Vetrius', 'GoGlobal'],
            datasets: [{
                label: 'Total Bookings',
                data: [
                    {{ $chartData['vetrius'] }},
                    {{ $chartData['onbooking'] }},
                    {{ $chartData['goglobal'] }}
                ],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.7)',   // Vetrius (yellow)
                    'rgba(13, 202, 240, 0.7)',  // OnBooking (info)
                    'rgba(13, 110, 253, 0.7)'   // GoGlobal (primary)
                ],
                borderColor: [
                    'rgba(255, 193, 7, 1)',
                    'rgba(13, 202, 240, 1)',
                    'rgba(13, 110, 253, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision:0
                    }
                }
            }
        }
    });
</script>
<script>
    const salesCtx = document.getElementById('monthlySalesChart').getContext('2d');
    const monthlySalesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($salesChartLabels) !!},
            datasets: [{
                label: 'Total Sales ($)',
                data: {!! json_encode($salesChartTotals) !!},
                backgroundColor: 'rgba(40, 167, 69, 0.2)',
                borderColor: 'rgba(40, 167, 69, 1)',
                borderWidth: 2,
                tension: 0.3,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: 'rgba(40, 167, 69, 1)',
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
</script>

@endsection
