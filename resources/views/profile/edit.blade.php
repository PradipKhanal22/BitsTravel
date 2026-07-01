<x-public.layouts.main title="Account Settings">
    <section class="pt-28 pb-20">
        <div class="container-custom">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-dark">Account Settings</h1>
                <p class="text-dark-500">Manage your profile, security, and account preferences.</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 space-y-8">
                    {{-- Profile Information --}}
                    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-soft">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    {{-- Update Password --}}
                    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-soft">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="space-y-8">
                    {{-- Delete Account --}}
                    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-soft border border-red-50">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public.layouts.main>
