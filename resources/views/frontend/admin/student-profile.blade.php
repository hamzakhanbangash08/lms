@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body default-height">
    <div class="container-fluid">
        <div class="card profile-overview">
          <div class="card-body d-flex">
            <div class="clearfix">
               <div class="d-inline-block position-relative me-sm-4 me-3 mb-3 mb-lg-0">
                  <img src="../assets/images/user1.jpg" alt="" class="rounded-4 profile-avatar" />
                  <span class="fa fa-circle border border-3 border-white text-success position-absolute bottom-0 end-0 rounded-circle"></span>
               </div>
            </div>
            <div class="clearfix d-xl-flex flex-grow-1">
               <div class="clearfix pe-md-5">
                  <!-- Updated profile info for student -->
                  <h3 class="fw-semibold mb-1">Sarah Ahmed</h3>
                  <ul class="d-flex flex-wrap fs-6 align-items-center">
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-user me-1 fs-18"></i>Student ID: CS-2024-001</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-graduation-cap me-1 fs-18"></i>Computer Science - 6th Semester</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-envelope me-1 fs-18"></i>sarah.ahmed@student.edu.pk</li>
                  </ul>
                  <div class="d-md-flex d-none flex-wrap">
                     <!-- Updated stats for student metrics -->

                     <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">6</h3>
                           <span class="fs-14">Enrolled Courses</span>
                        </div>
                     </div>
                     <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M9 11H15M9 15H15M17 21H7C5.89543 21 5 20.1046 5 19V5C5 3.89543 5.89543 3 7 3H12.5858C12.851 3 13.1054 3.10536 13.2929 3.29289L19.7071 9.70711C19.8946 9.89464 20 10.149 20 10.4142V19C20 20.1046 19.1046 21 18 21H17Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">12</h3>
                           <span class="fs-14">Pending Assignments</span>
                        </div>
                     </div>
                  </div>
               </div>

            </div>
          </div>
          <div class="card-footer py-0 d-flex flex-wrap justify-content-between align-items-center px-0">
            <!-- Updated navigation tabs for student profile -->
            <ul class="nav nav-underline nav-underline-primary nav-underline-text-dark nav-underline-gap-x-0" id="tabMyProfileBottom" role="tablist">
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="classes-tab" data-bs-toggle="tab" data-bs-target="#classes" type="button" role="tab">Courses & Lectures</button>
               </li>
                <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="schedule-tab" data-bs-toggle="tab" data-bs-target="#schedule" type="button" role="tab">Schedule</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="assignments-tab" data-bs-toggle="tab" data-bs-target="#assignments" type="button" role="tab">Assignments</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">Attendance</button>
               </li>
              <!--  <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="forum-tab" data-bs-toggle="tab" data-bs-target="#forum" type="button" role="tab">Forum Discussions</button>
               </li> -->
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="results-tab" data-bs-toggle="tab" data-bs-target="#results" type="button" role="tab">Results</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="accounts-tab" data-bs-toggle="tab" data-bs-target="#accounts" type="button" role="tab">Accounts</button>
               </li>
            </ul>

          </div>
        </div>
        <!-- Complete tab content for student profile -->
        <div class="tab-content" id="tabContentMyProfileBottom">
         <!-- Overview Tab -->
         <div class="tab-pane fade show active" id="overview" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Student Information</h5>
                        <!-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                          <i class="fas fa-edit me-1"></i>Edit Profile
                        </button> -->
                     </div>
                     <div class="card-body">
                        <div class="row">
                           <div class="col-md-6">
                              <p><strong>Full Name:</strong> Sarah Ahmed</p>
                              <p><strong>Student ID:</strong> CS-2024-001</p>
                              <p><strong>Email:</strong> sarah.ahmed@student.edu.pk</p>
                              <p><strong>Phone:</strong> +92 300 1234567</p>
                              <p><strong>Date of Birth:</strong> March 15, 2002</p>
                              <p><strong>Gender :</strong> Male</p>
                           </div>
                           <div class="col-md-6">
                              <p><strong>Program:</strong> Bachelor of Computer Science</p>
                              <p><strong>Batch:</strong> 2023</p>
                              <p><strong>Year:</strong> 3rd Year</p>
                              <p><strong>Semester:</strong> 6th Semester</p>
                              <p><strong>Admission Date:</strong> September 2021</p>
                              <p><strong>Expected Graduation:</strong> June 2025</p>
                           </div>
                        </div>
                        <hr>
                        <div class="row">
                           <div class="col-md-6">
                              <h6 class="text-secondary mb-3">Academic Performance</h6>
                              <p><strong>Current GPA:</strong> 3.85/4.0</p>
                              <p><strong>Credit Hours Completed:</strong> 98/136</p>
                              <p><strong>Academic Standing:</strong> Good Standing</p>
                           </div>
                           <!-- <div class="col-md-6">
                              <h6 class="text-secondary mb-3">Contact Information</h6>
                              <p><strong>Address:</strong> House 45, Street 12, F-8/2, Islamabad</p>
                              <p><strong>Emergency Contact:</strong> Ahmad Ahmed (Father)</p>
                              <p><strong>Emergency Phone:</strong> +92 301 9876543</p>
                           </div> -->
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <!-- Merged Quick Stats, Upcoming Deadlines, and Quick Actions into one card -->
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Dashboard Overview</h5>
                     </div>
                     <div class="card-body">

                        <!-- Quick Actions Section -->
                        <h6 class="text-secondary mb-3">Quick Actions</h6>
                        <div class="d-grid gap-2">
                           <button class="btn btn-secondary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                              <i class="fas fa-user-edit me-1"></i> Edit Profile
                           </button>
                           <button class="btn btn-warning w-100 mb-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                              <i class="fas fa-key me-1"></i> Change Password
                           </button>
                           <!-- View Schedule Button -->
                           <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#scheduleModal">
                           <i class="fas fa-calendar me-2"></i>View Schedule
                           </button>
                        </div>
                        <hr>

                        <!-- Quick Stats Section -->
                        <h6 class="text-secondary mb-3">Quick Stats</h6>
                        <div class="d-flex justify-content-between mb-3">
                           <span>Attendance Rate:</span>
                           <strong class="text-success">94.5%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                           <span>Assignments Submitted:</span>
                           <strong class="text-info">28/30</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                           <span>Current Semester GPA:</span>
                           <strong class="text-primary">3.92</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                           <span>Fee Status:</span>
                           <strong class="text-success">Paid</strong>
                        </div>

                        <hr>

                        <!-- Upcoming Deadlines Section -->
                        <h6 class="text-secondary mb-3">Upcoming Deadlines</h6>
                        <div class="mb-3">
                           <small class="text-muted">Jan 20, 2024</small>
                           <p class="mb-1"><strong>Machine Learning Project</strong></p>
                           <span class="badge bg-danger">Due in 2 days</span>
                        </div>
                        <div class="mb-3">
                           <small class="text-muted">Jan 25, 2024</small>
                           <p class="mb-1"><strong>Database Assignment</strong></p>
                           <span class="badge bg-warning">Due in 7 days</span>
                        </div>
                        <div class="mb-4">
                           <small class="text-muted">Jan 30, 2024</small>
                           <p class="mb-1"><strong>Web Development Project</strong></p>
                           <span class="badge bg-info">Due in 12 days</span>
                        </div>


                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Classes & Lectures Tab -->
         <div class="tab-pane fade" id="classes" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Enrolled Courses</h5>
                     </div>
                     <div class="card-body">
                        <div class="row">
                           <!-- Class Card 1 -->
                           <div class="col-md-6 mb-4">
                              <div class="card ">
                                 <div class="card-body">
                                    <!-- Added dropdown for lectures/notes next to title -->
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                       <h6 class="fw-bold mb-0">Advanced AI & ML</h6>
                                       <div class="dropdown">
                                          <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                             <i class="fas fa-video me-1"></i> Resources
                                          </button>
                                          <ul class="dropdown-menu">
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('ai-ml', 'neural-networks')"><i class="fas fa-play me-2"></i>Neural Networks Lecture</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('ai-ml', 'deep-learning')"><i class="fas fa-play me-2"></i>Deep Learning Basics</a></li>
                                             <li><hr class="dropdown-divider"></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('ai-ml', 'all')"><i class="fas fa-download me-2"></i>Download All Notes</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('ai-ml', 'latest')"><i class="fas fa-file-pdf me-2"></i>Latest Notes</a></li>
                                          </ul>
                                       </div>
                                    </div>
                                    <p class="text-muted mb-1"><strong>Instructor:</strong> Dr. Ahsan Raza</p>
                                    <p class="text-muted mb-1"><strong>Schedule:</strong> Mon, Wed, Fri - 10:00 AM</p>
                                    <p class="text-muted mb-1"><strong>Room:</strong> 401</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                       <span class="badge bg-success">Active</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- Class Card 2 -->
                           <div class="col-md-6 mb-4">
                              <div class="card ">
                                 <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                       <h6 class="fw-bold  mb-0">Database Systems</h6>
                                       <div class="dropdown">
                                          <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                             <i class="fas fa-video me-1"></i> Resources
                                          </button>
                                          <ul class="dropdown-menu">
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('database', 'sql-basics')"><i class="fas fa-play me-2"></i>SQL Basics</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('database', 'normalization')"><i class="fas fa-play me-2"></i>Database Normalization</a></li>
                                             <li><hr class="dropdown-divider"></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('database', 'all')"><i class="fas fa-download me-2"></i>Download All Notes</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('database', 'latest')"><i class="fas fa-file-pdf me-2"></i>Latest Notes</a></li>
                                          </ul>
                                       </div>
                                    </div>
                                    <p class="text-muted mb-1"><strong>Instructor:</strong> Prof. Maria Khan</p>
                                    <p class="text-muted mb-1"><strong>Schedule:</strong> Tue, Thu - 2:00 PM</p>
                                    <p class="text-muted mb-1"><strong>Room:</strong> 301</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                       <span class="badge bg-success">Active</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- Class Card 3 -->
                           <div class="col-md-6 mb-4">
                              <div class="card ">
                                 <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                       <h6 class="fw-bold  mb-0">Web Development</h6>
                                       <div class="dropdown">
                                          <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                             <i class="fas fa-video me-1"></i> Resources
                                          </button>
                                          <ul class="dropdown-menu">
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('web-dev', 'react-basics')"><i class="fas fa-play me-2"></i>React Basics</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('web-dev', 'node-js')"><i class="fas fa-play me-2"></i>Node.js Introduction</a></li>
                                             <li><hr class="dropdown-divider"></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('web-dev', 'all')"><i class="fas fa-download me-2"></i>Download All Notes</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('web-dev', 'latest')"><i class="fas fa-file-pdf me-2"></i>Latest Notes</a></li>
                                          </ul>
                                       </div>
                                    </div>
                                    <p class="text-muted mb-1"><strong>Instructor:</strong> Mr. Ali Hassan</p>
                                    <p class="text-muted mb-1"><strong>Schedule:</strong> Mon, Wed - 3:00 PM</p>
                                    <p class="text-muted mb-1"><strong>Room:</strong> Lab 1</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                       <span class="badge bg-success">Active</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- Class Card 4 -->
                           <div class="col-md-6 mb-4">
                              <div class="card ">
                                 <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                       <h6 class="fw-bold  mb-0">Data Structures</h6>
                                       <div class="dropdown">
                                          <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                             <i class="fas fa-video me-1"></i> Resources
                                          </button>
                                          <ul class="dropdown-menu">
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('data-structures', 'binary-trees')"><i class="fas fa-play me-2"></i>Binary Trees</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="viewLecture('data-structures', 'algorithms')"><i class="fas fa-play me-2"></i>Sorting Algorithms</a></li>
                                             <li><hr class="dropdown-divider"></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('data-structures', 'all')"><i class="fas fa-download me-2"></i>Download All Notes</a></li>
                                             <li><a class="dropdown-item" href="#" onclick="downloadNotes('data-structures', 'latest')"><i class="fas fa-file-pdf me-2"></i>Latest Notes</a></li>
                                          </ul>
                                       </div>
                                    </div>
                                    <p class="text-muted mb-1"><strong>Instructor:</strong> Dr. Fatima Ali</p>
                                    <p class="text-muted mb-1"><strong>Schedule:</strong> Tue, Thu - 11:00 AM</p>
                                    <p class="text-muted mb-1"><strong>Room:</strong> 205</p>
                                    <div class="d-flex justify-content-between align-items-center">
                                       <span class="badge bg-success">Active</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Recent Lectures</h5>
                     </div>
                     <div class="card-body">
                        <div class="mb-3">
                           <h6 class="fw-bold">Neural Networks Basics</h6>
                           <small class="text-muted">Advanced AI & ML - Jan 15, 2024</small>
                           <div class="mt-2">
                              <button class="btn btn-sm btn-primary me-1">
                                 <i class="fas fa-play"></i> Watch
                              </button>
                              <button class="btn btn-sm btn-outline-secondary">
                                 <i class="fas fa-download"></i> Notes
                              </button>
                           </div>
                        </div>
                        <div class="mb-3">
                           <h6 class="fw-bold">SQL Joins & Queries</h6>
                           <small class="text-muted">Database Systems - Jan 14, 2024</small>
                           <div class="mt-2">
                              <button class="btn btn-sm btn-primary me-1">
                                 <i class="fas fa-play"></i> Watch
                              </button>
                              <button class="btn btn-sm btn-outline-secondary">
                                 <i class="fas fa-download"></i> Notes
                              </button>
                           </div>
                        </div>
                        <div>
                           <h6 class="fw-bold">React Components</h6>
                           <small class="text-muted">Web Development - Jan 13, 2024</small>
                           <div class="mt-2">
                              <button class="btn btn-sm btn-primary me-1">
                                 <i class="fas fa-play"></i> Watch
                              </button>
                              <button class="btn btn-sm btn-outline-secondary">
                                 <i class="fas fa-download"></i> Notes
                              </button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
          <!-- Schedule Tab -->
         <div class="tab-pane fade" id="schedule" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <!-- Removed add schedule button as requested -->
                  <h5 class="mb-0">Weekly Schedule - January 15-19, 2024</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-bordered">
                        <thead class="table-primary">
                           <tr>
                              <th>Time</th>
                              <!-- Added dates to schedule headers -->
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
            </div>
         </div>

         <!-- Assignments Tab -->
         <div class="tab-pane fade" id="assignments" role="tabpanel">
            <div class="card">
               <div class="card-header">
                  <h5 class="mb-0">My Assignments</h5>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-striped">
                        <thead>
                           <tr>
                              <th>Assignment</th>
                              <th>Course</th>
                              <th>Due Date</th>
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
                              <td><span class="badge bg-warning">Pending</span></td>
                              <td>
                                 <!-- Changed actions to dropdown with modals -->
                                 <div class="dropdown">
                                     <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal" onclick="loadAssignmentDetails('ml-project')">View</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal" onclick="loadSubmissionForm('ml-project')">Submit Assignment</a></li>

                                    </ul>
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
                              <td><span class="badge bg-success">Submitted</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal" onclick="loadAssignmentDetails('bst-project')">View</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewFeedbackModal" onclick="loadFeedback('bst-project')">View Feedback</a></li>

                                    </ul>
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
                               <td><span class="badge bg-warning">Pending</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal" onclick="loadAssignmentDetails('ecommerce-project')">View </a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal" onclick="loadSubmissionForm('ecommerce-project')">Submit Assignment</a></li>

                                    </ul>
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
                              <td><span class="badge bg-warning">Pending</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal" onclick="loadAssignmentDetails('db-project')">View</a></li>
                                       <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submitAssignmentModal" onclick="loadSubmissionForm('db-project')">Submit Assignment</a></li>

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

         <!-- Attendance Tab -->
         <div class="tab-pane fade" id="attendance" role="tabpanel">
            <div class="row">
               <div class="col-lg-4">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">My Attendance Overview</h5>
                     </div>
                     <div class="card-body">
                        <div class="text-center mb-4">
                           <h2 class="text-success">94.5%</h2>
                           <p class="mb-0">Overall Attendance Rate</p>
                        </div>
                        <div class="row text-center mb-4">
                           <div class="col-4">
                              <h5 class="text-success">142</h5>
                              <small>Present</small>
                           </div>
                           <div class="col-4">
                              <h5 class="text-danger">8</h5>
                              <small>Absent</small>
                           </div>
                           <div class="col-4">
                              <h5 class="text-warning">3</h5>
                              <small>Late</small>
                           </div>
                        </div>
                        <div class="progress mb-4">
                           <div class="progress-bar bg-success" style="width: 94.5%"></div>
                        </div>
                        <hr>
                        <h6 class="text-info mb-3">Course-wise Attendance</h6>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Advanced AI & ML:</span>
                           <strong class="text-success">96%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Database Systems:</span>
                           <strong class="text-success">95%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Web Development:</span>
                           <strong class="text-warning">92%</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                           <span>Data Structures:</span>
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
                        <div class="table-responsive">
                           <table class="table table-sm">
                              <thead>
                                 <tr>
                                    <th>Date</th>
                                    <th>Course</th>
                                    <th>Time</th>
                                    <th>Status</th>

                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>Jan 15, 2024</td>
                                    <td>Advanced AI & ML</td>
                                    <td>10:00 AM</td>
                                    <td><span class="badge bg-success">Present</span></td>

                                 </tr>
                                 <tr>
                                    <td>Jan 15, 2024</td>
                                    <td>Web Development</td>
                                    <td>3:00 PM</td>
                                    <td><span class="badge bg-success">Present</span></td>

                                 </tr>
                                 <tr>
                                    <td>Jan 14, 2024</td>
                                    <td>Database Systems</td>
                                    <td>2:00 PM</td>
                                    <td><span class="badge bg-warning">Late</span></td>
                                 </tr>
                                 <tr>
                                    <td>Jan 14, 2024</td>
                                    <td>Data Structures</td>
                                    <td>11:00 AM</td>
                                    <td><span class="badge bg-success">Present</span></td>
                                 </tr>
                                 <tr>
                                    <td>Jan 13, 2024</td>
                                    <td>Web Development</td>
                                    <td>3:00 PM</td>
                                    <td><span class="badge bg-danger">Absent</span></td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Forum Discussions Tab -->
         <!-- <div class="tab-pane fade" id="forum" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Course Discussions</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newDiscussionModal">
                           <i class="fas fa-plus"></i> New Discussion
                        </button>
                     </div>
                     <div class="card-body">
                        <div class="border-bottom pb-3 mb-3">
                           <div class="d-flex">

                              <div class="flex-grow-1">
                                 <h6 class="fw-bold mb-1">Help with Neural Network Implementation</h6>
                                 <small class="text-muted">Advanced AI & ML • Posted by John Doe • 2 hours ago</small>
                                 <p class="mt-2 mb-2">I'm having trouble implementing backpropagation in my neural network. Can someone help me understand the gradient calculation?</p>
                                 <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-primary me-2">
                                       <i class="fas fa-reply"></i> Reply (3)
                                    </button>
                                    <button class="btn btn-sm btn-outline-success me-2">
                                       <i class="fas fa-thumbs-up"></i> 5
                                    </button>
                                    <span class="badge bg-info">Active</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="border-bottom pb-3 mb-3">
                           <div class="d-flex">

                              <div class="flex-grow-1">
                                 <h6 class="fw-bold mb-1">Database Normalization Question</h6>
                                 <small class="text-muted">Database Systems • Posted by Jane Smith • 5 hours ago</small>
                                 <p class="mt-2 mb-2">What's the difference between 2NF and 3NF? I'm confused about the examples in the textbook.</p>
                                 <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-primary me-2">
                                       <i class="fas fa-reply"></i> Reply (7)
                                    </button>
                                    <button class="btn btn-sm btn-outline-success me-2">
                                       <i class="fas fa-thumbs-up"></i> 12
                                    </button>
                                    <span class="badge bg-success">Answered</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="border-bottom pb-3 mb-3">
                           <div class="d-flex">

                              <div class="flex-grow-1">
                                 <h6 class="fw-bold mb-1">React Hooks Best Practices</h6>
                                 <small class="text-muted">Web Development • Posted by Mike Johnson • 1 day ago</small>
                                 <p class="mt-2 mb-2">Can someone share best practices for using React hooks? Especially useEffect and useState.</p>
                                 <div class="d-flex align-items-center">
                                    <button class="btn btn-sm btn-outline-primary me-2">
                                       <i class="fas fa-reply"></i> Reply (15)
                                    </button>
                                    <button class="btn btn-sm btn-outline-success me-2">
                                       <i class="fas fa-thumbs-up"></i> 8
                                    </button>
                                    <span class="badge bg-success">Answered</span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">

                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Discussion Hub</h5>
                     </div>
                     <div class="card-body">
                        <h6 class="text-primary mb-3">My Discussions</h6>
                        <div class="mb-3">
                           <h6 class="fw-bold">Binary Search Tree Question</h6>
                           <small class="text-muted">Data Structures • 3 days ago</small>
                           <p class="small mt-1">Asked about BST deletion algorithm...</p>
                           <span class="badge bg-success">5 Replies</span>
                        </div>
                        <div class="mb-3">
                           <h6 class="fw-bold">CSS Grid Layout Help</h6>
                           <small class="text-muted">Web Development • 1 week ago</small>
                           <p class="small mt-1">Need help with responsive grid layout...</p>
                           <span class="badge bg-info">2 Replies</span>
                        </div>
                        <div class="mb-4">
                           <h6 class="fw-bold">Machine Learning Algorithms</h6>
                           <small class="text-muted">Advanced AI & ML • 2 weeks ago</small>
                           <p class="small mt-1">Comparison between different ML algorithms...</p>
                           <span class="badge bg-success">8 Replies</span>
                        </div>

                        <hr>

                        <h6 class="text-primary mb-3">Popular Topics</h6>
                        <div class="mb-2">
                           <span class="badge bg-primary me-1">#MachineLearning</span>
                           <span class="badge bg-success me-1">#Database</span>
                        </div>
                        <div class="mb-2">
                           <span class="badge bg-info me-1">#React</span>
                           <span class="badge bg-warning me-1">#DataStructures</span>
                        </div>
                        <div>
                           <span class="badge bg-secondary me-1">#Algorithms</span>
                           <span class="badge bg-dark me-1">#WebDev</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div> -->

         <!-- Results Tab -->
         <div class="tab-pane fade" id="results" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Academic Results</h5>
                     </div>
                     <div class="card-body">
                        <div class="table-responsive">
                           <table class="table table-striped">
                              <thead>
                                 <tr>
                                    <th>Course</th>
                                    <th>Assignment/Exam</th>
                                    <th>Grade</th>
                                    <th>Points</th>
                                    <th>Feedback</th>
                                    <th>Date</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>Advanced AI & ML</td>
                                    <td>Midterm Exam</td>
                                    <td><span class="badge bg-success">A</span></td>
                                    <td>92/100</td>
                                    <td>
                                       <!-- Added modal for viewing feedback -->
                                       <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#feedbackModal" onclick="loadDetailedFeedback('ai-midterm')">
                                          <i class="fas fa-comment"></i> View
                                       </button>
                                    </td>
                                    <td>Dec 15, 2023</td>
                                 </tr>
                                 <tr>
                                    <td>Database Systems</td>
                                    <td>SQL Assignment</td>
                                    <td><span class="badge bg-success">A+</span></td>
                                    <td>98/100</td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#feedbackModal" onclick="loadDetailedFeedback('db-sql')">
                                          <i class="fas fa-comment"></i> View
                                       </button>
                                    </td>
                                    <td>Jan 10, 2024</td>
                                 </tr>
                                 <tr>
                                    <td>Web Development</td>
                                    <td>Portfolio Project</td>
                                    <td><span class="badge bg-warning">B+</span></td>
                                    <td>85/100</td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#feedbackModal" onclick="loadDetailedFeedback('web-portfolio')">
                                          <i class="fas fa-comment"></i> View
                                       </button>
                                    </td>
                                    <td>Dec 20, 2023</td>
                                 </tr>
                                 <tr>
                                    <td>Data Structures</td>
                                    <td>Binary Tree Implementation</td>
                                    <td><span class="badge bg-success">A</span></td>
                                    <td>90/100</td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#feedbackModal" onclick="loadDetailedFeedback('ds-bst')">
                                          <i class="fas fa-comment"></i> View
                                       </button>
                                    </td>
                                    <td>Jan 18, 2024</td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <!-- Merged Academic Progress and Achievements into one card -->
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Academic Overview</h5>
                     </div>
                     <div class="card-body">
                        <!-- Academic Progress Section -->
                        <h6 class="text-secondary mb-3 ">Academic Progress</h6>
                        <div class="text-center mb-4">
                           <h2 class="text-primary">3.85</h2>
                           <p class="mb-0">Current GPA</p>
                        </div>
                        <div class="mb-3">
                           <div class="d-flex justify-content-between mb-1">
                              <span>Semester Progress</span>
                              <span>75%</span>
                           </div>
                           <div class="progress">
                              <div class="progress-bar bg-primary" style="width: 75%"></div>
                           </div>
                        </div>
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">Course-wise GPA</h6>
                           <div class="d-flex justify-content-between mb-1">
                              <span>Advanced AI & ML:</span>
                              <strong class="text-success">3.9</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-1">
                              <span>Database Systems:</span>
                              <strong class="text-success">4.0</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-1">
                              <span>Web Development:</span>
                              <strong class="text-warning">3.5</strong>
                           </div>
                           <div class="d-flex justify-content-between">
                              <span>Data Structures:</span>
                              <strong class="text-success">3.8</strong>
                           </div>
                        </div>

                        <hr>

                        <!-- Achievements Section -->
                        <h6 class="text-secondary mb-3">Achievements</h6>
                        <div class="mb-3">
                           <div class="d-flex align-items-center">
                              <i class="fas fa-trophy text-warning me-2"></i>
                              <div>
                                 <h6 class="mb-0">Dean's List</h6>
                                 <small class="text-muted">Fall 2023</small>
                              </div>
                           </div>
                        </div>
                        <div class="mb-3">
                           <div class="d-flex align-items-center">
                              <i class="fas fa-medal text-success me-2"></i>
                              <div>
                                 <h6 class="mb-0">Best Project Award</h6>
                                 <small class="text-muted">Database Systems</small>
                              </div>
                           </div>
                        </div>
                        <div>
                           <div class="d-flex align-items-center">
                              <i class="fas fa-star text-info me-2"></i>
                              <div>
                                 <h6 class="mb-0">Perfect Attendance</h6>
                                 <small class="text-muted">Spring 2023</small>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Accounts Tab -->
         <div class="tab-pane fade" id="accounts" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Fee Details</h5>
                     </div>
                     <div class="card-body">
                        <div class="table-responsive">
                           <table class="table table-striped">
                              <thead>
                                 <tr>
                                    <th>Semester</th>
                                    <th>Fee Type</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>Spring 2024</td>
                                    <td>Tuition Fee</td>
                                    <td>PKR 45,000</td>
                                    <td>Jan 31, 2024</td>
                                    <td><span class="badge bg-success">Paid</span></td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#receiptModal" onclick="loadReceipt('spring-2024-tuition')">
                                          <i class="fas fa-download"></i> Receipt
                                       </button>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>Spring 2024</td>
                                    <td>Lab Fee</td>
                                    <td>PKR 5,000</td>
                                    <td>Jan 31, 2024</td>
                                    <td><span class="badge bg-success">Paid</span></td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#receiptModal" onclick="loadReceipt('spring-2024-lab')">
                                          <i class="fas fa-download"></i> Receipt
                                       </button>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>Fall 2023</td>
                                    <td>Tuition Fee</td>
                                    <td>PKR 45,000</td>
                                    <td>Aug 31, 2023</td>
                                    <td><span class="badge bg-success">Paid</span></td>
                                    <td>
                                       <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#receiptModal" onclick="loadReceipt('fall-2023-tuition')">
                                          <i class="fas fa-download"></i> Receipt
                                       </button>
                                    </td>
                                 </tr>
                                 <tr>
                                    <td>Fall 2024</td>
                                    <td>Tuition Fee</td>
                                    <td>PKR 47,000</td>
                                    <td>Aug 31, 2024</td>
                                    <td><span class="badge bg-warning">Upcoming</span></td>
                                    <td>
                                       <!-- <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal" onclick="loadPaymentForm('fall-2024-tuition')">
                                          <i class="fas fa-credit-card"></i> Pay Now
                                       </button> -->
                                    </td>
                                 </tr>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <!-- Merged Payment Summary, Payment History, and Quick Actions into one card -->
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Payment Center</h5>
                     </div>
                     <div class="card-body">
                        <!-- Recent Payment Section -->
                           <h6 class="text-secondary mb-3">Recent Payment</h6>
                           <div class="text-center mb-4">
                              <h2 class="text-success">PKR 25,000</h2>
                              <p class="mb-0">Paid on: 12 Aug 2025</p>
                              <small class="text-muted">Transaction ID: TXN123456</small>
                     </div>

                        <div class="d-flex justify-content-between mb-3">
                           <span>Outstanding Balance:</span>
                           <strong class="text-success">PKR 0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                           <span>Next Payment Due:</span>
                           <strong class="text-warning">Aug 31, 2024</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                           <span>Payment Status:</span>
                           <strong class="text-success">Up to Date</strong>
                        </div>

                        <hr>

                         <!-- Quick Actions Section -->
                        <h6 class="text-secondary mb-3">Quick Actions</h6>
                        <div class="d-grid gap-2">
                           <!-- <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#paymentModal" onclick="loadPaymentForm('upcoming')">
                              <i class="fas fa-credit-card me-1"></i> Pay Now
                           </button> -->
                           <button class="btn btn-secondary w-100 mb-2" onclick="downloadAllReceipts()">
                              <i class="fas fa-download me-1"></i> Download All Receipts
                           </button>
                           <button class="btn btn-info w-100 mb-2" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal">
                              <i class="fas fa-history me-1"></i> View Full History
                           </button>

                        </div>
                        <hr>

                        <!-- Payment History Section -->
                        <h6 class="text-secondary mb-3">Payment History</h6>
                        <div class="mb-3">
                           <div class="d-flex justify-content-between">
                              <div>
                                 <h6 class="mb-0">Spring 2024 Tuition</h6>
                                 <small class="text-muted">Jan 25, 2024</small>
                              </div>
                              <strong class="text-success">PKR 45,000</strong>
                           </div>
                        </div>
                        <div class="mb-3">
                           <div class="d-flex justify-content-between">
                              <div>
                                 <h6 class="mb-0">Spring 2024 Lab Fee</h6>
                                 <small class="text-muted">Jan 25, 2024</small>
                              </div>
                              <strong class="text-success">PKR 5,000</strong>
                           </div>
                        </div>
                        <div class="mb-4">
                           <div class="d-flex justify-content-between">
                              <div>
                                 <h6 class="mb-0">Fall 2023 Tuition</h6>
                                 <small class="text-muted">Aug 28, 2023</small>
                              </div>
                              <strong class="text-success">PKR 45,000</strong>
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

