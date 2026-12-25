
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">
            Edit Course
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Update the information for {{ $course->name }}.
        </p>
    </div>

    {{-- Course Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        <div class="p-6">

            @include('layouts.errors')

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Course Name --}}
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Course Name
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $course->name) }}"
                            placeholder="Enter course name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    {{-- Duration --}}
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-700 mb-1">
                            Duration (weeks)
                        </label>

                        <input
                            type="number"
                            id="duration"
                            name="duration"
                            value="{{ old('duration', $course->duration) }}"
                            placeholder="Enter duration"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    {{-- Fee --}}
                    <div>
                        <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">
                            Course Fee ($)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            id="fee"
                            name="fee"
                            value="{{ old('fee', $course->fee) }}"
                            placeholder="Enter course fee"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                    </div>

                    {{-- Difficulty --}}
                    <div>
                        <label for="difficulty" class="block text-sm font-medium text-gray-700 mb-1">
                            Difficulty Level
                        </label>

                        <select
                            id="difficulty"
                            name="difficulty"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                                <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                                    {{ $level }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Active Status --}}
                    <div class="flex items-center pt-6">
                        <input
                            type="hidden"
                            name="is_active"
                            value="0"
                        >

                        <input
                            type="checkbox"
                            id="is_active"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                            class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 cursor-pointer"
                        >

                        <label for="is_active" class="ml-2 text-sm font-medium text-gray-700 cursor-pointer">
                            Active Course
                        </label>
                    </div>

                    {{-- Description --}}
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Course Description
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            placeholder="Enter course description"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >{{ old('description', $course->description) }}</textarea>
                    </div>

                </div>

                {{-- Form Actions --}}
                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 mt-8 pt-5 border-t border-gray-200">

                    <a href="{{ route('courses.index') }}"
                       class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 cursor-pointer transition"
                    >
                        Update Course
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
