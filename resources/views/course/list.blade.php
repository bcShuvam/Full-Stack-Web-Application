
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Courses
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage and organize all available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
            + Add Course
        </a>

    </div>


    {{-- Search Courses --}}
    <div class="mb-5">

        <label for="course-search"
               class="block text-sm font-medium text-gray-700 mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full sm:max-w-md px-4 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >

    </div>


    {{-- Courses Table --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Duration (weeks)</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Fee</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Difficulty</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Status</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results">

                    @forelse($courses as $course)

                        <tr class="border-t border-gray-200 hover:bg-gray-50 transition">

                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ $course->id }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ $course->duration }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                ${{ number_format($course->fee, 2) }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">

                                @if($course->is_active)
                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-700 rounded-full">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-600 rounded-full">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4 whitespace-nowrap">

                                <a href="{{ route('courses.show', $course) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                                    Edit
                                </a>

                                <form action="{{ route('courses.destroy', $course) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this course?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer transition ml-2">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    {{-- Course Search JavaScript --}}
    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout = null;
        let courseController = null;

        // CSRF token for dynamically generated delete forms
        const csrfToken = @json(csrf_token());


        // Escape HTML to prevent untrusted data from being interpreted as HTML
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }


        // Generate course table rows
        function buildTableRow(course) {

            const statusLabel = course.is_active ? 'Active' : 'Inactive';

            const statusClass = course.is_active
                ? 'bg-green-100 text-green-700'
                : 'bg-gray-100 text-gray-600';

            return `
                <tr class="border-t border-gray-200 hover:bg-gray-50 transition">

                    <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                        ${escapeHtml(course.id)}
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                        ${escapeHtml(course.duration)}
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                        $${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs font-medium rounded-full ${statusClass}">
                            ${statusLabel}
                        </span>
                    </td>

                    <td class="px-5 py-4 whitespace-nowrap">

                        <a href="/courses/${encodeURIComponent(course.id)}"
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            View
                        </a>

                        <a href="/courses/${encodeURIComponent(course.id)}/edit"
                           class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                            Edit
                        </a>

                        <form action="/courses/${encodeURIComponent(course.id)}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700 cursor-pointer transition ml-2">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
            `;
        }


        // Search courses using Fetch API
        async function searchCourses(search) {

            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            const params = new URLSearchParams();
            const term = search.trim();

            if (term !== '') {
                params.set('search', term);
            }

            const queryString = params.toString();

            const url = queryString
                ? `/courses/search?${queryString}`
                : '/courses/search';

            try {

                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const courses = await response.json();

                if (!Array.isArray(courses) || courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-red-500">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;

            }

        }


        // Listen for search input
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            const value = this.value;

            searchTimeout = setTimeout(() => {
                searchCourses(value);
            }, 300);

        });

    </script>

@endsection
