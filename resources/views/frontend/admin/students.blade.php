@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
               <h4 class="heading mb-0">Students</h4>
            </div>
            <div class="d-flex align-items-center">
               <!-- Toggle Filters -->
               <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addStudentOffcanvas" aria-controls="addStudentOffcanvas">
               <i class="fas fa-plus me-1"></i> Add Student
               </button>

               <ul class="nav nav-pills mix-chart-tab user-m-tabe" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link active" data-series="colm" id="pills-colm-tab" data-bs-toggle="pill" data-bs-target="#pills-colm" type="button" role="tab" aria-selected="false">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                           <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                              <rect x="0" y="0" width="24" height="24"/>
                              <path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z" fill="#000000"/>
                              <path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z" fill="#000000" opacity="0.3"/>
                           </g>
                        </svg>
                     </button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" data-series="list" id="pills-week-tab" data-bs-toggle="pill" data-bs-target="#pills-list" type="button" role="tab" aria-selected="true">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                           <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                              <rect x="0" y="0" width="24" height="24"/>
                              <rect fill="#000000" opacity="0.3" x="4" y="4" width="4" height="4" rx="1"/>
                              <path d="M5,10 L7,10 C7.55228475,10 8,10.4477153 8,11 L8,13 C8,13.5522847 7.55228475,14 7,14 L5,14 C4.44771525,14 4,13.5522847 4,13 L4,11 C4,10.4477153 4.44771525,10 5,10 Z M11,4 L13,4 C13.5522847,4 14,4.44771525 14,5 L14,7 C14,7.55228475 13.5522847,8 13,8 L11,8 C10.4477153,8 10,7.55228475 10,7 L10,5 C10,4.44771525 10.4477153,4 11,4 Z M11,10 L13,10 C13.5522847,10 14,10.4477153 14,11 L14,13 C14,13.5522847 13.5522847,14 13,14 L11,14 C10.4477153,14 10,13.5522847 10,13 L10,11 C10,10.4477153 10.4477153,10 11,10 Z M17,4 L19,4 C19.5522847,4 20,4.44771525 20,5 L20,7 C20,7.55228475 19.5522847,8 19,8 L17,8 C16.4477153,8 16,7.55228475 16,7 L16,5 C16,4.44771525 16.4477153,4 17,4 Z M17,10 L19,10 C19.5522847,10 20,10.4477153 20,11 L20,13 C20,13.5522847 19.5522847,14 19,14 L17,14 C16.4477153,14 16,13.5522847 16,13 L16,11 C16,10.4477153 16.4477153,10 17,10 Z M5,16 L7,16 C7.55228475,16 8,16.4477153 8,17 L8,19 C8,19.5522847 7.55228475,20 7,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,17 C4,16.4477153 4.44771525,16 5,16 Z M11,16 L13,16 C13.5522847,16 14,16.4477153 14,17 L14,19 C14,19.5522847 13.5522847,20 13,20 L11,20 C10.4477153,20 10,19.5522847 10,19 L10,17 C10,16.4477153 10.4477153,16 11,16 Z M17,16 L19,16 C19.5522847,16 20,16.4477153 20,17 L20,19 C20,19.5522847 19.5522847,20 19,20 L17,20 C16.4477153,20 16,19.5522847 16,19 L16,17 C16,16.4477153 16.4477153,16 17,16 Z" fill="#000000"/>
                           </g>
                        </svg>
                     </button>
                  </li>
               </ul>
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
                        <option>Urdu</option>
                        <option>English</option>
                     </select>
                  </div>
                  <!-- Program Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Programs</option>
                        <option value="Bachelor">Bachelor Programs (4 years)</option>
                        <option value="Master">Master Programs</option>
                        <option value="DAE">DAE Programs (3 years)</option>
                        <option value="Short">Short Technical/Skill Courses (6 months)</option>
                     </select>
                  </div>
                  <!-- Year / Batch Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Batches</option>
                        <option>2020</option>
                        <option>2021</option>
                        <option>2022</option>
                        <option>2023</option>
                     </select>
                  </div>
                  <!-- Status Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-user-tag me-1"></i> Status</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                        <option>Graduated</option>
                        <option>Suspended</option>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="col-xl-12 active-p">
         <div class="tab-content" id="pills-tabContent">
            <!-- Card View -->
            <div class="tab-pane fade" id="pills-list" role="tabpanel">
               <div class="row">
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Ali Raza</h4>
                                 <small class="text-muted">Student ID: BBSU-CS-2021-001</small><br>
                                 <small class="text-primary">ali.raza@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">6</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">72</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">3</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BS Computer Science</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>3rd Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>15 Aug 2021</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(1)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(1, 'Ali Raza')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Student Card 2 -->
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/user1.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Sara Ahmed</h4>
                                 <small class="text-muted">Student ID: BBSU-EE-2020-004</small><br>
                                 <small class="text-primary">sara.ahmed@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">7</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">80</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">5</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BS Electrical Engineering</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>4th Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>10 Sep 2020</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(2)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(2, 'Sara Ahmed')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Student Card 3 -->
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Hassan Ali</h4>
                                 <small class="text-muted">Student ID: BBSU-ME-2021-009</small><br>
                                 <small class="text-primary">hassan.ali@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">5</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">60</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">2</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BS Mechanical Engineering</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>2nd Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>5 Oct 2021</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(3)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(3, 'Hassan Ali')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Student Card 4 -->
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/profile/friends/f3.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Noor Fatima</h4>
                                 <small class="text-muted">Student ID: BBSU-IT-2022-003</small><br>
                                 <small class="text-primary">noor.fatima@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">6</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">50</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">1</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BS Information Technology</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>1st Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>20 Sep 2022</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(4)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(4, 'Noor Fatima')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Student Card 5 -->
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Usman Tariq</h4>
                                 <small class="text-muted">Student ID: BBSU-BBA-2020-005</small><br>
                                 <small class="text-primary">usman.tariq@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">8</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">90</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">4</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BBA</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>4th Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>1 Oct 2020</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(5)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(5, 'Usman Tariq')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- Student Card 6 -->
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="../assets/images/profile/friends/f2.jpg" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">Ayesha Khan</h4>
                                 <small class="text-muted">Student ID: BBSU-BSSE-2023-002</small><br>
                                 <small class="text-primary">ayesha.khan@student.bbsutsd.edu.pk</small>
                              </div>
                              <ul class="card__info">
                                 <li>
                                    <span class="card__info__stats">5</span>
                                    <span>Enrolled Courses</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">45</span>
                                    <span>Credits</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">2</span>
                                    <span>Projects</span>
                                 </li>
                              </ul>
                              <ul class="post-pos">
                                 <li>
                                    <span class="card__info__stats">Department: </span>
                                    <span>BS Software Engineering</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>1st Year</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>12 Sep 2023</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent(6)">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent(6, 'Ayesha Khan')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Table View -->
            <div class="tab-pane fade show active" id="pills-colm" role="tabpanel" aria-labelledby="pills-colm-tab">
               <div class="card">
                  <div class="card-body px-0">
                     <div class="table-responsive active-projects user-tbl dt-filter">
                        <table id="student-tbl" class="table shorting">
                           <thead>
                              <tr>
                                 <th>
                                    <div class="form-check custom-checkbox ms-0">
                                       <input type="checkbox" class="form-check-input" id="checkAllStudents" required="">
                                       <label class="form-check-label" for="checkAllStudents"></label>
                                    </div>
                                 </th>
                                 <th>Student Name</th>
                                 <th>Father Name</th>
                                 <th>Department</th>
                                 <th>Batch</th>
                                 <th>Program</th>
                                 <th>Semester</th>
                                 <th>Contact</th>
                                 <th>Status</th>
                                 <th>Action</th>
                              </tr>
                           </thead>
                           <tbody>
                              <!-- Student 1 -->
                              <tr>
                                 <td>
                                    <div class="form-check custom-checkbox">
                                       <input type="checkbox" class="form-check-input" id="stuCheck1" required="">
                                       <label class="form-check-label" for="stuCheck1"></label>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <img src="../assets/images/profile/friends/f4.jpg" class="avatar rounded-circle" alt="">
                                       <div class="ms-2">
                                          <a href="student-profile.php" class="text-decoration-none">
                                             <p class="mb-0">Ali Raza</p>
                                          </a>
                                          <small class="text-muted">Student ID: BBSU-CS-101</small><br>
                                          <small class="text-primary">ali.raza@bbsutsd.edu.pk</small>
                                       </div>
                                    </div>
                                 </td>
                                 <td> Muhammad Raza</td>
                                 <td>Computer Science</td>
                                 <td>2017-2021</td>
                                 <td>Bachelor Program</td>
                                 <td>6th</td>
                                 <td>+92-300-9876543</td>
                                 <td>
                                    <span class="badge badge-primary light border-0">
                                    Active <i class="fa fa-check-circle me-1"></i>
                                    </span>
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
                                          <a class="dropdown-item" href="student-profile.php">View</a>
                                          <a class="dropdown-item"
                                             href="javascript:void(0);" onclick="editStudent(1)">
                                          Edit
                                          </a>
                                          <a class="dropdown-item" href="javascript:void(0);" onclick="deleteStudent(1, 'Ali Raza')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                              <!-- Student 2 -->
                              <tr>
                                 <td>
                                    <div class="form-check custom-checkbox">
                                       <input type="checkbox" class="form-check-input" id="stuCheck2" required="">
                                       <label class="form-check-label" for="stuCheck2"></label>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <img src="../assets/images/user1.jpg" class="avatar rounded-circle" alt="">
                                       <div class="ms-2">
                                          <a href="student-profile.php" class="text-decoration-none">
                                             <p class="mb-0">Sara Khan</p>
                                          </a>
                                          <small class="text-muted">Student ID: BBSU-EE-102</small><br>
                                          <small class="text-primary">sara.khan@bbsutsd.edu.pk</small>
                                       </div>
                                    </div>
                                 </td>
                                 <td>Ali Nawaz</td>
                                 <td>Petroleum</td>
                                 <td>2018-2021</td>
                                 <td>DAE Program</td>
                                 <td>4th</td>
                                 <td>+92-301-7654321</td>
                                 <td>
                                    <span class="badge badge-primary light border-0">
                                    Active <i class="fa fa-check-circle me-1"></i>
                                    </span>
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
                                          <a class="dropdown-item" href="student-profile.php">View</a>
                                          <a class="dropdown-item"
                                             href="javascript:void(0);"
                                             onclick="editStudent(2)">
                                          Edit
                                          </a>
                                          <a class="dropdown-item" href="javascript:void(0);" onclick="deleteStudent(2, 'Sara Khan')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                              <!-- Student 3 -->
                              <tr>
                                 <td>
                                    <div class="form-check custom-checkbox">
                                       <input type="checkbox" class="form-check-input" id="stuCheck3" required="">
                                       <label class="form-check-label" for="stuCheck3"></label>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <img src="../assets/images/profile/friends/f4.jpg" class="avatar rounded-circle" alt="">
                                       <div class="ms-2">
                                          <a href="student-profile.php" class="text-decoration-none">
                                             <p class="mb-0">Hassan Ali</p>
                                          </a>
                                          <small class="text-muted">Student ID: BBSU-ME-103</small><br>
                                          <small class="text-primary">hassan.ali@bbsutsd.edu.pk</small>
                                       </div>
                                    </div>
                                 </td>
                                 <td>Nawaz Ahmad</td>
                                 <td> Artificial Intelligence</td>
                                 <td>2023-2025</td>
                                 <td>Master Programs</td>
                                 <td>2nd</td>
                                 <td>+92-302-5432109</td>
                                 <td>
                                    <span class="badge badge-warning light border-0">
                                    On Leave <i class="fas fa-clock me-1"></i>
                                    </span>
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
                                          <a class="dropdown-item" href="student-profile.php">View</a>
                                          <a class="dropdown-item"
                                             href="javascript:void(0);"
                                             onclick="editStudent(3)">
                                          Edit
                                          </a>
                                          <a class="dropdown-item" href="javascript:void(0);" onclick="deleteStudent(3, 'Hassan Ali')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                              <!-- Repeat more students up to 6 -->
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
<!-- Add Student Off-canvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addStudentOffcanvas" aria-labelledby="addStudentOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addStudentOffcanvasLabel">Add New Student</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <!-- Step Navigation -->
      <div class="step-nav mb-4">
         <div class="d-flex justify-content-between align-items-center position-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>

            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Enrollment</div>
            </div>
         </div>
      </div>
      <form id="addStudentForm">
         <!-- Step 1: Personal Information -->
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
                  <label class="form-label">CNIC / B-Form *</label>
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
                     <option value="Other">Other</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Blood Group</label>
                  <select class="form-control" id="bloodGroup">
                     <option value="">Select Blood Group</option>
                     <option value="A+">A+</option>
                     <option value="A-">A-</option>
                     <option value="B+">B+</option>
                     <option value="B-">B-</option>
                     <option value="O+">O+</option>
                     <option value="O-">O-</option>
                     <option value="AB+">AB+</option>
                     <option value="AB-">AB-</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Contact Number *</label>
                  <input type="tel" class="form-control" id="contact" placeholder="+92-300-1234567" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" class="form-control" id="email" placeholder="student@bbsutsd.edu.pk">
               </div>
            </div>
         </div>

         <!-- Step 4: Enrollment Information -->
         <div class="step-content" id="step-2">
            <h6 class="mb-3">Enrollment Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Select Background *</label>
                  <select class="form-control" id="background" required>
                  <option value="">Select Background</option>
                  <option value="fsc_free_medical">FSC- Pre Medical </option>
                  <option value="fsc_free_engineering">FSC- Pre Engineering </option>
                  <option value="ics">ICS</option>
                  <option value="icom">I-Com</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Program *</label>
                  <select class="form-control" id="program" required>
                     <option value="">Select Program</option>
                     <option value="Bachelor">Bachelor Programs (4 years)</option>
                     <option value="Master">Master Programs</option>
                     <option value="DAE">DAE Programs (3 years)</option>
                     <option value="Short">Short Technical/Skill Courses (6 months)</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Batch *</label>
                  <select class="form-control" id="batch" required>
                     <option value="">Select Batch</option>
                     <option value="Bachelor">2025</option>
                     <option value="Master">2026</option>
                     <option value="DAE">2027</option>
                     <option value="Short">2028</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Department/Subject *</label>
                  <select class="form-control" id="department" required>
                     <option value="">Select Department/Subject</option>
                     <!-- Bachelor Programs -->
                     <optgroup label="Bachelor Programs (4 years)">
                        <option value="Civil Engineering">Civil Engineering</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Robotics & AI Engineering Technology">Robotics & AI Engineering Technology</option>
                        <option value="B.Sc. in Computer Science">B.Sc. in Computer Science</option>
                        <option value="Artificial Intelligence">Artificial Intelligence</option>
                        <option value="English">English</option>
                        <option value="Physics">Physics</option>
                     </optgroup>
                     <!-- DAE Programs -->
                     <optgroup label="DAE Programs (3 years)">
                        <option value="Civil">Civil</option>
                        <option value="Electrical">Electrical</option>
                        <option value="Mechanical">Mechanical</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Petroleum">Petroleum</option>
                        <option value="Computer IT">Computer IT</option>
                        <option value="Refrigeration & AC">Refrigeration & AC</option>
                        <option value="Auto Diesel Tech">Auto Diesel Tech</option>
                     </optgroup>
                     <!-- Short Courses -->
                     <optgroup label="Short Technical/Skill Courses (6 months)">
                        <option value="Auto CAD">Auto CAD</option>
                        <option value="Motor Cycle Mechanic">Motor Cycle Mechanic</option>
                        <option value="Solar Technician">Solar Technician</option>
                        <option value="Welding & Carpentry">Welding & Carpentry</option>
                        <option value="Mobile Repair">Mobile Repair</option>
                        <option value="Food Packaging">Food Packaging</option>
                        <option value="Electrician">Electrician</option>
                        <option value="Others">Others</option>
                     </optgroup>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Student ID *</label>
                  <input type="text" class="form-control" id="studentId" placeholder="BBSU-CS-2025-001" required>
               </div>
               <div class="col-9 mb-3">
                  <label class="form-label">Admission Date *</label>
                  <input type="date" class="form-control" id="admissionDate" required>
               </div>
               <div class="col-3 my-auto pt-3">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                     <label class="form-check-label" for="flexCheckDefault">
                        Late Addmission
                     </label>
                  </div>
               </div>
               <div class="col-12 mb-3" id="admissionDateDiv" style="display: none;">
               <label class="form-label">Class Start Date *</label>
               <input type="date" class="form-control start-date" id="admissionDate" required>
               </div>

               <div class="col-6 mb-3">
                  <label class="form-label">Semester</label>
                  <select class="form-control" id="semester">
                     <option value="">Select Semester</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="6">6</option>
                     <option value="7">7</option>
                     <option value="8">8</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="status">
                     <option value="Active">Active</option>
                     <option value="On Leave">On Leave</option>
                     <option value="Graduated">Graduated</option>
                     <option value="Dropped">Dropped</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Navigation Buttons -->
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="prevBtn" onclick="changeStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">Save Student</button>
         </div>
      </form>
   </div>
