<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('pimpinan.dashboard');
    }
}
