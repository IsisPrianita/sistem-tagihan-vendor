<?php
$labels = array_column($rows, 'vendor_name');
$totals = array_map('floatval', array_column($rows, 'total'));
$grand  = array_sum($totals);
?>
<style>
.sub{color:var(--slate);font-size:14px;margin:0 0 12px}
.filter{display:flex;align-items:flex-end;gap:12px;flex-wrap:wrap;margin:16px 0 8px}
.filter label{display:block;font-size:13px;font-weight:600;color:var(--slate)}
.filter input{margin-top:6px;padding:10px 12px}
.chart-box{position:relative;height:340px;margin:16px 0}
.note{color:var(--slate);background:#f4fbfb;border-left:3px solid var(--teal);padding:10px 12px;border-radius:4px;margin:8px 0}
.num{text-align:right}
</style>

<h2>Total Tagihan per Vendor</h2>
<p class="sub">Hanya tagihan yang sudah dikonfirmasi. Pilih rentang tanggal tagihan, lalu klik Tampilkan.</p>

<form class="filter" method="get" action="<?= site_url('admin/report') ?>">
    <div><label for="from">Tanggal awal</label><input type="date" id="from" name="from" value="<?= html_escape($from) ?>"></div>
    <div><label for="to">Tanggal akhir</label><input type="date" id="to" name="to" value="<?= html_escape($to) ?>"></div>
    <button>Tampilkan</button>
</form>

<?php if ($grand == 0): ?>
    <p class="note">Belum ada tagihan terkonfirmasi pada rentang tanggal ini.</p>
<?php endif ?>

<div class="chart-box"><canvas id="chart"></canvas></div>

<table>
    <tr><th>Vendor</th><th class="num">Total tagihan</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= html_escape($r->vendor_name) ?></td><td class="num">Rp <?= number_format($r->total,2,',','.') ?></td></tr>
    <?php endforeach ?>
    <tr><th>Total</th><th class="num">Rp <?= number_format($grand,2,',','.') ?></th></tr>
</table>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels, JSON_HEX_TAG) ?>,
        datasets: [{label: 'Total tagihan (Rp)', data: <?= json_encode($totals) ?>, backgroundColor: '#00a88c', borderRadius: 4, maxBarThickness: 80}]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {y: {beginAtZero: true, ticks: {callback: function (v) { return 'Rp ' + v.toLocaleString('id-ID'); }}}}
    }
});
</script>