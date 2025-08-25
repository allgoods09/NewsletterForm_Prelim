<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Our Newsletter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-200 min-h-screen flex flex-col">
    <main class="flex-grow flex items-center justify-center">
        <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 border border-gray-100">
            <h1 class="text-3xl font-extrabold mb-6 text-center text-indigo-600">
                Join Our Newsletter
            </h1>
            <p class="text-sm text-gray-500 text-center mb-6">
                Get the latest updates, news, and promotions directly in your inbox.
            </p>

            <livewire:newsletter-form />
        </div>
    </main>
    

    <footer class="py-4 text-center text-xs text-gray-500 border-t border-gray-200">
        ©2025 Algodon Newsletter. | All rights reserved.
    </footer>

    @livewireScripts
</body>
</html>