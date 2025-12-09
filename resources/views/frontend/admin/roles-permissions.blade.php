@extends('frontend.layouts.main_master')
@section('content')

<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <!-- Added Administration title and moved Add Administration button to right side -->
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="heading mb-0">Roles & Permissions</h2>
            <div class="d-flex align-items-center gap-3">
               <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#addAdministratorOffcanvas">+ Add Role</a>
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
               <!-- Added card view for administrators -->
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
                                       <span>Super Admin</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>12 Jan 2023</span>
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
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>05 Mar 2023</span>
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
                                       <span>HOD</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>20 Feb 2024</span>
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
               <!-- Added table view for administrators -->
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
                                    <th>Position</th>
                                    <th>Date Of Joining</th>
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
                                             <a href="role-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Ayesha Khan</p>
                                             </a>

                                             <small class="text-muted">ayesha.khan@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Administrator</td>
                                    <td>Super Admin</td>
                                    <td>12 Jan 2023</td>
                                    <td>Active</td>
                                    <td>
                                       <div class="dropdown">
                                          <div class="btn-link" data-bs-toggle="dropdown">
                                             <!-- 3 dots icon -->
                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                             </svg>
                                          </div>
                                          <div class="dropdown-menu dropdown-menu-right">
                                             <a class="dropdown-item" href="role-detail.php">View</a>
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
                                            <a href="role-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Bilal Ahmed</p>
                                             </a>
                                             <small class="text-muted">bilal.ahmed@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Mathematics</td>
                                    <td>Dean</td>
                                    <td>05 Mar 2023</td>
                                    <td>Active</td>
                                    <td>
                                       <div class="dropdown">
                                          <div class="btn-link" data-bs-toggle="dropdown">
                                             <!-- 3 dots icon -->
                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                             </svg>
                                          </div>
                                          <div class="dropdown-menu dropdown-menu-right">
                                             <a class="dropdown-item" href="role-detail.php">View</a>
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
                                            <a href="role-detail.php" class="text-decoration-none">

                                                <p class="mb-0">Hina Malik</p>
                                             </a>
                                             <small class="text-muted">hina.malik@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>HOD</td>
                                    <td>20 Feb 2024</td>
                                    <td>InActive</td>
                                    <td>
                                       <div class="dropdown">
                                          <div class="btn-link" data-bs-toggle="dropdown">
                                             <!-- 3 dots icon -->
                                             <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                                <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                                   stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                                   stroke-linejoin="round"></path>
                                             </svg>
                                          </div>
                                          <div class="dropdown-menu dropdown-menu-right">
                                             <a class="dropdown-item" href="role-detail.php" >View</a>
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
<div class="offcanvas offcanvas-end" tabindex="-1" id="addAdministratorOffcanvas" aria-labelledby="addAdministratorOffcanvasLabel" >
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addAdministratorOffcanvasLabel">Add New Role</h5>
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
                  <div class="col-md-6">
                     <label for="position" class="form-label">Position *</label>
                     <select class="form-select" id="position" name="position" required>
                        <option value="">Select Position</option>
                        <option value="Admin">Super Admin</option>
                        <option value="Course Coordinator">Dean</option>
                        <option value="hod">HOD</option>
                     </select>
                  </div>
                  <div class="col-md-6">
                     <label for="department" class="form-label">Department</label>
                     <select class="form-select" id="department" name="department">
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
                  </div>
                  <div class="col-md-6">
                     <label for="joiningDate" class="form-label">Joining Date *</label>
                     <input type="date" class="form-control" id="joiningDate" name="joiningDate" required>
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
               <div class="mb-4">
                  <h6 class="mb-3">Assign Roles</h6>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="radio" id="roleAdmin" name="role" value="Admin">
                     <label class="form-check-label" for="roleAdmin">
                     <strong>Super Admin</strong>
                     <small class="d-block text-muted">Administrative access with user management capabilities</small>
                     </label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="radio" id="roleCourseCoordinator" name="role" value="Course Coordinator">
                     <label class="form-check-label" for="roleCourseCoordinator">
                     <strong>Dean</strong>
                     <small class="d-block text-muted">Manage courses, academic content, and student enrollments</small>
                     </label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="radio" id="roleCourseCoordinator" name="role" value="Course Coordinator">
                     <label class="form-check-label" for="roleCourseCoordinator">
                     <strong>HOD</strong>
                     <small class="d-block text-muted">Lead the department, manage faculty, research activities, and student affairs</small>
                     </label>
                  </div>
               </div>
               <div class="mb-4">
                  <h6 class="mb-3">User Management Permissions</h6>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permViewUsers" name="permissions[]" value="view_users">
                     <label class="form-check-label" for="permViewUsers">View Users</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permCreateUsers" name="permissions[]" value="create_users">
                     <label class="form-check-label" for="permCreateUsers">Create Users</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permEditUsers" name="permissions[]" value="edit_users">
                     <label class="form-check-label" for="permEditUsers">Edit Users</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permDeleteUsers" name="permissions[]" value="delete_users">
                     <label class="form-check-label" for="permDeleteUsers">Delete Users</label>
                  </div>
               </div>
               <div class="mb-4">
                  <h6 class="mb-3">Course Management Permissions</h6>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permViewCourses" name="permissions[]" value="view_courses">
                     <label class="form-check-label" for="permViewCourses">View Courses</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permCreateCourses" name="permissions[]" value="create_courses">
                     <label class="form-check-label" for="permCreateCourses">Create Courses</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permEditCourses" name="permissions[]" value="edit_courses">
                     <label class="form-check-label" for="permEditCourses">Edit Courses</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permDeleteCourses" name="permissions[]" value="delete_courses">
                     <label class="form-check-label" for="permDeleteCourses">Delete Courses</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permManageEnrollments" name="permissions[]" value="manage_enrollments">
                     <label class="form-check-label" for="permManageEnrollments">Manage Enrollments</label>
                  </div>
               </div>
               <div class="mb-4">
                  <h6 class="mb-3">System Settings Permissions</h6>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permViewSettings" name="permissions[]" value="view_settings">
                     <label class="form-check-label" for="permViewSettings">View System Settings</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permEditSettings" name="permissions[]" value="edit_settings">
                     <label class="form-check-label" for="permEditSettings">Edit System Settings</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permViewReports" name="permissions[]" value="view_reports">
                     <label class="form-check-label" for="permViewReports">View Reports</label>
                  </div>
                  <div class="form-check mb-2">
                     <input class="form-check-input" type="checkbox" id="permManageBackups" name="permissions[]" value="manage_backups">
                     <label class="form-check-label" for="permManageBackups">Manage Backups</label>
                  </div>
               </div>
            </div>
         </div>
         <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Add Role</button>
         </div>
      </form>
   </div>
