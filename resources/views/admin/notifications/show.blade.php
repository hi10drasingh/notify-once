<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Notification #{{ $notification->id }}</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="text-sm text-gray-500 uppercase">{{ $notification->type }}</div>
            <div class="text-2xl font-semibold">{{ $notification->short_text }}</div>
            <div class="text-sm text-gray-500 mt-2">
                Destination:
                @if($notification->destination_type === 'all')
                    all users
                @else
                    user #{{ $notification->destination_user_id }}
                @endif
                · Expires:
                {{ $notification->expires_at ? $notification->expires_at->toDayDateTimeString() : 'never' }}
            </div>
            <div class="text-sm text-gray-500 mt-1">
                Created by: #{{ $notification->created_by }} · {{ $notification->created_at->diffForHumans() }}
            </div>
        </div>

        <div>
            <a href="{{ route('admin.notifications.index') }}" class="text-indigo-600 hover:underline">← Back to list</a>
        </div>
    </div>
</x-app-layout>
