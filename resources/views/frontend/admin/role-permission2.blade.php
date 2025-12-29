@extends('frontend.layouts.main_master')
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      @if(session('success'))
      <script>
         Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
         });
      </script>
      @endif
      @if(session('error'))
      <script>
         Swal.fire({
            title: 'Error!',
            text: '{{ session('error') }}',
            icon: 'error',
            confirmButtonText: 'OK'
         });
      </script>
      @endif
      <div class="row">
         <!-- Added Administration title and moved Add Administration button to right side -->
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="heading mb-0">User Management</h2>
            <div class="d-flex align-items-center gap-3">
               <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#addAdministratorOffcanvas">+ Add User</a>
               <ul class="nav nav-pills mix-chart-tab user-m-tabe" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link active" data-series="colm" id="pills-colm-tab" data-bs-toggle="pill" data-bs-target="#pills-colm" type="button" role="tab" aria-selected="false">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                           <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                              <rect x="0" y="0" width="24" height="24" />
                              <path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z" fill="#000000" />
                              <path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z" fill="#000000" opacity="0.3" />
                           </g>
                        </svg>
                     </button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" data-series="list" id="pills-week-tab" data-bs-toggle="pill" data-bs-target="#pills-list" type="button" role="tab" aria-selected="true">
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1" class="svg-main-icon">
                           <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                              <rect x="0" y="0" width="24" height="24" />
                              <rect fill="#000000" opacity="0.3" x="4" y="4" width="4" height="4" rx="1" />
                              <path d="M5,10 L7,10 C7.55228475,10 8,10.4477153 8,11 L8,13 C8,13.5522847 7.55228475,14 7,14 L5,14 C4.44771525,14 4,13.5522847 4,13 L4,11 C4,10.4477153 4.44771525,10 5,10 Z M11,4 L13,4 C13.5522847,4 14,4.44771525 14,5 L14,7 C14,7.55228475 13.5522847,8 13,8 L11,8 C10.4477153,8 10,7.55228475 10,7 L10,5 C10,4.44771525 10.4477153,4 11,4 Z M11,10 L13,10 C13.5522847,10 14,10.4477153 14,11 L14,13 C14,13.5522847 13.5522847,14 13,14 L11,14 C10.4477153,14 10,13.5522847 10,13 L10,11 C10,10.4477153 10.4477153,10 11,10 Z M17,4 L19,4 C19.5522847,4 20,4.44771525 20,5 L20,7 C20,7.55228475 19.5522847,8 19,8 L17,8 C16.4477153,8 16,7.55228475 16,7 L16,5 C16,4.44771525 16.4477153,4 17,4 Z M17,10 L19,10 C19.5522847,10 20,10.4477153 20,11 L20,13 C20,13.5522847 19.5522847,14 19,14 L17,14 C16.4477153,14 16,13.5522847 16,13 L16,11 C16,10.4477153 16.4477153,10 17,10 Z M5,16 L7,16 C7.55228475,16 8,16.4477153 8,17 L8,19 C8,19.5522847 7.55228475,20 7,20 L5,20 C4.44771525,20 4,19.5522847 4,19 L4,17 C4,16.4477153 4.44771525,16 5,16 Z M11,16 L13,16 C13.5522847,16 14,16.4477153 14,17 L14,19 C14,19.5522847 13.5522847,20 13,20 L11,20 C10.4477153,20 10,19.5522847 10,19 L10,17 C10,16.4477153 10.4477153,16 11,16 Z M17,16 L19,16 C19.5522847,16 20,16.4477153 20,17 L20,19 C20,19.5522847 19.5522847,20 19,20 L17,20 C16.4477153,20 16,19.5522847 16,19 L16,17 C16,16.4477153 16.4477153,16 17,16 Z" fill="#000000" />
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
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 @forelse($users as $user)
                                 <tr>
                                    <td>
                                       <div class="form-check custom-checkbox">
                                          <input type="checkbox" class="form-check-input" id="customCheckBox{{ $user->id }}">
                                          <label class="form-check-label" for="customCheckBox{{ $user->id }}"></label>
                                       </div>
                                    </td>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <div class="avatar rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                             {{ strtoupper(substr($user->name, 0, 1)) }}
                                          </div>
                                          <div class="ms-2">
                                             <p class="mb-0">{{ $user->name }}</p>
                                             <small class="text-muted">{{ $user->type ?? 'N/A' }}</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                       @if($user->role)
                                       <span class="badge bg-info">{{ $user->role->name }}</span>
                                       @else
                                       <span class="badge bg-secondary">No Role</span>
                                       @endif
                                    </td>
                                    <td>{{ ucfirst($user->type ?? 'N/A') }}</td>
                                    <td><span class="badge {{ $user->status == 'Active' ? 'bg-success' : 'bg-danger' }}">{{ $user->status }}</span></td>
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
                                             <a class="dropdown-item" href="#" onclick="viewUser({{ $user->id }})">View Details</a>
                                             <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editAdministratorOffcanvas" onclick="editUser({{ $user->id }})">Edit</a>
                                             <a class="dropdown-item" href="#" onclick="deleteUser({{ $user->id }}, '{{ $user->name }}')">Delete</a>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                                 @empty
                                 <tr>
                                    <td colspan="7" class="text-center">No users found</td>
                                 </tr>
                                 @endforelse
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
      <h5 class="offcanvas-title" id="addAdministratorOffcanvasLabel">Add New User</h5>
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
            <button class="nav-link" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab" aria-controls="roles" aria-selected="false">
               Roles & Permissions
            </button>
         </li>
      </ul>

      <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
         @csrf
         <div class="tab-content" id="addAdminTabContent">
            <!-- Basic Information Tab -->
            <div class="tab-pane fade show active" id="basic-info" role="tabpanel" aria-labelledby="basic-info-tab">
               <div class="row g-3">
                  <div class="col-md-12">
                     <label for="name" class="form-label">Full Name *</label>
                     <input type="text" class="form-control" id="name" name="name" required>
                  </div>
                  <div class="col-md-6">
                     <label for="email" class="form-label">Email Address *</label>
                     <input type="email" class="form-control" id="email" name="email" required>
                  </div>
                  <div class="col-md-6">
                     <label for="password" class="form-label">Password *</label>
                     <input type="password" class="form-control" id="password" name="password" required>
                  </div>
                  <div class="col-md-6">
                     <label for="phone_number" class="form-label">Phone Number</label>
                     <input type="tel" class="form-control" id="phone_number" name="phone_number">
                  </div>
                  <div class="col-md-6">
                     <label for="cnic" class="form-label">CNIC</label>
                     <input type="text" class="form-control" id="cnic" name="cnic">
                  </div>
                  <div class="col-md-6">
                     <label for="role_id" class="form-label">Role *</label>
                     <select class="form-select" id="role_id" name="role_id" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                              <option value="{{ $role->id }}">{{ $role->name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- <div class="col-md-6">
                     <label for="type" class="form-label">User Type *</label>
                     <select class="form-select" id="type" name="type" required>
                        <option value="">Select Type</option>
                        <option value="Student">Student</option>
                        <option value="Faculty">Faculty</option>
                        <option value="Admin">Admin</option>
                     </select>
                  </div> -->
                  <div class="col-md-6">
                     <label for="gender" class="form-label">Gender</label>
                     <select class="form-select" id="gender" name="gender">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                     </select>
                  </div>
                  <div class="col-md-6">
                     <label for="date_of_birth" class="form-label">Date of Birth</label>
                     <input type="date" class="form-control" id="date_of_birth" name="date_of_birth">
                  </div>
                  <div class="col-md-6">
                     <label for="status" class="form-label">Status *</label>
                     <select class="form-select" id="status" name="status" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                     </select>
                  </div>
                  <div class="col-md-6">
                     <label for="profile_picture" class="form-label">Profile Picture</label>
                     <input type="file" class="form-control" id="profile_picture" name="profile_picture" accept="image/*">
                  </div>
               </div>
               <div class="d-flex justify-content-end gap-2 mt-3">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                  <button type="submit" class="btn btn-success">Create User</button>
               </div>
            </div>
         </div>
      </form>
            <!-- Roles & Permissions Tab -->
            <div class="tab-pane fade" id="roles" role="tabpanel" aria-labelledby="roles-tab">
               <div class="d-flex justify-content-end mb-3">
                  <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#roleModal">
                     + Role
                  </button>
               </div>
               
               <!-- Roles Table -->
               <div class="card">
                  <div class="card-body">
                     <div class="table-responsive">
                        <table class="table table-striped">
                           <thead>
                              <tr>
                                 <th>Role Name</th>
                                 <th>Permissions Count</th>
                                 <th>Actions</th>
                              </tr>
                           </thead>
                           <tbody>
                              @forelse($roles as $role)
                              <tr>
                                 <td>{{ $role->name }}</td>
                                 <td><span class="badge bg-primary">{{ $role->permissions->count() }}</span></td>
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
                                          <a class="dropdown-item" href="javascript:void(0)" onclick="editPermissions({{ $role->id }})">Edit Permissions</a>
                                          <a class="dropdown-item" href="javascript:void(0)" onclick="deleteRole({{ $role->id }}, '{{ $role->name }}')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                              @empty
                              <tr>
                                 <td colspan="3" class="text-center">No roles found</td>
                              </tr>
                              @endforelse
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
               
               <!-- Permissions Table -->
               <div class="card mt-4">
                  <div class="card-header d-flex justify-content-between align-items-center">
                     <h5 class="mb-0">Permissions</h5>
                     <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#permissionModal">
                        + Permission
                     </button>
                  </div>
                  <div class="card-body">
                     <div class="table-responsive">
                        <table class="table table-striped">
                           <thead>
                              <tr>
                                 <th>Permission Name</th>
                                 <th>Actions</th>
                              </tr>
                           </thead>
                           <tbody>
                              @forelse($permissions as $permission)
                              <tr>
                                 <td>{{ ucwords(str_replace('_', ' ', $permission->name)) }}</td>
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
                                          <a class="dropdown-item" href="javascript:void(0)" onclick="editPermission({{ $permission->id }}, '{{ $permission->name }}')">Edit</a>
                                          <a class="dropdown-item" href="javascript:void(0)" onclick="deletePermission({{ $permission->id }}, '{{ $permission->name }}')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                              @empty
                              <tr>
                                 <td colspan="2" class="text-center">No permissions found</td>
                              </tr>
                              @endforelse
                           </tbody>
                        </table>
                     </div>
                  </div>
               </div>
                
               <!-- <form action="{{ route('roles.store') }}" method="POST">
                  @csrf
                  <div class="mb-4">
                     <h6 class="mb-3">Select Role</h6>
                     <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="roleAdmin" name="role" value="Admin" onchange="updatePermissions('Admin')">
                        <label class="form-check-label" for="roleAdmin">
                           <strong>Super Admin</strong>
                           <small class="d-block text-muted">Administrative access with user management capabilities</small>
                        </label>
                     </div>
                     <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="roleDean" name="role" value="Dean" onchange="updatePermissions('Dean')">
                        <label class="form-check-label" for="roleDean">
                           <strong>Dean</strong>
                           <small class="d-block text-muted">Manage courses, academic content, and student enrollments</small>
                        </label>
                     </div>
                     <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" id="roleHOD" name="role" value="HOD" onchange="updatePermissions('HOD')">
                        <label class="form-check-label" for="roleHOD">
                           <strong>HOD</strong>
                           <small class="d-block text-muted">Lead the department, manage faculty, research activities, and student affairs</small>
                        </label>
                     </div>
                  </div>
                  <div class="mb-4">
                     <h6 class="mb-3">Permissions</h6>
                     <div class="row">
                        <div class="col-md-6">
                           <h6 class="mb-2">User Management</h6>
                           <div class="form-check mb-1">
                              <input class="form-check-input" type="checkbox" id="permViewUsers" name="permissions[]" value="view_users">
                              <label class="form-check-label" for="permViewUsers">View Users</label>
                           </div>
                           <div class="form-check mb-1">
                              <input class="form-check-input" type="checkbox" id="permCreateUsers" name="permissions[]" value="create_users">
                              <label class="form-check-label" for="permCreateUsers">Create Users</label>
                           </div>
                           <div class="form-check mb-1">
                              <input class="form-check-input" type="checkbox" id="permEditUsers" name="permissions[]" value="edit_users">
                              <label class="form-check-label" for="permEditUsers">Edit Users</label>
                           </div>
                           <div class="form-check mb-3">
                              <input class="form-check-input" type="checkbox" id="permDeleteUsers" name="permissions[]" value="delete_users">
                              <label class="form-check-label" for="permDeleteUsers">Delete Users</label>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <h6 class="mb-2">Course Management</h6>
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
                           <div class="form-check mb-1">
                              <input class="form-check-input" type="checkbox" id="permDeleteCourses" name="permissions[]" value="delete_courses">
                              <label class="form-check-label" for="permDeleteCourses">Delete Courses</label>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="d-flex justify-content-end">
                     <button type="submit" class="btn btn-success">Create Role & Permissions</button>
                  </div>
               </form> -->
            </div>
         </div>
   </div>
</div>
<!-- Enhanced Edit Administrator Off-canvas with 2 fields per row and roles/permissions -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editAdministratorOffcanvas" aria-labelledby="editAdministratorOffcanvasLabel">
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

<!-- Role Modal -->
<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="roleModalLabel">Create New Role</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <form action="{{ route('roles.store') }}" method="POST">
            @csrf
            <div class="modal-body">
               <div class="mb-3">
                  <label for="roleName" class="form-label">Role Name *</label>
                  <input type="text" class="form-control" id="roleName" name="name" required>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-success">Create Role</button>
            </div>
         </form>
      </div>
   </div>
</div>

<!-- Permission Modal -->
<div class="modal fade" id="permissionModal" tabindex="-1" aria-labelledby="permissionModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="permissionModalLabel">Create New Permission</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <form action="{{ route('permissions.store') }}" method="POST">
            @csrf
            <div class="modal-body">
               <div class="mb-3">
                  <label for="permissionName" class="form-label">Permission Name *</label>
                  <input type="text" class="form-control" id="permissionName" name="name" required>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-info">Create Permission</button>
            </div>
         </form>
      </div>
   </div>
</div>

<!-- Edit Permissions Modal -->
<div class="modal fade" id="editPermissionsModal" tabindex="-1" aria-labelledby="editPermissionsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editPermissionsModalLabel">Edit Role Permissions</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <form id="editPermissionsForm">
               @csrf
               <input type="hidden" id="editRoleId" name="role_id">
               <div class="table-responsive">
                  <table class="table table-bordered">
                     <thead>
                        <tr>
                           <th>Module Name</th>
                           <th>Permissions</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td><strong>Dashboard</strong></td>
                           <td>
                              @foreach($permissions as $permission)
                                 @if(str_contains($permission->name, 'dashboard'))
                                 <div class="form-check form-check-inline">
                                    <input class="form-check-input permission-checkbox" type="checkbox" 
                                           id="perm_{{ $permission->id }}" 
                                           name="permissions[]" 
                                           value="{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                       {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                    </label>
                                 </div>
                                 @endif
                              @endforeach
                           </td>
                        </tr>
                        <tr>
                           <td><strong>User Management</strong></td>
                           <td>
                              @foreach($permissions as $permission)
                                 @if(str_contains($permission->name, 'user'))
                                 <div class="form-check form-check-inline">
                                    <input class="form-check-input permission-checkbox" type="checkbox" 
                                           id="perm_{{ $permission->id }}" 
                                           name="permissions[]" 
                                           value="{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                       {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                    </label>
                                 </div>
                                 @endif
                              @endforeach
                           </td>
                        </tr>
                        <tr>
                           <td><strong>Class Management</strong></td>
                           <td>
                              @foreach($permissions as $permission)
                                 @if(str_contains($permission->name, 'class') || str_contains($permission->name, 'course'))
                                 <div class="form-check form-check-inline">
                                    <input class="form-check-input permission-checkbox" type="checkbox" 
                                           id="perm_{{ $permission->id }}" 
                                           name="permissions[]" 
                                           value="{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                       {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                    </label>
                                 </div>
                                 @endif
                              @endforeach
                           </td>
                        </tr>
                        <tr>
                           <td><strong>Content Management</strong></td>
                           <td>
                              @foreach($permissions as $permission)
                                 @if(str_contains($permission->name, 'content') || str_contains($permission->name, 'manage'))
                                 <div class="form-check form-check-inline">
                                    <input class="form-check-input permission-checkbox" type="checkbox" 
                                           id="perm_{{ $permission->id }}" 
                                           name="permissions[]" 
                                           value="{{ $permission->id }}">
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                       {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                    </label>
                                 </div>
                                 @endif
                              @endforeach
                           </td>
                        </tr>
                     </tbody>
                  </table>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="savePermissions()">Save Permissions</button>
         </div>
      </div>
   </div>
</div>

<!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="editPermissionModalLabel">Edit Permission</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <form id="editPermissionForm">
            @csrf
            <input type="hidden" id="editPermissionId" name="permission_id">
            <div class="modal-body">
               <div class="mb-3">
                  <label for="editPermissionName" class="form-label">Permission Name *</label>
                  <input type="text" class="form-control" id="editPermissionName" name="name" required>
               </div>
            </div>
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-warning">Update Permission</button>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
   function viewRolePermissions(roleId) {
      fetch(`/roles/${roleId}/permissions`)
         .then(response => response.json())
         .then(data => {
            if (data.error) {
               alert(data.error);
               return;
            }

            let permissionsList = data.permissions.join(', ');
            alert(`${data.role} Role Permissions:\n\nPermissions: ${permissionsList || 'No permissions assigned'}`);
         })
         .catch(error => {
            console.error('Error:', error);
            alert('Error fetching role permissions');
         });
   }

   function updatePermissions(role) {
      // Clear all permissions first
      document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
         checkbox.checked = false;
      });

      // Auto-select permissions based on role
      if (role === 'Admin') {
         document.getElementById('permViewUsers').checked = true;
         document.getElementById('permCreateUsers').checked = true;
         document.getElementById('permEditUsers').checked = true;
         document.getElementById('permDeleteUsers').checked = true;
         document.getElementById('permViewSettings').checked = true;
         document.getElementById('permEditSettings').checked = true;
         document.getElementById('permViewReports').checked = true;
         document.getElementById('permManageBackups').checked = true;
      } else if (role === 'Dean') {
         document.getElementById('permViewCourses').checked = true;
         document.getElementById('permCreateCourses').checked = true;
         document.getElementById('permEditCourses').checked = true;
         document.getElementById('permManageEnrollments').checked = true;
         document.getElementById('permViewUsers').checked = true;
      } else if (role === 'HOD') {
         document.getElementById('permViewCourses').checked = true;
         document.getElementById('permCreateCourses').checked = true;
         document.getElementById('permEditCourses').checked = true;
         document.getElementById('permViewUsers').checked = true;
      }
      
      // Show submit button after permissions are selected
      document.getElementById('roleSubmitBtn').style.display = 'block';
   }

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

   // Simple form submission - no AJAX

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

   // Role management functions
   function editPermissions(roleId) {
      console.log('Editing permissions for role ID:', roleId);
      
      // Set role ID in hidden input
      document.getElementById('editRoleId').value = roleId;
      
      // Clear all checkboxes first
      document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
         checkbox.checked = false;
      });
      
      // Fetch role permissions and check appropriate boxes
      fetch(`/roles/${roleId}/permissions`)
         .then(response => response.json())
         .then(data => {
            if (data.permissions) {
               // Get all permission checkboxes
               const allCheckboxes = document.querySelectorAll('.permission-checkbox');
               
               allCheckboxes.forEach(checkbox => {
                  const permissionId = checkbox.value;
                  // Find permission name by ID and check if it's in the role's permissions
                  const label = checkbox.nextElementSibling.textContent.toLowerCase().replace(/\s+/g, '_');
                  
                  // Check if this permission name exists in role's permissions
                  const hasPermission = data.permissions.some(permName => 
                     permName.toLowerCase().replace(/\s+/g, '_') === label
                  );
                  
                  if (hasPermission) {
                     checkbox.checked = true;
                  }
               });
            }
         })
         .catch(error => console.error('Error:', error));
      
      const modal = new bootstrap.Modal(document.getElementById('editPermissionsModal'));
      modal.show();
   }
   
   function savePermissions() {
      const roleId = document.getElementById('editRoleId').value;
      const checkedPermissions = [];
      
      document.querySelectorAll('.permission-checkbox:checked').forEach(checkbox => {
         checkedPermissions.push(checkbox.value);
      });
      
      // Send data to server using named route
      fetch('{{ route("roles.update-permissions") }}', {
         method: 'POST',
         headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         },
         body: JSON.stringify({
            role_id: roleId,
            permissions: checkedPermissions
         })
      })
      .then(response => response.json())
      .then(data => {
         if (data.success) {
            alert('Permissions updated successfully!');
            location.reload();
         } else {
            alert('Error: ' + (data.message || 'Failed to update permissions'));
         }
      })
      .catch(error => {
         console.error('Error:', error);
         alert('Failed to update permissions');
      });
      
      const modal = bootstrap.Modal.getInstance(document.getElementById('editPermissionsModal'));
      modal.hide();
   }

   function deleteRole(roleId, roleName) {
      Swal.fire({
         title: 'Are you sure?',
         text: `You want to delete role "${roleName}"? This action cannot be undone!`,
         icon: 'warning',
         showCancelButton: true,
         confirmButtonColor: '#d33',
         cancelButtonColor: '#3085d6',
         confirmButtonText: 'Yes, delete it!',
         cancelButtonText: 'Cancel'
      }).then((result) => {
         if (result.isConfirmed) {
            fetch(`/roles/${roleId}`, {
               method: 'DELETE',
               headers: {
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               }
            })
            .then(response => response.json())
            .then(data => {
               if (data.success) {
                  Swal.fire({
                     title: 'Deleted!',
                     text: `Role "${roleName}" has been deleted successfully.`,
                     icon: 'success',
                     timer: 2000,
                     showConfirmButton: false
                  });
                  location.reload();
               } else {
                  Swal.fire({
                     title: 'Error!',
                     text: data.message || 'Failed to delete role',
                     icon: 'error'
                  });
               }
            })
            .catch(error => {
               console.error('Error:', error);
               Swal.fire({
                  title: 'Error!',
                  text: 'Failed to delete role',
                  icon: 'error'
               });
            });
         }
      });
   }

   // Permission management functions
   function editPermission(permissionId, permissionName) {
      // Set permission data in modal
      document.getElementById('editPermissionId').value = permissionId;
      document.getElementById('editPermissionName').value = permissionName;
      
      // Show modal
      const modal = new bootstrap.Modal(document.getElementById('editPermissionModal'));
      modal.show();
   }
   
   // Handle edit permission form submission
  // Handle edit permission form submission
