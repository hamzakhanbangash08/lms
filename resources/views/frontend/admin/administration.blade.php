@extends('frontend.layouts.main_master')
@section('content')
<!-- Add SweetAlert2 CSS and JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <!-- Added Administration title and moved Add Administration button to right side -->
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="heading mb-0">Administration</h2>
            <div class="d-flex align-items-center gap-3">
               <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#addAdministratorOffcanvas">+ Add Administration</a>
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
               <!-- Card view for administrators -->
               <div class="tab-pane fade" id="pills-list" role="tabpanel">
                  <div class="row">
                     <div class="col-xl-4 col-lg-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f3.jpg" class="rounded-circle" alt="">
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Ava Johansson</h4>
                                    <p>ava.johansson@university.edu</p>
                                 </div>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Super Admin </span>
                                    </li>
                                 </ul>
                                 <div>
                                    <a href="#" class="btn btn-primary btn-sm me-2" onclick="editAdministrator(101)">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm ms-2" onclick="deleteAdministrator(101, 'Ava Johansson')">Delete</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4 col-lg-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle" alt="">
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Liam Carter</h4>
                                    <p>liam.carter@university.edu</p>
                                 </div>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Dean</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <a href="#" class="btn btn-primary btn-sm me-2" onclick="editAdministrator(102)">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm ms-2" onclick="deleteAdministrator(102, 'Liam Carter')">Delete</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-xl-4 col-lg-4 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <img src="../assets/images/profile/friends/f3.jpg" class="rounded-circle" alt="">
                                    <div class="active deactive"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">Emma Davis</h4>
                                    <p>emma.davis@university.edu</p>
                                 </div>
                                 <ul class="post-pos">
                                    <li>
                                       <span class="card__info__stats">Position: </span>
                                       <span>Chairperson</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <a href="#" class="btn btn-primary btn-sm me-2" onclick="editAdministrator(103)">Edit</a>
                                    <a href="#" class="btn btn-danger btn-sm ms-2" onclick="deleteAdministrator(103, 'Emma Davis')">Delete</a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- Table view for administrators -->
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
                                    <th>Id</th>
                                    <th>User</th>
                                    <th>Designation</th>
                                    <th>Phone</th>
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
                                    <td>101</td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/profile/friends/f3.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="administration-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Ayesha Khan</p>
                                             </a>
                                             <small class="text-muted">ayesha.khan@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Administrator</td>
                                    <td>+92 300 1234567</td>
                                    <td>Active</td>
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
                                             <a class="dropdown-item" href="administration-detail.php">View</a>
                                             <a class="dropdown-item" href="#" onclick="editAdministrator(101)">Edit</a>
                                             <a class="dropdown-item" href="#" onclick="manageRolesPermissions(101)">Roles & Permissions</a>
                                             <a class="dropdown-item" href="#" onclick="deleteAdministrator(101, 'Ayesha Khan')">Delete</a>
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
                                    <td>102</td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic3.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="administration-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Bilal Ahmed</p>
                                             </a>
                                             <small class="text-muted">bilal.ahmed@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Dean</td>
                                    <td>+92 300 1234567</td>
                                    <td>Active</td>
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
                                             <a class="dropdown-item" href="administration-detail.php">View</a>
                                             <a class="dropdown-item" href="#" onclick="editAdministrator(102)">Edit</a>
                                             <a class="dropdown-item" href="#" onclick="manageRolesPermissions(102)">Roles & Permissions</a>
                                             <a class="dropdown-item" href="#" onclick="deleteAdministrator(102, 'Bilal Ahmed')">Delete</a>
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
                                    <td>103</td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="administration-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Hina Malik</p>
                                             </a>
                                             <small class="text-muted">hina.malik@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Chairperson</td>
                                    <td>+92 300 1234567</td>
                                    <td>InActive</td>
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
                                             <a class="dropdown-item" href="administration-detail.php">View</a>
                                             <a class="dropdown-item" href="#" onclick="editAdministrator(103)">Edit</a>
                                             <a class="dropdown-item" href="#" onclick="manageRolesPermissions(103)">Roles & Permissions</a>
                                             <a class="dropdown-item" href="#" onclick="deleteAdministrator(103, 'Hina Malik')">Delete</a>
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
<!-- Enhanced Add Administrator Off-canvas with Tabs -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addAdministratorOffcanvas" aria-labelledby="addAdministratorOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addAdministratorOffcanvasLabel">Add New Administrator</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <!-- Added tabs for Basic Info and Roles & Permissions -->
      <ul class="nav nav-tabs mb-4" id="addAdminTabs" role="tablist">
         <li class="nav-item" role="presentation">
            <button class="nav-link active" id="basic-info-tab" data-bs-toggle="tab" data-bs-target="#basic-info" type="button" role="tab" aria-controls="basic-info" aria-selected="true">
            Basic Information
            </button>
         </li>
         <li class="nav-item" role="presentation">
            <button class="nav-link" id="roles-permissions-tab" data-bs-toggle="tab" data-bs-target="#roles-permissions" type="button" role="tab" aria-controls="roles-permissions" aria-selected="false">
            Roles & Permissions
            </button>
         </li>
      </ul>
      <form id="addAdministratorForm">
         <div class="tab-content" id="addAdminTabContent">
            <!-- Basic Information Tab -->
            <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-info-tab">
               <div class="row g-3">
                  <div class="col-md-6">
                     <label for="firstName" class="form-label">First Name *</label>
                     <input type="text" class="form-control" id="firstName" name="firstName" required>
                  </div>
                  <div class="col-md-6">
                     <label for="lastName" class="form-label">Last Name *</label>
                     <input type="text" class="form-control" id="lastName" name="lastName" required>
                  </div>
                  <div class="col-md-6">
                     <label for="email" class="form-label">Email Address *</label>
                     <input type="email" class="form-control" id="email" name="email" required>
                  </div>
                  <div class="col-md-6">
                     <label for="phone" class="form-label">Phone Number</label>
                     <input type="tel" class="form-control" id="phone" name="phone">
                  </div>
                  <!-- Removed Position field and converted Designation to textbox -->
                  <div class="col-md-6">
                     <label for="designation" class="form-label">Designation</label>
                     <input type="text" class="form-control" id="designation" name="designation" placeholder="e.g., Professor, Associate Professor">
                  </div>
                  <div class="col-md-6">
                     <label for="profileImage" class="form-label">Profile Image</label>
                     <input type="file" class="form-control" id="profileImage" name="profileImage" accept="image/*">
                  </div>
                  <div class="col-md-6">
                     <label for="status" class="form-label">Status *</label>
                     <select class="form-select" id="status" name="status" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                        <option value="Pending">Pending</option>
                     </select>
                  </div>
               </div>
            </div>
            <!-- Roles & Permissions Tab -->
            <div class="tab-pane fade" id="roles-permissions" role="tabpanel" aria-labelledby="roles-permissions-tab">
               <h6 class="mb-3">Assign Roles</h6>
               <div class="mb-4">
                  <!-- Added new roles including Course Coordinator -->
                  <div class="form-check mb-2">
                     <input class="form-check-input role-radio" type="radio" id="roleAdmin" name="role" value="Super Admin" data-role="admin">
                     <label class="form-check-label" for="roleAdmin">
                     <strong>Super Admin</strong>
                     <small class="d-block text-muted">Administrative access with user management capabilities</small>
                     </label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input role-radio" type="radio" id="roleDean" name="role" value="Dean" data-role="dean">
                     <label class="form-check-label" for="roleDean">
                     <strong>Dean</strong>
                     <small class="d-block text-muted">Manage programs and academic content</small>
                     </label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input role-radio" type="radio" id="roleChairperson" name="role" value="Chairperson" data-role="chairperson">
                     <label class="form-check-label" for="roleChairperson">
                     <strong>Chairperson</strong>
                     <small class="d-block text-muted">Lead the department, manage faculty and programs</small>
                     </label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input role-radio" type="radio" id="roleCourseCoordinator" name="role" value="Course Coordinator" data-role="course-coordinator">
                     <label class="form-check-label" for="roleCourseCoordinator">
                     <strong>Course Coordinator</strong>
                     <small class="d-block text-muted">Coordinate courses and manage course content</small>
                     </label>
                  </div>
               </div>
               <!-- Added conditional program checkboxes for Dean -->
               <div class="mb-4" id="deanPrograms" style="display: none;">
                  <label class="form-label">Select Programs</label>
                  <div class="form-check mb-1">
                     <input class="form-check-input dean-programs" type="checkbox" id="deanPostgrad" name="deanPrograms[]" value="Postgraduate">
                     <label class="form-check-label" for="deanPostgrad">Postgraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input dean-programs" type="checkbox" id="deanUndergrad" name="deanPrograms[]" value="Undergraduate">
                     <label class="form-check-label" for="deanUndergrad">Undergraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input dean-programs" type="checkbox" id="deanDiploma" name="deanPrograms[]" value="Diploma/Short Courses">
                     <label class="form-check-label" for="deanDiploma">Diploma/Short Courses</label>
                  </div>
               </div>
               <!-- Added department dropdown and conditional program checkboxes for Chairperson -->
               <div class="mb-4" id="chairpersonSection" style="display: none;">
                  <label for="chairDepartment" class="form-label">Department *</label>
                  <select class="form-select mb-3" id="chairDepartment" name="chairDepartment">
                     <option value="">Select Department</option>
                     <option value="Computer Science">Computer Science</option>
                     <option value="Mathematics">Mathematics</option>
                     <option value="Physics">Physics</option>
                     <option value="Chemistry">Chemistry</option>
                     <option value="Biology">Biology</option>
                     <option value="Engineering">Engineering</option>
                     <option value="Business">Business</option>
                     <option value="Arts">Arts</option>
                  </select>
                  <label class="form-label">Select Programs</label>
                  <div class="form-check mb-1">
                     <input class="form-check-input chair-programs" type="checkbox" id="chairPostgrad" name="chairPrograms[]" value="Postgraduate">
                     <label class="form-check-label" for="chairPostgrad">Postgraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input chair-programs" type="checkbox" id="chairUndergrad" name="chairPrograms[]" value="Undergraduate">
                     <label class="form-check-label" for="chairUndergrad">Undergraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input chair-programs" type="checkbox" id="chairDiploma" name="chairPrograms[]" value="Diploma/Short Courses">
                     <label class="form-check-label" for="chairDiploma">Diploma/Short Courses</label>
                  </div>
               </div>
               <!-- Added conditional program checkboxes for Course Coordinator -->
               <div class="mb-4" id="courseCoordinatorPrograms" style="display: none;">
                  <label class="form-label">Select Programs</label>
                  <div class="form-check mb-1">
                     <input class="form-check-input cc-programs" type="checkbox" id="ccPostgrad" name="ccPrograms[]" value="Postgraduate">
                     <label class="form-check-label" for="ccPostgrad">Postgraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input cc-programs" type="checkbox" id="ccUndergrad" name="ccPrograms[]" value="Undergraduate">
                     <label class="form-check-label" for="ccUndergrad">Undergraduate</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input cc-programs" type="checkbox" id="ccDiploma" name="ccPrograms[]" value="Diploma/Short Courses">
                     <label class="form-check-label" for="ccDiploma">Diploma/Short Courses</label>
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label">User Management Permissions</label>
                  <div class="row">
                     <div class="col-6">
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permViewUsers" name="permissions[]" value="view_users">
                           <label class="form-check-label" for="permViewUsers">View Users</label>
                        </div>
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permCreateUsers" name="permissions[]" value="create_users">
                           <label class="form-check-label" for="permCreateUsers">Create Users</label>
                        </div>
                     </div>
                     <div class="col-6">
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permEditUsers" name="permissions[]" value="edit_users">
                           <label class="form-check-label" for="permEditUsers">Edit Users</label>
                        </div>
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permDeleteUsers" name="permissions[]" value="delete_users">
                           <label class="form-check-label" for="permDeleteUsers">Delete Users</label>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="mb-3">
                  <label class="form-label">Course Management Permissions</label>
                  <div class="row">
                     <div class="col-6">
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permViewCourses" name="permissions[]" value="view_courses">
                           <label class="form-check-label" for="permViewCourses">View Courses</label>
                        </div>
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permCreateCourses" name="permissions[]" value="create_courses">
                           <label class="form-check-label" for="permCreateCourses">Create Courses</label>
                        </div>
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permEditCourses" name="permissions[]" value="edit_courses">
                           <label class="form-check-label" for="permEditCourses">Edit Courses</label>
                        </div>
                     </div>
                     <div class="col-6">
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permDeleteCourses" name="permissions[]" value="delete_courses">
                           <label class="form-check-label" for="permDeleteCourses">Delete Courses</label>
                        </div>
                        <div class="form-check mb-1">
                           <input class="form-check-input" type="checkbox" id="permManageEnrollments" name="permissions[]" value="manage_enrollments">
                           <label class="form-check-label" for="permManageEnrollments">Manage Enrollments</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Add Administrator</button>
         </div>
      </form>
   </div>
