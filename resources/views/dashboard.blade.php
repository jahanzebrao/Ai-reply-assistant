@extends('layouts.app')

@section('content')
    <div style="max-width:960px;margin:0 auto;">

        {{-- Welcome Header --}}
        <div
            style="background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);border-radius:16px;padding:32px 36px;margin-bottom:32px;position:relative;overflow:hidden;">
            <div
                style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;background:rgba(255,255,255,0.06);border-radius:50%;">
            </div>
            <div
                style="position:absolute;bottom:-40px;right:80px;width:100px;height:100px;background:rgba(255,255,255,0.04);border-radius:50%;">
            </div>
            <div style="position:relative;">
                <p
                    style="color:rgba(255,255,255,0.7);font-size:13px;font-weight:600;letter-spacing:0.06em;margin-bottom:6px;">
                    WELCOME BACK</p>
                <h1 style="color:white;font-size:26px;font-weight:800;margin-bottom:6px;">AI Reply Assistant</h1>
                <p style="color:rgba(255,255,255,0.7);font-size:14px;margin:0;">You have generated <strong
                        style="color:white;">{{ $stats['total'] }}</strong> replies so far. Keep it up!</p>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:32px;">
            <div
                style="background:white;border-radius:14px;padding:22px 20px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-top:3px solid #4f46e5;">
                <div style="font-size:32px;font-weight:800;color:#4f46e5;line-height:1;">{{ $stats['email'] }}</div>
                <div style="font-size:12px;font-weight:600;color:#94a3b8;margin-top:6px;letter-spacing:0.04em;">EMAIL
                    REPLIES</div>
                <div style="font-size:20px;margin-top:8px;">📧</div>
            </div>
            <div
                style="background:white;border-radius:14px;padding:22px 20px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-top:3px solid #0ea5e9;">
                <div style="font-size:32px;font-weight:800;color:#0ea5e9;line-height:1;">{{ $stats['support'] }}</div>
                <div style="font-size:12px;font-weight:600;color:#94a3b8;margin-top:6px;letter-spacing:0.04em;">SUPPORT
                    REPLIES</div>
                <div style="font-size:20px;margin-top:8px;">💬</div>
            </div>
            <div
                style="background:white;border-radius:14px;padding:22px 20px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-top:3px solid #f59e0b;">
                <div style="font-size:32px;font-weight:800;color:#f59e0b;line-height:1;">{{ $stats['review'] }}</div>
                <div style="font-size:12px;font-weight:600;color:#94a3b8;margin-top:6px;letter-spacing:0.04em;">REVIEW
                    RESPONSES</div>
                <div style="font-size:20px;margin-top:8px;">⭐</div>
            </div>
            <div
                style="background:white;border-radius:14px;padding:22px 20px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-top:3px solid #0f172a;">
                <div style="font-size:32px;font-weight:800;color:#0f172a;line-height:1;">{{ $stats['linkedin'] }}</div>
                <div style="font-size:12px;font-weight:600;color:#94a3b8;margin-top:6px;letter-spacing:0.04em;">LINKEDIN
                    MESSAGES</div>
                <div style="font-size:20px;margin-top:8px;">💼</div>
            </div>
        </div>

        {{-- Quick Access Tools --}}
        <div style="margin-bottom:32px;">
            <h2 style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:16px;letter-spacing:0.02em;">QUICK ACCESS
            </h2>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                <a href="/email-reply"
                    style="background:white;border-radius:14px;padding:20px;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border:1.5px solid #f1f5f9;transition:all 0.2s;display:block;text-align:center;"
                    onmouseover="this.style.borderColor='#4f46e5';this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.borderColor='#f1f5f9';this.style.transform='translateY(0)'">
                    <div style="font-size:28px;margin-bottom:8px;">📧</div>
                    <div style="font-size:13px;font-weight:700;color:#1e293b;">Email Reply</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:3px;">Generate replies</div>
                </a>
                <a href="/support-reply"
                    style="background:white;border-radius:14px;padding:20px;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border:1.5px solid #f1f5f9;display:block;text-align:center;"
                    onmouseover="this.style.borderColor='#0ea5e9';this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.borderColor='#f1f5f9';this.style.transform='translateY(0)'">
                    <div style="font-size:28px;margin-bottom:8px;">💬</div>
                    <div style="font-size:13px;font-weight:700;color:#1e293b;">Support Reply</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:3px;">Help customers</div>
                </a>
                <a href="/review-responder"
                    style="background:white;border-radius:14px;padding:20px;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border:1.5px solid #f1f5f9;display:block;text-align:center;"
                    onmouseover="this.style.borderColor='#f59e0b';this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.borderColor='#f1f5f9';this.style.transform='translateY(0)'">
                    <div style="font-size:28px;margin-bottom:8px;">⭐</div>
                    <div style="font-size:13px;font-weight:700;color:#1e293b;">Review Responder</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:3px;">Build trust</div>
                </a>
                <a href="/linkedin-writer"
                    style="background:white;border-radius:14px;padding:20px;text-decoration:none;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border:1.5px solid #f1f5f9;display:block;text-align:center;"
                    onmouseover="this.style.borderColor='#0f172a';this.style.transform='translateY(-2px)'"
                    onmouseout="this.style.borderColor='#f1f5f9';this.style.transform='translateY(0)'">
                    <div style="font-size:28px;margin-bottom:8px;">💼</div>
                    <div style="font-size:13px;font-weight:700;color:#1e293b;">LinkedIn Writer</div>
                    <div style="font-size:11px;color:#94a3b8;margin-top:3px;">Network better</div>
                </a>
            </div>
        </div>

        {{-- Recent History --}}
        <div
            style="background:white;border-radius:16px;padding:28px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <h2 style="font-size:15px;font-weight:700;color:#1e293b;letter-spacing:0.02em;">RECENT HISTORY</h2>
                <div style="display:flex;align-items:center;gap:12px;">
                    <span style="font-size:12px;color:#94a3b8;">Last {{ $history->count() }} entries</span>
                    <input type="text" id="history-search" placeholder="Search history..." onkeyup="filterHistory()"
                        style="border:1.5px solid #e5e7eb;border-radius:8px;padding:7px 12px;font-size:13px;outline:none;width:200px;"
                        onfocus="this.style.borderColor='#4f46e5'" onblur="this.style.borderColor='#e5e7eb'">
                </div>
            </div>

            @if ($history->count() > 0)
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <thead>
                        <tr style="border-bottom:1.5px solid #f1f5f9;">
                            <th
                                style="padding:10px 12px;text-align:left;font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:0.06em;">
                                MODULE</th>
                            <th
                                style="padding:10px 12px;text-align:left;font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:0.06em;">
                                INPUT</th>
                            <th
                                style="padding:10px 12px;text-align:left;font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:0.06em;">
                                TONE</th>
                            <th
                                style="padding:10px 12px;text-align:left;font-size:11px;font-weight:700;color:#94a3b8;letter-spacing:0.06em;">
                                DATE</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($history as $item)
                            <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'"
                                onmouseout="this.style.background='white'">
                                <td style="padding:12px;">
                                    <span
                                        style="background:#f1f5f9;color:#475569;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                                        {{ ucfirst(str_replace('_', ' ', $item->module)) }}
                                    </span>
                                </td>
                                <td
                                    style="padding:12px;color:#64748b;max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ Str::limit($item->input, 60) }}</td>
                                <td style="padding:12px;">
                                    <span
                                        style="color:#4f46e5;font-weight:600;font-size:12px;">{{ ucfirst($item->tone) }}</span>
                                </td>
                                <td style="padding:12px;color:#94a3b8;font-size:12px;">
                                    {{ $item->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="text-align:center;padding:48px 20px;">
                    <div style="font-size:48px;margin-bottom:12px;">🚀</div>
                    <p style="color:#1e293b;font-weight:700;font-size:15px;margin-bottom:6px;">No history yet</p>
                    <p style="color:#94a3b8;font-size:13px;">Start using the tools above to generate your first reply!</p>
                </div>
            @endif
            <script>
                function filterHistory() {
                    const input = document.getElementById('history-search').value.toLowerCase();
                    const rows = document.querySelectorAll('tbody tr');
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        row.style.display = text.includes(input) ? '' : 'none';
                    });
                }
            </script>
        </div>

    </div>
@endsection
