<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Notifications</h2>
    </x-slot>

    <div class="p-6">
        <div class="mb-4 flex items-center justify-between gap-4 flex-wrap">
            <a href="{{ route('admin.notifications.create') }}"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md">
                Create Notification
            </a>

            <!-- Filters -->
            <form method="GET" class="flex items-center gap-2 flex-wrap">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Search text" class="rounded-md border-gray-300">

                <select name="type" class="rounded-md border-gray-300">
                    <option value="">Type: any</option>
                    @foreach (['marketing','invoices','system'] as $t)
                        <option value="{{ $t }}" @selected(($type ?? '')===$t)>{{ $t }}</option>
                    @endforeach
                </select>

                <select name="destination" class="rounded-md border-gray-300">
                    <option value="">Destination: any</option>
                    @foreach (['all','user'] as $d)
                        <option value="{{ $d }}" @selected(($dest ?? '')===$d)>{{ $d }}</option>
                    @endforeach
                </select>

                <select name="status" class="rounded-md border-gray-300">
                    @foreach (['active','expired','all'] as $s)
                        <option value="{{ $s }}" @selected(($status ?? 'active')===$s)>
                            Status: {{ $s }}
                        </option>
                    @endforeach
                </select>

                <button class="px-3 py-2 bg-gray-800 text-white rounded-md">Apply</button>
                <a href="{{ route('admin.notifications.index') }}" class="px-3 py-2 bg-gray-100 rounded-md">Reset</a>
            </form>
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
