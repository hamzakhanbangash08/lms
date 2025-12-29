<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
<style type="text/css">
   .permanent-badge {
   background-color: #667141; /* Bootstrap green */
   color: #fff;
   font-size: 12px;
   padding: 2px 6px;
   border-radius: 4px;
   margin-left: 6px;
   }
</style>
<div class="content-body default-height">
   <div class="container-fluid">
      <div class="card profile-overview">
         <div class="card-body d-flex">
            <div class="clearfix">
               <div class="d-inline-block position-relative me-sm-4 me-3 mb-3 mb-lg-0">
                  <img src="../assets/./images/avatar/pic7.jpg" alt="" class="rounded-4 profile-avatar" />
                  <span class="fa fa-circle border border-3 border-white text-success position-absolute bottom-0 end-0 rounded-circle"></span>
               </div>
            </div>
            <div class="clearfix d-xl-flex flex-grow-1">
               <div class="clearfix pe-md-5">
                  <h3 class="fw-semibold mb-1">
                     Dr. Ahsan Raza
                     <!--                       <img src="../assets/images/blue-tick.png" alt="Blue Tick">
                        -->                      <span class="permanent-badge">Permanent</span>
                  </h3>
                  <ul class="d-flex flex-wrap fs-6 align-items-center">
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-user me-1 fs-18"></i>HOD, Computer Science Department</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-map-marker me-1 fs-18"></i>21-B University Road, Islamabad, PK 44000</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-envelope me-1 fs-18"></i>ahsan.raza@eduportal.pk</li>
                  </ul>
                  <div class="d-md-flex d-none flex-wrap">
                     <!--  <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M12 1V23" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">$2,850</h3>
                           <span class="fs-14">Monthly Salary</span>
                        </div>
                        </div> -->
                     <!-- <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">245</h3>
                           <span class="fs-14">Total Students</span>
                        </div>
                        </div> -->
                     <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">8</h3>
                           <span class="fs-14">Active Courses</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="card-footer py-0 d-flex flex-wrap justify-content-between align-items-center px-0">
            <!-- Updated navigation tabs for teacher profile -->
            <!-- <ul class="nav nav-underline nav-underline-primary nav-underline-text-dark nav-underline-gap-x-0" id="tabMyProfileBottom" role="tablist">
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="courses-tab" data-bs-toggle="tab" data-bs-target="#courses" type="button" role="tab">Courses</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab">Schedule</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="lectures-tab" data-bs-toggle="tab" data-bs-target="#lectures" type="button" role="tab">Lectures</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">Assignments</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">Attendance</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">Activity</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="notes-tab" data-bs-toggle="tab" data-bs-target="#teachersnotes" type="button" role="tab">Notes</button>
               </li>
            </ul> -->
         </div>
      </div>
      <!-- Complete tab content for teacher profile -->
      <div class="tab-content" id="tabContentMyProfileBottom">
         <!-- Overview Tab -->
         <div class="tab-pane fade show active" id="overview" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <!-- Combined all information into single card as requested -->
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Profile Information</h5>
                        <!-- <div>
                           <button class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                             <i class="fas fa-edit me-1"></i>Edit Profile
                           </button>
                           <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                             <i class="fas fa-key me-1"></i>Change Password
                           </button>
                           </div> -->
                     </div>
                     <div class="card-body">
                        <!-- Personal Information Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>Full Name:</strong> Dr. Ahsan Raza</p>
                                 <p><strong>Employee ID:</strong> EMP-2024-001</p>
                                 <p><strong>Email:</strong> ahsan.raza@eduportal.pk</p>
                                 <p><strong>Phone:</strong> +92 300 1234567</p>
                              </div>
                              <div class="col-md-6">
                                 <p><strong>Date of Birth:</strong> January 15, 1980</p>
                                 <p><strong>Gender:</strong> Male</p>
                                 <p><strong>Nationality:</strong> Pakistani</p>
                                 <p><strong>Address:</strong> 21-B University Road, Islamabad</p>
                              </div>
                           </div>
                        </div>
                        <hr>
                        <!-- Educational Background Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3"><i class="fas fa-graduation-cap me-2"></i>Educational Background</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>PhD:</strong> Computer Science, MIT (2010)</p>
                                 <p><strong>Masters:</strong> Software Engineering, Stanford (2006)</p>
                              </div>
                              <div class="col-md-6">
                                 <p><strong>Bachelor:</strong> Computer Science, NUST (2004)</p>
                                 <p><strong>Specialization:</strong> Artificial Intelligence & Machine Learning</p>
                              </div>
                           </div>
                        </div>
                        <hr>
                        <!-- Professional Information Section -->
                        <div class="mb-0">
                           <h6 class="text-secondary mb-3"><i class="fas fa-briefcase me-2"></i>Professional Information</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>Position:</strong> Head of Department</p>
                                 <p><strong>Department:</strong> Computer Science</p>
                                 <p><strong>Experience:</strong> 15 Years</p>
                              </div>
                              <div class="col-md-6">
                                 <p><strong>Joining Date:</strong> September 1, 2015</p>
                                 <p><strong>Office:</strong> Room 301, CS Building</p>
                                 <p><strong>Office Hours:</strong> Mon-Fri, 9:00 AM - 5:00 PM</p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <!-- Merged Quick Actions and Statistics into one card -->
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Quick Actions & Statistics</h5>
                     </div>
                     <div class="card-body">
                        <!-- Quick Actions Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">Quick Actions</h6>
                           <button class="btn btn-secondary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                           <i class="fas fa-user-edit me-2"></i>Edit Profile
                           </button> 
                           <button class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                           <i class="fas fa-key me-2"></i>Change Password
                           </button> 
                           <button class="btn btn-info w-100 mb-2">
                           <i class="fas fa-download me-2"></i>Download CV
                           </button>
                           <!-- View Schedule Button -->
                           <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                           <i class="fas fa-calendar me-2"></i>View Schedule
                           </button>
                        </div>
                        <hr>
                        <!-- Statistics Section -->
                        <div>
                           <h6 class="text-secondary mb-3">Statistics</h6>
                           <div class="d-flex justify-content-between mb-2">
                              <span>Total Students:</span>
                              <strong>245</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-2">
                              <span>Active Courses:</span>
                              <strong>8</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-2">
                              <span>Completed Lectures:</span>
                              <strong>156</strong>
                           </div>
                           <div class="d-flex justify-content-between">
                              <span>Attendance Rate:</span>
                              <strong class="text-success">96.5%</strong>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Courses Tab -->
         <div class="tab-pane fade" id="courses" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">My Courses</h5>
               </div>
               <div class="card-body">
                  <!-- Row 1 -->
                  <div class="row">
                     <!-- Course Card 1 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/figma.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">Advanced AI & ML</h6>
                              </div>
                              <p class="my-3">Explore machine learning algorithms, deep learning, and AI applications in real-world projects.</p>
                              <p><strong>Department:</strong> Computer Science</p>
                              <p><strong>Semester:</strong> 5</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-warning">Tomorrow 10:00 AM</span></p>
                           </div>
                        </div>
                     </div>
                     <!-- Course Card 2 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card ">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/github.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">Data Structures</h6>
                              </div>
                              <p class="my-3">Master arrays, linked lists, trees, graphs, and algorithms for optimized problem-solving.</p>
                              <p><strong>Department:</strong> Computer Science</p>
                              <p><strong>Semester:</strong> 2</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-warning">Wed 2:00 PM</span></p>
                           </div>
                        </div>
                     </div>
                     <!-- Course Card 3 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card ">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/html.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">Web Development</h6>
                              </div>
                              <p class="my-3">Build responsive websites with HTML5, CSS3, JavaScript, and modern frameworks.</p>
                              <p><strong>Department:</strong> Computer Science</p>
                              <p><strong>Semester:</strong> 5</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-success">Fri 11:00 AM</span></p>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Row 2 -->
                  <div class="row mt-4">
                     <!-- Course Card 4 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/amazon.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">Database Systems</h6>
                              </div>
                              <p class="my-3">Learn SQL, NoSQL, and advanced database design and management techniques.</p>
                              <p><strong>Department:</strong> Computer Science</p>
                              <p><strong>Semester:</strong> 8</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-success">Mon 9:00 AM</span></p>
                           </div>
                        </div>
                     </div>
                     <!-- Course Card 5 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/python.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">Python for Data Science</h6>
                              </div>
                              <p class="my-3">Analyze data, create visualizations, and build machine learning models with Python.</p>
                              <p><strong>Department:</strong> Data Science</p>
                              <p><strong>Semester:</strong> 1</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-danger">Thu 4:00 PM</span></p>
                           </div>
                        </div>
                     </div>
                     <!-- Course Card 6 -->
                     <div class="col-xl-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="d-flex">
                                 <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/react.png" alt="" />
                                 </div>
                                 <h6 class="mb-0 fw-semibold">React Frontend Development</h6>
                              </div>
                              <p class="my-3">Create dynamic and interactive UIs using React, hooks, and state management.</p>
                              <p><strong>Department:</strong> Software Engineering</p>
                              <p><strong>Semester:</strong> 3</p>
                           </div>
                           <div class="card-footer d-flex justify-content-between">
                              <p class="mb-0 text-black">Next: <span class="text-primary">Sat 1:00 PM</span></p>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end card-body -->
            </div>
            <!-- end main card -->
         </div>
         <!-- Schedule Tab -->
         <div class="tab-pane fade" id="schedule" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <!-- Removed add schedule button as requested -->
                  <h5 class="mb-0">Schedule</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead class="table-primary">
                           <tr>
                              <th>Time</th>
                              <th>Monday</th>
                              <th>Tuesday</th>
                              <th>Wednesday</th>
                              <th>Thursday</th>
                              <th>Friday</th>
                           </tr>
                        </thead>
                        <tbody>
                           <!-- 9:00 - 10:00 -->
                           <tr>
                              <td><strong>9:00 - 10:00</strong></td>
                              <td class="bg-light-primary">
                                 <strong>CS Dept</strong><br>
                                 Semester 1<br>
                                 Intro to Programming<br>
                                 <small>Room 101</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-success">
                                 <strong>IT Dept</strong><br>
                                 Semester 3<br>
                                 Data Structures<br>
                                 <small>Room 205</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-info">
                                 <strong>SE Dept</strong><br>
                                 Semester 5<br>
                                 Database Systems<br>
                                 <small>Room 305</small>
                              </td>
                           </tr>
                           <!-- 10:00 - 11:00 -->
                           <tr>
                              <td><strong>10:00 - 11:00</strong></td>
                              <td>-</td>
                              <td class="bg-light-warning">
                                 <strong>CS Dept</strong><br>
                                 Semester 1<br>
                                 Mathematics I<br>
                                 <small>Room 201</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-primary">
                                 <strong>SE Dept</strong><br>
                                 Semester 5<br>
                                 Operating Systems<br>
                                 <small>Room 310</small>
                              </td>
                           </tr>
                           <!-- 11:00 - 12:00 -->
                           <tr>
                              <td><strong>11:00 - 12:00</strong></td>
                              <td class="bg-light-info">
                                 <strong>IT Dept</strong><br>
                                 Semester 3<br>
                                 Web Development<br>
                                 <small>Lab 1</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-primary">
                                 <strong>CS Dept</strong><br>
                                 Semester 1<br>
                                 Computer Fundamentals<br>
                                 <small>Room 102</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-warning">
                                 <strong>SE Dept</strong><br>
                                 Semester 5<br>
                                 Software Engineering<br>
                                 <small>Room 307</small>
                              </td>
                           </tr>
                           <!-- 12:00 - 1:00 -->
                           <tr>
                              <td><strong>12:00 - 1:00</strong></td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                           </tr>
                           <!-- 1:00 - 2:00 -->
                           <tr>
                              <td><strong>1:00 - 2:00</strong></td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                              <td>-</td>
                           </tr>
                           <!-- 2:00 - 3:00 -->
                           <tr>
                              <td><strong>2:00 - 3:00</strong></td>
                              <td>-</td>
                              <td class="bg-light-success">
                                 <strong>IT Dept</strong><br>
                                 Semester 3<br>
                                 Mobile App Dev<br>
                                 <small>Lab 2</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-info">
                                 <strong>CS Dept</strong><br>
                                 Semester 1<br>
                                 Digital Logic Design<br>
                                 <small>Room 104</small>
                              </td>
                              <td>-</td>
                           </tr>
                           <!-- 3:00 - 4:00 -->
                           <tr>
                              <td><strong>3:00 - 4:00</strong></td>
                              <td class="bg-light-warning">
                                 <strong>SE Dept</strong><br>
                                 Semester 5<br>
                                 Project Management<br>
                                 <small>Room 401</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-info">
                                 <strong>IT Dept</strong><br>
                                 Semester 3<br>
                                 Computer Networks<br>
                                 <small>Room 208</small>
                              </td>
                              <td>-</td>
                              <td class="bg-light-primary">
                                 <strong>CS Dept</strong><br>
                                 Semester 1<br>
                                 Mathematics II<br>
                                 <small>Room 202</small>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
         <div class="tab-pane fade" id="lectures" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Recent Lectures</h5>
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLectureModal">
                  + Add Lecture
                  </button>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-striped">
                        <thead>
                           <tr>
                              <th>Lecture</th>
                              <th>Course</th>
                              <th>Department</th>
                              <th>Semester</th>
                              <th>Date</th>
                              <th>Status</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><strong>Introduction to Neural Networks</strong></td>
                              <td>Advanced AI & ML</td>
                              <td>Computer Science</td>
                              <td>2nd</td>
                              <td>Jan 15, 2024</td>
                              <td><span class="badge bg-success">Completed</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" 
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editLectureModal">Edit</a>
                                       <a class="dropdown-item" href="#">Download PPT</a>
                                       <a class="dropdown-item" href="#">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td><strong>Data Preprocessing Techniques</strong></td>
                              <td>Data Science Basics</td>
                              <td>Computer Science</td>
                              <td>8th</td>
                              <td>Jan 18, 2024</td>
                              <td><span class="badge bg-warning">Scheduled</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" 
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editLectureModal">Edit</a>
                                       <a class="dropdown-item" href="#">Download PPT</a>
                                       <a class="dropdown-item" href="#">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td><strong>Deep Learning Fundamentals</strong></td>
                              <td>AI Mastery</td>
                              <td>Software Engineering</td>
                              <td>5th</td>
                              <td>Jan 22, 2024</td>
                              <td><span class="badge bg-warning">Scheduled</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" 
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editLectureModal">Edit</a>
                                       <a class="dropdown-item" href="#">Download PPT</a>
                                       <a class="dropdown-item" href="#">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td><strong>Reinforcement Learning Basics</strong></td>
                              <td>AI for Decision Making</td>
                              <td>Computer Science</td>
                              <td>1st</td>
                              <td>Feb 15, 2024</td>
                              <td><span class="badge bg-primary">Scheduled</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" 
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editLectureModal">Edit</a>
                                       <a class="dropdown-item" href="#">Download PPT</a>
                                       <a class="dropdown-item" href="#">Delete</a>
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
         <!-- Assignments Tab -->
         <div class="tab-pane fade" id="assignments" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Assignments</h5>
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                  + Create Assignment
                  </button>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-striped">
                        <thead>
                           <tr>
                              <th>Assignment</th>
                              <th>Course</th>
                              <th>Due Date</th>
                              <th>Submissions</th>
                              <th>Status</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>
                                 <strong>Machine Learning Project</strong><br>
                                 <small>Build a classification model using Python</small>
                              </td>
                              <td>Advanced AI & ML</td>
                              <td>Jan 20, 2024</td>
                              <td>
                                 <span class="badge bg-success">32/45</span>
                              </td>
                              <td><span class="badge bg-info">Active</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">
                                       View
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editAssignmentModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">
                                       Show Submissions
                                       </a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>Binary Tree Implementation</strong><br>
                                 <small>Implement BST with all operations</small>
                              </td>
                              <td>Data Structures</td>
                              <td>Jan 18, 2024</td>
                              <td>
                                 <span class="badge bg-success">38/38</span>
                              </td>
                              <td><span class="badge bg-success">Completed</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">
                                       View
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#resultsModal">
                                       Results
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">
                                       Show Submissions
                                       </a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>E-commerce Website</strong><br>
                                 <small>Full-stack web application</small>
                              </td>
                              <td>Web Development</td>
                              <td>Jan 25, 2024</td>
                              <td>
                                 <span class="badge bg-success">15/52</span>
                              </td>
                              <td><span class="badge bg-info">Active</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">
                                       View
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editAssignmentModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">
                                       Show Submissions
                                       </a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>Database Design Project</strong><br>
                                 <small>Design and implement a complete database</small>
                              </td>
                              <td>Database Systems</td>
                              <td>Jan 30, 2024</td>
                              <td>
                                 <span class="badge bg-secondary">0/41</span>
                              </td>
                              <td><span class="badge bg-danger">Draft</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">
                                       View
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editAssignmentModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#publishAssignmentModal">
                                       Publish
                                       </a>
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
         <!-- Attendance Tab -->
         <div class="tab-pane fade" id="attendance" role="tabpanel">
            <div class="row">
               <!-- Merged My Attendance Summary and Monthly Breakdown into one card -->
               <div class="col-lg-4">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">My Attendance Overview</h5>
                     </div>
                     <div class="card-body">
                        <!-- Summary Section -->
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
                        <!-- Monthly Breakdown Section -->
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
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detailed Attendance Record</h5>
                        <div>
                           <select class="form-select form-select-sm">
                              <option>January 2024</option>
                              <option>December 2023</option>
                              <option>November 2023</option>
                           </select>
                        </div>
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
                                 <!-- Full month January 2024 -->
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
                                 <tr>
                                    <td>2024-01-06</td>
                                    <td>Saturday</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><span class="badge bg-secondary">Weekend</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-07</td>
                                    <td>Sunday</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><span class="badge bg-secondary">Weekend</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-08</td>
                                    <td>Monday</td>
                                    <td>8:40 AM</td>
                                    <td>5:20 PM</td>
                                    <td>8h 40m</td>
                                    <td><span class="badge bg-success">Present</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-09</td>
                                    <td>Tuesday</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><span class="badge bg-danger">Absent</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-10</td>
                                    <td>Wednesday</td>
                                    <td>8:50 AM</td>
                                    <td>5:10 PM</td>
                                    <td>8h 20m</td>
                                    <td><span class="badge bg-success">Present</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-11</td>
                                    <td>Thursday</td>
                                    <td>8:30 AM</td>
                                    <td>5:30 PM</td>
                                    <td>9h 00m</td>
                                    <td><span class="badge bg-success">Present</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-12</td>
                                    <td>Friday</td>
                                    <td>9:15 AM</td>
                                    <td>5:00 PM</td>
                                    <td>7h 45m</td>
                                    <td><span class="badge bg-warning">Late</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-13</td>
                                    <td>Saturday</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><span class="badge bg-secondary">Weekend</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-14</td>
                                    <td>Sunday</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td><span class="badge bg-secondary">Weekend</span></td>
                                 </tr>
                                 <tr>
                                    <td>2024-01-15</td>
                                    <td>Monday</td>
                                    <td>8:45 AM</td>
                                    <td>5:15 PM</td>
                                    <td>8h 30m</td>
                                    <td><span class="badge bg-success">Present</span></td>
                                 </tr>
                                 <!-- Continue for Jan 16 to Jan 31 as needed -->
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Activity Tab -->
         <div class="tab-pane fade" id="activity" role="tabpanel">
            <!-- Fixed Activity tab with proper timeline structure -->
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Recent Activities</h5>
               </div>
               <div class="card-body">
                  <div class="row">
                     <ul class="activity-timeline list-unstyled mb-0">
                        <li class="activity-item d-flex mb-4">
                           <div class="activity-icon bg-success rounded-circle d-flex align-items-center justify-content-center me-3"
                              style="width: 40px; height: 40px; min-width: 40px;">
                              <i class="fas fa-check text-white"></i>
                           </div>
                           <div class="activity-content">
                              <h6 class="mb-1">Graded Assignment: Machine Learning Project</h6>
                              <p class="mb-1 text-muted">Completed grading for 32 submissions in Advanced AI & ML course.</p>
                              <small class="text-muted">2 hours ago</small>
                           </div>
                        </li>
                        <li class="activity-item d-flex mb-4">
                           <div class="activity-icon bg-info rounded-circle d-flex align-items-center justify-content-center me-3"
                              style="width: 40px; height: 40px; min-width: 40px;">
                              <i class="fas fa-chalkboard-teacher text-white"></i>
                           </div>
                           <div class="activity-content">
                              <h6 class="mb-1">Conducted Lecture: React.js Fundamentals</h6>
                              <p class="mb-1 text-muted">Delivered 2-hour lecture on React.js basics to 48 students.</p>
                              <small class="text-muted">1 day ago</small>
                           </div>
                        </li>
                        <li class="activity-item d-flex">
                           <div class="activity-icon bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3"
                              style="width: 40px; height: 40px; min-width: 40px;">
                              <i class="fas fa-calendar text-white"></i>
                           </div>
                           <div class="activity-content">
                              <h6 class="mb-1">Schedule Updated</h6>
                              <p class="mb-1 text-muted">Modified class timings for Web Development course due to lab maintenance.</p>
                              <small class="text-muted">5 days ago</small>
                           </div>
                        </li>
                     </ul>
                  </div>
               </div>
            </div>
         </div>
         <!-- Notes Tab -->
         <div class="tab-pane fade" id="teachersnotes" role="tabpanel">
            <!-- Added proper content and add notes functionality -->
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">My Notes</h5>
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addNoteModal">
                  + Add Note
                  </button>
               </div>
               <div class="card-body">
                  <div class="row">
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-primary">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <!-- Dropdown menu -->
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(1)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">Need to update curriculum for Advanced AI & ML course. Include more practical projects and industry case studies.</p>
                              <small class="text-muted">Created: Jan 10, 2024</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-success">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <!-- Dropdown menu -->
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(2)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">
                                 Exploring applications of deep learning in natural language processing. Potential collaboration with linguistics department.
                              </p>
                              <small class="text-muted">Created: Jan 8, 2024</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-warning">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(2)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">
                                 Several students in Data Structures course struggling with recursion concepts. 
                                 Plan additional tutorial sessions.
                              </p>
                              <small class="text-muted">Created: Jan 5, 2024</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-info">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(2)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">
                                 Preparing presentation for International AI Conference 2024. 
                                 Focus on recent research in machine learning optimization.
                              </p>
                              <small class="text-muted">Created: Dec 28, 2023</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-secondary">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(2)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">
                                 Need to request new GPUs for machine learning lab. Current hardware insufficient for advanced deep learning projects.
                              </p>
                              <small class="text-muted">Created: Dec 20, 2023</small>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-4 mb-3">
                        <div class="card border-left-dark">
                           <div class="card-body">
                              <div class="d-flex justify-content-end align-items-start">
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown" style="cursor:pointer;">
                                       <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editNoteModal">
                                       Edit
                                       </a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteNote(2)">Delete</a>
                                    </div>
                                 </div>
                              </div>
                              <p class="card-text mt-2">
                                 Discussed budget allocation for next semester. Priority on updating lab equipment and hiring additional TAs.
                              </p>
                              <small class="text-muted">Created: Dec 15, 2023</small>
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
<!-- All necessary modals for teacher functionality -->
<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="editProfileForm">
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" value="Dr. Ahsan Raza">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="ahsan.raza@eduportal.pk">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" value="+92 300 1234567">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="department" class="form-label">Department</label>
                        <input type="text" class="form-control" id="department" value="Computer Science">
                     </div>
                  </div>
               </div>
               <div class="mb-3">
                  <label for="address" class="form-label">Address</label>
                  <textarea class="form-control" id="address" rows="2">21-B University Road, Islamabad</textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="saveProfile()">Save Changes</button>
         </div>
      </div>
   </div>
