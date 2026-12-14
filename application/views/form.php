
<?php
$post = $this->input->post();
$list = array();

if ($post) {
    foreach ((array) $this->input->post('desc') as $i => $d) {
        $list[] = array(
            $d,
            $post['amount'][$i] ?? ''
        );
    }
} else {
    foreach ($items as $t) {
        $list[] = array(
            $t->description,
            $t->amount
        );
    }
}

if (!$list) {
    $list[] = array('', '');
}

$invoice_number = $post['number'] ?? ($inv->number ?? '');
$invoice_date = $post['date'] ?? ($inv->invoice_date ?? date('Y-m-d'));
?>

<style>
/* MAIN CONTAINER */
.invoice-form {
    max-width: 1000px;
    margin: 0 auto;
    padding: 10px 0 40px;
    font-family: inherit;
}

/* HEADING */
.invoice-heading {
    margin-bottom: 25px;
}

.invoice-heading h2 {
    color: #087f80;
    font-size: 27px;
    font-weight: 700;
    margin: 0 0 7px;
}

.invoice-heading p {
    color: #718096;
    font-size: 14px;
    margin: 0;
}

/* MAIN CARD */
.invoice-card {
    background: #ffffff;
    border: 1px solid #e5eeee;
    border-radius: 14px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0, 80, 80, 0.05);
}

/* SECTION */
.form-section {
    margin-bottom: 32px;
}

.section-heading {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 20px;
}

.section-number {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e6f6f3;
    color: #009e83;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
}

.section-heading h3 {
    color: #263b3b;
    font-size: 17px;
    font-weight: 700;
    margin: 0;
}

/* FORM GRID */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.form-group {
    margin-bottom: 10px;
}

.form-group label {
    display: block;
    color: #405454;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.required {
    color: #e05252;
}

.form-control-custom {
    display: block;
    width: 100%;
    height: 48px;
    padding: 10px 14px;
    border: 1px solid #dce5e5;
    border-radius: 9px;
    background: #ffffff;
    color: #263b3b;
    font-size: 14px;
    box-sizing: border-box;
    transition: all 0.2s ease;
}

.form-control-custom:focus {
    outline: none;
    border-color: #009e83;
    box-shadow: 0 0 0 3px rgba(0, 158, 131, 0.10);
}

/* ITEM LIST */
.item-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.item-row {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 230px 42px;
    gap: 12px;
    align-items: center;
    padding: 15px;
    background: #f8fbfa;
    border: 1px solid #e8eeee;
    border-radius: 10px;
}

.item-row input {
    width: 100%;
    height: 46px;
    padding: 10px 13px;
    border: 1px solid #dce5e5;
    border-radius: 8px;
    box-sizing: border-box;
    font-size: 14px;
    background: #ffffff;
    color: #263b3b;
    transition: all 0.2s ease;
}

.item-row input:focus {
    outline: none;
    border-color: #009e83;
    box-shadow: 0 0 0 3px rgba(0, 158, 131, 0.08);
}

/* REMOVE BUTTON */
.remove-item {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #f1d5d5;
    border-radius: 8px;
    background: #ffffff;
    color: #dc5555;
    font-size: 20px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.remove-item:hover {
    background: #fff1f1;
    border-color: #dc5555;
    color: #c03939;
}

/* INLINE ERROR */
.item-error {
    display: none;
    align-items: center;
    gap: 9px;
    margin-top: 12px;
    padding: 12px 15px;
    border: 1px solid #f5d0d0;
    border-radius: 8px;
    background: #fff5f5;
    color: #c04444;
    font-size: 13px;
}

.item-error.show {
    display: flex;
}

.item-error-icon {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #fce3e3;
    font-weight: 700;
    font-size: 13px;
    flex-shrink: 0;
}

/* ADD ITEM BUTTON */
.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 15px;
    padding: 11px 18px;
    border: 1px solid #009e83;
    border-radius: 8px;
    background: #ffffff;
    color: #009e83;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-add:hover {
    background: #e9f8f5;
    border-color: #087f70;
    color: #087f70;
}

.btn-add span {
    font-size: 19px;
    line-height: 1;
}

/* UPLOAD AREA */
.upload-area {
    padding: 28px 20px;
    border: 1.5px dashed #b8d9d3;
    border-radius: 10px;
    background: #f7fbfa;
    text-align: center;
    transition: all 0.2s ease;
}

.upload-area:hover {
    border-color: #009e83;
    background: #f0faf7;
}

.upload-icon {
    font-size: 30px;
    color: #009e83;
    margin-bottom: 8px;
}

.upload-area strong {
    display: block;
    color: #334b4b;
    font-size: 14px;
}

.upload-area p {
    color: #718096;
    font-size: 13px;
    margin: 8px 0 15px;
}

.upload-area input[type=file] {
    max-width: 100%;
    font-size: 13px;
}

/* ERROR MESSAGE */
.form-error {
    padding: 12px 15px;
    margin-bottom: 22px;
    border-left: 4px solid #dc3545;
    border-radius: 7px;
    background: #fff0f0;
    color: #b02a37;
    font-size: 14px;
}