</div>
<!-- Enhanced Edit Administrator Off-canvas with 2 fields per row and roles/permissions -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editAdministratorOffcanvas" aria-labelledby="editAdministratorOffcanvasLabel" >
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editAdministratorOffcanvasLabel">Edit Role</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editAdministratorForm">
         <input type="hidden" id="editAdminId" name="adminId">
         <!-- Basic Information Section with 2 fields per row -->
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
            <div class="col-md-6">
               <label for="editPosition" class="form-label">Position *</label>
               <select class="form-select" id="editPosition" name="position" required>
                  <option value="">Select Position</option>
                  <option value="Admin">Super Admin</option>
                  <option value="Course Coordinator">Dean</option>
                  <option value="hod">HOD</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="editDepartment" class="form-label">Department</label>
               <select class="form-select" id="editDepartment" name="department">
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
            </div>
            <div class="col-md-6">
               <label for="editJoiningDate" class="form-label">Joining Date *</label>
               <input type="date" class="form-control" id="editJoiningDate" name="joiningDate" required>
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
         <!-- Added Roles & Permissions Section -->
         <h6 class="mb-3">Roles & Permissions</h6>
         <div class="mb-4">
            <div class="mb-3">
               <label class="form-label">Assign Role</label>
               <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" id="editRoleAdmin" name="editRole" value="Admin">
                  <label class="form-check-label" for="editRoleAdmin">
                  <strong>Super Admin</strong>
                  <small class="d-block text-muted">Administrative access with user management capabilities</small>
                  </label>
               </div>
               <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" id="editRoleCourseCoordinator" name="editRole" value="Course Coordinator">
                  <label class="form-check-label" for="editRoleCourseCoordinator">
                  <strong>Dean</strong>
                  <small class="d-block text-muted">Manage courses, academic content, and student enrollments</small>
                  </label>
               </div>
               <div class="form-check mb-2">
                  <input class="form-check-input" type="radio" id="roleCourseCoordinator" name="role" value="Course Coordinator">
                  <label class="form-check-label" for="roleCourseCoordinator">
                     <strong>HOD</strong>
                     <small class="d-block text-muted">Lead the department, manage faculty, research activities, and student affairs</small>
                  </label>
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
         </div>
         <div class="mb-3">
            <label for="editNotes" class="form-label">Notes</label>
            <textarea class="form-control" id="editNotes" name="notes" rows="3" placeholder="Additional notes about the administrator"></textarea>
         </div>
         <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Role</button>
         </div>
      </form>
   </div>