</div>
<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="changePasswordForm">
               <div class="mb-3">
                  <label for="currentPassword" class="form-label">Current Password</label>
                  <div class="input-group">
                     <input type="password" class="form-control" id="currentPassword" required>
                     <button class="btn btn-outline-secondary passwordbtn" type="button" onclick="togglePassword('currentPassword')">
                     <i class="fas fa-eye"></i>
                     </button>
                  </div>
               </div>
               <div class="mb-3">
                  <label for="newPassword" class="form-label">New Password</label>
                  <div class="input-group">
                     <input type="password" class="form-control" id="newPassword" required>
                     <button class="btn btn-outline-secondary passwordbtn" type="button" onclick="togglePassword('newPassword')">
                     <i class="fas fa-eye"></i>
                     </button>
                  </div>
               </div>
               <div class="mb-3">
                  <label for="confirmPassword" class="form-label">Confirm New Password</label>
                  <div class="input-group">
                     <input type="password" class="form-control" id="confirmPassword" required>
                     <button class="btn btn-outline-secondary passwordbtn" type="button" onclick="togglePassword('confirmPassword')">
                     <i class="fas fa-eye"></i>
                     </button>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="changePassword()">Change Password</button>
         </div>
      </div>
   </div>
</div>
<!-- Add Lecture Modal -->
<div class="modal fade" id="addLectureModal" tabindex="-1" aria-labelledby="addLectureModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="addLectureModalLabel">Add New Lecture</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <form id="addLectureForm" enctype="multipart/form-data">
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Lecture Title</label>
                     <input type="text" class="form-control" name="title" required>
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Course</label>
                     <select class="form-select" name="course" required>
                        <option value="">Select Course</option>
                        <option value="ai-ml">Advanced AI & ML</option>
                        <option value="data-structures">Data Structures</option>
                        <option value="web-dev">Web Development</option>
                        <option value="database">Database Systems</option>
                     </select>
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label">Description</label>
                  <textarea class="form-control" name="description" rows="3"></textarea>
               </div>
               <!-- New file upload section -->
               <div class="mb-3">
                  <label class="form-label">Attach Files (Practice Docs, Notes, Presentations)</label>
                  <input type="file" class="form-control" name="lectureFiles[]" multiple>
                  <small class="text-muted">You can select multiple files.</small>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary" onclick="saveLecture()">Save Lecture</button>
         </div>
      </div>
   </div>
