<?php
/**
 * DASHBOARD TAB (PARTIAL) — included by admin/admin.php
 * Expected from parent scope: $conn, $total_sales, $total_items
 * Shows real-time monitoring: KPI cards + live status counts + 7-day sales chart.
 */
?>
<div class="flex items-center justify-between flex-wrap gap-2">
    <div class="flex flex-col gap-space-xs">
        <h1 class="font-headline-lg text-headline-lg text-on-surface font-semibold tracking-tight">Store Overview</h1>
        <p class="font-body-md text-body-md text-on-surface-variant">Real-time monitoring of orders and revenue.</p>
    </div>
    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-lowest shadow-[0_2px_8px_rgba(0,0,0,0.05)]">
        <span class="w-2 h-2 rounded-full bg-[#4E9F3D] animate-pulse"></span>
        <span class="font-label-sm text-on-surface-variant">Live • updated <span id="liveTime">—</span></span>
    </div>
</div>

<!-- KPI cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
    <div class="bg-surface-container-lowest p-space-lg rounded-DEFAULT shadow-[0_4px_16px_rgba(0,0,0,0.06)] flex flex-col gap-2 hover:translate-y-[-2px] transition-all">
        <div class="flex items-center gap-2 text-primary"><span class="material-symbols-outlined text-[20px]">payments</span><span class="font-label-sm font-semibold uppercase tracking-wider">Revenue (Month)</span></div>
        <h2 class="font-headline-md font-bold text-on-surface">Rp <?= number_format($total_sales, 0, ',', '.') ?></h2>
    </div>
    <div class="bg-surface-container-lowest p-space-lg rounded-DEFAULT shadow-[0_4px_16px_rgba(0,0,0,0.06)] flex flex-col gap-2 hover:translate-y-[-2px] transition-all">
        <div class="flex items-center gap-2 text-[#4E9F3D]"><span class="material-symbols-outlined text-[20px]">shopping_cart</span><span class="font-label-sm font-semibold uppercase tracking-wider">Items Sold</span></div>
        <h2 class="font-headline-md font-bold text-on-surface"><?= $total_items ?> pcs</h2>
    </div>
    <div class="bg-surface-container-lowest p-space-lg rounded-DEFAULT shadow-[0_4px_16px_rgba(0,0,0,0.06)] flex flex-col gap-2 hover:translate-y-[-2px] transition-all">
        <div class="flex items-center gap-2 text-secondary"><span class="material-symbols-outlined text-[20px]">receipt_long</span><span class="font-label-sm font-semibold uppercase tracking-wider">Total Orders</span></div>
        <h2 class="font-headline-md font-bold text-on-surface" id="kpiOrders">—</h2>
    </div>
    <div class="bg-surface-container-lowest p-space-lg rounded-DEFAULT shadow-[0_4px_16px_rgba(0,0,0,0.06)] flex flex-col gap-2 hover:translate-y-[-2px] transition-all">
        <div class="flex items-center gap-2 text-[#C07D30]"><span class="material-symbols-outlined text-[20px]">schedule</span><span class="font-label-sm font-semibold uppercase tracking-wider">Pending Now</span></div>
        <h2 class="font-headline-md font-bold text-on-surface" id="kpiPending">—</h2>
    </div>
</div>

<!-- Status counters + chart -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md">
    <!-- Live status breakdown -->
    <div class="bg-surface-container-lowest p-space-lg rounded-[20px] shadow-[0_6px_20px_rgba(0,0,0,0.06)] flex flex-col gap-space-md">
        <h3 class="font-headline-sm text-on-surface font-semibold">Order Status (Live)</h3>
        <div class="flex flex-col gap-space-sm">
            <div class="flex items-center justify-between p-3 rounded-xl bg-[#E0A96D]/15"><span class="flex items-center gap-2 font-label-md text-[#C07D30] font-semibold"><span class="material-symbols-outlined text-[18px]">schedule</span>Pending</span><span class="font-headline-sm font-bold text-[#C07D30]" id="stPending">0</span></div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-secondary-container/40"><span class="flex items-center gap-2 font-label-md text-on-secondary-container font-semibold"><span class="material-symbols-outlined text-[18px]">local_shipping</span>On Going</span><span class="font-headline-sm font-bold text-on-secondary-container" id="stOngoing">0</span></div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-[#4E9F3D]/12"><span class="flex items-center gap-2 font-label-md text-[#4E9F3D] font-semibold"><span class="material-symbols-outlined text-[18px]">check_circle</span>Completed</span><span class="font-headline-sm font-bold text-[#4E9F3D]" id="stCompleted">0</span></div>
            <div class="flex items-center justify-between p-3 rounded-xl bg-error-container/50"><span class="flex items-center gap-2 font-label-md text-on-error-container font-semibold"><span class="material-symbols-outlined text-[18px]">undo</span>Returned</span><span class="font-headline-sm font-bold text-on-error-container" id="stRetur">0</span></div>
        </div>
    </div>

    <!-- 7-day sales chart -->
    <div class="lg:col-span-2 bg-surface-container-lowest p-space-lg rounded-[20px] shadow-[0_6px_20px_rgba(0,0,0,0.06)] flex flex-col gap-space-md">
        <div class="flex items-center justify-between">
            <h3 class="font-headline-sm text-on-surface font-semibold">Sales — Last 7 Days</h3>
            <span class="font-label-sm text-outline">Auto-refresh 10s</span>
        </div>
        <div class="relative" style="height:300px;"><canvas id="salesChart"></canvas></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  let chart;
  function fmtIDR(n){ return 'Rp ' + Number(n).toLocaleString('id-ID'); }

  function render(data) {
    document.getElementById('kpiOrders').textContent = data.total_orders;
    document.getElementById('kpiPending').textContent = data.counts.pending;
    document.getElementById('stPending').textContent = data.counts.pending;
    document.getElementById('stOngoing').textContent = data.counts.on_going;
    document.getElementById('stCompleted').textContent = data.counts.completed;
    document.getElementById('stRetur').textContent = data.counts.retur;
    document.getElementById('liveTime').textContent = data.server_time;

    const ctx = document.getElementById('salesChart');
    if (!chart) {
      chart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: data.labels,
          datasets: [{
            label: 'Sales (Rp)',
            data: data.sales,
            borderColor: '#7a582f',
            backgroundColor: 'rgba(196,154,108,0.15)',
            fill: true, tension: 0.35, pointRadius: 4, pointBackgroundColor: '#7a582f'
          }]
        },
        options: {
          responsive: true, maintainAspectRatio: false,
          plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => fmtIDR(c.parsed.y) } } },
          scales: { y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') } } }
        }
      });
    } else {
      chart.data.labels = data.labels;
      chart.data.datasets[0].data = data.sales;
      chart.update();
    }
  }

  function load() {
    fetch('stats.php', { cache: 'no-store' })
      .then(r => r.json())
      .then(d => { if (!d.error) render(d); })
      .catch(() => {});
  }
  load();
  setInterval(load, 10000); // refresh every 10s
})();
</script>
