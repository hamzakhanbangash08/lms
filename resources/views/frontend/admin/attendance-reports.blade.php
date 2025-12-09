@extends('frontend.layouts.main_master')
@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<style>
   .university-header {
   text-align: center;
   padding: 20px 0;
   border-bottom: 3px solid #2c3e50;
   margin-bottom: 20px;
   }
   .university-logo {
   align-items: center;
   justify-content: center;
   }
   .university-logo img{
   height: 85px !important;
   }
   .university-name {
   font-weight: bold;
   font-size: 18px;
   color: #2c3e50;
   }
   .university-subtitle {
   font-size: 12px;
   color: #7f8c8d;
   }
   .student-info-box {
   margin-bottom: 15px;
   }
   .student-info-box .label {
   font-weight: 800;
   font-size: 12px;
   text-transform: uppercase;
   }
   .student-info-box .value {
   font-size: 13px;
   margin-top: 2px;
   }
   .report-section-title {
   background: #795e47;
   padding: 10px;
   font-weight: bold;
   margin-top: 15px;
   margin-bottom: 10px;
   border-radius: 4px;
   color: #ffffff;
   }
   .modal-header .btn-close {
   filter: brightness(0) invert(1);
   }
   .content-body {
   padding: 20px;
   }
   .heading {
   color: #2c3e50;
   font-weight: 600;
   }
   .nav-tabs .nav-link.active {
   background-color: #f8f9fa;
   border-color: #dee2e6 #dee2e6 #f8f9fa;
   color: #2c3e50;
   font-weight: 600;
   }
   .nav-tabs .nav-link {
   color: #6c757d;
   }
   .nav-tabs .nav-link:hover {
   border-color: #e9ecef #e9ecef #dee2e6;
   }
   .card {
   border: none;
   box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
   }
