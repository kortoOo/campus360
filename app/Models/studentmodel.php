<?php

namespace App\Models;

use CodeIgniter\Model;

/** Student model mapped to the new three-table schema with portal presentation methods. */
class StudentModel extends Model
{
    protected $table      = 'student';
    protected $primaryKey = 'student_id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'school_id',
        'first_name',
        'middle_name',
        'last_name',
        'course',
        'year_level',
        'gender',
        'address',
        'parents_contact',
        'email',
        'password',
    ];

    public function getToday(): array
    {
        return ['Scans today', '0', 'Entries', '0', 'Parent SMS', '0'];
    }

    public function getStats(): array
    {
        return [
            ['Total scans', '0', 'good'],
            ['On campus', 'No', 'good'],
            ['Parent SMS alerts', '0', 'good'],
            ['Claims ready', '0', 'good'],
        ];
    }

    public function getCampusNotice(): array
    {
        return ['Campus system normal. All gates operational.', 'good'];
    }

    public function getArrivalsTable(int $limit = 5): array
    {
        return [
            'title' => 'Recent scans',
            'cols'  => ['Time', 'Event', 'Gate', 'Parent SMS'],
            'rows'  => [],
        ];
    }

    public function getClaimsTable(int $limit = 3): array
    {
        return [
            'title' => 'My recent item claims',
            'cols'  => ['Time', 'Item', 'Status'],
            'rows'  => [],
        ];
    }

    public function getHistoryPage(): array
    {
        return [
            'title' => 'Arrival history',
            'blurb' => 'All your gate entry and exit scans.',
            'table' => ['title' => 'Scans', 'cols' => ['Date & time', 'Event', 'Gate', 'SMS status'], 'rows' => []],
        ];
    }

    public function getClaimsPage(): array
    {
        return [
            'title' => 'My claims',
            'blurb' => 'Items claimed using your RFID card.',
            'table' => ['title' => 'Claims', 'cols' => ['Date & time', 'Item', 'Claim status'], 'rows' => []],
        ];
    }
}
