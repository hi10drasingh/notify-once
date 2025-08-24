@props(['count' => 0])

<a href="{{ route('user.notifications.index') }}"
class="relative inline-flex items-center justify-center h-10 w-10 rounded-full hover:bg-gray-100"
title="Notifications">
    <!-- Bell icon (Heroicons-like) -->
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.857 17.082A4.5 4.5 0 0112 18a4.5 4.5 0 01-2.857-.918M6 8a6 6 0 1112 0c0 7 3 7 3 7H3s3 0 3-7z"/>
    </svg>

    @if($count > 0)
        <span class="absolute -top-1 -right-1 inline-flex items-center justify-center text-xs font-semibold px-2 py-0.5 rounded-full bg-red-600 text-white z-10">
            {{ $count > 99 ? '99+' : $count }}
        </span>
    @endif
</a>