</style>
<div class="content-body">
   <div class="container-fluid py-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
         <h4 class="heading mb-0">Attendance Reports</h4>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-3">
         <div class="d-flex align-items-center gap-2">
            <button class="btn btn-info btn-sm" onclick="exportToCSV('course-table')">
            <i class="fas fa-download me-1"></i> Export Subject Summary
            </button>
            <button class="btn btn-primary btn-sm" onclick="exportToCSV('subject-table')">
            <i class="fas fa-download me-1"></i> Export Subjectwise Report
            </button>
            <button class="btn btn-secondary btn-sm" onclick="exportToCSV('final-attendance-table')">
            <i class="fas fa-download me-1"></i> Export Final Attendance
            </button>
            <button class="btn btn-success btn-sm" onclick="exportToCSV('detail-table')">
            <i class="fas fa-download me-1"></i> Export Detail Report
            </button>
         </div>
      </div>
      <div class="card shadow-sm rounded-3">
         <div class="card-body">
            <!-- Report Tabs -->
            <ul class="nav nav-tabs" id="reportTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="course-tab" data-bs-toggle="tab" data-bs-target="#course" type="button" role="tab">
                  <i class="fas fa-graduation-cap me-1"></i> Report 1: Subject Summary
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="subject-tab" data-bs-toggle="tab" data-bs-target="#subject" type="button" role="tab">
                  <i class="fas fa-book me-1"></i> Report 2: Subject Wise Report
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link " id="eligibility-tab" data-bs-toggle="tab" data-bs-target="#eligibility" type="button" role="tab">
                  <i class="fas fa-check-circle me-1"></i> Report 3: Final Attendance
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button" role="tab">
                  <i class="fas fa-list me-1"></i>Report 4: Detail Attendance Report
                  </button>
               </li>
            </ul>
            <div class="tab-content pt-3">
               <!-- TAB 1: COURSE COMPLETION / Subject Summary REPORT -->
               <div class="tab-pane fade show active" id="course" role="tabpanel">
                  <div class="row mb-5">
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
                                    <i class="fas fa-id-card me-1"></i> Roll Number
                                    </label>
                                    <select id="rollno-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Roll Numbers</option>
                                       <option>2021-FA-001</option>
                                       <option>2021-FA-002</option>
                                       <option>2021-FA-003</option>
                                       <option>2021-FA-004</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-user-graduate me-1"></i> Select Student
                                    </label>
                                    <select id="student-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Students</option>
                                       <!-- Add dynamic student options here -->
                                       <option>Ali Khan</option>
                                       <option>Hamza Ahmed</option>
                                       <option>Ayesha Noor</option>
                                       <option>Fatima Zahra</option>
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
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table class="table table-bordered table-striped table-sm" id="course-table">
                        <thead class="table-light">
                           <tr>
                              <th>S.No</th>
                              <th>Roll No</th>
                              <th>Name</th>
                              <th>Father Name</th>
                              <th>Program</th>
                              <th>Department</th>
                              <th>Batch</th>
                              <th>Total Courses</th>
                              <th>Completed</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>22-BSc-EET-01</td>
                              <td>Aaqib Shahid</td>
                              <td>Shahid Hussain</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>9</td>
                              <td><span class="badge bg-success">8</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal1">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>22-BSc-EET-02</td>
                              <td>Abdul Jawad</td>
                              <td>Abdul Hameed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>9</td>
                              <td><span class="badge bg-success">9</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal2">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>22-BSc-EET-04</td>
                              <td>Ali Hussain</td>
                              <td>Altaf Ahmed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>9</td>
                              <td><span class="badge bg-danger">7</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal3">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>22-BSc-EET-05</td>
                              <td>Ashan Ali</td>
                              <td>Ahmed Ali Abbasi</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>9</td>
                              <td><span class="badge bg-danger">5</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal4">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>5</td>
                              <td>22-BSc-EET-08</td>
                              <td>Fawad Suleiman</td>
                              <td>Muhammad Suleman</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>9</td>
                              <td><span class="badge bg-success">8</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal5">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- TAB 2: SUBJECT WISE REPORT -->
               <div class="tab-pane fade" id="subject" role="tabpanel">
                  <div class="row mb-5">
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
                                    <i class="fas fa-id-card me-1"></i> Roll Number
                                    </label>
                                    <select id="rollno-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Roll Numbers</option>
                                       <!-- Add dynamic roll numbers here -->
                                       <option>2021-FA-001</option>
                                       <option>2021-FA-002</option>
                                       <option>2021-FA-003</option>
                                       <option>2021-FA-004</option>
                                    </select>
                                 </div>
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
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table class="table table-bordered table-striped table-sm" id="subject-table">
                        <thead class="table-light">
                           <tr>
                              <th>S.No</th>
                              <th>Roll No</th>
                              <th>Name</th>
                              <th>Father Name</th>
                              <th>Program</th>
                              <th>Department</th>
                              <th>Batch</th>
                              <th>Overall Attendance %</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>22-BSc-EET-01</td>
                              <td>Aaqib Shahid</td>
                              <td>Shahid Hussain</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td><span class="badge bg-success">83.1%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>22-BSc-EET-02</td>
                              <td>Abdul Jawad</td>
                              <td>Abdul Hameed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td><span class="badge bg-success">80.3%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>22-BSc-EET-04</td>
                              <td>Ali Hussain</td>
                              <td>Altaf Ahmed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td><span class="badge bg-success">78.5%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>22-BSc-EET-05</td>
                              <td>Ashan Ali</td>
                              <td>Ahmed Ali Abbasi</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td><span class="badge bg-danger">72.4%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>5</td>
                              <td>22-BSc-EET-08</td>
                              <td>Fawad Suleiman</td>
                              <td>Muhammad Suleman</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td><span class="badge bg-success">81.2%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- TAB 3: ELIGIBILITY / Final Attendance REPORT -->
               <div class="tab-pane fade " id="eligibility" role="tabpanel">
                  <div class="row mb-5">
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
                                    <i class="fas fa-id-card me-1"></i> Roll Number
                                    </label>
                                    <select id="rollno-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Roll Numbers</option>
                                       <option>2021-FA-001</option>
                                       <option>2021-FA-002</option>
                                       <option>2021-FA-003</option>
                                       <option>2021-FA-004</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-user-graduate me-1"></i> Select Student
                                    </label>
                                    <select id="student-filter-r1" class="form-select form-select-sm select2">
                                       <option value="">All Students</option>
                                       <option>Ali Khan</option>
                                       <option>Hamza Ahmed</option>
                                       <option>Ayesha Noor</option>
                                       <option>Fatima Zahra</option>
                                    </select>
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
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table class="table table-bordered table-striped table-sm" id="final-attendance-table">
                        <thead class="table-light">
                           <tr>
                              <th>S.No</th>
                              <th>Roll No</th>
                              <th>Name</th>
                              <th>Father Name</th>
                              <th>Program</th>
                              <th>Department</th>
                              <th>Semester</th>
                              <th>Batch</th>
                              <th>Obt</th>
                              <th>Total</th>
                              <th>Percentage</th>
                              <th>Eligibility</th>
                              <th>Remarks/Date of Admission</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>22-BSc-EET-01</td>
                              <td>Aaqib Shahid</td>
                              <td>Shahid Hussain</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>5th Semester</td>
                              <td>23</td>
                              <td>384</td>
                              <td>402</td>
                              <td><span class="badge bg-success">96%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>22-BSc-EET-02</td>
                              <td>Abdul Jawad</td>
                              <td>Abdul Hameed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>6th Semester</td>
                              <td>23</td>
                              <td>352</td>
                              <td>402</td>
                              <td><span class="badge bg-success">88%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>22-BSc-EET-04</td>
                              <td>Ali Hussain</td>
                              <td>Altaf Ahmed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>2nd Semester</td>
                              <td>23</td>
                              <td>327</td>
                              <td>402</td>
                              <td><span class="badge bg-success">81%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>22-BSc-EET-05</td>
                              <td>Ashan Ali</td>
                              <td>Ahmed Ali Abbasi</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>5th Semester</td>
                              <td>23</td>
                              <td>314</td>
                              <td>402</td>
                              <td><span class="badge bg-success">78%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>5</td>
                              <td>22-BSc-EET-08</td>
                              <td>Fawad Suleiman</td>
                              <td>Muhammad Suleman</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>6th Semester</td>
                              <td>23</td>
                              <td>324</td>
                              <td>402</td>
                              <td><span class="badge bg-success">81%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>6</td>
                              <td>22-BSc-EET-10</td>
                              <td>Manthar Ali</td>
                              <td>Rahib Ali</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>5th Semester</td>
                              <td>23</td>
                              <td>341</td>
                              <td>402</td>
                              <td><span class="badge bg-success">85%</span></td>
                              <td><span class="badge bg-success">Eligible</span></td>
                              <td>19-05-2025</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>7</td>
                              <td>22-BSc-EET-11</td>
                              <td>Muhammad Azeem</td>
                              <td>Ghulam Shabir</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>8th Semester</td>
                              <td>23</td>
                              <td>274</td>
                              <td>402</td>
                              <td><span class="badge bg-danger">68%</span></td>
                              <td><span class="badge bg-danger">Not Eligible</span></td>
                              <td>-</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>8</td>
                              <td>22-BSc-EET-12</td>
                              <td>Muhammad Dawood</td>
                              <td>Muhammad Soomar</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>2nd Semester</td>
                              <td>23</td>
                              <td>42</td>
                              <td>402</td>
                              <td><span class="badge bg-danger">10%</span></td>
                              <td><span class="badge bg-danger">Not Eligible</span></td>
                              <td>-</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>9</td>
                              <td>22-BSc-EET-13</td>
                              <td>Muhammad Naib Mehdi</td>
                              <td>Wazir Ali Shah</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>5th Semester</td>
                              <td>23</td>
                              <td>266</td>
                              <td>402</td>
                              <td><span class="badge bg-danger">66%</span></td>
                              <td><span class="badge bg-danger">Not Eligible</span></td>
                              <td>-</td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#finalattendanceModal">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- TAB 4: DETAIL ATTENDANCE REPORT -->
               <div class="tab-pane fade" id="detail" role="tabpanel">

                      <div class="row mb-5">
                     <div class="col-12">
                        <div class="justify-content-between align-items-center mb-3">
                           <div class="d-flex justify-content-end">
                              <button class="btn btn-secondary" id="toggleFiltersR4">
                              <i class="fas fa-filter me-1"></i> Filters
                              </button>
                           </div>
                        </div>
                        <div class="card mb-3" id="filterCardR4" style="display:none;">
                           <div class="card-body">
                              <div class="row g-3 align-items-end">
                                 <div class="col-md-4">
                                    <label for="date_range_r4" class="form-label">Date Range</label>
                                    <input type="text" id="date_range_r4" name="date_range_r4" class="form-control" placeholder="YYYY-MM-DD to YYYY-MM-DD" autocomplete="off">
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-id-card me-1"></i> Roll Number
                                    </label>
                                    <select id="rollno-filter-r4" class="form-select form-select-sm select2">
                                       <option value="">All Roll Numbers</option>
                                       <option>2021-FA-001</option>
                                       <option>2021-FA-002</option>
                                       <option>2021-FA-003</option>
                                       <option>2021-FA-004</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-user-graduate me-1"></i> Select Student
                                    </label>
                                    <select id="student-filter-r4" class="form-select form-select-sm select2">
                                       <option value="">All Students</option>
                                       <option>Ali Khan</option>
                                       <option>Hamza Ahmed</option>
                                       <option>Ayesha Noor</option>
                                       <option>Fatima Zahra</option>
                                    </select>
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
                                       <option>BS Software Engineering</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label small mb-1">
                                    <i class="fas fa-users me-1"></i> Batch
                                    </label>
                                    <select id="batch-filter-r4" class="form-select form-select-sm select2">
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
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="row mb-4" style="margin-top: 30px;">
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total Students</h6>
                              <h3 class="text-info"><strong>11225</strong></h3>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total Classes</h6>
                              <h3 class="text-info"><strong>1,245</strong></h3>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Average Attendance</h6>
                              <h3 class="text-success"><strong>85%</strong></h3>

                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total No of Students<br>
                              75% and Above </h6>
                              <h3 class="text-success"><strong>287</strong></h3>

                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total No of Students<br>
                              74% To 69% </h6>
                              <h3 class="text-success"><strong>85</strong></h3>

                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total No of Students:<br>
                              Between 64% To 60% </h6>
                              <h3 class="text-warning"><strong>34</strong></h3>

                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total No of Students:<br>
                              Between 59% To 50% </h6>
                              <h3 class="text-danger"><strong>34</strong></h3>

                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="card shadow-sm">
                           <div class="card-body text-center">
                              <h6 class="text-muted">Total No of Students:<br>
                              Below 50% </h6>
                              <h3 class="text-danger"><strong>34</strong></h3>

                           </div>
                        </div>
                     </div>

                  </div>
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table class="table table-bordered table-striped table-sm" id="detail-table">
                        <thead class="table-light">
                           <tr>
                              <th>S.No</th>
                              <th>Roll No</th>
                              <th>Name</th>
                              <th>Father Name</th>
                              <th>Program</th>
                              <th>Department</th>
                              <th>Batch</th>
                              <th>Classes Attended</th>
                              <th>Attendance %</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>1</td>
                              <td>22-BSc-EET-01</td>
                              <td>Aaqib Shahid</td>
                              <td>Shahid Hussain</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>24</td>
                              <td><span class="badge bg-success">100%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal1">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>2</td>
                              <td>22-BSc-EET-02</td>
                              <td>Abdul Jawad</td>
                              <td>Abdul Hameed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>21</td>
                              <td><span class="badge bg-success">87.6%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal2">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>3</td>
                              <td>22-BSc-EET-04</td>
                              <td>Ali Hussain</td>
                              <td>Altaf Ahmed</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>20</td>
                              <td><span class="badge bg-danger">83.3%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal3">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td>4</td>
                              <td>22-BSc-EET-05</td>
                              <td>Ashan Ali</td>
                              <td>Ahmed Ali Abbasi</td>
                              <td>B.S Engineering Technology</td>
                              <td>Electrical Engineering</td>
                              <td>23</td>
                              <td>18</td>
                              <td><span class="badge bg-danger">75%</span></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detailModal4">
                                 <i class="fas fa-eye"></i> View
                                 </button>
                              </td>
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
<!-- VIEW MODALS FOR Final attendance REPORT -->
<div class="modal fade" id="finalattendanceModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <div>
               <h5 class="modal-title mb-0">Final Attendance Report</h5>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="university-header">
               <div class="university-logo">
                  <img src="../assets/images/loaders.png" alt="logo">
               </div>
               <div class="university-name">THE BENAZIR BHUTTO SHAHEED<br>UNIVERSITY OF TECHNOLOGY AND SKILL DEVELOPMENT</div>
               <div class="university-subtitle">KHAIRPUR MIRS</div>
            </div>
            <div class="row">
               <div class="col-md-6">
                  <div class="student-info-box">
                     <span class="label">Student Name:</span>
                     <span class="value">Aaqib Shahid</span>
                  </div>
                  <div class="student-info-box">
                     <span class="label">Father Name</span>
                     <span class="value">Shahid Hussain</span>
                  </div>
                  <div class="student-info-box">
                     <span class="label">Roll Number</span>
                     <span class="value">22-BSc-EET-01</span>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="student-info-box">
                     <span class="label">Program</span>
                     <span class="value">B.S Engineering Technology</span>
                  </div>
                  <div class="student-info-box">
                     <span class="label">Department</span>
                     <span class="value">Electrical Engineering Technology</span>
                  </div>
                  <div class="student-info-box">
                     <span class="label">Batch / Semester</span>
                     <span class="value">Batch 23 / 5th Semester</span>
                  </div>
               </div>
            </div>
            <div class="report-section-title">
               <i class="fas fa-chart-bar me-2"></i>Final Attendance Report
            </div>
            <table class="table table-sm table-bordered mb-3">
               <tr>
                  <td><strong>Obtained Classes:</strong></td>
                  <td>384</td>
                  <td><strong>Total Classes:</strong></td>
                  <td>402</td>
               </tr>
               <tr>
                  <td><strong>Percentage:</strong></td>
                  <td><span class="badge bg-success">96%</span></td>
                  <td><strong>Status:</strong></td>
                  <td><span class="badge bg-success">ELIGIBLE</span></td>
               </tr>
               <tr>
                  <td colspan="2"><strong>Date of Admission:</strong> 19-05-2025</td>
                  <td colspan="2"><strong>Session:</strong> 2025</td>
               </tr>
            </table>
            <div class="alert alert-success">
               <i class="fas fa-check-circle me-2"></i>
               <strong>Result:</strong> Student is eligible for Final Semester Examination
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Print Report
            </button>
         </div>
      </div>
   </div>
