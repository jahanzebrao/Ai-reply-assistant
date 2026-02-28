<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\ReplyHistory;
use Illuminate\Http\Request;

class ReviewResponderController extends Controller
{
    protected $ai;

    public function __construct()
    {
        $this->ai = app(\App\Services\AiService::class);
    }

    public function index()
    {
        return view('modules.review-responder');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'input' => 'required|min:10',
            'tone'  => 'required'
        ]);
        $output = $this->ai->reviewResponder($request->input, $request->tone);
        ReplyHistory::create([
            'user_id' => Auth::id(),
            'module'  => 'review_responder',
            'input'   => $request->input,
            'output'  => $output,
            'tone'    => $request->tone,
        ]);
        return back()->with('result', $output);
    }
}