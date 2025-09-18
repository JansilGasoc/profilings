<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Residents') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 rounded-lg shadow">

            <!-- 🔍 Search -->
            <form method="GET" action="{{ route('residents.index') }}" class="flex justify-between mb-4">
                <div class="flex space-x-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search residents..."
                        class="px-3 py-2 border rounded-lg w-64">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Search
                    </button>
                </div>
            </form>

            <!-- 📋 Table + Print Form -->
            <form method="POST" action="{{ route('residents.print') }}" target="_blank" id="residents-form">
                @csrf
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-200 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-2 border">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th class="p-2 border">Household No</th>
                                <th class="p-2 border">Household ID</th>
                                <th class="p-2 border">First Name</th>
                                <th class="p-2 border">Middle Name</th>
                                <th class="p-2 border">Last Name</th>
                                <th class="p-2 border">Alias</th>
                                <th class="p-2 border">Birthday</th>
                                <th class="p-2 border">Age</th>
                                <th class="p-2 border">Gender</th>
                                <th class="p-2 border">Civil Status</th>
                                <th class="p-2 border">Voter Status</th>
                                <th class="p-2 border">Place of Birth</th>
                                <th class="p-2 border">Citizenship</th>
                                <th class="p-2 border">Mobile No</th>
                                <th class="p-2 border">Height</th>
                                <th class="p-2 border">Weight</th>
                                <th class="p-2 border">Email</th>
                                <th class="p-2 border">Father</th>
                                <th class="p-2 border">Mother</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($residents as $resident)
                                <tr class="text-center">
                                    <td class="p-2 border">
                                        <input type="checkbox" class="row-checkbox" name="ids[]"
                                            value="{{ $resident->id }}">
                                    </td>
                                    <td class="p-2 border">{{ $resident->household_no ?? 'N/A' }}</td>
                                    <td class="p-2 border">{{ $resident->house_hold_id ?? 'N/A' }}</td>
                                    <td class="p-2 border">{{ $resident->firstname }}</td>
                                    <td class="p-2 border">{{ $resident->middlename ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->lastname }}</td>
                                    <td class="p-2 border">{{ $resident->alias ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->birthday ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->age ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->gender ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->civil_status ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->voter_status ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->birth_of_place ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->citizenship ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->mobile_no ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->height ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->weight ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->email ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->father ?? '—' }}</td>
                                    <td class="p-2 border">{{ $resident->mother ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-gray-500">
                                        No residents found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $residents->links() }}
                </div>

                <!-- 🗂 Bulk Toolbar (inside form now) -->
                <div id="bulk-toolbar"
                    class="hidden fixed bottom-4 right-4 bg-white border shadow-lg rounded-lg p-3 flex space-x-3">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        🖨️ Print Selected
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('select-all');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkToolbar = document.getElementById('bulk-toolbar');

        // ✅ Toggle select all
        selectAll.addEventListener('click', (e) => {
            rowCheckboxes.forEach(cb => cb.checked = e.target.checked);
            toggleBulkToolbar();
        });

        // ✅ Toggle on each row checkbox
        rowCheckboxes.forEach(cb => cb.addEventListener('change', toggleBulkToolbar));

        function toggleBulkToolbar() {
            const selected = Array.from(rowCheckboxes).filter(cb => cb.checked).length;
            if (selected > 0) {
                bulkToolbar.classList.remove('hidden');
            } else {
                bulkToolbar.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>