</div>
<!-- SUBJECT WISE REPORT MODALS -->
<!-- Subject Modal 1 -->
<div class="modal fade" id="subjectModal" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header ">
            <h5 class="modal-title">Subject Wise Attendance Report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="university-header mb-4">
               <div class="university-logo">
                  <img src="../assets/images/loaders.png" alt="logo">
               </div>
               <div class="university-name">THE BENAZIR BHUTTO SHAHEED<br>UNIVERSITY OF TECHNOLOGY AND SKILL DEVELOPMENT</div>
               <div class="university-subtitle">KHAIRPUR MIRS</div>
            </div>
            <div class="row mb-3">
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Student Name:</span>
                     <span class="value">Aaqib Shahid</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Roll Number</span>
                     <span class="value">22-BSc-EET-01</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Class Start Date</span>
                     <span class="value">19-05-2025</span>
                  </div>
               </div>
            </div>
            <div class="row mb-3">
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Department:</span>
                     <span class="value">Electrical Engineering Technology</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Program: </span>
                     <span class="value">Bachelor</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Semester</span>
                     <span class="value">5th</span>
                  </div>
               </div>
            </div>
            <div class="report-section-title mb-2">
               <i class="fas fa-book me-2"></i>Subject Wise Details
            </div>
            <div class="table-responsive mb-3">
               <table class="table table-bordered table-striped table-sm">
                  <thead class="table-light">
                     <tr>
                        <th>Subject Name</th>
                        <th>Subject Code</th>
                        <th>Teacher Name</th>
                        <th>Classes Conducted</th>
                        <th>Obtained</th>
                        <th>Percentage (%)</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Foundation Engineering</td>
                        <td>CET-313 (TH)</td>
                        <td>Engr. Ali Raza</td>
                        <td>26</td>
                        <td>22</td>
                        <td><span class="badge bg-success">85%</span></td>
                     </tr>
                     <tr>
                        <td>Foundation Engineering</td>
                        <td>CET-313 (PR)</td>
                        <td>Engr. Safdar Ali</td>
                        <td>48</td>
                        <td>42</td>
                        <td><span class="badge bg-success">87%</span></td>
                     </tr>
                     <tr>
                        <td>Reinforced Concrete Structures</td>
                        <td>CET-314 (TH)</td>
                        <td>Dr. Aftab Ali</td>
                        <td>28</td>
                        <td>24</td>
                        <td><span class="badge bg-success">86%</span></td>
                     </tr>
                     <tr>
                        <td>Reinforced Concrete</td>
                        <td>CET-315 (PR)</td>
                        <td>Engr. Asmat Memom</td>
                        <td>42</td>
                        <td>39</td>
                        <td><span class="badge bg-success">93%</span></td>
                     </tr>
                     <tr>
                        <td>Modern Methods of Structural Analysis</td>
                        <td>CET-316 (TH)</td>
                        <td>Dr. Aftab Ali</td>
                        <td>39</td>
                        <td>34</td>
                        <td><span class="badge bg-success">87%</span></td>
                     </tr>
                  </tbody>
                  <tfoot class="table-light">
                     <tr>
                        <td colspan="3"><strong>Grand Total</strong></td>
                        <td><strong>173</strong></td>
                        <td><strong>145</strong></td>
                        <td><span class="badge bg-success"><strong class="text-white">83.1%</strong></span></td>
                     </tr>
                  </tfoot>
               </table>
            </div>
            <div class="alert alert-success">
               <i class="fas fa-check-circle me-2"></i>
               <strong>Overall Attendance:</strong> 83.1% - <span class="badge bg-success">ELIGIBLE</span>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Print Report
            </button>
         </div>
      </div>
   </div>
