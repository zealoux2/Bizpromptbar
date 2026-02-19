<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>{{ $title ?? config('app.name') }}</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

<!----------ICONS----------------->
<script src="https://kit.fontawesome.com/d6e23de10c.js" crossorigin="anonymous"></script>


<style>
    :root {
        --mainColor: #78350F;
        --secColor: #92400E;
        --terColor:rgba(255, 247, 243, 0.38);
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

    .btn-primary {
        position: relative;
        padding: 12px 20px;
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

    .btn-primary:disabled,
    .btn-primary[disabled] {
        cursor: not-allowed;
        opacity: 0.5;
        pointer-events: none;
    }

    /* prevent hover animation when disabled */
    .btn-primary:disabled:hover {
        box-shadow: none;
        color: var(--mainColor);
    }

    
    .btn-secondary {
        position: relative;
        padding: 12px 20px;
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

   
    .btn-secondary:disabled,
    .btn-secondary[disabled] {
        cursor: not-allowed;
        opacity: 0.5;
        pointer-events: none;
    }

    /* prevent hover animation when disabled */
    .btn-secondary:disabled:hover {
        box-shadow: none;
        color: var(--mainColor);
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

    
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #9ca3af; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #6b7280; }
</style>

<style>
    [x-cloak] { display: none !important; }
</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>





{{-- ERROR MODAL --}}
@if (session()->has('error'))
    <div 
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 9000)"
        x-show="show"
        x-transition.opacity
        @click="show = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40"
    >
        <div 
            class="bg-white text-red-700 border border-red-300 max-w-md w-full px-6 py-5 rounded-xl shadow-xl text-center"
            @click.away="show = false"
            x-transition.scale
        >
            <div class="flex justify-center mb-3">
                {{-- Error Icon --}}
                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856C20.403 19 21 18.403 21 17.656V6.344C21 5.597 20.403 5 19.656 5H4.344C3.597 5 3 5.597 3 6.344v11.312C3 18.403 3.597 19 4.344 19z" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold mb-1">Error</h2>
            <p>{{ session('error') }}</p>
        </div>
    </div>
@endif

{{-- SUCCESS MODAL --}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-cloak x-init="setTimeout(() => show = false, 9000)" x-transition.opacity @click="show = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/30 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white w-11/12 max-w-md rounded-xl shadow-2xl overflow-hidden transition-all duration-300 transform">
            <div class="flex justify-between items-center bg-white px-6 py-4 border-b border-green-200">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-info-circle text-green-500 text-xl"></i>
                    <h2 class="text-xl font-semibold text-green-600">Notice</h2>
                </div>
                <button @click="show = false" class="text-green-400 hover:text-green-600 transition-colors duration-200">
                    <i class="fas fa-times-circle text-xl"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="flex items-start space-x-4">
                    <div>
                        <p class="text-gray-700 font-medium text-base">{{ session('success') }}</p>

                        <p class="text-gray-500 text-sm mt-2">This message is system-generated based on your recent action.</p>
                    </div>
                </div>
            </div>
            <div class="bg-green-50 px-6 py-4 flex justify-end space-x-3">
                <button @click="show = false"
                    class="px-5 py-2.5 rounded-lg bg-green-500 hover:bg-green-600 text-white font-medium transition-colors duration-200 flex items-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Dismiss</span>
                </button>
            </div>
        </div>
    </div>
@endif