<?php

namespace App\Controllers;

use App\Models\PropertyCustodianModel;
use App\Models\StudentModel;
use CodeIgniter\HTTP\ResponseInterface;

/** Students and staff log in with their email and password from the database. */
class Auth extends BaseController
{
    /** Students and staff log in with their email and password from the database. */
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

        // Determine role and user from which table the user came from
        $role = 'student';

        // Try finding user in student table first
        $studentModel = new StudentModel();
        $user = $studentModel->select('*')->where('email', $email)->first();

        // Also check custodian (property_custodian) table if not found in student table
        if (! $user) {
            $custodianModel = new PropertyCustodianModel();
            $user = $custodianModel->select('*')->where('email', $email)->first();
            if ($user) {
                $role = 'staff';
            }
        }

        // Also check admin table
        if (! $user) {
            $adminModel = new \App\Models\AdminModel();
            // Explicitly selecting all fields to ensure 'email' exists
            $user = $adminModel->select('admin_id, full_name, email, password')->where('email', $email)->first();
            if ($user) {
                $role = 'admin';
                $user['first_name'] = $user['full_name']; // Map to expected key
            }
        }

        if (! $user || ! password_verify($pass, $user['password'])) {
            return $this->reply(false, 'Email or password is incorrect.');
        }

        // Set display name from first and last name
        $displayName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
        if ($displayName === '') {
            $displayName = $role === 'admin' ? 'Administrator' : explode('@', $email)[0];
        }

        session()->regenerate();
        session()->set('user', [
            'id'        => $user['student_id'] ?? ($user['staff_id'] ?? ($user['admin_id'] ?? 0)),
            'name'      => $displayName,
            'email'     => $user['email'],
            'role'      => $role,
            'school_id' => $user['school_id'] ?? null,
        ]);

        $redirect = match ($role) {
            'admin' => 'admin',
            'staff' => 'staff',
            default => 'student',
        };

        $welcomeMsg = $role === 'admin'
            ? 'Welcome Administrator !'
            : 'Welcome back, ' . explode(' ', $displayName)[0] . '.';

        return $this->reply(true, $welcomeMsg, [], site_url($redirect));
    }

    /** Student sign-up. The parent's mobile number is stored for SMS notifications. */
    public function register(): ResponseInterface
    {
        $rules = [
            'first_name'    => 'required|max_length[50]',
            'middle_name'   => 'permit_empty|max_length[50]',
            'last_name'     => 'required|max_length[50]',
            'gender'        => 'required|in_list[Male,Female,Others]',
            'school_id'     => 'required|is_unique[student.school_id]',
            'email'         => 'required|valid_email|is_unique[student.email]',
            'parent_mobile' => 'required',
            'password'      => 'required|min_length[8]',
            'confirm'       => 'required|matches[password]',
            'course'        => 'required',
            'year_level'    => 'required',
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

        $studentModel = new StudentModel();
        $studentModel->insert([
            'school_id'       => $schoolId,
            'first_name'      => $first,
            'middle_name'     => $middle !== '' ? $middle : null,
            'last_name'       => $last,
            'gender'          => $this->request->getPost('gender'),
            'email'           => trim($this->request->getPost('email')),
            'parents_contact' => $mobile,
            'course'          => $this->request->getPost('course'),
            'year_level'      => $this->mapYearLevel($this->request->getPost('year_level')),
            'address'         => $this->request->getPost('address'),
            'password'        => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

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

    private function mapYearLevel(string $yearLevel): int
    {
        $map = [
            'Grade 11' => 11,
            'Grade 12' => 12,
            '1st Year' => 1,
            '2nd Year' => 2,
            '3rd Year' => 3,
            '4th Year' => 4,
        ];

        return $map[$yearLevel] ?? 0;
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