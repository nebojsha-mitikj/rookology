<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Improve your chess endgames step by step. Learn each idea, then practise it against a chess engine until it sticks.">

        <title>{{ config('app.name') }}</title>

        <link rel="icon" href="/favicon.svg" type="image/svg+xml">

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.ts'])
    </head>
    <body>
        {{-- Read by lib/pageData.ts, so that the first page is drawn for the right visitor.
             Not @json: with an array written here, it leaves out the HTML-safe escaping. --}}
        <script id="page-data" type="application/json">{!! Illuminate\Support\Js::encode([
            'user' => auth()->user()?->toResource(),
            'google_login' => filled(config('services.google.client_id')) && filled(config('services.google.client_secret')),
        ]) !!}</script>
        <div id="app"></div>
        <noscript>Rookology needs JavaScript to run.</noscript>
    </body>
</html>
