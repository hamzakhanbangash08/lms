@extends('frontend.layouts.main_master')
@section('content')
<style>
   .create-course{
   font-size: 13px !important;
   color: var(--primary);
   font-weight: 400;
   padding: 6px 12px;
   border-radius: 0.25rem;
   background: var(--rgba-primary-1);
   border:none;
   cursor: pointer;
   }
   .create-course:hover{
   background-color: #452b90;
   color:#fff;
   }
</style>

<div class="content-body">
   <div class="container-fluid">
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="heading mb-0">My Courses</h4>
            <div>
               <button class="btn btn-secondary me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addCourse-offcanvas" aria-controls="addCourseOffcanvas">
               <i class="fas fa-plus me-1"></i> Create Course
               </button>
               <!-- 🆕 Bulk Upload Button -->
               <button
                  class="btn btn-success btn-sm"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#bulkUploadModal"
                  >
               <i class="fas fa-upload me-1"></i> Bulk Upload
               </button>
            </div>
         </div>
         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- program -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tags me-1"></i> program</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All program</option>
                        <option>Bachelor</option>
                        <option>Bachelor</option>
                        <option>DAE</option>
                        <option>Technical Skill Course</option>
                     </select>
                  </div>
                  <!-- batch -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Batch</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Batch</option>
                        <option>2021–2025</option>
                        <option>2024–2026</option>
                        <option>2023–2027</option>
                        <option>2021–2025</option>
                        <option>2024–2026</option>
                        <option>2021–2025</option>
                     </select>
                  </div>
                  <!-- Department Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        <option>Computer Science</option>
                        <option>Software Engineering</option>
                        <option>Information Technology</option>
                     </select>
                  </div>
                  <!-- Semester Filter -->
                  <div class="col-md-4">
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
                  <div class="col-md-4">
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
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option>Active</option>
                        <option>In active</option>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body">
                  <div class="row task">
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-primary count">68</h2>
                              <span>Total </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-sven">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-purple count">7</h2>
                              <span>Undergraduate </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-odd">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-warning count">13</h2>
                              <span>Postgraduate </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-eleven">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-danger count">11</h2>
                              <span>Online </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-success count">21</h2>
                              <span>Completed </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-even">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-danger count">16</h2>
                              <span>Ongoing </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body p-0">
                  <div class="table-responsive active-projects task-table dt-filter">
                     <div class="tbl-caption  ">
                     </div>
                     <table id="empoloyeestbl2" class="table">
                        <thead>
                           <tr>
                              <th>
                                 <input type="checkbox" class="form-check-input" id="checkAll" required="">
                              </th>
                              <!-- <th>ID</th> -->
                              <th>Name</th>
                              <th>Cd Hours</th>
                              <th>Minimum Contact Hours (MCH)</th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Semester</th>
                              <!-- <th>Start Date</th>
                                 <th>End Date</th> -->
                              <th>instructors </th>
                              <th>Status</th>
                              <th>action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox15" required="">
                                    <label class="form-check-label" for="customCheckBox15"></label>
                                 </div>
                              </td>
                              <!-- <td><span>05</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/figma.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Introduction to Information</h6>
                                          <span class="text-primary">INV-1000</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <!-- MCH = 3 × 15 -->
                              <td>CS</td>
                              <td>BS</td>
                              <td>2021–2025</td>
                              <td>6th</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic1.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td>
                                 <span class="badge badge-primary light border-0"> Active <i class="fa fa-check-circle me-1"></i></span>
                              </td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <!-- <a class="dropdown-item" href="view-manage-courses.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" role="button"
                                          data-bs-toggle="offcanvas"
                                          data-bs-target="#editCourse-offcanvas"
                                          onclick="editCourse(1)"
                                          >Edit</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(1)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox12" required="">
                                    <label class="form-check-label" for="customCheckBox12"></label>
                                 </div>
                              </td>
                              <!-- <td><span>12</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Programming Fundamentals </h6>
                                          <span class="text-primary">INV-3456</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <td>SE</td>
                              <td>MS</td>
                              <td>2024–2026</td>
                              <td>5th</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td>
                                 <span class="badge badge-primary light border-0"> Active <i class="fa fa-check-circle me-1"></i></span>
                              </td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <!-- <a class="dropdown-item" href="view-manage-courses.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" role="button" data-bs-toggle="offcanvas" data-bs-target="#editCourse-offcanvas">Edit</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(2)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox12" required="">
                                    <label class="form-check-label" for="customCheckBox12"></label>
                                 </div>
                              </td>
                              <!-- <td><span>12</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Poetry </h6>
                                          <span class="text-primary">CS1004</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <td>Urdu</td>
                              <td>PHD</td>
                              <td>2023–2027</td>
                              <td>4th</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td><span class="badge badge-primary light border-0"> Active <i class="fa fa-check-circle me-1"></i></span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <!-- <a class="dropdown-item" href="view-manage-courses.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" role="button" data-bs-toggle="offcanvas" data-bs-target="#editCourse-offcanvas">Edit</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(3)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <!-- start -->
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox13" required="">
                                    <label class="form-check-label" for="customCheckBox13"></label>
                                 </div>
                              </td>
                              <!-- <td><span>03</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Grammer</h6>
                                          <span class="text-primary">ENG-1000</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <td>English</td>
                              <td>BS</td>
                              <td>2021–2025</td>
                              <td>3rd</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td>
                                 <span class="badge badge-primary light border-0"> Active <i class="fa fa-check-circle me-1"></i></span>
                              </td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <!-- <a class="dropdown-item" href="view-manage-courses.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" role="button" data-bs-toggle="offcanvas" data-bs-target="#editCourse-offcanvas">Edit</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(4)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox14" required="">
                                    <label class="form-check-label" for="customCheckBox14"></label>
                                 </div>
                              </td>
                              <!-- <td><span>04</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Linear Algebra  </h6>
                                          <span class="text-primary">INV-100023456</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <td>Math</td>
                              <td>MS</td>
                              <td>2024–2026</td>
                              <td>2nd</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td>
                                 <span class="badge badge-primary light border-0"> Active <i class="fa fa-check-circle me-1"></i></span>
                              </td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <a class="dropdown-item" href="javascript:void(0);" role="button" data-bs-toggle="offcanvas" data-bs-target="#editCourse-offcanvas">Edit</a>
                                       <a class="dropdown-item" href="#">View</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(5)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox15" required="">
                                    <label class="form-check-label" for="customCheckBox15"></label>
                                 </div>
                              </td>
                              <!-- <td><span>05</span></td> -->
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Marketing</h6>
                                          <span class="text-primary">BBA-123</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>45</td>
                              <td>BBA</td>
                              <td>BS</td>
                              <td>2021–2025</td>
                              <td>1st</td>
                              <!-- <td><span>06 Feb 2023</span></td>
                                 <td>
                                 	<span>19 Feb 2023</span>
                                 </td> -->
                              <td>
                                 <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic555.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic1.jpg" class="avatar avatar-md rounded-circle" alt="">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div>
                              </td>
                              <td>
                                 <span class="badge badge-warning light border-0"> Pending <i class="fas fa-clock me-1"></i></span>
                              </td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <!-- <a class="dropdown-item" href="view-manage-courses.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" role="button" data-bs-toggle="offcanvas" data-bs-target="#editCourse-offcanvas">Edit</a>
                                       <!-- <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(6)">Edit</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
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
<!--**********************************
   Content body end
   ***********************************-->
