<?php include "include/head.php";?>
<?php include "include/header.php";?>
<?php include "include/sidebar.php";?>
       
<div class="content-body">
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <!-- Teachers List -->
            <div class="col-xl-3 col-xxl-3">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Teachers</h4>
                    </div>
                    <div class="card-body">
                        <div id="external-teachers" class="my-3">
                            <p>Drag teachers to assign classes</p>
                            <div class="external-event teacher-item btn-primary light" data-class="bg-primary" data-teacher="Dr. Ahmad Ali" data-subject="Computer Science">
                                <i class="fa fa-move"></i><span>Dr. Ahmad Ali - Computer Science</span>
                            </div>
                            <div class="external-event teacher-item btn-success light" data-class="bg-success" data-teacher="Prof. Fatima Khan" data-subject="Mathematics">
                                <i class="fa fa-move"></i><span>Prof. Fatima Khan - Mathematics</span>
                            </div>
                            <div class="external-event teacher-item btn-info light" data-class="bg-info" data-teacher="Dr. Hassan Sheikh" data-subject="Physics">
                                <i class="fa fa-move"></i><span>Dr. Hassan Sheikh - Physics</span>
                            </div>
                            <div class="external-event teacher-item btn-warning light" data-class="bg-warning" data-teacher="Ms. Ayesha Malik" data-subject="English">
                                <i class="fa fa-move"></i><span>Ms. Ayesha Malik - English</span>
                            </div>
                            <div class="external-event teacher-item btn-danger light" data-class="bg-danger" data-teacher="Dr. Muhammad Tariq" data-subject="Chemistry">
                                <i class="fa fa-move"></i><span>Dr. Muhammad Tariq - Chemistry</span>
                            </div>
                            <div class="external-event teacher-item btn-secondary light" data-class="bg-secondary" data-teacher="Prof. Sadia Noor" data-subject="Biology">
                                <i class="fa fa-move"></i><span>Prof. Sadia Noor - Biology</span>
                            </div>
                        </div>
                        <!-- checkbox -->
                        <div class="checkbox form-check checkbox-event custom-checkbox pt-3 pb-3">
                            <input type="checkbox" class="form-check-input" id="drop-remove">
                            <label class="form-check-label" for="drop-remove">Remove After Drop</label>
                        </div>
                        <!-- Added Add Teacher button at bottom -->
                        <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-teacher" class="btn btn-primary btn-event w-100">
                            <span class="align-middle"><i class="ti-plus me-2"></i></span> Add Teacher
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Expanded Calendar Section to take more space -->
            <div class="col-xl-9 col-xxl-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">University Timetable</h4>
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
        
        <!-- Added Add Teacher Modal -->
        <div class="modal fade none-border" id="add-teacher">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title"><strong>Add New Teacher</strong></h4>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label form-label">Teacher Name</label>
                                    <input class="form-control form-white" placeholder="Enter teacher name" type="text" name="teacher-name">
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label form-label">Subject</label>
                                    <input class="form-control form-white" placeholder="Enter subject" type="text" name="teacher-subject">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger light waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light save-teacher">Add Teacher</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Updated styles for new layout */
.avatar {
    width: 32px;
    height: 32px;
}

.avatar-initial {
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}

.teacher-item {
    margin-bottom: 10px;
    cursor: move;
    padding: 8px 12px;
    border-radius: 4px;
    display: block;
    text-align: left;
}

.teacher-item:hover {
    opacity: 0.8;
}

/* Fixed FullCalendar event styling to prevent overlapping */
.fc-event {
    font-size: 11px !important;
    padding: 2px 4px !important;
    margin: 1px 0 !important;
    border-radius: 3px !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
}

.fc-event-title {
    font-weight: 500 !important;
    line-height: 1.2 !important;
}

.fc-daygrid-event {
    margin-top: 1px !important;
    margin-bottom: 1px !important;
}

.fc-daygrid-day-events {
    margin-top: 2px !important;
}

/* Improved time grid styling */
.fc-timegrid-slot {
    height: 40px !important;
}

.fc-timegrid-event {
    font-size: 10px !important;
    padding: 1px 3px !important;
}

