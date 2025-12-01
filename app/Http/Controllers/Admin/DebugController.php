<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function debugDeleteUser()
    {
        return view('admin.debug.delete-user');
    }
}
?>