<div class="offcanvas offcanvas-end " tabindex="-1" id="addCourse-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="#gridSystemModal">Add Course</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form>
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label for="courseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="courseName" placeholder="Enter course name">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="courseCode" class="form-label">Course Code <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="courseCode" placeholder="e.g. INV-1000">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="creditHours" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="creditHours" placeholder="e.g. 2">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="mch" class="form-label">Minimum Contact Hours (MCH) <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="mch" placeholder="e.g. 30">
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="program">
                     <option value="">Please select</option>
                     <option>Bachelor</option>
                     <option>MS</option>
                     <option>DAE</option>
                     <option>Skill / Technical Course</option>
                     <option>PhD</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="department">
                     <option value="">Please select</option>
                     <option>CS</option>
                     <option>SE</option>
                     <option>Urdu</option>
                     <option>English</option>
                     <option>Math</option>
                     <option>BBA</option>
                  </select>
               </div>


               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="semester">
                     <option value="">Please select</option>
                     <option>1st</option>
                     <option>2nd</option>
                     <option>3rd</option>
                     <option>4th</option>
                     <option>5th</option>
                     <option>6th</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="program">
                     <option value="">Please select </option>
                     <option>2021–2025</option>
                     <option>2024–2026</option>
                     <option>2023–2027</option>
                     <option>2021–2025</option>
                     <option>2024–2026</option>
                  </select>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Instructors <span class="text-danger">*</span></label>
                  <select multiple class="default-select form-control" id="instructors">
                     <option>Instructor 1</option>
                     <option>Instructor 2</option>
                     <option>Instructor 3</option>
                     <option>Instructor 4</option>
                  </select>
                  <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" id="courseDescription" placeholder="Enter course details"></textarea>
               </div>
               <div class="col-12">
                  <div class="d-flex align-items-center mb-2">
                     <input type="checkbox" id="optionalCourse" class="form-check-input me-2">
                     <label for="optionalCourse" class="mb-0">Optional Course</label>
                  </div>
               </div>
               <!-- Radio buttons container (initially hidden) -->
               <div id="courseRadios" class="col-12 mt-2" style="display: none;">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="courseOption" id="fscPreMedical">
                           <label class="form-check-label" for="fscPreMedical">FSC - Pre Medical</label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="courseOption" id="fscPreEngineering">
                           <label class="form-check-label" for="fscPreEngineering">FSC - Pre Engineering</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="courseOption" id="ics">
                           <label class="form-check-label" for="ics">ICS</label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="courseOption" id="icom">
                           <label class="form-check-label" for="icom">I-Com</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success me-1">Cancel</button>
               <button class="btn btn-primary ms-1">Add Course</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="offcanvas offcanvas-end " tabindex="-1" id="editCourse-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editCourseLabel">Edit Course</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editCourseForm">
            <input type="hidden" id="courseId">
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label for="editCourseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editCourseName">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editCourseCode" class="form-label">Course Code <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editCourseCode">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editCreditHours" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editCreditHours">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editMCH" class="form-label">Minimum Contact Hours (MCH) <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="editMCH" placeholder="e.g. 45">
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="program">
                     <option value="">Please select</option>
                     <option>Bachelor</option>
                     <option>MS</option>
                     <option>DAE</option>
                     <option>Skill / Technical Course</option>
                     <option>PhD</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-control" id="editDepartment">
                     <option value="">Please select</option>
                     <option>CS</option>
                     <option>SE</option>
                     <option>Urdu</option>
                     <option>English</option>
                     <option>Math</option>
                     <option>BBA</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="form-control" id="editSemester">
                     <option value="">Please select</option>
                     <option>1st</option>
                     <option>2nd</option>
                     <option>3rd</option>
                     <option>4th</option>
                     <option>5th</option>
                     <option>6th</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="program">
                     <option value="">Please select</option>
                     <option>2021–2025</option>
                     <option>2024–2026</option>
                     <option>2023–2027</option>
                     <option>2021–2025</option>
                     <option>2024–2026</option>
                  </select>
               </div>

               <div class="col-xl-12 mb-3">
                  <label class="form-label">Instructors</label>
                  <select id="editInstructors" multiple>
                     <option value="instructor1">Instructor 1</option>
                     <option value="instructor2">Instructor 2</option>
                     <option value="instructor3">Instructor 3</option>
                  </select>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" id="editCourseDescription"></textarea>
               </div>
               <!-- Example Edit Course form -->
               <div class="col-12">
               <div class="d-flex align-items-center mb-2">
                  <input type="checkbox" id="editOptionalCourse" class="form-check-input me-2">
                  <label for="editOptionalCourse" class="mb-0">Optional Course</label>
               </div>
               </div>

               <!-- Courses container (initially hidden) -->
               <div id="editCourseRadios" class="col-12 mt-2" style="display: none;">
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editFscPreMedical">
                     <label class="form-check-label" for="editFscPreMedical" contenteditable="true">FSC - Pre Medical</label>
                     </div>
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editFscPreEngineering">
                     <label class="form-check-label" for="editFscPreEngineering" contenteditable="true">FSC - Pre Engineering</label>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editIcs">
                     <label class="form-check-label" for="editIcs" contenteditable="true">ICS</label>
                     </div>
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editIcom">
                     <label class="form-check-label" for="editIcom" contenteditable="true">I-Com</label>
                     </div>
                  </div>
               </div>
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success ms-1">Cancel</button>
               <button type="submit" form="editCourseForm" class="btn btn-primary me-1">Update Course</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-center">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel1">Invite Employee</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-xl-12">
                  <label class="form-label">Email ID<span class="text-danger">*</span></label>
                  <input type="email" class="form-control" placeholder="hello@gmail.com">
                  <label class="form-label mt-3">Employment date<span class="text-danger">*</span></label>
                  <input class="form-control" type="date">
                  <div class="row">
                     <div class="col-xl-6">
                        <label class="form-label mt-3">First Name<span class="text-danger">*</span></label>
                        <div class="input-group">
                           <input type="text" class="form-control" placeholder="Name">
                        </div>
                     </div>
                     <div class="col-xl-6">
                        <label class="form-label mt-3">Last Name<span class="text-danger">*</span></label>
                        <div class="input-group">
                           <input type="text" class="form-control" placeholder="Surname">
                        </div>
                     </div>
                  </div>
                  <div class="mt-3 invite">
                     <label class="form-label">Send invitation email<span class="text-danger">*</span></label>
                     <input type="email" class="form-control " placeholder="+ invite">
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save changes</button>
         </div>
      </div>
   </div>
