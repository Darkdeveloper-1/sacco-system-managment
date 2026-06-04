<x-app-layout>
    <x-slot name="header">
        {{ __('Savings Records') }}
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
                    <svg class="w-5 h-5 text-savings-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    All Savings
                </h3>
                <a href="{{ route('savings.create') }}" class="sacco-btn-success text-xs">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Record Saving
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="sacco-table">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Member</th>
                            <th class="px-6 py-3">Amount</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($savings as $saving)
                            <tr class="hover:bg-savings-50/50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500 font-mono">#{{ $saving->saving_id }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('members.show', $saving->member) }}" class="flex items-center gap-2 text-sm font-medium text-gray-900 hover:text-sacco-600">
                                        <div class="w-8 h-8 bg-sacco-100 rounded-full flex items-center justify-center">
                                            <span class="text-xs font-bold text-sacco-600">{{ substr($saving->member->name, 0, 1) }}</span>
                                        </div>
                                        {{ $saving->member->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-semibold text-savings-600">{{ number_format($saving->amount, 2) }} RWF</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $saving->date->format('d M Y') }}</td>
                                <td class="px-6 py-4 text-right">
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
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="text-gray-500 font-medium">No savings records found</p>
                                    <a href="{{ route('savings.create') }}" class="text-savings-600 hover:text-savings-700 text-sm mt-1 inline-block">Record your first saving</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $savings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
