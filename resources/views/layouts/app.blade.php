<!DOCTYPE html>
<html class="h-full bg-gray-100"
      lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet"
          href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Scripts -->
    <script src="https://kit.fontawesome.com/b8b14c8d67.js"
            crossorigin="anonymous"></script>
    <script defer
            src="https://unpkg.com/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="h-full font-sans antialiased">
    <div x-data="{ open: false }">
        <!-- Sidebar for mobile -->
        @include('layouts.mobile-navigation')

        <!-- Static sidebar for desktop -->
        @include('layouts.desktop-navigation')

        <div class="lg:pl-72">
            <!-- Main Header -->
            @include('layouts.main-header')

            <!-- Page Content -->
            <main class="py-10">
                <div class="px-4 sm:px-6 lg:px-8">
                    {{ $slot }}
                </div>
            </main>
            <aside class="pointer-events-none fixed bottom-0 right-4 top-0 flex items-end">
                <div class="flex items-end space-x-6">
                    @livewire('conversation.conversation-component')
                    @livewire('conversation.conversations-container-component')
                </div>
            </aside>
        </div>
    </div>
    @livewire('livewire-ui-modal')
    @livewireScripts
</body>

</html>
