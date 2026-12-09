<?php

namespace App\Controllers;

/**
 * Shared base for the Staff and Student areas.
 * Each portal only says what its sidebar looks like; rendering is done here.
 */
abstract class PortalController extends BaseController
{
    /**
     * @return array{label:string, base:string, nav:array}
     *   nav items: [key, icon, label]  or  ['h' => 'Section heading']
     *   key 'dashboard' links to the portal's home.
     */
    abstract protected function portal(): array;

    protected function render(string $view, string $active, string $title, array $extra = [])
    {
        $p = $this->portal();

        return view($view, $extra + [
            'title'  => $title,
            'active' => $active,
            'user'   => session()->get('user'),
            'portal' => $p['label'],
            'base'   => $p['base'],
            'nav'    => $p['nav'],
        ]);
    }
}