<!-- Modals -->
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
                        <input type="text" class="form-control" id="fullName" value="Sarah Ahmed">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="sarah.ahmed@student.edu.pk">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phone" value="+92 300 1234567">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="dateOfBirth" class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" id="dateOfBirth" value="2002-03-15">
                     </div>
                  </div>
               </div>
               <div class="mb-3">
                  <label for="address" class="form-label">Address</label>
                  <textarea class="form-control" id="address" rows="3">House 45, Street 12, F-8/2, Islamabad</textarea>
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

<!-- Added Change Password Modal -->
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
                  <input type="password" class="form-control" id="currentPassword" required>
               </div>
               <div class="mb-3">
                  <label for="newPassword" class="form-label">New Password</label>
                  <input type="password" class="form-control" id="newPassword" required>
               </div>
               <div class="mb-3">
                  <label for="confirmPassword" class="form-label">Confirm New Password</label>
                  <input type="password" class="form-control" id="confirmPassword" required>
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

<!-- Added Assignment View Modal -->
<div class="modal fade" id="viewAssignmentModal" tabindex="-1" aria-labelledby="viewAssignmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="viewAssignmentModalLabel">Assignment Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" id="assignmentDetailsContent">
            <!-- Assignment details will be loaded here -->
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>

<!-- Added Assignment Submission Modal -->
<div class="modal fade" id="submitAssignmentModal" tabindex="-1" aria-labelledby="submitAssignmentModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="submitAssignmentModalLabel">Submit Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="submitAssignmentForm">
               <div class="mb-3">
                  <label for="assignmentFile" class="form-label">Upload Assignment File</label>
                  <input type="file" class="form-control" id="assignmentFile" accept=".pdf,.doc,.docx,.zip" required>
               </div>
               <div class="mb-3">
                  <label for="submissionComments" class="form-label">Comments (Optional)</label>
                  <textarea class="form-control" id="submissionComments" rows="3" placeholder="Add any comments about your submission..."></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="submitAssignment()">Submit Assignment</button>
         </div>
      </div>
   </div>
