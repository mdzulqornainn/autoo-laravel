{{-- Bagian <head> bersama untuk semua layout --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ? $title . ' — ' : '' }}AutoOto</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 20'><path d='M5 13.5H3c-.8 0-1.5-.7-1.5-1.5v-1.5c0-1.1.9-2 2-2h3l3.7-4.7c.6-.7 1.4-1.2 2.4-1.2h10.2c1 0 2 .5 2.5 1.4l3 4.5h4.2c1.1 0 2 .9 2 2V12c0 .8-.7 1.5-1.5 1.5h-2' stroke='%235b4fe9' stroke-width='2' fill='none'/></svg>">
@vite(['resources/css/app.css', 'resources/js/app.js'])
