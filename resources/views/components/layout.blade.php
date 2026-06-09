<!DOCTYPE html>
<html lang="it">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="alternate icon" href="/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">

    <title>The Aulab Post</title>

    {{ $metadata ?? '' }}
</head>

<body>

<x-navbar/>

<div class="min-vh-100 overflow-x-hidden">{{ $slot }}</div>

<x-footer/>
</body>
</html>
