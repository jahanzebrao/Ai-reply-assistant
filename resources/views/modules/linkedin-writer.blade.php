@extends('layouts.app')

@section('content')
    <div style="max-width:780px;margin:0 auto;">

        {{-- Page Header --}}
        <div
            style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);border-radius:16px;padding:32px 36px;margin-bottom:32px;position:relative;overflow:hidden;">
            <div
                style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:rgba(255,255,255,0.05);border-radius:50%;">
            </div>
            <div
                style="position:absolute;bottom:-30px;right:60px;width:80px;height:80px;background:rgba(255,255,255,0.03);border-radius:50%;">
            </div>
            <div style="display:flex;align-items:center;gap:16px;position:relative;">
                <div
                    style="width:52px;height:52px;background:rgba(255,255,255,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">
                    💼
                </div>
                <div>
                    <h1 style="color:white;font-size:22px;font-weight:700;margin-bottom:4px;">LinkedIn Message Writer</h1>
                    <p style="color:rgba(255,255,255,0.65);font-size:14px;margin:0;">Craft compelling LinkedIn messages for
                        networking and business outreach.</p>
                </div>
            </div>
        </div>

        {{-- Form Card --}}
        <div
            style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);margin-bottom:24px;">
            <form method="POST" action="/linkedin-writer">
                @csrf

                <div style="margin-bottom:20px;">
                    <label
                        style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;letter-spacing:0.02em;">CONTEXT
                        & PURPOSE</label>
                    <textarea name="input" rows="7"
                        style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:14px 16px;font-size:14px;font-family:inherit;resize:vertical;color:#1e293b;line-height:1.6;outline:none;"
                        onfocus="this.style.borderColor='#0f172a'" onblur="this.style.borderColor='#e5e7eb'"
                        placeholder="Describe who you're messaging and why (e.g. reaching out to a hiring manager for a software role at Google)...">{{ old('input') }}</textarea>
                    @error('input')
                        <p style="color:#ef4444;font-size:12px;margin-top:6px;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom:24px;">
                    <label
                        style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:8px;letter-spacing:0.02em;">MESSAGE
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
                    style="width:100%;background:linear-gradient(135deg,#0f172a,#1e3a5f);color:white;padding:14px;border-radius:10px;font-size:15px;font-weight:700;border:none;cursor:pointer;letter-spacing:0.02em;">
                    ✨ Write Message
                </button>
            </form>
        </div>

        {{-- Result Card --}}
        @if (session('result'))
            <div
                style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border-left:4px solid #0f172a;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:8px;height:8px;background:#0f172a;border-radius:50%;"></div>
                        <h3 style="font-weight:700;font-size:15px;color:#1e293b;">AI Generated Message</h3>
                    </div>
                    <button
                        onclick="navigator.clipboard.writeText(document.getElementById('result-text').innerText);this.innerText='Copied!';"
                        style="background:#f1f5f9;color:#0f172a;border:none;padding:7px 14px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;">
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
