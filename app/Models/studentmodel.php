<?php

namespace App\Models;

/** Demo data for the student pages. Later, replace with queries filtered by the logged-in School ID. */
class StudentModel
{
    /** [status text, tone, detail] */
    public function getToday(): array
    {
        return ['Arrived', 'good', 'Scanned in at 07:12 AM. Your parent was notified by SMS.'];
    }

    public function getStats(): array
    {
        return [
            ['Today', 'Arrived'],
            ['Arrival time', '07:12 AM'],
            ['Days present (Dec)', '7 / 7'],
            ['Pending claims', '1'],
        ];
    }

    /** [message, tone] */
    public function getCampusNotice(): array
    {
        return ['Campus is operating normally. No active alerts.', 'good'];
    }

    public function getArrivalsTable(?int $limit = null): array
    {
        $rows = [
            ['Dec 9',  '07:12 AM', 'Arrived', 'Sent'],
            ['Dec 8',  '04:30 PM', 'Exited',  'Sent'],
            ['Dec 8',  '07:08 AM', 'Arrived', 'Sent'],
            ['Dec 7',  '04:28 PM', 'Exited',  'Sent'],
            ['Dec 7',  '07:15 AM', 'Arrived', 'Sent'],
            ['Dec 4',  '04:31 PM', 'Exited',  'Sent'],
            ['Dec 4',  '07:10 AM', 'Arrived', 'Failed'],
            ['Dec 3',  '04:29 PM', 'Exited',  'Sent'],
        ];

        return [
            'title' => 'Recent scans',
            'cols'  => ['Date', 'Time', 'Event', 'Parent SMS'],
            'rows'  => $limit ? array_slice($rows, 0, $limit) : $rows,
        ];
    }

    public function getClaimsTable(?int $limit = null): array
    {
        $rows = [
            ['Dec 9', 'School handbook', 'Pending'],
            ['Dec 9', 'Polo shirt (M)',  'Claimed'],
            ['Dec 3', 'PE uniform (M)',  'Claimed'],
            ['Dec 1', 'Skirt (M)',       'Denied'],
        ];

        return [
            'title' => 'Item claims',
            'cols'  => ['Date', 'Item', 'Status'],
            'rows'  => $limit ? array_slice($rows, 0, $limit) : $rows,
        ];
    }

    public function getHistoryPage(): array
    {
        return [
            'blurb' => 'Every time you scan your QR code at the gate, it is recorded here and your parent gets an SMS.',
            'stats' => [['Days present', '7'], ['Days absent', '0'], ['Average arrival', '07:11 AM'], ['Failed SMS', '1']],
            'tables' => [$this->getArrivalsTable()],
        ];
    }

    public function getClaimsPage(): array
    {
        return [
            'blurb' => 'Uniforms and items you claimed with your RFID card. Each item can only be claimed once.',
            'stats' => [['Claimed', '2'], ['Pending', '1'], ['Denied', '1']],
            'tables' => [$this->getClaimsTable()],
            'note'   => 'A denied claim means the item was out of stock or already claimed. Ask the staff counter for help.',
        ];
    }
}