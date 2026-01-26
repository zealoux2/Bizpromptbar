<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/d6e23de10c.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css?family=Afacad" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    

    <meta property="og:title" content="Awesome Product Name" />
    <meta property="og:description" content="Check out this amazing product!" />
    <meta property="og:image" content="https://yourdomain.com/products/images/product.jpg" />
    <meta property="og:url" content="https://yourdomain.com/product/slug-or-id" />
    <meta property="og:type" content="website" />

    <style>
        :root {
            --mainColor: #78350F;
            --secColor: #92400E;
            --bgColor: #faf9f7;
            --fourthColor: #D8E3E7;
            --blkColor: #151515;

            /* Updated gradients */
            --gradient-left: linear-gradient(262.01deg, #126E82 -12.43%, #7B9197 45.32%, #126E81 125.28%);
            --gradient-right: linear-gradient(262.01deg, #126E81 -7.22%, #7B9197 72.74%, #126E82 130.49%);
            --gradient-bottom: linear-gradient(230deg, #126E82 62%, #5e7379 75.68%);
            --gradient-footer: linear-gradient(180deg, #126E82 46.04%, #7B9197 84.68%, #126E81 130.31%);
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--bgColor);
        }

        /* From Uiverse.io by adamgiebl */ 
        .btn-primary {
            position: relative;
            padding: 15px 25px;
            text-align: center;
            font-size: 16px;
            letter-spacing: 1px;
            text-decoration: none;
            color: var(--mainColor);
            background: transparent;
            cursor: pointer;
            transition: ease-out 0.5s;
            border: 2px solid var(--mainColor);
            border-radius: 10px;
            box-shadow: inset 0 0 0 0 var(--mainColor);
        }

        .btn-primary:hover {
            color: white;
            box-shadow: inset 0 -100px 0 0 var(--mainColor);
        }

        .btn-primary:active {
            transform: scale(0.9);
        }

        
        .btn-secondary {
            position: relative;
            padding: 15px 25px;
            text-align: center;
            font-size: 16px;
            letter-spacing: 1px;
            text-decoration: none;
            color: var(--bgColor);
            background: var(--mainColor);
            cursor: pointer;
            transition: ease-out 0.5s;
            border: 2px solid var(--mainColor);
            border-radius: 10px;
            box-shadow: inset 0 0 0 0 var(--bgColor);
        }

        .btn-secondary:hover {
            color: var(--mainColor);
            box-shadow: inset 0 -100px 0 0 var(--bgColor);
        }

    


        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        .notification-enter {
            animation: slideIn 0.3s ease-out forwards;
        }
        .notification-exit {
            animation: slideOut 0.3s ease-in forwards;
        }
    </style>

</head>
<body class="bg-white min-h-screen flex flex-col" style="font-family: 'Afacad', sans-serif;">


    {{ $slot }}

    
</body>
</html>