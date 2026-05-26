<x-layout>
    <h1 class="text-3xl text-cyan-800 ml-3">Courses page</h1>
    <p class="ml-4 my-1.5">This is the courses page.</p>
    <h1 class="ml-4 my-1.5">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Enim ex obcaecati ipsam praesentium neque in nihil quia, maxime aspernatur magnam laboriosam aperiam cupiditate at autem nisi possimus quaerat distinctio vel.</h1>

    <table class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg shadow-sm">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Course Title
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Coourse Code
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($course as $course)
    <tr class="hover:bg-gray-50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-cyan-600">
            {{ $course->course_name }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-cyan-900 font-mono">
            {{ $course->course_code }}
        </td>
    </tr>
@endforeach
        </tbody>
</x-layout>

