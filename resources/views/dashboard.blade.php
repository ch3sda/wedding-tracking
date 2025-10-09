@extends('layouts.app')

@section('content')
            <!-- <h1 class="text-center font-bold text-4xl mb-8">𝒱𝒾𝓁𝒾𝓂˚ʚ♡ɞ˚𝒩𝒾𝓉𝒶</h1> -->

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 mb-6">
        <!-- Total Guests -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">Total Guests</p>
            <h2 class="text-2xl font-bold">{{ $totalGuests }}</h2>
        </div>

        <!-- Attended Guests -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">Attended</p>
            <h2 class="text-2xl font-bold">{{ $attendedGuests }}</h2>
        </div>

        <!-- Total USD (with KHR) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">Total USD (with KHR)</p>
            <h2 class="text-2xl font-bold">${{ number_format($totalUSD,2) }}</h2>
        </div>

        <!-- Total KHR (with USD) -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">Total KHR (with USD)</p>
            <h2 class="text-2xl font-bold">{{ number_format($totalKHR) }} ៛</h2>
        </div>

        <!-- USD Only -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">USD Only</p>
            <h2 class="text-2xl font-bold">${{ number_format($pureUSD,2) }}</h2>
        </div>

        <!-- KHR Only -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow hover:shadow-lg transition">
            <p class="text-gray-500">KHR Only</p>
            <h2 class="text-2xl font-bold">{{ number_format($pureKHR) }} ៛</h2>
        </div>
    </div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Money Chart (taller, spans 2 rows) -->
    <div class="col-span-2 rounded-2xl border border-gray-200 bg-white p-4 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow">
        <p class="text-gray-500 mb-2">Money Collection</p>
        <canvas id="moneyChart" class="w-full h-48"></canvas>
    </div>
    <!-- Attendance Chart -->
    <div class="rounded-2xl border border-gray-200 bg-white p-4 md:p-6 dark:border-gray-300 dark:bg-white/[0.03] shadow">
        <p class="text-gray-500 mb-2">Guests Attendance</p>
        <canvas id="attendanceChart" class="w-full h-24"></canvas>
    </div>
</div>

<div class="mt-6 rounded-md border border-gray-200 bg-white shadow overflow-x-auto">
    <!-- Filters above table -->
    <div class="flex flex-wrap items-center justify-between p-4 gap-2">
        <select id="dashboard-filter-attended" class="border p-2 rounded-lg">
            <option value="">All Guests</option>
            <option value="1">✅ Attended</option>
            <option value="0">❌ Not Attended</option>
        </select>

        <select id="dashboard-sort-money" class="border p-2 rounded-lg">
            <option value="">Sort by</option>
            <option value="usd_asc">Money USD ↑</option>
            <option value="usd_desc">Money USD ↓</option>
            <option value="khr_asc">Money KHR ↑</option>
            <option value="khr_desc">Money KHR ↓</option>
        </select>
    </div>

    <!-- Table -->
    <div id="dashboard-guest-table">
        @include('guests.table', ['guests' => $guests, 'showActions' => false])
    </div>
</div>


@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
    function loadDashboardGuests() {
        let attended = $('#dashboard-filter-attended').val();
        let sort = $('#dashboard-sort-money').val();

        $.ajax({
            url: "{{ route('dashboard') }}",
            type: "GET",
            data: { attended: attended, sort: sort },
            success: function(data) {
                $('#dashboard-guest-table').html(data);
            }
        });
    }

    $('#dashboard-filter-attended').on('change', loadDashboardGuests);
    $('#dashboard-sort-money').on('change', loadDashboardGuests);
});
const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
new Chart(attendanceCtx, {
    type: 'doughnut',
    data: {
        labels: ['Attended', 'Not Attended'],
        datasets: [{
            data: [{{ $attendedGuests }}, {{ $totalGuests - $attendedGuests }}],
            backgroundColor: ['#34D399','#F87171']
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

const moneyCtx = document.getElementById('moneyChart').getContext('2d');
new Chart(moneyCtx, {
    type: 'bar',
    data: {
        labels: ['USD', 'KHR'],
        datasets: [{
            label: 'Collected',
            data: [{{ $pureUSD }}, {{ $pureKHR }}],
            backgroundColor: ['#3B82F6','#EF4444']
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
@endsection
