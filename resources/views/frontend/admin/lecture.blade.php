@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <h4 class="heading mb-0">Lectures</h4>
               <div>
                  <button class="btn btn-secondary me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <button class="btn btn-warning btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addLectureOffcanvas">
                  <i class="fas fa-plus me-1"></i> Add Lecture
                  </button>
               </div>
            </div>
            <!-- Filter Card (hidden by default) -->
            <div class="card mb-3" id="filterCard" style="display:none;">
               <div class="card-body">
                  <div class="row g-3">
                     <!-- Program Filter -->
                     <div class="col-md-3">
                        <label for="filterProgram" class="form-label">Program</label>
                        <select class="form-select form-select-sm select2 select2-hidden-accessible" id="filterProgram">
                           <option value="">All Programs</option>
                           <option value="BS">BS</option>
                           <option value="MS">MS</option>
                           <option value="PhD">PhD</option>
                        </select>
                     </div>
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
                     <!-- Batch Filter -->
                     <div class="col-md-3">
                        <label for="filterBatch" class="form-label">Batch</label>
                        <select class="form-select form-select-sm select2 select2-hidden-accessible" id="filterBatch">
                           <option value="">All Batches</option>
                           <option value="2020">2020</option>
                           <option value="2021">2021</option>
                           <option value="2022">2022</option>
                           <option value="2023">2023</option>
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
                        <input type="text" id="lectureDateRange" class="form-control form-control-sm" placeholder="Select Date Range" readonly>
                     </div>
                     <!-- Status Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Status</option>
                           <option>Completed</option>
                           <option>Scheduled</option>
                           <option>Cancelled</option>
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12">
            <!-- Course 1: Advanced AI & ML -->
            <div class="course-section mb-4">
               <div class="card">
                  <div class="card-header">
                     <h5 class="card-title mb-0">
                        <i class="fas fa-graduation-cap me-2"></i>Advanced AI & ML
                        <small class="ms-2 opacity-75">
                        Computer Science • 6th Semester • BS Program • Batch 2022
                        </small>
                        <span class="badge bg-light text-primary ms-2">3 lectures</span>
                     </h5>
                  </div>
                  <div class="card-body p-0">
                     <div class="active-projects table-responsive">
                        <table class="table mb-0">
                           <thead>
                              <tr>
                                 <th>Lecture Title</th>
                                 <th>Room</th>
                                 <th>Date & Time</th>
                                 <th>Conducted Date</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><strong>Introduction to Neural Networks</strong></td>
                                 <td>CS-Lab-01</td>
                                 <td>
                                    <strong>15 Jan 2024</strong>
                                    <div class="text-muted small">10:00 AM - 11:30 AM</div>
                                 </td>
                                 <td><span class="text-success small">15 Jan 2024</span></td>
                                 <td><span class="badge bg-success">Completed</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(1, 'Introduction to Neural Networks')"><i class="fas fa-trash me-1"></i> Delete</a></li>
                                       </ul>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td><strong>Deep Learning Fundamentals</strong></td>
                                 <td>CS-Lab-01</td>
                                 <td>
                                    <strong>17 Jan 2024</strong>
                                    <div class="text-muted small">10:00 AM - 11:30 AM</div>
                                 </td>
                                 <td><span class="text-muted small">Not conducted</span></td>
                                 <td><span class="badge bg-warning">Scheduled</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(2, 'Deep Learning Fundamentals')"><i class="fas fa-trash me-1"></i> Delete</a></li>
                                       </ul>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td><strong>Advanced Neural Architectures</strong></td>
                                 <td>CS-Lab-01</td>
                                 <td>
                                    <strong>20 Jan 2024</strong>
                                    <div class="text-muted small">10:00 AM - 11:30 AM</div>
                                 </td>
                                 <td><span class="text-muted small">Not conducted</span></td>
                                 <td><span class="badge bg-warning">Scheduled</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(3, 'Advanced Neural Architectures')"><i class="fas fa-trash me-1"></i> Delete</a></li>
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
            <!-- Course 2: Data Science Basics -->
            <div class="course-section mb-4">
               <div class="card">
                  <div class="card-header">
                     <h5 class="card-title mb-0">
                        <i class="fas fa-database me-2"></i>Data Science Basics
                        <small class="ms-2 opacity-75">
                        Computer Science • 3rd Semester • BS Program • Batch 2022
                        </small>
                        <span class="badge bg-light text-info ms-2">2 lectures</span>
                     </h5>
                  </div>
                  <div class="card-body p-0">
                     <div class="table-responsive active-projects">
                        <table class="table mb-0">
                           <thead>
                              <tr>
                                 <th>Lecture Title</th>
                                 <th>Room</th>
                                 <th>Date & Time</th>
                                 <th>Conducted Date</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><strong>Database Design Principles</strong></td>
                                 <td>Room-205</td>
                                 <td>
                                    <strong>16 Jan 2024</strong>
                                    <div class="text-muted small">02:00 PM - 03:30 PM</div>
                                 </td>
                                 <td><span class="text-muted small">Not conducted</span></td>
                                 <td><span class="badge bg-warning">Scheduled</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(4, 'Database Design Principles')"><i class="fas fa-trash me-1"></i> Delete</a></li>
                                       </ul>
                                    </div>
                                 </td>
                              </tr>
                              <tr>
                                 <td><strong>SQL Query Optimization</strong></td>
                                 <td>Room-205</td>
                                 <td>
                                    <strong>18 Jan 2024</strong>
                                    <div class="text-muted small">02:00 PM - 03:30 PM</div>
                                 </td>
                                 <td><span class="text-muted small">Not conducted</span></td>
                                 <td><span class="badge bg-warning">Scheduled</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(5, 'SQL Query Optimization')"><i class="fas fa-trash me-1"></i> Delete</a></li>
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
            <!-- Course 3: AI Mastery -->
            <div class="course-section mb-4">
               <div class="card">
                  <div class="card-header">
                     <h5 class="card-title mb-0">
                        <i class="fas fa-robot me-2"></i>AI Mastery
                        <small class="ms-2 opacity-75">Software Engineering • 7th Semester • BS Program • Batch 2021</small>
                        <span class="badge bg-light text-success ms-2">1 lecture</span>
                     </h5>
                  </div>
                  <div class="card-body p-0">
                     <div class="table-responsive active-projects">
                        <table class="table  mb-0">
                           <thead>
                              <tr>
                                 <th>Lecture Title</th>
                                 <th>Room</th>
                                 <th>Date & Time</th>
                                 <th>Conducted Date</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><strong>Machine Learning Algorithms</strong></td>
                                 <td>SE-301</td>
                                 <td>
                                    <strong>19 Jan 2024</strong>
                                    <div class="text-muted small">09:00 AM - 10:30 AM</div>
                                 </td>
                                 <td><span class="text-muted small">Not conducted</span></td>
                                 <td><span class="badge bg-warning">Scheduled</span></td>
                                 <td>
                                    <div class="dropdown">
                                       <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                          <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          </svg>
                                       </div>
                                       <ul class="dropdown-menu">
                                          <li><a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas"><i class="fas fa-edit me-1"></i> Edit</a></li>
                                          <li><a class="dropdown-item" href="#"><i class="fas fa-download me-1"></i> Download PPT</a></li>
                                          <li><a class="dropdown-item text-danger" href="#" onclick="deleteLecture(6, 'Machine Learning Algorithms')"><i class="fas fa-trash me-1"></i> Delete</a></li>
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
         <div class="col-xl-12 active-p" id="tableContent" style="display: none;">
            <div class="tab-content" id="pills-tabContent">
               <!-- Table View -->
               <div class="tab-pane fade show active" id="pills-colm" role="tabpanel" aria-labelledby="pills-colm-tab">
                  <div class="card">
                     <div class="card-body px-0">
                        <div class="table-responsive active-projects user-tbl dt-filter">
                           <table id="lecture-tbl" class="table shorting">
                              <thead>
                                 <tr>
                                    <th style="width: 50px;">
                                       <input type="checkbox" class="form-check-input">
                                    </th>
                                    <th>Lecture Title</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Department</th>
                                    <th>Room</th>
                                    <th>Date & Time</th>
                                    <th>Conducted Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>
                                       <input type="checkbox" class="form-check-input">
                                    </td>
                                    <td>
                                       <strong>Introduction to Neural Networks</strong>
                                    </td>
                                    <td>
                                       <span class="department-badge">Advanced AI & ML</span>
                                    </td>
                                    <td>6th</td>
                                    <td>Computer Science</td>
                                    <td>CS-Lab-01</td>
                                    <td>
                                       <strong>15 Jan 2024</strong>
                                       <div class="text-muted small">10:00 AM - 11:30 AM</div>
                                    </td>
                                    <td>
                                       <span class="text-success small">15 Jan 2024</span>
                                    </td>
                                    <td>
                                       <span class="badge bg-success">Completed</span>
                                    </td>
                                    <td>
                                       <div class="dropdown">
                                          <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="false">
                                             <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                             </svg>
                                          </div>
                                          <div class="dropdown-menu dropdown-menu-end" style="">
                                             <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas">Edit</a>
                                             <a class="dropdown-item" href="#">Download PPT</a>
                                             <a class="dropdown-item" href="#"
                                                onclick="deleteLecture(1, 'Introduction to Neural Networks')">Delete</a>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>
                                       <input type="checkbox" class="form-check-input">
                                    </td>
                                    <td>
                                       <strong>Database Design Principles</strong>
                                    </td>
                                    <td>
                                       <span class="semester-badge">Data Science Basics</span>
                                    </td>
                                    <td>3rd</td>
                                    <td>Computer Science</td>
                                    <td>Room-205</td>
                                    <td>
                                       <strong>16 Jan 2024</strong>
                                       <div class="text-muted small">02:00 PM - 03:30 PM</div>
                                    </td>
                                    <td>
                                       <span class="text-muted small">Not conducted</span>
                                    </td>
                                    <td>
                                       <span class="badge bg-warning">Scheduled</span>
                                    </td>
                                    <td>
                                       <div class="dropdown">
                                          <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="false">
                                             <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                             </svg>
                                          </div>
                                          <div class="dropdown-menu dropdown-menu-end" style="">
                                             <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editLectureOffcanvas">Edit</a>
                                             <a class="dropdown-item" href="#">Download PPT</a>
                                             <a class="dropdown-item" href="#"
                                                onclick="deleteLecture(2, 'Database Design Principles')">Delete</a>
                                          </div>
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
</div>
<!-- Add Lecture Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addLectureOffcanvas" aria-labelledby="addLectureOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addLectureOffcanvasLabel">Add New Lecture</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="addLectureForm">
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="lectureTitle" class="form-label">Lecture Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="lectureTitle" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="courseSelect" class="form-label">Course <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="courseSelect" required>
                     <option value="">Select Course</option>
                     <option value="Advanced AI & ML">Advanced AI & ML</option>
                     <option value="Data Science Basics">Data Science Basics</option>
                     <option value="AI Mastery">AI Mastery</option>
                     <option value="AI for Decision Making">AI for Decision Making</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="program" class="form-label">Program</label>
                  <select class="default-select form-control" id="program" name="program" required>
                     <option value="BS">BS</option>
                     <option value="MS">MS</option>
                     <option value="PhD">PhD</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="departmentSelect" class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="departmentSelect" required>
                     <option value="">Select Department</option>
                     <option value="Computer Science">Computer Science</option>
                     <option value="Software Engineering">Software Engineering</option>
                     <option value="Information Technology">Information Technology</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="semesterSelect" class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="semesterSelect" required>
                     <option value="">Select Semester</option>
                     <option value="1st">1st Semester</option>
                     <option value="2nd">2nd Semester</option>
                     <option value="3rd">3rd Semester</option>
                     <option value="4th">4th Semester</option>
                     <option value="5th">5th Semester</option>
                     <option value="6th">6th Semester</option>
                     <option value="7th">7th Semester</option>
                     <option value="8th">8th Semester</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="batch" class="form-label">Batch</label>
                  <select class="default-select form-control" id="batch" name="batch" required>
                     <option value="2020">2020</option>
                     <option value="2021">2021</option>
                     <option value="2022">2022</option>
                     <option value="2023">2023</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <!-- Added room and date/time fields -->
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="roomInput" class="form-label">Room</label>
                  <input type="text" class="form-control" id="roomInput" placeholder="Enter room number">
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="lectureDateTime" class="form-label">Date & Time <span class="text-danger">*</span></label>
                  <input type="datetime-local" class="form-control" id="lectureDateTime" required>
               </div>
            </div>
         </div>
         <div class="row">
            <!-- Added conducted date field -->
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="conductedDate" class="form-label">Conducted Date</label>
                  <input type="date" class="form-control" id="conductedDate">
                  <small class="text-muted">Leave empty if not yet conducted</small>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="statusSelect" class="form-label">Status</label>
                  <select class="form-select" id="statusSelect">
                     <option value="Scheduled">Scheduled</option>
                     <option value="Completed">Completed</option>
                     <option value="Cancelled">Cancelled</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="mb-3">
            <label for="lectureDescription" class="form-label">Description</label>
            <textarea class="form-control" id="lectureDescription" rows="3"></textarea>
         </div>
         <div class="mb-3">
            <label for="lectureMaterials" class="form-label">Upload Materials</label>
            <input type="file" class="form-control" id="lectureMaterials" multiple accept=".pdf,.ppt,.pptx,.doc,.docx">
            <small class="text-muted">Supported formats: PDF, PPT, PPTX, DOC, DOCX</small>
         </div>
         <div class="offcanvas-footer d-flex justify-content-end">
            <button type="button" class="btn btn-success me-1" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="button" class="btn btn-primary ms-1" onclick="saveLecture()">Add Lecture</button>
         </div>
      </form>
   </div>
