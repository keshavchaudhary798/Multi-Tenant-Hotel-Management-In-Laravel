<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Report Maintenance Issue') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tenant.maintenance.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="room_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Select Room</label>
                        <select name="room_id" id="room_id" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                            <option value="">-- Choose a room --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">Room {{ $room->room_number }} ({{ $room->status }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="staff_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Assign To Staff</label>
                        <select name="staff_id" id="staff_id" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                            <option value="">-- Choose a staff member --</option>
                            @foreach($staff as $staffMember)
                                <option value="{{ $staffMember->id }}" {{ old('staff_id') == $staffMember->id ? 'selected' : '' }}>
                                    {{ $staffMember->name }} ({{ $staffMember->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Priority Level</label>
                        <select name="priority" id="priority" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                            <option value="Low">Low — Cosmetic Issue</option>
                            <option value="Medium" selected>Medium — Functional Issue</option>
                            <option value="High">High — Serious Problem</option>
                            <option value="Emergency">Emergency — Total Failure / Hazard</option>
                        </select>
                    </div>

                    <div>
                        <label for="description" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Description of Issue</label>
                        <textarea name="description" id="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required placeholder="Describe the problem in detail..."></textarea>
                    </div>

                    <div>
                        <label for="image" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Attach Photo <span class="text-gray-400 font-normal">(optional)</span></label>
                        <input type="file" name="image" id="image" class="block mt-1 w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Submit Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
