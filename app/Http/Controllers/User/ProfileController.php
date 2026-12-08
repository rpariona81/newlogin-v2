<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Perfil del usuario. update() y updatePassword() se heredan tal cual del perfil del administrador:
 * trabajan solo con $request->user() y responden con back(), así que no dependen del rol.
 */
class ProfileController extends AdminProfileController
{
    public function show(Request $request): View
    {
        return view('user.profile.show', [
            'user' => $request->user()->load('client'),
        ]);
    }
}
