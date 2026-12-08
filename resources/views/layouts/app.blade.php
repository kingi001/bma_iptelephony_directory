<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'IP Telephony Directory' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/BMA_Logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/BMA_Logo.png') }}">

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" defer></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>

<body>
    {{ $slot }}
    <flux:toast />
    @stack('scripts')
    @livewireScripts
    @fluxScripts
</body>

</html>