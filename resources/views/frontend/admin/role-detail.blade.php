@extends('frontend.layouts.main_master')
@section('content')
<style type="text/css">
   .admin-badge {
   background-color: #dc3545; /* Bootstrap red */
   color: #fff;
   font-size: 12px;
   padding: 2px 6px;
   border-radius: 4px;
   margin-left: 6px;
   }
   .permission-badge {
   background-color: #28a745;
   color: #fff;
   font-size: 11px;
   padding: 2px 8px;
   border-radius: 12px;
   margin: 2px;
   display: inline-block;
   }
   .activity-item {
   border-left: 3px solid #007bff;
   padding-left: 15px;
   margin-bottom: 15px;
   }
   .activity-time {
   color: #6c757d;
   font-size: 12px;
   }
</style>

<div class="content-body default-height">
   <div class="container-fluid">
      <div class="card profile-overview">
         <div class="card-body d-flex">
            <div class="clearfix">
               <div class="d-inline-block position-relative me-sm-4 me-3 mb-3 mb-lg-0">
                  <img src="../assets/images/profile/friends/f3.jpg" alt="" class="rounded-4 profile-avatar" />
                  <span class="fa fa-circle border border-3 border-white text-success position-absolute bottom-0 end-0 rounded-circle"></span>
               </div>
            </div>
            <div class="clearfix d-xl-flex flex-grow-1">
               <div class="clearfix pe-md-5">
                  <h3 class="fw-semibold mb-1">
                     Ayesha Khan
                     <span class="admin-badge">Administrator</span>
                  </h3>
                  <ul class="nav nav-underline nav-underline-primary nav-underline-text-dark nav-underline-gap-x-0" >
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-user me-1 fs-18"></i>System Administrator</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-map-marker me-1 fs-18"></i>Admin Office, Main Building, BBSUTSD</li>
                     <li class="me-3 d-inline-flex align-items-center"><i class="las la-envelope me-1 fs-18"></i>ayesha.khan@bbsutsd.edu.pk</li>
                  </ul>
                  <div class="d-md-flex d-none flex-wrap">
                     <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">1,245</h3>
                           <span class="fs-14">Total Users</span>
                        </div>
                     </div>
                     <div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
                        <div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
                           <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M2 17L12 22L22 17" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M2 12L12 17L22 12" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                           </svg>
                        </div>
                        <div class="clearfix ms-2">
                           <h3 class="mb-0 fw-semibold lh-1">15</h3>
                           <span class="fs-14">Active Modules</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="card-footer py-0 d-flex flex-wrap justify-content-between align-items-center px-0">
            <ul class="nav nav-underline nav-underline-primary nav-underline-text-dark nav-underline-gap-x-0" id="tabAdminProfile" role="tablist">
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab">Roles & Permissions</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">Activity</button>
               </li>
               <li class="nav-item ms-1" role="presentation">
                  <button class="nav-link py-3 border-3 text-black" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notesadmin" type="button" role="tab">Notes</button>
               </li>
            </ul>
         </div>
      </div>

      <!-- Tab Content -->
      <div class="tab-content" id="tabContentAdminProfile">
         <!-- Overview Tab -->
         <div class="tab-pane fade show active" id="overview" role="tabpanel">
            <div class="row">
               <div class="col-lg-8">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Administrator Information</h5>

                     </div>
                     <div class="card-body">
                        <!-- Personal Information Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3"><i class="fas fa-user me-2"></i>Personal Information</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>Full Name:</strong> Ayesha Khan</p>
                                 <p><strong>Employee ID:</strong> ADM-2024-001</p>
                                 <p><strong>Email:</strong> ayesha.khan@bbsutsd.edu.pk</p>
                                 <p><strong>Phone:</strong> +92 300 9876543</p>
                              </div>
                              <div class="col-md-6">
                                 <p><strong>Date of Birth:</strong> March 22, 1985</p>
                                 <p><strong>Gender:</strong> Female</p>
                                 <p><strong>Nationality:</strong> Pakistani</p>
                                 <p><strong>Address:</strong> House 45, F-8/2, Islamabad</p>
                              </div>
                           </div>
                        </div>
                        <hr>
                        <!-- Administrative Information Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3"><i class="fas fa-cogs me-2"></i>Administrative Information</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>Position:</strong> System Administrator</p>
                                 <p><strong>Department:</strong> IT Administration</p>
                                 <p><strong>Access Level:</strong> Super Admin</p>
                              </div>
                              <div class="col-md-6">
                                 <p><strong>Joining Date:</strong> January 15, 2020</p>
                                 <p><strong>Office:</strong> Admin Block, Room 205</p>
                                 <p><strong>Working Hours:</strong> Mon-Fri, 8:00 AM - 6:00 PM</p>
                              </div>
                           </div>
                        </div>
                        <hr>
                        <!-- System Access Section -->
                        <div class="mb-0">
                           <h6 class="text-secondary mb-3"><i class="fas fa-shield-alt me-2"></i>System Access</h6>
                           <div class="row">
                              <div class="col-md-6">
                                 <p><strong>Last Login:</strong> Today, 9:15 AM</p>
                                 <p><strong>Login Sessions:</strong> 1,245 total</p>
                                 <p><strong>Account Status:</strong> <span class="badge bg-success">Active</span></p>
                              </div>
                              <div class="col-md-6">

                                 <p><strong>Password Changed:</strong> 30 days ago</p>
                                 <p><strong>Security Level:</strong> <span class="badge bg-danger">Maximum</span></p>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-lg-4">
                  <div class="card">
                     <div class="card-header">
                        <h5 class="mb-0">Quick Actions & Statistics</h5>
                     </div>
                     <div class="card-body">
                        <!-- Quick Actions Section -->
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">Quick Actions</h6>
                            <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#editAdminModal">
                             <i class="fas fa-edit me-1"></i>Edit Profile
                           </button>
                           <button class="btn btn-secondary  w-100 mb-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                             <i class="fas fa-key me-1"></i>Change Password
                           </button>

                           <!-- <button class="btn btn-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#systemSettingsModal">
                           <i class="fas fa-cog me-2"></i>System Settings
                           </button> -->

                           <!-- <button class="btn btn-info w-100" data-bs-toggle="modal" data-bs-target="#systemBackupModal">
                           <i class="fas fa-backup me-2"></i>System Backup
                           </button> -->
                        </div>
                        <hr>
                        <!-- Statistics Section -->
                        <div>
                           <h6 class="text-secondary mb-3">System Statistics</h6>
                           <div class="d-flex justify-content-between mb-2">
                              <span>Total Users:</span>
                              <strong>1,245</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-2">
                              <span>Active Sessions:</span>
                              <strong>89</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-2">
                              <span>System Uptime:</span>
                              <strong>99.8%</strong>
                           </div>
                           <div class="d-flex justify-content-between mb-3">
                              <span>Storage Used:</span>
                              <strong class="text-warning">78.5%</strong>
                           </div>
                           <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#statisticsModal">
                              <i class="fas fa-chart-line me-2"></i>View Details
                           </button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Roles & Permissions Tab -->
         <div class="tab-pane fade" id="roles" role="tabpanel">
            <div class="row">
               <div class="col-lg-6">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Current Roles</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#assignRoleModal">
                           <i class="fas fa-plus me-1"></i>Assign Role
                        </button>
                     </div>
                     <div class="card-body">
                        <div class="mb-3">
                           <h6 class="fw-semibold">Super Administrator</h6>
                           <p class="text-muted mb-2">Full system access with all administrative privileges</p>
                           <span class="badge bg-danger">Primary Role</span>
                           <span class="badge bg-secondary ms-1">Assigned: Jan 15, 2020</span>
                        </div>
                        <hr>
                        <!-- <div class="mb-3">
                           <h6 class="fw-semibold">Course Coordinator</h6>
                           <p class="text-muted mb-2">Manage courses, schedules, and academic content</p>
                           <span class="badge bg-info">Secondary Role</span>
                           <span class="badge bg-secondary ms-1">Assigned: Mar 10, 2023</span>
                        </div> -->
                     </div>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="card">
                     <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">System Permissions</h5>
                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPermissionsModal">
                           <i class="fas fa-edit me-1"></i>Edit Permissions
                        </button>
                     </div>
                     <div class="card-body">
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">User Management</h6>
                           <span class="permission-badge">Create Users</span>
                           <span class="permission-badge">Edit Users</span>
                           <span class="permission-badge">Delete Users</span>
                           <span class="permission-badge">View All Users</span>
                        </div>
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">Course Management</h6>
                           <span class="permission-badge">Create Courses</span>
                           <span class="permission-badge">Edit Courses</span>
                           <span class="permission-badge">Delete Courses</span>
                           <span class="permission-badge">Assign Teachers</span>
                        </div>
                        <div class="mb-4">
                           <h6 class="text-secondary mb-3">System Settings</h6>
                           <span class="permission-badge">System Configuration</span>
                           <span class="permission-badge">Database Access</span>
                           <span class="permission-badge">Backup Management</span>
                           <span class="permission-badge">Security Settings</span>
                        </div>
                        <div class="mb-0">
                           <h6 class="text-secondary mb-3">Reports & Analytics</h6>
                           <span class="permission-badge">View Reports</span>
                           <span class="permission-badge">Export Data</span>
                           <span class="permission-badge">System Logs</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Activity Tab -->
         <div class="tab-pane fade" id="activity" role="tabpanel">
            <div class="card">
               <div class="card-header d-flex justify-content-between align-items-center">
                  <h5 class="mb-0">Recent Activity</h5>
                  <div>
                     <select class="form-select form-select-sm" style="width: auto;">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 3 months</option>
                     </select>
                  </div>
               </div>
               <div class="card-body">
                  <div class="activity-item">
                     <div class="d-flex justify-content-between">
                        <h6 class="mb-1">Created new user account</h6>
                        <span class="activity-time">2 hours ago</span>
                     </div>
                     <p class="mb-1 text-muted">Added new student account for "Ahmad Hassan" with ID: STU-2024-1245</p>
                     <span class="badge bg-success">User Management</span>
                  </div>

                  <div class="activity-item">
                     <div class="d-flex justify-content-between">
                        <h6 class="mb-1">Updated system settings</h6>
                        <span class="activity-time">5 hours ago</span>
                     </div>
                     <p class="mb-1 text-muted">Modified email notification settings and backup schedule</p>
                     <span class="badge bg-warning">System Config</span>
                  </div>

                  <div class="activity-item">
                     <div class="d-flex justify-content-between">
                        <h6 class="mb-1">Generated monthly report</h6>
                        <span class="activity-time">1 day ago</span>
                     </div>
                     <p class="mb-1 text-muted">Created comprehensive system usage report for November 2024</p>
                     <span class="badge bg-info">Reports</span>
                  </div>

                  <div class="activity-item">
                     <div class="d-flex justify-content-between">
                        <h6 class="mb-1">Performed system backup</h6>
                        <span class="activity-time">2 days ago</span>
                     </div>
                     <p class="mb-1 text-muted">Successfully completed full system backup to cloud storage</p>
                     <span class="badge bg-primary">Maintenance</span>
                  </div>

                  <div class="activity-item">
                     <div class="d-flex justify-content-between">
                        <h6 class="mb-1">Assigned course coordinator role</h6>
                        <span class="activity-time">3 days ago</span>
                     </div>
                     <p class="mb-1 text-muted">Granted course coordinator permissions to Dr. Fatima Khan</p>
                     <span class="badge bg-secondary">Role Management</span>
                  </div>

                  <div class="text-center mt-4">
                     <button class="btn btn-outline-primary">Load More Activities</button>
                  </div>
               </div>
            </div>
         </div>

          <!-- Notes Tab -->
         <div class="tab-pane fade" id="notesadmin" role="tabpanel">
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