</div>
<!-- End Add Student Off-canvas -->
<!-- Edit Student Off-canvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editStudentOffcanvas" aria-labelledby="editStudentOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editStudentOffcanvasLabel">Edit Student</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <!-- Step Navigation -->
      <div class="step-nav mb-4">
         <div class="d-flex justify-content-between align-items-center position-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>
            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Enrollment</div>
            </div>
         </div>
      </div>
      <form id="editStudentForm">
         <!-- Step 1: Personal Information -->
         <div class="step-content active" id="edit-step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" id="editProfilePicture" accept="image/*">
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
                  <label class="form-label">CNIC / B-Form *</label>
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
                     <option value="Other">Other</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Blood Group</label>
                  <select class="form-control" id="editBloodGroup">
                     <option value="">Select Blood Group</option>
                     <option value="A+">A+</option>
                     <option value="A-">A-</option>
                     <option value="B+">B+</option>
                     <option value="B-">B-</option>
                     <option value="O+">O+</option>
                     <option value="O-">O-</option>
                     <option value="AB+">AB+</option>
                     <option value="AB-">AB-</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Contact Number *</label>
                  <input type="tel" class="form-control" id="editContact" placeholder="+92-300-1234567" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" class="form-control" id="editEmail" placeholder="student@bbsutsd.edu.pk">
               </div>
            </div>
         </div>



         <!-- Step 4: Enrollment Information -->
         <div class="step-content" id="edit-step-2">
            <h6 class="mb-3">Enrollment Information</h6>
            <div class="row">
            <div class="col-12 mb-3">
            <label class="form-label">Select Background *</label>
            <select class="form-control" id="background" required>
            <option value="">Select Background</option>
            <option value="fsc_free_medical">FSC- Pre Medical </option>
            <option value="fsc_free_engineering">FSC- Pre Engineering </option>
            <option value="ics">ICS</option>
            <option value="icom">I-Com</option>
            </select>
         </div>
               <!-- Program Dropdown -->
               <div class="col-12 mb-3">
                  <label class="form-label">Select Program *</label>
                  <select class="form-control" id="editProgram" required>
                     <option value="">Select Program</option>
                     <option value="Bachelor">Bachelor Programs (4 years)</option>
                     <option value="Master">Master Programs</option>
                     <option value="DAE">DAE Programs (3 years)</option>
                     <option value="Short">Short Technical/Skill Courses (6 months)</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Intended Batch *</label>
                  <select class="form-control" id="editBatch" required>
                     <option value="">Select Batch</option>
                     <option value="Bachelor">2025</option>
                     <option value="Master">2026</option>
                     <option value="DAE">2027</option>
                     <option value="Short">2028</option>
                  </select>
               </div>
               <!-- Department/Subject Dropdown -->
               <div class="col-12 mb-3">
                  <label class="form-label">Intended Department/Subject *</label>
                  <select class="form-control" id="editDepartment" required>
                     <option value="">Select Department/Subject</option>
                     <!-- Bachelor Programs -->
                     <optgroup label="Bachelor Programs (4 years)">
                        <option value="Civil Engineering">Civil Engineering</option>
                        <option value="Electrical Engineering">Electrical Engineering</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Robotics & AI Engineering Technology">Robotics & AI Engineering Technology</option>
                        <option value="B.Sc. in Computer Science">B.Sc. in Computer Science</option>
                        <option value="Artificial Intelligence">Artificial Intelligence</option>
                        <option value="English">English</option>
                        <option value="Physics">Physics</option>
                     </optgroup>
                     <!-- Master Programs -->
                     <optgroup label="Master Programs">
                        <option value="MBA">MBA</option>
                        <option value="M.Sc. Computer Science">M.Sc. Computer Science</option>
                        <option value="M.Sc. Electrical Engineering">M.Sc. Electrical Engineering</option>
                        <option value="M.A. English">M.A. English</option>
                        <option value="M.Sc. Physics">M.Sc. Physics</option>
                     </optgroup>
                     <!-- DAE Programs -->
                     <optgroup label="DAE Programs (3 years)">
                        <option value="Civil">Civil</option>
                        <option value="Electrical">Electrical</option>
                        <option value="Mechanical">Mechanical</option>
                        <option value="Electronics">Electronics</option>
                        <option value="Petroleum">Petroleum</option>
                        <option value="Computer IT">Computer IT</option>
                        <option value="Refrigeration & AC">Refrigeration & AC</option>
                        <option value="Auto Diesel Tech">Auto Diesel Tech</option>
                     </optgroup>
                     <!-- Short Technical Courses -->
                     <optgroup label="Short Technical/Skill Courses (6 months)">
                        <option value="Auto CAD">Auto CAD</option>
                        <option value="Motor Cycle Mechanic">Motor Cycle Mechanic</option>
                        <option value="Solar Technician">Solar Technician</option>
                        <option value="Welding & Carpentry">Welding & Carpentry</option>
                        <option value="Mobile Repair">Mobile Repair</option>
                        <option value="Food Packaging">Food Packaging</option>
                        <option value="Electrician">Electrician</option>
                        <option value="Others">Others</option>
                     </optgroup>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Student ID *</label>
                  <input type="text" class="form-control" id="editStudentId" required>
               </div>
               <div class="col-9 mb-3">
                  <label class="form-label">Admission Date *</label>
                  <input type="date" class="form-control" id="editAdmissionDate" required>
               </div>
               <div class="col-3 my-auto pt-3">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" value="" id="lateAdmission">
                     <label class="form-check-label" for="lateAdmission">
                           Late Admission
                     </label>
                  </div>
               </div>
               <div class="col-12" id="dateInputContainer" style="display:none;">
                  <label class="form-label">Class Start Date *</label>
                  <input type="date" class="form-control start-date" id="admissionDate" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Semester</label>
                  <select class="form-control" id="editSemester">
                     <option value="">Select Semester</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="6">6</option>
                     <option value="7">7</option>
                     <option value="8">8</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="editStatus">
                     <option value="Active">Active</option>
                     <option value="On Leave">On Leave</option>
                     <option value="Graduated">Graduated</option>
                     <option value="Dropped">Dropped</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Navigation Buttons -->
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="editPrevBtn" onclick="changeEditStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="editNextBtn" onclick="changeEditStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="editSubmitBtn" style="display: none;">Save Changes</button>
         </div>
      </form>
   </div>
