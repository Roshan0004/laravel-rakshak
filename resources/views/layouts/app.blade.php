<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        html, body {
            height: 100%; /* Ensure html and body take full height */
            margin: 0; /* Remove default margin */
            padding: 0; /* Remove default padding */
            position: relative; /* Position for the overlay */
        }

        body {
            background: url('https://img.freepik.com/premium-photo/blue-color-water-is-from-ocean_1133257-532.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        /* Overlay */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6); /* Adjust the opacity to make it darker */
            z-index: 0; /* Behind other content */
        }

        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            position: relative; /* Ensure glassy components are above the overlay */
            z-index: 1; /* Above the overlay */
        }

        
    </style>
</head>
<body class="h-screen w-screen flex overflow-hidden bg-cover bg-center" style="background-image: url('https://img.freepik.com/premium-photo/blue-color-water-is-from-ocean_1133257-532.jpg');">
    <div class="flex w-full">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen w-full">
            <!-- Topbar -->
            @include('components.topbar')

            <!-- Content -->
            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>