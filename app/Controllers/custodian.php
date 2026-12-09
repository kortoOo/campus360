<?php

namespace App\Controllers;

use App\Models\AdminModel;
use App\Models\CampusModel;
use App\Models\CustodianModel;
use CodeIgniter\HTTP\ResponseInterface;

/** Property Custodian area: uniform inventory (barcode scanning), ID renewal, alerts & safety. */
class Custodian extends BaseController
{
    public function index()     { return $this->render('dashboard', 'dashboard', 'Dashboard'); }
    public function scan()      { return $this->render('scan', 'uniforms', 'Scan Items'); }
    public function uniforms()  { return $this->render('uniforms', 'uniforms', 'Uniform Inventory'); }
    public function renewals()  { return $this->render('renewals', 'renewals', 'ID Renewal'); }

    /** Same smoke-sensor and metal-detector data the administrator sees (view only). */
    public function alerts()
    {
        $devices = (new AdminModel())->getDevices();
        $campus  = new CampusModel();

        return $this->render('alerts', 'alerts', 'Alerts & Safety', [
            'sensors'  => $devices['fire-smoke'],
            'detector' => $devices['metal-detector'],
            'guides'   => $campus->getSafetyGuides(),
            'contacts' => $campus->getEmergencyContacts(),
        ]);
    }

    /** Opened from the inventory table, or from a barcode/QR label that holds this URL. */
    public function item(string $code)
    {
        $code  = urldecode($code);
        $model = new CustodianModel();
        $item  = $model->findUniform($code);
        $label = $item ? $item[0] . ' (' . $item[1] . ')' : '';

        return $this->render('item', 'uniforms', $item ? 'Item Details' : 'Item Not Found', [
            'code'  => $code,
            'item'  => $item,
            'moves' => array_values(array_filter($model->getMovements(), fn($m) => $m[1] === $label)),
        ]);
    }

    /**
     * One JSON endpoint for every stock change.
     * action = receive (scan adds stock) | issue | register (first scan of an unknown barcode)
     */
    public function stock(): ResponseInterface
    {
        $reply = fn(bool $ok, string $msg, array $more = [], int $status = 200) => $this->response
            ->setStatusCode($status)
            ->setJSON(['success' => $ok, 'message' => $msg, 'csrf' => csrf_hash()] + $more);

        $user = session()->get('user');
        if (($user['role'] ?? '') !== 'custodian') {
            return $reply(false, 'Not allowed.', [], 403);
        }

        $model  = new CustodianModel();
        $action = (string) $this->request->getPost('action');
        $code   = strtoupper(trim((string) $this->request->getPost('code')));
        $qty    = min(999, max(1, (int) $this->request->getPost('qty')));
        $valid  = fn(string $c) => (bool) preg_match('/^[A-Z0-9._-]{1,40}$/', $c);

        if ($action === 'register') {
            $item = trim(preg_replace('/\s+/', ' ', (string) $this->request->getPost('item')));
            $size = (string) $this->request->getPost('size');
            if ($item === '' || mb_strlen($item) > 40 || ! in_array($size, ['S', 'M', 'L', 'XL', 'XXL'], true)) {
                return $reply(false, 'Enter the item name and a valid size.');
            }
            $code = $code !== '' ? $code : $model->makeCode($item, $size);
            if (! $valid($code)) {
                return $reply(false, 'Invalid barcode.');
            }
            if ($model->findUniform($code)) {
                return $reply(false, 'This barcode is already registered.');
            }
            $row = $model->register($item, $size, $code, max(0, (int) $this->request->getPost('reorder')), min(9999, max(0, (int) $this->request->getPost('stock'))));
            return $reply(true, 'Registered ' . $item . ' (' . $size . ') and added to the inventory.', ['item' => $this->shape($row, $model)]);
        }

        if (! in_array($action, ['receive', 'issue'], true) || ! $valid($code)) {
            return $reply(false, 'Invalid request.');
        }

        $row = $model->findUniform($code);
        if (! $row) {
            return $reply(false, 'New barcode ' . $code . '. Enter the item details once.', ['unknown' => true, 'code' => $code]);
        }
        if ($action === 'issue' && $qty > $row[2]) {
            return $reply(false, 'Only ' . $row[2] . ' in stock. Cannot issue ' . $qty . '.');
        }

        $row  = $model->adjust($code, $action === 'issue' ? -$qty : $qty, $action === 'issue' ? 'Issued by custodian' : 'Scanned in');
        $verb = $action === 'issue' ? 'Issued ' : 'Added ';
        return $reply(true, $verb . $qty . ' · ' . $row[0] . ' (' . $row[1] . ') · now ' . $row[2] . ' in stock.', ['item' => $this->shape($row, $model)]);
    }

    private function shape(array $r, CustodianModel $m): array
    {
        return ['name' => $r[0], 'size' => $r[1], 'stock' => $r[2], 'reorder' => $r[3], 'code' => $r[4], 'status' => $m->status($r)];
    }

    /** Fire/smoke and metal-detector alerts only (the emergencies the custodian must know about). */
    private function safetyAlerts(): array
    {
        return array_values(array_filter(
            (new AdminModel())->getAlerts(),
            fn($a) => in_array($a[4], ['fire-smoke', 'metal-detector'], true)
        ));
    }

    private function render(string $view, string $active, string $title, array $extra = [])
    {
        $user = session()->get('user');
        if (! $user || ($user['role'] ?? '') !== 'custodian') {
            return redirect()->to('/'); // only the property custodian may enter
        }

        $model  = new CustodianModel();
        $alerts = $this->safetyAlerts();
        return view('custodian/' . $view, $extra + [
            'title'      => $title,
            'active'     => $active,
            'user'       => $user,
            'uniforms'   => $model->getUniforms(),
            'renewals'   => $model->getRenewals(),
            'movements'  => $model->getMovements(),
            'alerts'     => $alerts,
            'alertCount' => count($alerts),
        ]);
    }
}