</div>

<!-- Added Feedback View Modal -->
<div class="modal fade" id="viewFeedbackModal" tabindex="-1" aria-labelledby="viewFeedbackModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="viewFeedbackModalLabel">Assignment Feedback</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" id="feedbackContent">
            <!-- Feedback content will be loaded here -->
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>

<!-- Added Detailed Feedback Modal for Results -->
<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="feedbackModalLabel">Detailed Feedback</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" id="detailedFeedbackContent">
            <!-- Detailed feedback content will be loaded here -->
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>

<!-- Added Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="paymentModalLabel">Make Payment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="paymentForm">
               <div class="mb-3">
                  <label for="paymentAmount" class="form-label">Amount</label>
                  <input type="text" class="form-control" id="paymentAmount" readonly>
               </div>
               <div class="mb-3">
                  <label for="paymentMethod" class="form-label">Payment Method</label>
                  <select class="form-select" id="paymentMethod" required>
                     <option value="">Select Payment Method</option>
                     <option value="card">Credit/Debit Card</option>
                     <option value="bank">Bank Transfer</option>
                     <option value="easypaisa">EasyPaisa</option>
                     <option value="jazzcash">JazzCash</option>
                  </select>
               </div>
               <div id="cardDetails" style="display: none;">
                  <div class="mb-3">
                     <label for="cardNumber" class="form-label">Card Number</label>
                     <input type="text" class="form-control" id="cardNumber" placeholder="1234 5678 9012 3456">
                  </div>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="mb-3">
                           <label for="expiryDate" class="form-label">Expiry Date</label>
                           <input type="text" class="form-control" id="expiryDate" placeholder="MM/YY">
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="mb-3">
                           <label for="cvv" class="form-label">CVV</label>
                           <input type="text" class="form-control" id="cvv" placeholder="123">
                        </div>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="processPayment()">Pay Now</button>
         </div>
      </div>
   </div>
