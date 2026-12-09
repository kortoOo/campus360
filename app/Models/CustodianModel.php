<?php

namespace App\Models;

/**
 * Demo data for the Property Custodian pages.
 * Stock changes are kept in the PHP session so scans show up on every page.
 * Later, replace load()/save() and the methods below with real database queries.
 */
class CustodianModel
{
    private const KEY = 'cust_inv';

    private function load(): array
    {
        return session()->get(self::KEY) ?? ['stock' => [], 'extra' => [], 'moves' => []];
    }

    private function save(array $s): void
    {
        $s['moves'] = array_slice($s['moves'], 0, 30);
        session()->set(self::KEY, $s);
    }

    /** Barcode format used in the demo, e.g. UNI-POLOSHIRT-M. */
    public function makeCode(string $item, string $size): string
    {
        return 'UNI-' . strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $item)) . '-' . strtoupper($size);
    }

    public function status(array $row): string
    {
        return $row[2] === 0 ? 'Out of stock' : ($row[2] < $row[3] ? 'Low stock' : 'In stock');
    }

    /** [item, size, in stock, reorder level, barcode] */
    public function getUniforms(): array
    {
        $base = [
            ['Polo shirt', 'S', 48, 20], ['Polo shirt', 'M', 35, 20], ['Polo shirt', 'L', 12, 20], ['Polo shirt', 'XL', 22, 15],
            ['PE shirt', 'S', 30, 15],   ['PE shirt', 'M', 9, 15],    ['PE shirt', 'L', 18, 15],
            ['Skirt', 'S', 14, 10],      ['Skirt', 'M', 6, 10],
            ['Pants', 'M', 25, 15],      ['Pants', 'L', 40, 15],      ['PE pants', 'M', 0, 10],
        ];
        $rows = array_map(fn($r) => [...$r, $this->makeCode($r[0], $r[1])], $base);

        $s    = $this->load();
        $rows = array_merge($rows, $s['extra']);
        foreach ($rows as &$r) {
            if (isset($s['stock'][$r[4]])) {
                $r[2] = $s['stock'][$r[4]];
            }
        }
        return $rows;
    }

    /** Finds one uniform by its scanned barcode (case-insensitive), or null. */
    public function findUniform(string $code): ?array
    {
        foreach ($this->getUniforms() as $u) {
            if (strcasecmp($u[4], trim($code)) === 0) {
                return $u;
            }
        }
        return null;
    }

    /** Adds (+) or removes (-) stock and logs the movement. Returns the updated row, or null if unknown. */
    public function adjust(string $code, int $delta, string $note): ?array
    {
        $row = $this->findUniform($code);
        if (! $row) {
            return null;
        }
        $s      = $this->load();
        $row[2] = max(0, $row[2] + $delta);
        $s['stock'][$row[4]] = $row[2];
        array_unshift($s['moves'], [date('M j, h:i A'), $row[0] . ' (' . $row[1] . ')', $delta > 0 ? 'Received' : 'Issued', abs($delta), $note]);
        $this->save($s);
        return $row;
    }

    /** Registers a brand-new item (done once, the first time its barcode is scanned). */
    public function register(string $item, string $size, string $code, int $reorder, int $stock): array
    {
        $s   = $this->load();
        $row = [$item, $size, $stock, $reorder, $code];
        $s['extra'][] = $row;
        if ($stock > 0) {
            array_unshift($s['moves'], [date('M j, h:i A'), $item . ' (' . $size . ')', 'Received', $stock, 'New item registered']);
        }
        $this->save($s);
        return $row;
    }

    /** [request no., student, school ID, reason, date, paid (1/0), status] */
    public function getRenewals(): array
    {
        return [
            ['IDR-0412', 'Dela Cruz, Juan', '202600414', 'Lost ID',        'Dec 8', 1, 'Pending'],
            ['IDR-0411', 'Reyes, Maria',    '202600387', 'Damaged ID',     'Dec 8', 1, 'Pending'],
            ['IDR-0409', 'Santos, Pedro',   '202600455', 'Expired ID',     'Dec 7', 0, 'Pending'],
            ['IDR-0405', 'Garcia, Ana',     '202600302', 'Change of info', 'Dec 6', 1, 'Approved'],
            ['IDR-0401', 'Lim, Carlo',      '202600519', 'Lost ID',        'Dec 5', 1, 'Ready for pickup'],
            ['IDR-0398', 'Tan, Bea',        '202600288', 'Damaged ID',     'Dec 4', 1, 'Released'],
        ];
    }

    /** [when, item, movement, qty, note] newest first */
    public function getMovements(): array
    {
        return array_merge($this->load()['moves'], [
            ['Dec 9, 08:30 AM', 'Polo shirt (M)', 'Issued',   1,  'Claimed by 202600414'],
            ['Dec 9, 07:50 AM', 'Polo shirt (L)', 'Received', 24, 'Supplier delivery'],
            ['Dec 8, 02:15 PM', 'PE shirt (M)',   'Issued',   2,  'Claimed by 202600387'],
            ['Dec 8, 09:00 AM', 'PE pants (M)',   'Issued',   3,  'Last stock issued'],
        ]);
    }
}