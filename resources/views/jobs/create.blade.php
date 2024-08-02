<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
        <x-forms.input label="Title" name="title" placeholder="CEO" />
        <x-forms.input label="Salary" name="salary" placeholder="$30,000" />
        <x-forms.input label="Location" name="location" placeholder="Khaskovo, Bulgaria" />

        <x-forms.select label="Schedule" name="schedule">
            <option>Part Time</option>
            <option>Full Time</option>
        </x-forms.select>

        <x-forms.input label="URL" name="url" placeholder="The Job's Website" />
        <x-forms.checkbox label="Feature (Costs Extra)" name="featured" />

        <x-forms.divider />

        <x-forms.input label="Tags (comma separation)" name="tags" placeholder="frontend, backend, develepor, swift, c#..." />

        <x-forms.button>Publish</x-forms.button>
    </x-forms.form>
</x-layout>
