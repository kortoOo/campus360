<?php

namespace App\Controllers;

use App\Models\CampusModel;
use App\Models\StudentModel;

/** Student area: my QR code, my arrivals, my claims, safety guide and profile. */
class Student extends PortalController
{
    protected function portal(): array
    {
        return [
            'label' => 'Student',
            'base'  => 'student',
            'nav'   => [
                ['dashboard', '▤',  'Dashboard'],
                ['h' => 'My records'],
                ['history',   '🕒', 'Arrival history'],
                ['claims',    '📦', 'My claims'],
                ['h' => 'Help'],
                ['safety',    '🛡️', 'Safety guide'],
                ['profile',   '👤', 'My profile'],
            ],
        ];
    }

    public function index()
    {
        $model = new StudentModel();
        $user  = session()->get('user');

        return $this->render('student/dashboard', 'dashboard', 'Dashboard', [
            'schoolId' => $user['school_id'] ?? null,
            'today'    => $model->getToday(),
            'stats'    => $model->getStats(),
            'notice'   => $model->getCampusNotice(),
            'recent'   => $model->getArrivalsTable(5),
            'claims'   => $model->getClaimsTable(3),
        ]);
    }

    public function history()
    {
        return $this->render('portal/page', 'history', 'Arrival history', ['page' => (new StudentModel())->getHistoryPage()]);
    }

    public function claims()
    {
        return $this->render('portal/page', 'claims', 'My claims', ['page' => (new StudentModel())->getClaimsPage()]);
    }

    public function safety()
    {
        $campus = new CampusModel();

        return $this->render('student/safety', 'safety', 'Safety guide', [
            'guides'   => $campus->getSafetyGuides(),
            'contacts' => [
                'title' => 'Emergency contacts',
                'cols'  => ['Contact', 'Number'],
                'rows'  => $campus->getEmergencyContacts(),
            ],
        ]);
    }

    public function profile()
    {
        $user = session()->get('user');
        $model = new StudentModel();
        $row = $model->find($user['student_id'] ?? $user['id']);

        if (! $row) {
            return redirect()->to('student');
        }

        // Show only the first and last digits of the parent's contact number.
        $mobile = (string) ($row['parents_contact'] ?? '');
        if (strlen($mobile) === 11) {
            $mobile = substr($mobile, 0, 4) . ' *** ' . substr($mobile, -4);
        }

        return $this->render('student/profile', 'profile', 'My profile', [
            'profile' => [
                'Full name'      => trim($row['first_name'] . ' ' . ($row['middle_name'] ?? '') . ' ' . $row['last_name']),
                'School ID'      => $row['school_id'] ?? '—',
                'Email'          => $row['email'],
                'Gender'         => $row['gender'] ?? '—',
                'Parent mobile'  => $mobile !== '' ? $mobile : '—',
                'Account'        => 'active',
            ],
        ]);
    }
}