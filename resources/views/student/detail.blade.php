
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Student Details
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                View complete information about this student.
            </p>
        </div>

        <a href="{{ route('students.index') }}"
           class="text-sm text-gray-600 hover:text-gray-900 font-medium transition">
            &larr; Back to Students
        </a>

    </div>

    {{-- Student Information Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Card Header --}}
        <div class="px-6 py-5 border-b border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900">
                {{ $student->name }}
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Student ID: #{{ $student->id }}
            </p>

        </div>

        {{-- Student Information --}}
        <div class="p-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                {{-- Student ID --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Student ID
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        #{{ $student->id }}
                    </p>
                </div>

                {{-- Student Name --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Full Name
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->name }}
                    </p>
                </div>

                {{-- Email --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Email Address
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900 break-all">
                        {{ $student->email }}
                    </p>
                </div>

                {{-- Phone --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Phone Number
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->phone ?: 'N/A' }}
                    </p>
                </div>

                {{-- Date of Birth --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Date of Birth
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->date_of_birth
                            ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y')
                            : 'N/A' }}
                    </p>
                </div>

                {{-- Age --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">
                        Age
                    </p>

                    <p class="mt-1 text-base font-semibold text-gray-900">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

            </div>

            {{-- Address --}}
            <div class="mt-8 pt-6 border-t border-gray-200">

                <p class="text-sm font-medium text-gray-500 mb-2">
                    Address
                </p>

                <p class="text-gray-700 leading-relaxed whitespace-pre-line">
                    {{ $student->address ?: 'No address available.' }}
                </p>

            </div>

        </div>

        {{-- Card Footer / Actions --}}
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row gap-3 sm:justify-end">

            <a href="{{ route('students.index') }}"
               class="inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100 transition">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700 transition">
                Edit Student
            </a>

        </div>

    </div>

</div>

@endsection
