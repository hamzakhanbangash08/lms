@extends('frontend.layouts.main_master')
@section('content')

<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
               <h4 class="heading mb-0">Faculty Management</h4>
            </div>
            <div class="d-flex align-items-center">
               <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addTeacherOffcanvas" aria-controls="addTeacherOffcanvas">
                  <i class="fas fa-plus me-1"></i> Add Faculty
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
                                    <h4 class="mb-0">Dr. Muhammad Ahmed Khan</h4>
                                    <small class="text-muted">Faculty ID: BBSU-CS-001</small><br>
                                    <small class="text-primary">ahmed.khan@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">12</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">180</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">25</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>Computer Science</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Professor</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>15 Aug 2018</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(1)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(1, 'Dr. Muhammad Ahmed Khan')">
                                       <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/user1.jpg" class="rounded-circle" alt="">
                                    <div class="active deactive"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Prof. Fatima Ali Shah</h4>
                                    <small class="text-muted">Faculty ID: BBSU-EE-002</small><br>
                                    <small class="text-primary">fatima.shah@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">8</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">120</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">18</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>Electrical Engineering</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Associate Professor</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>22 Jan 2020</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(2)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(2, 'Prof. Fatima Ali Shah')">
                                       <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f2.jpg" class="rounded-circle" alt="">
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Dr. Hassan Ali Memon</h4>
                                    <small class="text-muted">Faculty ID: BBSU-ME-003</small><br>
                                    <small class="text-primary">hassan.memon@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">10</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">150</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">22</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>Mechanical Engineering</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Assistant Professor</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>10 Sep 2021</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(3)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(3, 'Dr. Hassan Ali Memon')">
                                       <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f3.jpg" class="rounded-circle" alt="">
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Dr. Ayesha Khatoon</h4>
                                    <small class="text-muted">Faculty ID: BBSU-BT-004</small><br>
                                    <small class="text-primary">ayesha.khatoon@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">6</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">90</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">15</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>Biotechnology</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Lecturer</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>05 Mar 2022</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(4)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(4, 'Dr. Ayesha Khatoon')">
                                       <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle" alt="">
                                    <div class="active deactive"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Engr. Syed Zafar Hussain</h4>
                                    <small class="text-muted">Faculty ID: BBSU-CE-005</small><br>
                                    <small class="text-primary">zafar.hussain@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">9</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">135</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">12</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>Civil Engineering</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Senior Lecturer</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>18 Nov 2019</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(5)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(5, 'Engr. Syed Zafar Hussain')">
                                       <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f1.jpg" class="rounded-circle" alt="">
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Dr. Rubina Shaikh</h4>
                                    <small class="text-muted">Faculty ID: BBSU-EN-006</small><br>
                                    <small class="text-primary">rubina.shaikh@bbsutsd.edu.pk</small>
                                 </div>
                                 <ul class="card__info">
                                    <li>
                                       <span class="card__info__stats">7</span>
                                       <span>Courses</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">110</span>
                                       <span>Students</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">20</span>
                                       <span>Publications</span>
                                    </li>
                                 </ul>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Department: </span>
                                       <span>English</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Associate Professor</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>12 Feb 2017</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(6)">
                                       <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher(6, 'Dr. Rubina Shaikh')">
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
                           <table id="user-tbl" class="table shorting">
                              <thead>
                                 <tr>
                                    <th>
                                       <div class="form-check custom-checkbox ms-0">
                                          <input type="checkbox" class="form-check-input" id="checkAll" required="">
                                          <label class="form-check-label" for="checkAll"></label>
                                       </div>
                                    </th>
                                    <th>Faculty Name1</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <tr>
                                    <td>
                                       <div class="form-check custom-checkbox">
                                          <input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
                                          <label class="form-check-label" for="customCheckBox2"></label>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Dr. Muhammad Ahmed Khan</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-CS-001</small><br>
                                             <small class="text-primary">ahmed.khan@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>Professor</td>
                                    <td>+92-300-1234567</td>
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
                                             <a class="dropdown-item" href="profile-detail.php">
                                               View
                                              </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="editTeacher(1)">
                                               Edit
                                             </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="deleteTeacher(1, 'Dr. Muhammad Ahmed Khan')">
                                                Delete
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                                 
                                 <tr>
                                    <td>
                                       <div class="form-check custom-checkbox">
                                          <input type="checkbox" class="form-check-input" id="customCheckBox3" required="">
                                          <label class="form-check-label" for="customCheckBox3"></label>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/profile/friends/f2.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Prof. Fatima Ali Shah</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-EE-002</small><br>
                                             <small class="text-primary">fatima.shah@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Electrical Engineering</td>
                                    <td>Associate Professor</td>
                                    <td>+92-301-2345678</td>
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
                                             <a class="dropdown-item" href="profile-detail.php">
                                                View
                                              </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="editTeacher(2)">
                                                Edit
                                             </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="deleteTeacher(2, 'Prof. Fatima Ali Shah')">
                                                Delete
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                                 
                                 <tr>
                                    <td>
                                       <div class="form-check custom-checkbox">
                                          <input type="checkbox" class="form-check-input" id="customCheckBox4" required="">
                                          <label class="form-check-label" for="customCheckBox4"></label>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic3.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Dr. Hassan Ali Memon</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-ME-003</small><br>
                                             <small class="text-primary">hassan.memon@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Mechanical Engineering</td>
                                    <td>Assistant Professor</td>
                                    <td>+92-302-3456789</td>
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
                                             <a class="dropdown-item" href="profile-detail.php">
                                                <i class="fas fa-eye me-2"></i>View
                                              </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="editTeacher(3)">
                                               Edit
                                             </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="deleteTeacher(3, 'Dr. Hassan Ali Memon')">
                                               Delete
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
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Add Teacher Off-canvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addTeacherOffcanvas" aria-labelledby="addTeacherOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addTeacherOffcanvasLabel">Add New Faculty Member</h5>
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

         <!-- Step 2: Educational Qualifications -->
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
                  <label class="form-label">Department hdhhdhhdd*</label>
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

         <!-- Step 3: Address Information -->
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

         <!-- Step 4: Salary Information -->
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

         <!-- Navigation Buttons -->
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="prevBtn" onclick="changeStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="nextBtn" onclick="changeStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="submitBtn" style="display: none;">Save Faculty</button>
         </div>
      </form>
   </div>
