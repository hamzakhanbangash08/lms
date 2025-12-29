<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/sidebar.php";?>
<div class="content-body">
   <div class="container-fluid">
       <div class="row">
         <div class="">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                     <h4 class="heading mb-0">Result Management</h4>
                     <div>
                        <button class="btn btn-secondary me-2" id="toggleFilters">
                        <i class="fas fa-filter me-1"></i> Filters
                        </button>
                         <!-- Bulk Upload Button -->
                  <button class="btn btn-warning btn-sm me-2" 
                     data-bs-toggle="modal" 
                     data-bs-target="#bulkUploadModal">
                  <i class="fas fa-file-upload me-1"></i> Bulk Upload
                  </button>
                  <button class="btn btn-success btn-sm" data-bs-toggle="offcanvas" data-bs-target="#addResultOffcanvas">
                  <i class="fas fa-plus me-1"></i> Add Result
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
                           <!-- Program Filter -->
                           <div class="col-md-3">
                              <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                              <select class="form-select form-select-sm select2">
                                 <option value="">All Programs</option>
                                 <option>Bachelor</option>
                                 <option>MS</option>
                                 <option>DAE</option>
                                 <option>Technical Skill Course</option>
                              </select>
                           </div>
                           <!-- Batch Filter -->
                           <div class="col-md-3">
                              <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
                              <select class="form-select form-select-sm select2">
                                 <option value="">All Batches</option>
                                 <option>2017-2021</option>
                                 <option>2018-2022</option>
                                 <option>2019-2023</option>
                                 <option>2020-2024</option>
                                 <option>2021-2025</option>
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
                           <!-- Date Range -->
                           <div class="col-md-3">
                              <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Date Range</label>
                              <input type="text" id="AssignmentDateRange" class="form-control form-control-sm" placeholder="Select Date Range" readonly>
                           </div>
                           <!-- Status Filter -->
                           <div class="col-md-3">
                              <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                              <select class="form-select form-select-sm select2">
                                 <option value="">All Status</option>
                                 <option>Active</option>
                                 <option>Completed</option>
                                 <option>Draft</option>
                              </select>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
         
            </div>
            <div class="col-xl-12">
                <div class="card">
                  <div class="card-body px-0">
                     <div class="table-responsive active-projects user-tbl dt-filter">
                 <table class="table shorting">
   <thead class="table-light">
      <tr>
         <th>Course</th>
         <th>Program</th>
         <th>Department</th>
         <th>Semester</th>
         <th>Batch</th>
         <th>Result Type</th>
         <th>Date</th>
         <th>Action</th>
      </tr>
   </thead>
   <tbody>
      <!-- Row 1 -->
      <tr>
         <td>CS101 - Intro to Programming</td>
         <td>BS</td>
         <td>Computer Science</td>
         <td>1st Semester</td>
         <td>2021-2025</td>
         <td>Mid Term</td>
         <td>2025-03-15</td>
         <td>
            <div class="dropdown">
               <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                  <!-- actions icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
               </div>
               <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewResultModal">View Result</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editResultOffcanvas">Edit Result</a></li>
                  <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#downloadModal">Download</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#printModal">Print</a></li>
               </ul>
            </div>
         </td>
      </tr>

      <!-- Row 2 -->
      <tr>
         <td>CS201 - Data Structures</td>
         <td>BS</td>
         <td>Computer Science</td>
         <td>2nd Semester</td>
         <td>2020-2024</td>
         <td>Final Term</td>
         <td>2025-06-10</td>
         <td>
            <div class="dropdown">
               <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                  <!-- actions icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
               </div>
               <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewResultModal">View Result</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editResultOffcanvas">Edit Result</a></li>
                  <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#downloadModal">Download</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#printModal">Print</a></li>
               </ul>
            </div>
         </td>
      </tr>

      <!-- Row 3 -->
      <tr>
         <td>MTH301 - Linear Algebra</td>
         <td>MS</td>
         <td>Mathematics</td>
         <td>1st Semester</td>
         <td>2022-2026</td>
         <td>Quiz</td>
         <td>2025-04-22</td>
         <td>
            <div class="dropdown">
               <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                  <!-- actions icon -->
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
               </div>
               <ul class="dropdown-menu">
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewResultModal">View Result</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editResultOffcanvas">Edit Result</a></li>
                  <li><a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#downloadModal">Download</a></li>
                  <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#printModal">Print</a></li>
               </ul>
            </div>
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
</div>
<!-- Add Result Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addResultOffcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Result</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form>
         <div class="mb-3">
            <label class="form-label">Program</label>
            <select class="form-select">
               <option>BS</option>
               <option>MS</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Batch</label>
            <select class="form-select">
               <option>Fall 2023</option>
               <option>Spring 2024</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Department</label>
            <select class="form-select">
               <option>Computer Science</option>
               <option>Mathematics</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Semester</label>
            <select class="form-select">
               <option>1st Semester</option>
               <option>2nd Semester</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Course Name</label>
            <select class="form-select">
               <option>CS101</option>
               <option>CS201</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Result Type</label>
            <select class="form-select">
               <option>Assignment</option>
               <option>Quiz</option>
               <option>Mid Term</option>
               <option>Final Term</option>
            </select>
         </div>
         <!-- Proceed Button inside Add Result Offcanvas -->
         <button type="button" class="btn btn-primary w-100" 
            data-bs-toggle="modal" 
            data-bs-target="#addMarksModal">
         Proceed
         </button>
      </form>
   </div>
