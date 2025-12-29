<?php include "../include/head.php";?>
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
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
<div class="content-body">
   <div class="container-fluid">
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="heading mb-0">My Courses</h4>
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
                  <!-- Status Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1">
                     <i class="fas fa-tasks me-1"></i> Status
                     </label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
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
                              <th>Name</th>
                              <th>Cd Hours</th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Semester</th>
                              <th>Status</th>
                              <th>Action</th>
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
                              <td>CS</td>
                              <td>Bachelor</td>
                              <td>2019-2023</td>
                              <td>6th</td>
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
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Programming Fundamentals</h6>
                                          <span class="text-primary">INV-3456</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>SE</td>
                              <td>Bachelor</td>
                              <td>2020-2024</td>
                              <td>5th</td>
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
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Poetry</h6>
                                          <span class="text-primary">CS1004</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>Urdu</td>
                              <td>MS</td>
                              <td>2023-2025</td>
                              <td>4th</td>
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
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox13" required="">
                                    <label class="form-check-label" for="customCheckBox13"></label>
                                 </div>
                              </td>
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
                              <td>English</td>
                              <td>Bachelor</td>
                              <td>2017-2021</td>
                              <td>3rd</td>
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
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                       </div>
                                       <div>
                                          <h6>Linear Algebra</h6>
                                          <span class="text-primary">INV-100023456</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>Math</td>
                              <td>BS Math</td>
                              <td>2021</td>
                              <td>2nd</td>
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
                              <td>BBA</td>
                              <td>BBA</td>
                              <td>2022</td>
                              <td>1st</td>
                              <td><span class="badge badge-warning light border-0"> Pending <i class="fas fa-clock me-1"></i></span></td>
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
         <!-- <div>
            <label>Profile Picture</label>
            <div class="dz-default dlab-message upload-img mb-3"> 
               <form action="#" class="dropzone">
                  <svg width="41" height="40" viewbox="0 0 41 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                     <path d="M27.1666 26.6667L20.4999 20L13.8333 26.6667" stroke="#DADADA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M20.5 20V35" stroke="#DADADA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M34.4833 30.6501C36.1088 29.7638 37.393 28.3615 38.1331 26.6644C38.8731 24.9673 39.027 23.0721 38.5703 21.2779C38.1136 19.4836 37.0724 17.8926 35.6111 16.7558C34.1497 15.619 32.3514 15.0013 30.4999 15.0001H28.3999C27.8955 13.0488 26.9552 11.2373 25.6498 9.70171C24.3445 8.16614 22.708 6.94647 20.8634 6.1344C19.0189 5.32233 17.0142 4.93899 15.0001 5.01319C12.9861 5.0874 11.015 5.61722 9.23523 6.56283C7.45541 7.50844 5.91312 8.84523 4.7243 10.4727C3.53549 12.1002 2.73108 13.9759 2.37157 15.959C2.01205 17.9421 2.10678 19.9809 2.64862 21.9222C3.19047 23.8634 4.16534 25.6565 5.49994 27.1667" stroke="#DADADA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                     <path d="M27.1666 26.6667L20.4999 20L13.8333 26.6667" stroke="#DADADA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <div class="fallback">
                     <input name="file" type="file" multiple="">
                     
                  </div>
               </form>
            </div>   
            </div> -->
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
               <!-- <div class="col-xl-6 mb-3">
                  <label for="startDate" class="form-label">Start Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="startDate">
                  </div>
                  
                  <div class="col-xl-6 mb-3">
                  <label for="endDate" class="form-label">End Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="endDate">
                  </div> -->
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
               <!-- <div class="col-xl-6 mb-3">
                  <label class="form-label">Status <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="status">
                     <option value="">Please select</option>
                     <option>Active</option>
                     <option>Pending</option>
                     <option>Inactive</option>
                  </select>
                  </div> -->
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" id="courseDescription" placeholder="Enter course details"></textarea>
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
               <!-- <div class="col-xl-6 mb-3">
                  <label for="editStartDate" class="form-label">Start Date</label>
                  <input type="date" class="form-control" id="editStartDate">
                  </div>
                  
                  <div class="col-xl-6 mb-3">
                  <label for="editEndDate" class="form-label">End Date</label>
                  <input type="date" class="form-control" id="editEndDate">
                  </div> -->
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Instructors</label>
                  <select id="editInstructors" multiple>
                     <option value="instructor1">Instructor 1</option>
                     <option value="instructor2">Instructor 2</option>
                     <option value="instructor3">Instructor 3</option>
                  </select>
               </div>
               <!-- <div class="col-xl-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="editStatus">
                     <option value="">Please select</option>
                     <option>Active</option>
                     <option>Pending</option>
                     <option>Inactive</option>
                  </select>
                  </div> -->
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" id="editCourseDescription"></textarea>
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
<!-- new off nav  -->
<!-- Add Course Off-canvas -->
<!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="addCourseOffcanvas" aria-labelledby="addCourseOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addCourseOffcanvasLabel">Add New Faculty Member</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      Step Navigation
      <div class="step-nav mb-4">
         <div class="d-flex justify-content-between align-items-center position-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>
            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Education</div>
            </div>
            <div class="step-item" data-step="3">
               <div class="step-number">3</div>
               <div class="step-title">Address</div>
            </div>
            <div class="step-item" data-step="4">
               <div class="step-number">4</div>
               <div class="step-title">Salary</div>
            </div>
         </div>
      </div>
   
      <form id="addTeacherForm">
         Step 1: Personal Information
         <div class="step-content active" id="step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" accept="image/*">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" class="form-control" id="fullName" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text" class="form-control" id="fatherName" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC *</label>
                  <input type="text" class="form-control" id="cnic" placeholder="42101-1234567-1" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control" id="dob" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control" id="gender" required>
                     <option value="">Select Gender</option>
                     <option value="Male">Male</option>
                     <option value="Female">Female</option>
                  </select>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Marital Status</label>
                  <select class="form-control" id="maritalStatus">
                     <option value="">Select Status</option>
                     <option value="Single">Single</option>
                     <option value="Married">Married</option>
                     <option value="Divorced">Divorced</option>
                     <option value="Widowed">Widowed</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Contact Number *</label>
                  <input type="tel" class="form-control" id="contact" placeholder="+92-300-1234567" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address *</label>
                  <input type="email" class="form-control" id="email" placeholder="name@bbsutsd.edu.pk" required>
               </div>
            </div>
         </div>
   
         Step 2: Educational Qualifications
         <div class="step-content" id="step-2">
            <h6 class="mb-3">Educational Qualifications</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Highest Qualification *</label>
                  <select class="form-control" id="qualification" required>
                     <option value="">Select Qualification</option>
                     <option value="Ph.D">Ph.D</option>
                     <option value="M.Phil">M.Phil</option>
                     <option value="MS/MSc">MS/MSc</option>
                     <option value="MA">MA</option>
                     <option value="MBA">MBA</option>
                     <option value="BE/BS">BE/BS</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Field of Study *</label>
                  <input type="text" class="form-control" id="fieldOfStudy" placeholder="e.g., Computer Science" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">University/Institution *</label>
                  <input type="text" class="form-control" id="university" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Graduation Year *</label>
                  <input type="number" class="form-control" id="graduationYear" min="1980" max="2024" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">CGPA/Percentage</label>
                  <input type="text" class="form-control" id="cgpa" placeholder="3.5/4.0 or 85%">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Department *</label>
                  <select class="form-control" id="department" required>
                     <option value="">Select Department</option>
                     <option value="Computer Science">Computer Science</option>
                     <option value="Electrical Engineering">Electrical Engineering</option>
                     <option value="Mechanical Engineering">Mechanical Engineering</option>
                     <option value="Civil Engineering">Civil Engineering</option>
                     <option value="Biotechnology">Biotechnology</option>
                     <option value="English">English</option>
                     <option value="Mathematics">Mathematics</option>
                     <option value="Physics">Physics</option>
                     <option value="Chemistry">Chemistry</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Position *</label>
                  <select class="form-control" id="position" required>
                     <option value="">Select Position</option>
                     <option value="Professor">Professor</option>
                     <option value="Associate Professor">Associate Professor</option>
                     <option value="Assistant Professor">Assistant Professor</option>
                     <option value="Senior Lecturer">Senior Lecturer</option>
                     <option value="Lecturer">Lecturer</option>
                     <option value="Visiting Faculty">Visiting Faculty</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Experience (Years) *</label>
                  <input type="number" class="form-control" id="experience" min="0" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Joining Date *</label>
                  <input type="date" class="form-control" id="joiningDate" required>
               </div>
            </div>
         </div>
   
         Step 3: Address Information
         <div class="step-content" id="step-3">
            <h6 class="mb-3">Address Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Current Address *</label>
                  <textarea class="form-control" id="currentAddress" rows="3" required></textarea>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">City *</label>
                  <input type="text" class="form-control" id="city" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Province *</label>
                  <select class="form-control" id="province" required>
                     <option value="">Select Province</option>
                     <option value="Sindh">Sindh</option>
                     <option value="Punjab">Punjab</option>
                     <option value="Khyber Pakhtunkhwa">Khyber Pakhtunkhwa</option>
                     <option value="Balochistan">Balochistan</option>
                     <option value="Gilgit-Baltistan">Gilgit-Baltistan</option>
                     <option value="Azad Kashmir">Azad Kashmir</option>
                  </select>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Postal Code</label>
                  <input type="text" class="form-control" id="postalCode">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Country</label>
                  <input type="text" class="form-control" id="country" value="Pakistan" readonly>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Permanent Address</label>
                  <textarea class="form-control" id="permanentAddress" rows="3"></textarea>
                  <div class="form-check mt-2">
                     <input class="form-check-input" type="checkbox" id="sameAsCurrentAddress">
                     <label class="form-check-label" for="sameAsCurrentAddress">
                        Same as current address
                     </label>
                  </div>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Emergency Contact Name</label>
                  <input type="text" class="form-control" id="emergencyContactName">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Emergency Contact Number</label>
                  <input type="tel" class="form-control" id="emergencyContactNumber" placeholder="+92-300-1234567">
               </div>
            </div>
         </div>
   
         Step 4: Salary Information
         <div class="step-content" id="step-4">
            <h6 class="mb-3">Salary Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Faculty ID *</label>
                  <input type="text" class="form-control" id="facultyId" placeholder="BBSU-CS-001" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Basic Salary (PKR) *</label>
                  <input type="number" class="form-control" id="basicSalary" min="0" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">House Rent Allowance</label>
                  <input type="number" class="form-control" id="houseRent" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Medical Allowance</label>
                  <input type="number" class="form-control" id="medicalAllowance" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Transport Allowance</label>
                  <input type="number" class="form-control" id="transportAllowance" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Other Allowances</label>
                  <input type="number" class="form-control" id="otherAllowances" min="0">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Bank Account Number</label>
                  <input type="text" class="form-control" id="bankAccount">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Bank Name</label>
                  <input type="text" class="form-control" id="bankName">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="status">
                     <option value="Active">Active</option>
                     <option value="On Leave">On Leave</option>
                     <option value="Inactive">Inactive</option>
                  </select>
               </div>
            </div>
         </div>
   
         Navigation Buttons
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="prevBtn" onclick="changeStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">Save Faculty</button>
         </div>
      </form>
   </div>
   </div> -->
