<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'StockPilot') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, #E5E7EB 0%, #CFD2D7 100%);
            min-height: 100vh;
            margin: 0;
            color: #16181D;
        }
        .sp-guest-wrap {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .sp-guest-card {
            width: 100%;
            max-width: 420px;
            background: linear-gradient(155deg, rgba(247,248,250,0.92) 0%, rgba(232,234,238,0.96) 100%);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 22px;
            box-shadow: 0 22px 55px rgba(15, 23, 42, 0.12), inset 0 1px 0 #FFFFFF;
            padding: 28px 28px 24px;
        }
        .sp-guest-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
        }
        .sp-guest-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(180deg, #232529 0%, #151618 100%);
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        }
        .sp-guest-card input[type=email],
        .sp-guest-card input[type=password],
        .sp-guest-card input[type=text] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 10px;
            border: 1px solid rgba(17, 24, 39, 0.14);
            background: rgba(255, 255, 255, 0.88);
            font-size: 0.88rem;
        }
        .sp-guest-card input:focus {
            outline: none;
            border-color: #1B1C1F;
            box-shadow: 0 0 0 3px rgba(27, 28, 31, 0.1);
        }
        .sp-guest-btn {
            background: #1B1C1F;
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 0.86rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
        }
        .sp-guest-btn:hover { background: #2B2D31; }
    </style>
</head>
<body>
    <div class="sp-guest-wrap">
        <div class="sp-guest-card">
            <div class="sp-guest-brand">
                <div class="sp-guest-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20M2 12h20M4.93 4.93l14.14 14.14M19.07 4.93L4.93 19.07"/>
                    </svg>
                </div>
                <div>
                    <div style="font-size:1.1rem;font-weight:700;letter-spacing:-0.02em;">StockPilot</div>
                    <div style="font-size:0.75rem;color:#6B707B;">SME Sarimanok Esport · Asset Management</div>
                </div>
            </div>

            {{ $slot }}
        </div>
    </div>
</body>
</html>