/* FOOTER */
.form-footer {
    display: flex;
    justify-content: flex-end;
    padding-top: 24px;
    margin-top: 10px;
    border-top: 1px solid #edf0f0;
}

/* SUBMIT BUTTON */
.btn-submit {
    min-width: 220px;
    height: 49px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 0 24px;
    border: none;
    border-radius: 9px;
    background: #009e83;
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(0, 158, 131, 0.15);
    transition: all 0.2s ease;
}

.btn-submit:hover {
    background: #087f70;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(0, 158, 131, 0.22);
}

.btn-submit:active {
    transform: translateY(0);
}

.btn-submit span {
    font-size: 18px;
    font-weight: 400;
}

/* RESPONSIVE */
@media (max-width: 650px) {
    .invoice-card {
        padding: 20px 15px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 5px;
    }

    .item-row {
        grid-template-columns: minmax(0, 1fr) 38px;
        gap: 10px;
    }

    .item-row input:first-child {
        grid-column: 1 / -1;
    }

    .item-row input:nth-child(2) {
        grid-column: 1;
    }

    .remove-item {
        grid-column: 2;
        grid-row: 2;
    }

    .form-footer {
        justify-content: stretch;
    }

    .btn-submit {
        width: 100%;
    }
}
</style>


<div class="invoice-form">

    <div class="invoice-heading">
        <h2><?= $inv ? 'Ubah Tagihan' : 'Buat Tagihan' ?></h2>
        <p>Lengkapi informasi tagihan dan lampirkan dokumen pendukung Anda.</p>
    </div>

    <div class="invoice-card">

        <?php if (!empty($error)): ?>
            <div class="form-error">
                <?= html_escape($error) ?>
            </div>
        <?php endif; ?>

        <?= form_open_multipart('invoices/form/'.($inv ? $inv->id : '')) ?>

        <!-- SECTION 01 -->
        <div class="form-section">

            <div class="section-heading">
                <div class="section-number">01</div>
                <h3>Informasi Tagihan</h3>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label>
                        Nomor Tagihan <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="number"
                        class="form-control-custom"
                        placeholder="Contoh: INV-2026-001"
                        maxlength="50"
                        required
                        value="<?= html_escape($invoice_number) ?>"
                    >
                </div>

                <div class="form-group">
                    <label>
                        Tanggal Tagihan <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        name="date"
                        class="form-control-custom"
                        required
                        value="<?= html_escape($invoice_date) ?>"
                    >
                </div>

            </div>
        </div>


        <!-- SECTION 02 -->
        <div class="form-section">

            <div class="section-heading">
                <div class="section-number">02</div>
                <h3>Rincian Tagihan</h3>
            </div>

            <div id="items" class="item-list">

                <?php foreach ($list as $row): ?>

                    <div class="item-row">

                        <input
                            type="text"
                            name="desc[]"
                            placeholder="Nama item atau deskripsi pekerjaan"
                            value="<?= html_escape($row[0]) ?>"
                        >

                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            name="amount[]"
                            placeholder="Nilai (Rp)"
                            value="<?= html_escape($row[1]) ?>"
                        >

                        <button
                            type="button"
                            class="remove-item"
                            onclick="removeItem(this)"
                            title="Hapus item"
                        >
                            &minus;
                        </button>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- INLINE NOTIFICATION -->
            <div id="itemError" class="item-error">
                <span class="item-error-icon">!</span>
                <span>Minimal harus ada satu item tagihan.</span>
            </div>

            <button
                type="button"
                class="btn-add"
                onclick="addItem()"
            >
                <span>+</span> Tambah Item
            </button>

        </div>


        <!-- SECTION 03 -->
        <div class="form-section">

            <div class="section-heading">
                <div class="section-number">03</div>
                <h3>Dokumen Pendukung</h3>
            </div>

            <div class="upload-area">

                <div class="upload-icon">⇧</div>

                <strong>Upload Lampiran Tagihan</strong>

                <p>
                    Format PDF, JPG, atau PNG.
                    Maksimal ukuran file 2 MB.
                </p>

                <input
                    type="file"
                    name="file"
                    accept=".pdf,.jpg,.jpeg,.png"
                    <?= $inv ? '' : 'required' ?>
                >

            </div>

        </div>


        <!-- FOOTER BUTTON -->
        <div class="form-footer">

            <button type="submit" class="btn-submit">
                Simpan &amp; Periksa
                <span>→</span>
            </button>

        </div>

        </form>

    </div>

</div>


<script>
function addItem() {

    var box = document.getElementById('items');

    var row = box.firstElementChild.cloneNode(true);

    row.querySelectorAll('input').forEach(function(input) {
        input.value = '';
    });

    box.appendChild(row);

    hideItemError();
}


function removeItem(button) {

    var box = document.getElementById('items');

    if (box.children.length > 1) {

        button.closest('.item-row').remove();

        hideItemError();

    } else {

        showItemError();

    }
}


function showItemError() {

    document.getElementById('itemError').classList.add('show');

}


function hideItemError() {

    document.getElementById('itemError').classList.remove('show');

}
</script>
