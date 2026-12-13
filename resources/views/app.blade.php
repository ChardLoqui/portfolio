<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Richard Loquillano — Video Editor</title>
    <meta name="description" content="Video editor based in the Philippines specializing in car edits, real estate videos and montages. 1M+ views across client projects.">
    <meta name="theme-color" content="#0b0b0d">
    <meta property="og:image" content="{{ asset('images/richard.jpg') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <script>window.__BASE__ = @json(rtrim(parse_url(asset('/'), PHP_URL_PATH) ?? '', '/'));</script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-ink text-zinc-200 antialiased">
    <div id="app"></div>
</body>

</html>