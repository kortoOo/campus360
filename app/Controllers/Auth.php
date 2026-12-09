<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    // DEMO staff accounts: email => [password, display name, role, home page]. Replace with a real table later.
    private const DEMO_ACCOUNTS = [
        'admin@campus360.demo'     => ['Admin@123',     'School Administrator', 'admin',     'admin'],
        'custodian@campus360.demo' => ['Custodian@123', 'Property Custodian',   'custodian', 'custodian'],
    ];

    /** Students log in with their email and password. */
    public function login(): ResponseInterface
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return $this->reply(false, 'Enter a valid email and your password.', $this->validator->getErrors());
        }

        $email = trim((string) $this->request->getPost('email'));
        $pass  = (string) $this->request->getPost('password');

        $demo = self::DEMO_ACCOUNTS[strtolower($email)] ?? null;
        if ($demo && hash_equals($demo[0], $pass)) {
            session()->regenerate();
            session()->set('user', ['id' => 0, 'name' => $demo[1], 'email' => $email, 'role' => $demo[2]]);
            return $this->reply(true, 'Welcome, ' . $demo[1] . '.', [], site_url($demo[3]));
        }

        $user = (new UserModel())->where('email', $email)->first();

        // Students and staff can log in (parents are notified by SMS only).
        if (! $user || ! in_array($user['role'], ['student', 'staff'], true) || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return $this->reply(false, 'Email or password is incorrect.');
        }

        $displayName = $user['first_name'] . ' ' . $user['last_name'];

        session()->regenerate();
        session()->set('user', [
            'id'        => $user['id'],
            'name'      => $displayName,
            'email'     => $user['email'],
            'role'      => $user['role'],
            'school_id' => $user['school_id'] ?? null,
        ]);

        return $this->reply(true, 'Welcome back, ' . $user['first_name'] . '.', [], site_url($user['role'] === 'staff' ? 'staff' : 'student'));
    }

    /** Student sign-up. The parent's mobile number is stored for SMS notifications. */
    public function register(): ResponseInterface
    {
        $rules = [
            'first_name'    => 'required|max_length[50]',
            'middle_name'   => 'permit_empty|max_length[50]',
            'last_name'     => 'required|max_length[50]',
            'gender'        => 'required|in_list[Male,Female,Others]',
            'school_id'     => 'required|is_unique[users.school_id]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'parent_mobile' => 'required',
            'password'      => 'required|min_length[8]',
            'confirm'       => 'required|matches[password]',
        ];
        $messages = [
            'gender'    => ['required' => 'Please select your gender.', 'in_list' => 'Please select Male, Female or Others.'],
            'school_id' => ['is_unique' => 'This School ID is already registered. Log in instead.'],
            'email'     => ['is_unique' => 'This email is already registered. Log in instead.'],
            'confirm'   => ['required' => 'Please confirm your password.', 'matches' => 'Passwords do not match.'],
        ];

        $errors = $this->validate($rules, $messages) ? [] : $this->validator->getErrors();

        // Names: letters, spaces, dots, hyphens and apostrophes only
        $first  = $this->cleanName($this->request->getPost('first_name'));
        $middle = $this->cleanName($this->request->getPost('middle_name'));
        $last   = $this->cleanName($this->request->getPost('last_name'));

        foreach (['first_name' => $first, 'middle_name' => $middle, 'last_name' => $last] as $field => $value) {
            if (! isset($errors[$field]) && $value !== '' && ! preg_match("/^[\p{L}.\-' ]+$/u", $value)) {
                $errors[$field] = 'Use letters only.';
            }
        }

        // School ID: exactly 9 digits, e.g. 202600414
        $schoolId = trim((string) $this->request->getPost('school_id'));
        if (! isset($errors['school_id']) && ! preg_match('/^\d{9}$/', $schoolId)) {
            $errors['school_id'] = 'School ID must be 9 digits, e.g. 202600414.';
        }

        $mobile = $this->normalizeMobile((string) $this->request->getPost('parent_mobile'));
        if (! isset($errors['parent_mobile']) && $mobile === null) {
            $errors['parent_mobile'] = 'Enter a valid mobile number, e.g. 09XX XXX XXXX.';
        }

        if ($errors) {
            return $this->reply(false, 'Please fix the highlighted fields.', $errors);
        }

        (new UserModel())->insert([
            'first_name'    => $first,
            'middle_name'   => $middle !== '' ? $middle : null,
            'last_name'     => $last,
            'gender'        => $this->request->getPost('gender'),
            'school_id'     => $schoolId,
            'email'         => trim($this->request->getPost('email')),
            'parent_mobile' => $mobile,
            'role'          => 'student',
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        // TODO (later): when a student scans their QR at the gate, send an SMS to `parent_mobile`.

        return $this->reply(true, 'Account created. You can now log in with your email.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    /** Trims and collapses extra spaces. */
    private function cleanName($raw): string
    {
        return trim(preg_replace('/\s+/', ' ', (string) $raw));
    }

    /** Accepts 09XXXXXXXXX or +639XXXXXXXXX (spaces/dashes allowed); returns 09XXXXXXXXX or null. */
    private function normalizeMobile(string $raw): ?string
    {
        $digits = preg_replace('/[\s\-]/', '', $raw);
        return preg_match('/^(?:\+?63|0)(9\d{9})$/', $digits, $m) ? '0' . $m[1] : null;
    }

    /** JSON helper; also returns the fresh CSRF token for the next request. */
    private function reply(bool $ok, string $message, array $errors = [], ?string $redirect = null): ResponseInterface
    {
        return $this->response->setJSON([
            'success'  => $ok,
            'redirect' => $redirect,
            'message' => $message,
            'errors'  => $errors,
            'csrf'    => csrf_hash(),
        ]);
    }
}