</div>
<!-- Enhanced Edit Administrator Off-canvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editAdministratorOffcanvas" aria-labelledby="editAdministratorOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editAdministratorOffcanvasLabel">Edit Administrator</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editAdministratorForm">
         <input type="hidden" id="editAdminId" name="adminId">
         <!-- Basic Information Section -->
         <h6 class="mb-3">Basic Information</h6>
         <div class="row g-3 mb-4">
            <div class="col-md-6">
               <label for="editFirstName" class="form-label">First Name *</label>
               <input type="text" class="form-control" id="editFirstName" name="firstName" required>
            </div>
            <div class="col-md-6">
               <label for="editLastName" class="form-label">Last Name *</label>
               <input type="text" class="form-control" id="editLastName" name="lastName" required>
            </div>
            <div class="col-md-6">
               <label for="editEmail" class="form-label">Email Address *</label>
               <input type="email" class="form-control" id="editEmail" name="email" required>
            </div>
            <div class="col-md-6">
               <label for="editPhone" class="form-label">Phone Number</label>
               <input type="tel" class="form-control" id="editPhone" name="phone">
            </div>
            <!-- Converted Designation from dropdown to textbox -->
            <div class="col-md-6">
               <label for="editDesignation" class="form-label">Designation</label>
               <input type="text" class="form-control" id="editDesignation" name="designation" placeholder="e.g., Professor, Associate Professor">
            </div>
            <div class="col-md-6">
               <label for="editStatus" class="form-label">Status *</label>
               <select class="form-select" id="editStatus" name="status" required>
                  <option value="Active">Active</option>
                  <option value="Inactive">Inactive</option>
                  <option value="Pending">Pending</option>
                  <option value="Suspended">Suspended</option>
               </select>
            </div>
            <div class="col-12">
               <label for="editProfileImage" class="form-label">Profile Image</label>
               <input type="file" class="form-control" id="editProfileImage" name="profileImage" accept="image/*">
               <small class="text-muted">Leave empty to keep current image</small>
            </div>
         </div>
         <!-- Roles & Permissions Section -->
         <h6 class="mb-3">Roles & Permissions</h6>
         <div class="mb-4">
            <label class="form-label">Assign Role</label>
            <!-- Added all four roles in edit form -->
            <div class="form-check mb-2">
               <input class="form-check-input edit-role-radio" type="radio" id="editRoleAdmin" name="editRole" value="Super Admin" data-role="admin">
               <label class="form-check-label" for="editRoleAdmin">
               <strong>Super Admin</strong>
               <small class="d-block text-muted">Administrative access with user management capabilities</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input edit-role-radio" type="radio" id="editRoleDean" name="editRole" value="Dean" data-role="dean">
               <label class="form-check-label" for="editRoleDean">
               <strong>Dean</strong>
               <small class="d-block text-muted">Manage programs and academic content</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input edit-role-radio" type="radio" id="editRoleChairperson" name="editRole" value="Chairperson" data-role="chairperson">
               <label class="form-check-label" for="editRoleChairperson">
               <strong>Chairperson</strong>
               <small class="d-block text-muted">Lead the department, manage faculty and programs</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input edit-role-radio" type="radio" id="editRoleCourseCoordinator" name="editRole" value="Course Coordinator" data-role="course-coordinator">
               <label class="form-check-label" for="editRoleCourseCoordinator">
               <strong>Course Coordinator</strong>
               <small class="d-block text-muted">Coordinate courses and manage course content</small>
               </label>
            </div>
         </div>
         <!-- Added conditional program checkboxes for Dean in edit form -->
         <div class="mb-4" id="editDeanPrograms" style="display: none;">
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input edit-dean-programs" type="checkbox" id="editDeanPostgrad" name="editDeanPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="editDeanPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-dean-programs" type="checkbox" id="editDeanUndergrad" name="editDeanPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="editDeanUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-dean-programs" type="checkbox" id="editDeanDiploma" name="editDeanPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="editDeanDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <!-- Added department dropdown and conditional program checkboxes for Chairperson in edit form -->
         <div class="mb-4" id="editChairpersonSection" style="display: none;">
            <label for="editChairDepartment" class="form-label">Department *</label>
            <select class="form-select mb-3" id="editChairDepartment" name="editChairDepartment">
               <option value="">Select Department</option>
               <option value="Computer Science">Computer Science</option>
               <option value="Mathematics">Mathematics</option>
               <option value="Physics">Physics</option>
               <option value="Chemistry">Chemistry</option>
               <option value="Biology">Biology</option>
               <option value="Engineering">Engineering</option>
               <option value="Business">Business</option>
               <option value="Arts">Arts</option>
            </select>
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input edit-chair-programs" type="checkbox" id="editChairPostgrad" name="editChairPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="editChairPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-chair-programs" type="checkbox" id="editChairUndergrad" name="editChairPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="editChairUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-chair-programs" type="checkbox" id="editChairDiploma" name="editChairPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="editChairDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <!-- Added conditional program checkboxes for Course Coordinator in edit form -->
         <div class="mb-4" id="editCourseCoordinatorPrograms" style="display: none;">
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input edit-cc-programs" type="checkbox" id="editCcPostgrad" name="editCcPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="editCcPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-cc-programs" type="checkbox" id="editCcUndergrad" name="editCcPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="editCcUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input edit-cc-programs" type="checkbox" id="editCcDiploma" name="editCcPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="editCcDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <div class="mb-3">
            <label class="form-label">User Management Permissions</label>
            <div class="row">
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermViewUsers" name="editPermissions[]" value="view_users">
                     <label class="form-check-label" for="editPermViewUsers">View Users</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermCreateUsers" name="editPermissions[]" value="create_users">
                     <label class="form-check-label" for="editPermCreateUsers">Create Users</label>
                  </div>
               </div>
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermEditUsers" name="editPermissions[]" value="edit_users">
                     <label class="form-check-label" for="editPermEditUsers">Edit Users</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermDeleteUsers" name="editPermissions[]" value="delete_users">
                     <label class="form-check-label" for="editPermDeleteUsers">Delete Users</label>
                  </div>
               </div>
            </div>
         </div>
         <div class="mb-3">
            <label class="form-label">Course Management Permissions</label>
            <div class="row">
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermViewCourses" name="editPermissions[]" value="view_courses">
                     <label class="form-check-label" for="editPermViewCourses">View Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermCreateCourses" name="editPermissions[]" value="create_courses">
                     <label class="form-check-label" for="editPermCreateCourses">Create Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermEditCourses" name="editPermissions[]" value="edit_courses">
                     <label class="form-check-label" for="editPermEditCourses">Edit Courses</label>
                  </div>
               </div>
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermDeleteCourses" name="editPermissions[]" value="delete_courses">
                     <label class="form-check-label" for="editPermDeleteCourses">Delete Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="editPermManageEnrollments" name="editPermissions[]" value="manage_enrollments">
                     <label class="form-check-label" for="editPermManageEnrollments">Manage Enrollments</label>
                  </div>
               </div>
            </div>
         </div>
         <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Administrator</button>
         </div>
      </form>
   </div>
