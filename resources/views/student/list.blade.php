
@extends('layouts.app')

@section('title', 'Students')

@section('content')

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Students
            </h1>

            <p class="text-sm text-gray-500 mt-1">
                Manage and view all registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 cursor-pointer transition">
            + Add Student
        </a>

    </div>


    {{-- Search Students --}}
    <div class="mb-5">

        <label for="student-search"
               class="block text-sm font-medium text-gray-700 mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
            class="w-full sm:max-w-md px-4 py-2 border border-gray-300 rounded-md bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >

    </div>


    {{-- Students Table --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[650px] text-sm text-left">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">ID</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Name</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Email</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Phone</th>
                        <th class="px-5 py-4 font-semibold whitespace-nowrap">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body">

                    {{-- Students will be loaded using Fetch API --}}

                </tbody>

            </table>

        </div>

    </div>


    {{-- Student Pagination --}}
    <div id="student-pagination"
         class="flex flex-wrap items-center justify-center sm:justify-end gap-3 mt-5">

        <button
            type="button"
            id="student-previous"
            disabled
            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">

            Previous

        </button>

        <span id="student-page" class="text-sm font-medium text-gray-600">
            Page 1
        </span>

        <button
            type="button"
            id="student-next"
            class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer transition">

            Next

        </button>

    </div>


    {{-- Student Search and Pagination JavaScript --}}
    <script>

        let currentStudentPage = 1;
        let lastStudentPage = 1;

        let studentController = null;
        let studentSearchTimeout = null;

        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');

        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');

        const pageLabel = document.querySelector('#student-page');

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


        // Generate student table rows
        function renderStudents(data) {

            let studentTableRows = '';

            if (!Array.isArray(data.students) || data.students.length === 0) {

                return `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;

            }


            data.students.forEach(student => {

                const studentId = encodeURIComponent(student.id);

                studentTableRows += `

                    <tr class="border-t border-gray-200 hover:bg-gray-50 transition">

                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                            ${escapeHtml(student.id)}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900">
                            ${escapeHtml(student.name)}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                            ${escapeHtml(student.email)}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                            ${escapeHtml(student.phone)}
                        </td>

                        <td class="px-5 py-4 whitespace-nowrap">

                            <a href="/students/${studentId}"
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                View
                            </a>

                            <a href="/students/${studentId}/edit"
                               class="text-indigo-600 hover:text-indigo-800 font-medium ml-2">
                                Edit
                            </a>

                            <form action="/students/${studentId}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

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

            });

            return studentTableRows;

        }


        // Update pagination buttons and page number
        function updateStudentPagination(currentPage, lastPage) {

            previousButton.disabled = currentPage <= 1;

            nextButton.disabled = currentPage >= lastPage;

            pageLabel.textContent = `Page ${currentPage}`;

        }


        // Load students using Fetch API
        async function loadStudents(page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const search = studentSearchInput.value.trim();

            const params = new URLSearchParams({
                page: String(page)
            });

            if (search !== '') {
                params.set('search', search);
            }

            const url = `/students/data?${params.toString()}`;

            try {

                const response = await fetch(url, {

                    signal: studentController.signal,

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },

                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();

                studentTableBody.innerHTML = renderStudents(data);

                currentStudentPage = Number(data.current_page) || 1;

                lastStudentPage = Number(data.last_page) || 1;

                updateStudentPagination(currentStudentPage, lastStudentPage);

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Failed to load students:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-red-500">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;

            }

        }


        // Load students when the page is ready
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });


        // Next page
        nextButton.addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });


        // Previous page
        previousButton.addEventListener('click', function () {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });


        // Search students with 300ms debounce
        studentSearchInput.addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {

                loadStudents(1);

            }, 300);

        });

    </script>

@endsection