</div>

<!-- Edit Teacher Off-canvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editTeacherOffcanvas" aria-labelledby="editTeacherOffcanvasLabel" >
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editTeacherOffcanvasLabel">Edit Faculty Member</h5>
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
         <!-- Step 1: Personal Information -->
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

         <!-- Step 2: Educational Qualifications -->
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
                  <label class="form-label">Department hamza khan*</label>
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

         <!-- Step 3: Address Information -->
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

         <!-- Step 4: Salary Information -->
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

         <!-- Navigation Buttons -->
         <div class="d-flex justify-content-between mt-4">
            <button type="button" class="btn btn-success" id="editPrevBtn" onclick="changeEditStep(-1)" style="display: none;">Previous</button>
            <button type="button" class="btn btn-primary" id="editNextBtn" onclick="changeEditStep(1)">Next</button>
            <button type="submit" class="btn btn-primary" id="editSubmitBtn" style="display: none;">Update Faculty</button>
         </div>
      </form>
   </div>
</div>


<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
let currentStep = 1;
let currentEditStep = 1;

// Function to change steps in add form
function changeStep(direction) {
    const totalSteps = 4;
    const newStep = currentStep + direction;
    
    if (newStep < 1 || newStep > totalSteps) return;
    
    // Hide current step
    document.getElementById(`step-${currentStep}`).classList.remove('active');
    document.querySelector(`#addTeacherOffcanvas [data-step="${currentStep}"]`).classList.remove('active');
    
    // Show new step
    currentStep = newStep;
    document.getElementById(`step-${currentStep}`).classList.add('active');
    document.querySelector(`#addTeacherOffcanvas [data-step="${currentStep}"]`).classList.add('active');
    
    // Update navigation buttons
    document.getElementById('prevBtn').style.display = currentStep === 1 ? 'none' : 'block';
    document.getElementById('nextBtn').style.display = currentStep === totalSteps ? 'none' : 'block';
    document.getElementById('submitBtn').style.display = currentStep === totalSteps ? 'block' : 'none';
    
    // Mark completed steps
    for (let i = 1; i < currentStep; i++) {
        document.querySelector(`#addTeacherOffcanvas [data-step="${i}"]`).classList.add('completed');
    }
}

// Function to change steps in edit form
function changeEditStep(direction) {
    const totalSteps = 4;
    const newStep = currentEditStep + direction;
    
    if (newStep < 1 || newStep > totalSteps) return;
    
    // Hide current step
    document.getElementById(`edit-step-${currentEditStep}`).classList.remove('active');
    document.querySelector(`#editTeacherOffcanvas [data-step="${currentEditStep}"]`).classList.remove('active');
    
    // Show new step
    currentEditStep = newStep;
    document.getElementById(`edit-step-${currentEditStep}`).classList.add('active');
    document.querySelector(`#editTeacherOffcanvas [data-step="${currentEditStep}"]`).classList.add('active');
    
    // Update navigation buttons
    document.getElementById('editPrevBtn').style.display = currentEditStep === 1 ? 'none' : 'block';
    document.getElementById('editNextBtn').style.display = currentEditStep === totalSteps ? 'none' : 'block';
    document.getElementById('editSubmitBtn').style.display = currentEditStep === totalSteps ? 'block' : 'none';
    
    // Mark completed steps
    for (let i = 1; i < currentEditStep; i++) {
        document.querySelector(`#editTeacherOffcanvas [data-step="${i}"]`).classList.add('completed');
    }
}