</div>
<!-- NEW: Add dedicated Roles & Permissions Off-canvas -->
<!-- ROLES & PERMISSIONS OFFCANVAS -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="rolesPermissionsOffcanvas" aria-labelledby="rolesPermissionsOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="rolesPermissionsOffcanvasLabel">Manage Roles & Permissions</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="rolesPermissionsForm">
         <input type="hidden" id="roleAdminId" name="adminId">
         <!-- Removed Administrator Details Section -->
         <!-- Roles Section -->
         <h6 class="mb-3">Assign Role</h6>
         <div class="mb-4">
            <div class="form-check mb-2">
               <input class="form-check-input rp-role-radio" type="radio" id="rpRoleAdmin" name="rpRole" value="Super Admin" data-role="admin">
               <label class="form-check-label" for="rpRoleAdmin">
               <strong>Super Admin</strong>
               <small class="d-block text-muted">Administrative access with user management capabilities</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input rp-role-radio" type="radio" id="rpRoleDean" name="rpRole" value="Dean" data-role="dean">
               <label class="form-check-label" for="rpRoleDean">
               <strong>Dean</strong>
               <small class="d-block text-muted">Manage programs and academic content</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input rp-role-radio" type="radio" id="rpRoleChairperson" name="rpRole" value="Chairperson" data-role="chairperson">
               <label class="form-check-label" for="rpRoleChairperson">
               <strong>Chairperson</strong>
               <small class="d-block text-muted">Lead the department, manage faculty and programs</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input rp-role-radio" type="radio" id="rpRoleCourseCoordinator" name="rpRole" value="Course Coordinator" data-role="course-coordinator">
               <label class="form-check-label" for="rpRoleCourseCoordinator">
               <strong>Course Coordinator</strong>
               <small class="d-block text-muted">Coordinate courses and manage course content</small>
               </label>
            </div>
         </div>
         <!-- Dean Programs -->
         <div class="mb-4" id="rpDeanPrograms" style="display: none;">
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input rp-dean-programs" type="checkbox" id="rpDeanPostgrad" name="rpDeanPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="rpDeanPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-dean-programs" type="checkbox" id="rpDeanUndergrad" name="rpDeanPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="rpDeanUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-dean-programs" type="checkbox" id="rpDeanDiploma" name="rpDeanPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="rpDeanDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <!-- Chairperson Section -->
         <div class="mb-4" id="rpChairpersonSection" style="display: none;">
            <label for="rpChairDepartment" class="form-label">Department *</label>
            <select class="form-select mb-3" id="rpChairDepartment" name="rpChairDepartment">
               <option value="">Select Department</option>
               <option value="Computer Science">Computer Science</option>
               <option value="Mathematics">Mathematics</option>
               <option value="Physics">Physics</option>
               <option value="Chemistry">Chemistry</option>
               <option value="Biology">Biology</option>
               <option value="Engineering">Engineering</option>
               <option value="Business">Business</option>
               <option value="Arts">Arts</option>
            </select>
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input rp-chair-programs" type="checkbox" id="rpChairPostgrad" name="rpChairPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="rpChairPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-chair-programs" type="checkbox" id="rpChairUndergrad" name="rpChairPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="rpChairUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-chair-programs" type="checkbox" id="rpChairDiploma" name="rpChairPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="rpChairDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <!-- Course Coordinator Programs -->
         <div class="mb-4" id="rpCourseCoordinatorPrograms" style="display: none;">
            <label class="form-label">Select Programs</label>
            <div class="form-check mb-1">
               <input class="form-check-input rp-cc-programs" type="checkbox" id="rpCcPostgrad" name="rpCcPrograms[]" value="Postgraduate">
               <label class="form-check-label" for="rpCcPostgrad">Postgraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-cc-programs" type="checkbox" id="rpCcUndergrad" name="rpCcPrograms[]" value="Undergraduate">
               <label class="form-check-label" for="rpCcUndergrad">Undergraduate</label>
            </div>
            <div class="form-check mb-1">
               <input class="form-check-input rp-cc-programs" type="checkbox" id="rpCcDiploma" name="rpCcPrograms[]" value="Diploma/Short Courses">
               <label class="form-check-label" for="rpCcDiploma">Diploma/Short Courses</label>
            </div>
         </div>
         <!-- User Management Permissions -->
         <div class="mb-3">
            <label class="form-label">User Management Permissions</label>
            <div class="row">
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermViewUsers" name="rpPermissions[]" value="view_users">
                     <label class="form-check-label" for="rpPermViewUsers">View Users</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermCreateUsers" name="rpPermissions[]" value="create_users">
                     <label class="form-check-label" for="rpPermCreateUsers">Create Users</label>
                  </div>
               </div>
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermEditUsers" name="rpPermissions[]" value="edit_users">
                     <label class="form-check-label" for="rpPermEditUsers">Edit Users</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermDeleteUsers" name="rpPermissions[]" value="delete_users">
                     <label class="form-check-label" for="rpPermDeleteUsers">Delete Users</label>
                  </div>
               </div>
            </div>
         </div>
         <!-- Course Management Permissions -->
         <div class="mb-3">
            <label class="form-label">Course Management Permissions</label>
            <div class="row">
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermViewCourses" name="rpPermissions[]" value="view_courses">
                     <label class="form-check-label" for="rpPermViewCourses">View Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermCreateCourses" name="rpPermissions[]" value="create_courses">
                     <label class="form-check-label" for="rpPermCreateCourses">Create Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermEditCourses" name="rpPermissions[]" value="edit_courses">
                     <label class="form-check-label" for="rpPermEditCourses">Edit Courses</label>
                  </div>
               </div>
               <div class="col-6">
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermDeleteCourses" name="rpPermissions[]" value="delete_courses">
                     <label class="form-check-label" for="rpPermDeleteCourses">Delete Courses</label>
                  </div>
                  <div class="form-check mb-1">
                     <input class="form-check-input" type="checkbox" id="rpPermManageEnrollments" name="rpPermissions[]" value="manage_enrollments">
                     <label class="form-check-label" for="rpPermManageEnrollments">Manage Enrollments</label>
                  </div>
               </div>
            </div>
         </div>
         <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Roles & Permissions</button>
         </div>
      </form>
   </div>
