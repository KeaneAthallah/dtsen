<x-app-layout>
    @section('page-title', __('Profile'))

    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ __('Profile Settings') }}</h1>
                <p class="mt-1 text-sm text-gray-600">{{ __('Manage your account settings and preferences') }}</p>
            </div>
        </div>
    </div>

    <!-- Profile Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Profile Information Card -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-6">
                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Cards -->
        <div class="space-y-6">
            <!-- Account Status Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="h-1 bg-gradient-to-r from-green-500 via-green-600 to-green-700"></div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-green-50">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">{{ __('Account Status') }}</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-sm text-gray-600">{{ __('Status') }}</span>
                            <span
                                class="px-2.5 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">{{ __('Active') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-sm text-gray-600">{{ __('Member Since') }}</span>
                            <span
                                class="text-sm font-medium text-gray-800">{{ Auth::user()->created_at->format('M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-sm text-gray-600">{{ __('Email Status') }}</span>
                            @if (Auth::user()->hasVerifiedEmail())
                                <span
                                    class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded-full">{{ __('Verified') }}</span>
                            @else
                                <span
                                    class="px-2.5 py-1 text-xs font-medium text-yellow-700 bg-yellow-100 rounded-full">{{ __('Unverified') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg border border-blue-200 p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">{{ __('Quick Actions') }}</h3>
                <div class="space-y-2">
                    <a href="#update-password"
                        class="flex items-center gap-2 text-sm text-blue-600 hover:text-blue-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        {{ __('Change Password') }}
                    </a>
                    <a href="#delete-account"
                        class="flex items-center gap-2 text-sm text-red-600 hover:text-red-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        {{ __('Delete Account') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Update Password Card -->
        <div id="update-password" class="scroll-mt-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden h-full">
                <div class="p-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <!-- Delete Account Card -->
        <div id="delete-account" class="scroll-mt-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden h-full">
                <div class="p-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
