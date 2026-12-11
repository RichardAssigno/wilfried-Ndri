<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminTopbar;

class TopbarController extends Controller
{
    public function __invoke()
    {
        $notifications = AdminTopbar::notifications();
        return response()->json([
            'count' => $notifications['count'],
            'html' => view('admin.layouts.topbar-notifications', compact('notifications'))->render(),
        ])->header('Cache-Control', 'no-store, private');
    }
}
