<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Invoices extends MY_Controller {
    public function __construct() { parent::__construct(); $this->require_role('vendor'); }

    // Semua akses tagihan lewat sini: hanya milik vendor yang login
    private function own($id) {
        $inv = $this->db->get_where('invoices', array('id'=>(int)$id, 'vendor_id'=>$this->user->id))->row();
        if (!$inv) { show_404(); }
        return $inv;
    }
    public function index() {
        $rows = $this->db->order_by('id','DESC')->get_where('invoices', array('vendor_id'=>$this->user->id))->result();
        $this->render('list', array('rows'=>$rows));
    }
    public function view($id) {
        $inv = $this->own($id);
        $this->render('detail', array('inv'=>$inv, 'items'=>$this->items($inv->id), 'vendor'=>$this->user));
    }
    public function form($id = 0) {
        $inv = $id ? $this->own($id) : NULL;
        if ($inv && $inv->status !== 'draft') { show_error('Tagihan sudah dikonfirmasi dan tidak bisa diubah.', 403); }
        $error = '';
        if ($this->input->method() === 'post') {
            $error = $this->save($inv);
        }
        $this->render('form', array('inv'=>$inv, 'items'=>$inv ? $this->items($inv->id) : array(), 'error'=>$error));
    }
    private function save($inv) {
        $number = trim((string)$this->input->post('number'));
        $date = (string)$this->input->post('date');
        $d = DateTime::createFromFormat('Y-m-d', $date);
        if ($number === '' || strlen($number) > 50 || !$d || $d->format('Y-m-d') !== $date) { return 'Nomor dan tanggal tagihan wajib diisi.'; }
        $desc = (array)$this->input->post('desc'); $amount = (array)$this->input->post('amount');
        $items = array(); $total = 0;
        foreach ($desc as $i => $text) {
            $text = trim((string)$text); $a = isset($amount[$i]) ? $amount[$i] : '';
            if ($text === '' && $a === '') { continue; }
            if ($text === '' || !is_numeric($a) || $a <= 0 || $a > 999999999999) { return 'Setiap item harus punya nama dan nilai lebih dari 0.'; }
            $items[] = array('description'=>mb_substr($text,0,200), 'amount'=>round($a,2));
            $total += round($a,2);
        }
        if (!$items) { return 'Minimal satu item.'; }
        $dup = $this->db->where(array('vendor_id'=>$this->user->id, 'number'=>$number, 'id !='=>$inv ? $inv->id : 0))->count_all_results('invoices');
        if ($dup) { return 'Nomor tagihan sudah dipakai.'; }

        $data = array('number'=>$number, 'invoice_date'=>$date, 'total'=>$total);
        if (!empty($_FILES['file']['name'])) {
            $dir = $this->config->item('upload_dir');
            if (!is_dir($dir)) { mkdir($dir, 0750, TRUE); }
            $this->load->library('upload', array('upload_path'=>$dir, 'allowed_types'=>'pdf|jpg|jpeg|png', 'max_size'=>2048, 'encrypt_name'=>TRUE));
            if (!$this->upload->do_upload('file')) { return strip_tags($this->upload->display_errors()); }
            $data['file_stored'] = $this->upload->data('file_name');
            $data['file_name'] = $this->upload->data('client_name');
        } elseif (!$inv) { return 'File lampiran wajib diupload.'; }

        $this->db->trans_start();
        if ($inv) {
            // kunci baris agar tidak bisa diubah bersamaan dengan konfirmasi
            $now = $this->db->query('SELECT status FROM invoices WHERE id=? FOR UPDATE', array($inv->id))->row();
            if ($now->status !== 'draft') { $this->db->trans_complete(); return 'Tagihan sudah dikonfirmasi.'; }
            $this->db->update('invoices', $data, array('id'=>$inv->id)); $id = $inv->id;
            $this->db->delete('invoice_items', array('invoice_id'=>$id));
        } else {
            $this->db->insert('invoices', $data + array('vendor_id'=>$this->user->id)); $id = $this->db->insert_id();
        }
        foreach ($items as $item) { $this->db->insert('invoice_items', $item + array('invoice_id'=>$id)); }
        $this->db->trans_complete();
        if (!$this->db->trans_status()) { return 'Gagal menyimpan.'; }
        if ($inv && isset($data['file_stored'])) { @unlink($this->config->item('upload_dir').$inv->file_stored); }
        redirect('invoices/view/'.$id);
    }
    public function confirm($id) {
        if ($this->input->method() !== 'post') { show_404(); }
        $inv = $this->own($id);
        $this->db->update('invoices', array('status'=>'confirmed', 'confirmed_at'=>date('Y-m-d H:i:s')), array('id'=>$inv->id, 'status'=>'draft'));
        redirect('invoices/view/'.$inv->id);
    }
    public function file($id) { $this->send_file($this->own($id)); }
}