</div>
<!-- Subject Summary Report MODALS -->
<!-- Course Modal 1 -->
<div class="modal fade" id="courseModal1" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Subject Summary Report</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="university-header mb-4">
               <div class="university-logo">
                  <img src="../assets/images/loaders.png" alt="logo">
               </div>
               <div class="university-name">THE BENAZIR BHUTTO SHAHEED<br>UNIVERSITY OF TECHNOLOGY AND SKILL DEVELOPMENT</div>
               <div class="university-subtitle">KHAIRPUR MIRS</div>
            </div>
            <div class="row mb-3">
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Student Name:</span>
                     <span class="value">Aaqib Shahid</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Roll Number:</span>
                     <span class="value">22-BSc-EET-01</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Department</span>
                     <span class="value">Electrical Engineering Technology</span>
                  </div>
               </div>
            </div>
            <div class="row mb-3">
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Program:</span>
                     <span class="value">Bachelor</span>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Semester: </span>
                     <span class="value">5th</span>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Batch</span>
                     <span class="value">2025</span>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Class Start Date</span>
                     <span class="value">19-05-2025</span>
                  </div>
               </div>
            </div>
            <div class="report-section-title mb-2">
               <i class="fas fa-graduation-cap me-2"></i>Course Details
            </div>
            <div class="table-responsive mb-3">
               <table class="table table-bordered table-striped table-sm">
                  <thead class="table-light">
                     <tr>
                        <th>S#</th>
                        <th>Subject Name & Course Code</th>
                        <th>Teacher Name</th>
                        <th>Credit Hours</th>
                        <th>Min: Contact Hours Required for Semester</th>
                        <th>Conducted Contact Hours</th>
                        <th>Remaining Contact Hours</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>01</td>
                        <td><strong>Control Technology (TH)</strong><br><small class="text-muted">ELT-311</small></td>
                        <td>Engr. Safdar Ali Raza</td>
                        <td>02 CH</td>
                        <td>28</td>
                        <td>24</td>
                        <td>04</td>
                     </tr>
                     <tr>
                        <td>02</td>
                        <td><strong>Control Technology (PR)</strong><br><small class="text-muted">ELT-311</small></td>
                        <td>Engr. Safdar Ali Raza</td>
                        <td>01 CH</td>
                        <td>42</td>
                        <td>40</td>
                        <td>02</td>
                     </tr>
                     <tr>
                        <td>03</td>
                        <td><strong>Communication Systems</strong><br><small class="text-muted">ELT-312</small></td>
                        <td>Engr. Ali Raza</td>
                        <td>02 CH</td>
                        <td>28</td>
                        <td>24</td>
                        <td>04</td>
                     </tr>
                     <tr>
                        <td>04</td>
                        <td><strong>Communication Systems (PR)</strong><br><small class="text-muted">ELT-312</small></td>
                        <td>Engr. Ali Raza</td>
                        <td>01 CH</td>
                        <td>42</td>
                        <td>40</td>
                        <td>02</td>
                     </tr>
                     <tr>
                        <td>05</td>
                        <td><strong>Electrical Power</strong><br><small class="text-muted">ELT-313</small></td>
                        <td>Engr. Furqan Memom</td>
                        <td>02 CH</td>
                        <td>28</td>
                        <td>24</td>
                        <td>04</td>
                     </tr>
                     <tr>
                        <td>06</td>
                        <td><strong>Electrical Power Distribution & Utilization (PR)</strong><br><small class="text-muted">ELT-313</small></td>
                        <td>Engr. Furqan Memom</td>
                        <td>01 CH</td>
                        <td>42</td>
                        <td>40</td>
                        <td>02</td>
                     </tr>
                     <tr>
                        <td>07</td>
                        <td><strong>Differential Equations</strong><br><small class="text-muted">ELQ-311</small></td>
                        <td>Engr. Arif Zia</td>
                        <td>02 CH</td>
                        <td>28</td>
                        <td>20</td>
                        <td>08</td>
                     </tr>
                     <tr>
                        <td>08</td>
                        <td><strong>Power Generation Technology</strong><br><small class="text-muted">ELT-314</small></td>
                        <td>Dr. Hassan Ali</td>
                        <td>02 CH</td>
                        <td>28</td>
                        <td>28</td>
                        <td>00</td>
                     </tr>
                     <tr>
                        <td>09</td>
                        <td><strong>Mobile Phone Assembly & Repair (TH)</strong><br><small class="text-muted">TH</small></td>
                        <td>Engr.</td>
                        <td>01 CH</td>
                        <td>14</td>
                        <td>14</td>
                        <td>00</td>
                     </tr>
                  </tbody>
                  <tfoot class="table-light">
                     <tr>
                        <td colspan="3"><strong>Grand Total</strong></td>
                        <td><strong>14 CH</strong></td>
                        <td><strong>280</strong></td>
                        <td><strong>284</strong></td>
                        <td><strong>26</strong></td>
                     </tr>
                  </tfoot>
               </table>
            </div>
            <div class="alert alert-info">
               <i class="fas fa-info-circle me-2"></i>
               <strong>Course Status:</strong> Overall progress is 91.6% complete.
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Print Report
            </button>
         </div>
      </div>
   </div>
