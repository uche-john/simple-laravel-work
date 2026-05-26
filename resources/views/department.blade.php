<x-layout>
   <div class="ml-4 my-1.5">
        <h1 class="text-4xl text-cyan-700">Department </h1>
        <p class="my-1.5 text-3xl text-green-500"><i>Faculty of Vocational and Technical education (VTE)</i>.</p>
        <h1 class="my-1.5 ">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Enim ex obcaecati ipsam praesentium neque in nihil quia, maxime aspernatur magnam laboriosam aperiam cupiditate at autem nisi possimus quaerat distinctio vel.</h1>

        </hr>

        <div class="">
            <div class="overflow-x-auto my-6">
    <table class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg shadow-sm">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Department Name
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Department Code
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($department as $department)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-cyan-600">
                        {{ $department->department_name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-cyan-900 font-mono">
                        ({{ $department->department_code }})
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
        </div>
   </div>
</x-layout>
