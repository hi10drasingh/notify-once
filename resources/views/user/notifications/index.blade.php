<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">My Notifications</h2>
    </x-slot>

    <div class="p-6 space-y-6">

        @if($disabled ?? false)
            <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-md p-4">
                Notifications are disabled in your settings.
            </div>
        @else
            <!-- Tabs -->
            <div class="flex gap-2">
                <a href="{{ route('user.notifications.index', ['tab' => 'unread']) }}" class="px-3 py-1.5 rounded-md text-sm {{ $tab === 'unread' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Unread
                </a>
                <a href="{{ route('user.notifications.index', ['tab' => 'all']) }}" class="px-3 py-1.5 rounded-md text-sm {{ $tab === 'all' ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    All
                </a>
            </div>

            <!-- List -->
            <div class="bg-white shadow rounded-lg divide-y">
                @forelse($notifications as $n)
                    @php $isRead = (int)($n->read_count ?? 0) > 0; @endphp
                    <div class="p-4 flex items-start justify-between gap-4">
                        <div>
                            <div class="text-xs uppercase text-gray-500">{{ $n->type }}</div>
                            <div class="font-medium">{{ $n->short_text }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                Expires: {{ $n->expires_at ? $n->expires_at->toDayDateTimeString() : 'never' }}
                                @if($n->destination_type === 'user')
                                    · Targeted to you
                                @else
                                    · For all users
                                @endif
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $isRead ? 'bg-gray-200 text-gray-700' : 'bg-green-600 text-white' }}">
                                {{ $isRead ? 'Read' : 'Unread' }}
                            </span>

                            {{-- Next commit will implement this route --}}
                            @if(! $isRead)
                                <form action="{{ route('user.notifications.mark-read', $n->id) }}" method="POST">
                                    @csrf
                                    <button class="px-3 py-1 text-sm bg-indigo-600 text-white rounded-md">
                                        Mark read
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-gray-500">No notifications{{ $tab === 'unread' ? ' to read' : '' }}.</div>
                @endforelse
            </div>

            <div>
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