</div>
<!-- Edit Lecture Modal (Static Sample Data) -->
<div class="modal fade" id="editLectureModal" tabindex="-1" aria-labelledby="editLectureModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editLectureModalLabel">Edit Lecture</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <form id="editLectureForm" enctype="multipart/form-data">
               <input type="hidden" name="lectureId" value="123">
               <div class="row">
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Lecture Title</label>
                     <input type="text" class="form-control" name="title" value="Introduction to Neural Networks" required>
                  </div>
                  <div class="col-md-6 mb-3">
                     <label class="form-label">Course</label>
                     <select class="form-select" name="course" required>
                        <option value="">Select Course</option>
                        <option value="ai-ml" selected>Advanced AI & ML</option>
                        <option value="data-structures">Data Structures</option>
                        <option value="web-dev">Web Development</option>
                        <option value="database">Database Systems</option>
                     </select>
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label">Description</label>
                  <textarea class="form-control" name="description" rows="3">This lecture introduces the fundamentals of neural networks, including perceptrons, activation functions, and forward propagation.</textarea>
               </div>
               <div class="mb-3">
                  <label class="form-label">Attached Files</label>
                  <p class="mb-1">
                     <a href="#">Neural_Networks_Intro.pptx</a><br>
                     <a href="#">Lecture_Notes.pdf</a>
                  </p>
                  <input type="file" class="form-control" name="lectureFiles[]" multiple>
                  <small class="text-muted">Upload to replace or add more files.</small>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary">Update Lecture</button>
         </div>
      </div>
   </div>
