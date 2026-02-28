<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\ReplyHistory;
use Illuminate\Http\Request;

class SupportReplyController extends Controller
{
    protected $ai;

    public function __construct()
    {
        $this->ai = app(\App\Services\AiService::class);
    }

    public function index()
    {
        return view('modules.support-reply');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'input' => 'required',
            'tone'  => 'required'
        ]);

        try {
            $output = $this->ai->supportReply($request->input, $request->tone);

            if (!$output || $output === 'Error generating response.') {
                return back()->with('result', 'DEBUG: AI returned empty. Check Groq API.');
            }

            ReplyHistory::create([
                'user_id' => Auth::id(),
                'module'  => 'support_reply',
                'input'   => $request->input,
                'output'  => $output,
                'tone'    => $request->tone,
            ]);

            return back()->with('result', $output);

        } catch (\Exception $e) {
            return back()->with('result', 'ERROR: ' . $e->getMessage());
        }
    }
}