@extends('frontend.layouts.main_master')
@section('content')

<div class="content-body">
   <div class="container-fluid py-3">
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="heading mb-0">Mark Teacher Attendance</h4>
            <div>
               <button class="btn btn-secondary me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
            </div>
         </div>

         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- Department Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        <option>Computer Science</option>
                        <option>Software Engineering</option>
                        <option>Information Technology</option>
                        <option>Mathematics</option>
                        <option>Physics</option>
                        <option>English</option>
                        <option>Business Administration</option>
                     </select>
                  </div>
                  <!-- Designation Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-user-tie me-1"></i> Designation</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Designations</option>
                        <option>Professor</option>
                        <option>Associate Professor</option>
                        <option>Assistant Professor</option>
                        <option>Lecturer</option>
                        <option>Visiting Faculty</option>
                     </select>
                  </div>
                  <!-- Shift Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-clock me-1"></i> Shift</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Shifts</option>
                        <option>Morning (8:00 AM - 2:00 PM)</option>
                        <option>Evening (2:00 PM - 8:00 PM)</option>
                        <option>Night (6:00 PM - 10:00 PM)</option>
                     </select>
                  </div>
                  <!-- Status Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option>Marked</option>
                        <option>Not Marked</option>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <div class="card shadow-sm rounded-3">
         <div class="card-body">
            <!-- Tabs -->
            <ul class="nav nav-tabs" id="scheduleTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#today" type="button" role="tab">Today's Teaching Schedule</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="previous-tab" data-bs-toggle="tab" data-bs-target="#previous" type="button" role="tab">Previous Teaching Schedule</button>
               </li>
            </ul>

            <div class="tab-content pt-3">
               <!-- TODAY -->
               <div class="tab-pane fade show active" id="today" role="tabpanel" aria-labelledby="today-tab">
                  <div class="row row-cols-1 row-cols-md-3 g-4" id="todayGrid">

                     <!-- Static Card A - Marked (blue) -->
                     <div class="col">
                        <div class="card h-100 border-primary"
                            data-dept="Computer Science" data-shift="Morning" data-designation="Professor" data-marked="true" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Computer Science Department - Morning Shift</h6>
                                    <small class="text-muted">8:00 AM - 2:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">12 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3">
                                    <small class="text-muted d-block">Present</small>
                                    <strong class="text-success">11</strong>
                                 </div>
                                 <div class="col-3">
                                    <small class="text-muted d-block">Absent</small>
                                    <strong class="text-danger">1</strong>
                                 </div>
                                 <div class="col-3">
                                    <small class="text-muted d-block">Leave</small>
                                    <strong class="text-warning">0</strong>
                                 </div>
                                 <div class="col-3">
                                    <small class="text-muted d-block">%</small>
                                    <strong class="text-primary">92%</strong>
                                 </div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="Computer Science" data-shift="Morning" data-designation="All" data-time="8:00 AM - 2:00 PM" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Static Card B - Unmarked (red tile) -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                            data-dept="Mathematics" data-shift="Evening" data-designation="Lecturer" data-marked="false" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Math Department - Evening Shift</h6>
                                    <small class="text-muted">2:00 PM - 8:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">8 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="Mathematics" data-shift="Evening" data-designation="All" data-time="2:00 PM - 8:00 PM" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Static Card C - Marked -->
                     <div class="col">
                        <div class="card h-100 border-primary"
                            data-dept="Software Engineering" data-shift="Morning" data-designation="Assistant Professor" data-marked="true" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">SE Department - Morning Shift</h6>
                                    <small class="text-muted">8:00 AM - 2:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">10 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">9</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">0</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">1</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">90%</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="Software Engineering" data-shift="Morning" data-designation="All" data-time="8:00 AM - 2:00 PM" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- PREVIOUS -->
               <div class="tab-pane fade" id="previous" role="tabpanel" aria-labelledby="previous-tab">
                  <div class="row row-cols-1 row-cols-md-3 g-4" id="previousGrid">

                     <!-- Prev Card A -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="Physics" data-shift="Evening" data-designation="Professor" data-marked="false" data-date="<?php echo date('Y-m-d', strtotime('-1 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Physics Department - Evening</h6>
                                    <small class="text-muted">2:00 PM - 8:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">6 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="Physics" data-shift="Evening" data-designation="All" data-time="2:00 PM - 8:00 PM" data-date="<?php echo date('Y-m-d', strtotime('-1 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Prev Card B -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="English" data-shift="Morning" data-designation="Lecturer" data-marked="true" data-date="<?php echo date('Y-m-d', strtotime('-2 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">English Department - Morning</h6>
                                    <small class="text-muted">8:00 AM - 2:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">7 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">6</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">1</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">0</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">86%</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="English" data-shift="Morning" data-designation="All" data-time="8:00 AM - 2:00 PM" data-date="<?php echo date('Y-m-d', strtotime('-2 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>

                     <!-- Prev Card C -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="Business Administration" data-shift="Night" data-designation="Visiting Faculty" data-marked="false" data-date="<?php echo date('Y-m-d', strtotime('-3 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Business Admin - Night Shift</h6>
                                    <small class="text-muted">6:00 PM - 10:00 PM</small>
                                 </div>
                                 <span class="badge bg-info">5 Teachers</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance"
                                     data-dept="Business Administration" data-shift="Night" data-designation="All" data-time="6:00 PM - 10:00 PM" data-date="<?php echo date('Y-m-d', strtotime('-3 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Modal: Mark Teacher Attendance -->
<div class="modal fade" id="markAttendanceModal" tabindex="-1" aria-labelledby="markAttendanceLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Teacher Attendance — <small id="modalDepartmentShift">Department - Shift</small></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <!-- Department meta -->
            <div class="mb-3">
               <div class="row g-2">
                  <div class="col-md-6"><strong>Department:</strong> <span id="modalDepartment">-</span></div>
                  <div class="col-md-6"><strong>Shift:</strong> <span id="modalShift">-</span></div>
                  <div class="col-md-4"><strong>Time:</strong> <span id="modalTime">-</span></div>
                  <div class="col-md-4"><strong>Total Teachers:</strong> <span id="modalTeachers">-</span></div>
                  <div class="col-md-4"><strong>Date:</strong> <span id="modalDisplayDate">-</span></div>
               </div>
            </div>

            <!-- Attendance meta fields -->
            <div class="border rounded p-2 mb-3 bg-light">
               <div class="row g-2 align-items-end">
                  <div class="col-md-4">
                     <label class="form-label mb-1">Attendance Date</label>
                     <input type="date" id="attendanceDate" class="form-control">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Check-in Time</label>
                     <input type="time" id="checkinTime" class="form-control">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Marked By</label>
                     <input type="text" id="markedBy" class="form-control" value="Admin" readonly>
                  </div>
               </div>
            </div>

            <!-- Check All -->
            <div class="d-flex justify-content-between align-items-center mb-2">
               <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="checkAllPresent">
                  <label class="form-check-label" for="checkAllPresent">Check All / Uncheck All (Present)</label>
               </div>
               <div><strong>Total:</strong> <span id="teacherCount">-</span> Teachers</div>
            </div>

            <!-- Teacher table (static rows) -->
            <div class="table-responsive">
               <table class="table table-bordered align-middle">
                  <thead class="table-light">
                     <tr>
                        <th style="width:120px">Teacher ID</th>
                        <th>Teacher Name</th>
                        <th style="width:120px">Designation</th>
                        <th style="width:80px" class="text-center">Present</th>
                        <th style="width:80px" class="text-center">Absent</th>
                        <th style="width:80px" class="text-center">Leave</th>
                     </tr>
                  </thead>
                  <tbody id="modalTeacherRows">
                     <!-- Static teacher rows -->
                     <tr>
                        <td>T-CS-001</td>
                        <td>Dr. Muhammad Ahmed</td>
                        <td><small class="badge bg-success">Professor</small></td>
                        <td class="text-center"><input type="radio" name="t1" value="present"></td>
                        <td class="text-center"><input type="radio" name="t1" value="absent"></td>
                        <td class="text-center"><input type="radio" name="t1" value="leave"></td>
                     </tr>
                     <tr>
                        <td>T-CS-002</td>
                        <td>Dr. Fatima Khan</td>
                        <td><small class="badge bg-primary">Assoc. Prof</small></td>
                        <td class="text-center"><input type="radio" name="t2" value="present"></td>
                        <td class="text-center"><input type="radio" name="t2" value="absent"></td>
                        <td class="text-center"><input type="radio" name="t2" value="leave"></td>
                     </tr>
                     <tr>
                        <td>T-CS-003</td>
                        <td>Mr. Hassan Ali</td>
                        <td><small class="badge bg-info">Asst. Prof</small></td>
                        <td class="text-center"><input type="radio" name="t3" value="present"></td>
                        <td class="text-center"><input type="radio" name="t3" value="absent"></td>
                        <td class="text-center"><input type="radio" name="t3" value="leave"></td>
                     </tr>
                     <tr>
                        <td>T-CS-004</td>
                        <td>Ms. Ayesha Malik</td>
                        <td><small class="badge bg-warning">Lecturer</small></td>
                        <td class="text-center"><input type="radio" name="t4" value="present"></td>
                        <td class="text-center"><input type="radio" name="t4" value="absent"></td>
                        <td class="text-center"><input type="radio" name="t4" value="leave"></td>
                     </tr>
                     <tr>
                        <td>T-CS-005</td>
                        <td>Dr. Omar Sheikh</td>
                        <td><small class="badge bg-secondary">Visiting</small></td>
                        <td class="text-center"><input type="radio" name="t5" value="present"></td>
                        <td class="text-center"><input type="radio" name="t5" value="absent"></td>
                        <td class="text-center"><input type="radio" name="t5" value="leave"></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button id="saveAttendanceBtn" type="button" class="btn btn-primary">Save Teacher Attendance</button>
         </div>
      </div>
   </div>
</div>

<!-- JS: Updated for teacher attendance -->
<script>
   (function(){
     // Helpers
     const todayISO = new Date().toISOString().split('T')[0];
     const fmtDateLong = (iso) => new Date(iso).toLocaleDateString('en-US', { weekday:'long', year:'numeric', month:'long', day:'numeric' });

     // Toggle filters
     document.getElementById('toggleFilters').addEventListener('click', function(){
       const card = document.getElementById('filterCard');
       card.style.display = card.style.display === 'none' ? 'block' : 'none';
     });

     // FILTERS - Basic implementation
     function applyFilters(){
       const allCards = document.querySelectorAll('#todayGrid .col, #previousGrid .col');
       allCards.forEach(col => {
         col.style.display = ''; // Show all for now - implement actual filtering logic as needed
       });
     }

     // OPEN MODAL: fill meta, set date/time, apply locking
     const openButtons = document.querySelectorAll('.open-attendance');
     openButtons.forEach(btn => btn.addEventListener('click', function(e){
       const dept = this.dataset.dept;
       const shift = this.dataset.shift;
       const designation = this.dataset.designation;
       const time = this.dataset.time;
       const date = this.dataset.date; // ISO

       // Fill modal
       document.getElementById('modalDepartmentShift').textContent = `${dept} - ${shift} Shift`;
       document.getElementById('modalDepartment').textContent = dept;
       document.getElementById('modalShift').textContent = shift;
       document.getElementById('modalTime').textContent = time;

       // Teachers count is static demo:
       document.getElementById('modalTeachers').textContent = getTeacherCount(dept);
       document.getElementById('teacherCount').textContent = getTeacherCount(dept);

       // Attendance meta
       const dateInput = document.getElementById('attendanceDate');
       const timeInput = document.getElementById('checkinTime');
       dateInput.value = date || todayISO;
       document.getElementById('modalDisplayDate').textContent = fmtDateLong(dateInput.value);

       // default time now (rounded to 5min)
       const now = new Date();
       now.setSeconds(0,0);
       now.setMinutes(now.getMinutes() - (now.getMinutes()%5));
       timeInput.value = now.toTimeString().slice(0,5);

       // Uncheck checkAll
       document.getElementById('checkAllPresent').checked = false;

       // Clear radio selections
       clearAllRadios();

       // Apply locking if date != today
       applyLocking();

       // Show modal (Bootstrap)
       const modalEl = document.getElementById('markAttendanceModal');
       const bsModal = new bootstrap.Modal(modalEl);
       bsModal.show();

       // Attach date change handler to re-apply locking & display
       dateInput.onchange = function(){
         document.getElementById('modalDisplayDate').textContent = fmtDateLong(this.value);
         applyLocking();
       };
     }));

     // Count teachers function (static mapping for demo)
     function getTeacherCount(dept){
       const map = {
         'Computer Science': 12,
         'Mathematics': 8,
         'Software Engineering': 10,
         'Physics': 6,
         'English': 7,
         'Business Administration': 5
       };
       return map[dept] || 5;
     }

     // Check All toggle (present)
     document.getElementById('checkAllPresent').addEventListener('change', function(){
       const checked = this.checked;
       const tb = document.getElementById('modalTeacherRows');
       const rows = tb.querySelectorAll('tr');
       rows.forEach((r, i) => {
         const present = r.querySelector('input[type="radio"][value="present"]');
         const radios = r.querySelectorAll('input[type="radio"]');
         if(checked){
           if(present) present.checked = true;
         } else {
           radios.forEach(radio => radio.checked = false);
         }
       });
     });

     // Clear radios utility
     function clearAllRadios(){
       const radios = document.querySelectorAll('#modalTeacherRows input[type="radio"]');
       radios.forEach(r => r.checked = false);
     }

     // Locking behavior: disable inputs when attendanceDate != today
     function applyLocking(){
       const dateVal = document.getElementById('attendanceDate').value;
       const isToday = (dateVal === todayISO);

       // Disable or enable relevant inputs
       const controls = document.querySelectorAll('#modalTeacherRows input, #checkinTime, #checkAllPresent');
       controls.forEach(el => el.disabled = !isToday);

       const saveBtn = document.getElementById('saveAttendanceBtn');
       saveBtn.disabled = !isToday;

       // visually indicate Save disabled
       if(!isToday){
         saveBtn.classList.remove('btn-primary');
         saveBtn.classList.add('btn-secondary');
         saveBtn.innerHTML = '<i class="fas fa-lock me-1"></i> Locked (Past Date)';
       } else {
         saveBtn.classList.remove('btn-secondary');
         saveBtn.classList.add('btn-primary');
         saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Teacher Attendance';
       }
     }

     // Save Teacher Attendance (demo only)
     document.getElementById('saveAttendanceBtn').addEventListener('click', function(){
       if(this.disabled) return alert('Teacher attendance is locked for non-today dates.');

       // collect demo payload from radios
       const rows = document.querySelectorAll('#modalTeacherRows tr');
       const result = [];
       rows.forEach(r => {
         const teacherId = r.cells[0].textContent.trim();
         const name = r.cells[1].textContent.trim();
         const designation = r.cells[2].textContent.trim();
         const checked = r.querySelector('input[type="radio"]:checked');
         result.push({ teacherId, name, designation, status: checked ? checked.value : null });
       });

       // basic check for unmarked
       const unmarked = result.filter(r => !r.status).length;
       if(unmarked > 0){
         if(!confirm(`${unmarked} teachers are unmarked. Continue saving?`)) return;
       }

       // Demo: show simple alert (replace with AJAX in real app)
       console.log('Demo teacher attendance payload:', result);
       alert('Teacher attendance saved successfully (demo). See console for payload.');

       // close modal
       const mdl = bootstrap.Modal.getInstance(document.getElementById('markAttendanceModal'));
       if(mdl) mdl.hide();
     });

     // Initial apply (no filters)
     applyFilters();

     // Accessibility: ensure date input default is today for first load
     document.addEventListener('DOMContentLoaded', () => {
       const dateEls = document.querySelectorAll('#attendanceDate');
       dateEls.forEach(d => { if(!d.value) d.value = todayISO; });
     });
   })();
</script>

@endsection
