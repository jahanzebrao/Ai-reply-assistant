<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use App\Models\ReplyHistory;
use Illuminate\Http\Request;

class EmailReplyController extends Controller
{
    protected $ai;

    public function __construct()
    {
        $this->ai = app(\App\Services\AiService::class);
    }

    public function index()
    {
        return view('modules.email-reply');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'input' => 'required|min:10',
            'tone'  => 'required'
        ]);

        $output = $this->ai->emailReply($request->input, $request->tone);

        ReplyHistory::create([
            'user_id' => Auth::id(),
            'module'  => 'email_reply',
            'input'   => $request->input,
            'output'  => $output,
            'tone'    => $request->tone,
        ]);

        return back()->with('result', $output);
    }
}
