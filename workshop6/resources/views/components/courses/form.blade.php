@props(['course'])

<div class="space-y-4">
    <x-form-input name="name" label="Name" :value="$course->name" />
    <x-form-textarea name="description" label="Description" rows="4" :value="$course->description" />
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
                  :value="$course->duration" />
    <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
                  :value="$course->fee" />

    <x-form-select name="difficulty" label="Difficulty"
                   :options="['Easy', 'Medium', 'Hard']"
                   :selected="$course->difficulty" />

    <div class="flex items-center gap-2 pt-1">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1"
               class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500"
               @checked(old('is_active', $course->is_active))>
        <label for="is_active" class="text-sm font-medium text-slate-700">Active</label>
    </div>
</div>