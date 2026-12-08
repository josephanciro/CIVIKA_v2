@extends('layouts.app')

@section('title', 'Calendar | Project Manager')
@section('main-class', 'calendar-main')

@push('styles')
    @vite(['resources/css/calendar/index.css'])
@endpush

@section('content')
<div class="calendar-page">
    <div class="calendar-page-heading">
        <div><h1>Project Calendar</h1><p>Manage project meetings, deadlines, and important dates.</p></div>
        <button class="calendar-primary-button" id="addEventButton" type="button"><i class="fa-solid fa-plus"></i> Add Event</button>
    </div>

    <div class="calendar-summary-grid">
        <article class="calendar-summary-card"><div class="calendar-summary-icon"><i class="fa-regular fa-calendar"></i></div><div><p>Events This Month</p><strong id="monthEventCount">0</strong></div></article>
        <article class="calendar-summary-card"><div class="calendar-summary-icon"><i class="fa-solid fa-clock"></i></div><div><p>Upcoming Events</p><strong id="upcomingEventCount">0</strong></div></article>
        <article class="calendar-summary-card"><div class="calendar-summary-icon"><i class="fa-solid fa-calendar-check"></i></div><div><p>Events Today</p><strong id="todayEventCount">0</strong></div></article>
    </div>

    <div class="calendar-layout">
        <section class="calendar-panel">
            <div class="calendar-toolbar"><h2 id="monthTitle">Month Year</h2><div class="calendar-controls">
                <button class="calendar-control" id="previousMonth" type="button" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="calendar-control today-control" id="todayButton" type="button">Today</button>
                <button class="calendar-control" id="nextMonth" type="button" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
            </div></div>
            <div class="calendar-weekdays"><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span></div>
            <div class="calendar-grid" id="calendarGrid"></div>
            <div class="calendar-legend"><span><i class="event-dot meeting"></i> Meeting</span><span><i class="event-dot deadline"></i> Deadline</span><span><i class="event-dot site"></i> Site Visit</span><span><i class="event-dot other"></i> Other</span></div>
        </section>
        <aside class="calendar-side-panel">
            <section class="calendar-side-section"><h2>Selected Date</h2><p class="selected-date-label" id="selectedDateLabel"></p><div id="selectedDateEvents" class="calendar-event-list"></div></section>
            <section class="calendar-side-section"><h2>Upcoming Events</h2><div id="upcomingEvents"></div></section>
        </aside>
    </div>
    <p class="calendar-storage-note"><i class="fa-solid fa-circle-info"></i> Calendar events are saved in this browser only; they are not yet stored in the app database.</p>
</div>

<div class="calendar-modal-backdrop" id="eventModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="calendar-modal"><div class="calendar-modal-header"><h2 id="modalTitle">Add Calendar Event</h2><button class="calendar-modal-close" id="closeModalButton" type="button" aria-label="Close"><i class="fa-solid fa-xmark"></i></button></div>
        <form class="calendar-modal-form" id="eventForm">
            <div class="calendar-form-group"><label for="eventTitle">Event title *</label><input id="eventTitle" name="title" type="text" maxlength="100" placeholder="e.g. Project Meeting" required></div>
            <div class="calendar-form-row"><div class="calendar-form-group"><label for="eventDate">Date *</label><input id="eventDate" name="date" type="date" required></div><div class="calendar-form-group"><label for="eventTime">Time</label><input id="eventTime" name="time" type="time"></div></div>
            <div class="calendar-form-group"><label for="eventType">Event type</label><select id="eventType" name="type"><option value="meeting">Meeting</option><option value="deadline">Deadline</option><option value="site">Site Visit</option><option value="other">Other</option></select></div>
            <div class="calendar-form-group"><label for="eventDescription">Description</label><textarea id="eventDescription" name="description" maxlength="500" placeholder="Add event details (optional)"></textarea></div>
            <div class="calendar-modal-actions"><button class="calendar-secondary-button" id="cancelEventButton" type="button">Cancel</button><button class="calendar-primary-button" type="submit"><i class="fa-solid fa-check"></i> Save Event</button></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    @vite(['resources/js/calendar/index.js'])
@endpush
