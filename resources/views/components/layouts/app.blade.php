<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Page Title' }}</title>
        <meta name="description" content="permohonan, antrian">
        <meta name="keywords" content="disdukcapil batam, antrian, aplikasi">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
        @stack('styles')
    </head>
    <body class="index-page">
       
{{ $slot }}
   
        
    </body>
</html>

