<x-filament-panels::page.simple>
    <style>
        body.fi-body {
            background: radial-gradient(circle at 15% 15%, rgba(16, 185, 129, 0.16), transparent 45%),
                        radial-gradient(circle at 85% 85%, rgba(245, 194, 0, 0.16), transparent 45%),
                        linear-gradient(135deg, #022c22 0%, #064e3b 55%, #065f46 100%) !important;
            min-height: 100vh;
        }
        .fi-simple-main {
            background: rgba(255, 255, 255, 0.97) !important;
            border: 1px solid rgba(16, 185, 129, 0.25) !important;
            border-top: 5px solid #047857 !important;
            border-radius: 18px !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45) !important;
            padding: 2rem !important;
        }
        .dark .fi-simple-main {
            background: rgba(24, 24, 27, 0.96) !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        .fi-simple-header {
            display: none !important;
        }
        .simpeg-login-head {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .simpeg-login-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            margin-bottom: 14px;
        }
        .simpeg-login-logos img {
            height: 58px;
            width: auto;
            object-fit: contain;
        }
        .simpeg-login-logos .logo-divider {
            width: 1px;
            height: 44px;
            background: #cbd5e1;
        }
        .simpeg-login-badge {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #065f46;
            background: #d1fae5;
            padding: 3px 10px;
            border-radius: 9999px;
            margin-bottom: 8px;
        }
        .simpeg-login-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            line-height: 1.25;
        }
        .dark .simpeg-login-title {
            color: #f8fafc;
        }
        .simpeg-login-sub {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        .simpeg-login-footer {
            margin-top: 1.25rem;
            padding-top: 0.85rem;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 11px;
            color: #64748b;
        }
        .dark .simpeg-login-footer {
            border-color: #27272a;
            color: #a1a1aa;
        }
        .simpeg-hp {
            position: absolute !important;
            left: -9999px !important;
            width: 1px !important;
            height: 1px !important;
            overflow: hidden !important;
        }
    </style>

    <div class="simpeg-login-head">
        <div class="simpeg-login-logos">
            <img src="{{ asset('images/logo-baubau.png') }}" alt="Logo Kota Baubau">
            <span class="logo-divider"></span>
            <img src="{{ asset('images/logo-rsud.jpg') }}" alt="Logo RSUD Kota Baubau" style="border-radius: 8px;">
        </div>
        <div class="simpeg-login-badge">Sistem Informasi Kepegawaian</div>
        <h1 class="simpeg-login-title">SIMPEG BLUD RSUD KOTA BAUBAU</h1>
        <p class="simpeg-login-sub">Masuk dengan akun pengelola resmi untuk mengakses data kepegawaian</p>
    </div>

    <x-filament-panels::form id="form" wire:submit="authenticate">
        {{-- Honeypot anti-bot --}}
        <div class="simpeg-hp" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" wire:model="website" tabindex="-1" autocomplete="off">
        </div>

        {{ $this->form }}

        <x-filament-panels::form.actions
            :actions="$this->getCachedFormActions()"
            :full-width="$this->hasFullWidthFormActions()"
        />
    </x-filament-panels::form>

    <div class="simpeg-login-footer">
        Dilindungi pembatasan percobaan login &amp; enkripsi sesi &bull; IT RSUD Kota Baubau
    </div>
</x-filament-panels::page.simple>
