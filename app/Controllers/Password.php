<?php

namespace App\Controllers;

use App\Models\UserModel;

class Password extends BaseController
{
    public function forgot()
    {
        return view('auth/forgot', ['title' => "Lupa Password - EL's Store"]);
    }

    public function sendLink()
    {
        if (! $this->validate(['email' => 'required|valid_email'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->where('email', trim($this->request->getPost('email')))->first();

        // Pesan selalu sama, supaya orang lain tidak bisa menebak email mana yang terdaftar
        $redirect = redirect()->to('forgot-password')->with(
            'success',
            'Jika email terdaftar, link reset password sudah dikirim. Cek inbox atau folder spam. Link berlaku 1 jam.'
        );

        if (! $user) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $db->table('password_resets')->where('email', $user['email'])->delete();

        $token = bin2hex(random_bytes(32));
        $db->table('password_resets')->insert([
            'email'      => $user['email'],
            'token_hash' => hash('sha256', $token), // yang disimpan hanya hash-nya
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $link = base_url('reset-password/' . $token);

        $mail = \Config\Services::email();
        $mail->setTo($user['email']);
        $mail->setSubject("Reset Password - EL's Store");
        $mail->setMessage(view('emails/reset_password', ['name' => $user['name'], 'link' => $link]));

        if (! $mail->send(false)) {
            log_message('error', 'Gagal kirim email reset: ' . $mail->printDebugger(['headers']));

            // Hanya saat pengembangan: tampilkan link langsung jika SMTP belum diatur
            if (ENVIRONMENT === 'development') {
                $redirect = $redirect->with('dev_link', $link);
            }
        }

        return $redirect;
    }

    private function findValidReset(string $token): ?array
    {
        return \Config\Database::connect()->table('password_resets')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRowArray();
    }

    public function reset($token)
    {
        if (! $this->findValidReset($token)) {
            return redirect()->to('forgot-password')->with('errors', ['Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.']);
        }

        return view('auth/reset', ['title' => "Reset Password - EL's Store", 'token' => $token]);
    }

    public function attemptReset()
    {
        $rules = [
            'token'            => 'required',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = ['password_confirm' => ['matches' => 'Konfirmasi password tidak sama.']];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $token = (string) $this->request->getPost('token');
        $reset = $this->findValidReset($token);

        if (! $reset) {
            return redirect()->to('forgot-password')->with('errors', ['Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.']);
        }

        $users = new UserModel();
        $user  = $users->where('email', $reset['email'])->first();

        if ($user) {
            $users->update($user['id'], ['password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)]);
        }

        \Config\Database::connect()->table('password_resets')->where('email', $reset['email'])->delete();

        return redirect()->to('login')->with('success', 'Password berhasil diubah. Silakan Sign In dengan password baru.');
    }
}