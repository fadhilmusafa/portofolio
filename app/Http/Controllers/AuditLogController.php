<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index()
    {
        return view('audit.index', [
            'data' => AuditLog::latest()->paginate(25),
        ]);
    }
}
