<x-app-layout>
    <x-slot name="header">
        {{ __('Edit Member') }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="sacco-card p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-sacco-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Edit: {{ $member->name }}</h3>
                    <p class="text-sm text-gray-500">Update member information</p>
                </div>
            </div>

            <form action="{{ route('members.update', $member) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="name" class="block mt-1.5 w-full sacco-input" type="text" name="name" :value="old('name', $member->name)" required autofocus />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone Number')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="phone" class="block mt-1.5 w-full sacco-input" type="text" name="phone" :value="old('phone', $member->phone)" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('members.index') }}" class="sacco-btn-outline">Cancel</a>
                    <button type="submit" class="sacco-btn-primary">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
