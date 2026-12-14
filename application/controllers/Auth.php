<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function index()
    {
        $error = '';

        if ($this->input->method() === 'post') {
            $username = trim((string) $this->input->post('username'));
            $password = (string) $this->input->post('password');
            $u = $this->db->get_where('users', array('username' => $username))->row();

            if ($u && password_verify($password, $u->password)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('uid', $u->id);
                redirect($u->role === 'admin' ? 'admin' : 'invoices');
            }

            $error = 'Username atau password salah.';
        }

        $this->render('login', array('error' => $error));
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}