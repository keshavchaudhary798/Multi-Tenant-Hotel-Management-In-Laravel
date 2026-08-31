<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Master Booking Calendar') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                <div id="calendar" class="min-h-[700px]"></div>
            </div>
        </div>
    </div>

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = document.documentElement.classList.contains('dark');
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listMonth'
                },
                events: '{{ route('tenant.calendar.events') }}',
                eventClick: function(info) {
                    if (info.event.url) {
                        window.open(info.event.url, "_blank");
                        info.jsEvent.preventDefault();
                    }
                },
                themeSystem: 'standard',
                height: 'auto',
                aspectRatio: 1.8,
                eventTimeFormat: {
                    hour: 'numeric',
                    minute: '2-digit',
                    meridiem: 'short'
                }
            });
            calendar.render();
        });
    </script>

    <style>
        .fc { font-family: 'Inter', sans-serif !important; border: none !important; }
        .fc-toolbar-title { font-weight: 900 !important; text-transform: uppercase; letter-spacing: -0.025em; }
        .fc-button {
            background: #4f46e5 !important;
            border: none !important;
            border-radius: 12px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            font-size: 11px !important;
            padding: 10px 16px !important;
        }
        .fc-button:hover { background: #4338ca !important; }
        .fc-button-active { background: #3730a3 !important; }
        .fc-daygrid-event { border-radius: 8px !important; padding: 4px 8px !important; font-weight: 700 !important; font-size: 12px !important; }
        .fc-col-header-cell { padding: 15px 0 !important; font-size: 12px !important; text-transform: uppercase !important; letter-spacing: 0.1em !important; }

        /* Light mode */
        .fc-toolbar-title { color: #111827 !important; }
        .fc-col-header-cell { color: #9ca3af !important; }
        .fc-day-today { background: #f5f3ff !important; }

        /* Dark mode overrides */
        .dark .fc-toolbar-title { color: #f3f4f6 !important; }
        .dark .fc-col-header-cell { color: #6b7280 !important; }
        .dark .fc-day { background: #1f2937 !important; color: #d1d5db !important; }
        .dark .fc-day-today { background: #312e81 !important; }
        .dark .fc-daygrid-day-number { color: #d1d5db !important; }
        .dark .fc-scrollgrid { border-color: #374151 !important; }
        .dark .fc-scrollgrid td, .dark .fc-scrollgrid th { border-color: #374151 !important; }
        .dark .fc-list-event { background: #1f2937 !important; color: #d1d5db !important; }
        .dark .fc-list-day-cushion { background: #111827 !important; color: #9ca3af !important; }
        .dark .fc-list-event-title a { color: #d1d5db !important; }
    </style>
</x-app-layout>
