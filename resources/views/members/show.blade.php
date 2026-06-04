<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-lg font-bold text-white">{{ substr($member->name, 0, 1) }}</span>
                </div>
                <span>{{ $member->name }}</span>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('members.edit', $member) }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                    Edit Member
                </a>
                <a href="{{ route('members.index') }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                    Back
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

        <!-- Member Profile Card -->
        <div class="sacco-card overflow-hidden">
            <div class="bg-sacco-gradient px-6 py-8">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                        <span class="text-2xl font-bold text-white">{{ substr($member->name, 0, 1) }}</span>
                    </div>
                    <div class="text-white">
                        <h3 class="text-xl font-bold">{{ $member->name }}</h3>
                        <p class="text-sacco-200 text-sm">Member #{{ $member->member_id }}</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-x divide-gray-100">
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Phone</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $member->phone }}</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Total Savings</p>
                    <p class="text-lg font-semibold text-savings-600">{{ number_format($member->savings->sum('amount'), 2) }} RWF</p>
                </div>
                <div class="p-5 text-center">
                    <p class="text-sm text-gray-500 mb-1">Total Loans</p>
                    <p class="text-lg font-semibold text-loan-600">{{ number_format($member->loans->sum('amount'), 2) }} RWF</p>
                </div>
            </div>
            <div class="px-5 py-3 bg-gray-50/50 border-t border-gray-100">
                <div class="flex items-center gap-2 text-sm">
                    <span class="text-gray-500">Net Position:</span>
                    @php $net = $member->savings->sum('amount') - $member->loans->sum('amount'); @endphp
                    <span class="font-bold {{ $net >= 0 ? 'text-savings-600' : 'text-red-600' }}">
                        {{ number_format($net, 2) }} RWF
                    </span>
                </div>
            </div>
        </div>

        <!-- Savings Section -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Savings Records
                </h3>
                <a href="{{ route('savings.create', ['member_id' => $member->member_id]) }}" class="sacco-btn-success text-xs">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Saving
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($member->savings as $saving)
                            <tr class="hover:bg-savings-50/50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $saving->date->format('d M Y') }}</td>
                                <td class="px-6 py-3">
                                    <span class="font-semibold text-savings-600">{{ number_format($saving->amount, 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <form action="{{ route('savings.destroy', $saving) }}" method="POST" class="inline" onsubmit="return confirm('Delete this saving record?');">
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
                                <td colspan="3" class="px-6 py-10 text-center text-gray-400">No savings recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Loans Section -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Loan Records
                </h3>
                <a href="{{ route('loans.create', ['member_id' => $member->member_id]) }}" class="sacco-btn-warning text-xs">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Loan
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>                            <tr>
                                <th class="px-6 py-3">Date</th>
                                <th class="px-6 py-3">Amount</th>
                                <th class="px-6 py-3">Repaid</th>
                                <th class="px-6 py-3">Outstanding</th>
                                <th class="px-6 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($member->loans as $loan)
                            <tr class="hover:bg-loan-50/50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->date->format('d M Y') }}</td>
                                <td class="px-6 py-3">
                                    <span class="font-semibold text-loan-600">{{ number_format($loan->amount, 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-3">
                                    <span class="font-semibold text-savings-600">{{ number_format($loan->totalRepaid(), 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-3">
                                    <span class="font-semibold {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }}">
                                        {{ number_format($loan->outstandingBalance(), 2) }} RWF
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('loans.show', $loan) }}" class="p-1.5 text-gray-400 hover:text-sacco-600 hover:bg-sacco-50 rounded-lg transition-colors" title="View Repayments">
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
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400">No loans recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
