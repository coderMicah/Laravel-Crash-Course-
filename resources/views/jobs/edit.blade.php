
<x-layout>
    <x-slot:title>
        Edit Job - {{ $job->title }}
    </x-slot:title>

    <div class="mx-auto max-w-2xl px-6 py-12">

        {{-- Header --}}
        <div class="mb-8">
            <a href="/jobs/{{ $job->id }}"
                class="mb-5 inline-block text-sm font-medium text-gray-500 transition hover:text-indigo-600">
                &larr; Back to Job
            </a>

            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Edit Job
            </h1>

            <p class="mt-2 text-gray-500">
                Update the details of your job listing.
            </p>
        </div>

        {{-- Edit Form --}}
        <form action="/jobs/{{ $job->id }}" method="POST"
            class="space-y-6 rounded-xl border border-gray-200 bg-white p-8 shadow-sm">

            @csrf
            @method('PATCH')

            {{-- Job Title --}}
            <div>
                <label for="title"
                    class="mb-2 block text-sm font-semibold text-gray-700">
                    Job Title
                </label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title', $job->title) }}"
                    placeholder="e.g. Senior Software Engineer"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Salary --}}
            <div>
                <label for="salary"
                    class="mb-2 block text-sm font-semibold text-gray-700">
                    Salary (TZS)
                </label>

                <input
                    type="number"
                    name="salary"
                    id="salary"
                    value="{{ old('salary', $job->salary) }}"
                    placeholder="e.g. 1500000"
                    min="0"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                @error('salary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description"
                    class="mb-2 block text-sm font-semibold text-gray-700">
                    Job Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="6"
                    placeholder="Describe the job responsibilities and requirements..."
                    required
                    class="w-full resize-y rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >{{ old('description', $job->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                <a href="/jobs/{{ $job->id }}"
                    class="rounded-lg px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                   Update
                </button>
                <button type="submit"
                    form="delete-form"
                    class="rounded-lg bg-red-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                   Delete
                </button>

            </div>
        </form>

        <form  method="POST" action="/jobs/{{ $job->id }}" id="delete-form" class="hidden">
            @csrf 
            @method("DELETE")
        </form>
    </div>
</x-layout>