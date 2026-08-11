<x-filament-panels::page>

    @if ($about)

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

            {{-- Company --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Company
                </h2>

                <p class="mt-3 text-gray-600 dark:text-gray-400">
                    {{ $about->company_name }}
                </p>

            </div>


            {{-- Mission --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Mission
                </h2>

                <p class="mt-3 text-gray-600 dark:text-gray-400">
                    {{ $about->mission }}
                </p>

            </div>


            {{-- Vision --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Vision
                </h2>

                <p class="mt-3 text-gray-600 dark:text-gray-400">
                    {{ $about->vision }}
                </p>

            </div>


            {{-- Statistics --}}
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">

                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Statistics
                </h2>

                <div class="mt-5 grid grid-cols-2 gap-5">

                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $about->statistics['years_experience'] ?? '0' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Years Experience
                        </p>
                    </div>


                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $about->statistics['projects_completed'] ?? '0' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Projects Completed
                        </p>
                    </div>


                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $about->statistics['happy_clients'] ?? '0' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Happy Clients
                        </p>
                    </div>


                    <div>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                            {{ $about->statistics['team_members'] ?? '0' }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Team Members
                        </p>
                    </div>

                </div>

            </div>

        </div>


        {{-- Edit Button --}}
        <div class="mt-8 flex justify-center">

            <a
                href="{{ \App\Filament\Resources\AboutUs\AboutUsResource::getUrl('edit', ['record' => $about]) }}"
                class="fi-btn fi-btn-color-primary inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold"
            >
                Edit About Us
            </a>

        </div>

    @else

        <div class="py-12 text-center">

            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                About Us information not found
            </h2>

            <p class="mt-2 text-sm text-gray-500">
                Please create the About Us information first.
            </p>

            <div class="mt-6">

                <a
                    href="{{ \App\Filament\Resources\AboutUs\AboutUsResource::getUrl('create') }}"
                    class="fi-btn fi-btn-color-primary inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold"
                >
                    Create About Us
                </a>

            </div>

        </div>

    @endif

</x-filament-panels::page>