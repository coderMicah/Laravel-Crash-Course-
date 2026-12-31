<x-layout>
    <x-slot:title>
        Create Job
    </x-slot:title>

    <div class="mx-auto max-w-2xl px-6 py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                Create a new job
            </h1>
            <p class="mt-2 text-gray-500">
                Share a new opportunity with potential candidates.
            </p>
        </div>

        <form action="/jobs" method="POST"
            class="space-y-6 rounded-xl border border-gray-200 bg-white p-8 shadow-sm">

            @csrf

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
                    placeholder="e.g. Senior Software Engineer"
                    value="{{ old('title') }}"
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
                    placeholder="e.g. 1500000"
                    value="{{ old('salary') }}"
                    min="0"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >

                @error('salary')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Job Description --}}
            <div>
                <label for="description"
                    class="mb-2 block text-sm font-semibold text-gray-700">
                    Job Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="6"
                    placeholder="Describe the role, responsibilities, requirements and qualifications..."
                    required
                    class="w-full resize-y rounded-lg border border-gray-300 px-4 py-3 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-6">
                <a href="/jobs"
                    class="rounded-lg px-5 py-3 text-sm font-semibold text-gray-600 transition hover:bg-gray-100">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    Create Job
                </button>
            </div>

        </form>
    </div>
</x-layout>
