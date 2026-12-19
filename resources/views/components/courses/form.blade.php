
@props(['course'])

<x-form-input
    name="name"
    label="Course Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="$course->duration"
    min="1"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    :value="$course->fee"
    step="0.01"
    min="0"
/>

<x-form-select
    name="difficulty"
    label="Difficulty"
    placeholder="Select Difficulty"
    :options="['Easy' => 'Easy', 'Medium' => 'Medium', 'Hard' => 'Hard']"
    :value="$course->difficulty"
/>

<div class="mb-6">
    <input type="hidden" name="is_active" value="0">

    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
        <input
            type="checkbox"
            name="is_active"
            value="1"
            class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
            {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}
        >
        <span>Active</span>
    </label>

    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
