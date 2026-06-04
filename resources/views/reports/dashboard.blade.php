<x-app-layout>
    <x-slot name="header">
        {{ __('Financial Dashboard') }}
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-savings-50 border border-savings-200 text-savings-800 rounded-xl text-sm">
                <svg class="w-5 h-5 text-savings-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="sacco-stat-card bg-gradient-to-br from-white to-blue-50 border-l-4 border-l-sacco-500">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label">Total Members</p>
                        <p class="stat-value text-sacco-700">{{ $totalMembers }}</p>
                    </div>
                    <div class="stat-icon bg-sacco-100 text-sacco-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-gray-500">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <a href="{{ route('members.index') }}" class="text-sacco-600 hover:text-sacco-800 font-medium">View all members &rarr;</a>
                </div>
            </div>

            <div class="sacco-stat-card bg-gradient-to-br from-white to-savings-50 border-l-4 border-l-savings-500">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label">Total Savings</p>
                        <p class="stat-value text-savings-600">{{ number_format($totalSavings, 2) }} <span class="text-lg font-medium text-gray-400">RWF</span></p>
                    </div>
                    <div class="stat-icon bg-savings-100 text-savings-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-gray-500">
                    <svg class="w-4 h-4 mr-1 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>Total funds collected</span>
                </div>
            </div>

            <div class="sacco-stat-card bg-gradient-to-br from-white to-loan-50 border-l-4 border-l-loan-500">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="stat-label">Total Loans Issued</p>
                        <p class="stat-value text-loan-600">{{ number_format($totalLoans, 2) }} <span class="text-lg font-medium text-gray-400">RWF</span></p>
                    </div>
                    <div class="stat-icon bg-loan-100 text-loan-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-xs text-gray-500">
                    <svg class="w-4 h-4 mr-1 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    <span>Total funds disbursed</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="sacco-card p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
                <span class="text-xs text-gray-400">Frequently used tasks</span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <a href="{{ route('admin.create') }}?type=member" class="flex flex-col items-center gap-2 p-4 bg-sacco-50 rounded-xl hover:bg-sacco-100 transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-6 h-6 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-sacco-700">New Member</span>
                </a>
                <a href="{{ route('admin.create') }}?type=saving" class="flex flex-col items-center gap-2 p-4 bg-savings-50 rounded-xl hover:bg-savings-100 transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-6 h-6 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                    <span class="text-xs font-medium text-savings-700">Record Saving</span>
                </a>
                <a href="{{ route('admin.create') }}?type=loan" class="flex flex-col items-center gap-2 p-4 bg-loan-50 rounded-xl hover:bg-loan-100 transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-6 h-6 text-loan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    </div>
                    <span class="text-xs font-medium text-loan-700">Record Loan</span>
                </a>
                <a href="{{ route('members.index') }}" class="flex flex-col items-center gap-2 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors group">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">All Members</span>
                </a>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="sacco-card">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Recent Savings
                            </span>
                        </h3>
                        <a href="{{ route('savings.index') }}" class="text-xs text-savings-600 hover:text-savings-700 font-medium">View all &rarr;</a>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($recentSavings as $saving)
                        <div class="flex items-center justify-between px-6 py-3 hover:bg-savings-50/50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-savings-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $saving->member->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $saving->date->format('d M Y') }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-savings-600">+{{ number_format($saving->amount, 2) }} RWF</span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-sm text-gray-400">No savings recorded yet</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="sacco-card">
                <div class="px-6 py-4 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-loan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                Recent Loans
                            </span>
                        </h3>
                        <a href="{{ route('loans.index') }}" class="text-xs text-loan-600 hover:text-loan-700 font-medium">View all &rarr;</a>
                    </div>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse ($recentLoans as $loan)
                        <div class="flex items-center justify-between px-6 py-3 hover:bg-loan-50/50 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-loan-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-loan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $loan->member->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $loan->date->format('d M Y') }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-semibold text-loan-600">{{ number_format($loan->amount, 2) }} RWF</span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                            <p class="text-sm text-gray-400">No loans recorded yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
