@extends('frontend.layouts.main_master')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<div class="content-body">
   <div class="container-fluid py-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
         <h4 class="heading mb-0">Attendance Reports</h4>
         <div class="d-flex align-items-center gap-2">
            <button class="btn btn-secondary btn-sm" onclick="exportToCSV('report1')">
            <i class="fas fa-download me-1"></i> Export Report 1
            </button>
            <button class="btn btn-primary btn-sm" onclick="exportToCSV('report2')">
            <i class="fas fa-download me-1"></i> Export Report 2
            </button>
            <button class="btn btn-info btn-sm" onclick="exportToCSV('report3')">
            <i class="fas fa-download me-1"></i> Export Final Report
            </button>
            <button class="btn btn-success btn-sm" onclick="exportToCSV('report4')">
            <i class="fas fa-download me-1"></i> Export Summary
            </button>
         </div>
      </div>
      <div class="card shadow-sm rounded-3">
         <div class="card-body">
            <!-- Report Tabs -->
            <ul class="nav nav-tabs" id="reportTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="report1-tab" data-bs-toggle="tab" data-bs-target="#report1" type="button" role="tab">
                  Report 1: Subject Summary
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="report2-tab" data-bs-toggle="tab" data-bs-target="#report2" type="button" role="tab">
                  Report 2: Subject wise Student Attendance
                  </button>
               </li>
               <!-- NEW TABS -->
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="report3-tab" data-bs-toggle="tab" data-bs-target="#report3" type="button" role="tab">
                  <i class="fas fa-check-circle me-1"></i> Final Attendance Report
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="report4-tab" data-bs-toggle="tab" data-bs-target="#report4" type="button" role="tab">
                  <i class="fas fa-chart-bar me-1"></i> Summary Attendance Report
                  </button>
               </li>
            </ul>
            <div class="tab-content pt-3">
               <!-- REPORT 1: Class Summary -->
               <div class="tab-pane fade show active" id="report1" role="tabpanel">
                  <div class="row">
                     <div class="col-12">
                        <div class="justify-content-between align-items-center mb-3">
                           <div class="d-flex justify-content-end">
                              <button class="btn btn-secondary" id="toggleFiltersR1">
                              <i class="fas fa-filter me-1"></i> Filters
                              </button>
                           </div>
                        </div>
                        <div class="card mb-3" id="filterCardR1" style="display:none;">
                           <div class="card-body">
                              <div class="row g-3 align-items-end">
                                 <div class="col-md-4">
                                    <label for="date_range_r1" class="form-label">Date Range</label>
                                    <input type="text" id="date_range_r1" name="date_range_r1" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-graduation-cap me-1"></i> Program
                                    </label>
                                    <select id="program-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Programs</option>
                                       <option>Bachelor</option>
                                       <option>MS</option>
                                       <option>DAE</option>
                                       <option>Technical/Skill Course</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-users me-1"></i> Batch
                                    </label>
                                    <select id="batch-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Batches</option>
                                       <option>2017-2021</option>
                                       <option>2018-2022</option>
                                       <option>2019-2023</option>
                                       <option>2020-2024</option>
                                       <option>2021-2025</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-building me-1"></i> Department
                                    </label>
                                    <select id="dept-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Departments</option>
                                       <option>Computer Science</option>
                                       <option>Software Engineering</option>
                                       <option>Information Technology</option>
                                       <option>Mathematics</option>
                                       <option>Physics</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i> Semester
                                    </label>
                                    <select id="semester-filter-r1" class="form-select form-select-sm select2">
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
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-book me-1"></i> Course
                                    </label>
                                    <select id="course-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Courses</option>
                                       <option>Web Development</option>
                                       <option>Database Systems</option>
                                       <option>AI & ML</option>
                                       <option>Cyber Security</option>
                                       <option>Programming Fundamentals</option>
                                       <option>Data Structures</option>
                                       <option>Calculus III</option>
                                       <option>Quantum Physics</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="table-responsive active-projects" style="margin-top: 45px;">
                     <table class="table table-bordered table-striped" id="report1-table">
                        <thead>
                           <tr>
                              <th>#</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Department</th>
                              <th>Semester</th>
                              <th>Course</th>
                              <th>Total Students</th>
                              <th>Avg Present</th>
                              <th>Avg Absent</th>
                              <th>Overall Attendance %</th>
                              <th>Performance</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>Bachelor</td>
                              <td>2019-2023</td>
                              <td>Computer Science</td>
                              <td>1st Semester</td>
                              <td>Programming Fundamentals</td>
                              <td>60</td>
                              <td>48</td>
                              <td>12</td>
                              <td>80%</td>
                              <td>Good</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewDetailModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>Bachelor</td>
                              <td>2020-2024</td>
                              <td>Computer Science</td>
                              <td>1st Semester</td>
                              <td>Mathematics I</td>
                              <td>60</td>
                              <td>50</td>
                              <td>10</td>
                              <td>83%</td>
                              <td>Excellent</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewDetailModal2">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <!-- Modal -->
                     <div class="modal fade" id="viewDetailModal1" tabindex="-1" aria-labelledby="viewDetailLabel1" aria-hidden="true">
                        <div class="modal-dialog modal-xl">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="viewDetailLabel1">Programming Fundamentals - Detailed Report</h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                 <!-- Summary Analytics -->
                                 <div class="mb-4">
                                    <h6>Summary</h6>
                                    <div class="row">
                                       <div class="col-md-2"><strong>Total Students:</strong> 60</div>
                                       <div class="col-md-2"><strong>Avg Present:</strong> 48</div>
                                       <div class="col-md-2"><strong>Avg Absent:</strong> 12</div>
                                       <div class="col-md-3"><strong>Overall Attendance %:</strong> 80%</div>
                                       <div class="col-md-3"><strong>Performance:</strong> Good</div>
                                    </div>
                                 </div>
                                 <!-- Student-wise Table -->
                                 <div class="table-responsive">
                                    <table class="table table-bordered table-striped" id="student-detail-table">
                                       <thead>
                                          <tr>
                                             <th>#</th>
                                             <th>Student ID</th>
                                             <th>Student Name</th>
                                             <th>Status</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>1</td>
                                             <td>CS101</td>
                                             <td>Ali Khan</td>
                                             <td>Present</td>
                                          </tr>
                                          <tr>
                                             <td>2</td>
                                             <td>CS102</td>
                                             <td>Aisha Ahmed</td>
                                             <td>Absent</td>
                                          </tr>
                                          <tr>
                                             <td>3</td>
                                             <td>CS103</td>
                                             <td>Bilal Qureshi</td>
                                             <td>Present</td>
                                          </tr>
                                          <tr>
                                             <td>4</td>
                                             <td>CS104</td>
                                             <td>Fatima Noor</td>
                                             <td>Present</td>
                                          </tr>
                                          <tr>
                                             <td>5</td>
                                             <td>CS105</td>
                                             <td>Usman Shah</td>
                                             <td>Absent</td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                              <div class="modal-footer">
                                 <!-- Print & Download -->
                                 <button class="btn btn-primary" onclick="printModal('viewDetailModal1')">Print</button>
                                 <button class="btn btn-success" onclick="downloadCSV('student-detail-table', 'ProgrammingFundamentals.csv')">Download CSV</button>
                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="modal fade" id="viewDetailModal2" tabindex="-1" aria-labelledby="viewDetailLabel2" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="viewDetailLabel2">Mathematics I - Details</h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                 <p><strong>Program:</strong> Bachelor</p>
                                 <p><strong>Batch:</strong> 2020-2024</p>
                                 <p><strong>Department:</strong> Computer Science</p>
                                 <p><strong>Semester:</strong> 1st Semester</p>
                                 <p><strong>Total Students:</strong> 60</p>
                                 <p><strong>Avg Present:</strong> 50</p>
                                 <p><strong>Avg Absent:</strong> 10</p>
                                 <p><strong>Overall Attendance %:</strong> 83%</p>
                                 <p><strong>Performance:</strong> Excellent</p>
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- REPORT 2: Student Attendance -->
               <div class="tab-pane fade" id="report2" role="tabpanel">
                  <div class="row">
                     <div class="col-12">
                        <div class="justify-content-between align-items-center mb-3">
                           <div class="d-flex justify-content-end">
                              <button class="btn btn-secondary" id="toggleFiltersR2">
                              <i class="fas fa-filter me-1"></i> Filters
                              </button>
                           </div>
                        </div>
                        <div class="card mb-3" id="filterCardR2" style="display:none;">
                           <div class="card-body">
                              <div class="row g-3 align-items-end">
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-user me-1"></i> Student Name
                                    </label>
                                    <select id="student-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Students</option>
                                       <option>Ahmed Ali</option>
                                       <option>Fatima Khan</option>
                                       <option>Hassan Ahmed</option>
                                       <option>Ayesha Malik</option>
                                       <option>Omar Sheikh</option>
                                       <option>Sara Ahmad</option>
                                       <option>Ali Raza</option>
                                       <option>Hira Khan</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label for="date_range_r2" class="form-label">Date Range</label>
                                    <input type="text" id="date_range_r2" name="date_range_r2" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-graduation-cap me-1"></i> Program
                                    </label>
                                    <select id="program-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Programs</option>
                                       <option>BSCS</option>
                                       <option>BS Math</option>
                                       <option>BS Physics</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-users me-1"></i> Batch
                                    </label>
                                    <select id="batch-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Batches</option>
                                       <option>2023</option>
                                       <option>2022</option>
                                       <option>2021</option>
                                       <option>2020</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-building me-1"></i> Department
                                    </label>
                                    <select id="dept-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Departments</option>
                                       <option>Computer Science</option>
                                       <option>Mathematics</option>
                                       <option>Physics</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i> Semester
                                    </label>
                                    <select id="semester-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Semesters</option>
                                       <option>1st Semester</option>
                                       <option>2nd Semester</option>
                                       <option>3rd Semester</option>
                                       <option>5th Semester</option>
                                       <option>6th Semester</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-book me-1"></i> Course
                                    </label>
                                    <select id="course-filter-r2" class="form-select form-select-sm select2">
                                       <option value="">All Courses</option>
                                       <option>Programming Fundamentals</option>
                                       <option>Data Structures</option>
                                       <option>Discrete Structures</option>
                                       <option>Database Systems</option>
                                       <option>Calculus III</option>
                                       <option>Quantum Physics</option>
                                       <option>AI & ML</option>
                                    </select>
                                 </div>
                                 <div class="col-md-2">
                                    <div class="form-check mt-2">
                                       <input class="form-check-input" type="checkbox" id="late-students-filter">
                                       <label class="form-check-label" for="late-students-filter">
                                       Late/Re-admitted Only
                                       </label>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="table-responsive active-projects">
                     <table class="table table-bordered table-striped" id="report2-table" style="margin-top: 45px;">
                        <thead>
                           <tr>
                              <th>#</th>
                              <th>Student ID</th>
                              <th>Student Name</th>
                              <th>Program</th>
                              <th>Course</th>
                              <th>Present</th>
                              <th>Absent</th>
                              <th>Percent</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>CS-2021-001</td>
                              <td>Ahmed Ali</td>
                              <td>BSCS</td>
                              <td>Programming Fundamentals</td>
                              <td><span class="badge bg-success">42</span></td>
                              <td><span class="badge bg-danger">6</span></td>
                              <td>87.5%</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#studentModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>CS-2021-002</td>
                              <td>Fatima Khan</td>
                              <td>BSCS</td>
                              <td>Programming Fundamentals</td>
                              <td><span class="badge bg-success">38</span></td>
                              <td><span class="badge bg-danger">4</span></td>
                              <td>90.5%</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#studentModal2">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>CS-2021-003</td>
                              <td>Hassan Ahmed</td>
                              <td>BSCS</td>
                              <td>Data Structures</td>
                              <td><span class="badge bg-success">45</span></td>
                              <td><span class="badge bg-danger">3</span></td>
                              <td>93.75%</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#studentModal3">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>CS-2021-004</td>
                              <td>Ayesha Malik</td>
                              <td>BSCS</td>
                              <td>Discrete Structures</td>
                              <td><span class="badge bg-success">40</span></td>
                              <td><span class="badge bg-danger">8</span></td>
                              <td>83.33%</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#studentModal4">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>5</td>
                              <td>CS-2021-005</td>
                              <td>Omar Sheikh</td>
                              <td>BSCS</td>
                              <td>Database Systems</td>
                              <td><span class="badge bg-success">28</span></td>
                              <td><span class="badge bg-danger">4</span></td>
                              <td>87.5%</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#studentModal5">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- REPORT 3: Final Attendance Report -->
               <div class="tab-pane fade" id="report3" role="tabpanel">
                  <div class="row">
                     <div class="col-12">
                        <div class="justify-content-between align-items-center mb-3">
                           <div class="d-flex justify-content-end">
                              <button class="btn btn-secondary" id="toggleFiltersR3">
                              <i class="fas fa-filter me-1"></i> Filters
                              </button>
                           </div>
                        </div>
                        <!-- <CHANGE> Filter card for Report 3 -->
                        <div class="card mb-3" id="filterCardR3" style="display:none;">
                           <div class="card-body">
                              <div class="row g-3 align-items-end">
                                 <div class="col-md-4">
                                    <label for="date_range_r3" class="form-label">Date Range</label>
                                    <input type="text" id="date_range_r3" name="date_range_r3" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-graduation-cap me-1"></i> Program
                                    </label>
                                    <select id="program-filter-r3" class="form-select form-select-sm select2">
                                       <option value="">All Programs</option>
                                       <option>BSCS</option>
                                       <option>BS Math</option>
                                       <option>BS Physics</option>
                                       <option>BS Software Engineering</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-users me-1"></i> Batch
                                    </label>
                                    <select id="batch-filter-r3" class="form-select form-select-sm select2">
                                       <option value="">All Batches</option>
                                       <option>2023</option>
                                       <option>2022</option>
                                       <option>2021</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-building me-1"></i> Department
                                    </label>
                                    <select id="dept-filter-r3" class="form-select form-select-sm select2">
                                       <option value="">All Departments</option>
                                       <option>Computer Science</option>
                                       <option>Mathematics</option>
                                       <option>Physics</option>
                                       <option>Software Engineering</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i> Semester
                                    </label>
                                    <select id="semester-filter-r3" class="form-select form-select-sm select2">
                                       <option value="">All Semesters</option>
                                       <option>1st Semester</option>
                                       <option>2nd Semester</option>
                                       <option>3rd Semester</option>
                                       <option>4th Semester</option>
                                       <option>5th Semester</option>
                                       <option>6th Semester</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-filter me-1"></i> Status
                                    </label>
                                    <select id="status-filter-r3" class="form-select form-select-sm select2">
                                       <option value="">All Status</option>
                                       <option>Pass</option>
                                       <option>Fail</option>
                                       <option>Warning</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- <CHANGE> Final Attendance Report Table -->
                  <div class="table-responsive active-projects" style="margin-top: 45px;">
                     <table class="table table-bordered table-striped" id="report3-table">
                        <thead>
                           <tr>
                              <th>#</th>
                              <th>Student ID</th>
                              <th>Student Name</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Department</th>
                              <th>Semester</th>
                              <th>Total Classes</th>
                              <th>Classes Attended</th>
                              <th>Final Attendance %</th>
                              <th>Status</th>
                              <th>Remarks</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>CS-2021-001</td>
                              <td>Ahmed Ali</td>
                              <td>BSCS</td>
                              <td>2023</td>
                              <td>Computer Science</td>
                              <td>1st Semester</td>
                              <td>72</td>
                              <td>63</td>
                              <td>87.50%</td>
                              <td><span class="badge bg-success">Pass</span></td>
                              <td>Good attendance</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>CS-2021-002</td>
                              <td>Fatima Khan</td>
                              <td>BSCS</td>
                              <td>2023</td>
                              <td>Computer Science</td>
                              <td>1st Semester</td>
                              <td>72</td>
                              <td>65</td>
                              <td>90.28%</td>
                              <td><span class="badge bg-success">Pass</span></td>
                              <td>Excellent attendance</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>CS-2021-003</td>
                              <td>Hassan Ahmed</td>
                              <td>BSCS</td>
                              <td>2022</td>
                              <td>Computer Science</td>
                              <td>2nd Semester</td>
                              <td>80</td>
                              <td>72</td>
                              <td>90.00%</td>
                              <td><span class="badge bg-success">Pass</span></td>
                              <td>Consistent performer</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>CS-2021-004</td>
                              <td>Ayesha Malik</td>
                              <td>BSCS</td>
                              <td>2022</td>
                              <td>Computer Science</td>
                              <td>2nd Semester</td>
                              <td>80</td>
                              <td>65</td>
                              <td>81.25%</td>
                              <td><span class="badge bg-success">Pass</span></td>
                              <td>Satisfactory attendance</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>5</td>
                              <td>CS-2021-005</td>
                              <td>Omar Sheikh</td>
                              <td>BSCS</td>
                              <td>2021</td>
                              <td>Computer Science</td>
                              <td>3rd Semester</td>
                              <td>96</td>
                              <td>74</td>
                              <td>77.08%</td>
                              <td><span class="badge bg-warning">Warning</span></td>
                              <td>Below minimum threshold</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>6</td>
                              <td>MATH-2022-001</td>
                              <td>Sara Ahmad</td>
                              <td>BS Math</td>
                              <td>2022</td>
                              <td>Mathematics</td>
                              <td>3rd Semester</td>
                              <td>76</td>
                              <td>70</td>
                              <td>92.11%</td>
                              <td><span class="badge bg-success">Pass</span></td>
                              <td>Excellent attendance</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>7</td>
                              <td>PHY-2022-001</td>
                              <td>Muhammad Hassan</td>
                              <td>BS Physics</td>
                              <td>2022</td>
                              <td>Physics</td>
                              <td>3rd Semester</td>
                              <td>68</td>
                              <td>52</td>
                              <td>76.47%</td>
                              <td><span class="badge bg-warning">Warning</span></td>
                              <td>Needs improvement</td>
                              <td>
                                 <div class="dropdown">
                                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#">Share as PDF</a></li>
                                       <li><a class="dropdown-item" href="#">Download CSV</a></li>
                                       <li><a class="dropdown-item" href="#">Print</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#finalModal1">View Detail</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- REPORT 4: Summary Attendance Report -->
               <div class="tab-pane fade" id="report4" role="tabpanel">
                  <div class="row">
                     <div class="col-12">
                        <div class="justify-content-between align-items-center mb-3">
                           <div class="d-flex justify-content-end">
                              <button class="btn btn-secondary" id="toggleFiltersR4">
                              <i class="fas fa-filter me-1"></i> Filters
                              </button>
                           </div>
                        </div>
                        <!-- <CHANGE> Filter card for Report 4 -->
                        <div class="card mb-3" id="filterCardR4" style="display:none;">
                           <div class="card-body">
                              <div class="row g-3 align-items-end">
                                 <div class="col-md-4">
                                    <label for="date_range_r4" class="form-label">Date Range</label>
                                    <input type="text" id="date_range_r4" name="date_range_r4" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-graduation-cap me-1"></i> Program
                                    </label>
                                    <select id="program-filter-r4" class="form-select form-select-sm select2">
                                       <option value="">All Programs</option>
                                       <option>BSCS</option>
                                       <option>BS Math</option>
                                       <option>BS Physics</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-calendar-alt me-1"></i> Semester
                                    </label>
                                    <select id="semester-filter-r4" class="form-select form-select-sm select2">
                                       <option value="">All Semesters</option>
                                       <option>1st Semester</option>
                                       <option>2nd Semester</option>
                                       <option>3rd Semester</option>
                                       <option>4th Semester</option>
                                       <option>5th Semester</option>
                                       <option>6th Semester</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- <CHANGE> Summary Statistics Cards -->
                  <div class="row mb-4" style="margin-top: 30px;">
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total Students</h6>
                              <h3 class="text-primary"><strong>287</strong></h3>
                              <small>Current Semester</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Average Attendance</h6>
                              <h3 class="text-success"><strong>85.42%</strong></h3>
                              <small>Overall</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Students Below 75%</h6>
                              <h3 class="text-warning"><strong>34</strong></h3>
                              <small>Warning List</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total Classes</h6>
                              <h3 class="text-info"><strong>1,245</strong></h3>
                              <small>This Session</small>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- <CHANGE> Summary Attendance by Course -->
                  <div class="card shadow-sm rounded-3">
                     <div class="card-header bg-secondary">
                        <h6 class="mb-0 text-white"><i class="fas fa-book me-2"></i> Attendance Summary by Course</h6>
                     </div>
                     <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="report4-table" style="margin-bottom: 0;">
                           <thead>
                              <tr>
                                 <th>#</th>
                                 <th>Course Name</th>
                                 <th>Course Code</th>
                                 <th>Department</th>
                                 <th>Semester</th>
                                 <th>Program</th>
                                 <th>Total Students</th>
                                 <th>Avg Present</th>
                                 <th>Avg Absent</th>
                                 <th>Overall Attendance %</th>
                                 <th>Performance</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 // Static data for Summary Report
                                 $summaryData = [
                                    ['Programming Fundamentals', 'CS-101', 'Computer Science', '1st Semester', 'BSCS', 125, 108, 17, 86.4, 'Good'],
                                    ['Mathematics I', 'MATH-101', 'Mathematics', '1st Semester', 'BS Math', 95, 82, 13, 86.32, 'Good'],
                                    ['Physics Fundamentals', 'PHY-101', 'Physics', '1st Semester', 'BS Physics', 78, 68, 10, 87.18, 'Good'],
                                    ['Data Structures', 'CS-201', 'Computer Science', '2nd Semester', 'BSCS', 112, 95, 17, 84.82, 'Good'],
                                    ['Discrete Mathematics', 'MATH-201', 'Mathematics', '2nd Semester', 'BS Math', 88, 76, 12, 86.36, 'Good'],
                                    ['Calculus III', 'MATH-301', 'Mathematics', '3rd Semester', 'BS Math', 82, 69, 13, 84.15, 'Good'],
                                    ['Database Systems', 'CS-301', 'Computer Science', '3rd Semester', 'BSCS', 105, 87, 18, 82.86, 'Satisfactory'],
                                    ['Quantum Physics', 'PHY-501', 'Physics', '5th Semester', 'BS Physics', 65, 55, 10, 84.62, 'Good'],
                                    ['AI & Machine Learning', 'CS-401', 'Computer Science', '4th Semester', 'BSCS', 98, 81, 17, 82.65, 'Satisfactory'],
                                    ['Cyber Security', 'CS-451', 'Computer Science', '5th Semester', 'BSCS', 87, 72, 15, 82.76, 'Satisfactory']
                                 ];
                                 
                                 foreach($summaryData as $index => $row) {
                                    $performanceBadge = '';
                                    if($row[9] >= 85) {
                                       $performanceBadge = '<span class="badge bg-success">Excellent</span>';
                                    } elseif($row[9] >= 80) {
                                       $performanceBadge = '<span class="badge bg-info">Good</span>';
                                    } else {
                                       $performanceBadge = '<span class="badge bg-warning">Needs Review</span>';
                                    }
                                    
                                    echo "<tr>";
                                    echo "<td>".($index+1)."</td>";
                                    echo "<td><strong>{$row[0]}</strong></td>";
                                    echo "<td>{$row[1]}</td>";
                                    echo "<td>{$row[2]}</td>";
                                    echo "<td>{$row[3]}</td>";
                                    echo "<td>{$row[4]}</td>";
                                    echo "<td>{$row[5]}</td>";
                                    echo "<td><span class='badge bg-success'>{$row[6]}</span></td>";
                                    echo "<td><span class='badge bg-danger'>{$row[7]}</span></td>";
                                    echo "<td><strong>".number_format($row[8], 2)."%</strong></td>";
                                    echo "<td>{$performanceBadge}</td>";
                                    echo "</tr>";
                                 }
                                 ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
                  <!-- <CHANGE> Department-wise Summary -->
                  <div class="card shadow-sm rounded-3" style="margin-top: 30px;">
                     <div class="card-header bg-secondary">
                        <h6 class="mb-0 text-white"><i class="fas fa-chart-pie me-2"></i> Attendance Summary by Department</h6>
                     </div>
                     <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                           <thead>
                              <tr style="background-color: #f8f9fa;">
                                 <th>#</th>
                                 <th>Department</th>
                                 <th>Total Students</th>
                                 <th>Total Classes Held</th>
                                 <th>Total Attendances</th>
                                 <th>Total Absences</th>
                                 <th>Department Avg %</th>
                                 <th>Status</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                 $deptSummary = [
                                    ['Computer Science', 412, 480, 4256, 724, 85.47, 'Good'],
                                    ['Mathematics', 265, 360, 3078, 522, 85.5, 'Good'],
                                    ['Physics', 143, 240, 2012, 348, 85.25, 'Good'],
                                    ['Software Engineering', 187, 290, 2461, 449, 84.56, 'Good']
                                 ];
                                 
                                 foreach($deptSummary as $index => $dept) {
                                    $statusBadge = '<span class="badge bg-success">Excellent</span>';
                                    echo "<tr>";
                                    echo "<td>".($index+1)."</td>";
                                    echo "<td><strong>{$dept[0]}</strong></td>";
                                    echo "<td>{$dept[1]}</td>";
                                    echo "<td>{$dept[2]}</td>";
                                    echo "<td><span class='badge bg-success'>{$dept[3]}</span></td>";
                                    echo "<td><span class='badge bg-danger'>{$dept[4]}</span></td>";
                                    echo "<td><strong>".number_format($dept[5], 2)."%</strong></td>";
                                    echo "<td>{$statusBadge}</td>";
                                    echo "</tr>";
                                 }
                                 ?>
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Modal Example for Ahmed Ali -->
<div class="modal fade" id="studentModal1" tabindex="-1" aria-labelledby="studentModalLabel1" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="studentModalLabel1">Ahmed Ali - Programming Fundamentals</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <!-- Summary -->
            <div class="mb-4">
               <h6>Attendance Summary</h6>
               <div class="row">
                  <div class="col-md-3"><strong>Program:</strong> BSCS</div>
                  <div class="col-md-3"><strong>Course:</strong> Programming Fundamentals</div>
                  <div class="col-md-2"><strong>Present:</strong> 42</div>
                  <div class="col-md-2"><strong>Absent:</strong> 6</div>
                  <div class="col-md-2"><strong>Percent:</strong> 87.5%</div>
               </div>
            </div>
            <!-- Student Attendance Table -->
            <div class="table-responsive">
               <table class="table table-bordered table-striped">
                  <thead>
                     <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>1</td>
                        <td>2024-01-15</td>
                        <td>Present</td>
                     </tr>
                     <tr>
                        <td>2</td>
                        <td>2024-01-16</td>
                        <td>Present</td>
                     </tr>
                     <tr>
                        <td>3</td>
                        <td>2024-01-17</td>
                        <td>Absent</td>
                     </tr>
                     <tr>
                        <td>4</td>
                        <td>2024-01-18</td>
                        <td>Present</td>
                     </tr>
                     <tr>
                        <td>5</td>
                        <td>2024-01-19</td>
                        <td>Present</td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button class="btn btn-primary" onclick="printModal('studentModal1')">Print</button>
            <button class="btn btn-success" onclick="downloadCSV('student-detail-table1', 'AhmedAli.csv')">Download CSV</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<!--  -->
