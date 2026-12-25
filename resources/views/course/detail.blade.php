
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Course Details
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                View complete information about this course.
            </p>
        </div>

        <a href="{{ route('courses.index') }}"
           class="text-sm text-gray-600 hover:text-gray-900 font-medium transition">
            &larr; Back to Courses
        </a>

    </div>

    {{-- Course Information Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="px-6 py-5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $course->name }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Course ID: #{{ $course->id }}
                </p>
            </div>

            {{-- Course Status --}}
            @if($course->is_active)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                    Active
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700">
                    Inactive
                </span>
            @endif

        </div>

        {{-- Course Information --}}
        <div class="p-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                {{-- Course ID --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course ID
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        #{{ $course->id }}
                    </p>
                </div>

                {{-- Course Name --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course Name
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->name }}
                    </p>
                </div>

                {{-- Duration --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Duration
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->duration }} weeks
                    </p>
                </div>

                {{-- Fee --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course Fee
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        ${{ number_format($course->fee, 2) }}
                    </p>
                </div>

                {{-- Difficulty --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Difficulty Level
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

                {{-- Status --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Course Status
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </p>
                </div>

            </div>

            {{-- Description --}}
            <div class="mt-8 pt-6 border-t border-gray-200">

                <p class="text-sm font-medium text-gray-500 mb-2">
                    Course Description
                </p>

                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $course->description ?: 'No description available.' }}
                </p>

            </div>

        </div>

        {{-- Card Footer / Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row gap-3 sm:justify-end">

            <a href="{{ route('courses.index') }}"
               class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 transition">
                Edit Course
            </a>

        </div>

    </div>

</div>

@endsection
