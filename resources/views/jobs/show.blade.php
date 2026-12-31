
<x-layout>
    <x-slot:title>{{ $job->title }}</x-slot:title>

    <div class="mx-auto max-w-3xl px-6 py-12">

        {{-- Navigation --}}
        <a href="/jobs"
            class="mb-8 inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-indigo-600">
            &larr; Back to Jobs
        </a>

        {{-- Job Card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-8">
                <div class="mb-4 flex items-center justify-between">
                    <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">
                        Job Opportunity
                    </span>

                    <span class="text-sm text-gray-400">
                        Job #{{ $job->id }}
                    </span>
                </div>

                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    {{ $job->title }}
                </h1>

                <p class="mt-4 text-2xl font-semibold text-indigo-600">
                    TZS {{ number_format($job->salary) }}
                </p>
            </div>

            {{-- Description --}}
            <div class="p-8">
                <h2 class="mb-4 text-lg font-semibold text-gray-900">
                    Job Description
                </h2>

                <p class="whitespace-pre-line leading-7 text-gray-600">
                    {{ $job->description }}
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between border-t border-gray-100 bg-gray-50 px-8 py-5">

                <a href="/jobs"
                    class="rounded-lg px-4 py-2 text-sm font-semibold text-gray-600 transition hover:bg-gray-200">
                    Back to Jobs
                </a>

                <a href="/jobs/{{ $job->id }}/edit"
                    class="rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                    Edit Job
                </a>

            </div>
        </div>
    </div>
</x-layout>