<!-- Edit Admin Modal -->
<div class="modal fade" id="editAdminModal" tabindex="-1" aria-labelledby="editAdminModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editAdminModalLabel">Edit Administrator Profile</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="editAdminForm">
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="fullName" value="Ayesha Khan">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="ayesha.khan@bbsutsd.edu.pk">
                     </div>
                  </div>
               </div>
               <div class="row">
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" value="+92 300 9876543">
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="mb-3">
                        <label for="position" class="form-label">Position</label>
                        <input type="text" class="form-control" id="position" value="System Administrator">
                     </div>
                  </div>
               </div>
               <div class="mb-3">
                  <label for="address" class="form-label">Address</label>
                  <textarea class="form-control" id="address" rows="2">House 45, F-8/2, Islamabad</textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="saveAdminProfile()">Save Changes</button>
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

<!-- Add Note Modal -->
<div class="modal fade" id="addNoteModal" tabindex="-1" aria-labelledby="addNoteModalLabel" aria-hidden="true">
   <div class="modal-dialog ">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="addNoteModalLabel">Add Note</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="addNoteForm">

               <div class="mb-3">
                  <label for="noteContent" class="form-label">Note</label>
                  <textarea class="form-control" id="noteContent" rows="4" required></textarea>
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
               <div class="mb-3">
                  <label for="editNoteContent" class="form-label">Note</label>
                  <textarea class="form-control" id="editNoteContent" rows="4" required></textarea>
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

