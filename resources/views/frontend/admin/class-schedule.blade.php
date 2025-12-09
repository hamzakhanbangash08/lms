@extends('frontend.layouts.main_master')
@section('content')

<div class="content-body">
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <!-- Replaced calendar events with Pakistani teachers list -->
            <div class="col-xl-3 col-xxl-3">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-intro-title">Teachers</h4>
                        <div class="">
                            <div id="external-teachers" class="my-3">
                                <p>Drag and drop teachers into the calendar</p>
                                <div class="external-event btn-primary light" data-class="bg-primary" data-teacher="Dr. Ahmad Ali" data-subject="Computer Science">
                                    <i class="fa fa-user"></i><span>Dr. Ahmad Ali - CS</span>
                                </div>
                                <div class="external-event btn-success light" data-class="bg-success" data-teacher="Prof. Fatima Khan" data-subject="Mathematics">
                                    <i class="fa fa-user"></i><span>Prof. Fatima Khan - Math</span>
                                </div>
                                <div class="external-event btn-info light" data-class="bg-info" data-teacher="Dr. Hassan Sheikh" data-subject="Physics">
                                    <i class="fa fa-user"></i><span>Dr. Hassan Sheikh - Physics</span>
                                </div>
                                <div class="external-event btn-warning light" data-class="bg-warning" data-teacher="Ms. Ayesha Malik" data-subject="English">
                                    <i class="fa fa-user"></i><span>Ms. Ayesha Malik - English</span>
                                </div>
                                <div class="external-event btn-danger light" data-class="bg-danger" data-teacher="Dr. Muhammad Tariq" data-subject="Chemistry">
                                    <i class="fa fa-user"></i><span>Dr. Muhammad Tariq - Chemistry</span>
                                </div>
                                <div class="external-event btn-secondary light" data-class="bg-secondary" data-teacher="Prof. Sadia Rehman" data-subject="Biology">
                                    <i class="fa fa-user"></i><span>Prof. Sadia Rehman - Biology</span>
                                </div>
                                <div class="external-event btn-dark light" data-class="bg-dark" data-teacher="Dr. Usman Qureshi" data-subject="Economics">
                                    <i class="fa fa-user"></i><span>Dr. Usman Qureshi - Economics</span>
                                </div>
                            </div>
                            <!-- checkbox -->
                            <div class="checkbox form-check checkbox-event custom-checkbox pt-3 pb-3">
                                <input type="checkbox" class="form-check-input" id="drop-remove">
                                <label class="form-check-label" for="drop-remove">Remove After Drop</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Added fixed time slots column in the middle -->
            <div class="col-xl-2 col-xxl-2">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-intro-title">Time Slots</h4>
                        <div class="">
                            <div id="external-times" class="my-3">
                                <p>Drag time slots to calendar</p>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="09:00-10:00">
                                    <i class="fa fa-clock"></i><span>9:00 - 10:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="10:00-11:00">
                                    <i class="fa fa-clock"></i><span>10:00 - 11:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="11:00-12:00">
                                    <i class="fa fa-clock"></i><span>11:00 - 12:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="12:00-13:00">
                                    <i class="fa fa-clock"></i><span>12:00 - 13:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="14:00-15:00">
                                    <i class="fa fa-clock"></i><span>14:00 - 15:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="15:00-16:00">
                                    <i class="fa fa-clock"></i><span>15:00 - 16:00</span>
                                </div>
                                <div class="external-event btn-outline-primary" data-class="bg-primary" data-time="16:00-17:00">
                                    <i class="fa fa-clock"></i><span>16:00 - 17:00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modified calendar section to take remaining space -->
            <div class="col-xl-7 col-xxl-7">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Semester Calendar</h4>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="prevSemester">Previous</button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="currentSemester">Current Semester</button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="nextSemester">Next</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="calendar" class="app-fullcalendar"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals remain the same -->
        <div class="modal fade none-border" id="event-modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><strong>Add New Event</strong></h4>
                    </div>
                    <div class="modal-body"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-success save-event waves-effect waves-light">Create event</button>
                        <button type="button" class="btn btn-danger delete-event waves-effect waves-light" data-bs-toggle="modal">Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade none-border" id="add-category">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><strong>Add a category</strong></h4>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label form-label">Category Name</label>
                                    <input class="form-control form-white" placeholder="Enter name" type="text" name="category-name">
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label form-label">Choose Category Color</label>
                                    <select class="form-control form-white default-select" data-placeholder="Choose a color..." name="category-color">
                                        <option value="success">Success</option>
                                        <option value="danger">Danger</option>
                                        <option value="info">Info</option>
                                        <option value="pink">Pink</option>
                                        <option value="primary">Primary</option>
                                        <option value="warning">Warning</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light save-category" data-bs-toggle="modal">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Updated styles for new layout */
