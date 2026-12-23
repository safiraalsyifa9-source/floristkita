<div class="card-soft p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0">{{ $chartTitle ?? 'Grafik Penjualan Bulanan' }}</h5>
        <span class="badge-soft">Pesanan Selesai</span>
    </div>
    <div style="height:260px;position:relative">
        <canvas id="{{ $chartId ?? 'salesChart' }}"></canvas>
    </div>
</div>
@once
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endpush
@endonce
@push('scripts')
<script>
new Chart(document.getElementById('{{ $chartId ?? 'salesChart' }}'), {
    type: '{{ $chartType ?? 'line' }}',
    data: {
        labels: @json($labels),
        datasets: [{
            label: '{{ $datasetLabel ?? 'Pendapatan (Rp)' }}',
            data: @json($values),
            borderColor: '#D98C9B',
            backgroundColor: '{{ ($chartType ?? 'line') === 'bar' ? 'rgba(244,167,185,0.75)' : 'rgba(244,167,185,0.32)' }}',
            borderRadius: 8,
            borderWidth: 2.5,
            fill: {{ ($chartType ?? 'line') === 'line' ? 'true' : 'false' }},
            tension: 0.35,
            pointBackgroundColor: '#B96879',
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(240,221,226,0.6)' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
