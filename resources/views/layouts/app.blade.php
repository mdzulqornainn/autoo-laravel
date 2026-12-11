<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => $title ?? null])
</head>
<body class="flex min-h-screen flex-col bg-background font-body text-on-background antialiased">
    @include('layouts.partials.navbar-app')

    <main class="flex-1">
        <div class="mx-auto max-w-[1280px] px-page-margin pt-6">
            <x-flash />
        </div>

        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