document.addEventListener('DOMContentLoaded', function() {
   document.getElementById('editPermissionForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const permissionId = document.getElementById('editPermissionId').value;
      const newName = document.getElementById('editPermissionName').value;
      
      fetch(`/permissions/${permissionId}`, {
         method: 'PUT',
         headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         },
         body: JSON.stringify({
            name: newName
         })
      })
      .then(response => response.json())
      .then(data => {
         if (data.success) {
            Swal.fire({
               icon: 'success',
               title: 'Updated',
               text: 'Permission updated successfully'
            }).then(() => {
               location.reload();
            });
         } else {
            Swal.fire({
               icon: 'error',
               title: 'Error',
               text: data.message || 'Failed to update permission'
            });
         }
      })
      .catch(error => {
         console.error('Error:', error);
         Swal.fire({
            icon: 'error',
            title: 'Failed',
            text: 'Failed to update permission'
         });
      });
      
      const modal = bootstrap.Modal.getInstance(document.getElementById('editPermissionModal'));
      modal.hide();
   });
});


   function deletePermission(permissionId, permissionName) {
      Swal.fire({
         title: 'Are you sure?',
         text: `You want to delete permission "${permissionName}"? This action cannot be undone!`,
         icon: 'warning',
         showCancelButton: true,
         confirmButtonColor: '#d33',
         cancelButtonColor: '#3085d6',
         confirmButtonText: 'Yes, delete it!',
         cancelButtonText: 'Cancel'
      }).then((result) => {
         if (result.isConfirmed) {
            fetch(`/permissions/${permissionId}`, {
               method: 'DELETE',
               headers: {
                  'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
               }
            })
            .then(response => response.json())
            .then(data => {
               if (data.success) {
                  Swal.fire({
                     title: 'Deleted!',
                     text: `Permission "${permissionName}" has been deleted successfully.`,
                     icon: 'success',
                     timer: 2000,
                     showConfirmButton: false
                  });
                  location.reload();
               } else {
                  Swal.fire({
                     title: 'Error!',
                     text: data.message || 'Failed to delete permission',
                     icon: 'error'
                  });
               }
            })
            .catch(error => {
               console.error('Error:', error);
               Swal.fire({
                  title: 'Error!',
                  text: 'Failed to delete permission',
                  icon: 'error'
               });
            });
         }
      });
   }

   // User management functions
   function viewUser(userId) {
      console.log('Viewing user with ID:', userId);
      // Add view user logic here
   }

   function editUser(userId) {
      console.log('Editing user with ID:', userId);
      // Add edit user logic here
   }

   function deleteUser(userId, userName) {
      if (confirm(`Are you sure you want to delete user "${userName}"?`)) {
         // Add delete user logic here
         console.log('Deleting user with ID:', userId);
      }
   }

   document.addEventListener('DOMContentLoaded', function() {
      // Auto-switch to permissions tab when role is selected
      document.querySelectorAll('input[name="role"]').forEach(radio => {
         radio.addEventListener('change', function() {
            // Switch to permissions tab
            const permissionsTab = new bootstrap.Tab(document.getElementById('permissions-tab'));
            permissionsTab.show();
         });
      });
   });
</script>
@endsection