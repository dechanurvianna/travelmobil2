<?php

namespace App\Http\Controllers\Middleware;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Authenticate extends Controller
{
protected function redirectTo($request)
{
    if (! $request->expectsJson()) {

        if ($request->is('admin') || $request->is('admin/*')) {
            return route('admin.login');
        }

        return '/';
    }
}
}