</div>
<!-- bulk upload modal -->
<!-- 🧾 Bulk Upload Modal -->
<div
   class="modal fade"
   id="bulkUploadModal"
   tabindex="-1"
   aria-labelledby="bulkUploadModalLabel"
   aria-hidden="true"
   >
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="bulkUploadModalLabel">
               <i class="fas fa-upload me-2"></i> Bulk Upload Courses
            </h5>
            <button
               type="button"
               class="btn-close"
               data-bs-dismiss="modal"
               aria-label="Close"
               ></button>
         </div>
         <div class="modal-body">
            <form id="bulkUploadForm" enctype="multipart/form-data">
               <div class="mb-3">
                  <label for="bulkFile" class="form-label">Upload CSV File</label>
                  <input
                     class="form-control"
                     type="file"
                     id="bulkFile"
                     name="bulkFile"
                     accept=".csv"
                     required
                     />
                  <small class="text-muted">
                  Only CSV files are allowed. <br />Example headers:
                  <code>Course_name,Department,Instructor,Program</code>
                  </small>
               </div>
               <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-success">
                  <i class="fas fa-cloud-upload-alt me-1"></i> Upload
                  </button>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
<!-- end bulk upload -->
<!--**********************************
   Footer start
   ***********************************-->
@endsection
<script>
   const courses = {
      1: {
          id: 1,
          name: "CS101 - Introduction to Computer Science",
          code: "CS101",
          creditHours: "3",
          department: "CS",
          semester: "1st",
          // start_date: "2025-09-01",
          // end_date: "2026-01-15",
          instructors: ["Instructor 1", "Instructor 3"],
          // status: "Active",
          description: "Basic introduction to computer science."
      }
   };

   function editCourse(id) {
   	const course = courses[id];
   	if (!course) return;

   	document.getElementById("courseId").value = course.id;
   	document.getElementById("editCourseName").value = course.name;
   	document.getElementById("editCourseCode").value = course.code;
   	document.getElementById("editCreditHours").value = course.creditHours;
   	document.getElementById("editDepartment").value = course.department;
   	document.getElementById("editSemester").value = course.semester;
   	document.getElementById("editStartDate").value = course.start_date;
   	document.getElementById("editEndDate").value = course.end_date;
   	// document.getElementById("editStatus").value = course.status;
   	document.getElementById("editCourseDescription").value = course.description;


   	// Multi-select instructors
   	const instructorsSelect = document.getElementById("editInstructors");
   	[...instructorsSelect.options].forEach(option => {
   		option.selected = course.instructors.includes(option.text);
   	});
   }

