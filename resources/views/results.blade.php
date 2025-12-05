<x-layout>
    <x-page-heading>Search Results</x-page-heading>

    <div class="mt-6 space-y-6">
        @forelse ($jobs as $job)
            <x-job-card-wide :$job/>
        @empty
            <p class="text-center text-white/50">No jobs found matching your search.</p>
        @endforelse
    </div>

</x-layout>
