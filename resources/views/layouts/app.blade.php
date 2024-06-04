<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Votre titre')</title>
    <!-- Inclure le fichier CSS externe -->
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    
    <!-- Inclure Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        @yield('content')

    </div>


        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">

        <div class="min-h-screen bg-gray-100">
      

            @include('layouts.navigation')

            <!-- Page Heading -->
           
  
            <!-- Page Content -->

            <main>
            <div style="display: flex; height: 85vh;">
    <div style="width: 100px; ; color: black; padding: 20px;">
        <!-- start navbar --> 
    @include('layouts.sidebar')

<!-- end navbar -->
    </div>
    
     <div style="display: inline-block; width: 45%;">
     <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 flex items-center justify-between text-white">
                <div class="flex items-center">
                    <img src="Images/L1.png" class="w-12 h-12 mr-4" alt="Image 1">
                    <p class="text-black">{{ __("Business Model") }}</p>
                </div>
                <img src="image2.jpg" class="w-12 h-12" alt="Image 2">
            </div>
        </div>
    </div>
</div>
    <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 flex items-center justify-between text-white">
                <div class="flex items-center">
                    <img src="Images/L2.png" class="w-12 h-12 mr-4" alt="Image 1">
                    <p class="text-black">{{ __("Use Case") }}</p>
                </div>
                <img src="image2.jpg" class="w-12 h-12" alt="Image 2">
            </div>
        </div>
    </div>
</div>
    <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 flex items-center justify-between text-white">
                <div class="flex items-center">
                    <img src="Images/L3.png" class="w-12 h-12 mr-4" alt="Image 1">
                    <p class="text-black">{{ __("Job Description") }}</p>
                </div>
                <img src="image2.jpg" class="w-12 h-12" alt="Image 2">
            </div>
        </div>
    </div>
</div>
    <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 flex items-center justify-between text-white">
                <div class="flex items-center">
                    <img src="Images/L4.png" class="w-12 h-12 mr-4" alt="Image 1">
                    <p class="text-black">{{ __("Profile") }}</p>
                </div>
                <img src="image2.jpg" class="w-12 h-12" alt="Image 2">
            </div>
        </div>
    </div>
</div>



                {{ $slot }}
            </main>
        </div>
    </body>
</html>
