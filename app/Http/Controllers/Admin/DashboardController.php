<?php

namespace App\Http\Controllers\Admin;

use App\Models\Ebook;
use App\Models\EbookView;
use App\Models\OfferClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends AdminController
{
    public function __invoke(Request $request): View
    {
        $clientId = $request->user()->client_id;

        return view('admin.dashboard', [
            'activeUsers' => $this->managedUsers()->approved()->where('enabled', true)->count(),
            'pendingRequests' => $this->managedUsers()->pending()->count(),
            'ebooks' => Ebook::authorizedFor($clientId)->count(),
            'programs' => OfferClient::where('client_id', $clientId)->count(),
            'lastViews' => EbookView::with(['ebook:id,ebook_title', 'user:id,firstname,lastname'])
                ->where('client_id', $clientId)
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