</div>
<!-- Roles & Permissions Off-canvas (unchanged) -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="rolesPermissionsOffcanvas" aria-labelledby="rolesPermissionsOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="rolesPermissionsOffcanvasLabel">Roles & Permissions</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="mb-4">
         <div class="d-flex align-items-center mb-3">
            <img id="roleAdminImage" src="../assets/images/profile/friends/f3.jpg" class="rounded-circle me-3" width="50" height="50" alt="Administrator">
            <div>
               <h6 id="roleAdminName" class="mb-0">Administrator Name</h6>
               <small id="roleAdminEmail" class="text-muted">email@university.edu</small>
            </div>
         </div>
      </div>
      <form id="rolesPermissionsForm">
         <input type="hidden" id="roleAdminId" name="adminId">
         <div class="mb-4">
            <h6 class="mb-3">Assign Roles</h6>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="roleSuperAdmin" name="roles[]" value="Super Admin">
               <label class="form-check-label" for="roleSuperAdmin">
               <strong>Super Admin</strong>
               <small class="d-block text-muted">Full system access and control</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="roleAdmin" name="roles[]" value="Admin">
               <label class="form-check-label" for="roleAdmin">
               <strong>Admin</strong>
               <small class="d-block text-muted">Administrative access with some restrictions</small>
               </label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="roleCourseManager" name="roles[]" value="Course Coordinator">
               <label class="form-check-label" for="roleCourseManager">
               <strong>Course Coordinator</strong>
               <small class="d-block text-muted">Manage courses and academic content</small>
               </label>
            </div>
         </div>
         <div class="mb-4">
            <h6 class="mb-3">User Access Permissions</h6>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permViewUsers" name="permissions[]" value="view_users">
               <label class="form-check-label" for="permViewUsers">View Users</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permCreateUsers" name="permissions[]" value="create_users">
               <label class="form-check-label" for="permCreateUsers">Create Users</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permEditUsers" name="permissions[]" value="edit_users">
               <label class="form-check-label" for="permEditUsers">Edit Users</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permDeleteUsers" name="permissions[]" value="delete_users">
               <label class="form-check-label" for="permDeleteUsers">Delete Users</label>
            </div>
         </div>
         <div class="mb-4">
            <h6 class="mb-3">Course Management Permissions</h6>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permViewCourses" name="permissions[]" value="view_courses">
               <label class="form-check-label" for="permViewCourses">View Courses</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permCreateCourses" name="permissions[]" value="create_courses">
               <label class="form-check-label" for="permCreateCourses">Create Courses</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permEditCourses" name="permissions[]" value="edit_courses">
               <label class="form-check-label" for="permEditCourses">Edit Courses</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permDeleteCourses" name="permissions[]" value="delete_courses">
               <label class="form-check-label" for="permDeleteCourses">Delete Courses</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permManageEnrollments" name="permissions[]" value="manage_enrollments">
               <label class="form-check-label" for="permManageEnrollments">Manage Enrollments</label>
            </div>
         </div>
         <div class="mb-4">
            <h6 class="mb-3">System Settings Permissions</h6>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permViewSettings" name="permissions[]" value="view_settings">
               <label class="form-check-label" for="permViewSettings">View System Settings</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permEditSettings" name="permissions[]" value="edit_settings">
               <label class="form-check-label" for="permEditSettings">Edit System Settings</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permViewReports" name="permissions[]" value="view_reports">
               <label class="form-check-label" for="permViewReports">View Reports</label>
            </div>
            <div class="form-check mb-2">
               <input class="form-check-input" type="checkbox" id="permManageBackups" name="permissions[]" value="manage_backups">
               <label class="form-check-label" for="permManageBackups">Manage Backups</label>
            </div>
         </div>
         <div class="d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
            <button type="submit" class="btn btn-primary">Save Permissions</button>
         </div>
      </form>
   </div>