</div>
<!-- End Edit Student Off-canvas -->
@endsection
<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   let currentStep = 1;
   let currentEditStep = 1;

   // Function to change steps in add form
   function changeStep(direction) {
       const totalSteps = 2;
       const newStep = currentStep + direction;

       if (newStep < 1 || newStep > totalSteps) return;

       // Hide current step
       document.getElementById(`step-${currentStep}`).classList.remove('active');
       document.querySelector(`#addStudentOffcanvas [data-step="${currentStep}"]`).classList.remove('active');

       // Show new step
       currentStep = newStep;
       document.getElementById(`step-${currentStep}`).classList.add('active');
       document.querySelector(`#addStudentOffcanvas [data-step="${currentStep}"]`).classList.add('active');

       // Update navigation buttons
       document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'block';
       document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'block';
       document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'block' : 'none';

       // Mark completed steps
       for (let i = 1; i < currentStep; i++) {
           document.querySelector(`#addStudentOffcanvas [data-step="${i}"]`).classList.add('completed');
       }
   }

   // Function to change steps in edit form
   function changeEditStep(direction) {
       const totalSteps = 2;
       const newStep = currentEditStep + direction;

       if (newStep < 1 || newStep > totalSteps) return;

       // Hide current step
       document.getElementById(`edit-step-${currentEditStep}`).classList.remove('active');
       document.querySelector(`#editStudentOffcanvas [data-step="${currentEditStep}"]`).classList.remove('active');

       // Show new step
       currentEditStep = newStep;
       document.getElementById(`edit-step-${currentEditStep}`).classList.add('active');
       document.querySelector(`#editStudentOffcanvas [data-step="${currentEditStep}"]`).classList.add('active');

       // Update navigation buttons
       document.getElementById('editPrevBtn').style.display = currentEditStep === 1 ? 'none' : 'block';
       document.getElementById('editNextBtn').style.display = currentEditStep === totalSteps ? 'none' : 'block';
       document.getElementById('editSubmitBtn').style.display = currentEditStep === totalSteps ? 'block' : 'none';

       // Mark completed steps
       for (let i = 1; i < currentEditStep; i++) {
           document.querySelector(`#editStudentOffcanvas [data-step="${i}"]`).classList.add('completed');
       }
   }

   // Function to handle edit teacher
   function editStudent(studentId) {
       // Reset edit form to step 1
       currentEditStep = 1;
       document.querySelectorAll('#editStudentOffcanvas .step-content').forEach(step => step.classList.remove('active'));
       document.getElementById('edit-step-1').classList.add('active');
       document.querySelectorAll('#editStudentOffcanvas .step-item').forEach(step => {
           step.classList.remove('active', 'completed');
       });
       document.querySelector('#editStudentOffcanvas [data-step="1"]').classList.add('active');
       document.getElementById('editPrevBtn').style.display = 'none';
       document.getElementById('editNextBtn').style.display = 'block';
       document.getElementById('editSubmitBtn').style.display = 'none';

       // Show edit offcanvas
       var offcanvas = new bootstrap.Offcanvas(document.getElementById('editStudentOffcanvas'));
       offcanvas.show();

       // Populate form fields based on studentId
       if(studentId === 1) {
           document.getElementById('editFullName').value = 'Dr. Muhammad Ahmed Khan';
           document.getElementById('editEmail').value = 'ahmed.khan@bbsutsd.edu.pk';
           document.getElementById('editContact').value = '+92-300-1234567';
           document.getElementById('editCnic').value = '42101-1234567-1';
           document.getElementById('editFacultyId').value = 'BBSU-CS-001';
           document.getElementById('editDepartment').value = 'Computer Science';
           document.getElementById('editPosition').value = 'Professor';
       } else if(studentId === 2) {
           document.getElementById('editFullName').value = 'Prof. Fatima Ali Shah';
           document.getElementById('editEmail').value = 'fatima.shah@bbsutsd.edu.pk';
           document.getElementById('editContact').value = '+92-301-2345678';
           document.getElementById('editCnic').value = '42101-7654321-2';
           document.getElementById('editFacultyId').value = 'BBSU-EE-002';
           document.getElementById('editDepartment').value = 'Electrical Engineering';
           document.getElementById('editPosition').value = 'Associate Professor';
       } else if(studentId === 3) {
           document.getElementById('editFullName').value = 'Dr. Hassan Ali Memon';
           document.getElementById('editEmail').value = 'hassan.memon@bbsutsd.edu.pk';
           document.getElementById('editContact').value = '+92-302-3456789';
           document.getElementById('editCnic').value = '42101-9876543-3';
           document.getElementById('editFacultyId').value = 'BBSU-ME-003';
           document.getElementById('editDepartment').value = 'Mechanical Engineering';
           document.getElementById('editPosition').value = 'Assistant Professor';
       }
   }

   // Function to handle delete student with SweetAlert
   function deleteStudent(studentId, studentName) {
       Swal.fire({
           title: 'Are you sure?',
           text: `You want to delete ${studentName}? This action cannot be undone!`,
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#d33',
           cancelButtonColor: '#3085d6',
           confirmButtonText: 'Yes, delete it!',
           cancelButtonText: 'Cancel'
       }).then((result) => {
           if (result.isConfirmed) {
               // Here you would typically make an AJAX call to delete the teacher
               // For demo purposes, we'll just show success message
               Swal.fire({
                   title: 'Deleted!',
                   text: `${studentName} has been deleted successfully.`,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               }).then(() => {
                   // Reload page or remove row from table
                   location.reload();
               });
           }
       });
   }

   // Handle add form submission
   document.getElementById('addStudentForm').addEventListener('submit', function(e) {
       e.preventDefault();

       // Here you would typically send data to server
       // For demo purposes, we'll just show success message
       Swal.fire({
           title: 'Success!',
           text: 'Faculty member has been added successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       }).then(() => {
           // Close offcanvas and reload page
           var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addStudentOffcanvas'));
           offcanvas.hide();
           location.reload();
       });
   });

   // Handle edit form submission
   document.getElementById('editStudentForm').addEventListener('submit', function(e) {
       e.preventDefault();

       // Here you would typically send data to server
       // For demo purposes, we'll just show success message
       Swal.fire({
           title: 'Updated!',
           text: 'Faculty member has been updated successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       }).then(() => {
           // Close offcanvas and reload page
           var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editStudentOffcanvas'));
           offcanvas.hide();
           location.reload();
       });
   });

   // Reset forms when offcanvas is hidden
   document.getElementById('addStudentOffcanvas').addEventListener('hidden.bs.offcanvas', function () {
       document.getElementById('addStudentForm').reset();
       currentStep = 1;
       document.querySelectorAll('#addStudentOffcanvas .step-content').forEach(step => step.classList.remove('active'));
       document.getElementById('step-1').classList.add('active');
       document.querySelectorAll('#addStudentOffcanvas .step-item').forEach(step => {
           step.classList.remove('active', 'completed');
       });
       document.querySelector('#addStudentOffcanvas [data-step="1"]').classList.add('active');
       document.getElementById('prevBtn').style.display = 'none';
       document.getElementById('nextBtn').style.display = 'block';
       document.getElementById('submitBtn').style.display = 'none';
   });

   document.getElementById('editStudentOffcanvas').addEventListener('hidden.bs.offcanvas', function () {
       document.getElementById('editStudentForm').reset();
       currentEditStep = 1;
       document.querySelectorAll('#editStudentOffcanvas .step-content').forEach(step => step.classList.remove('active'));
       document.getElementById('edit-step-1').classList.add('active');
       document.querySelectorAll('#editStudentOffcanvas .step-item').forEach(step => {
           step.classList.remove('active', 'completed');
       });
       document.querySelector('#editStudentOffcanvas [data-step="1"]').classList.add('active');
       document.getElementById('editPrevBtn').style.display = 'none';
       document.getElementById('editNextBtn').style.display = 'block';
       document.getElementById('editSubmitBtn').style.display = 'none';
   });

   // Handle same as current address checkbox
   document.getElementById('sameAsCurrentAddress').addEventListener('change', function() {
       if (this.checked) {
           document.getElementById('permanentAddress').value = document.getElementById('currentAddress').value;
       } else {
           document.getElementById('permanentAddress').value = '';
       }
   });

   // Handle same as current address checkbox for edit form
   document.getElementById('editSameAsCurrentAddress').addEventListener('change', function() {
       if (this.checked) {
           document.getElementById('editPermanentAddress').value = document.getElementById('editCurrentAddress').value;
       } else {
           document.getElementById('editPermanentAddress').value = '';
       }
   });
</script>

<script>
   // Toggle Student Filters
   document.getElementById("toggleStudentFilters").addEventListener("click", function() {
      const card = document.getElementById("studentFilterCard");
      card.style.display = card.style.display === "none" ? "block" : "none";
   });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {
    const lateCheckbox = document.getElementById('lateAdmission');
    const dateInputContainer = document.getElementById('dateInputContainer');

    lateCheckbox.addEventListener('change', function() {
        dateInputContainer.style.display = this.checked ? 'block' : 'none';
    });

    const editCheckbox = document.getElementById('flexCheckDefault');
    const dateDiv = document.getElementById('admissionDateDiv');

    editCheckbox.addEventListener('change', function() {
        dateDiv.style.display = this.checked ? 'block' : 'none';
    });
});

</script>







