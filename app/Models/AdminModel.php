<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table         = 'admin';
    protected $primaryKey    = 'admin_id';
    protected $returnType    = 'array';
    protected $allowedFields = ['full_name', 'email', 'password', 'created_at'];

    // Keep the device management logic for the UI
    public function getGroups(): array
    {
        return ['security' => 'Entrance security', 'facility' => 'Campus services & safety'];
    }

    public function getDevices(): array
    {
        return [
            'qr-arrival' => [
                'name' => 'QR-Based Arrival Monitoring', 'short' => 'QR Arrival', 'icon' => '🔳', 'group' => 'security',
                'status' => ['Online', 'good'],
                'blurb' => 'Student arrival and exit scans at the gate, and the SMS sent to each parent.',
                'stats' => [['Scans today', '0'], ['Students on campus', '0'], ['Parent SMS sent', '0'], ['Failed SMS', '0']],
                'controls' => [['Send test SMS', 'Test SMS sent.'], ['Export today’s log', 'Arrival log exported.']],
                'table' => ['title' => 'Recent scans', 'cols' => ['Time', 'Student', 'School ID', 'Event', 'Parent SMS'], 'rows' => []],
            ],
            'entrance-barrier' => [
                'name' => 'Automated Entrance Barrier', 'short' => 'Entrance Barrier', 'icon' => '🚧', 'group' => 'security',
                'status' => ['Auto mode', 'good'],
                'blurb' => 'Opens for a valid scan and closes behind the person. Lock it during an incident.',
                'stats' => [['Entries today', '0'], ['Denied scans', '0'], ['Manual overrides', '0'], ['Last opened', '-']],
                'controls' => [
                    ['Lock barrier', 'Barrier locked.', 'danger', 'Locked', 'bad'],
                    ['Return to auto mode', 'Barrier is back in auto mode.', '', 'Auto mode', 'good'],
                    ['Open once', 'Barrier opened once.'],
                ],
                'table' => ['title' => 'Barrier log', 'cols' => ['Time', 'Event', 'Triggered by', 'Result'], 'rows' => []],
            ],
            'metal-detector' => [
                'name' => 'Walkthrough Metal Detector', 'short' => 'Metal Detector', 'icon' => '🛡️', 'group' => 'security',
                'status' => ['Online', 'good'],
                'blurb' => 'Every detection is logged and sent to security as an alert.',
                'stats' => [['Screened today', '0'], ['Detections', '0'], ['Sensitivity', 'Medium'], ['Last detection', '-']],
                'controls' => [['Sensitivity: Low', 'Sensitivity set to Low.'], ['Sensitivity: Medium', 'Sensitivity set to Medium.'], ['Sensitivity: High', 'Sensitivity set to High.'], ['Run self-test', 'Self-test passed.']],
                'table' => ['title' => 'Detections', 'cols' => ['Time', 'Lane', 'Result', 'Action taken'], 'rows' => []],
            ],
            'rfid-claiming' => [
                'name' => 'RFID-Based Student Transaction Verification and Item Claiming System', 'short' => 'RFID Item Claiming', 'icon' => '💳', 'group' => 'facility',
                'status' => ['Online', 'good'],
                'blurb' => 'Verifies the student by RFID card and records each item claim so nothing is claimed twice.',
                'stats' => [['Claims today', '0'], ['Pending', '0'], ['Denied', '0'], ['Registered cards', '0']],
                'controls' => [['Register new RFID card', 'Ready to register: tap a new card.'], ['Export claims', 'Claims exported.']],
                'table' => ['title' => 'Recent transactions', 'cols' => ['Time', 'Student', 'Item', 'Status'], 'rows' => []],
            ],
            'fire-smoke' => [
                'name' => 'Fire and Smoke Detector', 'short' => 'Fire & Smoke', 'icon' => '🔥', 'group' => 'facility',
                'status' => ['Normal', 'good'],
                'blurb' => 'Smoke sensors across the campus. Test or silence the alarm from here.',
                'stats' => [['Sensors online', '0 / 0'], ['Alarms this month', '0'], ['Highest reading', '0%'], ['Last test', '-']],
                'controls' => [['Run test alarm', 'Test alarm sounded.', 'danger'], ['Silence alarm', 'Alarm silenced.']],
                'table' => ['title' => 'Sensors', 'cols' => ['Sensor', 'Location', 'Smoke level', 'Status'], 'rows' => []],
            ],
            'uniform-inventory' => [
                'name' => 'RFID-Based Smart Uniform Inventory Monitoring System', 'short' => 'Uniform Inventory', 'icon' => '👕', 'group' => 'facility',
                'status' => ['Normal', 'good'],
                'blurb' => 'Live uniform stock from RFID tags, by item and size.',
                'stats' => [['Items tracked', '0'], ['Low stock', '0'], ['Tags read', '0'], ['Last scan', '-']],
                'controls' => [['Run inventory scan', 'Inventory scan started.'], ['Add stock', 'Add stock form.']],
                'table' => ['title' => 'Stock levels', 'cols' => ['Item', 'Size', 'In stock', 'Reorder level', 'Status'], 'rows' => []],
            ],
        ];
    }

    public function getAlerts(): array
    {
        return [];
    }
}