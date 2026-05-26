<x-layout>
    <h1 class="text-3xl text-cyan-800 ml-3">Students page</h1>
    <p class="ml-4 my-1.5">This is the students page.</p>
    <h1 class="ml-4 my-1.5">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Enim ex obcaecati ipsam praesentium neque in nihil quia, maxime aspernatur magnam laboriosam aperiam cupiditate at autem nisi possimus quaerat distinctio vel.</h1>

    <table class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg shadow-sm">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Student Name
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Student Code
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($students as $student)
    <tr class="hover:bg-gray-50 transition-colors">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-cyan-600">
            {{ $student->First_name }} {{ $student->Last_name }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-sm text-cyan-900 font-mono">
            {{ $student->student_code }}
        </td>
    </tr>
@endforeach
        </tbody>
</x-layout>