<!-- Modal for Ahmed Ali -->
<div class="modal fade" id="finalModal1" tabindex="-1" aria-labelledby="finalModal1" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Ahmed Ali - Final Attendance Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <!-- Student Summary -->
            <div class="mb-4">
               <h6>Student Information</h6>
               <div class="row">
                  <div class="col-md-3"><strong>Student ID:</strong> CS-2021-001</div>
                  <div class="col-md-3"><strong>Program:</strong> BSCS</div>
                  <div class="col-md-3"><strong>Batch:</strong> 2023</div>
                  <div class="col-md-3"><strong>Department:</strong> Computer Science</div>
               </div>
            </div>
            <!-- Accordion for Courses -->
            <div class="accordion" id="accordionAhmedAli">
               <!-- Course 1 -->
               <div class="accordion-item">
                  <h2 class="accordion-header" id="headingCourse1">
                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCourse1">
                     Programming Fundamentals
                     </button>
                  </h2>
                  <div id="collapseCourse1" class="accordion-collapse collapse" data-bs-parent="#accordionAhmedAli">
                     <div class="accordion-body">
                        <p><strong>Total Classes:</strong> 72 | <strong>Attended:</strong> 63 | <strong>%:</strong> 87.5 | <strong>Status:</strong> Pass | <strong>Remarks:</strong> Good attendance</p>
                        <div class="table-responsive">
                           <table class="table table-bordered table-striped" id="course1Table">
                              <thead>
                                 <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>1</td>
                                    <td>2024-01-15</td>
                                    <td>Present</td>
                                 </tr>
                                 <tr>
                                    <td>2</td>
                                    <td>2024-01-16</td>
                                    <td>Present</td>
                                 </tr>
                                 <tr>
                                    <td>3</td>
                                    <td>2024-01-17</td>
                                    <td>Absent</td>
                                 </tr>
                                 <tr>
                                    <td>4</td>
                                    <td>2024-01-18</td>
                                    <td>Present</td>
                                 </tr>
                                 <tr>
                                    <td>5</td>
                                    <td>2024-01-19</td>
                                    <td>Present</td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                        <button class="btn btn-primary btn-sm" onclick="printModal('collapseCourse1')">Print</button>
                        <button class="btn btn-success btn-sm" onclick="downloadCSV('course1Table','AhmedAli_ProgrammingFundamentals.csv')">Download CSV</button>
                     </div>
                  </div>
               </div>
               <!-- Course 2 -->
               <div class="accordion-item">
                  <h2 class="accordion-header" id="headingCourse2">
                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCourse2">
                     Mathematics I
                     </button>
                  </h2>
                  <div id="collapseCourse2" class="accordion-collapse collapse" data-bs-parent="#accordionAhmedAli">
                     <div class="accordion-body">
                        <p><strong>Total Classes:</strong> 68 | <strong>Attended:</strong> 60 | <strong>%:</strong> 88.2 | <strong>Status:</strong> Pass | <strong>Remarks:</strong> Excellent</p>
                        <div class="table-responsive">
                           <table class="table table-bordered table-striped" id="course2Table">
                              <thead>
                                 <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>1</td>
                                    <td>2024-01-15</td>
                                    <td>Present</td>
                                 </tr>
                                 <tr>
                                    <td>2</td>
                                    <td>2024-01-16</td>
                                    <td>Present</td>
                                 </tr>
                                 <tr>
                                    <td>3</td>
                                    <td>2024-01-17</td>
                                    <td>Present</td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                        <button class="btn btn-primary btn-sm" onclick="printModal('collapseCourse2')">Print</button>
                        <button class="btn btn-success btn-sm" onclick="downloadCSV('course2Table','AhmedAli_MathematicsI.csv')">Download CSV</button>
                     </div>
                  </div>
               </div>
               <!-- Add more courses similarly -->
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-primary" onclick="printFullModal('studentModalAhmedAli')">Print Full Report</button>
            <button class="btn btn-success" onclick="downloadFullCSV('studentModalAhmedAli','AhmedAli_FullAttendance.csv')">Download CSV</button>
         </div>
      </div>
   </div>
