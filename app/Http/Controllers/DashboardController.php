<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\ReplyHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total'    => ReplyHistory::where('user_id', $userId)->count(),
            'email'    => ReplyHistory::where('user_id', $userId)->where('module', 'email_reply')->count(),
            'support'  => ReplyHistory::where('user_id', $userId)->where('module', 'support_reply')->count(),
            'review'   => ReplyHistory::where('user_id', $userId)->where('module', 'review_responder')->count(),
            'linkedin' => ReplyHistory::where('user_id', $userId)->where('module', 'linkedin_writer')->count(),
        ];

        $history = ReplyHistory::where('user_id', $userId)->latest()->limit(20)->get();

        return view('dashboard', compact('stats', 'history'));
    }
}