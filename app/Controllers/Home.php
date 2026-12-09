<?php

namespace App\Controllers;

use App\Models\CampusModel;

class Home extends BaseController
{
    public function index()
    {
        $campus = new CampusModel();

        $data = [
            'title'    => 'Campus360',
            'campus'   => $campus->getCampusInfo(),
            'devices'  => $campus->getDeviceNames(),
            'intro'    => $campus->getIntroduction(),
            'problems' => $campus->getProblems(),
            'steps'    => $campus->getHowItWorks(),
            'features' => $campus->getFeatures(),
            'guides'   => $campus->getSafetyGuides(),
            'contacts' => $campus->getEmergencyContacts(),
            'user'     => session()->get('user'), // null when logged out
        ];

        return view('landing/index', $data);
    }
}