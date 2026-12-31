<x-layout>
    <x-slot:title>Jobs</x-slot:title>

    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14">

        {{-- Header --}}
        <header class="mb-8 border-b border-gray-200 pb-6">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Job Listings
            </h1>
            <p class="mt-2 text-sm text-gray-500">
                Find your next opportunity and take the next step in your career.
            </p>
        </header>

        {{-- Job Listings --}}
        @forelse ($jobs as $job)
            @if ($loop->first)
                <ul class="divide-y divide-gray-100 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            @endif

            <li>
                <a
                    href="/jobs/{{ $job->id }}"
                    class="group flex items-center gap-4 px-4 py-5 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-indigo-600 sm:px-6"
                >
                    {{-- Employer initial --}}
                    <div
                        aria-hidden="true"
                        class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-base font-semibold text-indigo-600"
                    >
                        {{ strtoupper(substr($job->employer->email, 0, 1)) }}
                    </div>

                    {{-- Job details --}}
                    <div class="min-w-0 flex-1">
                        <h2 class="truncate text-base font-semibold text-gray-900 group-hover:text-indigo-600">
                            {{ $job->title }}
                        </h2>
                        <p class="mt-1 truncate text-sm text-gray-500">
                            {{ $job->employer->email }}
                        </p>
                    </div>

                    {{-- Arrow --}}
                    <span
                        aria-hidden="true"
                        class="shrink-0 text-gray-400 transition group-hover:translate-x-1 group-hover:text-indigo-600"
                    >
                        &rarr;
                    </span>
                </a>
            </li>

            @if ($loop->last)
                </ul>
            @endif
        @empty
            <div class="rounded-xl border border-dashed border-gray-300 px-6 py-16 text-center">
                <h2 class="text-base font-semibold text-gray-900">
                    No jobs available
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Check back later for new opportunities.
                </p>
            </div>
        @endforelse

        {{-- Pagination --}}
        <div class="mt-6">
            {{ $jobs->links() }}
        </div>
    </div>
</x-layout>