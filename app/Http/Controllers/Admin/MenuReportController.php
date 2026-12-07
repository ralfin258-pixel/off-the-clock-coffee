<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;

class MenuReportController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('id', 'asc')->get();

        $pdf = Pdf::loadView('admin.menus.pdf', compact('menus'));

        $pdf->setPaper('A4', 'landscape');

        return $pdf->stream('laporan-menu-kopi.pdf');
    }
}
