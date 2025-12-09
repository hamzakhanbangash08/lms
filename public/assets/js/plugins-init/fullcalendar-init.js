
"use strict"

function fullCalender(){
	
	/* initialize the external events
		-----------------------------------------------------------------*/

		var containerEl = document.getElementById('external-events');
		if($('#external-events').length > 0){
			new FullCalendar.Draggable(containerEl, {
			  itemSelector: '.external-event',
			  eventData: function(eventEl) {
				return {
				  title: eventEl.innerText.trim()
				}
			  }
			 
			});
		}
		/* initialize the calendar -----------------------------------------------------------------*/
var calendarEl = document.getElementById('calendar');
// var calendar = new FullCalendar.Calendar(calendarEl, {
//   headerToolbar: {
//     // left: 'prev,next today',
//     // center: 'title',
//     // right: 'timeGridWeek,timeGridDay'
//     left: '',
//     center: '',
//     right: ''
//   },

//   initialView: 'timeGridWeek',

//   // Only show 8 AM to 8 PM
//   slotMinTime: '08:30:00',
//   slotMaxTime: '15:30:00',
//   allDaySlot: false, // removes the all-day section at the top


//   expandRows: true,
//   height: '100%', // optional
//   //height: 'auto', // optional

//   selectable: true,
//   selectMirror: true,

//   // Prevent selecting outside 8 AM - 8 PM
//   selectAllow: function(selectInfo) {
//     return (
//       selectInfo.start.getHours() >= 8 &&
//       selectInfo.end.getHours() <= 20
//     );
//   },

//   select: function(arg) {
//     var title = prompt('Event Title:');
//     if (title) {
//       calendar.addEvent({
//         title: title,
//         start: arg.start,
//         end: arg.end,
//         allDay: arg.allDay
//       });
//     }
//     calendar.unselect();
//   },

//   editable: true,
//   droppable: true,
//   drop: function(arg) {
//     if (document.getElementById('drop-remove').checked) {
//       arg.draggedEl.parentNode.removeChild(arg.draggedEl);
//     }
//   },

//   initialDate: '2021-02-13',
//   weekNumbers: true,
//   navLinks: true,
//   nowIndicator: true
//});



/*
var calendar = new FullCalendar.Calendar(calendarEl, {
  headerToolbar: {
    left: '',
    center: 'title',
    right: ''
  },
  titleFormat: () => {
    return '6th Semester (Computer Science) '; // Your custom title text
  },
  initialView: 'timeGridWeek',

  // Show only day names (hide dates)
  dayHeaderContent: function(arg) {
    return arg.date.toLocaleDateString('en-US', { weekday: 'short' }); 
    // output: Sun, Mon, Tue...
  },

  slotMinTime: '08:30:00',
  slotMaxTime: '16:30:00',
  allDaySlot: false,
  expandRows: true,
  height: '100%',

  selectable: true,
  selectMirror: true,

  selectAllow: function(selectInfo) {
    return (
      selectInfo.start.getHours() >= 8 &&
      selectInfo.end.getHours() <= 20
    );
  },

  select: function(arg) {
    var title = prompt('Event Title:');
    if (title) {
      calendar.addEvent({
        title: title,
        start: arg.start,
        end: arg.end,
        allDay: arg.allDay
      });
    }
    calendar.unselect();
  },

  editable: true,
  droppable: true,
  drop: function(arg) {
    if (document.getElementById('drop-remove').checked) {
      arg.draggedEl.parentNode.removeChild(arg.draggedEl);
    }
  },

  initialDate: '2021-02-13',
  weekNumbers: true,
  navLinks: true,
  nowIndicator: true
});
*/


calendar.render();
}
	
	
	
jQuery(window).on('load',function(){
	setTimeout(function(){
		fullCalender();	
	}, 1000);
	
	
});	


		