</div>

<!-- Added Receipt Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="receiptModalLabel">Payment Receipt</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body" id="receiptContent">
            <!-- Receipt content will be loaded here -->
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-primary" onclick="downloadReceipt()">Download PDF</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
<!-- Added New Discussion Modal -->
<div class="modal fade" id="newDiscussionModal" tabindex="-1" aria-labelledby="newDiscussionModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="newDiscussionModalLabel">Start New Discussion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="newDiscussionForm">
               <div class="mb-3">
                  <label for="discussionCourse" class="form-label">Select Course</label>
                  <select class="form-select" id="discussionCourse" required>
                     <option value="">Choose a course...</option>
                     <option value="advanced-ai-ml">Advanced AI & ML</option>
                     <option value="database-systems">Database Systems</option>
                     <option value="web-development">Web Development</option>
                     <option value="data-structures">Data Structures</option>
                     <option value="software-engineering">Software Engineering</option>
                  </select>
               </div>
               <div class="mb-3">
                  <label for="discussionTitle" class="form-label">Discussion Title</label>
                  <input type="text" class="form-control" id="discussionTitle" placeholder="Enter a clear, descriptive title..." required>
               </div>
               <div class="mb-3">
                  <label for="discussionCategory" class="form-label">Category</label>
                  <select class="form-select" id="discussionCategory" required>
                     <option value="">Select category...</option>
                     <option value="question">Question</option>
                     <option value="discussion">General Discussion</option>
                     <option value="help">Help Needed</option>
                     <option value="announcement">Announcement</option>
                     <option value="resource">Resource Sharing</option>
                  </select>
               </div>
               <div class="mb-3">
                  <label for="discussionTags" class="form-label">Tags</label>
                  <input type="text" class="form-control" id="discussionTags" placeholder="Add tags separated by commas (e.g., javascript, react, hooks)">
                  <small class="form-text text-muted">Tags help others find your discussion easily</small>
               </div>
               <div class="mb-3">
                  <label for="discussionContent" class="form-label">Description</label>
                  <textarea class="form-control" id="discussionContent" rows="6" placeholder="Describe your question or topic in detail. Include any relevant code, error messages, or context..." required></textarea>
               </div>
               <div class="mb-3">
                  <label for="discussionAttachment" class="form-label">Attachment (Optional)</label>
                  <input type="file" class="form-control" id="discussionAttachment" accept=".pdf,.doc,.docx,.txt,.jpg,.png,.zip">
                  <small class="form-text text-muted">You can attach files, images, or documents related to your discussion</small>
               </div>
               <div class="mb-3">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" id="notifyReplies">
                     <label class="form-check-label" for="notifyReplies">
                        Notify me when someone replies to this discussion
                     </label>
                  </div>
               </div>

            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-danger" onclick="saveDraft()">Save as Draft</button>
            <button type="button" class="btn btn-primary" onclick="postDiscussion()">Post Discussion</button>
         </div>
      </div>
   </div>
