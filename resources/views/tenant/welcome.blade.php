<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $hotel_name }} — Luxury Stay</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Outfit', sans-serif; }
            .font-serif { font-family: 'Playfair Display', serif; }
            .bg-luxury { background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); }
            .text-gold { color: #d4af37; }
            html { scroll-behavior: smooth; scroll-padding-top: 80px; }

            /* Gallery masonry */
            .gallery-grid {
                display: grid;
                grid-template-columns: repeat(1, 1fr);
                gap: 0.75rem;
            }
            @media (min-width: 640px)  { .gallery-grid { grid-template-columns: repeat(2, 1fr); } }
            @media (min-width: 1024px) { .gallery-grid { grid-template-columns: repeat(3, 1fr); } }
            @media (min-width: 1280px) { .gallery-grid { grid-template-columns: repeat(4, 1fr); } }

            .gallery-card {
                position: relative;
                overflow: hidden;
                border-radius: 1rem;
                aspect-ratio: 4/3;
                background: #111;
            }
            .gallery-card img {
                width: 100%; height: 100%; object-fit: cover;
                transition: transform .6s cubic-bezier(.25,.8,.25,1);
            }
            .gallery-card:hover img { transform: scale(1.08); }
            .gallery-card .caption {
                position: absolute; bottom: 0; left: 0; right: 0;
                background: linear-gradient(transparent, rgba(0,0,0,.72));
                padding: 2rem 1rem 0.75rem;
                color: #fff; font-size: 0.8rem; font-weight: 600;
                letter-spacing: 0.02em;
            }
            .gallery-card .remove-btn {
                position: absolute; top: 0.5rem; right: 0.5rem;
                width: 2rem; height: 2rem; border-radius: 9999px;
                background: rgba(0,0,0,.55); color: #fff;
                display: flex; align-items: center; justify-content: center;
                font-weight: 700; font-size: 1rem; line-height: 1;
                cursor: pointer; border: none; transition: background .2s;
            }
            .gallery-card .remove-btn:hover { background: #dc2626; }

            .empty-gallery {
                grid-column: 1 / -1;
                padding: 3rem 1rem;
                text-align: center;
                color: #9ca3af;
                font-style: italic;
            }

            /* Nav link active indicator */
            .nav-link { position: relative; }
            .nav-link::after {
                content: ''; position: absolute; bottom: -2px; left: 0; right: 0;
                height: 2px; background: #d4af37; transform: scaleX(0);
                transition: transform .3s ease;
            }
            .nav-link:hover::after { transform: scaleX(1); }

            /* Add-photo panel */
            .add-photo-panel summary {
                cursor: pointer; list-style: none;
            }
            .add-photo-panel summary::-webkit-details-marker { display: none; }
        </style>
    </head>

    <body class="antialiased bg-white text-gray-900">

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Flash messages --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        @if(session('success'))
            <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-full max-w-xl px-4">
                <div class="bg-emerald-600 text-white p-5 rounded-2xl shadow-2xl flex items-center justify-between border border-white/20 backdrop-blur-lg">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <p class="font-semibold text-sm">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.closest('.fixed').remove()" class="text-white/70 hover:text-white font-bold text-lg ml-4">&times;</button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-full max-w-xl px-4">
                <div class="bg-red-600 text-white p-5 rounded-2xl shadow-2xl flex items-center justify-between border border-white/20 backdrop-blur-lg">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="font-semibold text-sm">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.closest('.fixed').remove()" class="text-white/70 hover:text-white font-bold text-lg ml-4">&times;</button>
                </div>
            </div>
        @endif

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Fixed Navigation --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100/80 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">

                    {{-- Brand --}}
                    <a href="{{ url('/') }}" class="flex items-center gap-1 shrink-0">
                        <span class="text-xl sm:text-2xl font-serif font-bold tracking-tight text-gray-900">{{ $hotel_name }}</span>
                    </a>

                    {{-- Desktop links --}}
                    <div class="hidden md:flex items-center gap-8">
                        <a href="#rooms"    class="nav-link text-sm font-semibold text-gray-600 hover:text-gray-900 transition">Rooms</a>
                        <a href="#gallery"  class="nav-link text-sm font-semibold text-gray-600 hover:text-gray-900 transition">Gallery</a>
                        <a href="#about"    class="nav-link text-sm font-semibold text-gray-600 hover:text-gray-900 transition">About</a>

                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="inline-flex items-center px-5 py-2 text-xs font-bold rounded-full bg-indigo-600 text-white hover:bg-indigo-700 transition shadow">
                                Staff Dashboard
                            </a>
                        @else
                            <a href="{{ url('/login') }}"
                               class="inline-flex items-center px-5 py-2 text-xs font-bold rounded-full border border-gray-300 text-gray-700 hover:border-gray-400 hover:bg-gray-50 transition">
                                Staff Login
                            </a>
                        @endauth
                    </div>

                    {{-- Mobile hamburger --}}
                    <button onclick="document.getElementById('mobileNav').classList.toggle('hidden')"
                            class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile nav dropdown --}}
            <div id="mobileNav" class="hidden md:hidden border-t border-gray-100 bg-white/95 backdrop-blur-md">
                <div class="px-6 py-4 space-y-3">
                    <a href="#rooms"   onclick="document.getElementById('mobileNav').classList.add('hidden')" class="block text-sm font-semibold text-gray-700 hover:text-indigo-600 transition">Rooms</a>
                    <a href="#gallery" onclick="document.getElementById('mobileNav').classList.add('hidden')" class="block text-sm font-semibold text-gray-700 hover:text-indigo-600 transition">Gallery</a>
                    <a href="#about"   onclick="document.getElementById('mobileNav').classList.add('hidden')" class="block text-sm font-semibold text-gray-700 hover:text-indigo-600 transition">About</a>
                    <hr class="border-gray-100">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="block text-sm font-bold text-indigo-600">Staff Dashboard &rarr;</a>
                    @else
                        <a href="{{ url('/login') }}" class="block text-sm font-bold text-gray-500">Staff Login &rarr;</a>
                    @endauth
                </div>
            </div>
        </nav>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Hero --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <section class="relative h-screen flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&q=80&w=2070"
                     class="w-full h-full object-cover brightness-[.45]" alt="{{ $hotel_name }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/20"></div>
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:text-left">
                <p class="text-sm font-bold tracking-[0.3em] uppercase text-gold mb-4">Welcome to</p>
                <h1 class="text-5xl sm:text-7xl font-serif font-bold text-white mb-5 leading-tight drop-shadow-lg">
                    {{ $hotel_name }}
                </h1>
                <p class="text-lg sm:text-xl text-gray-200/90 mb-10 max-w-xl leading-relaxed">
                    Discover refined comfort and unmatched hospitality. Your perfect stay begins the moment you arrive.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center sm:justify-start">
                    <a href="#rooms"
                       class="inline-flex items-center justify-center px-10 py-4 bg-indigo-600 text-white font-bold rounded-full hover:bg-indigo-700 transition-all shadow-xl hover:shadow-2xl">
                        Book Your Stay
                    </a>
                    <a href="#gallery"
                       class="inline-flex items-center justify-center px-10 py-4 border-2 border-white/70 text-white font-bold rounded-full hover:bg-white hover:text-gray-900 transition-all">
                        View Gallery
                    </a>
                </div>
            </div>

            {{-- Scroll hint --}}
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce text-white/50">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Rooms --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <section id="rooms" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <span class="text-indigo-600 font-bold tracking-widest uppercase text-sm">Accommodation</span>
                    <h2 class="text-4xl font-serif font-bold mt-2 text-gray-900">Luxurious Rooms &amp; Suites</h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-4 rounded-full"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    @forelse($roomTypes as $type)
                        <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500">
                            <div class="relative h-72 overflow-hidden">
                                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&q=80&w=1974"
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                     alt="{{ $type->name }}">
                                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1 rounded-full text-sm font-bold text-gray-900 shadow-sm">
                                    ${{ number_format($type->base_price, 0) }}/night
                                </div>
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-serif font-bold mb-2 text-gray-900">{{ $type->name }}</h3>
                                <p class="text-gray-600 mb-6 line-clamp-2 leading-relaxed">{{ $type->description ?? 'Experience luxury at its finest in this beautifully appointed room.' }}</p>
                                <div class="flex items-center justify-between pt-5 border-t border-gray-100">
                                    <span class="text-sm text-gray-500 flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        {{ $type->capacity }} Guests
                                    </span>
                                    <a href="{{ route('hotel.book', ['room_type' => $type->id]) }}"
                                       class="text-indigo-600 font-bold hover:text-indigo-800 text-sm flex items-center gap-1 transition">
                                        Book Now
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-20 text-center">
                            <p class="text-gray-400 italic text-lg">Rooms coming soon — check back shortly.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Gallery --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <section id="gallery" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="text-center mb-12">
                    <span class="text-indigo-600 font-bold tracking-widest uppercase text-sm">Gallery</span>
                    <h2 class="text-4xl font-serif font-bold mt-2 text-gray-900">A Glimpse Inside</h2>
                    <div class="w-20 h-1 bg-gold mx-auto mt-4 rounded-full"></div>
                </div>

                {{-- ── Admin: Add Photo Panel ── --}}
                @if(auth()->check() && strtolower(auth()->user()->role ?? '') === 'admin')
                    <details class="add-photo-panel mb-8 max-w-lg mx-auto">
                        <summary class="flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition cursor-pointer select-none shadow-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Add Photo
                        </summary>

                        <form action="{{ route('tenant.gallery.store') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              class="mt-4 p-6 bg-gray-50 rounded-2xl border border-gray-200 space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Photo</label>
                                <input type="file" name="photo" required accept="image/*"
                                       class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                @error('photo') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1.5">Caption <span class="text-gray-400 font-normal normal-case">(optional)</span></label>
                                <input type="text" name="caption" maxlength="255" placeholder="e.g. The lobby lounge"
                                       class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            </div>
                            <button type="submit"
                                    class="w-full px-6 py-3 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow">
                                Upload Photo
                            </button>
                        </form>
                    </details>
                @endif

                {{-- ── Photo Grid ── --}}
                <div class="gallery-grid">
                    @forelse($galleryImages as $image)
                        <div class="gallery-card">
                            <img src="{{ $image->url }}" alt="{{ $image->caption ?? $hotel_name }}" loading="lazy">

                            @if($image->caption)
                                <div class="caption">{{ $image->caption }}</div>
                            @endif

                            {{-- Admin: Remove button --}}
                            @if(auth()->check() && strtolower(auth()->user()->role ?? '') === 'admin')
                                <form action="{{ route('tenant.gallery.destroy', $image) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove this photo from the gallery?')"
                                      class="absolute top-0 right-0 m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-btn" title="Remove photo">&times;</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="empty-gallery">
                            No photos yet.
                            @if(auth()->check() && strtolower(auth()->user()->role ?? '') === 'admin')
                                Click <strong>"Add Photo"</strong> above to build your gallery.
                            @endif
                        </p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- About --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <section id="about" class="py-24 bg-luxury text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid md:grid-cols-2 gap-16 items-center">
                    <div>
                        <span class="text-gold font-bold tracking-widest uppercase text-sm">About Us</span>
                        <h2 class="text-4xl font-serif font-bold mt-2 mb-6 leading-snug">
                            Where Every Detail<br>
                            <span class="text-gold">Tells a Story</span>
                        </h2>
                        <div class="space-y-4 text-gray-300 leading-relaxed">
                            <p>
                                At <strong class="text-white">{{ $hotel_name }}</strong>, hospitality is not just a service — it's an art.
                                From the moment you step through our doors, every detail has been curated with your comfort in mind.
                            </p>
                            <p>
                                Whether you're here for business, celebration, or simply to escape the ordinary, our dedicated team ensures your stay
                                is nothing short of exceptional.
                            </p>
                        </div>
                        <a href="#rooms"
                           class="inline-flex items-center mt-8 px-8 py-3 border border-gold text-gold font-bold text-sm rounded-full hover:bg-gold hover:text-gray-900 transition-all">
                            Explore Rooms &rarr;
                        </a>
                    </div>
                    <div class="hidden md:block relative">
                        <div class="rounded-3xl overflow-hidden shadow-2xl border border-white/10">
                            <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&q=80&w=1974"
                                 class="w-full h-96 object-cover" alt="{{ $hotel_name }}">
                        </div>
                        <div class="absolute -bottom-6 -left-6 bg-gold text-gray-900 px-6 py-4 rounded-2xl shadow-xl">
                            <p class="text-3xl font-serif font-bold">{{ $roomTypes->count() }}</p>
                            <p class="text-xs font-bold uppercase tracking-wider">Room Types</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ═══════════════════════════════════════════════════════════ --}}
        {{-- Footer --}}
        {{-- ═══════════════════════════════════════════════════════════ --}}
        <footer class="bg-gray-950 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="text-center md:text-left">
                        <span class="text-2xl font-serif font-bold">{{ $hotel_name }}</span>
                        <p class="text-gray-500 text-sm mt-1">&copy; {{ date('Y') }} {{ $hotel_name }}. All rights reserved.</p>
                    </div>
                    <div class="flex items-center gap-6 text-sm text-gray-500">
                        <a href="#rooms"   class="hover:text-white transition">Rooms</a>
                        <a href="#gallery" class="hover:text-white transition">Gallery</a>
                        <a href="#about"   class="hover:text-white transition">About</a>
                        @auth
                            <a href="{{ url('/dashboard') }}" class="hover:text-indigo-400 transition font-medium">Dashboard</a>
                        @else
                            <a href="{{ url('/login') }}" class="hover:text-indigo-400 transition">Staff Login</a>
                        @endauth
                    </div>
                </div>
            </div>
        </footer>

    </body>
</html>
