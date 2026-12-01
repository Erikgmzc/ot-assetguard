<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AuditLog;
use App\Models\Incident;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalAssets = Asset::count();

        $statusCounts = [
            'operativo' => Asset::where('status', 'operativo')->count(),
            'mantenimiento' => Asset::where('status', 'mantenimiento')->count(),
            'critico' => Asset::where('status', 'critico')->count(),
            'baja' => Asset::where('status', 'baja')->count(),
        ];

        $assetsByType = Asset::selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->orderByDesc('total')
            ->get();

        $openIncidentsCount = Incident::whereIn('status', ['abierta', 'en_proceso'])->count();
        $criticalIncidentsCount = Incident::where('severity', 'critica')
            ->whereIn('status', ['abierta', 'en_proceso'])
            ->count();

        $recentIncidents = Incident::with(['asset', 'user'])
            ->whereIn('status', ['abierta', 'en_proceso'])
            ->latest()
            ->take(5)
            ->get();

        $totalLogs = AuditLog::count();
        $recentLogs = auth()->user()->isAdmin()
            ? AuditLog::with('user')->latest()->take(5)->get()
            : collect();

        return view('dashboard', compact(
            'totalAssets',
            'statusCounts',
            'assetsByType',
            'openIncidentsCount',
            'criticalIncidentsCount',
            'recentIncidents',
            'totalLogs',
            'recentLogs'
        ));
    }
}