</div>
<!-- Add Assignment Modal -->
<div class="modal fade" id="addAssignmentModal" tabindex="-1" aria-labelledby="addAssignmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="addAssignmentModalLabel">Create New Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="addAssignmentForm">
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="assignmentTitle" class="form-label">Assignment Title</label>
                        <input type="text" class="form-control" id="assignmentTitle" required>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="assignmentCourse" class="form-label">Course</label>
                        <select class="form-select" id="assignmentCourse" required>
                           <option value="">Select Course</option>
                           <option value="ai-ml">Advanced AI & ML</option>
                           <option value="data-structures">Data Structures</option>
                           <option value="web-dev">Web Development</option>
                           <option value="database">Database Systems</option>
                        </select>
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="assignmentDueDate" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="assignmentDueDate" required>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="assignmentPoints" class="form-label">Total Points</label>
                        <input type="number" class="form-control" id="assignmentPoints" required>
                     </div>
                  </div>
               </div>
               <!-- File Upload -->
               <div class="mb-3">
                  <label for="assignmentFile" class="form-label">Upload File (optional)</label>
                  <input type="file" class="form-control" id="assignmentFile" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
                  <small class="text-muted">Allowed: PDF, DOC, PPT, ZIP (Max 10MB)</small>
               </div>
               <div class="mb-3">
                  <label for="assignmentDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="assignmentDescription" rows="4" required></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="saveAssignment()">Create Assignment</button>
         </div>
      </div>
   </div>
