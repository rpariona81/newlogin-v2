<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientRepository;
use App\Models\Ebook;
use App\Models\User;
use Illuminate\View\View;

/** Resumen de toda la plataforma (sin filtrar por institución: el gestor ve todo). */
class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('manager.dashboard', [
            'clients' => Client::count(),
            'activeClients' => Client::where('status', true)->count(),
            'admins' => User::withRole('admin')->count(),
            'users' => User::withRole('user')->approved()->where('enabled', true)->count(),
            'pending' => User::withRole('user')->pending()->count(),
            'ebooks' => Ebook::count(),
            'slotsTotal' => ClientRepository::count(),
            'slotsUsed' => ClientRepository::whereNotNull('repo_file')->count(),
            // Licencias vencidas o que vencen en los próximos 30 días
            'licenses' => Client::whereNotNull('client_date_license')
                ->whereDate('client_date_license', '<=', now()->addDays(30))
                ->orderBy('client_date_license')
                ->limit(10)
                ->get(),
        ]);
    }
}
