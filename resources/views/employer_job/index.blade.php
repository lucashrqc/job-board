<x-layout>
    <x-breadcrumbs :links="['My Jobs' => route('employer-jobs.index')]" class="mb-4" />

    <div class="mb-8 text-right">
        <x-link-button href="{{ route('employer-jobs.create') }}">Add new job</x-link-button>
    </div>

    @forelse ($jobs as $job)
        <x-job-card :$job>
            <div class="text-xs text-slate-500">
                @forelse ($job->jobApplications as $application)
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <div>{{ $application->user->name }}</div>
                            <div>{{ $application->created_at->diffForHumans() }}</div>
                            <div>Download CV</div>
                        </div>
                        <div>
                            ${{ number_format($application->expected_salary) }}
                        </div>
                    </div>
                @empty
                    <div class="mb-4">No applications yet</div>
                @endforelse

                <div class="flex space-x-2">
                    <x-link-button href="{{ route('employer-jobs.edit', $job) }}">Edit</x-link-button>
                    <form action="{{ route('employer-jobs.destroy', $job) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <x-button class="">Delete</x-button>
                    </form>
                </div>

            </div>
        </x-job-card>
    @empty
        <div class="rounded-md border border-dashed border-slate-300 p-8">
            <div class="text-center font-medium">
                No jobs created yet
            </div>
            <div class="text-center">
                <a href="{{ route('employer-jobs.create') }}" class="text-indigo-500 hover:underline">
                    Create a job
                </a>
            </div>
        </div>
    @endforelse
</x-layout>
