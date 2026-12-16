<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KucingDiadopsiExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function kucingExcel()
    {
        return Excel::download(new KucingDiadopsiExport, 'daftar-kucing-diadopsi.xlsx');
    }
}