</div>
<!-- Edit Result Offcanvas (same fields as Add Result) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editResultOffcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Edit Result</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form>
         <div class="mb-3">
            <label class="form-label">Program</label>
            <select class="form-select">
               <option>BS</option>
               <option>MS</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Batch</label>
            <select class="form-select">
               <option>Fall 2023</option>
               <option>Spring 2024</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Department</label>
            <select class="form-select">
               <option>Computer Science</option>
               <option>Mathematics</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Semester</label>
            <select class="form-select">
               <option>1st Semester</option>
               <option>2nd Semester</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Course Name</label>
            <select class="form-select">
               <option>CS101</option>
               <option>CS201</option>
            </select>
         </div>
         <div class="mb-3">
            <label class="form-label">Result Type</label>
            <select class="form-select">
               <option>Assignment</option>
               <option>Quiz</option>
               <option>Mid Term</option>
               <option>Final Term</option>
            </select>
         </div>
         <button type="button" class="btn btn-success w-100">Update Result</button>
      </form>
   </div>
</div>
<!-- View Result Modal -->
<div class="modal fade" id="viewResultModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-secondary text-white">
            <h5 class="modal-title">View Result</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th>Roll No</th>
                     <th>Student</th>
                     <th>Marks</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>CS-001</td>
                     <td>Ali Khan</td>
                     <td>85</td>
                  </tr>
                  <tr>
                     <td>CS-002</td>
                     <td>Sara Ahmed</td>
                     <td>78</td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header bg-secondary text-white">
            <h5 class="modal-title">Delete Result</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">Are you sure you want to delete this result?</div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-danger">Delete</button>
         </div>
      </div>
   </div>
</div>
<!-- Download Modal -->
<div class="modal fade" id="downloadModal" tabindex="-1">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header bg-warning">
            <h5 class="modal-title">Download Result</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <button class="btn btn-outline-primary w-100 mb-2">Download as PDF</button>
            <button class="btn btn-outline-success w-100">Download as Excel</button>
         </div>
      </div>
   </div>
</div>
<!-- Print Modal -->
<div class="modal fade" id="printModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-secondary text-white">
            <h5 class="modal-title">Print Preview</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <p><strong>Course:</strong> CS101 - Intro to Programming</p>
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th>Roll No</th>
                     <th>Student</th>
                     <th>Marks</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>CS-001</td>
                     <td>Ali Khan</td>
                     <td>85</td>
                  </tr>
                  <tr>
                     <td>CS-002</td>
                     <td>Sara Ahmed</td>
                     <td>78</td>
                  </tr>
               </tbody>
            </table>
            <button class="btn btn-primary"><i class="fas fa-print me-1"></i> Print</button>
         </div>
      </div>
   </div>
</div>
<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-warning">
            <h5 class="modal-title">Bulk Upload Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
           
           

            <!-- File Upload -->
            <input type="file" class="form-control mb-3" accept=".csv,.xls,.xlsx">

            <div class="d-flex justify-content-between">
               <button class="btn btn-outline-primary">Download Sample File</button>
               <button class="btn btn-success">Upload</button>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Add Marks Modal (after Proceed) -->
<div class="modal fade" id="addMarksModal" tabindex="-1">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header bg-primary text-white">
            <h5 class="modal-title">Enter Student Marks</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th>Roll No</th>
                     <th>Student</th>
                     <th>Marks</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>CS-001</td>
                     <td>Ali Khan</td>
                     <td><input type="number" class="form-control" value="85"></td>
                  </tr>
                  <tr>
                     <td>CS-002</td>
                     <td>Sara Ahmed</td>
                     <td><input type="number" class="form-control" value="78"></td>
                  </tr>
               </tbody>
            </table>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-success">Save Results</button>
         </div>
      </div>
   </div>
</div>
<?php include "../include/footer.php";?>
<?php include "../include/script.php";?>