</div>
<!-- Added Payment History Modal -->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1" aria-labelledby="paymentHistoryModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="paymentHistoryModalLabel">Complete Payment History</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="table-responsive">
               <table class="table table-striped">
                  <thead>
                     <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Receipt</th>
                     </tr>
                  </thead>
                  <tbody id="paymentHistoryTableBody">
                     <!-- Payment history will be loaded here -->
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
function changePassword() {
    const currentPassword = document.getElementById('currentPassword').value;
    const newPassword = document.getElementById('newPassword').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (newPassword !== confirmPassword) {
        alert('New passwords do not match!');
        return;
    }

    // Add password change logic here
    alert('Password changed successfully!');
    $('#changePasswordModal').modal('hide');
}

function loadAssignmentDetails(assignmentId) {
    // Load assignment details based on ID
    const content = document.getElementById('assignmentDetailsContent');
    content.innerHTML = `
        <h6>Assignment: Machine Learning Project</h6>
        <p><strong>Course:</strong> Advanced AI & ML</p>
        <p><strong>Due Date:</strong> January 20, 2024</p>
        <p><strong>Description:</strong> Build a classification model using Python and scikit-learn...</p>
        <p><strong>Requirements:</strong></p>
        <ul>
            <li>Use at least 3 different algorithms</li>
            <li>Compare performance metrics</li>
            <li>Submit code and report</li>
        </ul>
    `;
}

