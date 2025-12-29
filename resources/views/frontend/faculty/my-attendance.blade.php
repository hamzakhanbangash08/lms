<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <div>
                  <h4 class="heading mb-0">My Attendance</h4>
               </div>
               <div class="d-flex">
                  <!-- Download PDF Button -->
                  <button class="btn btn-primary me-2" id="downloadAttendance">
                  <i class="fas fa-download me-1"></i> Download Attendance
                  </button>
                  <!-- Filter Toggle Button -->
                  <button class="btn btn-secondary" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
               </div>
            </div>
            <!-- Filter Card (hidden by default) -->
            <div class="card mb-3" id="filterCard" style="display:none;">
               <div class="card-body">
                  <div class="row g-3">
                     <!-- Date Range -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Date Range</label>
                        <input type="text" id="MyattendanceDateRange" class="form-control form-control-sm" placeholder="Select Date Range" readonly>
                     </div>
                     <!-- Program Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-graduation-cap me-1"></i> Program
                        </label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Programs</option>
                           <option>Bachelor</option>
                           <option>MS</option>
                           <option>DAE</option>
                           <option>Technical Skill Course</option>
                        </select>
                     </div>
                     <!-- Batch Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-users me-1"></i> Batch
                        </label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Batches</option>
                           <option>2017-2021</option>
                           <option>2018-2022</option>
                           <option>2019-2023</option>
                           <option>2020-2024</option>
                           <option>2021-2025</option>
                        </select>
                     </div>
                     <!-- Department Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-building me-1"></i> Department
                        </label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Departments</option>
                           <option>Computer Science</option>
                           <option>Software Engineering</option>
                           <option>Information Technology</option>
                        </select>
                     </div>
                     <!-- Semester Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-calendar-alt me-1"></i> Semester
                        </label>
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
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-book me-1"></i> Course
                        </label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Courses</option>
                           <option>Web Development</option>
                           <option>Database Systems</option>
                           <option>AI & ML</option>
                           <option>Cyber Security</option>
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <!-- My Attendance Overview -->
         <div class="col-lg-4">
            <div class="card">
               <div class="card-header">
                  <h5 class="mb-0">My Attendance Overview</h5>
               </div>
               <div class="card-body">
                  <div class="text-center mb-4">
                     <h2 class="text-success">96.5%</h2>
                     <p class="mb-0">Overall Attendance Rate</p>
                  </div>
                  <div class="row text-center mb-4">
                     <div class="col-4">
                        <h5 class="text-success">156</h5>
                        <small>Present</small>
                     </div>
                     <div class="col-4">
                        <h5 class="text-danger">6</h5>
                        <small>Absent</small>
                     </div>
                     <div class="col-4">
                        <h5 class="text-warning">2</h5>
                        <small>Late</small>
                     </div>
                  </div>
                  <div class="progress mb-4">
                     <div class="progress-bar bg-success" style="width: 96.5%"></div>
                  </div>
                  <hr>
                  <h6 class="text-info mb-3">Monthly Breakdown</h6>
                  <div class="d-flex justify-content-between mb-2">
                     <span>January 2024:</span>
                     <strong class="text-success">98%</strong>
                  </div>
                  <div class="d-flex justify-content-between mb-2">
                     <span>December 2023:</span>
                     <strong class="text-success">95%</strong>
                  </div>
                  <div class="d-flex justify-content-between mb-2">
                     <span>November 2023:</span>
                     <strong class="text-warning">92%</strong>
                  </div>
                  <div class="d-flex justify-content-between">
                     <span>October 2023:</span>
                     <strong class="text-success">97%</strong>
                  </div>
               </div>
            </div>
         </div>
         <!-- Detailed Attendance -->
         <div class="col-lg-8">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Detailed Attendance Record</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                     <table class="table table-sm" id="attendanceTable">
                        <thead>
                           <tr>
                              <th>Date</th>
                              <th>Day</th>
                              <th>Check In</th>
                              <th>Check Out</th>
                              <th>Hours</th>
                              <th>Status</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>2024-01-01</td>
                              <td>Monday</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td><span class="badge bg-danger">Absent</span></td>
                           </tr>
                           <tr>
                              <td>2024-01-02</td>
                              <td>Tuesday</td>
                              <td>8:50 AM</td>
                              <td>5:15 PM</td>
                              <td>8h 25m</td>
                              <td><span class="badge bg-success">Present</span></td>
                           </tr>
                           <tr>
                              <td>2024-01-03</td>
                              <td>Wednesday</td>
                              <td>8:40 AM</td>
                              <td>5:20 PM</td>
                              <td>8h 40m</td>
                              <td><span class="badge bg-success">Present</span></td>
                           </tr>
                           <tr>
                              <td>2024-01-04</td>
                              <td>Thursday</td>
                              <td>9:15 AM</td>
                              <td>5:00 PM</td>
                              <td>7h 45m</td>
                              <td><span class="badge bg-warning">Late</span></td>
                           </tr>
                           <tr>
                              <td>2024-01-05</td>
                              <td>Friday</td>
                              <td>8:30 AM</td>
                              <td>5:30 PM</td>
                              <td>9h 00m</td>
                              <td><span class="badge bg-success">Present</span></td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- JS to toggle filter visibility -->
<script>
   // Placeholder for download button
   document.getElementById("downloadAttendance").addEventListener("click", function() {
      alert("Download Attendance PDF functionality coming soon!");
   });
</script>
<?php include "../include/footer.php";?>
<?php include "../include/script.php";?>
<script>
   flatpickr("#MyattendanceDateRange", {
       mode: "range",
       dateFormat: "Y-m-d",
       allowInput: true
   });
</script>