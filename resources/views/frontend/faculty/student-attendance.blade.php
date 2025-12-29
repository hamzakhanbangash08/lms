@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <div class="container-fluid py-3">
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="heading mb-0">Mark Attendance</h4>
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
                     </select>
                  </div>
                  <!-- Program Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <select class="form-select form-select-sm select2" id="filterProgram">
                        <option value="">All Programs</option>
                        <option>BS</option>
                        <option>MS</option>
                        <option>PhD</option>
                     </select>
                  </div>
                  <!-- Batch Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
                     <select class="form-select form-select-sm select2" id="filterBatch">
                        <option value="">All Batches</option>
                        <option>2020</option>
                        <option>2021</option>
                        <option>2022</option>
                        <option>2023</option>
                     </select>
                  </div>
                  <!-- Semester Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Semester</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Semesters</option>
                        <option>1st Semester</option>
                        <option>2nd Semester</option>
                        <option>3rd Semester</option>
                        <option>4th Semester</option>
                        <option>5th Semester</option>
                        <option>6th Semester</option>
                        <option>7th Semester</option>
                        <option>8th Semester</option>
                     </select>
                  </div>
                  <!-- Course Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-book me-1"></i> Course</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Courses</option>
                        <option>Web Development</option>
                        <option>Database Systems</option>
                        <option>AI & ML</option>
                        <option>Cyber Security</option>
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
                  <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#today" type="button" role="tab">Today's Class Schedule</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="previous-tab" data-bs-toggle="tab" data-bs-target="#previous" type="button" role="tab">Previous Class Schedule</button>
               </li>
            </ul>
            <div class="tab-content pt-3">
               <!-- TODAY -->
               <div class="tab-pane fade show active" id="today" role="tabpanel" aria-labelledby="today-tab">
                  <div class="row row-cols-1 row-cols-md-3 g-4" id="todayGrid">
                     <!-- Static Card A - Marked (blue) -->
                     <div class="col">
                        <div class="card h-100 border-primary" 
                           data-dept="Computer Science" data-program="BSCS" data-batch="2023" data-semester="1st Semester" data-course="CS-101" data-marked="true" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Programming Fundamentals</h6>
                                    <small class="text-muted">CS-101</small><br>
                                    <small class="text-muted">Computer Science • BSCS • Batch 2023 • 1st Semester</small>
                                 </div>
                                 <span class="badge bg-info">45 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">40</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">3</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">2</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">95%</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance" 
                                    data-code="CS-101" data-name="Programming Fundamentals" data-dept="Computer Science" data-sem="1st Semester" data-program="BSCS" data-batch="2023" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Static Card B - Unmarked (red tile) -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle" 
                           data-dept="Computer Science" data-program="BSCS" data-batch="2023" data-semester="1st Semester" data-course="CS-111" data-marked="false" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Mathematics I</h6>
                                    <small class="text-muted">CS-111</small><br>
                                    <small class="text-muted">Computer Science • BSCS • Batch 2023 • 1st Semester</small>
                                 </div>
                                 <span class="badge bg-info">42 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance" 
                                    data-code="CS-111" data-name="Mathematics I" data-dept="Computer Science" data-sem="1st Semester" data-program="BSCS" data-batch="2023" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Static Card C - Marked -->
                     <div class="col">
                        <div class="card h-100 border-primary" 
                           data-dept="Computer Science" data-program="BSCS" data-batch="2022" data-semester="2nd Semester" data-course="CS-201" data-marked="true" data-date="<?php echo date('Y-m-d'); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Data Structures</h6>
                                    <small class="text-muted">CS-201</small><br>
                                    <small class="text-muted">Computer Science • BSCS • Batch 2022 • 2nd Semester</small>
                                 </div>
                                 <span class="badge bg-info">40 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">36</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">3</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">1</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">90%</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100" 
                                    data-bs-toggle="modal" data-bs-target="#markAttendanceModal"
                                    data-code="CS-201" data-name="Data Structures" data-dept="Computer Science" data-sem="2nd Semester" data-program="BSCS" data-batch="2022" data-date="<?php echo date('Y-m-d'); ?>">
                                 <i class="fas fa-pen-to-square me-1"></i> Mark Attendance
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /today row -->
               </div>
               <!-- PREVIOUS -->
               <div class="tab-pane fade" id="previous" role="tabpanel" aria-labelledby="previous-tab">
                  <div class="row row-cols-1 row-cols-md-3 g-4" id="previousGrid">
                     <!-- Prev Card A -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="Mathematics" data-program="BS Math" data-batch="2022" data-semester="3rd Semester" data-course="MATH-301" data-marked="false" data-date="<?php echo date('Y-m-d', strtotime('-1 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Calculus III</h6>
                                    <small class="text-muted">MATH-301</small><br>
                                    <small class="text-muted">Mathematics • BS Math • Batch 2022 • 3rd Semester</small>
                                 </div>
                                 <span class="badge bg-info">28 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance" 
                                    data-code="MATH-301" data-name="Calculus III" data-dept="Mathematics" data-sem="3rd Semester" data-program="BS Math" data-batch="2022" data-date="<?php echo date('Y-m-d', strtotime('-1 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Prev Card B -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="Physics" data-program="BS Physics" data-batch="2021" data-semester="5th Semester" data-course="PHY-501" data-marked="true" data-date="<?php echo date('Y-m-d', strtotime('-2 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Quantum Physics</h6>
                                    <small class="text-muted">PHY-501</small><br>
                                    <small class="text-muted">Physics • BS Physics • Batch 2021 • 5th Semester</small>
                                 </div>
                                 <span class="badge bg-info">22 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">20</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">1</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">1</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">95%</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance" 
                                    data-code="PHY-501" data-name="Quantum Physics" data-dept="Physics" data-sem="5th Semester" data-program="BS Physics" data-batch="2021" data-date="<?php echo date('Y-m-d', strtotime('-2 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- Prev Card C -->
                     <div class="col">
                        <div class="card h-100 border-danger bg-danger-subtle"
                           data-dept="Computer Science" data-program="BSCS" data-batch="2020" data-semester="6th Semester" data-course="CS-601" data-marked="false" data-date="<?php echo date('Y-m-d', strtotime('-3 day')); ?>">
                           <div class="card-body">
                              <div class="d-flex justify-content-between align-items-start mb-2">
                                 <div>
                                    <h6 class="card-title mb-1">Electromagnetism</h6>
                                    <small class="text-muted">PHY-601 / CS-601</small><br>
                                    <small class="text-muted">Computer Science • BSCS • Batch 2020 • 6th Semester</small>
                                 </div>
                                 <span class="badge bg-info">24 Students</span>
                              </div>
                              <div class="row text-center mt-3 small">
                                 <div class="col-3"><small class="text-muted d-block">Present</small><strong class="text-success">--</strong></div>
                                 <div class="col-3"><small class="text-muted d-block">Absent</small><strong class="text-danger">--</strong></div>
                                 <!-- <div class="col-3"><small class="text-muted d-block">Leave</small><strong class="text-warning">--</strong></div> -->
                                 <div class="col-3"><small class="text-muted d-block">%</small><strong class="text-primary">--</strong></div>
                              </div>
                              <div class="mt-3 d-flex gap-2">
                                 <button class="btn btn-primary btn-sm w-100 open-attendance" 
                                    data-code="CS-601" data-name="Electromagnetism" data-dept="Computer Science" data-sem="6th Semester" data-program="BSCS" data-batch="2020" data-date="<?php echo date('Y-m-d', strtotime('-3 day')); ?>">
                                 <i class="fas fa-eye me-1"></i> View / Locked
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- /previous row -->
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Modal: Mark Attendance -->
<div class="modal fade" id="markAttendanceModal" tabindex="-1" aria-labelledby="markAttendanceLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title"><span id="modalCourseName">Course</span> — <small id="modalCourseCode">CODE</small></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <!-- Course meta -->
            <div class="mb-3">
               <div class="row g-2">
                  <div class="col-md-4"><strong>Department:</strong> <span id="modalDepartment">-</span></div>
                  <div class="col-md-4"><strong>Program:</strong> <span id="modalProgram">-</span></div>
                  <div class="col-md-4"><strong>Batch:</strong> <span id="modalBatch">-</span></div>
                  <div class="col-md-4"><strong>Semester:</strong> <span id="modalSemester">-</span></div>
                  <div class="col-md-4"><strong>Students:</strong> <span id="modalStudents">-</span></div>
               </div>
            </div>
            <!-- Class meta fields -->
            <div class="border rounded p-2 mb-3 bg-light">
               <div class="row g-2 align-items-end">
                  <div class="col-md-4">
                     <label class="form-label mb-1">Class Conduct Date</label>
                     <input type="date" id="classDate" class="form-control">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Class Start Time</label>
                     <input type="time" id="classTime" class="form-control">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Class End Time</label>
                     <input type="time" id="classTime" class="form-control">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Credit Hours</label>
                     <input type="number" id="creditHours" class="form-control" min="0" step="0.5" value="3">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1"># Classes Taken</label>
                     <input type="number" id="classesTaken" class="form-control" min="1" value="1">
                  </div>
                  <div class="col-md-4">
                     <label class="form-label mb-1">Class Duration</label>
                     <div class="d-flex gap-2">
                        <select id="classDuration" class="form-select" style="min-width:160px;">
                           <option value="45">45 minutes</option>
                           <option value="50">50 minutes</option>
                           <option value="60" selected>1 hour</option>
                           <option value="75">1 hour 15 minutes</option>
                           <option value="90">1 hour 30 minutes</option>
                        </select>
                        
                     </div>
                  </div>
                     <div class="col-md-4 mt-4">
                        <input id="customDuration" class="form-control" type="number" min="30" step="5" placeholder="Custom (mins) - e.g., Ramadan">
                     <div class="form-text">Flexible durations supported (45–90 mins or custom).</div>
                  </div>
               </div>
            </div>
            <!-- Check All -->
            <div class="d-flex justify-content-between align-items-center mb-2">
               <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="checkAllPresent">
                  <label class="form-check-label" for="checkAllPresent">Check All / Uncheck All (Present)</label>
               </div>
               <div><strong>Date:</strong> <span id="modalDisplayDate">-</span></div>
            </div>
            <!-- Student table (static rows) -->
            <div class="table-responsive">
               <table class="table table-bordered align-middle">
                  <thead class="table-light">
                     <tr>
                        <th style="width:140px">Roll No</th>
                        <th>Student Name</th>
                        <th style="width:100px" class="text-center">Present</th>
                        <th style="width:100px" class="text-center">Absent</th>
                        <!-- <th style="width:100px" class="text-center">Leave</th> -->
                     </tr>
                  </thead>
                  <tbody id="modalStudentRows">
                     <!-- Static rows -->
                     <tr>
                        <td>CS-2021-001</td>
                        <td>Ahmed Ali</td>
                        <td class="text-center"><input type="radio" name="s1" value="present"></td>
                        <td class="text-center"><input type="radio" name="s1" value="absent"></td>
                        <!-- <td class="text-center"><input type="radio" name="s1" value="leave"></td> -->
                     </tr>
                     <tr>
                        <td>CS-2021-002</td>
                        <td>Fatima Khan</td>
                        <td class="text-center"><input type="radio" name="s2" value="present"></td>
                        <td class="text-center"><input type="radio" name="s2" value="absent"></td>
                        <!-- <td class="text-center"><input type="radio" name="s2" value="leave"></td> -->
                     </tr>
                     <tr>
                        <td>CS-2021-003</td>
                        <td>Hassan Ahmed</td>
                        <td class="text-center"><input type="radio" name="s3" value="present"></td>
                        <td class="text-center"><input type="radio" name="s3" value="absent"></td>
                        <!-- <td class="text-center"><input type="radio" name="s3" value="leave"></td> -->
                     </tr>
                     <tr>
                        <td>CS-2021-004</td>
                        <td>Ayesha Malik</td>
                        <td class="text-center"><input type="radio" name="s4" value="present"></td>
                        <td class="text-center"><input type="radio" name="s4" value="absent"></td>
                        <!-- <td class="text-center"><input type="radio" name="s4" value="leave"></td> -->
                     </tr>
                     <tr>
                        <td>CS-2021-005</td>
                        <td>Omar Sheikh</td>
                        <td class="text-center"><input type="radio" name="s5" value="present"></td>
                        <td class="text-center"><input type="radio" name="s5" value="absent"></td>
                        <!-- <td class="text-center"><input type="radio" name="s5" value="leave"></td> -->
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <!-- modal-body -->
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button id="saveAttendanceBtn" type="button" class="btn btn-primary">Save Attendance</button>
         </div>
      </div>
   </div>
</div>
<!-- JS: client-side filtering, modal behavior, check all, locking -->
<script>
   (function(){
     // Helpers
     const todayISO = new Date().toISOString().split('T')[0];
     const fmtDateLong = (iso) => new Date(iso).toLocaleDateString('en-US', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
   
     // FILTERS - Updated to work with Bootstrap dropdowns instead of select elements
     const filterButtons = document.querySelectorAll('.dropdown-menu .dropdown-item');
     filterButtons.forEach(btn => {
       btn.addEventListener('click', function(e) {
         e.preventDefault();
         const dropdown = this.closest('.dropdown');
         const button = dropdown.querySelector('.dropdown-toggle');
         button.textContent = this.textContent;
         applyFilters();
       });
     });
   
     function applyFilters(){
       // Since we're using Bootstrap dropdowns, we'll apply basic filtering
       // In a real implementation, you'd get the selected values from the dropdown buttons
       const allCards = document.querySelectorAll('#todayGrid .col, #previousGrid .col');
       allCards.forEach(col => {
         col.style.display = ''; // Show all for now - implement actual filtering logic as needed
       });
     }
   
     // OPEN MODAL: fill meta, set date/time, apply locking
     const openButtons = document.querySelectorAll('.open-attendance');
     openButtons.forEach(btn => btn.addEventListener('click', function(e){
       const code = this.dataset.code;
       const name = this.dataset.name;
       const dept = this.dataset.dept;
       const sem = this.dataset.sem;
       const program = this.dataset.program;
       const batch = this.dataset.batch;
       const date = this.dataset.date; // ISO
   
       // Fill modal
       document.getElementById('modalCourseName').textContent = name;
       document.getElementById('modalCourseCode').textContent = code;
       document.getElementById('modalDepartment').textContent = dept;
       document.getElementById('modalSemester').textContent = sem;
       document.getElementById('modalProgram').textContent = program;
       document.getElementById('modalBatch').textContent = batch;
       // Students count is static demo:
       document.getElementById('modalStudents').textContent = colStudentsCount(code);
   
       // Class meta
       const dateInput = document.getElementById('classDate');
       const timeInput = document.getElementById('classTime');
       dateInput.value = date || todayISO;
       document.getElementById('modalDisplayDate').textContent = fmtDateLong(dateInput.value);
   
       // default time now (rounded to 5min)
       const now = new Date();
       now.setSeconds(0,0);
       now.setMinutes(now.getMinutes() - (now.getMinutes()%5));
       timeInput.value = now.toTimeString().slice(0,5);
   
       // Uncheck checkAll
       document.getElementById('checkAllPresent').checked = false;
   
       // Clear radio selections in demo (we keep them empty by default)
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
   
     // Count students function (static mapping for demo)
     function colStudentsCount(code){
       const map = {
         'CS-101': 45,
         'CS-111': 42,
         'CS-201': 40,
         'MATH-301': 28,
         'PHY-501': 22,
         'CS-601': 24
       };
       return map[code] || '--';
     }
   
     // Check All toggle (present)
     document.getElementById('checkAllPresent').addEventListener('change', function(){
       const checked = this.checked;
       const tb = document.getElementById('modalStudentRows');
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
       const radios = document.querySelectorAll('#modalStudentRows input[type="radio"]');
       radios.forEach(r => r.checked = false);
     }
   
     // Locking behavior: disable inputs when classDate != today
     function applyLocking(){
       const dateVal = document.getElementById('classDate').value;
       const isToday = (dateVal === todayISO);
       // Disable or enable relevant inputs
       const controls = document.querySelectorAll('#modalStudentRows input, #classTime, #creditHours, #classesTaken, #classDuration, #customDuration, #checkAllPresent');
       controls.forEach(el => el.disabled = !isToday);
       const saveBtn = document.getElementById('saveAttendanceBtn');
       saveBtn.disabled = !isToday;
       // visually indicate Save disabled
       if(!isToday){
         saveBtn.classList.remove('btn-primary'); saveBtn.classList.add('btn-secondary');
       } else {
         saveBtn.classList.remove('btn-secondary'); saveBtn.classList.add('btn-primary');
       }
     }
   
     // Save Attendance (demo only)
     document.getElementById('saveAttendanceBtn').addEventListener('click', function(){
       if(this.disabled) return alert('Attendance is locked for non-today dates.');
       // collect a small demo payload from radios (static)
       const rows = document.querySelectorAll('#modalStudentRows tr');
       const result = [];
       rows.forEach(r => {
         const roll = r.cells[0].textContent.trim();
         const name = r.cells[1].textContent.trim();
         const checked = r.querySelector('input[type="radio"]:checked');
         result.push({ roll, name, status: checked ? checked.value : null });
       });
   
       // basic check for unmarked
       const unmarked = result.filter(r => !r.status).length;
       if(unmarked > 0){
         if(!confirm(`${unmarked} students are unmarked. Continue saving?`)) return;
       }
   
       // Demo: show simple alert (replace with AJAX in real app)
       console.log('Demo save payload:', result);
       alert('Attendance saved (demo). See console for payload.');
   
       // close modal
       const mdl = bootstrap.Modal.getInstance(document.getElementById('markAttendanceModal'));
       if(mdl) mdl.hide();
     });
   
     // Initial apply (no filters)
     applyFilters();
   
     // Accessibility: ensure date input default is today for first load
     document.addEventListener('DOMContentLoaded', () => {
       const dateEls = document.querySelectorAll('#classDate');
       dateEls.forEach(d => { if(!d.value) d.value = todayISO; });
     });
   })();
</script>
@endsection