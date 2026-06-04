<x-guest-layout>
    <div class="text-center mb-6">
        <div class="w-16 h-16 bg-sacco-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Welcome to SACCO</h2>
        <p class="text-sm text-gray-500 mt-1">Select how you'd like to continue</p>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <a href="{{ route('member.login') }}" class="flex flex-col items-center gap-3 p-5 bg-savings-50 hover:bg-savings-100 rounded-xl transition-all border-2 border-savings-200 hover:border-savings-400 group">
            <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                <svg class="w-7 h-7 text-savings-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="text-center">
                <p class="text-sm font-bold text-savings-700">I'm a Member</p>
                <p class="text-xs text-savings-500 mt-1">View my savings & loans</p>
            </div>
        </a>
        <a href="{{ route('login') }}" class="flex flex-col items-center gap-3 p-5 bg-sacco-50 hover:bg-sacco-100 rounded-xl transition-all border-2 border-sacco-200 hover:border-sacco-400 group">
            <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow">
                <svg class="w-7 h-7 text-sacco-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div class="text-center">
                <p class="text-sm font-bold text-sacco-700">I'm an Admin</p>
                <p class="text-xs text-sacco-500 mt-1">Manage the SACCO system</p>
            </div>
        </a>
    </div>

    <div class="text-center mt-6 pt-6 border-t border-gray-100">
        <p class="text-xs text-gray-400">
            New member? <a href="{{ route('member.register') }}" class="text-savings-600 hover:text-savings-700 font-medium">Create an account</a>
        </p>
    </div>
</x-guest-layout>
