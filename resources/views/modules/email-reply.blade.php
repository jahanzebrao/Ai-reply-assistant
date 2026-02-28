@extends('layouts.app')

@section('content')
    <div style="max-width:780px;margin:0 auto;">

        {{-- Page Header --}}
        <div
            style="background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 100%);border-radius:16px;padding:32px 36px;margin-bottom:32px;position:relative;overflow:hidden;">
            <div
                style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:rgba(255,255,255,0.08);border-radius:50%;">
            </div>
            <div
                style="position:absolute;bottom:-30px;right:60px;width:80px;height:80px;background:rgba(255,255,255,0.05);border-radius:50%;">
            </div>
            <div style="display:flex;align-items:center;gap:16px;position:relative;">
                <div
                    style="width:52px;height:52px;background:rgba(255,255,255,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;backdrop-filter:blur(10px);">
                    📧
                </div>
                <div>
                    <h1 style="color:white;font-size:22px;font-weight:700;margin-bottom:4px;">Email Reply Generator</h1>
                    <p style="color:rgba(255,255,255,0.75);font-size:14px;margin:0;">Paste any email and get a professional
                        reply instantly using AI.</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div
            style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);margin-bottom:24px;">
            <form method="POST" action="/email-reply">
                @csrf

                <div style="margin-bottom:20px;">
                    <label
                        style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;letter-spacing:0.02em;">EMAIL
                        CONTENT</label>
                    <textarea name="input" rows="7"
                        style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:14px 16px;font-size:14px;font-family:inherit;resize:vertical;color:#1e293b;line-height:1.6;transition:border-color 0.2s;outline:none;"
                        onfocus="this.style.borderColor='#4f46e5'" onblur="this.style.borderColor='#e5e7eb'"
                        placeholder="Paste the email you received here...">{{ old('input') }}</textarea>
                    @error('input')
                        <p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:24px;">
                    <label
                        style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;letter-spacing:0.02em;">REPLY
                        TONE</label>
                    <select name="tone"
                        style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 16px;font-size:14px;color:#1e293b;font-family:inherit;outline:none;background:white;cursor:pointer;">
                        <option value="professional">Professional</option>
                        <option value="friendly">Friendly</option>
                        <option value="formal">Formal</option>
                        <option value="casual">Casual</option>
                    </select>
                </div>

                <button type="submit"
                    onclick="setTimeout(()=>{this.innerHTML='⏳ Generating...';this.style.opacity='0.7';this.disabled=true;},10);"
                    style="width:100%;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:white;padding:14px;border-radius:10px;font-size:15px;font-weight:700;border:none;cursor:pointer;letter-spacing:0.02em;">
                    ✨ Generate Reply
                </button>
            </form>
        </div>

        {{-- Result Card --}}
        @if (session('result'))
            <div
                style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-left:4px solid #4f46e5;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:8px;height:8px;background:#4f46e5;border-radius:50%;"></div>
                        <h3 style="font-weight:700;font-size:15px;color:#1e293b;">AI Generated Reply</h3>
                    </div>
                    <button
                        onclick="navigator.clipboard.writeText(document.getElementById('result-text').innerText);this.innerText='Copied!';"
                        style="background:#f1f5f9;color:#4f46e5;border:none;padding:7px 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
                        Copy
                    </button>
                </div>
                <div style="background:#f8fafc;border-radius:10px;padding:20px;">
                    <p id="result-text" style="white-space:pre-wrap;color:#374151;line-height:1.8;font-size:14px;margin:0;">
                        {{ session('result') }}</p>
                </div>
            </div>
        @endif

    </div>
@endsection