</div>
<!-- End Add Lecture Off-canvas -->
<!-- Edit Lecture Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editLectureOffcanvas" aria-labelledby="editLectureOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editLectureOffcanvasLabel">Edit Lecture</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editLectureForm">
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editLectureTitle" class="form-label">Lecture Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editLectureTitle" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editCourseSelect" class="form-label">Course <span class="text-danger">*</span></label>
                  <select class=" default-select form-control" id="editCourseSelect" required>
                     <option value="">Select Course</option>
                     <option value="Advanced AI & ML">Advanced AI & ML</option>
                     <option value="Data Science Basics">Data Science Basics</option>
                     <option value="AI Mastery">AI Mastery</option>
                     <option value="AI for Decision Making">AI for Decision Making</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="program" class="form-label">Program</label>
                  <select class="default-select form-control" id="program" name="program" required>
                     <option value="BS">BS</option>
                     <option value="MS">MS</option>
                     <option value="PhD">PhD</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editDepartmentSelect" class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="editDepartmentSelect" required>
                     <option value="">Select Department</option>
                     <option value="Computer Science">Computer Science</option>
                     <option value="Software Engineering">Software Engineering</option>
                     <option value="Information Technology">Information Technology</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editSemesterSelect" class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="editSemesterSelect" required>
                     <option value="">Select Semester</option>
                     <option value="1st">1st Semester</option>
                     <option value="2nd">2nd Semester</option>
                     <option value="3rd">3rd Semester</option>
                     <option value="4th">4th Semester</option>
                     <option value="5th">5th Semester</option>
                     <option value="6th">6th Semester</option>
                     <option value="7th">7th Semester</option>
                     <option value="8th">8th Semester</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="batch" class="form-label">Batch</label>
                  <select class="default-select form-control" id="batch" name="batch" required>
                     <option value="2020">2020</option>
                     <option value="2021">2021</option>
                     <option value="2022">2022</option>
                     <option value="2023">2023</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <!-- Added room and date/time fields -->
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editRoomInput" class="form-label">Room</label>
                  <input type="text" class="form-control" id="editRoomInput" placeholder="Enter room number">
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editLectureDateTime" class="form-label">Date & Time <span class="text-danger">*</span></label>
                  <input type="datetime-local" class="form-control" id="editLectureDateTime" required>
               </div>
            </div>
         </div>
         <div class="row">
            <!-- Added conducted date field -->
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editConductedDate" class="form-label">Conducted Date</label>
                  <input type="date" class="form-control" id="editConductedDate">
                  <small class="text-muted">Leave empty if not yet conducted</small>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editStatusSelect" class="form-label">Status</label>
                  <select class="form-select" id="editStatusSelect">
                     <option value="Scheduled">Scheduled</option>
                     <option value="Completed">Completed</option>
                     <option value="Cancelled">Cancelled</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="mb-3">
            <label for="editLectureDescription" class="form-label">Description</label>
            <textarea class="form-control" id="editLectureDescription" rows="3"></textarea>
         </div>
         <div class="mb-3">
            <label for="editLectureMaterials" class="form-label">Upload Materials</label>
            <input type="file" class="form-control" id="editLectureMaterials" multiple accept=".pdf,.ppt,.pptx,.doc,.docx">
            <small class="text-muted">Supported formats: PDF, PPT, PPTX, DOC, DOCX</small>
         </div>
         <div class="offcanvas-footer d-flex justify-content-end">
            <button type="button" class="btn btn-success me-1" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="button" class="btn btn-primary ms-1" onclick="updateLecture()">Update Lecture</button>
         </div>
      </form>
   </div>