</div>
<!-- JS Functions -->
<script>
   function printModal(contentId){
       var content = document.getElementById(contentId);
       if(!content) return;
       var w = window.open();
       w.document.write('<html><head><title>Print</title>');
       w.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
       w.document.write('</head><body>');
       w.document.write(content.innerHTML);
       w.document.write('</body></html>');
       w.document.close();
       w.print();
   }
   
   function downloadCSV(tableId, filename){
       var table = document.getElementById(tableId);
       if(!table) return;
       var csv = [];
       var rows = table.querySelectorAll('tr');
   
       for(var i=0;i<rows.length;i++){
           var cols = rows[i].querySelectorAll('td, th');
           var row = [];
           for(var j=0;j<cols.length;j++){
               row.push('"' + cols[j].innerText + '"');
           }
           csv.push(row.join(','));
       }
   
       var csvFile = new Blob([csv.join("\n")], {type:"text/csv"});
       var downloadLink = document.createElement("a");
       downloadLink.download = filename;
       downloadLink.href = window.URL.createObjectURL(csvFile);
       downloadLink.style.display = "none";
       document.body.appendChild(downloadLink);
       downloadLink.click();
       document.body.removeChild(downloadLink);
   }
</script>
<!--  -->
@endsection
<script>
   // Toggle filters visibility
   document.getElementById('toggleFiltersR1')?.addEventListener('click', function() {
      const filterCard = document.getElementById('filterCardR1');
      filterCard.style.display = filterCard.style.display === 'none' ? 'block' : 'none';
   });
   
   document.getElementById('toggleFiltersR2')?.addEventListener('click', function() {
      const filterCard = document.getElementById('filterCardR2');
      filterCard.style.display = filterCard.style.display === 'none' ? 'block' : 'none';
   });
   
   document.getElementById('toggleFiltersR3')?.addEventListener('click', function() {
      const filterCard = document.getElementById('filterCardR3');
      filterCard.style.display = filterCard.style.display === 'none' ? 'block' : 'none';
   });
   
   document.getElementById('toggleFiltersR4')?.addEventListener('click', function() {
      const filterCard = document.getElementById('filterCardR4');
      filterCard.style.display = filterCard.style.display === 'none' ? 'block' : 'none';
   });
   
   // Export function
   function exportToCSV(reportId) {
      const table = document.getElementById(reportId + '-table');
      let csv = [];
      
      for(let row of table.rows) {
         let csvRow = [];
         for(let cell of row.cells) {
            csvRow.push(cell.innerText);
         }
         csv.push(csvRow.join(","));
      }
      
      const csvContent = csv.join("\n");
      const blob = new Blob([csvContent], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = reportId + '_report_' + new Date().toISOString().split('T')[0] + '.csv';
      a.click();
   }
   
   // Initialize date range picker if available
   if(typeof flatpickr !== 'undefined') {
      flatpickr('#date_range_r1, #date_range_r2, #date_range_r3, #date_range_r4', {
         mode: 'range',
         dateFormat: 'Y-m-d'
      });
   }
</script>