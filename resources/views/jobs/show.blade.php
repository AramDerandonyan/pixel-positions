<x-layout>
    <x-page-heading>Job</x-page-heading>
    <h2 class="font-bold text-lg">{{ $job->title }}</h2>
    <p>This job will earn you {{ $job->salary }} a year</p>
    <p>The employer is: {{ $job->employer->name }}</p>
    <x-employer-logo :employer="$job->employer" />
</x-layout>
