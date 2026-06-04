<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>My Account — SACCO System</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="min-h-screen">
            <!-- Member Nav -->
            <nav class="bg-savings-700 shadow-lg sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16 items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-savings-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-white">SACCO Member Portal</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-sm text-white/80">
                                <span class="hidden sm:inline">{{ $member->name }}</span>
                            </div>
                            <form method="POST" action="{{ route('member.logout') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-white/20 hover:bg-white/30 text-white rounded-lg text-sm font-medium transition-colors">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Gradient Header -->
            <div class="bg-gradient-to-r from-savings-700 via-savings-600 to-savings-500">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-white/20 rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-white">{{ substr($member->name, 0, 1) }}</span>
                        </div>
                        <div class="text-white">
                            <h1 class="text-2xl font-bold">Welcome, {{ $member->name }}</h1>
                            <p class="text-savings-100 text-sm">Member ID: #{{ $member->member_id }} &middot; {{ $member->phone }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
                @if (session('success'))
                    <div class="flex items-center gap-3 px-4 py-3 bg-savings-50 border border-savings-200 text-savings-800 rounded-xl text-sm">
                        <svg class="w-5 h-5 text-savings-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Summary Cards -->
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
                        <p class="text-2xl font-bold mt-1 {{ $net >= 0 ? 'text-savings-600' : 'text-red-600' }}">{{ number_format($net, 2) }} RWF</p>
                    </div>
                </div>

                <!-- Savings Statement -->
                <div class="sacco-card overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            My Savings
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="sacco-table">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3">Date</th>
                                    <th class="px-6 py-3">Description</th>
                                    <th class="px-6 py-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($member->savings->sortByDesc('date') as $saving)
                                    <tr class="hover:bg-savings-50/50 transition-colors">
                                        <td class="px-6 py-3 text-sm text-gray-600">{{ $saving->date->format('d M Y') }}</td>
                                        <td class="px-6 py-3 text-sm text-gray-700">Savings Deposit</td>
                                        <td class="px-6 py-3 text-sm text-savings-600 text-right font-medium">+{{ number_format($saving->amount, 2) }} RWF</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-12 text-center">
                                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <p class="text-gray-400">No savings recorded yet</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Loans Statement -->
                <div class="sacco-card overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                            My Loans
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
                        @forelse ($member->loans->sortByDesc('date') as $loan)
                            <tr class="hover:bg-loan-50/50 transition-colors">
                                <td class="px-6 py-3 text-sm text-gray-600">{{ $loan->date->format('d M Y') }}</td>
                                <td class="px-6 py-3 text-sm text-gray-700">Loan Disbursement</td>
                                <td class="px-6 py-3 text-sm text-loan-600 text-right font-medium">{{ number_format($loan->amount, 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm text-savings-600 text-right font-medium">{{ number_format($loan->totalRepaid(), 2) }} RWF</td>
                                <td class="px-6 py-3 text-sm {{ $loan->isFullyRepaid() ? 'text-savings-600' : 'text-red-600' }} text-right font-medium">{{ number_format($loan->outstandingBalance(), 2) }} RWF</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                            <p class="text-gray-400">No loans recorded yet</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="text-center text-sm text-gray-400 py-4">
                    Contact the SACCO office for any questions about your account.
                </div>
                <div class="text-center text-xs text-gray-400 pb-4">
                    Made by Developer UWASE Gentille
                </div>
            </div>
        </div>
    </body>
</html>
