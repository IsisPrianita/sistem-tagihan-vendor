<?php defined('BASEPATH') OR exit('No direct script access allowed');
class MY_Controller extends CI_Controller {
    protected $user;
    protected function require_role($role) {
        $id = $this->session->userdata('uid');
        $this->user = $id ? $this->db->get_where('users', array('id'=>$id))->row() : NULL;
        if (!$this->user) { redirect('auth'); }
        if ($this->user->role !== $role) { show_error('Akses ditolak', 403); }
    }
    protected function render($view, $data = array()) {
        $data['user'] = $this->user;
        $this->load->view('header', $data);
        $this->load->view($view, $data);
        echo '</main></body></html>';
    }
    protected function items($id) {
        return $this->db->order_by('id')->get_where('invoice_items', array('invoice_id'=>$id))->result();
    }
    protected function send_file($inv) {
        $path = $this->config->item('upload_dir').$inv->file_stored;
        if (!$inv->file_stored || !is_file($path)) { show_404(); }
        $this->load->helper('download');
        force_download($inv->file_name, file_get_contents($path));
    }
}
