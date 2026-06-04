<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-lg font-bold text-white">{{ substr($loan->member->name, 0, 1) }}</span>
                </div>
                <span>{{ __('Record Repayment') }} — {{ $loan->member->name }}</span>
            </div>
            <a href="{{ route('loans.show', $loan) }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                Back to Loan
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="sacco-card p-8">
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-savings-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Loan Repayment</h3>
                    <p class="text-sm text-gray-500">Record a repayment for this loan</p>
                </div>
            </div>

            <!-- Loan Summary -->
            <div class="grid grid-cols-3 gap-4 mb-6 p-4 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Loan Amount</p>
                    <p class="text-lg font-bold text-loan-600">{{ number_format($loan->amount, 2) }} RWF</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Already Repaid</p>
                    <p class="text-lg font-bold text-savings-600">{{ number_format($loan->totalRepaid(), 2) }} RWF</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Outstanding</p>
                    <p class="text-lg font-bold {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }}">
                        {{ number_format($loan->outstandingBalance(), 2) }} RWF
                    </p>
                </div>
            </div>

            <form action="{{ route('repayments.store', $loan) }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <x-input-label for="amount" :value="__('Repayment Amount (RWF)')" class="text-sm font-medium text-gray-700" />
                    <div class="mt-1.5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-sm">FRW</span>
                        </div>
                        <x-text-input id="amount" class="block w-full pl-12 sacco-input" type="number" step="0.01" min="0.01" max="{{ $loan->outstandingBalance() }}" name="amount" :value="old('amount')" required placeholder="50000" />
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Maximum: {{ number_format($loan->outstandingBalance(), 2) }} RWF (outstanding balance)</p>
                    <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="date" :value="__('Payment Date')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="date" class="block mt-1.5 w-full sacco-input" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="notes" :value="__('Notes (Optional)')" class="text-sm font-medium text-gray-700" />
                    <textarea id="notes" name="notes" rows="2" class="block mt-1.5 w-full sacco-input rounded-lg" placeholder="e.g. Cash payment, Mobile money, Bank transfer...">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('loans.show', $loan) }}" class="sacco-btn-outline">Cancel</a>
                    <button type="submit" class="sacco-btn-success">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Record Repayment
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
