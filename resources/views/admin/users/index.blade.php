<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Users</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        <form method="GET" class="max-w-md">
            <div class="flex gap-2">
                <input type="text" name="q" value="{{ $q }}" placeholder="Search users by name or email" class="w-full rounded-md border-gray-300" />
                <button class="px-4 py-2 bg-gray-800 text-white rounded-md">Search</button>
            </div>
        </form>

        <div class="overflow-hidden bg-white shadow rounded-lg divide-y">
            @forelse ($users as $u)
                <div class="p-4 flex items-center justify-between">
                    <div>
                        <div class="font-medium">{{ $u->name }}</div>
                        <div class="text-sm text-gray-500">{{ $u->email }}</div>
                        <div class="text-xs text-gray-500">
                            Notifications: {{ $u->notifications_enabled ? 'enabled' : 'disabled' }}
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-gray-500">Unread</div>
                        <div class="text-2xl font-semibold">{{ $u->unread_count }}</div>
                        <form action="{{ route('admin.impersonate.start', $u) }}" method="POST" class="mt-2">
                            @csrf
                            <button class="px-3 py-1 text-sm bg-indigo-600 text-white rounded-md">
    +                            Impersonate
    +                        </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-gray-500">No users found.</div>
            @endforelse
        </div>

        <div>
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
