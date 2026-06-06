<x-filament-panels::page>
    <div
        x-data="{
            events: @js($calendarEvents),
            statusFilter: '',
            urgentOnly: false,
            calendar: null,
            filteredEvents() {
                return this.events.filter((event) => {
                    const kind = event.extendedProps?.kind ?? 'appointment';

                    if (kind !== 'appointment') {
                        return true;
                    }

                    const status = event.extendedProps?.status ?? '';
                    const isUrgent = event.extendedProps?.is_urgent ?? false;

                    if (this.statusFilter && status !== this.statusFilter) {
                        return false;
                    }

                    if (this.urgentOnly && !isUrgent) {
                        return false;
                    }

                    return true;
                });
            },
            refreshEvents() {
                if (!this.calendar) {
                    return;
                }

                this.calendar.removeAllEvents();
                this.filteredEvents().forEach((event) => this.calendar.addEvent(event));
            },
            initCalendar() {
                this.calendar = new FullCalendar.Calendar(this.$refs.calendar, {
                    initialView: 'dayGridMonth',
                    nowIndicator: true,
                    height: 'auto',
                    editable: true,
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: this.filteredEvents(),
                    eventTimeFormat: { hour: '2-digit', minute: '2-digit', meridiem: false },
                    eventClick(info) {
                        if (info.event.url) {
                            info.jsEvent.preventDefault();
                            window.location.href = info.event.url;
                        }
                    },
                    eventDrop: (info) => {
                        const appointmentId = info.event.extendedProps?.appointment_id;

                        if (!appointmentId) {
                            info.revert();
                            return;
                        }

                        $wire.rescheduleAppointment(appointmentId, info.event.start.toISOString());
                    },
                });
                this.calendar.render();
            }
        }"
        x-init="initCalendar"
        class="rounded-lg bg-white p-4 shadow dark:bg-gray-900"
    >
        <div class="mb-4 flex flex-wrap items-center gap-4">
            <select
                x-model="statusFilter"
                @change="refreshEvents"
                class="rounded-md border-gray-300 text-sm shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <option value="">All statuses</option>
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="arrived">Arrived</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>

            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" x-model="urgentOnly" @change="refreshEvents" class="rounded border-gray-300">
                Urgent only
            </label>
        </div>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
        <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
        <div x-ref="calendar"></div>
    </div>
</x-filament-panels::page>
