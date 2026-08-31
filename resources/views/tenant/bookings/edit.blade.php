<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Reservation') }}
            </h2>
            <a href="{{ route('tenant.bookings.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back to Reservations</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tenant.bookings.update', $booking->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="guest_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Guest</label>
                            <select name="guest_id" id="guest_id" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                                <option value="">Select Guest</option>
                                @foreach($guests as $guest)
                                    <option value="{{ $guest->id }}" {{ old('guest_id', $booking->guest_id) == $guest->id ? 'selected' : '' }}>
                                        {{ $guest->full_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="room_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Room</label>
                            <select name="room_id" id="room_id" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                                <option value="">Select Room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id', $booking->room_id) == $room->id ? 'selected' : '' }}>
                                        Room {{ $room->room_number }} ({{ $room->type->name ?? 'Unknown Type' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="check_in" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Check In Date</label>
                            <input id="check_in" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="date" name="check_in" value="{{ old('check_in', $booking->check_in) }}" required />
                        </div>

                        <div>
                            <label for="check_out" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Check Out Date</label>
                            <input id="check_out" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="date" name="check_out" value="{{ old('check_out', $booking->check_out) }}" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="total_price" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Total Price ($)</label>
                            <input id="total_price" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="number" step="0.01" name="total_price" value="{{ old('total_price', $booking->total_price) }}" required />
                        </div>

                        <div>
                            <label for="status" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Booking Status</label>
                            <select name="status" id="status" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                                <option value="Confirmed" {{ old('status', $booking->status) === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="Checked In" {{ old('status', $booking->status) === 'Checked In' ? 'selected' : '' }}>Checked In</option>
                                <option value="Checked Out" {{ old('status', $booking->status) === 'Checked Out' ? 'selected' : '' }}>Checked Out</option>
                                <option value="Cancelled" {{ old('status', $booking->status) === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 flex items-center justify-end">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Update Reservation
                        </button>
                    </div>
                </form>
            </div>

            @if($booking->invoice)
                <div class="mt-8 bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-black text-gray-900 dark:text-white uppercase tracking-tighter">Linked Invoice</h3>
                        <a href="{{ route('tenant.invoices.show', $booking->invoice->id) }}" class="text-indigo-600 dark:text-indigo-400 font-bold hover:underline">View Full Invoice</a>
                    </div>
                    
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div>
                            <p class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Invoice #</p>
                            <p class="font-bold text-gray-900 dark:text-white">{{ $booking->invoice->invoice_number }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Total Amount</p>
                            <p class="font-bold text-gray-900 dark:text-white">${{ number_format($booking->invoice->total_amount, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Balance Due</p>
                            <p class="font-bold text-red-600 dark:text-red-400">${{ number_format($booking->invoice->balance_due, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Status</p>
                            <span class="px-2 py-1 text-[10px] font-black rounded-full uppercase 
                                {{ $booking->invoice->status === 'Paid' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' }}">
                                {{ $booking->invoice->status }}
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
