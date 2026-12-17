<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\SetClientSchema;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'prevent-back-history' => PreventBackHistory::class,
            'client.schema' => SetClientSchema::class,
        ]);

        // Resuelve el schema del cliente por host antes de autenticar/consultar usuarios.
        // prepend para que corra antes de que la sesión/autenticación consulten t_users.
        $middleware->web(prepend: [
            SetClientSchema::class,
        ]);
        // version anterior
        // $middleware->redirectUsersTo('/');   //

        // Quien no tiene sesión va al login de SU zona
        $middleware->redirectGuestsTo(fn (Request $request) => $request->is('manager', 'manager/*')
            ? route('manager.login')
            : route('login'));

        // Quien ya tiene sesión y abre un login va a su panel
        // (REEMPLAZA el $middleware->redirectUsersTo('/'); que agregamos con la autenticación)
        $middleware->redirectUsersTo(fn (Request $request) => $request->is('manager', 'manager/*')
            ? route('manager.dashboard')
            : '/');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