<!-- Assign Role Modal -->
<div class="modal fade" id="assignRoleModal" tabindex="-1" aria-labelledby="assignRoleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="assignRoleModalLabel">Assign New Role</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="assignRoleForm">
               <div class="mb-3">
                  <label for="roleSelect" class="form-label">Select Role</label>
                  <select class="form-select" id="roleSelect" required>
                     <option value="">Choose a role...</option>
                     <option value="admin">Administrator</option>
                     <option value="coordinator">Course Coordinator</option>
                     <option value="moderator">Content Moderator</option>
                     <option value="support">Support Staff</option>
                  </select>
               </div>
               <div class="mb-3">
                  <label for="roleDescription" class="form-label">Role Description</label>
                  <textarea class="form-control" id="roleDescription" rows="3" readonly></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="assignRole()">Assign Role</button>
         </div>
      </div>
   </div>
</div>

<!-- Edit Permissions Modal -->
<div class="modal fade" id="editPermissionsModal" tabindex="-1" aria-labelledby="editPermissionsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editPermissionsModalLabel">Edit System Permissions</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="editPermissionsForm">
               <div class="alert alert-info">
                  <i class="fas fa-info-circle me-2"></i>
                  <strong>Note:</strong> Changes to permissions will take effect immediately. Please review carefully before saving.
               </div>

               <!-- User Management Permissions -->
               <div class="mb-4">
                  <h6 class="text-secondary mb-3">
                     <i class="fas fa-users me-2"></i>User Management
                  </h6>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="createUsers" checked>
                           <label class="form-check-label" for="createUsers">Create Users</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="editUsers" checked>
                           <label class="form-check-label" for="editUsers">Edit Users</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="deleteUsers" checked>
                           <label class="form-check-label" for="deleteUsers">Delete Users</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="viewAllUsers" checked>
                           <label class="form-check-label" for="viewAllUsers">View All Users</label>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- Course Management Permissions -->
               <div class="mb-4">
                  <h6 class="text-secondary mb-3">
                     <i class="fas fa-book me-2"></i>Course Management
                  </h6>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="createCourses" checked>
                           <label class="form-check-label" for="createCourses">Create Courses</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="editCourses" checked>
                           <label class="form-check-label" for="editCourses">Edit Courses</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="deleteCourses" checked>
                           <label class="form-check-label" for="deleteCourses">Delete Courses</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="assignTeachers" checked>
                           <label class="form-check-label" for="assignTeachers">Assign Teachers</label>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- System Settings Permissions -->
               <div class="mb-4">
                  <h6 class="text-secondary mb-3">
                     <i class="fas fa-cogs me-2"></i>System Settings
                  </h6>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="systemConfig" checked>
                           <label class="form-check-label" for="systemConfig">System Configuration</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="databaseAccess" checked>
                           <label class="form-check-label" for="databaseAccess">Database Access</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="backupManagement" checked>
                           <label class="form-check-label" for="backupManagement">Backup Management</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="securitySettings" checked>
                           <label class="form-check-label" for="securitySettings">Security Settings</label>
                        </div>
                     </div>
                  </div>
               </div>

               <!-- Reports & Analytics Permissions -->
               <div class="mb-0">
                  <h6 class="text-secondary mb-3">
                     <i class="fas fa-chart-bar me-2"></i>Reports & Analytics
                  </h6>
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="viewReports" checked>
                           <label class="form-check-label" for="viewReports">View Reports</label>
                        </div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="exportData" checked>
                           <label class="form-check-label" for="exportData">Export Data</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="checkbox" id="systemLogs" checked>
                           <label class="form-check-label" for="systemLogs">System Logs</label>
                        </div>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-warning" onclick="savePermissions()">Save Permissions</button>
         </div>
      </div>
   </div>
