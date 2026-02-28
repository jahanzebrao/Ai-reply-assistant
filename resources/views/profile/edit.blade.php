@extends('layouts.app')

@section('content')
<div style="max-width:720px;margin:0 auto;">

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#1e293b 0%,#334155 100%);border-radius:16px;padding:32px 36px;margin-bottom:32px;position:relative;overflow:hidden;">
        <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:rgba(255,255,255,0.05);border-radius:50%;"></div>
        <div style="display:flex;align-items:center;gap:16px;position:relative;">
            <div style="width:52px;height:52px;background:rgba(255,255,255,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">👤</div>
            <div>
                <h1 style="color:white;font-size:22px;font-weight:700;margin-bottom:4px;">Account Settings</h1>
                <p style="color:rgba(255,255,255,0.6);font-size:14px;margin:0;">Manage your profile, password and account.</p>
            </div>
        </div>
    </div>

    {{-- Profile Information --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding-bottom:20px;border-bottom:1.5px solid #f1f5f9;">
            <div style="width:36px;height:36px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">✏️</div>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:#1e293b;margin:0;">Profile Information</h2>
                <p style="font-size:12px;color:#94a3b8;margin:0;">Update your name and email address.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">FULL NAME</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                    style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#4f46e5'"
                    onblur="this.style.borderColor='#e5e7eb'">
                @error('name')
                    <p style="color:#ef4444;font-size:12px;margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">EMAIL ADDRESS</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                    style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#4f46e5'"
                    onblur="this.style.borderColor='#e5e7eb'">
                @error('email')
                    <p style="color:#ef4444;font-size:12px;margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display:flex;align-items:center;gap:12px;">
                <button type="submit"
                    style="background:linear-gradient(135deg,#4f46e5,#7c3aed);color:white;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:700;border:none;cursor:pointer;">
                    Save Changes
                </button>
                @if(session('status') === 'profile-updated')
                    <span style="color:#10b981;font-size:13px;font-weight:600;">✓ Saved successfully!</span>
                @endif
            </div>
        </form>
    </div>

    {{-- Update Password --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding-bottom:20px;border-bottom:1.5px solid #f1f5f9;">
            <div style="width:36px;height:36px;background:#f0fdf4;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">🔒</div>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:#1e293b;margin:0;">Update Password</h2>
                <p style="font-size:12px;color:#94a3b8;margin:0;">Use a long, random password to stay secure.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">CURRENT PASSWORD</label>
                <input type="password" name="current_password"
                    style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#10b981'"
                    onblur="this.style.borderColor='#e5e7eb'">
                @error('current_password')
                    <p style="color:#ef4444;font-size:12px;margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">NEW PASSWORD</label>
                <input type="password" name="password"
                    style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#10b981'"
                    onblur="this.style.borderColor='#e5e7eb'">
                @error('password')
                    <p style="color:#ef4444;font-size:12px;margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">CONFIRM NEW PASSWORD</label>
                <input type="password" name="password_confirmation"
                    style="width:100%;border:1.5px solid #e5e7eb;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#10b981'"
                    onblur="this.style.borderColor='#e5e7eb'">
            </div>

            <div style="display:flex;align-items:center;gap:12px;">
                <button type="submit"
                    style="background:linear-gradient(135deg,#10b981,#059669);color:white;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:700;border:none;cursor:pointer;">
                    Update Password
                </button>
                @if(session('status') === 'password-updated')
                    <span style="color:#10b981;font-size:13px;font-weight:600;">✓ Password updated!</span>
                @endif
            </div>
        </form>
    </div>

    {{-- Delete Account --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 1px 3px rgba(0,0,0,0.06),0 4px 16px rgba(0,0,0,0.04);border:1.5px solid #fee2e2;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding-bottom:20px;border-bottom:1.5px solid #fef2f2;">
            <div style="width:36px;height:36px;background:#fef2f2;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;">⚠️</div>
            <div>
                <h2 style="font-size:15px;font-weight:700;color:#dc2626;margin:0;">Delete Account</h2>
                <p style="font-size:12px;color:#94a3b8;margin:0;">Permanently delete your account and all data.</p>
            </div>
        </div>

        <p style="font-size:13px;color:#64748b;margin-bottom:20px;line-height:1.6;">Once your account is deleted, all of its resources and data will be permanently deleted. Please download any data you wish to retain before deleting.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Are you sure? This cannot be undone.');">
            @csrf
            @method('delete')
            <div style="margin-bottom:18px;">
                <label style="display:block;font-size:12px;font-weight:700;color:#374151;margin-bottom:8px;letter-spacing:0.05em;">CONFIRM YOUR PASSWORD</label>
                <input type="password" name="password" placeholder="Enter your password to confirm"
                    style="width:100%;border:1.5px solid #fca5a5;border-radius:10px;padding:11px 14px;font-size:14px;color:#1e293b;outline:none;font-family:inherit;"
                    onfocus="this.style.borderColor='#ef4444'"
                    onblur="this.style.borderColor='#fca5a5'">
                @error('password', 'userDeletion')
                    <p style="color:#ef4444;font-size:12px;margin-top:5px;">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit"
                style="background:linear-gradient(135deg,#ef4444,#dc2626);color:white;padding:10px 24px;border-radius:10px;font-size:14px;font-weight:700;border:none;cursor:pointer;">
                Delete My Account
            </button>
        </form>
    </div>

</div>
@endsection