</div>
<!-- View Assignment Modal -->
<div class="modal fade" id="viewAssignmentModal" tabindex="-1" aria-labelledby="viewAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="viewAssignmentLabel">View Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <h6><strong>Assignment Title:</strong> Machine Learning Project</h6>
            <p><strong>Course:</strong> Advanced AI & ML</p>
            <p><strong>Due Date:</strong> Jan 20, 2024</p>
            <p><strong>Description:</strong> Build a classification model using Python.</p>
            <p><strong>File Attached:</strong> <a href="#">project_details.pdf</a></p>
         </div>
      </div>
   </div>
</div>
<!-- Grade Assignment Modal -->
<div class="modal fade" id="gradeAssignmentModal" tabindex="-1" aria-labelledby="gradeAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="gradeAssignmentLabel">Grade Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <form>
               <div class="mb-3">
                  <label for="studentName" class="form-label">Student</label>
                  <input type="text" id="studentName" class="form-control" value="John Doe" readonly>
               </div>
               <div class="mb-3">
                  <label for="gradePoints" class="form-label">Points</label>
                  <input type="number" id="gradePoints" class="form-control" max="100">
               </div>
               <div class="mb-3">
                  <label for="gradeFeedback" class="form-label">Feedback</label>
                  <textarea id="gradeFeedback" class="form-control" rows="3"></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-success">Submit Grade</button>
         </div>
      </div>
   </div>