</div>

<!-- Manage Users Modal -->
<div class="modal fade" id="manageUsersModal" tabindex="-1" aria-labelledby="manageUsersModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="manageUsersModalLabel">User Management</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row mb-3">
               <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Search users...">
               </div>
               <div class="col-md-6">
                  <select class="form-select">
                     <option>All Users</option>
                     <option>Active Users</option>
                     <option>Inactive Users</option>
                     <option>Administrators</option>
                  </select>
               </div>
            </div>
            <div class="table-responsive">
               <table class="table table-striped">
                  <thead>
                     <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Ahmad Hassan</td>
                        <td>ahmad.hassan@bbsutsd.edu.pk</td>
                        <td>Student</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                           <button class="btn btn-sm btn-outline-primary">Edit</button>
                           <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </td>
                     </tr>
                     <tr>
                        <td>Dr. Fatima Khan</td>
                        <td>fatima.khan@bbsutsd.edu.pk</td>
                        <td>Teacher</td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td>
                           <button class="btn btn-sm btn-outline-primary">Edit</button>
                           <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Add New User</button>
         </div>
      </div>
   </div>
</div>

<!-- System Settings Modal -->
<div class="modal fade" id="systemSettingsModal" tabindex="-1" aria-labelledby="systemSettingsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="systemSettingsModalLabel">System Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="systemName" class="form-label">System Name</label>
                     <input type="text" class="form-control" id="systemName" value="BBSUTSD Portal">
                  </div>
                  <div class="mb-3">
                     <label for="maintenanceMode" class="form-label">Maintenance Mode</label>
                     <select class="form-select" id="maintenanceMode">
                        <option value="off">Off</option>
                        <option value="on">On</option>
                     </select>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="mb-3">
                     <label for="sessionTimeout" class="form-label">Session Timeout (minutes)</label>
                     <input type="number" class="form-control" id="sessionTimeout" value="30">
                  </div>
                  <div class="mb-3">
                     <label for="maxFileSize" class="form-label">Max File Upload Size (MB)</label>
                     <input type="number" class="form-control" id="maxFileSize" value="10">
                  </div>
               </div>
            </div>
            <div class="mb-3">
               <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                  <label class="form-check-label" for="emailNotifications">
                     Enable Email Notifications
                  </label>
               </div>
               <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="twoFactorAuth" checked>
                  <label class="form-check-label" for="twoFactorAuth">
                     Require Two-Factor Authentication
                  </label>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary">Save Settings</button>
         </div>
      </div>
   </div>
