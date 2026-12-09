<?php

namespace App\Controllers;

use App\Models\AdminModel;

/** School Administrator area: one dashboard plus one page per IoT device. */
class Admin extends BaseController
{
    public function index()
    {
        return $this->render('dashboard', 'dashboard', 'Dashboard');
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
            return redirect()->to('/'); // only the administrator may enter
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