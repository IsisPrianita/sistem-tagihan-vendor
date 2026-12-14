<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Admin extends MY_Controller {
    public function __construct() { parent::__construct(); $this->require_role('admin'); }
    private function confirmed($id) {
        $inv = $this->db->get_where('invoices', array('id'=>(int)$id, 'status'=>'confirmed'))->row();
        if (!$inv) { show_404(); }
        return $inv;
    }
    public function index() {
        $rows = $this->db->select('i.*, u.vendor_name')->from('invoices i')->join('users u','u.id=i.vendor_id')
            ->where('status','confirmed')->order_by('invoice_date','DESC')->get()->result();
        $this->render('list', array('rows'=>$rows));
    }
    public function view($id) {
        $inv = $this->confirmed($id);
        $vendor = $this->db->get_where('users', array('id'=>$inv->vendor_id))->row();
        $this->render('detail', array('inv'=>$inv, 'items'=>$this->items($inv->id), 'vendor'=>$vendor));
    }
    public function file($id) { $this->send_file($this->confirmed($id)); }
    public function export() {
        $rows = $this->db->select('u.vendor_code, u.vendor_name, u.address, i.number, i.invoice_date, t.description, t.amount, i.total, i.confirmed_at')
            ->from('invoices i')->join('users u','u.id=i.vendor_id')->join('invoice_items t','t.invoice_id=i.id')
            ->where('i.status','confirmed')->order_by('i.invoice_date, i.id, t.id')->get()->result_array();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="tagihan.csv"');
        $out = fopen('php://output','w'); fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, array('Kode Vendor','Nama Vendor','Alamat','Nomor Tagihan','Tanggal','Item','Nilai Item','Total Tagihan','Dikonfirmasi'), ';');
        foreach ($rows as $r) {
            // cegah teks dibaca sebagai rumus oleh Excel
            fputcsv($out, array_map(function($v){ return preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'".$v : $v; }, $r), ';');
        }
        fclose($out);
    }
    public function report() {
        $from = (string)($this->input->get('from') ?: date('Y-01-01'));
        $to = (string)($this->input->get('to') ?: date('Y-12-31'));
        $rows = $this->db->query("SELECT u.vendor_name, COALESCE(SUM(i.total),0) total FROM users u
            LEFT JOIN invoices i ON i.vendor_id=u.id AND i.status='confirmed' AND i.invoice_date BETWEEN ? AND ?
            WHERE u.role='vendor' GROUP BY u.id, u.vendor_name ORDER BY u.vendor_name", array($from,$to))->result();
        $this->render('report', compact('rows','from','to'));
    }
}
