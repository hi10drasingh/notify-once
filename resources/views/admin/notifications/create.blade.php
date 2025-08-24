<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Create Notification</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('admin.notifications.store') }}" method="POST" class="space-y-6 max-w-2xl">
            @csrf

            <div>
                <label class="block text-sm font-medium">Type</label>
                <select name="type" class="mt-1 block w-full rounded-md border-gray-300">
                    <option value="marketing">Marketing</option>
                    <option value="invoices">Invoices</option>
                    <option value="system">System</option>
                </select>
                @error('type') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium">Short text</label>
                <input name="short_text" type="text" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('short_text') }}" maxlength="255">
                @error('short_text') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Destination</label>
                    <select name="destination_type" id="destType" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="all" @selected(old('destination_type')==='all')>all</option>
                        <option value="user" @selected(old('destination_type')==='user')>user</option>
                    </select>
                    @error('destination_type') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div id="destUserWrap" class="@if(old('destination_type')!=='user') hidden @endif">
                    <label class="block text-sm font-medium">User</label>
                    <select name="destination_user_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">-- Select user --</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(old('destination_user_id')==$u->id)>
                                {{ $u->name }} ({{ $u->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('destination_user_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Expires at (optional)</label>
                <input name="expires_at" type="datetime-local" class="mt-1 block w-full rounded-md border-gray-300" value="{{ old('expires_at') }}">
                @error('expires_at') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-md">Create</button>
                <a href="{{ route('admin.notifications.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        const destType = document.getElementById('destType');
        const destUserWrap = document.getElementById('destUserWrap');
        function toggleUser() {
            destUserWrap.classList.toggle('hidden', destType.value !== 'user');
        }
        destType?.addEventListener('change', toggleUser); toggleUser();
    </script>
</x-app-layout>