.fc-col-header-cell {
    background-color: #f8f9fa;
    font-weight: 600;
    padding: 8px 4px !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'timeGridWeek,timeGridDay' // Only week and day views, removed month
        },
        initialView: 'timeGridWeek', // Start with week view
        height: 'auto',
        editable: true,
        droppable: true,
        selectable: true,
        selectMirror: true,
        dayMaxEvents: true,
        weekends: true,
        slotMinTime: '08:00:00',
        slotMaxTime: '18:00:00',
        slotDuration: '01:00:00',
        snapDuration: '00:30:00',
        events: [
            {
                title: 'Dr. Hassan Sheikh - Physics',
                start: '2024-02-12T10:30:00',
                end: '2024-02-12T11:30:00',
                backgroundColor: '#17a2b8',
                borderColor: '#17a2b8',
                extendedProps: {
                    teacher: 'Dr. Hassan Sheikh',
                    subject: 'Physics',
                    room: 'Room 301'
                }
            },
            {
                title: 'Ms. Ayesha Malik - English',
                start: '2024-02-13T08:00:00',
                end: '2024-02-13T09:00:00',
                backgroundColor: '#ffc107',
                borderColor: '#ffc107',
                extendedProps: {
                    teacher: 'Ms. Ayesha Malik',
                    subject: 'English',
                    room: 'Room 205'
                }
            }
        ],
        eventDidMount: function(info) {
            if (info.event.extendedProps.teacher && info.event.extendedProps.room) {
                info.el.setAttribute('title', 
                    info.event.extendedProps.teacher + ' - ' + 
                    info.event.extendedProps.subject + '\n' + 
                    info.event.extendedProps.room
                );
            }
        },
        drop: function(info) {
            var teacherName = info.draggedEl.getAttribute('data-teacher');
            var subject = info.draggedEl.getAttribute('data-subject');
            
            calendar.addEvent({
                title: teacherName + ' - ' + subject,
                start: info.date,
                end: new Date(info.date.getTime() + (60 * 60 * 1000)),
                backgroundColor: info.draggedEl.getAttribute('data-class').replace('bg-', '#'),
                extendedProps: {
                    teacher: teacherName,
                    subject: subject,
                    room: 'TBD'
                }
            });

            if (document.getElementById('drop-remove').checked) {
                info.draggedEl.parentNode.removeChild(info.draggedEl);
            }
        }
    });

    calendar.render();

    var containerEl = document.getElementById('external-teachers');
    new FullCalendar.Draggable(containerEl, {
        itemSelector: '.teacher-item',
        eventData: function(eventEl) {
            var teacherName = eventEl.getAttribute('data-teacher');
            var subject = eventEl.getAttribute('data-subject');
            var bgClass = eventEl.getAttribute('data-class');
            
            return {
                title: teacherName + ' - ' + subject,
                backgroundColor: getColorFromClass(bgClass),
                borderColor: getColorFromClass(bgClass),
                textColor: '#fff',
                extendedProps: {
                    teacher: teacherName,
                    subject: subject
                }
            };
        }
    });

    function getColorFromClass(className) {
        const colorMap = {
            'bg-primary': '#007bff',
            'bg-success': '#28a745',
            'bg-info': '#17a2b8',
            'bg-warning': '#ffc107',
            'bg-danger': '#dc3545',
            'bg-secondary': '#6c757d'
        };
        return colorMap[className] || '#007bff';
    }

    document.querySelector('.save-teacher').addEventListener('click', function() {
        var teacherName = document.querySelector('input[name="teacher-name"]').value;
        var subject = document.querySelector('input[name="teacher-subject"]').value;
        
        if (teacherName && subject) {
            var teachersContainer = document.getElementById('external-teachers');
            var newTeacher = document.createElement('div');
            newTeacher.className = 'external-event teacher-item btn-primary light';
            newTeacher.setAttribute('data-class', 'bg-primary');
            newTeacher.setAttribute('data-teacher', teacherName);
            newTeacher.setAttribute('data-subject', subject);
            newTeacher.innerHTML = '<i class="fa fa-move"></i><span>' + teacherName + ' - ' + subject + '</span>';
            
            teachersContainer.appendChild(newTeacher);
            
            new FullCalendar.Draggable(teachersContainer, {
                itemSelector: '.teacher-item',
                eventData: function(eventEl) {
                    var teacherName = eventEl.getAttribute('data-teacher');
                    var subject = eventEl.getAttribute('data-subject');
                    var bgClass = eventEl.getAttribute('data-class');
                    
                    return {
                        title: teacherName + ' - ' + subject,
                        backgroundColor: getColorFromClass(bgClass),
                        borderColor: getColorFromClass(bgClass),
                        textColor: '#fff',
                        extendedProps: {
                            teacher: teacherName,
                            subject: subject
                        }
                    };
                }
            });
            
            document.querySelector('input[name="teacher-name"]').value = '';
            document.querySelector('input[name="teacher-subject"]').value = '';
            bootstrap.Modal.getInstance(document.getElementById('add-teacher')).hide();
        }
    });
});
</script>

<?php include "include/footer.php";?>
<?php include "include/script.php";?>
