<?php

namespace App\Models;

/**
 * Demo data for the staff pages. Later, replace with real queries / device readings.
 * Page controls: [label, message shown, style, new status text, new status tone]
 */
class StaffModel
{
    public function getStats(): array
    {
        return [
            ['Students on campus', '791'],
            ['Pending claims', '4'],
            ['Open alerts', (string) count($this->getAlerts())],
            ['Low-stock uniforms', '3'],
        ];
    }

    /** [time, label, message, tone, page slug] */
    public function getAlerts(): array
    {
        return [
            ['10:14 AM', 'Fire & Smoke',    'Sensor S-05 (Science Lab) is above the normal level.', 'warn', 'safety'],
            ['07:41 AM', 'Metal Detector',  'Detection at Lane 1, escalated to security.',          'bad',  'safety'],
            ['07:21 AM', 'QR Arrival',      'Parent SMS failed for School ID 202600455.',           'warn', 'arrivals'],
            ['06:00 AM', 'Uniform Stock',   '3 items are below their reorder level.',               'warn', 'uniforms'],
        ];
    }

    public function getPages(): array
    {
        return [
            'arrivals' => [
                'title'  => 'Arrivals',
                'icon'   => '🔳',
                'status' => ['Online', 'good'],
                'blurb'  => 'Student arrival and exit scans at the gate, and whether the parent SMS went through.',
                'stats'  => [['Scans today', '842'], ['Students on campus', '791'], ['Parent SMS sent', '1,634'], ['Failed SMS', '1']],
                'controls' => [
                    ['Resend failed SMS', 'SMS resent to the parent of 202600455 (demo).'],
                    ['Export today’s log', 'Arrival log exported (demo).'],
                ],
                'tables' => [[
                    'title' => 'Recent scans',
                    'cols'  => ['Time', 'Student', 'School ID', 'Event', 'Parent SMS'],
                    'rows'  => [
                        ['07:12 AM', 'Dela Cruz, Juan', '202600414', 'Arrived', 'Sent'],
                        ['07:15 AM', 'Reyes, Maria',    '202600387', 'Arrived', 'Sent'],
                        ['07:21 AM', 'Santos, Pedro',   '202600455', 'Arrived', 'Failed'],
                        ['11:48 AM', 'Garcia, Ana',     '202600302', 'Exited',  'Sent'],
                        ['12:05 PM', 'Lim, Carlo',      '202600519', 'Arrived', 'Sent'],
                    ],
                ]],
            ],

            'claims' => [
                'title'  => 'Item claiming',
                'icon'   => '💳',
                'status' => ['Online', 'good'],
                'blurb'  => 'Verify the student by RFID card, then approve or deny the claim so nothing is claimed twice.',
                'stats'  => [['Claims today', '57'], ['Pending', '4'], ['Denied', '2'], ['Registered cards', '1,203']],
                'controls' => [
                    ['Approve next claim',     'Claim approved and recorded (demo).', '', '3 pending', 'warn'],
                    ['Deny next claim',        'Claim denied (demo).', 'danger'],
                    ['Register new RFID card', 'Ready to register: tap a new card (demo).'],
                ],
                'tables' => [[
                    'title' => 'Recent transactions',
                    'cols'  => ['Time', 'Student', 'Item', 'Status'],
                    'rows'  => [
                        ['08:30 AM', 'Dela Cruz, Juan', 'Polo shirt (M)',   'Claimed'],
                        ['08:42 AM', 'Reyes, Maria',    'PE uniform (S)',   'Claimed'],
                        ['09:05 AM', 'Santos, Pedro',   'School handbook',  'Pending'],
                        ['09:18 AM', 'Garcia, Ana',     'Polo shirt (S)',   'Denied'],
                    ],
                ]],
            ],

            'uniforms' => [
                'title'  => 'Uniform stock',
                'icon'   => '👕',
                'status' => ['3 low stock', 'warn'],
                'blurb'  => 'Live uniform stock from RFID tags, by item and size.',
                'stats'  => [['Items tracked', '1,240'], ['Low stock', '3'], ['Tags read', '1,240'], ['Last scan', '06:00 AM']],
                'controls' => [
                    ['Run inventory scan', 'Inventory scan started (demo).'],
                    ['Add stock',          'Add stock form would open here (demo).'],
                ],
                'tables' => [[
                    'title' => 'Stock levels',
                    'cols'  => ['Item', 'Size', 'In stock', 'Reorder level', 'Status'],
                    'rows'  => [
                        ['Polo shirt', 'S', '48', '20', 'In stock'],
                        ['Polo shirt', 'M', '35', '20', 'In stock'],
                        ['Polo shirt', 'L', '12', '20', 'Low stock'],
                        ['PE shirt',   'M', '9',  '15', 'Low stock'],
                        ['Skirt',      'M', '6',  '10', 'Low stock'],
                        ['Pants',      'L', '40', '15', 'In stock'],
                    ],
                ]],
            ],

            'safety' => [
                'title'  => 'Alerts & safety',
                'icon'   => '🔥',
                'status' => ['1 warning', 'warn'],
                'blurb'  => 'Smoke sensor readings and metal detector alerts. Staff can acknowledge alerts; the administrator controls the devices.',
                'stats'  => [['Sensors online', '12 / 12'], ['Highest smoke reading', '14%'], ['Detections today', '9'], ['Last test', 'Dec 1']],
                'controls' => [
                    ['Acknowledge alerts', 'All alerts acknowledged (demo).', '', 'All acknowledged', 'good'],
                    ['Call security desk', 'Security desk notified (demo).', 'danger'],
                ],
                'tables' => [
                    [
                        'title' => 'Smoke sensors',
                        'cols'  => ['Sensor', 'Location', 'Smoke level', 'Status'],
                        'rows'  => [
                            ['S-01', 'Main Building, Ground Floor', '2%',  'Normal'],
                            ['S-02', 'Main Building, 2nd Floor',    '3%',  'Normal'],
                            ['S-03', 'Library',                     '2%',  'Normal'],
                            ['S-04', 'Canteen',                     '9%',  'Normal'],
                            ['S-05', 'Science Lab',                 '14%', 'Warning'],
                        ],
                    ],
                    [
                        'title' => 'Metal detections',
                        'cols'  => ['Time', 'Lane', 'Result', 'Action taken'],
                        'rows'  => [
                            ['07:41 AM', 'Lane 1', 'Detected', 'Escalated to security'],
                            ['08:03 AM', 'Lane 2', 'Detected', 'Cleared by guard'],
                            ['08:20 AM', 'Lane 1', 'Detected', 'Cleared by guard'],
                            ['09:10 AM', 'Lane 2', 'Detected', 'Cleared by guard'],
                        ],
                    ],
                ],
            ],
        ];
    }
}