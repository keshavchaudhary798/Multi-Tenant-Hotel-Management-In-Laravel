<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-gray-800 dark:text-gray-200">
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Invoice') }}: {{ $invoice->invoice_number }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('tenant.invoices.download', $invoice->id) }}" class="px-6 py-2 bg-indigo-600 dark:bg-indigo-500 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 dark:hover:bg-indigo-600 transition shadow-lg shadow-indigo-100 dark:shadow-none">
                    Download PDF
                </a>
                <a href="{{ route('tenant.invoices.index') }}" class="px-6 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
                <!-- Invoice Header -->
                <div class="p-10 bg-indigo-900 dark:bg-indigo-950 text-white flex justify-between items-start">
                    <div>
                        <h1 class="text-4xl font-black mb-2 uppercase tracking-tighter">Receipt</h1>
                        <p class="text-indigo-300 dark:text-indigo-400 font-bold">#{{ $invoice->invoice_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-black text-xl">{{ tenancy()->tenant->hotel_name ?? 'Hotel' }}</p>
                        <p class="text-indigo-300 dark:text-indigo-400 text-sm">Issued on {{ $invoice->created_at->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Billing Info -->
                <div class="p-10 grid grid-cols-2 gap-10 border-b border-gray-50 dark:border-gray-700">
                    <div>
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Billed To</h4>
                        <p class="text-lg font-black text-gray-900 dark:text-white">{{ $invoice->booking->guest->first_name }} {{ $invoice->booking->guest->last_name }}</p>
                        <p class="text-gray-500 dark:text-gray-400">{{ $invoice->booking->guest->email }}</p>
                        <p class="text-gray-500 dark:text-gray-400">{{ $invoice->booking->guest->phone }}</p>
                    </div>
                    <div class="text-right">
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Stay Details</h4>
                        <p class="text-gray-900 dark:text-white font-bold">Room {{ $invoice->booking->room->room_number }}</p>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $invoice->booking->check_in->format('M d') }} - {{ $invoice->booking->check_out->format('M d, Y') }}</p>
                    </div>
                </div>

                <!-- Line Items -->
                <div class="p-10">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest border-b border-gray-50 dark:border-gray-700">
                                <th class="pb-4">Description</th>
                                <th class="pb-4 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700 text-gray-700 dark:text-gray-300">
                            <tr>
                                <td class="py-6 font-bold">Room Stay (Nights)</td>
                                <td class="py-6 text-right font-black text-gray-900 dark:text-white">${{ $invoice->subtotal }}</td>
                            </tr>
                            <tr>
                                <td class="py-6 text-gray-400 dark:text-gray-500">Service Tax (10%)</td>
                                <td class="py-6 text-right font-bold text-gray-400 dark:text-gray-500">${{ $invoice->tax_amount }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="text-xl font-black text-gray-900 dark:text-white">
                                <td class="pt-10">Total Amount</td>
                                <td class="pt-10 text-right font-black text-indigo-600 dark:text-indigo-400">${{ $invoice->total_amount }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Payment Status -->
                <div class="p-10 bg-gray-50 dark:bg-gray-900/50 flex justify-between items-center">
                    <div>
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Payment Status</p>
                        @php
                            $statusColor = $invoice->status === 'Paid' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400';
                        @endphp
                        <span class="px-4 py-1 text-xs font-black rounded-full uppercase {{ $statusColor }}">
                            {{ $invoice->status }}
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">Balance Due</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-white">${{ $invoice->balance_due }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            @if($invoice->status !== 'Paid')
                <div class="mt-8 bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6 font-bold">Record Payment</h3>
                    <form action="{{ route('tenant.invoices.update-payment', $invoice->id) }}" method="POST" class="flex gap-4">
                        @csrf
                        <div class="flex-1">
                            <input type="number" step="0.01" name="amount_paid" placeholder="Enter amount received..." required 
                                class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        </div>
                        <button type="submit" class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150">
                            Confirm Payment
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