</div>
<!-- Results Modal -->
<div class="modal fade" id="resultsModal" tabindex="-1" aria-labelledby="resultsLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="resultsLabel">Assignment Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th>Student</th>
                     <th>Points</th>
                     <th>Feedback</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>John Doe</td>
                     <td>95</td>
                     <td>Excellent work!</td>
                  </tr>
                  <tr>
                     <td>Jane Smith</td>
                     <td>88</td>
                     <td>Good effort, improve model tuning.</td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
<!-- Edit Assignment Modal -->
<div class="modal fade" id="editAssignmentModal" tabindex="-1" aria-labelledby="editAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editAssignmentLabel">Edit Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <!-- This can reuse the Create Assignment form but with pre-filled values -->
            <form>
               <div class="mb-3">
                  <label class="form-label">Assignment Title</label>
                  <input type="text" class="form-control" value="Database Design Project">
               </div>
               <div class="mb-3">
                  <label class="form-label">Course</label>
                  <select class="form-select">
                     <option>Database Systems</option>
                     <option>Advanced AI & ML</option>
                     <option>Web Development</option>
                  </select>
               </div>
               <div class="mb-3">
                  <label class="form-label">Due Date</label>
                  <input type="date" class="form-control" value="2024-01-30">
               </div>
               <div class="mb-3">
                  <label class="form-label">Description</label>
                  <textarea class="form-control" rows="3">Design and implement a complete database.</textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-warning">Save Changes</button>
         </div>
      </div>
   </div>