.external-event {
    margin-bottom: 8px;
    padding: 8px 12px;
    cursor: move;
    border-radius: 4px;
    font-size: 13px;
    display: flex;
    align-items: center;
}

.external-event i {
    margin-right: 8px;
}

.external-event span {
    flex: 1;
}

/* Custom FullCalendar semester view styles */
.fc-semester-view .fc-daygrid-day {
    min-height: 80px;
}

.fc-semester-view .fc-col-header-cell {
    background-color: #f8f9fa;
    font-weight: 600;
}

.fc-event {
    font-size: 12px;
    padding: 2px 4px;
}

/* Time slots styling */
#external-times .external-event {
    background-color: transparent !important;
    border: 1px solid #007bff;
    color: #007bff;
}

#external-times .external-event:hover {
    background-color: #007bff !important;
    color: white;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize FullCalendar with semester view
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            left: 'title',
            center: '',
            right: 'semesterView,dayGridMonth,timeGridWeek today'
        },
        initialView: 'semesterView',
        views: {
            semesterView: {
                type: 'dayGrid',
                duration: { weeks: 16 }, // Typical semester length
                buttonText: 'Semester',
                dayMaxEvents: 3,
                moreLinkClick: 'popover'
            }
        },
        height: 'auto',
        editable: true,
        droppable: true,
        events: [
            {
                title: 'Dr. Ahmad Ali - Computer Science',
                start: '2024-01-15T09:00:00',
                end: '2024-01-15T10:00:00',
                backgroundColor: '#007bff',
                teacher: 'Dr. Ahmad Ali',
                subject: 'Computer Science'
            },
            {
                title: 'Prof. Fatima Khan - Mathematics',
                start: '2024-01-16T10:00:00',
                end: '2024-01-16T11:00:00',
                backgroundColor: '#28a745',
                teacher: 'Prof. Fatima Khan',
                subject: 'Mathematics'
            },
            {
                title: 'Dr. Hassan Sheikh - Physics',
                start: '2024-01-17T11:00:00',
                end: '2024-01-17T12:00:00',
                backgroundColor: '#17a2b8',
                teacher: 'Dr. Hassan Sheikh',
                subject: 'Physics'
            }
        ],
        eventDidMount: function(info) {
            // Add teacher and subject info to event tooltip
            if (info.event.extendedProps.teacher && info.event.extendedProps.subject) {
                info.el.setAttribute('title',
                    info.event.extendedProps.teacher + ' - ' + info.event.extendedProps.subject
                );
            }
        },
        drop: function(info) {
            // Handle dropped events
            console.log('[v0] Event dropped:', info);
            if (document.getElementById('drop-remove').checked) {
                info.draggedEl.parentNode.removeChild(info.draggedEl);
            }
        }
    });

    calendar.render();

    // Semester navigation
    document.getElementById('prevSemester').addEventListener('click', function() {
        calendar.prev();
    });

    document.getElementById('nextSemester').addEventListener('click', function() {
        calendar.next();
    });

    document.getElementById('currentSemester').addEventListener('click', function() {
        calendar.today();
    });

    var teachersContainer = document.getElementById('external-teachers');
    new FullCalendar.Draggable(teachersContainer, {
        itemSelector: '.external-event',
        eventData: function(eventEl) {
            var teacher = eventEl.getAttribute('data-teacher');
            var subject = eventEl.getAttribute('data-subject');
            return {
                title: teacher + ' - ' + subject,
                backgroundColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
                borderColor: window.getComputedStyle(eventEl, null).getPropertyValue('background-color'),
                textColor: '#fff',
                extendedProps: {
                    teacher: teacher,
                    subject: subject
                }
            };
        }
    });

    var timesContainer = document.getElementById('external-times');
    new FullCalendar.Draggable(timesContainer, {
        itemSelector: '.external-event',
        eventData: function(eventEl) {
            var timeSlot = eventEl.getAttribute('data-time');
            return {
                title: 'Time Slot: ' + timeSlot,
                backgroundColor: '#007bff',
                borderColor: '#007bff',
                textColor: '#fff',
                extendedProps: {
                    timeSlot: timeSlot
                }
            };
        }
    });
});
</script>

@endsection
