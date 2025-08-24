<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Settings</h2>
    </x-slot>

    <div class="p-6 max-w-2xl space-y-6">
        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-md p-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('user.settings.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-center gap-3">
                <input id="notifications_enabled" name="notifications_enabled" type="checkbox" value="1"
                    class="rounded border-gray-300"
                    @checked(old('notifications_enabled', (int) $user->notifications_enabled)) />
                <label for="notifications_enabled" class="text-sm">Enable notifications</label>
                <input type="hidden" name="notifications_enabled" value="0">
            </div>
            @error('notifications_enabled') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

            <div>
                <label class="block text-sm font-medium">Email</label>
                <input name="email" type="email" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('email', $user->email) }}">
                @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Phone (mobile)</label>
                <input name="phone" type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210">
                @error('phone') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                @if($user->phone_e164)
                    <p class="text-xs text-gray-500 mt-1">Stored (E.164): {{ $user->phone_e164 }}</p>
                @endif
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Save</button>
                <a href="{{ route('home') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
