<?php

namespace App\Models;

/** Demo data for the administrator pages. Later, replace with real queries / device readings. */
class AdminModel
{
    public function getGroups(): array
    {
        return ['security' => 'Entrance security', 'facility' => 'Campus services & safety'];
    }

    /** Controls: [label, message shown, style, new status text, new status tone] */
    public function getDevices(): array
    {
        return [
            'qr-arrival' => [
                'name' => 'QR-Based Arrival Monitoring', 'short' => 'QR Arrival', 'icon' => '🔳', 'group' => 'security',
                'status' => ['Online', 'good'],
                'blurb' => 'Student arrival and exit scans at the gate, and the SMS sent to each parent.',
                'stats' => [['Scans today', '842'], ['Students on campus', '791'], ['Parent SMS sent', '1,634'], ['Failed SMS', '1']],
                'controls' => [['Send test SMS', 'Test SMS sent to the demo parent number.'], ['Export today’s log', 'Arrival log exported (demo).']],
                'table' => ['title' => 'Recent scans', 'cols' => ['Time', 'Student', 'School ID', 'Event', 'Parent SMS'], 'rows' => [
                    ['07:12 AM', 'Dela Cruz, Juan', '202600414', 'Arrived', 'Sent'],
                    ['07:15 AM', 'Reyes, Maria', '202600387', 'Arrived', 'Sent'],
                    ['07:21 AM', 'Santos, Pedro', '202600455', 'Arrived', 'Failed'],
                    ['11:48 AM', 'Garcia, Ana', '202600302', 'Exited', 'Sent'],
                    ['12:05 PM', 'Lim, Carlo', '202600519', 'Arrived', 'Sent'],
                ]],
            ],
            'entrance-barrier' => [
                'name' => 'Automated Entrance Barrier', 'short' => 'Entrance Barrier', 'icon' => '🚧', 'group' => 'security',
                'status' => ['Auto mode', 'good'],
                'blurb' => 'Opens for a valid scan and closes behind the person. Lock it during an incident.',
                'stats' => [['Entries today', '842'], ['Denied scans', '6'], ['Manual overrides', '1'], ['Last opened', '12:05 PM']],
                'controls' => [
                    ['Lock barrier', 'Barrier locked. No one can enter (demo).', 'danger', 'Locked', 'bad'],
                    ['Return to auto mode', 'Barrier is back in auto mode (demo).', '', 'Auto mode', 'good'],
                    ['Open once', 'Barrier opened once (demo).'],
                ],
                'table' => ['title' => 'Barrier log', 'cols' => ['Time', 'Event', 'Triggered by', 'Result'], 'rows' => [
                    ['12:05 PM', 'Opened', 'Valid QR scan', 'Closed'],
                    ['09:02 AM', 'Opened once', 'Admin override', 'Closed'],
                    ['08:15 AM', 'Entry refused', 'Unknown QR code', 'Denied'],
                    ['07:12 AM', 'Opened', 'Valid QR scan', 'Closed'],
                ]],
            ],
            'metal-detector' => [
                'name' => 'Walkthrough Metal Detector', 'short' => 'Metal Detector', 'icon' => '🛡️', 'group' => 'security',
                'status' => ['Online', 'good'],
                'blurb' => 'Every detection is logged and sent to security as an alert.',
                'stats' => [['Screened today', '842'], ['Detections', '9'], ['Sensitivity', 'Medium'], ['Last detection', '07:41 AM']],
                'controls' => [['Sensitivity: Low', 'Sensitivity set to Low (demo).'], ['Sensitivity: Medium', 'Sensitivity set to Medium (demo).'], ['Sensitivity: High', 'Sensitivity set to High (demo).'], ['Run self-test', 'Self-test passed (demo).']],
                'table' => ['title' => 'Detections', 'cols' => ['Time', 'Lane', 'Result', 'Action taken'], 'rows' => [
                    ['07:41 AM', 'Lane 1', 'Detected', 'Escalated to security'],
                    ['08:03 AM', 'Lane 2', 'Detected', 'Cleared by guard'],
                    ['08:20 AM', 'Lane 1', 'Detected', 'Cleared by guard'],
                    ['09:10 AM', 'Lane 2', 'Detected', 'Cleared by guard'],
                ]],
            ],
            'rfid-claiming' => [
                'name' => 'RFID-Based Student Transaction Verification and Item Claiming System', 'short' => 'RFID Item Claiming', 'icon' => '💳', 'group' => 'facility',
                'status' => ['Online', 'good'],
                'blurb' => 'Verifies the student by RFID card and records each item claim so nothing is claimed twice.',
                'stats' => [['Claims today', '57'], ['Pending', '4'], ['Denied', '2'], ['Registered cards', '1,203']],
                'controls' => [['Register new RFID card', 'Ready to register: tap a new card (demo).'], ['Export claims', 'Claims exported (demo).']],
                'table' => ['title' => 'Recent transactions', 'cols' => ['Time', 'Student', 'Item', 'Status'], 'rows' => [
                    ['08:30 AM', 'Dela Cruz, Juan', 'Polo shirt (M)', 'Claimed'],
                    ['08:42 AM', 'Reyes, Maria', 'PE uniform (S)', 'Claimed'],
                    ['09:05 AM', 'Santos, Pedro', 'School handbook', 'Pending'],
                    ['09:18 AM', 'Garcia, Ana', 'Polo shirt (S)', 'Denied'],
                ]],
            ],
            'fire-smoke' => [
                'name' => 'Fire and Smoke Detector', 'short' => 'Fire & Smoke', 'icon' => '🔥', 'group' => 'facility',
                'status' => ['1 warning', 'warn'],
                'blurb' => 'Smoke sensors across the campus. Test or silence the alarm from here.',
                'stats' => [['Sensors online', '12 / 12'], ['Alarms this month', '0'], ['Highest reading', '14%'], ['Last test', 'Dec 1']],
                'controls' => [['Run test alarm', 'Test alarm sounded (demo).', 'danger'], ['Silence alarm', 'Alarm silenced (demo).']],
                'table' => ['title' => 'Sensors', 'cols' => ['Sensor', 'Location', 'Smoke level', 'Status'], 'rows' => [
                    ['S-01', 'Main Building, Ground Floor', '2%', 'Normal'],
                    ['S-02', 'Main Building, 2nd Floor', '3%', 'Normal'],
                    ['S-03', 'Library', '2%', 'Normal'],
                    ['S-04', 'Canteen', '9%', 'Normal'],
                    ['S-05', 'Science Lab', '14%', 'Warning'],
                ]],
            ],
            'uniform-inventory' => [
                'name' => 'RFID-Based Smart Uniform Inventory Monitoring System', 'short' => 'Uniform Inventory', 'icon' => '👕', 'group' => 'facility',
                'status' => ['3 low stock', 'warn'],
                'blurb' => 'Live uniform stock from RFID tags, by item and size.',
                'stats' => [['Items tracked', '1,240'], ['Low stock', '3'], ['Tags read', '1,240'], ['Last scan', '06:00 AM']],
                'controls' => [['Run inventory scan', 'Inventory scan started (demo).'], ['Add stock', 'Add stock form would open here (demo).']],
                'table' => ['title' => 'Stock levels', 'cols' => ['Item', 'Size', 'In stock', 'Reorder level', 'Status'], 'rows' => [
                    ['Polo shirt', 'S', '48', '20', 'In stock'],
                    ['Polo shirt', 'M', '35', '20', 'In stock'],
                    ['Polo shirt', 'L', '12', '20', 'Low stock'],
                    ['PE shirt', 'M', '9', '15', 'Low stock'],
                    ['Skirt', 'M', '6', '10', 'Low stock'],
                    ['Pants', 'L', '40', '15', 'In stock'],
                ]],
            ],
        ];
    }

    /** [time, device, message, tone, device slug] */
    public function getAlerts(): array
    {
        return [
            ['10:14 AM', 'Fire & Smoke', 'Sensor S-05 (Science Lab) is above the normal level.', 'warn', 'fire-smoke'],
            ['07:41 AM', 'Metal Detector', 'Detection at Lane 1, escalated to security.', 'bad', 'metal-detector'],
            ['07:21 AM', 'QR Arrival', 'Parent SMS failed for School ID 202600455.', 'warn', 'qr-arrival'],
            ['06:00 AM', 'Uniform Inventory', '3 items are below their reorder level.', 'warn', 'uniform-inventory'],
        ];
    }
}