</div>

<!-- System Backup Modal -->
<div class="modal fade" id="systemBackupModal" tabindex="-1" aria-labelledby="systemBackupModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="systemBackupModalLabel">System Backup</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="mb-3">
               <label for="backupType" class="form-label">Backup Type</label>
               <select class="form-select" id="backupType">
                  <option value="full">Full System Backup</option>
                  <option value="database">Database Only</option>
                  <option value="files">Files Only</option>
               </select>
            </div>
            <div class="mb-3">
               <label for="backupLocation" class="form-label">Backup Location</label>
               <select class="form-select" id="backupLocation">
                  <option value="local">Local Server</option>
                  <option value="cloud">Cloud Storage</option>
                  <option value="both">Both</option>
               </select>
            </div>
            <div class="alert alert-info">
               <i class="fas fa-info-circle me-2"></i>
               <strong>Note:</strong> Full system backup may take 15-30 minutes depending on data size.
            </div>
            <div class="mb-3">
               <h6>Recent Backups</h6>
               <ul class="list-unstyled">
                  <li class="mb-2">
                     <i class="fas fa-check-circle text-success me-2"></i>
                     Full Backup - Dec 15, 2024 02:00 AM
                  </li>
                  <li class="mb-2">
                     <i class="fas fa-check-circle text-success me-2"></i>
                     Database Backup - Dec 14, 2024 11:30 PM
                  </li>
               </ul>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-warning">Start Backup</button>
         </div>
      </div>
   </div>
