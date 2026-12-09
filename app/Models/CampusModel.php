<?php

namespace App\Models;

/**
 * Landing page content. Static for now; later you can replace each method
 * with a database query without touching the controller or view.
 */
class CampusModel
{
    public function getCampusInfo(): array
    {
        return [
            'name'    => 'Southern de Oro Philippines College',
            'tagline' => 'See and secure the whole campus from one screen.',
            'summary' => 'Campus360 is an Internet of Things system that monitors school facilities and protects the campus, using connected devices at the gate, at the service counters and across the buildings.',
        ];
    }

    public function getDeviceNames(): array
    {
        return [
            'QR-Based Arrival Monitoring',
            'Automated Entrance Barrier',
            'Walkthrough Metal Detector',
            'RFID Transaction Verification & Item Claiming',
            'Fire & Smoke Detector',
            'RFID Smart Uniform Inventory',
        ];
    }

    public function getIntroduction(): array
    {
        return [
            'Schools depend on safe entrances, accurate records and quick responses to emergencies. On most campuses these are handled by hand: guards watch the gate, staff verify and record item claims on paper, uniform stock is counted manually, and parents have no way to know what is happening on campus.',
            'Campus360 replaces that guesswork with live data. Six connected devices monitor arrivals, control the gate, screen entrants, verify student transactions and item claims, detect fire and smoke, and keep track of uniform stock. Their readings go to one web system that administrators, staff and security personnel can all see.',
            'The result is a campus that is safer, keeps more accurate records and responds faster when something goes wrong.',
        ];
    }

    public function getProblems(): array
    {
        return [
            'Parents cannot tell whether their child arrived at school safely, or whether the child left school early.',
            'Entrances depend on guards checking every person by hand.',
            'Student transactions and item claims are verified and recorded manually, so mistakes and double claims can happen.',
            'Uniform stock is counted by hand, so shortages are found only after items run out.',
            'Fires and smoke are noticed only when someone smells or sees them.',
        ];
    }

    public function getHowItWorks(): array
    {
        return [
            ['Sense',   'Devices collect data: QR scans, RFID reads, metal detections and smoke levels.'],
            ['Send',    'Controllers transmit the readings over the campus network.'],
            ['Process', 'The Campus360 server stores the data and checks it against alert rules.'],
            ['Act',     'The dashboard shows live status, the barrier responds, and staff get an alert when needed.'],
        ];
    }

    /** The six IoT devices, grouped. */
    public function getFeatures(): array
    {
        return [
            [
                'name'  => 'Entrance security',
                'class' => 'security',
                'items' => [
                    ['QR-Based Arrival Monitoring', 'Students scan a personal QR code at the gate. Arrival and exit times are recorded automatically, so parents can know their child arrived safely and when they left.'],
                    ['Automated Entrance Barrier', 'The barrier opens for a valid scan and closes behind the person. Security can lock it from the dashboard during an incident.'],
                    ['Walkthrough Metal Detector', 'Everyone entering passes through a detector. Each detection is logged and sent to security as an alert.'],
                ],
            ],
            [
                'name'  => 'Campus services and safety',
                'class' => 'facility',
                'items' => [
                    ['RFID-Based Student Transaction Verification and Item Claiming System', 'Students tap their RFID card to verify who they are before a transaction or claim. Every claim is recorded automatically, so items go to the right student and cannot be claimed twice.'],
                    ['Fire and Smoke Detector', 'Detects smoke early, sounds the alarm and alerts staff with the location of the danger.'],
                    ['RFID-Based Smart Uniform Inventory Monitoring System', 'RFID tags on uniforms keep a live count of stock by item and size. Staff see what is available and are alerted when stock runs low.'],
                ],
            ],
        ];
    }

    public function getSafetyGuides(): array
    {
        return [
            [
                'title' => 'If the fire or smoke alarm sounds',
                'steps' => [
                    'Stay calm and stop what you are doing.',
                    'Leave through the nearest safe exit. Do not go back for belongings.',
                    'Follow your teacher or staff to the assembly area.',
                    'Wait for the headcount. Do not re-enter until security says it is safe.',
                ],
            ],
            [
                'title' => 'At the entrance',
                'steps' => [
                    'Have your QR code ready to scan at the gate.',
                    'Walk through the metal detector one person at a time.',
                    'Place bags and metal items in the tray if asked.',
                    'If the barrier does not open, wait for the guard on duty.',
                ],
            ],
            [
                'title' => 'If you see a security concern',
                'steps' => [
                    'Move away from the situation if it is safe to do so.',
                    'Tell the nearest teacher, staff member or guard right away.',
                    'Follow lockdown or evacuation instructions from the school.',
                ],
            ],
        ];
    }

    /** TODO: replace the placeholders with your school's real numbers. */
    public function getEmergencyContacts(): array
    {
        return [
            ['National Emergency Hotline', '911'],
            ['Fire Department (BFP Station 5)',      '+63 935-380-5117'],
            ['School Security Desk',       '+63 936-335-1820'],
            ['School Clinic',              '(088) 8813 103'],
            ['Campus360 Support',          'campus360@spccdo.edu.ph'],
        ];
    }
}