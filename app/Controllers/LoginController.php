<?php
namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MLogin;
use App\Models\MMember;

class LoginController extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        if (empty($email) || empty($password)) {
            return $this->fail("Email dan password harus diisi");
        }

        $model = new MMember();
        $member = $model->where(['email' => $email])->first();

        if (!$member) {
            return $this->fail("Email tidak ditemukan");
        }

        if (!password_verify($password, $member['password'])) {
            return $this->fail("Password tidak valid");
        }

        $login = new MLogin();
        $auth_key = $this->generateRandomString(100);

        $loginData = [
            'member_id' => $member['id'],
            'auth_key' => $auth_key
        ];

        if (!$login->save($loginData)) {
            return $this->fail("Gagal menyimpan data login");
        }

        $data = [
            'token' => $auth_key,
            'user' => [
                'id' => $member['id'],
                'email' => $member['email'],
            ]
        ];

        return $this->respond($data, 200, "Login berhasil");
    }

    private function generateRandomString($length = 100)
    {
        if ($length < 1) {
            $length = 32;
        }
        $karakter = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $panjang_karakter = strlen($karakter);
        $str = '';
        for ($i = 0; $i < $length; $i++) {
            $str .= $karakter[random_int(0, $panjang_karakter - 1)];
        }
        return $str;
    }
}