<!-- Edit Course Off-canvas -->
<!-- <div class="offcanvas offcanvas-end" tabindex="-1" id="editCourseOffcanvas" aria-labelledby="editCourseOffcanvasLabel" >
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editCourseOffcanvasLabel">Edit Faculty Member</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      Step Navigation
      <div class="step-nav mb-4">
         <div class="d-flex justify-content-between align-items-center position-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>
            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Education</div>
            </div>
            <div class="step-item" data-step="3">
               <div class="step-number">3</div>
               <div class="step-title">Address</div>
            </div>
            <div class="step-item" data-step="4">
               <div class="step-number">4</div>
               <div class="step-title">Salary</div>
            </div>
         </div>
      </div>
   
      <form id="editTeacherForm">
         Step 1: Personal Information
         <div class="step-content active" id="edit-step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" accept="image/*">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" class="form-control" id="editFullName" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text" class="form-control" id="editFatherName" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC *</label>
                  <input type="text" class="form-control" id="editCnic" placeholder="42101-1234567-1" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control" id="editDob" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control" id="editGender" required>
                     <option value="">Select Gender</option>
                     <option value="Male">Male</option>
                     <option value="Female">Female</option>
                  </select>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Marital Status</label>
                  <select class="form-control" id="editMaritalStatus">
                     <option value="">Select Status</option>
                     <option value="Single">Single</option>
                     <option value="Married">Married</option>
                     <option value="Divorced">Divorced</option>
                     <option value="Widowed">Widowed</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Contact Number *</label>
                  <input type="tel" class="form-control" id="editContact" placeholder="+92-300-1234567" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address *</label>
                  <input type="email" class="form-control" id="editEmail" placeholder="name@bbsutsd.edu.pk" required>
               </div>
            </div>
         </div>
   
         Step 2: Educational Qualifications
         <div class="step-content" id="edit-step-2">
            <h6 class="mb-3">Educational Qualifications</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Highest Qualification *</label>
                  <select class="form-control" id="editQualification" required>
                     <option value="">Select Qualification</option>
                     <option value="Ph.D">Ph.D</option>
                     <option value="M.Phil">M.Phil</option>
                     <option value="MS/MSc">MS/MSc</option>
                     <option value="MA">MA</option>
                     <option value="MBA">MBA</option>
                     <option value="BE/BS">BE/BS</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Field of Study *</label>
                  <input type="text" class="form-control" id="editFieldOfStudy" placeholder="e.g., Computer Science" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">University/Institution *</label>
                  <input type="text" class="form-control" id="editUniversity" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Graduation Year *</label>
                  <input type="number" class="form-control" id="editGraduationYear" min="1980" max="2024" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">CGPA/Percentage</label>
                  <input type="text" class="form-control" id="editCgpa" placeholder="3.5/4.0 or 85%">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Department *</label>
                  <select class="form-control" id="editDepartment" required>
                     <option value="">Select Department</option>
                     <option value="Computer Science">Computer Science</option>
                     <option value="Electrical Engineering">Electrical Engineering</option>
                     <option value="Mechanical Engineering">Mechanical Engineering</option>
                     <option value="Civil Engineering">Civil Engineering</option>
                     <option value="Biotechnology">Biotechnology</option>
                     <option value="English">English</option>
                     <option value="Mathematics">Mathematics</option>
                     <option value="Physics">Physics</option>
                     <option value="Chemistry">Chemistry</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Position *</label>
                  <select class="form-control" id="editPosition" required>
                     <option value="">Select Position</option>
                     <option value="Professor">Professor</option>
                     <option value="Associate Professor">Associate Professor</option>
                     <option value="Assistant Professor">Assistant Professor</option>
                     <option value="Senior Lecturer">Senior Lecturer</option>
                     <option value="Lecturer">Lecturer</option>
                     <option value="Visiting Faculty">Visiting Faculty</option>
                  </select>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Experience (Years) *</label>
                  <input type="number" class="form-control" id="editExperience" min="0" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Joining Date *</label>
                  <input type="date" class="form-control" id="editJoiningDate" required>
               </div>
            </div>
         </div>
   
         Step 3: Address Information
         <div class="step-content" id="edit-step-3">
            <h6 class="mb-3">Address Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Current Address *</label>
                  <textarea class="form-control" id="editCurrentAddress" rows="3" required></textarea>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">City *</label>
                  <input type="text" class="form-control" id="editCity" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Province *</label>
                  <select class="form-control" id="editProvince" required>
                     <option value="">Select Province</option>
                     <option value="Sindh">Sindh</option>
                     <option value="Punjab">Punjab</option>
                     <option value="Khyber Pakhtunkhwa">Khyber Pakhtunkhwa</option>
                     <option value="Balochistan">Balochistan</option>
                     <option value="Gilgit-Baltistan">Gilgit-Baltistan</option>
                     <option value="Azad Kashmir">Azad Kashmir</option>
                  </select>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Postal Code</label>
                  <input type="text" class="form-control" id="editPostalCode">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Country</label>
                  <input type="text" class="form-control" id="editCountry" value="Pakistan" readonly>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Permanent Address</label>
                  <textarea class="form-control" id="editPermanentAddress" rows="3"></textarea>
                  <div class="form-check mt-2">
                     <input class="form-check-input" type="checkbox" id="editSameAsCurrentAddress">
                     <label class="form-check-label" for="editSameAsCurrentAddress">
                        Same as current address
                     </label>
                  </div>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Emergency Contact Name</label>
                  <input type="text" class="form-control" id="editEmergencyContactName">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Emergency Contact Number</label>
                  <input type="tel" class="form-control" id="editEmergencyContactNumber" placeholder="+92-300-1234567">
               </div>
            </div>
         </div>
   
         Step 4: Salary Information
         <div class="step-content" id="edit-step-4">
            <h6 class="mb-3">Salary Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Faculty ID *</label>
                  <input type="text" class="form-control" id="editFacultyId" placeholder="BBSU-CS-001" required>
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Basic Salary (PKR) *</label>
                  <input type="number" class="form-control" id="editBasicSalary" min="0" required>
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">House Rent Allowance</label>
                  <input type="number" class="form-control" id="editHouseRent" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Medical Allowance</label>
                  <input type="number" class="form-control" id="editMedicalAllowance" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Transport Allowance</label>
                  <input type="number" class="form-control" id="editTransportAllowance" min="0">
               </div>
               
               <div class="col-6 mb-3">
                  <label class="form-label">Other Allowances</label>
                  <input type="number" class="form-control" id="editOtherAllowances" min="0">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Bank Account Number</label>
                  <input type="text" class="form-control" id="editBankAccount">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Bank Name</label>
                  <input type="text" class="form-control" id="editBankName">
               </div>
               
               <div class="col-12 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="editStatus">
                     <option value="Active">Active</option>
                     <option value="On Leave">On Leave</option>
                     <option value="Inactive">Inactive</option>
                  </select>
               </div>
            </div>
         </div>
   
         Navigation Buttons
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="editPrevBtn" onclick="changeEditStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="editNextBtn" onclick="changeEditStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="editSubmitBtn" style="display: none;">Update Faculty</button>
         </div>
      </form>
   </div>
   </div> -->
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
<!--**********************************
   Footer start
   ***********************************-->
<?php include "../include/footer.php";?>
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
<?php include "../include/script.php";?>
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