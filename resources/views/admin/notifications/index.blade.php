<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Notifications</h2>
    </x-slot>

    <div class="p-6">
        <div class="mb-4">
            <a href="{{ route('admin.notifications.create') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md">
                Create Notification
            </a>
        </div>

        <div class="overflow-hidden bg-white shadow rounded-lg divide-y">
            @forelse ($notifications as $n)
                <a href="{{ route('admin.notifications.show', $n) }}" class="block hover:bg-gray-50 p-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-500 uppercase">{{ $n->type }}</div>
                            <div class="font-medium">{{ $n->short_text }}</div>
                            <div class="text-xs text-gray-500">
                                Dest:
                                @if($n->destination_type === 'all')
                                    all users
                                @else
                                    user #{{ $n->destination_user_id }}
                                @endif
                                · Expires: {{ $n->expires_at ? $n->expires_at->toDayDateTimeString() : 'never' }}
                            </div>
                        </div>
                        <div class="text-xs text-gray-500">#{{ $n->id }}</div>
                    </div>
                </a>
            @empty
                <div class="p-6 text-gray-500">No notifications yet.</div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