</script>

<script>
   $(document).ready(function() {

     var counters = $(".count");
     var countersQuantity = counters.length;
     var counter = [];

     for (i = 0; i < countersQuantity; i++) {
   	counter[i] = parseInt(counters[i].innerHTML);
     }

     var count = function(start, value, id) {
   	var localStart = start;
   	setInterval(function() {
   	  if (localStart < value) {
   		localStart++;
   		counters[id].innerHTML = localStart;
   	  }
   	}, 500);
     }

     for (j = 0; j < countersQuantity; j++) {
   	count(0, counter[j], j);
     }


   });



</script>


<!-- <script>
  const checkbox = document.getElementById('optionalCourse');
  const radioContainer = document.getElementById('courseRadios');

  checkbox.addEventListener('change', function() {
    if (this.checked) {
      radioContainer.style.display = 'block';
    } else {
      radioContainer.style.display = 'none';

      const radios = radioContainer.querySelectorAll('input[type="radio"]');
      radios.forEach(r => r.checked = false);
    }
  });
</script> -->

<script>
  // Generic function to toggle course container
  function toggleCourseContainer(checkboxId, containerId) {
    const checkbox = document.getElementById(checkboxId);
    const container = document.getElementById(containerId);

    checkbox.addEventListener('change', function() {
      if (this.checked) {
        container.style.display = 'block';
      } else {
        container.style.display = 'none';
        // Uncheck all checkboxes inside container
        const checkboxes = container.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(c => c.checked = false);
      }
    });
  }

  // Call for Add Course
  toggleCourseContainer('optionalCourse', 'courseRadios');

  // Call for Edit Course
  toggleCourseContainer('editOptionalCourse', 'editCourseRadios');
</script>
