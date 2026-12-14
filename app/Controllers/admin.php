<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\PropertyCustodianModel;
use App\Models\StudentModel;

class Admin extends BaseController
{
    public function index()
    {
        return $this->render('dashboard', 'dashboard', 'Dashboard');
    }

    public function students()
    {
        $model = new StudentModel();
        $users = $model->where('gender IS NOT NULL')->findAll();
        return $this->render('users', 'students', 'Students', ['users' => $users]);
    }

    public function staff()
    {
        $model = new PropertyCustodianModel();
        $users = $model->findAll();
        return $this->render('staff', 'staff', 'Staff', ['users' => $users]);
    }

    public function saveStaff()
    {
        $model = new PropertyCustodianModel();
        $id = $this->request->getPost('id');

        $data = [
            'first_name'     => $this->request->getPost('first_name'),
            'middle_name'    => $this->request->getPost('middle_name'),
            'last_name'      => $this->request->getPost('last_name'),
            'contact_number' => $this->request->getPost('contact_number'),
            'email'          => $this->request->getPost('email'),
            'address'        => $this->request->getPost('address'),
            'status'         => $this->request->getPost('status'),
        ];

        $password = $this->request->getPost('password');
        if ($password) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($id) {
            $model->update($id, $data);
        } else {
            if (! $password) {
                $data['password'] = password_hash('Staff123!', PASSWORD_DEFAULT);
            }
            $model->insert($data);
        }

        return redirect()->to('admin/staff')->with('message', 'Staff saved successfully.');
    }

    public function toggleStatus()
    {
        $id = $this->request->getPost('id');
        $table = $this->request->getPost('table');
        $status = $this->request->getPost('status');

        // Verify admin role
        $user = session()->get('user');
        if (! $user || ($user['role'] ?? '') !== 'admin') {
            return $this->response->setStatusCode(403)->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $modelClass = 'App\Models\\' . ucfirst($table) . 'Model';
        if (! class_exists($modelClass)) {
            return $this->response->setStatusCode(404)->json(['success' => false, 'message' => 'Model not found']);
        }

        $model = new $modelClass();

        // Validate table to prevent SQL injection
        $allowedTables = ['student', 'property_custodian'];
        if (! in_array($table, $allowedTables)) {
            return $this->response->setStatusCode(400)->json(['success' => false, 'message' => 'Invalid table']);
        }

        $model->update($id, ['status' => $status]);

        return $this->response->json(['success' => true, 'status' => $status]);
    }

    public function device(string $slug)
    {
        $devices = (new AdminModel())->getDevices();
        if (! isset($devices[$slug])) {
            return redirect()->to('admin');
        }
        return $this->render('device', $slug, $devices[$slug]['name'], ['device' => $devices[$slug]]);
    }

    private function render(string $view, string $active, string $title, array $extra = [])
    {
        $user = session()->get('user');
        if (! $user || ($user['role'] ?? '') !== 'admin') {
            return redirect()->to('/');
        }

        $model = new AdminModel();
        return view('admin/' . $view, $extra + [
            'title'   => $title,
            'active'  => $active,
            'user'    => $user,
            'groups'  => $model->getGroups(),
            'devices' => $model->getDevices(),
            'alerts'  => $model->getAlerts(),
        ]);
    }
}