// Function to handle edit teacher
function editTeacher(teacherId) {
    // Reset edit form to step 1
    currentEditStep = 1;
    document.querySelectorAll('#editTeacherOffcanvas .step-content').forEach(step => step.classList.remove('active'));
    document.getElementById('edit-step-1').classList.add('active');
    document.querySelectorAll('#editTeacherOffcanvas .step-item').forEach(step => {
        step.classList.remove('active', 'completed');
    });
    document.querySelector('#editTeacherOffcanvas [data-step="1"]').classList.add('active');
    document.getElementById('editPrevBtn').style.display = 'none';
    document.getElementById('editNextBtn').style.display = 'block';
    document.getElementById('editSubmitBtn').style.display = 'none';
    
    // Show edit offcanvas
    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editTeacherOffcanvas'));
    offcanvas.show();
    
    // Populate form fields based on teacherId
    if(teacherId === 1) {
        document.getElementById('editFullName').value = 'Dr. Muhammad Ahmed Khan';
        document.getElementById('editEmail').value = 'ahmed.khan@bbsutsd.edu.pk';
        document.getElementById('editContact').value = '+92-300-1234567';
        document.getElementById('editCnic').value = '42101-1234567-1';
        document.getElementById('editFacultyId').value = 'BBSU-CS-001';
        document.getElementById('editDepartment').value = 'Computer Science';
        document.getElementById('editPosition').value = 'Professor';
    } else if(teacherId === 2) {
        document.getElementById('editFullName').value = 'Prof. Fatima Ali Shah';
        document.getElementById('editEmail').value = 'fatima.shah@bbsutsd.edu.pk';
        document.getElementById('editContact').value = '+92-301-2345678';
        document.getElementById('editCnic').value = '42101-7654321-2';
        document.getElementById('editFacultyId').value = 'BBSU-EE-002';
        document.getElementById('editDepartment').value = 'Electrical Engineering';
        document.getElementById('editPosition').value = 'Associate Professor';
    } else if(teacherId === 3) {
        document.getElementById('editFullName').value = 'Dr. Hassan Ali Memon';
        document.getElementById('editEmail').value = 'hassan.memon@bbsutsd.edu.pk';
        document.getElementById('editContact').value = '+92-302-3456789';
        document.getElementById('editCnic').value = '42101-9876543-3';
        document.getElementById('editFacultyId').value = 'BBSU-ME-003';
        document.getElementById('editDepartment').value = 'Mechanical Engineering';
        document.getElementById('editPosition').value = 'Assistant Professor';
    }
}

// Function to handle delete teacher with SweetAlert
function deleteTeacher(teacherId, teacherName) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You want to delete ${teacherName}? This action cannot be undone!`,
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
                text: `${teacherName} has been deleted successfully.`,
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
document.getElementById('addTeacherForm').addEventListener('submit', function(e) {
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
        var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addTeacherOffcanvas'));
        offcanvas.hide();
        location.reload();
    });
});

// Handle edit form submission
document.getElementById('editTeacherForm').addEventListener('submit', function(e) {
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
        var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editTeacherOffcanvas'));
        offcanvas.hide();
        location.reload();
    });
});

// Reset forms when offcanvas is hidden
document.getElementById('addTeacherOffcanvas').addEventListener('hidden.bs.offcanvas', function () {
    document.getElementById('addTeacherForm').reset();
    currentStep = 1;
    document.querySelectorAll('#addTeacherOffcanvas .step-content').forEach(step => step.classList.remove('active'));
    document.getElementById('step-1').classList.add('active');
    document.querySelectorAll('#addTeacherOffcanvas .step-item').forEach(step => {
        step.classList.remove('active', 'completed');
    });
    document.querySelector('#addTeacherOffcanvas [data-step="1"]').classList.add('active');
    document.getElementById('prevBtn').style.display = 'none';
    document.getElementById('nextBtn').style.display = 'block';
    document.getElementById('submitBtn').style.display = 'none';
});

document.getElementById('editTeacherOffcanvas').addEventListener('hidden.bs.offcanvas', function () {
    document.getElementById('editTeacherForm').reset();
    currentEditStep = 1;
    document.querySelectorAll('#editTeacherOffcanvas .step-content').forEach(step => step.classList.remove('active'));
    document.getElementById('edit-step-1').classList.add('active');
    document.querySelectorAll('#editTeacherOffcanvas .step-item').forEach(step => {
        step.classList.remove('active', 'completed');
    });
    document.querySelector('#editTeacherOffcanvas [data-step="1"]').classList.add('active');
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

@endsection