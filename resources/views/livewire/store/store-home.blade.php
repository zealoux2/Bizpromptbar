<div class="text-center py-10">
    <h1 class="text-3xl font-bold text-gray-800">
        Welcome to {{ $activeBar->name ?? 'Our Bar' }}
    </h1>
    <p class="mt-4 text-gray-500">
        This is the homepage for {{ $activeBar->subdomain ?? 'your bar' }}.
    </p>
</div>
