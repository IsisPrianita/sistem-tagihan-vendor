
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function index()
    {
        $error = '';

        // Proses ketika form login dikirim
        if ($this->input->method() === 'post') {

            // Ambil username dan password dari form
            $username = trim((string) $this->input->post('username'));
            $password = (string) $this->input->post('password');

            // Cari user berdasarkan username
            $this->db->where('username', $username);
            $u = $this->db->get('users')->row();

            if ($u) {

                $stored_password = (string) $u->password;

                // Periksa apakah password sudah berbentuk hash
                $password_info = password_get_info($stored_password);
                $is_hashed = !empty($password_info['algo']);

                if ($is_hashed) {

                    // Verifikasi password yang sudah di-hash
                    $valid = password_verify(
                        $password,
                        $stored_password
                    );

                } else {

                    // Verifikasi password plaintext lama
                    $valid = hash_equals(
                        $stored_password,
                        $password
                    );
                }

                if ($valid) {

                    // Ubah password plaintext menjadi hash
                    if (!$is_hashed) {

                        $new_hash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $this->db->where('id', $u->id);
                        $this->db->update(
                            'users',
                            array(
                                'password' => $new_hash
                            )
                        );
                    }

                    // Regenerasi session
                    $this->session->sess_regenerate(TRUE);

                    // Simpan ID user ke session
                    $this->session->set_userdata(
                        'uid',
                        $u->id
                    );

                    // Arahkan berdasarkan role
                    if ($u->role === 'admin') {
                        redirect('admin');
                    } else {
                        redirect('invoices');
                    }

                    return;
                }
            }

            // Jika login gagal
            $error = 'Username atau password salah.';
        }

        // Tampilkan halaman login
        $this->render(
            'login',
            array(
                'error' => $error
            )
        );
    }

    // Proses logout
    public function logout()
    {
        $this->session->sess_destroy();

        redirect('auth');
    }
}
