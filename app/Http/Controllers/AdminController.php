<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    //
    public function dashboard()
    {
        $adminRequests = User::where('is_admin', null)->get();
        $revisorRequests = User::where('is_revisor', null)->get();
        $writerRequests = User::where('is_writer', null)->get();
        return view('admin.dashboard', compact('adminRequests', 'revisorRequests', 'writerRequests'));
    }
}