</div>
<!-- DETAIL ATTENDANCE REPORT MODALS -->
<!-- Detail Modal 1 -->
<div class="modal fade" id="detailModal1" tabindex="-1" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Detailed Attendance Summary</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="university-header mb-4">
               <div class="university-logo">
                  <img src="../assets/images/loaders.png" alt="logo">
               </div>
               <div class="university-name">THE BENAZIR BHUTTO SHAHEED<br>UNIVERSITY OF TECHNOLOGY AND SKILL DEVELOPMENT</div>
               <div class="university-subtitle">KHAIRPUR MIRS</div>
            </div>
            <div class="text-center mb-3">
               <h6><strong>Detailed Attendance Summary of Bachelor of Engineering Technology & BS Program</strong></h6>
            </div>
            <div class="row mb-3">
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Roll Number: </span>
                     <span class="value">22-BSc-EET-01</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Student Name:</span>
                     <span class="value">Aaqib Shahid</span>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Overall Attendance</span>
                     <span class="value"><span class="badge bg-success">100%</span></span>
                  </div>
               </div>
            </div>
            <div class="row mb-3">
               <div class="col-md-4">
                  <div class="student-info-box">
                     <span class="label">Department:</span>
                     <span class="value">Electrical Engineering Technology</span>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Program: </span>
                     <span class="value">Bachelor</span>
                  </div>
               </div>
               <div class="col-md-2">
                  <div class="student-info-box">
                     <span class="label">Batch: </span>
                     <span class="value">23</span>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="student-info-box">
                     <span class="label">Semester:</span>
                     <span class="value">5th</span>
                  </div>
               </div>
            </div>
            <div class="report-section-title mb-2">
               <i class="fas fa-clock me-2"></i>Daily Attendance Record
            </div>
            <div class="table-responsive mb-3">
               <table class="table table-bordered table-striped table-sm">
                  <thead class="table-light">
                     <tr>
                        <th>Time (from)</th>
                        <th>Time (to)</th>
                        <th>Date</th>
                        <th>Class Type</th>
                        <th>Teacher Name</th>
                        <th>If Engaged (Teacher Name)</th>
                        <th>Subject name with subject code</th>
                        <th>Topic </th>
                        <th>Total No. of classes taken</th>
                        <th>Attendance Percentage</th>
                     </tr>
                  </thead>
                  <tbody>
   <tr>
      <td>10:00:00 Am</td>
      <td>1:00:00 PM</td>
      <td>19-08-2025</td>
      <td>Theory</td>
      <td>Mr. Ahmed Khan</td>
      <td>-</td>
      <td>CET-312 (PR) - Construction and Hydraulic Machinery</td>
      <td>Introduction to Machinery</td>
      <td>3</td>
      <td>92%</td>
   </tr>

   <tr>
      <td>10:00:00 Am</td>
      <td>1:00:00 PM</td>
      <td>19-08-2025</td>
      <td>Practical</td>
      <td>Ms. Sara Malik</td>
      <td>-</td>
      <td>CET-312 (PR) - Construction and Hydraulic Machinery</td>
      <td>Hydraulic Systems Overview</td>
      <td>2</td>
      <td>88%</td>
   </tr>

   <tr>
      <td>10:00:00 Am</td>
      <td>1:00:00 PM</td>
      <td>20-08-2025</td>
      <td>Theory</td>
      <td>Mr. Ahmed Khan</td>
      <td>Engaged by: Mr. Bilal</td>
      <td>CET-313 (PR) - Construction Technology</td>
      <td>Concrete Mixing & Properties</td>
      <td>4</td>
      <td>95%</td>
   </tr>

   <tr>
      <td>10:00:00 Am</td>
      <td>1:00:00 PM</td>
      <td>20-08-2025</td>
      <td>Practical</td>
      <td>Ms. Sara Malik</td>
      <td>-</td>
      <td>CET-313 (PR) - Construction Technology</td>
      <td>Material Testing Lab</td>
      <td>3</td>
      <td>90%</td>
   </tr>
