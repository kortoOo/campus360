<?php

namespace App\Controllers;

use App\Models\StaffModel;

/** Staff area: one dashboard plus one working page per task. */
class Staff extends PortalController
{
    protected function portal(): array
    {
        return [
            'label' => 'Staff',
            'base'  => 'staff',
            'nav'   => [
                ['dashboard', '▤',  'Dashboard'],
                ['h' => 'Gate'],
                ['arrivals',  '🔳', 'Arrivals'],
                ['h' => 'Campus services'],
                ['claims',    '💳', 'Item claiming'],
                ['uniforms',  '👕', 'Uniform stock'],
                ['h' => 'Safety'],
                ['safety',    '🔥', 'Alerts & safety'],
            ],
        ];
    }

    public function index()
    {
        $model = new StaffModel();

        return $this->render('staff/dashboard', 'dashboard', 'Dashboard', [
            'stats'  => $model->getStats(),
            'pages'  => $model->getPages(),
            'alerts' => $model->getAlerts(),
        ]);
    }

    public function page(string $slug)
    {
        $pages = (new StaffModel())->getPages();
        if (! isset($pages[$slug])) {
            return redirect()->to('staff');
        }

        return $this->render('portal/page', $slug, $pages[$slug]['title'], ['page' => $pages[$slug]]);
    }
}