function loadSubmissionForm(assignmentId) {
    document.getElementById('submitAssignmentModalLabel').textContent = `Submit: ${assignmentId}`;
}

function submitAssignment() {
    const file = document.getElementById('assignmentFile').files[0];
    if (!file) {
        alert('Please select a file to upload');
        return;
    }

    // Add submission logic here
    alert('Assignment submitted successfully!');
    $('#submitAssignmentModal').modal('hide');
}

function loadFeedback(assignmentId) {
    const content = document.getElementById('feedbackContent');
    content.innerHTML = `
        <h6>Feedback for: Binary Tree Implementation</h6>
        <div class="alert alert-success">
            <strong>Grade: A (90/100)</strong>
        </div>
        <p><strong>Strengths:</strong></p>
        <ul>
            <li>Excellent implementation of BST operations</li>
            <li>Good code structure and comments</li>
            <li>Proper error handling</li>
        </ul>
        <p><strong>Areas for Improvement:</strong></p>
        <ul>
            <li>Could optimize the deletion algorithm</li>
            <li>Add more test cases</li>
        </ul>
    `;
}

function loadDetailedFeedback(resultId) {
    const content = document.getElementById('detailedFeedbackContent');
    content.innerHTML = `
        <h6>Detailed Feedback: AI Midterm Exam</h6>
        <div class="alert alert-success">
            <strong>Grade: A (92/100)</strong>
        </div>
        <p><strong>Question-wise Breakdown:</strong></p>
        <ul>
            <li>Neural Networks (25/25) - Excellent understanding</li>
            <li>Machine Learning Algorithms (23/25) - Good analysis</li>
            <li>Deep Learning (22/25) - Minor conceptual gaps</li>
            <li>Practical Implementation (22/25) - Well executed</li>
        </ul>
        <p><strong>Overall Comments:</strong> Strong performance with solid understanding of core concepts.</p>
    `;
}

