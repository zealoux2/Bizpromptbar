<!DOCTYPE html>
<html lang="en">
<head>
    
    @include('partials.head')

    
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }

            h1, h2, h3, .heading {
                font-family: 'Poppins', sans-serif;
            }

            .sidebar-transition {
                transition: transform 0.3s ease-in-out;
            }
            .overlay {
                display: none;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 40;
            }

            @media (max-width: 767px) {
                .mobile-sidebar {
                    transform: translateX(-100%);
                    position: fixed;
                    height: 100vh;
                    z-index: 50;
                    top: 0;
                    left: 0;
                }
                .mobile-sidebar.open {
                    transform: translateX(0);
                }
                .overlay.active {
                    display: block;
                }
            }
        </style>

</head>
<body class="bg-white min-h-screen flex flex-col" style="font-family: 'Afacad', sans-serif;">


    {{ $slot }}

    
</body>
</html>