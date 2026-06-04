<x-app-layout>
    <x-slot name="header">
        {{ __('Record a Loan') }}
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="sacco-card p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-loan-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-loan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">New Loan Disbursement</h3>
                    <p class="text-sm text-gray-500">Record a loan disbursement to a member</p>
                </div>
            </div>

            <form action="{{ route('loans.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="member_id" :value="__('Member')" class="text-sm font-medium text-gray-700" />
                    <select id="member_id" name="member_id" class="block mt-1.5 w-full sacco-select" required>
                        <option value="">-- Select Member --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->member_id }}" {{ old('member_id', $selectedMemberId) == $member->member_id ? 'selected' : '' }}>
                                {{ $member->name }} ({{ $member->phone }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('member_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="amount" :value="__('Amount (RWF)')" class="text-sm font-medium text-gray-700" />
                    <div class="mt-1.5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-sm">FRW</span>
                        </div>
                        <x-text-input id="amount" class="block w-full pl-12 sacco-input" type="number" step="0.01" min="0.01" name="amount" :value="old('amount')" required placeholder="200000" />
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="date" :value="__('Date')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="date" class="block mt-1.5 w-full sacco-input" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('loans.index') }}" class="sacco-btn-outline">Cancel</a>
                    <button type="submit" class="sacco-btn-warning">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Record Loan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
