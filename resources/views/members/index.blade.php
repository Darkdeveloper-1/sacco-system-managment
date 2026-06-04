<x-app-layout>
    <x-slot name="header">
        {{ __('Members') }}
    </x-slot>

    <div class="space-y-6">
        @if (session('success'))
            <div class="flex items-center gap-3 px-4 py-3 bg-savings-50 border border-savings-200 text-savings-800 rounded-xl text-sm">
                <svg class="w-5 h-5 text-savings-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Header Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sacco-card px-5 py-4 flex items-center gap-4">
                <div class="p-3 bg-sacco-100 rounded-xl">
                    <svg class="w-6 h-6 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-900">{{ $members->total() }}</p>
                    <p class="text-xs text-gray-500">Total Members</p>
                </div>
            </div>
            <div class="sacco-card px-5 py-4 flex items-center gap-4">
                <div class="p-3 bg-savings-100 rounded-xl">
                    <svg class="w-6 h-6 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-savings-600">{{ $members->sum('savings_count') }}</p>
                    <p class="text-xs text-gray-500">Total Savings Entries</p>
                </div>
            </div>
            <div class="sacco-card px-5 py-4 flex items-center gap-4">
                <div class="p-3 bg-loan-100 rounded-xl">
                    <svg class="w-6 h-6 text-loan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-bold text-loan-600">{{ $members->sum('loans_count') }}</p>
                    <p class="text-xs text-gray-500">Total Loan Entries</p>
                </div>
            </div>
        </div>

        <!-- Members Table -->
        <div class="sacco-card overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900">All Members</h3>
                <a href="{{ route('members.create') }}" class="sacco-btn-primary text-xs">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Member
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">Phone</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">Savings</th>
                            <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">Loans</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider bg-gray-50/80">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($members as $member)
                            <tr class="hover:bg-sacco-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ $member->member_id }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('members.show', $member) }}" class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-sacco-100 rounded-full flex items-center justify-center">
                                            <span class="text-sm font-bold text-sacco-600">{{ substr($member->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 hover:text-sacco-600 transition-colors">{{ $member->name }}</p>
                                        </div>
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $member->phone }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="sacco-badge bg-savings-100 text-savings-700">{{ $member->savings_count }} entries</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="sacco-badge bg-loan-100 text-loan-700">{{ $member->loans_count }} entries</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('members.show', $member) }}" class="p-2 text-gray-400 hover:text-sacco-600 hover:bg-sacco-50 rounded-lg transition-all" title="View">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <a href="{{ route('members.edit', $member) }}" class="p-2 text-gray-400 hover:text-savings-600 hover:bg-savings-50 rounded-lg transition-all" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Delete this member and all related savings/loans?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Delete">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <p class="text-gray-500 font-medium">No members yet</p>
                                    <a href="{{ route('members.create') }}" class="text-sacco-600 hover:text-sacco-800 text-sm mt-1 inline-block">Add your first member</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $members->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
