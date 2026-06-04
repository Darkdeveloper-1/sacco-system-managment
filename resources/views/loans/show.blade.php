<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-lg font-bold text-white">{{ substr($loan->member->name, 0, 1) }}</span>
                </div>
                <span>{{ __('Loan Details') }} — {{ $loan->member->name }}</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('loans.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                    Back to Loans
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-savings-50 border border-savings-200 text-savings-800 rounded-xl text-sm">
                <svg class="w-5 h-5 text-savings-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('info'))
            <div class="flex items-center gap-3 px-4 py-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-xl text-sm">
                <svg class="w-5 h-5 text-blue-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Loan Summary Card -->
        <div class="sacco-card overflow-hidden">
            <div class="bg-gradient-to-r from-loan-600 via-loan-500 to-loan-400 px-6 py-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">{{ substr($loan->member->name, 0, 1) }}</span>
                        </div>
                        <div class="text-white">
                            <h3 class="text-xl font-bold">Loan #{{ $loan->loan_id }}</h3>
                            <p class="text-loan-100 text-sm">{{ $loan->date->format('d M Y') }}</p>
                        </div>
                    </div>
                    <a href="{{ route('members.show', $loan->member) }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                        View Member
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-4 divide-x divide-gray-100">
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Loan Amount</p>
                    <p class="text-lg font-semibold text-loan-600">{{ number_format($loan->amount, 2) }} RWF</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Total Repaid</p>
                    <p class="text-lg font-semibold text-savings-600">{{ number_format($loan->totalRepaid(), 2) }} RWF</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Outstanding</p>
                    <p class="text-lg font-semibold {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }}">
                        {{ number_format($loan->outstandingBalance(), 2) }} RWF
                    </p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Status</p>
                    @if ($loan->isFullyRepaid())
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-savings-100 text-savings-700 rounded-full text-xs font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Fully Repaid
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-loan-100 text-loan-700 rounded-full text-xs font-semibold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                            Outstanding
                        </span>
                    @endif
                </div>
            </div>
            @if (!$loan->isFullyRepaid())
                <div class="px-5 py-3 bg-gray-50/50 border-t border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2 text-sm">
                            <span class="text-gray-500">Progress:</span>
                            @php $progress = $loan->amount > 0 ? min(100, ($loan->totalRepaid() / $loan->amount) * 100) : 0; @endphp
                            <span class="font-semibold text-gray-700">{{ number_format($progress, 1) }}% repaid</span>
                        </div>
                        <a href="{{ route('repayments.create', $loan) }}" class="sacco-btn-success text-xs">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Record Repayment
                        </a>
                    </div>
                    <div class="mt-3 w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                        <div class="bg-savings-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Repayment History -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Repayment History
                </h3>
                <a href="{{ route('repayments.create', $loan) }}" class="sacco-btn-success text-xs">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Record Repayment
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Notes</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @php $runningBalance = $loan->amount; @endphp
                        @forelse ($loan->repayments->sortByDesc('date') as $repayment)
                            @php $runningBalance -= $repayment->amount; @endphp
                            <tr class="hover:bg-savings-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ $repayment->repayment_id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $repayment->date->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-savings-600">{{ number_format($repayment->amount, 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $repayment->notes ?? '—' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('repayments.destroy', [$loan, $repayment]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this repayment record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-gray-500 font-medium">No repayments recorded yet</p>
                                    <a href="{{ route('repayments.create', $loan) }}" class="text-savings-600 hover:text-savings-700 text-sm mt-1 inline-block">Record the first repayment</a>
                                </td>
                            </tr>
                        @endforelse
                        @if ($loan->repayments->isNotEmpty())
                            <tr class="bg-savings-50 font-semibold">
                                <td colspan="2" class="px-6 py-3 text-sm text-gray-900">Total Repaid</td>
                                <td class="px-6 py-3 text-sm text-savings-700">{{ number_format($loan->totalRepaid(), 2) }} RWF</td>
                                <td colspan="2"></td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
