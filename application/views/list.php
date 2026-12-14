<?php $admin = $user->role === 'admin'; ?>
<style>
.head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:8px}
.head h2{margin:0}
.sub{color:var(--slate);font-size:14px;margin:0 0 12px}
.num{text-align:right;white-space:nowrap}
.badge{display:inline-block;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:600}
.badge.draft{background:#fff4d6;color:#8a6100}
.badge.ok{background:#ddf5ef;color:#007a66}
.empty{text-align:center;color:var(--slate);padding:36px 12px}
.tbl-wrap{overflow-x:auto}
</style>

<div class="head">
    <h2><?= $admin ? 'Tagihan Terkonfirmasi' : 'Tagihan Saya' ?></h2>
    <a class="btn" href="<?= site_url($admin ? 'admin/export' : 'invoices/form') ?>"><?= $admin ? 'Export Excel (CSV)' : '+ Buat Tagihan' ?></a>
</div>
<p class="sub"><?= $admin ? 'Hanya tagihan yang sudah dikonfirmasi vendor yang tampil di sini.' : 'Tagihan berstatus Draft masih bisa diubah. Setelah dikonfirmasi, tagihan terkunci.' ?></p>

<div class="tbl-wrap">
<table>
    <tr>
        <th>Nomor</th><th>Tanggal</th>
        <?= $admin ? '<th>Vendor</th>' : '<th>Status</th>' ?>
        <th class="num">Total</th><th></th>
    </tr>
    <?php foreach ($rows as $r): ?>
    <tr>
        <td><?= html_escape($r->number) ?></td>
        <td><?= $r->invoice_date ?></td>
        <?php if ($admin): ?>
            <td><?= html_escape($r->vendor_name) ?></td>
        <?php else: ?>
            <td><span class="badge <?= $r->status === 'draft' ? 'draft' : 'ok' ?>"><?= $r->status === 'draft' ? 'Draft' : 'Terkonfirmasi' ?></span></td>
        <?php endif ?>
        <td class="num">Rp <?= number_format($r->total,2,',','.') ?></td>
        <td class="num"><a href="<?= site_url(($admin ? 'admin' : 'invoices').'/view/'.$r->id) ?>">Detail</a></td>
    </tr>
    <?php endforeach ?>
    <?php if (!$rows): ?>
    <tr><td colspan="5" class="empty"><?= $admin ? 'Belum ada tagihan yang dikonfirmasi vendor.' : 'Belum ada tagihan. Klik "+ Buat Tagihan" untuk mulai.' ?></td></tr>
    <?php endif ?>
</table>
</div>