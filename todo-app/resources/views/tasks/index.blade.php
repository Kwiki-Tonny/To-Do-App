<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My To-Do App Workspace</title>
    
    <!-- Load Tailwind CSS & Livewire Core Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    <!-- Simple Navigation Bar -->
    <nav class="bg-white shadow-sm border-b border-gray-200 py-4 px-6 flex justify-between items-center">
        <span class="font-bold text-lg text-blue-600">TaskManager</span>
        
        <!-- HTML LINK DRIVEN BY A NAMED LARAVEL ROUTE -->
        <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium">
          Edit Profile
        </a>
    </nav>

    <!-- Main Workspace Container -->
    <main class="max-w-xl mx-auto px-4 py-10 space-y-6">
        
        <!-- 1. The Global Quick-Capture Component -->
        <div>
            @livewire('capture')
        </div>

        <!-- 2. The Inbox Display Storage Bin Component -->
        <div>
            @livewire('inbox')
        </div>

    </main>

    @livewireScripts
</body>
</html>