</div>

<!-- Statistics Modal -->
<div class="modal fade" id="statisticsModal" tabindex="-1" aria-labelledby="statisticsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="statisticsModalLabel">Detailed System Statistics</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-6">
                  <div class="card mb-3">
                     <div class="card-body">
                        <h6 class="card-title">User Statistics</h6>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Total Users:</span>
                           <strong>1,245</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Active Today:</span>
                           <strong>89</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>New This Month:</span>
                           <strong>23</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                           <span>Administrators:</span>
                           <strong>5</strong>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="card mb-3">
                     <div class="card-body">
                        <h6 class="card-title">System Performance</h6>
                        <div class="d-flex justify-content-between mb-2">
                           <span>System Uptime:</span>
                           <strong class="text-success">99.8%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>Response Time:</span>
                           <strong>245ms</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                           <span>CPU Usage:</span>
                           <strong class="text-warning">45%</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                           <span>Memory Usage:</span>
                           <strong class="text-info">62%</strong>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Export Statistics</button>
         </div>
      </div>
   </div>
</div>

<script>
function saveAdminProfile() {
    // Add save profile functionality
    alert('Profile updated successfully!');
    $('#editAdminModal').modal('hide');
}

function changePassword() {
    // Add password change functionality
    alert('Password changed successfully!');
    $('#changePasswordModal').modal('hide');
}

function saveNote() {
    // Add save note functionality
    alert('Note saved successfully!');
    $('#addNoteModal').modal('hide');
}

function assignRole() {
    // Add assign role functionality
    alert('Role assigned successfully!');
    $('#assignRoleModal').modal('hide');
}

function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling;
    const icon = button.querySelector('i');

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Role description updates
document.getElementById('roleSelect').addEventListener('change', function() {
    const descriptions = {
        'admin': 'Full system access with all administrative privileges including user management, system configuration, and security settings.',
        'coordinator': 'Manage courses, schedules, academic content, and coordinate with faculty members.',
        'moderator': 'Review and moderate user-generated content, manage announcements, and handle content-related issues.',
        'support': 'Provide technical support to users, handle help desk tickets, and assist with system-related queries.'
    };

    document.getElementById('roleDescription').value = descriptions[this.value] || '';
});

function savePermissions() {
    // Add save permissions functionality
    alert('Permissions updated successfully!');
    $('#editPermissionsModal').modal('hide');

    // Optionally refresh the permissions display
    location.reload();
}
</script>
@endsection