</div>
<!-- Publish Assignment Modal -->
<div class="modal fade" id="publishAssignmentModal" tabindex="-1" aria-labelledby="publishAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="publishAssignmentLabel">Publish Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            Are you sure you want to publish this assignment? Once published, it will be visible to all students.
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-primary">Publish</button>
         </div>
      </div>
   </div>
</div>
<!-- Schedule Modal -->
<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <!-- modal-xl for wide table -->
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="scheduleModalLabel">Weekly Schedule - January 15-19, 2024</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="table-responsive">
               <table class="table table-bordered">
                  <thead class="table-primary">
                     <tr>
                        <th>Time</th>
                        <th>Monday<br><small>Jan 15</small></th>
                        <th>Tuesday<br><small>Jan 16</small></th>
                        <th>Wednesday<br><small>Jan 17</small></th>
                        <th>Thursday<br><small>Jan 18</small></th>
                        <th>Friday<br><small>Jan 19</small></th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td><strong>9:00 - 10:00</strong></td>
                        <td class="bg-light-primary">Database Systems<br><small>Room 301</small></td>
                        <td>-</td>
                        <td class="bg-light-success">Data Structures<br><small>Room 205</small></td>
                        <td>-</td>
                        <td class="bg-light-info">Web Development<br><small>Lab 1</small></td>
                     </tr>
                     <tr>
                        <td><strong>10:00 - 11:00</strong></td>
                        <td>-</td>
                        <td class="bg-light-warning">Advanced AI & ML<br><small>Room 401</small></td>
                        <td>-</td>
                        <td class="bg-light-primary">Database Systems<br><small>Room 301</small></td>
                        <td>-</td>
                     </tr>
                     <tr>
                        <td><strong>11:00 - 12:00</strong></td>
                        <td class="bg-light-success">Data Structures<br><small>Room 205</small></td>
                        <td>-</td>
                        <td class="bg-light-info">Web Development<br><small>Lab 1</small></td>
                        <td>-</td>
                        <td class="bg-light-warning">Advanced AI & ML<br><small>Room 401</small></td>
                     </tr>
                     <tr>
                        <td><strong>2:00 - 3:00</strong></td>
                        <td>-</td>
                        <td class="bg-light-info">Web Development<br><small>Lab 1</small></td>
                        <td class="bg-light-success">Data Structures<br><small>Room 205</small></td>
                        <td>-</td>
                        <td>-</td>
                     </tr>
                     <tr>
                        <td><strong>3:00 - 4:00</strong></td>
                        <td class="bg-light-warning">Advanced AI & ML<br><small>Room 401</small></td>
                        <td>-</td>
                        <td>-</td>
                        <td class="bg-light-info">Web Development<br><small>Lab 1</small></td>
                        <td class="bg-light-primary">Database Systems<br><small>Room 301</small></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<!-- Add Note Modal -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="addNoteModalLabel">Add New Note</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="addNoteForm">
               <div class="mb-3">
                  <label for="noteContent" class="form-label">Note</label>
                  <textarea class="form-control" id="noteContent" rows="5" required></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="saveNote()">Save Note</button>
         </div>
      </div>
   </div>
</div>
<!-- Edit Note Modal -->
<div class="modal fade" id="editNoteModal" tabindex="-1" aria-labelledby="editNoteModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editNoteModalLabel">Edit Note</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="editNoteForm">
               <input type="hidden" id="editNoteId"> <!-- Hidden field for note ID -->
               <div class="mb-3">
                  <label for="editNoteContent" class="form-label">Note</label>
                  <textarea class="form-control" id="editNoteContent" rows="5" required></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="updateNote()">Update Note</button>
         </div>
      </div>
   </div>
