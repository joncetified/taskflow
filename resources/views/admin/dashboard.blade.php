@extends('layouts.app')

@section('content')

@include('partials.header')

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="color: white; font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 8px;">
            Dashboard Analitik Sistem
        </h2>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            @hasAccess('admin.users')
            <a href="{{ route('admin.users') }}" class="btn btn-sm" style="background: var(--surface); border: 1px solid var(--border); color: var(--ink);">Manajemen Pengguna</a>
            @endhasAccess
            @hasAccess('admin.transactions')
            <a href="{{ route('admin.transactions') }}" class="btn btn-sm" style="background: var(--surface); border: 1px solid var(--border); color: var(--ink);">Manajemen Keuangan</a>
            @endhasAccess
            @hasAccess('admin.roles')
            <a href="{{ route('admin.roles') }}" class="btn btn-sm" style="background: var(--surface); border: 1px solid var(--border); color: var(--ink);">Hak Akses</a>
            @endhasAccess
            @hasAccess('admin.settings')
            <a href="{{ route('admin.settings') }}" class="btn btn-sm" style="background: var(--surface); border: 1px solid var(--border); color: var(--ink);">Pengaturan</a>
            @endhasAccess
            @hasAccess('admin.database')
            <a href="{{ route('admin.database') }}" class="btn btn-sm" style="background: var(--surface); border: 1px solid var(--border); color: var(--brand);">Database</a>
            @endhasAccess
            @hasAccess('admin.trash')
            <a href="{{ route('admin.trash') }}" class="btn btn-danger btn-sm" style="background: transparent; border: 1px solid var(--danger); color: var(--danger);">Recycle Bin</a>
            @endhasAccess
            <a href="{{ route('tasks.index') }}" class="btn btn-ghost btn-sm">Kembali ke Tugas</a>
        </div>
    </div>

    <div class="stats-grid" style="margin-bottom: 32px;">
        <div class="stat-card">
            <div class="stat-label">Total Tugas Global</div>
            <div class="stat-value">{{ $totalTasks }}</div>
            <div class="stat-desc">Semua laporan tugas</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Tingkat Penyelesaian</div>
            <div class="stat-value" style="color: var(--success);">{{ $completionRate }}%</div>
            <div class="stat-desc">{{ $completedTasks }} tugas selesai</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Komentar</div>
            <div class="stat-value" style="color: var(--brand-light);">{{ $totalComments }}</div>
            <div class="stat-desc">Interaksi sistem</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-value">{{ $users->count() }}</div>
            <div class="stat-desc">Akun terdaftar</div>
        </div>
    </div>

    @hasAccess('admin.transactions')
    <div class="list-panel" style="margin-bottom: 32px;">
        <div class="list-title" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="logo-icon" style="width: 32px; height: 32px; font-size: 16px;">TR</span>
                Laporan Keuangan dan Chart
            </div>

            <div style="display: flex; gap: 8px;">
                <select id="chartType" style="padding: 6px 12px; background: var(--base); color: white; border: 1px solid var(--border); border-radius: 4px; font-size: 13px;">
                    <option value="bar">Bar Chart</option>
                    <option value="line">Line Chart</option>
                    <option value="pie">Pie Chart</option>
                </select>
                <select id="timeRange" style="padding: 6px 12px; background: var(--base); color: white; border: 1px solid var(--border); border-radius: 4px; font-size: 13px;">
                    <option value="daily">Harian</option>
                    <option value="monthly">Bulanan</option>
                </select>
            </div>
        </div>

        <div style="padding: 24px; position: relative; height: 400px; width: 100%;">
            <canvas id="financeChart"></canvas>
        </div>
    </div>
    @endhasAccess

    <div class="list-panel">
        <div class="list-title" style="display: flex; align-items: center; gap: 10px;">
            <span class="logo-icon" style="width: 32px; height: 32px; font-size: 16px;">PG</span>
            Daftar Pengguna Sistem
        </div>

        <div class="task-list" style="margin-top: 16px;">
            @foreach($users as $user)
            <div class="task-card" style="border-left-color: {{ $user->role === 'superadmin' ? 'var(--danger)' : 'var(--brand)' }}">
                <div class="task-head">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <h3 class="task-card-title">{{ $user->name }}</h3>
                        <span style="font-size: 13px; color: var(--ink-muted);">{{ $user->email }}</span>
                    </div>
                    <div class="badge-row">
                        @if($user->role === 'superadmin')
                            <span class="badge badge-priority-tinggi">Superadmin</span>
                        @else
                            <span class="badge badge-category">Pengguna Biasa</span>
                        @endif
                        <span class="badge badge-priority-rendah">{{ $user->tasks_count }} Tugas</span>
                        <span class="badge badge-category">{{ $user->comments_count }} Komentar</span>
                    </div>
                </div>
                <div class="task-footer">
                    <div class="task-date">
                        Bergabung: {{ $user->created_at->format('d M Y') }}
                    </div>
                </div>
            </div>
            @endforeach

            @if($users->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">0</div>
                    <h3>Belum ada pengguna</h3>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const incomesData = @json($incomes);
        const expensesData = @json($expenses);
        let chartInstance = null;

        function aggregateData(data, isMonthly) {
            const grouped = {};

            data.forEach(item => {
                let key = item.date;
                if (isMonthly) {
                    key = item.date.substring(0, 7);
                }

                if (!grouped[key]) {
                    grouped[key] = 0;
                }

                grouped[key] += parseFloat(item.amount);
            });

            return grouped;
        }

        function updateChart() {
            const chartType = document.getElementById('chartType').value;
            const isMonthly = document.getElementById('timeRange').value === 'monthly';
            const groupedInc = aggregateData(incomesData, isMonthly);
            const groupedExp = aggregateData(expensesData, isMonthly);
            const labels = [...new Set([...Object.keys(groupedInc), ...Object.keys(groupedExp)])].sort();
            const incValues = labels.map(label => groupedInc[label] || 0);
            const expValues = labels.map(label => groupedExp[label] || 0);

            if (chartInstance) {
                chartInstance.destroy();
            }

            const ctx = document.getElementById('financeChart').getContext('2d');

            if (chartType === 'pie') {
                chartInstance = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Pemasukan', 'Pengeluaran'],
                        datasets: [{
                            data: [
                                incValues.reduce((a, b) => a + b, 0),
                                expValues.reduce((a, b) => a + b, 0),
                            ],
                            backgroundColor: ['#10b981', '#ef4444'],
                            borderWidth: 0,
                        }],
                    },
                    options: { maintainAspectRatio: false },
                });

                return;
            }

            chartInstance = new Chart(ctx, {
                type: chartType,
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: incValues,
                            backgroundColor: '#10b981',
                            borderColor: '#10b981',
                            fill: false,
                            tension: 0.1,
                        },
                        {
                            label: 'Pengeluaran',
                            data: expValues,
                            backgroundColor: '#ef4444',
                            borderColor: '#ef4444',
                            fill: false,
                            tension: 0.1,
                        },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.1)' } },
                        x: { grid: { color: 'rgba(255, 255, 255, 0.1)' } },
                    },
                    plugins: { legend: { labels: { color: 'white' } } },
                },
            });
        }

        document.getElementById('chartType').addEventListener('change', updateChart);
        document.getElementById('timeRange').addEventListener('change', updateChart);
        updateChart();
    });
</script>

@endsection
