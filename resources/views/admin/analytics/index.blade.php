@extends('layouts.admin')

@section('title', 'Analytics')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $cards = [
                ['label' => 'Students', 'value' => $overview['students'], 'color' => 'blue'],
                ['label' => 'Dosen', 'value' => $overview['dosens'], 'color' => 'green'],
                ['label' => 'Courses', 'value' => $overview['courses'], 'color' => 'purple'],
                ['label' => 'Enrollments', 'value' => $overview['enrollments'], 'color' => 'amber'],
            ];
        @endphp
        @foreach ($cards as $card)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
                <p class="text-sm font-medium text-gray-500">{{ $card['label'] }}</p>
                <p class="mt-1 text-3xl font-semibold text-gray-900">{{ number_format($card['value']) }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Students per Program Study</h3>
            <div class="relative" style="height: 280px">
                <canvas id="chart-program"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Enrollments by Status</h3>
            <div class="relative flex justify-center" style="height: 280px">
                <canvas id="chart-status"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Students per Academic Year</h3>
            <div class="relative" style="height: 280px">
                <canvas id="chart-year"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-4">Top Dosen by Courses</h3>
            <div class="relative" style="height: 280px">
                <canvas id="chart-dosen"></canvas>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-4">Monthly Enrollments</h3>
        <div class="relative" style="height: 320px">
            <canvas id="chart-monthly"></canvas>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const programData = @json($studentsPerProgram);
    const statusData = @json($enrollmentsByStatus);
    const yearData = @json($studentsPerYear);
    const dosenData = @json($topDosenByCourses);
    const monthlyData = @json($enrollmentsByMonth);

    const palette = [
        '#3b82f6', '#10b981', '#8b5cf6', '#f59e0b', '#ef4444',
        '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1',
    ];

    new Chart(document.getElementById('chart-program'), {
        type: 'bar',
        data: {
            labels: Object.keys(programData),
            datasets: [{
                label: 'Students',
                data: Object.values(programData),
                backgroundColor: '#3b82f6',
                borderRadius: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { ticks: { maxRotation: 45 } },
            },
        },
    });

    new Chart(document.getElementById('chart-status'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: palette.slice(0, Object.keys(statusData).length),
                borderWidth: 0,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 16 } },
            },
        },
    });

    new Chart(document.getElementById('chart-year'), {
        type: 'bar',
        data: {
            labels: Object.keys(yearData),
            datasets: [{
                label: 'Students',
                data: Object.values(yearData),
                backgroundColor: '#8b5cf6',
                borderRadius: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });

    new Chart(document.getElementById('chart-dosen'), {
        type: 'bar',
        data: {
            labels: Object.keys(dosenData),
            datasets: [{
                label: 'Courses',
                data: Object.values(dosenData),
                backgroundColor: '#10b981',
                borderRadius: 6,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });

    new Chart(document.getElementById('chart-monthly'), {
        type: 'line',
        data: {
            labels: Object.keys(monthlyData),
            datasets: [{
                label: 'Enrollments',
                data: Object.values(monthlyData),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b',
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
});
</script>
@endsection
