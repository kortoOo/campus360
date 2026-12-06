<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Campus 360 | IoT-Based School Facility, Safety, and Security Management System',
            'devices' => [
                ['bi-qr-code-scan', 'QR Code-Based Student Arrival Time Monitoring System', 'Students scan their assigned QR codes to record their arrival times.'],
                ['bi-shield-exclamation', 'Metal Detector System', 'Detects possible metal objects carried by individuals entering the school.'],
                ['bi-sign-stop', 'Automated Barrier System', 'Controls and manages access at the school entrance.'],
                ['bi-lightning-charge', 'Smart Energy Conservation System', 'Monitors and controls electricity consumption within the school.'],
                ['bi-fire', 'Smart Fire and Smoke Detector', 'Detects possible fire and smoke hazards and provides early warning alerts.'],
                ['bi-lightbulb', 'Smart School Light System', 'Automatically controls school lighting based on surrounding brightness and movement.'],
            ],
            'features' => [
                ['bi-person-check', 'Student Arrival Monitoring'],
                ['bi-door-closed', 'Improved Entrance Security'],
                ['bi-key', 'Automated Access Control'],
                ['bi-plug', 'Energy Consumption Monitoring'],
                ['bi-fire', 'Early Fire and Smoke Detection'],
                ['bi-brightness-high', 'Automated School Lighting'],
                ['bi-hdd-network', 'Centralized Device Monitoring'],
                ['bi-activity', 'Real-Time Device Status Updates'],
            ],
            'benefits' => [
                'Improved school safety and security.',
                'More efficient school facility management.',
                'Better monitoring of connected IoT devices.',
                'Early warning for possible emergencies.',
                'Reduced unnecessary electricity consumption.',
            ],
        ];

        return view('landing_page', $data);
    }
}