</div>
<!-- End Edit Student Off-canvas -->
@endsection
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   // Function to handle delete lecture with SweetAlert
   function deleteLecture(lectureId, lectureName) {
       Swal.fire({
           title: 'Are you sure?',
           text: `You want to delete ${lectureName}? This action cannot be undone!`,
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#d33',
           cancelButtonColor: '#3085d6',
           confirmButtonText: 'Yes, delete it!',
           cancelButtonText: 'Cancel'
       }).then((result) => {
           if (result.isConfirmed) {
               Swal.fire({
                   title: 'Deleted!',
                   text: `${lectureName} has been deleted successfully.`,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               }).then(() => {
                   location.reload();
               });
           }
       });
   }

   // Handle add form submission
   document.getElementById('addLectureForm').addEventListener('submit', function(e) {
       e.preventDefault();

       Swal.fire({
           title: 'Success!',
           text: 'Lecture has been added successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       }).then(() => {
           var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addLectureOffcanvas'));
           offcanvas.hide();
           location.reload();
       });
   });

   function applyFilters() {
       const departmentFilter = document.getElementById('departmentFilter').value;
       const semesterFilter = document.getElementById('semesterFilter').value;
       const statusFilter = document.getElementById('statusFilter').value;

       // Filter course sections
       const courseSections = document.querySelectorAll('.course-section');
       courseSections.forEach(section => {
           const courseHeader = section.querySelector('.card-header h5');
           const courseText = courseHeader.textContent;
           const tableRows = section.querySelectorAll('tbody tr');
           let hasVisibleLectures = false;

           // Check if course matches department/semester filters
           let showCourse = true;
           if (departmentFilter && !courseText.includes(departmentFilter)) showCourse = false;
           if (semesterFilter && !courseText.includes(semesterFilter)) showCourse = false;

           if (showCourse) {
               // Filter individual lectures within the course
               tableRows.forEach(row => {
                   const statusCell = row.querySelector('.badge');
                   const status = statusCell ? statusCell.textContent.trim() : '';

                   let showRow = true;
                   if (statusFilter && status !== statusFilter) showRow = false;

                   row.style.display = showRow ? '' : 'none';
                   if (showRow) hasVisibleLectures = true;
               });
           }

           section.style.display = (showCourse && hasVisibleLectures) ? '' : 'none';
       });
   }

   // Add event listeners for filters
   document.getElementById('departmentFilter').addEventListener('change', applyFilters);
   document.getElementById('semesterFilter').addEventListener('change', applyFilters);
   document.getElementById('statusFilter').addEventListener('change', applyFilters);

   document.querySelectorAll('.course-header').forEach(header => {
       header.addEventListener('click', function() {
           const icon = this.querySelector('i');
           const isExpanded = this.getAttribute('aria-expanded') === 'true';

           if (isExpanded) {
               icon.classList.remove('fa-minus-circle');
               icon.classList.add('fa-plus-circle');
           } else {
               icon.classList.remove('fa-plus-circle');
               icon.classList.add('fa-minus-circle');
           }
       });
   });

</script>

<script>
   flatpickr("#lectureDateRange", {
       mode: "range",
       dateFormat: "Y-m-d",
       allowInput: true
   });
</script>
