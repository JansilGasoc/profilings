<x-print-layout>
   <style>
    @media print {
        .page-break { page-break-before: always; }
        button, a { display: none; }

        body {
            zoom: 90%; /* Shrinks the content slightly to fit */
        }

        table {
            table-layout: fixed;
            width: 100%;
            font-size: 10px;
        }

        th, td {
            word-break: break-word;
        }

        @page {
            size: landscape; /* Forces landscape mode */
            margin: 1cm;
        }
    }

    /* Optional: Apply these outside of print too if needed in preview screen */
    table {
        table-layout: fixed;
        width: 100%;
    }
    th, td {
        word-break: break-word;
        font-size: 12px;
        padding: 2px;
    }
</style>

    <div class="p-5">

        <a href="{{ route('filament.admin.pages.dashboard') }}"
       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-gray-700">
        Go Back to Dashboard
    </a>
        <button class="bg-emerald-500 hover:bg-gray-800 px-5 ml-4 text-white rounded-md" onclick="window.print()">Print</button>


        @foreach($records as $household_no => $household)
        <div class="page-break">

            <h2 class="text-3xl font-bold text-center mt-4">Household Profiling</h2>
            <br>
            <br>
            <br>
        
            <table class="header-table border-collapse w-full text-left" style="table-layout: auto;">
                <tr>
                    <th class="border border-gray-900 p-2 font-semibold">Date of Visit:</th>
                    <td class="border border-gray-900 p-2">{{ $household->first()->date_of_visit ?? 'N/A' }}</td>
                    <th class="border border-gray-900 p-2 font-semibold">Household No:</th>
                    <td class="border border-gray-900 p-2">{{ $household_no }}</td>
                </tr>
                <tr>
                    <th class="border border-gray-900 p-2 font-semibold">Purok/Barangay:</th>
                    <td class="border border-gray-900 p-2">Purok1</td>
                    <th class="border border-gray-900 p-2 font-semibold">No. of Families:</th>
                    <td class="border border-gray-900 p-2">{{ $household->count() }}</td>
                </tr>
                <tr>
                    <th class="border border-gray-900 p-2 font-semibold">Type of Water Source:</th>
                    <td class="border border-gray-900 p-2">{{ $household->first()->type_of_water_source ?? 'N/A' }}</td>
                    <th class="border border-gray-900 p-2 font-semibold">Type of Toilet Facility:</th>
                    <td class="border border-gray-900 p-2">{{ $household->first()->type_of_facility ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th class="border border-gray-900 p-2 font-semibold">Backyard Gardening:</th>
                    <td class="border border-gray-900 p-2">{{ $household->first()->back_yard_garden ?? 'N/A' }}</td>
                    <th class="border border-gray-900 p-2 font-semibold">MRF:</th>
                    <td class="border border-gray-900 p-2">{{ $household->first()->mrf ?? 'N/A' }}</td>
                </tr>
            </table>

            <table class="data-table border-collapse w-full text-left" style="table-layout: auto;">
                <thead>
                    <tr>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Name of Members</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Relationship</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Date of Birth</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Age</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Sex</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Civil Status</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Education</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Religion</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Ethnicity</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">4Ps</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">4Ps No.</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">PhilHealth Category</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">PhilHealth No</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Medical History</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Family Planning</th>
                        <th class="border border-gray-900 p-2 font-semibold text-sm">Planning Start Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($household as $member)
                    <tr>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->name_of_members }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->relationship_to_head }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->date_of_birth }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->age }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->sex }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->civil_status }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->educational_attainment }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->religion }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->ethnicity }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->f4ps }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->f4ps_no }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->philhealth_category }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->philhealth_no }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->medical_history }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->family_planning_method_used }}</td>
                        <td class="border border-gray-900 p-2 break-words">{{ $member->f_p_status_date_started }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endforeach
    </div>
</x-print-layout>