</div>
<script>
   function manageRolesPermissions(adminId) {
      console.log('Managing roles and permissions for administrator with ID:', adminId);

      let adminRole = '';

      // Assign pre-set roles if needed
      if (adminId == 101) {
          adminRole = 'Super Admin';
          document.getElementById('rpRoleAdmin').checked = true;
      } else if (adminId == 102) {
          adminRole = 'Dean';
          document.getElementById('rpRoleDean').checked = true;
          document.getElementById('rpDeanPrograms').style.display = 'block';
      } else if (adminId == 103) {
          adminRole = 'Chairperson';
          document.getElementById('rpRoleChairperson').checked = true;
          document.getElementById('rpChairpersonSection').style.display = 'block';
      }

      document.getElementById('roleAdminId').value = adminId;

      const rolesOffcanvas = new bootstrap.Offcanvas(document.getElementById('rolesPermissionsOffcanvas'));
      rolesOffcanvas.show();
   }

   document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('input[name="rpRole"]').forEach(radio => {
          radio.addEventListener('change', function() {
              document.getElementById('rpDeanPrograms').style.display = 'none';
              document.getElementById('rpChairpersonSection').style.display = 'none';
              document.getElementById('rpCourseCoordinatorPrograms').style.display = 'none';

              if (this.value === 'Dean') {
                  document.getElementById('rpDeanPrograms').style.display = 'block';
              } else if (this.value === 'Chairperson') {
                  document.getElementById('rpChairpersonSection').style.display = 'block';
              } else if (this.value === 'Course Coordinator') {
                  document.getElementById('rpCourseCoordinatorPrograms').style.display = 'block';
              }
          });
      });

      document.getElementById('rolesPermissionsForm')?.addEventListener('submit', function(e) {
          e.preventDefault();
          Swal.fire({
              title: 'Success!',
              text: 'Roles and permissions have been updated successfully.',
              icon: 'success',
              timer: 2000,
              showConfirmButton: false
          });
          const rolesOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('rolesPermissionsOffcanvas'));
          rolesOffcanvas?.hide();
      });
   });
