<section class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header with gradient accent -->
    <div class="h-1 bg-gradient-to-r from-red-500 via-red-600 to-red-700"></div>

    <div class="p-6 space-y-6">
        <header class="space-y-3">
            <div class="flex items-center gap-3">
                <div class="flex items-center justify-center w-10 h-10 rounded-lg bg-red-50">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ __('Delete Account') }}
                </h2>
            </div>

            <p class="text-sm text-gray-600 leading-relaxed">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
            </p>
        </header>

        <x-danger-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            {{ __('Delete Account') }}
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <div class="bg-white rounded-lg shadow-lg max-w-lg w-full overflow-hidden">
            <!-- Modal Header with gradient -->
            <div class="h-1 bg-gradient-to-r from-red-500 via-red-600 to-red-700"></div>

            <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-6">
                @csrf
                @method('delete')

                <!-- Icon and Title -->
                <div class="flex flex-col items-center text-center space-y-4">
                    <div class="flex items-center justify-center w-16 h-16 rounded-full bg-red-50 ring-4 ring-red-100">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-xl font-semibold text-gray-800">
                            {{ __('Are you sure you want to delete your account?') }}
                        </h2>

                        <p class="text-sm text-gray-600 leading-relaxed max-w-md">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                        </p>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="space-y-2">
                    <x-input-label for="password" value="{{ __('Password') }}"
                        class="text-sm font-medium text-gray-700" />

                    <x-text-input id="password" name="password" type="password"
                        class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition"
                        placeholder="{{ __('Enter your password to confirm') }}" autofocus />

                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-3 pt-2">
                    <x-secondary-button x-on:click="$dispatch('close')"
                        class="flex-1 justify-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button
                        class="flex-1 justify-center inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        {{ __('Delete Account') }}
                    </x-danger-button>
                </div>
            </form>
        </div>
    </x-modal>
</section>
