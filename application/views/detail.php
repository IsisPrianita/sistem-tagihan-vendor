<?php $base = $user->role === 'admin' ? 'admin' : 'invoices'; ?>
<h2>Tagihan <?= html_escape($inv->number) ?></h2>
<p>Vendor: <b><?= html_escape($vendor->vendor_name) ?></b> (<?= html_escape($vendor->vendor_code) ?>)<br><?= html_escape($vendor->address) ?><br>Tanggal: <?= $inv->invoice_date ?></p>
<table><tr><th>Item</th><th>Nilai</th></tr><?php foreach ($items as $t): ?><tr><td><?= html_escape($t->description) ?></td><td>Rp <?= number_format($t->amount,2,',','.') ?></td></tr><?php endforeach ?>
<tr><th>Total</th><th>Rp <?= number_format($inv->total,2,',','.') ?></th></tr></table>
<p>Lampiran: <a href="<?= site_url($base.'/file/'.$inv->id) ?>"><?= html_escape($inv->file_name) ?></a></p>
<?php if ($inv->status === 'draft'): ?>
<p>Periksa kembali data di atas. Setelah dikonfirmasi, tagihan tidak bisa diubah.</p>
<a class="btn" href="<?= site_url('invoices/form/'.$inv->id) ?>">Ubah</a>
<?= form_open('invoices/confirm/'.$inv->id) ?><p><label><input type="checkbox" required> Data sudah saya periksa</label></p><button>Konfirmasi</button></form>
<?php else: ?><p><b>Dikonfirmasi pada <?= $inv->confirmed_at ?></b></p><?php endif ?>
