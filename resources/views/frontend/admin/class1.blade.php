@extends('frontend.layouts.main_master')
@section('content')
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
                  <!-- <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#add-teacher" class="btn btn-primary btn-event w-100">
                     <span class="align-middle"><i class="ti-plus me-2"></i></span> Add Teacher
                     </a> -->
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
                  <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                  <button type="button" class="btn btn-success save-event waves-effect waves-light">Update event</button>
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
   /* Hide half-hour minor lines */
   .fc .fc-timegrid-slot-minor {
   display: none !important;
   }
.fc-event {
    border-radius: 8px !important;
    padding: 4px !important;
    font-family: Arial, sans-serif;
    box-shadow: 0px 2px 5px rgba(0,0,0,0.15);
}

/* Event ke andar time */
.fc-event-time {
    display: none !important; /* default time hide kar diya */
}

.fc-custom-time {
    font-size: 11px;
    font-weight: bold;
    color: #fff;
}

/* Teacher name */
.fc-custom-teacher {
    font-size: 13px;
    font-weight: 600;
    margin-top: 2px;
    color: #fff;
}

/* Subject */
.fc-custom-subject {
    font-size: 11px;
    color: #f8f9fa;
    opacity: 0.9;
}
/* Row height (time slots) */
.fc-timegrid-slot {
  height: 70px !important;
  }


</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        headerToolbar: {
            left: '',
            center: 'title',
            right: ''
        },
        initialView: 'timeGridWeek',
        titleFormat: () => '6th Semester (Computer Science)',
        dayHeaderFormat: { weekday: 'long' },

        height: 'auto',
        editable: true,
        droppable: true,   // drag-drop allow
        selectable: true,
        selectMirror: true,
        dayMaxEvents: true,
        weekends: true,
         eventOverlap: false,

        slotMinTime: '08:30:00',
        slotMaxTime: '15:30:00',
        slotDuration: '01:00:00',
        slotLabelInterval: '01:00',
        initialDate: '2024-02-11',
        allDaySlot: false,

          // ✅ Jab empty slot select ho
    select: function(info) {
        // Modal open karein
        $('#event-modal').modal('show');

        // Modal ke inputs reset karein
        $('.modal-body').html(`
            <form id="slotForm">
                <label>Teacher</label>
                <input type="text" class="form-control" name="teacher" placeholder="Enter Teacher Name" required>
                <label class="mt-2">Subject</label>
                <input type="text" class="form-control" name="subject" placeholder="Enter Subject" required>
            </form>
        `);

        // Save button pe click
        $('.save-event').off('click').on('click', function() {
            let teacher = $('[name="teacher"]').val();
            let subject = $('[name="subject"]').val();

            if (teacher && subject) {
                calendar.addEvent({
                    start: info.start,
                    end: info.end,
                    title: `${teacher} - ${subject}`,
                    backgroundColor: '#007bff',
                    borderColor: '#007bff',
                    textColor: '#fff',
                    extendedProps: { teacher: teacher, subject: subject }
                });
                $('#event-modal').modal('hide');
            }
        });
    },