</div>
<script>
   function editAdministrator(adminId) {
       console.log('Editing administrator with ID:', adminId);

       // Show the edit offcanvas
       const editOffcanvas = new bootstrap.Offcanvas(document.getElementById('editAdministratorOffcanvas'));
       editOffcanvas.show();

       // Populate form with existing data (example data)
       document.getElementById('editAdminId').value = adminId;

       // Example data population based on adminId
       if (adminId == 101) {
           document.getElementById('editFirstName').value = 'Ava';
           document.getElementById('editLastName').value = 'Johansson';
           document.getElementById('editEmail').value = 'ava.johansson@university.edu';
           document.getElementById('editPhone').value = '+1 234 567 8901';
           document.getElementById('editPosition').value = 'Admin';
           document.getElementById('editDepartment').value = 'Computer Science';
           document.getElementById('editJoiningDate').value = '2023-01-12';
           document.getElementById('editStatus').value = 'Active';
           document.getElementById('editRoleAdmin').checked = true;
           document.getElementById('editPermViewUsers').checked = true;
           document.getElementById('editPermEditUsers').checked = true;
           document.getElementById('editPermViewCourses').checked = true;
       } else if (adminId == 102) {
           document.getElementById('editFirstName').value = 'Liam';
           document.getElementById('editLastName').value = 'Carter';
           document.getElementById('editEmail').value = 'liam.carter@university.edu';
           document.getElementById('editPhone').value = '+1 234 567 8902';
           document.getElementById('editPosition').value = 'Course Coordinator';
           document.getElementById('editDepartment').value = 'Mathematics';
           document.getElementById('editJoiningDate').value = '2023-03-05';
           document.getElementById('editStatus').value = 'Active';
           document.getElementById('editRoleCourseCoordinator').checked = true;
           document.getElementById('editPermViewCourses').checked = true;
           document.getElementById('editPermCreateCourses').checked = true;
           document.getElementById('editPermEditCourses').checked = true;
           document.getElementById('editPermManageEnrollments').checked = true;
       }
   }

   function viewAdministrator(adminId) {
       console.log('Viewing administrator with ID:', adminId);

       // Show the view offcanvas
       const viewOffcanvas = new bootstrap.Offcanvas(document.getElementById('viewAdministratorOffcanvas'));
       viewOffcanvas.show();

       // Populate view with data based on adminId
       if (adminId == 101) {
           document.getElementById('viewAdminName').textContent = 'Ava Johansson';
           document.getElementById('viewAdminEmail').textContent = 'ava.johansson@university.edu';
           document.getElementById('viewAdminPosition').textContent = 'Admin';
           document.getElementById('viewAdminDepartment').textContent = 'Computer Science';
           document.getElementById('viewAdminPhone').textContent = '+1 234 567 8901';
           document.getElementById('viewAdminJoiningDate').textContent = '12 Jan 2023';
           document.getElementById('viewAdminStatus').textContent = 'Active';
           document.getElementById('viewAdminStatus').className = 'badge bg-success';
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
               // Perform delete operation here
               console.log('Deleting administrator with ID:', adminId);

               // Show success message
               Swal.fire({
                   title: 'Deleted!',
                   text: `Administrator "${adminName}" has been deleted successfully.`,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               });

               // Here you would typically make an AJAX call to delete the administrator
               // and then refresh the table or remove the row
           }
       });
   }

   function manageRolesPermissions(adminId) {
       console.log('Managing roles and permissions for administrator with ID:', adminId);

       // Show the roles & permissions offcanvas
       const rolesOffcanvas = new bootstrap.Offcanvas(document.getElementById('rolesPermissionsOffcanvas'));
       rolesOffcanvas.show();

       // Populate form with existing roles and permissions
       document.getElementById('roleAdminId').value = adminId;
   }

   function editAdministratorFromView() {
       // Close view offcanvas and open edit offcanvas
       const viewOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('viewAdministratorOffcanvas'));
       viewOffcanvas.hide();

       setTimeout(() => {
           const adminId = document.getElementById('viewAdminName').dataset.adminId || '101';
           editAdministrator(adminId);
       }, 300);
   }

   // Form submission handlers
   document.getElementById('addAdministratorForm').addEventListener('submit', function(e) {
       e.preventDefault();
       console.log('Adding new administrator');

       // Show success message
       Swal.fire({
           title: 'Success!',
           text: 'Administrator has been added successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       });

       // Close offcanvas
       const addOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addAdministratorOffcanvas'));
       addOffcanvas.hide();

       // Reset form
       this.reset();
   });

   document.getElementById('editAdministratorForm').addEventListener('submit', function(e) {
       e.preventDefault();
       console.log('Updating administrator');

       // Show success message
       Swal.fire({
           title: 'Updated!',
           text: 'Administrator has been updated successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       });

       // Close offcanvas
       const editOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editAdministratorOffcanvas'));
       editOffcanvas.hide();
   });

   document.getElementById('rolesPermissionsForm').addEventListener('submit', function(e) {
       e.preventDefault();
       console.log('Updating roles and permissions');

       // Show success message
       Swal.fire({
           title: 'Updated!',
           text: 'Roles and permissions have been updated successfully.',
           icon: 'success',
           timer: 2000,
           showConfirmButton: false
       });

       // Close offcanvas
       const rolesOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('rolesPermissionsOffcanvas'));
       rolesOffcanvas.hide();
   });

   document.addEventListener('DOMContentLoaded', function() {
       // For Add form
       document.querySelectorAll('input[name="role"]').forEach(radio => {
           radio.addEventListener('change', function() {
               if (this.value === 'Admin') {
                   // Auto-select admin permissions
                   document.getElementById('permViewUsers').checked = true;
                   document.getElementById('permCreateUsers').checked = true;
                   document.getElementById('permEditUsers').checked = true;
                   document.getElementById('permViewSettings').checked = true;
                   document.getElementById('permViewReports').checked = true;
               } else if (this.value === 'Course Coordinator') {
                   // Auto-select course coordinator permissions
                   document.getElementById('permViewCourses').checked = true;
                   document.getElementById('permCreateCourses').checked = true;
                   document.getElementById('permEditCourses').checked = true;
                   document.getElementById('permManageEnrollments').checked = true;
               }
           });
       });

       // For Edit form
       document.querySelectorAll('input[name="editRole"]').forEach(radio => {
           radio.addEventListener('change', function() {
               if (this.value === 'Admin') {
                   // Auto-select admin permissions
                   document.getElementById('editPermViewUsers').checked = true;
                   document.getElementById('editPermEditUsers').checked = true;
                   document.getElementById('editPermViewCourses').checked = true;
               } else if (this.value === 'Course Coordinator') {
                   // Auto-select course coordinator permissions
                   document.getElementById('editPermViewCourses').checked = true;
                   document.getElementById('editPermCreateCourses').checked = true;
                   document.getElementById('editPermEditCourses').checked = true;
                   document.getElementById('editPermManageEnrollments').checked = true;
               }
           });
       });
   });
</script>
@endsection