</script>
<script>
   function editAdministrator(adminId) {
       console.log('Editing administrator with ID:', adminId);

       const editOffcanvas = new bootstrap.Offcanvas(document.getElementById('editAdministratorOffcanvas'));
       editOffcanvas.show();

       document.getElementById('editAdminId').value = adminId;

       if (adminId == 101) {
           document.getElementById('editFirstName').value = 'Ava';
           document.getElementById('editLastName').value = 'Johansson';
           document.getElementById('editEmail').value = 'ava.johansson@university.edu';
           document.getElementById('editPhone').value = '+1 234 567 8901';
           document.getElementById('editDesignation').value = 'Administrator';
           document.getElementById('editStatus').value = 'Active';
           document.getElementById('editRoleAdmin').checked = true;
       } else if (adminId == 102) {
           document.getElementById('editFirstName').value = 'Bilal';
           document.getElementById('editLastName').value = 'Ahmed';
           document.getElementById('editEmail').value = 'bilal.ahmed@university.edu';
           document.getElementById('editPhone').value = '+1 234 567 8902';
           document.getElementById('editDesignation').value = 'Dean';
           document.getElementById('editStatus').value = 'Active';
           document.getElementById('editRoleDean').checked = true;
           document.getElementById('editDeanPrograms').style.display = 'block';
       } else if (adminId == 103) {
           document.getElementById('editFirstName').value = 'Hina';
           document.getElementById('editLastName').value = 'Malik';
           document.getElementById('editEmail').value = 'hina.malik@university.edu';
           document.getElementById('editPhone').value = '+1 234 567 8903';
           document.getElementById('editDesignation').value = 'Chairperson';
           document.getElementById('editStatus').value = 'InActive';
           document.getElementById('editRoleChairperson').checked = true;
           document.getElementById('editChairpersonSection').style.display = 'block';
       }
   }

   function deleteAdministrator(adminId, adminName) {
       Swal.fire({
           title: 'Are you sure?',
           text: `You want to delete administrator "${adminName}"? This action cannot be undone!`,
           icon: 'warning',
           showCancelButton: true,
           confirmButtonColor: '#d33',
           cancelButtonColor: '#3085d6',
           confirmButtonText: 'Yes, delete it!',
           cancelButtonText: 'Cancel'
       }).then((result) => {
           if (result.isConfirmed) {
               console.log('Deleting administrator with ID:', adminId);
               Swal.fire({
                   title: 'Deleted!',
                   text: `Administrator "${adminName}" has been deleted successfully.`,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               });
           }
       });
   }

   function manageRolesPermissions(adminId) {
       console.log('Managing roles and permissions for administrator with ID:', adminId);
       const rolesOffcanvas = new bootstrap.Offcanvas(document.getElementById('rolesPermissionsOffcanvas'));
       rolesOffcanvas.show();
       document.getElementById('roleAdminId').value = adminId;
   }

   document.getElementById('addAdministratorForm')?.addEventListener('submit', function(e) {
       e.preventDefault();
       Swal.fire({
           title: 'Success!',
           text: 'Administrator has been added successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       });
       const addOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addAdministratorOffcanvas'));
       addOffcanvas?.hide();
       this.reset();
   });

   document.getElementById('editAdministratorForm')?.addEventListener('submit', function(e) {
       e.preventDefault();
       Swal.fire({
           title: 'Updated!',
           text: 'Administrator has been updated successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       });
       const editOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editAdministratorOffcanvas'));
       editOffcanvas?.hide();
   });

   document.addEventListener('DOMContentLoaded', function() {
       document.querySelectorAll('input[name="role"]').forEach(radio => {
           radio.addEventListener('change', function() {
               document.getElementById('deanPrograms').style.display = 'none';
               document.getElementById('chairpersonSection').style.display = 'none';
               document.getElementById('courseCoordinatorPrograms').style.display = 'none';

               if (this.value === 'Dean') {
                   document.getElementById('deanPrograms').style.display = 'block';
               } else if (this.value === 'Chairperson') {
                   document.getElementById('chairpersonSection').style.display = 'block';
               } else if (this.value === 'Course Coordinator') {
                   document.getElementById('courseCoordinatorPrograms').style.display = 'block';
               }
           });
       });

       document.querySelectorAll('input[name="editRole"]').forEach(radio => {
           radio.addEventListener('change', function() {
               document.getElementById('editDeanPrograms').style.display = 'none';
               document.getElementById('editChairpersonSection').style.display = 'none';
               document.getElementById('editCourseCoordinatorPrograms').style.display = 'none';

               if (this.value === 'Dean') {
                   document.getElementById('editDeanPrograms').style.display = 'block';
               } else if (this.value === 'Chairperson') {
                   document.getElementById('editChairpersonSection').style.display = 'block';
               } else if (this.value === 'Course Coordinator') {
                   document.getElementById('editCourseCoordinatorPrograms').style.display = 'block';
               }
           });
       });
   });
</script>
@endsection