</div>
<!-- Submissions Modal -->
<div class="modal fade" id="submissionsModal" tabindex="-1" aria-labelledby="submissionsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="submissionsModalLabel">Assignment Submissions</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="table-responsive">
               <table class="table table-bordered table-hover">
                  <thead>
                     <tr>
                        <th>Student Name</th>
                        <th>Submission Date</th>
                        <th>Status</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>John Doe</td>
                        <td>Jan 15, 2024</td>
                        <td><span class="badge bg-success">Submitted</span></td>
                     </tr>
                     <tr>
                        <td>Jane Smith</td>
                        <td>Jan 16, 2024</td>
                        <td><span class="badge bg-success">Submitted</span></td>
                     </tr>
                     <tr>
                        <td>Mark Taylor</td>
                        <td>-</td>
                        <td><span class="badge bg-danger">Not Submitted</span></td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<script>
   // JavaScript functions for all the interactive features
   
   // Profile Management
   function saveProfile() {
       const formData = {
           fullName: document.getElementById('fullName').value,
           email: document.getElementById('email').value,
           phone: document.getElementById('phone').value,
           department: document.getElementById('department').value,
           address: document.getElementById('address').value
       };
       
       // Here you would typically send the data to your backend
       console.log('Saving profile:', formData);
       alert('Profile updated successfully!');
       
       // Close modal
       const modal = bootstrap.Modal.getInstance(document.getElementById('editProfileModal'));
       modal.hide();
   }
   
   // Password Management
   function togglePassword(fieldId) {
       const field = document.getElementById(fieldId);
       const button = field.nextElementSibling.querySelector('i');
       
       if (field.type === 'password') {
           field.type = 'text';
           button.classList.remove('fa-eye');
           button.classList.add('fa-eye-slash');
       } else {
           field.type = 'password';
           button.classList.remove('fa-eye-slash');
           button.classList.add('fa-eye');
       }
   }
   
   function changePassword() {
       const currentPassword = document.getElementById('currentPassword').value;
       const newPassword = document.getElementById('newPassword').value;
       const confirmPassword = document.getElementById('confirmPassword').value;
       
       if (!currentPassword || !newPassword || !confirmPassword) {
           alert('Please fill in all fields');
           return;
       }
       
       if (newPassword !== confirmPassword) {
           alert('New passwords do not match');
           return;
       }
       
       if (newPassword.length < 8) {
           alert('Password must be at least 8 characters long');
           return;
       }
       
       // Here you would typically send the data to your backend
       console.log('Changing password');
       alert('Password changed successfully!');
       
       // Clear form and close modal
       document.getElementById('changePasswordForm').reset();
       const modal = bootstrap.Modal.getInstance(document.getElementById('changePasswordModal'));
       modal.hide();
   }
   
   // Lecture Management
   function viewLecture(lectureId) {
       // Here you would typically fetch lecture details from backend
       console.log('Viewing lecture:', lectureId);
       alert('Opening lecture details for lecture ID: ' + lectureId);
   }
   
   function editLecture(lectureId) {
       // Here you would typically populate edit form with lecture data
       console.log('Editing lecture:', lectureId);
       alert('Opening edit form for lecture ID: ' + lectureId);
   }
   
   function saveLecture() {
       const formData = {
           title: document.getElementById('lectureTitle').value,
           course: document.getElementById('lectureCourse').value,
           date: document.getElementById('lectureDate').value,
           duration: document.getElementById('lectureDuration').value,
           description: document.getElementById('lectureDescription').value
       };
       
       if (!formData.title || !formData.course || !formData.date || !formData.duration) {
           alert('Please fill in all required fields');
           return;
       }
       
       // Here you would typically send the data to your backend
       console.log('Saving lecture:', formData);
       alert('Lecture saved successfully!');
       
       // Clear form and close modal
       document.getElementById('addLectureForm').reset();
       const modal = bootstrap.Modal.getInstance(document.getElementById('addLectureModal'));
       modal.hide();
   }
   
   // Assignment Management
   function saveAssignment() {
       const formData = {
           title: document.getElementById('assignmentTitle').value,
           course: document.getElementById('assignmentCourse').value,
           dueDate: document.getElementById('assignmentDueDate').value,
           points: document.getElementById('assignmentPoints').value,
           description: document.getElementById('assignmentDescription').value
       };
       
       if (!formData.title || !formData.course || !formData.dueDate || !formData.points || !formData.description) {
           alert('Please fill in all required fields');
           return;
       }
       
       // Here you would typically send the data to your backend
       console.log('Saving assignment:', formData);
       alert('Assignment created successfully!');
       
       // Clear form and close modal
       document.getElementById('addAssignmentForm').reset();
       const modal = bootstrap.Modal.getInstance(document.getElementById('addAssignmentModal'));
       modal.hide();
   }
   
   // Notes Management
   function saveNote() {
       const formData = {
           title: document.getElementById('noteTitle').value,
           content: document.getElementById('noteContent').value,
           category: document.getElementById('noteCategory').value
       };
       
       if (!formData.title || !formData.content) {
           alert('Please fill in all required fields');
           return;
       }
       
       // Here you would typically send the data to your backend
       console.log('Saving note:', formData);
       alert('Note saved successfully!');
       
       // Clear form and close modal
       document.getElementById('addNoteForm').reset();
       const modal = bootstrap.Modal.getInstance(document.getElementById('addNoteModal'));
       modal.hide();
   }
   
   function editNote(noteId) {
       // Here you would typically populate edit form with note data
       console.log('Editing note:', noteId);
       alert('Opening edit form for note ID: ' + noteId);
   }
   
   function deleteNote(noteId) {
       if (confirm('Are you sure you want to delete this note?')) {
           // Here you would typically send delete request to backend
           console.log('Deleting note:', noteId);
           alert('Note deleted successfully!');
       }
   }
   
   // Initialize tooltips and other Bootstrap components
   document.addEventListener('DOMContentLoaded', function() {
       // Initialize any tooltips
       var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
       var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
           return new bootstrap.Tooltip(tooltipTriggerEl);
       });
   });
</script>
<?php include "../include/footer.php";?>
<?php include "../include/script.php";?>
<script>
   function filterTable() {
     let from = document.getElementById('fromDate').value;
     let to = document.getElementById('toDate').value;
     let rows = document.querySelectorAll("#attendanceTable tbody tr");
   
     rows.forEach(row => {
       let date = row.cells[0].innerText;
       let rowDate = new Date(date);
       let fromDate = from ? new Date(from) : null;
       let toDate = to ? new Date(to) : null;
   
       if ((fromDate && rowDate < fromDate) || (toDate && rowDate > toDate)) {
         row.style.display = "none";
       } else {
         row.style.display = "";
       }
     });
   }
</script>