// ✅ Event pe click -> edit/delete
    eventClick: function(info) {
        let event = info.event;
        $('#event-modal').modal('show');
        $('.modal-body').html(`
            <form id="editForm">
                <label>Teacher</label>
                <input type="text" class="form-control" name="teacher" value="${event.extendedProps.teacher}" required>
                <label class="mt-2">Subject</label>
                <input type="text" class="form-control" name="subject" value="${event.extendedProps.subject}" required>
            </form>
        `);

        // Update event
        $('.save-event').off('click').on('click', function() {
            event.setProp('title', `${$('[name="teacher"]').val()} - ${$('[name="subject"]').val()}`);
            event.setExtendedProp('teacher', $('[name="teacher"]').val());
            event.setExtendedProp('subject', $('[name="subject"]').val());
            $('#event-modal').modal('hide');
        });

        // Delete event
        $('.delete-event').off('click').on('click', function() {
            event.remove();
            $('#event-modal').modal('hide');
        });
    },
 // ✅ Jab teacher drag-drop ho
    eventReceive: function(info) {
        // 1 hour fix
        let end = new Date(info.event.start.getTime() + (60 * 60 * 1000));
        info.event.setEnd(end);

        // check overlapping
        let overlap = calendar.getEvents().some(ev =>
            ev !== info.event &&
            ev.start < info.event.end &&
            ev.end > info.event.start
        );

        if (overlap) {
            info.event.remove(); // remove duplicate slot
            alert("❌ Is slot me already class assigned hai!");
        }

        // remove from left panel agar checked hai
        if (document.getElementById('drop-remove')?.checked) {
            info.draggedEl.parentNode.removeChild(info.draggedEl);
        }
    },
        // ✅ Custom Slot Labels (08:30 AM - 09:30 AM format)
        slotLabelContent: function(arg) {
            let start = arg.date;
            let end = new Date(start.getTime() + 60 * 60 * 1000); // +1 hour

            let startTime = start.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });
            let endTime = end.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });

            return {
                html: `<span style="font-size:12px;">${startTime} - ${endTime}</span>`
            };
        },

        // Custom Event Content (time + teacher + subject)
        eventContent: function(arg) {
            let start = arg.event.start;
            let end = arg.event.end;

            let startTime = start.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            let endTime = end.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

            let teacher = arg.event.extendedProps.teacher || '';
            let subject = arg.event.extendedProps.subject || '';

            return {
                html: `
                    <div style="font-size:11px; font-weight:bold;">${startTime} - ${endTime}</div>
                    <div style="font-size:12px;">${teacher}</div>
                    <div style="font-size:11px; color:#222;">${subject}</div>
                `
            };
        },

        // Sunday ko holiday mark karna
        dayCellDidMount: function(info) {
            if (info.date.getDay() === 0) {
                info.el.style.backgroundColor = "#fffadf";
                info.el.style.color = "#721c24";
                info.el.style.pointerEvents = "none";
                if (info.view.type === "timeGridWeek" || info.view.type === "timeGridDay") {
                    info.el.innerHTML += "<div style='text-align:center; font-weight:bold; color:#721c24;'>Holiday</div>";
                }
            }
        },

        // Tooltip
        eventDidMount: function(info) {
            if (info.event.extendedProps.teacher && info.event.extendedProps.room) {
                info.el.setAttribute('title',
                    `${info.event.extendedProps.teacher} - ${info.event.extendedProps.subject}\n${info.event.extendedProps.room}`
                );
            }
        },

        // Jab external teacher drop ho (sirf yeh use karna)
        eventReceive: function(info) {
            // force 1 hour slot
            let end = new Date(info.event.start.getTime() + (60 * 60 * 1000));
            info.event.setEnd(end);

            // agar "remove after drop" checked hai
            if (document.getElementById('drop-remove')?.checked) {
                info.draggedEl.parentNode.removeChild(info.draggedEl);
            }
        },

        // Sample Events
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
                start: '2024-02-13T08:30:00',
                end: '2024-02-13T09:30:00',
                backgroundColor: '#ffc107',
                borderColor: '#ffc107',
                extendedProps: {
                    teacher: 'Ms. Ayesha Malik',
                    subject: 'English',
                    room: 'Room 205'
                }
            }
        ]
    });

    calendar.render();

    // External Draggable Teachers
    var containerEl = document.getElementById('external-teachers');
    new FullCalendar.Draggable(containerEl, {
        itemSelector: '.teacher-item',
        eventData: function(eventEl) {
            var teacherName = eventEl.getAttribute('data-teacher');
            var subject = eventEl.getAttribute('data-subject');
            var bgClass = eventEl.getAttribute('data-class');

            return {
                title: `${teacherName} - ${subject}`,
                duration: '01:00',
                backgroundColor: getColorFromClass(bgClass),
                borderColor: getColorFromClass(bgClass),
                textColor: '#fff',
                extendedProps: { teacher: teacherName, subject: subject }
            };
        }
    });

    // Color mapping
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
});
</script>

@endsection
