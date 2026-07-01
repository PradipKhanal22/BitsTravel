<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-red-600">
            Delete Account
        </h2>
        <p class="mt-1 text-sm text-dark-500">
            Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.
        </p>
    </header>

    <button x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')" class="px-6 py-2.5 bg-red-50 text-red-600 hover:bg-red-600 hover:text-white font-semibold rounded-xl transition-colors">
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-dark">
                Are you sure you want to delete your account?
            </h2>
            <p class="mt-2 text-sm text-dark-500">
                Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>
                <input id="password" name="password" type="password" class="w-full bg-gray-50 border border-gray-200 text-dark text-sm rounded-xl px-4 py-3 focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all outline-none" placeholder="Password">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="px-6 py-2.5 bg-gray-100 text-dark-600 hover:bg-gray-200 font-semibold rounded-xl transition-colors">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 bg-red-600 text-white hover:bg-red-700 font-semibold rounded-xl transition-colors">
                    Delete Account
                </button>
            </div>
        </form>
    </x-modal>
</section>
