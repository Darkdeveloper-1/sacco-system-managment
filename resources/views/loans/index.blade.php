<x-app-layout>
    <x-slot name="header">
        {{ __('Loan Records') }}
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-savings-50 border border-savings-200 text-savings-800 rounded-xl text-sm">
                <svg class="w-5 h-5 text-savings-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    All Loans
                </h3>
                <a href="{{ route('loans.create') }}" class="sacco-btn-warning text-xs">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Record Loan
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Member</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Repaid</th>
                            <th class="px-6 py-3">Outstanding</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($loans as $loan)
                            <tr class="hover:bg-loan-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ $loan->loan_id }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('members.show', $loan->member) }}" class="flex items-center gap-2 text-sm font-medium text-gray-900 hover:text-sacco-600">
                                        <div class="w-8 h-8 bg-sacco-100 rounded-full flex items-center justify-center">
                                            <span class="text-xs font-bold text-sacco-600">{{ substr($loan->member->name, 0, 1) }}</span>
                                        </div>
                                        {{ $loan->member->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-loan-600">{{ number_format($loan->amount, 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-savings-600">{{ number_format($loan->totalRepaid(), 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }}">
                                        {{ number_format($loan->outstandingBalance(), 2) }} RWF
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $loan->date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('loans.show', $loan) }}" class="p-2 text-gray-400 hover:text-sacco-600 hover:bg-sacco-50 rounded-lg transition-all" title="View Repayments">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </a>
                                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="inline" onsubmit="return confirm('Delete this loan record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                    <p class="text-gray-500 font-medium">No loan records found</p>
                                    <a href="{{ route('loans.create') }}" class="text-loan-600 hover:text-loan-700 text-sm mt-1 inline-block">Record your first loan</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $loans->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