</tbody>

               </table>
            </div>
            <div class="row">
               <div class="col-md-4">
                  <div class="alert alert-success">
                     <strong>Classes Attended:</strong> 24
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="alert alert-info">
                     <strong>Overall Percentage:</strong> 100%
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="alert alert-warning">
                     <strong>% age:</strong> 100%, 87.6%, 100%
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Print Report
            </button>
         </div>
      </div>
   </div>
</div>
@endsection
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
   function exportToCSV(tableId) {
       const table = document.getElementById(tableId);
       let csv = [];

       const headers = [];
       table.querySelectorAll('thead th').forEach(th => {
           headers.push(th.textContent.trim());
       });
       csv.push(headers.join(','));

       table.querySelectorAll('tbody tr').forEach(tr => {
           const row = [];
           tr.querySelectorAll('td').forEach(td => {
               row.push('"' + td.textContent.trim().replace(/"/g, '""') + '"');
           });
           if(row.length > 0) csv.push(row.join(','));
       });

       const csvContent = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv.join('\n'));
       const link = document.createElement('a');
       link.setAttribute('href', csvContent);
       link.setAttribute('download', tableId + '.csv');
       link.click();
   }

   // Initialize tabs
   document.addEventListener('DOMContentLoaded', function() {
       const triggerTabList = [].slice.call(document.querySelectorAll('#reportTabs button'));
       triggerTabList.forEach(function (triggerEl) {
           const tabTrigger = new bootstrap.Tab(triggerEl);
           triggerEl.addEventListener('click', function (event) {
               event.preventDefault();
               tabTrigger.show();
           });
       });

       // Initialize flatpickr if needed
       if (typeof flatpickr !== 'undefined') {
           // You can initialize date pickers here if needed
       }
   });
</script>
<script type="text/javascript">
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
</script>
