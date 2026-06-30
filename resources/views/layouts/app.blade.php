<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('page-title', 'Dashboard') - SIAKAD</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        html,body {
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
            scroll-behavior: smooth;
        }
        /* Custom Modern Scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Table enhancements */
        table {
            border-spacing: 0;
            width: 100%;
        }
        tbody tr {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        tbody tr:hover {
            background-color: #f8fafc;
        }
        
        /* Premium subtle animations */
        .fade-in {
            animation: fadeIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Custom dropdown select styling */
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2371717a' stroke-width='2'><path stroke-linecap='round' stroke-linejoin='round' d='M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9'/></svg>");
            background-position: right 0.75rem center;
            background-size: 1rem 1rem;
            background-repeat: no-repeat;
            padding-right: 2.5rem !important;
        }
    </style>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        indigo: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#18181b', // Zinc-900 for dark gray primary buttons / branding
                            700: '#27272a', // Zinc-800 hover
                            800: '#3f3f46', // Zinc-700
                            900: '#09090b', // Zinc-950
                        },
                        blue: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#18181b',
                            700: '#27272a',
                            800: '#3f3f46',
                            900: '#09090b',
                        },
                        violet: {
                            100: '#f1f5f9',
                            600: '#27272a',
                        },
                        purple: {
                            100: '#f1f5f9',
                            600: '#27272a',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('head')
</head>
<body x-data="{ showSidebar:false }" class="flex h-screen bg-slate-50 text-slate-800 antialiased">
    @include('layouts.sidebar')

    <div class="flex-1 flex flex-col min-w-0 md:ml-64">
        @include('layouts.navbar')

        <main class="flex-1 p-6 bg-slate-50 overflow-auto fade-in">
            @if(session('success'))
                <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" x-transition
                     class="fixed top-4 right-4 z-50 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 flex items-center gap-2 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" x-transition
                     class="fixed top-4 right-4 z-50 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 flex items-center gap-2 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        window.liveSearch = function(input) {
            clearTimeout(window.searchTimeout);
            window.searchTimeout = setTimeout(() => {
                const form = input.form;
                const url = new URL(form.action || window.location.href);
                url.searchParams.set(input.name, input.value);
                url.searchParams.delete('page'); // reset to page 1 on new search
                
                const container = document.getElementById('table-container');
                if (container) {
                    container.style.opacity = '0.5';
                    container.style.transition = 'opacity 0.15s ease';
                }
                
                fetch(url.toString())
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newContainer = doc.getElementById('table-container');
                        const currentContainer = document.getElementById('table-container');
                        if (newContainer && currentContainer) {
                            currentContainer.innerHTML = newContainer.innerHTML;
                            currentContainer.style.opacity = '1';
                        }
                        window.history.replaceState(null, '', url.toString());
                    })
                    .catch(err => {
                        console.error(err);
                        if (container) container.style.opacity = '1';
                    });
            }, 300);
        };
    </script>
    @stack('scripts')
</body>
</html>
