<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-lg font-bold text-white">{{ substr($member->name, 0, 1) }}</span>
                </div>
                <span>{{ __('Member Statement') }}: {{ $member->name }}</span>
            </div>
            <a href="{{ route('members.show', $member) }}" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                Back to Member
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="sacco-card p-5 border-l-4 border-l-savings-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Savings</p>
                <p class="text-2xl font-bold text-savings-600 mt-1">{{ number_format($member->savings->sum('amount'), 2) }} RWF</p>
            </div>
            <div class="sacco-card p-5 border-l-4 border-l-loan-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Loans</p>
                <p class="text-2xl font-bold text-loan-600 mt-1">{{ number_format($member->loans->sum('amount'), 2) }} RWF</p>
            </div>
            <div class="sacco-card p-5 border-l-4 border-l-savings-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Repaid</p>
                <p class="text-2xl font-bold text-savings-600 mt-1">{{ number_format($member->loans->sum(fn($l) => $l->totalRepaid()), 2) }} RWF</p>
            </div>
            <div class="sacco-card p-5 border-l-4 border-l-sacco-500">
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Net Position</p>
                @php $totalLoans = $member->loans->sum('amount'); $totalRepaid = $member->loans->sum(fn($l) => $l->totalRepaid()); $outstanding = $totalLoans - $totalRepaid; $net = $member->savings->sum('amount') - $outstanding; @endphp
                <p class="text-2xl font-bold mt-1 {{ $net >= 0 ? 'text-savings-600' : 'text-red-600' }}">
                    {{ number_format($net, 2) }} RWF
                </p>
            </div>
        </div>

        <!-- Savings Statement -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Savings Statement
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3 text-right">Amount</th>
                            <th class="px-6 py-3 text-right">Running Balance</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @php $balance = 0; @endphp
                        @forelse ($member->savings->sortBy('date') as $saving)
                            @php $balance += $saving->amount; @endphp
                            <tr class="hover:bg-savings-50/50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $saving->date->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">Savings Deposit</td>
                                <td class="px-6 py-3 text-sm text-savings-600 text-right font-medium">+{{ number_format($saving->amount, 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm text-gray-900 text-right font-medium">{{ number_format($balance, 2) }} RWF</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-400">No savings records.</td>
                            </tr>
                        @endforelse
                        @if ($member->savings->isNotEmpty())
                            <tr class="bg-savings-50 font-semibold">
                                <td colspan="2" class="px-6 py-3 text-sm text-gray-900">Total</td>
                                <td class="px-6 py-3 text-sm text-savings-700 text-right">{{ number_format($member->savings->sum('amount'), 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm text-savings-700 text-right">{{ number_format($balance, 2) }} RWF</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Loans Statement -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    Loans Statement
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Description</th>
                            <th class="px-6 py-3 text-right">Amount</th>
                            <th class="px-6 py-3 text-right">Repaid</th>
                            <th class="px-6 py-3 text-right">Outstanding</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($member->loans->sortBy('date') as $loan)
                            @php $repaid = $loan->totalRepaid(); $outstanding = $loan->outstandingBalance(); @endphp
                            <tr class="hover:bg-loan-50/50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->date->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">Loan Disbursement</td>
                                <td class="px-6 py-3 text-sm text-loan-600 text-right font-medium">{{ number_format($loan->amount, 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm text-savings-600 text-right font-medium">{{ number_format($repaid, 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }} text-right font-medium">{{ number_format($outstanding, 2) }} RWF</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-400">No loan records.</td>
                            </tr>
                        @endforelse
                        @if ($member->loans->isNotEmpty())
                            <tr class="bg-loan-50 font-semibold">
                                <td colspan="2" class="px-6 py-3 text-sm text-gray-900">Total</td>
                                <td class="px-6 py-3 text-sm text-loan-700 text-right">{{ number_format($member->loans->sum('amount'), 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm text-savings-700 text-right">{{ number_format($member->loans->sum(fn($l) => $l->totalRepaid()), 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm {{ $member->loans->sum(fn($l) => $l->outstandingBalance()) > 0 ? 'text-red-600' : 'text-savings-600' }} text-right font-medium">{{ number_format($member->loans->sum(fn($l) => $l->outstandingBalance()), 2) }} RWF</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