function loadPaymentForm(feeId) {
    document.getElementById('paymentAmount').value = 'PKR 47,000';

    document.getElementById('paymentMethod').addEventListener('change', function() {
        const cardDetails = document.getElementById('cardDetails');
        if (this.value === 'card') {
            cardDetails.style.display = 'block';
        } else {
            cardDetails.style.display = 'none';
        }
    });
}

function processPayment() {
    const method = document.getElementById('paymentMethod').value;
    if (!method) {
        alert('Please select a payment method');
        return;
    }

    // Add payment processing logic here
    alert('Payment processed successfully!');
    $('#paymentModal').modal('hide');
}

function loadReceipt(receiptId) {
    const content = document.getElementById('receiptContent');
    content.innerHTML = `
        <div class="text-center mb-4">
            <h4>Payment Receipt</h4>
            <p>University Name</p>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Student Name:</strong> Sarah Ahmed</p>
                <p><strong>Student ID:</strong> CS-2024-001</p>
                <p><strong>Receipt No:</strong> RCP-2024-001</p>
            </div>
            <div class="col-md-6">
                <p><strong>Date:</strong> January 25, 2024</p>
                <p><strong>Amount:</strong> PKR 45,000</p>
                <p><strong>Method:</strong> Bank Transfer</p>
            </div>
        </div>
        <hr>
        <p><strong>Description:</strong> Spring 2024 Tuition Fee</p>
        <div class="text-center mt-4">
            <p class="text-success"><strong>PAID</strong></p>
        </div>
    `;
}

function downloadReceipt() {
    // Add PDF download logic here
    alert('Receipt downloaded successfully!');
}

function downloadAllReceipts() {
    // Add bulk download logic here
    alert('All receipts downloaded successfully!');
}

</script>

@endsection
