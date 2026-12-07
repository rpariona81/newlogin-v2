<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RequestController extends AdminController
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado') === 'rejected' ? 'rejected' : 'pending';

        $users = $this->managedUsers()
            ->where('approval_status', $estado)
            ->search($request->query('q'))
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.requests.index', [
            'users' => $users,
            'estado' => $estado,
            'pendingCount' => $this->managedUsers()->pending()->count(),
            'rejectedCount' => $this->managedUsers()->rejected()->count(),
        ]);
    }

    public function approve(Request $request, string $user): RedirectResponse
    {
        $target = $this->managedUsers()->findOrFail($user);
        $target->approve($request->user());

        return back()->with('success', "Se aprobó la solicitud de {$target->full_name}.");
    }

    public function reject(Request $request, string $user): RedirectResponse
    {
        $target = $this->managedUsers()->findOrFail($user);
        $target->reject($request->user());

        return back()->with('success', "Se rechazó la solicitud de {$target->full_name}.");
    }
}
