<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - RentalMobil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen text-center px-4">
    <div class="max-w-xl">
        <div class="mb-8 relative inline-block">
            <!-- Road Animation (Simple CSS) -->
            <div class="w-64 h-2 bg-gray-200 rounded-full mx-auto relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1/3 h-full bg-blue-500 animate-pulse"></div>
            </div>
            <div class="text-9xl font-black text-gray-200 mt-4">404</div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <i class="fas fa-car-crash text-6xl text-blue-600"></i>
            </div>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Wrong Turn?</h1>
        <p class="text-gray-500 text-lg mb-8">
            It looks like the page you are looking for has been moved, deleted, or possibly never existed. Let's get you back on the road.
        </p>
        
        <a href="{{ url('/') }}" class="inline-flex items-center px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl transition-all shadow-lg hover:shadow-blue-500/30 transform hover:-translate-y-1">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Back to Home
        </a>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
