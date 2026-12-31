<?php

/**
 * Tujuan file: Controller baca-saja untuk memantau log audit aktivitas krusial oleh Admin.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Menampilkan daftar jejak audit aktivitas platform.
     */
    public function index(Request $request): View
    {
        $logs = AuditLog::with('user')
            ->when($request->filled('action'), fn ($q) => $q->where('action', 'like', '%' . $request->string('action') . '%'))
            ->latest('created_at')
            ->paginate(30);

        return view('admin.audit-logs.index', compact('logs'));
    }

    /**
     * Menampilkan detail satu entri audit log.
     */
    public function show(AuditLog $auditLog): View
    {
        $auditLog->load('user');

        return view('admin.audit-logs.show', compact('auditLog'));
    }
}
