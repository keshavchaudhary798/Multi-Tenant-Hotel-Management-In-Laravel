<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Reserve Your Stay - {{ $hotel_name }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Outfit', sans-serif; }
            .font-serif { font-family: 'Playfair Display', serif; }
            .bg-luxury { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
            .text-gold { color: #d4af37; }
        </style>
    </head>
    <body class="antialiased bg-gray-50 text-gray-900">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md border-b border-gray-100 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <a href="{{ route('hotel.welcome') }}" class="text-2xl font-serif font-bold tracking-tight text-gray-900">{{ $hotel_name }}</a>
                <a href="{{ route('hotel.welcome') }}" class="text-sm font-bold text-indigo-600 uppercase tracking-widest">← Back to Home</a>
            </div>
        </nav>

        <div class="py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-5">
                        <!-- Sidebar Info -->
                        <div class="md:col-span-2 bg-indigo-900 p-12 text-white">
                            <h2 class="text-3xl font-serif font-bold mb-6">Reservation Details</h2>
                            <p class="text-indigo-200 mb-10">Complete the form to secure your luxury experience at {{ $hotel_name }}.</p>
                            
                            <div class="space-y-8">
                                <div class="flex items-start gap-4">
                                    <div class="p-2 bg-indigo-800 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold">Instant Confirmation</p>
                                        <p class="text-sm text-indigo-300">Your room is reserved immediately.</p>
                                    </div>
                                </div>
                                <div class="flex items-start gap-4">
                                    <div class="p-2 bg-indigo-800 rounded-lg">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <p class="font-bold">Flexible Payment</p>
                                        <p class="text-sm text-indigo-300">Pay at the hotel or online later.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Area -->
                        <div class="md:col-span-3 p-12">
                            <form action="{{ route('hotel.book.store') }}" method="POST" class="space-y-6">
                                @csrf
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">First Name</label>
                                        <input type="text" name="first_name" required placeholder="John"
                                            class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('first_name') }}">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Last Name</label>
                                        <input type="text" name="last_name" required placeholder="Doe"
                                            class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('last_name') }}">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Email Address</label>
                                    <input type="email" name="email" required placeholder="john@example.com"
                                        class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('email') }}">
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Phone Number</label>
                                    <input type="text" name="phone" required placeholder="+1 (555) 000-0000"
                                        class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('phone') }}">
                                </div>

                                <div>
                                    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Select Room Category</label>
                                    <select name="room_type_id" required
                                        class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all appearance-none">
                                        @foreach($roomTypes as $type)
                                            <option value="{{ $type->id }}" {{ (isset($selectedType) && $selectedType->id == $type->id) ? 'selected' : '' }}>
                                                {{ $type->name }} — ${{ $type->base_price }}/night
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Check In</label>
                                        <input type="date" name="check_in" required min="{{ date('Y-m-d') }}"
                                            class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('check_in') }}">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Check Out</label>
                                        <input type="date" name="check_out" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                            class="w-full border-gray-100 bg-gray-50 rounded-2xl p-4 focus:ring-indigo-500 focus:border-indigo-500 transition-all" value="{{ old('check_out') }}">
                                    </div>
                                </div>

                                @if($errors->any())
                                    <div class="p-4 bg-red-50 text-red-600 rounded-2xl text-sm font-bold">
                                        {{ $errors->first() }}
                                    </div>
                                @endif

                                <button type="submit" class="w-full py-5 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest">
                                    Confirm My Stay
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
