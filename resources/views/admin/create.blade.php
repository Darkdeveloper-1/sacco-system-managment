<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                <span>{{ __('Add New Record') }}</span>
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

        <!-- Quick tab-like navigation -->
        <div class="flex gap-2" x-data="{ tab: '{{ request('type', 'member') }}' }">
            <button @click="tab = 'member'" :class="tab === 'member' ? 'bg-sacco-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-50'" class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold transition-all sacco-card border-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                New Member
            </button>
            <button @click="tab = 'saving'" :class="tab === 'saving' ? 'bg-savings-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-50'" class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold transition-all sacco-card border-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                New Saving
            </button>
            <button @click="tab = 'loan'" :class="tab === 'loan' ? 'bg-loan-600 text-white shadow-lg' : 'bg-white text-gray-600 hover:bg-gray-50'" class="flex items-center gap-2 px-5 py-3 rounded-xl text-sm font-semibold transition-all sacco-card border-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                New Loan
            </button>
        </div>

        <!-- Member Form -->
        <div x-show="tab === 'member'" class="sacco-card p-8" x-transition>
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-sacco-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">New Member</h3>
                    <p class="text-sm text-gray-500">Register a new SACCO member</p>
                </div>
            </div>
            <form action="{{ route('members.store') }}" method="POST" class="space-y-5 max-w-lg">
                @csrf
                <div>
                    <x-input-label for="name" :value="__('Full Name')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="name" class="block mt-1.5 w-full sacco-input" type="text" name="name" :value="old('name')" required placeholder="e.g. Jean Pierre Habimana" />
                </div>
                <div>
                    <x-input-label for="phone" :value="__('Phone Number')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="phone" class="block mt-1.5 w-full sacco-input" type="text" name="phone" :value="old('phone')" required placeholder="e.g. 0788123456" />
                </div>
                <div>
                    <button type="submit" class="sacco-btn-primary">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Member
                    </button>
                </div>
            </form>
        </div>

        <!-- Saving Form -->
        <div x-show="tab === 'saving'" class="sacco-card p-8" x-transition>
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-savings-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">New Saving Deposit</h3>
                    <p class="text-sm text-gray-500">Record a savings deposit for a member</p>
                </div>
            </div>
            <form action="{{ route('savings.store') }}" method="POST" class="space-y-5 max-w-lg">
                @csrf
                <div>
                    <x-input-label for="saving_member_id" :value="__('Member')" class="text-sm font-medium text-gray-700" />
                    <select id="saving_member_id" name="member_id" class="block mt-1.5 w-full sacco-select" required>
                        <option value="">-- Select Member --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->member_id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="saving_amount" :value="__('Amount (RWF)')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="saving_amount" class="block mt-1.5 w-full sacco-input" type="number" step="0.01" min="0.01" name="amount" :value="old('amount')" required placeholder="50000" />
                </div>
                <div>
                    <x-input-label for="saving_date" :value="__('Date')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="saving_date" class="block mt-1.5 w-full sacco-input" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                </div>
                <div>
                    <button type="submit" class="sacco-btn-success">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Record Saving
                    </button>
                </div>
            </form>
        </div>

        <!-- Loan Form -->
        <div x-show="tab === 'loan'" class="sacco-card p-8" x-transition>
            <div class="flex items-center gap-3 mb-6 pb-6 border-b border-gray-100">
                <div class="w-12 h-12 bg-loan-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-loan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">New Loan Disbursement</h3>
                    <p class="text-sm text-gray-500">Record a loan disbursement to a member</p>
                </div>
            </div>
            <form action="{{ route('loans.store') }}" method="POST" class="space-y-5 max-w-lg">
                @csrf
                <div>
                    <x-input-label for="loan_member_id" :value="__('Member')" class="text-sm font-medium text-gray-700" />
                    <select id="loan_member_id" name="member_id" class="block mt-1.5 w-full sacco-select" required>
                        <option value="">-- Select Member --</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->member_id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="loan_amount" :value="__('Amount (RWF)')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="loan_amount" class="block mt-1.5 w-full sacco-input" type="number" step="0.01" min="0.01" name="amount" :value="old('amount')" required placeholder="200000" />
                </div>
                <div>
                    <x-input-label for="loan_date" :value="__('Date')" class="text-sm font-medium text-gray-700" />
                    <x-text-input id="loan_date" class="block mt-1.5 w-full sacco-input" type="date" name="date" :value="old('date', date('Y-m-d'))" required />
                </div>
                <div>
                    <button type="submit" class="sacco-btn-warning">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Record Loan
                    </button>
                </div>
            </form>
        </div>

        @if ($members->isEmpty())
            <div class="bg-blue-50 border border-blue-200 text-blue-700 px-5 py-4 rounded-xl text-sm flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>No members yet! Start by adding a member first using the <strong>New Member</strong> tab above.</span>
            </div>
        @endif
    </div>
</x-app-layout>
