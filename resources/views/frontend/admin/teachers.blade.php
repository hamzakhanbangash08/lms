@extends('frontend.layouts.main_master')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <h4 class="heading mb-0">Faculty Management</h4>
               <div class="d-flex align-items-center">
                  <!-- Toggle Filters -->
                  <button class="btn btn-secondary me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <!-- Add Faculty -->
                  <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addTeacherOffcanvas" aria-controls="addTeacherOffcanvas">
                  <i class="fas fa-plus me-1"></i> Add Faculty
                  </button>
                  <!-- Bulk Upload Button -->
                  <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#bulkUploadModal">
                  <i class="fas fa-file-upload me-1"></i> Bulk Upload
                  </button>
                  <!-- Tab Switcher -->
                  <ul class="nav nav-pills mix-chart-tab user-m-tabe" id="pills-tab" role="tablist">
                     <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-series="colm" id="pills-colm-tab" data-bs-toggle="pill" data-bs-target="#pills-colm" type="button" role="tab" aria-selected="false">
                           <!-- Column View Icon -->
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                              <path d="M10.5,5 L19.5,5 C20.3,5 21,5.7 21,6.5C21,7.3 20.3,8 19.5,8H10.5C9.7,8 9,7.3 9,6.5C9,5.7 9.7,5 10.5,5Z M10.5,10H19.5C20.3,10 21,10.7 21,11.5C21,12.3 20.3,13 19.5,13H10.5C9.7,13 9,12.3 9,11.5C9,10.7 9.7,10 10.5,10Z M10.5,15H19.5C20.3,15 21,15.7 21,16.5C21,17.3 20.3,18 19.5,18H10.5C9.7,18 9,17.3 9,16.5C9,15.7 9.7,15 10.5,15Z" fill="#000"/>
                              <circle cx="5.5" cy="6.5" r="1.5" fill="#000"/>
                              <circle cx="5.5" cy="11.5" r="1.5" fill="#000"/>
                              <circle cx="5.5" cy="16.5" r="1.5" fill="#000"/>
                           </svg>
                        </button>
                     </li>
                     <li class="nav-item" role="presentation">
                        <button class="nav-link" data-series="list" id="pills-list-tab" data-bs-toggle="pill" data-bs-target="#pills-list" type="button" role="tab" aria-selected="true">
                           <!-- Grid View Icon -->
                           <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                              <rect x="4" y="4" width="4" height="4" rx="1" fill="#000" opacity="0.3"/>
                              <rect x="11" y="4" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="18" y="4" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="4" y="11" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="11" y="11" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="18" y="11" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="4" y="18" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="11" y="18" width="4" height="4" rx="1" fill="#000"/>
                              <rect x="18" y="18" width="4" height="4" rx="1" fill="#000"/>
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
                     <!-- Reset Button -->
                     <div class="col-md-12 mb-2">
                        <button class="btn btn-outline-secondary btn-sm" id="resetFilters">
                           <i class="fas fa-refresh me-1"></i> Reset All Filters
                        </button>
                     </div>
                     <!-- Search Input -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-search me-1"></i> Search</label>
                        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Search by name, email, phone...">
                     </div>
                     <!-- Department Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                        <select id="departmentFilter" class="form-select form-select-sm">
                           <option value="">All Departments</option>
                           @foreach($departments as $dept)
                           <option value="{{ $dept->id }}">{{ $dept->department_name }}</option>
                           @endforeach
                        </select>
                     </div>
                     <!-- Designation Filter -->
                     <div class="col-md-2">
                        <label class="form-label small mb-1"><i class="fas fa-user-tie me-1"></i> Designation</label>
                        <select id="designationFilter" class="form-select form-select-sm">
                           <option value="">All Designations</option>
                           <option value="1">Professor</option>
                           <option value="2">Associate Professor</option>
                           <option value="3">Assistant Professor</option>
                           <option value="4">Lecturer</option>
                        </select>
                     </div>
                     <!-- Status Filter -->
                     <div class="col-md-2">
                        <label class="form-label small mb-1"><i class="fas fa-toggle-on me-1"></i> Status</label>
                        <select id="statusFilter" class="form-select form-select-sm">
                           <option value="">All Status</option>
                           <option value="Active">Active</option>
                           <option value="Inactive">Inactive</option>
                           <option value="On Leave">On Leave</option>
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
                      @foreach($faculties as $faculty) 
                        <div class="col-xl-4 col-lg-6 col-sm-6">
                        <div class="card">
                           <div class="card-body">
                              <div class="card-use-box">
                                 <div class="crd-bx-img">
                                    <!-- <img src="{{ $faculty->user->profile_picture ? asset($faculty->user->profile_picture) : '../assets/images/profile/friends/f4.jpg' }}" class="rounded-circle" alt=""> -->
                                    <div class="active"></div>
                                 </div>
                                 <div class="card__text">
                                    <h4 class="mb-0">{{ $faculty->user->name }}</h4>
                                    <small class="text-muted">Faculty ID: BBSU-ME-{{ strtoupper(substr($faculty->department->department_name ?? 'GEN', 0, 2)) }}-{{ str_pad($faculty->id, 3, '0', STR_PAD_LEFT) }}</small><br>
                                    <small class="text-primary">{{ $faculty->user->email }}</small>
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
                                       <span>{{$faculty->department->department_name}}</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Designation: </span>
                                       <span>Assistant Professor</span>
                                    </li>
                                    <li>
                                       <span class="card__info__stats">Joining Date: </span>
                                       <span>{{ $faculty->joining_date ? \Carbon\Carbon::parse($faculty->joining_date)->format('d M Y') : 'N/A' }}</span>
                                    </li>
                                 </ul>
                                 <div>
                                    <button class="btn btn-primary btn-sm me-2" onclick="editTeacher({{ $faculty->id }})">
                                    <i class="fas fa-edit me-1"></i>Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteTeacher({{ $faculty->id }}, '{{ $faculty->user->name }}')">
                                    <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     @endforeach 
                   <!-- <div class="col-xl-4 col-lg-6 col-sm-6">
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
                                       <span class="card__info__stats">Designation: </span>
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
                     </div> --> 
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
                                    <th>Faculty Name</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 @foreach($faculties as $faculty)
                                 <tr>
                                    <td>
                                       <div class="form-check custom-checkbox">
                                          <input type="checkbox" class="form-check-input" id="customCheckBox{{ $faculty->id }}" required="">
                                          <label class="form-check-label" for="customCheckBox{{ $faculty->id }}"></label>
                                       </div>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="{{ $faculty->user->profile_picture ? asset($faculty->user->profile_picture) : '../assets/images/contacts/pic2.jpg' }}" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">{{ $faculty->user->name }}</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-{{ strtoupper(substr($faculty->department->department_name ?? 'GEN', 0, 2)) }}-{{ str_pad($faculty->id, 3, '0', STR_PAD_LEFT) }}</small><br>
                                             <small class="text-primary">{{ $faculty->user->email }}</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>{{ $faculty->department->department_name ?? 'N/A' }}</td>
                                    <td>{{ $faculty->designation_id ?? '' }}</td>
                                    <td>{{ $faculty->user->phone_number }}</td>
                                    <td>
                                       <span class="badge badge-{{ $faculty->user->status == 'Active' ? 'primary' : 'secondary' }} light border-0">
                                       {{ $faculty->user->status }} <i class="fa fa-{{ $faculty->user->status == 'Active' ? 'check-circle' : 'times-circle' }} me-1"></i>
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
                                             <a class="dropdown-item" href="{{ route('faculty.show') }}">
                                             View
                                             </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="editTeacher({{ $faculty->id }})">
                                             Edit
                                             </a>
                                             <a class="dropdown-item" href="javascript:void(0);" onclick="deleteTeacher({{ $faculty->id }}, '{{ $faculty->user->name }}')">
                                             Delete
                                             </a>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                                 @endforeach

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
         <div class="d-flex justify-content-between align-items-center Designation-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>
            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Education</div>
            </div>

         </div>
      </div>
      <form action="{{ route('faculty.store') }}" method="POST" enctype="multipart/form-data" id="addTeacherForm">
   @csrf
         <!-- Step 1: Personal Information -->
         <div class="step-content active" id="step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                  @error('image')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="fullName" value="{{ old('name') }}" required>
                  @error('name')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text"  name="father_name" class="form-control @error('father_name') is-invalid @enderror" id="fatherName" value="{{ old('father_name') }}" required>
                  @error('father_name')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC *</label>
                  <input type="text" name="cnic" class="form-control @error('cnic') is-invalid @enderror" id="cnic" placeholder="42101-1234567-1" value="{{ old('cnic') }}" required>
                  @error('cnic')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror" id="dob" value="{{ old('date_of_birth') }}" required>
                  @error('date_of_birth')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control @error('gender') is-invalid @enderror" name="gender" id="gender" required>
                     <option value="">Select Gender</option>
                     <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                     <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                  </select>
                  @error('gender')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Marital Status</label>
                  <select class="form-control @error('marital_status') is-invalid @enderror" name="marital_status" id="maritalStatus">
                     <option value="">Select Status</option>
                     <option value="Single" {{ old('marital_status') == 'Single' ? 'selected' : '' }}>Single</option>
                     <option value="Married" {{ old('marital_status') == 'Married' ? 'selected' : '' }}>Married</option>
                     <option value="Divorced" {{ old('marital_status') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                     <option value="Widowed" {{ old('marital_status') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                  </select>
                  @error('marital_status')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Contact Number *</label>
                  <input type="tel" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" id="contact" placeholder="+92-300-1234567" value="{{ old('phone_number') }}" required>
                  @error('phone_number')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address *</label>
                  <input type="email"  name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="name@bbsutsd.edu.pk" value="{{ old('email') }}" required>
                  @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
            </div>
         </div>
         <!-- Step 2: Educational Qualifications -->
         <div class="step-content" id="step-2">
            <h6 class="mb-3">Educational Qualifications</h6>
            <div class="row">

               <div class="col-12 mb-3">
   <label class="form-label">Department *</label>
   <select class="form-control @error('department_id') is-invalid @enderror" name="department_id" id="department" required>
      <option value="">Select Department</option>

      @foreach ($departments as $dept)
         <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->department_name }}</option>
      @endforeach

   </select>
   @error('department_id')
       <div class="invalid-feedback">{{ $message }}</div>
   @enderror
</div>
               <div class="col-12 mb-3">
                  <label class="form-label">Designation *</label>
                  <select class="form-control @error('designation_id') is-invalid @enderror" name="designation_id" id="Designation" required>
                     <option value="">Select Designation</option>
                     <option value="Professor" {{ old('designation_id') == 'Professor' ? 'selected' : '' }}>Professor</option>
                     <option value="Associate Professor" {{ old('designation_id') == 'Associate Professor' ? 'selected' : '' }}>Associate Professor</option>
                     <option value="Assistant Professor" {{ old('designation_id') == 'Assistant Professor' ? 'selected' : '' }}>Assistant Professor</option>
                     <option value="Senior Lecturer" {{ old('designation_id') == 'Senior Lecturer' ? 'selected' : '' }}>Senior Lecturer</option>
                     <option value="Lecturer" {{ old('designation_id') == 'Lecturer' ? 'selected' : '' }}>Lecturer</option>
                     <option value="Visiting Faculty" {{ old('designation_id') == 'Visiting Faculty' ? 'selected' : '' }}>Visiting Faculty</option>
                  </select>
                  @error('designation_id')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Experience (Years) *</label>
                  <input type="number" name="experience" class="form-control @error('experience') is-invalid @enderror" id="experience" min="0" value="{{ old('experience') }}" required>
                  @error('experience')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Joining Date *</label>
                  <input type="date" name="joining_date" class="form-control @error('joining_date') is-invalid @enderror" id="joiningDate" value="{{ old('joining_date') }}" required>
                  @error('joining_date')
                      <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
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
         <div class="d-flex justify-content-between align-items-center Designation-relative">
            <div class="step-line"></div>
            <div class="step-item active" data-step="1">
               <div class="step-number">1</div>
               <div class="step-title">Personal Info</div>
            </div>
            <div class="step-item" data-step="2">
               <div class="step-number">2</div>
               <div class="step-title">Education</div>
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
                  <div id="currentProfileImage" class="mb-2" style="display: none;">
                     <img id="editProfilePreview" src="" alt="Current Profile" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                     <small class="d-block text-muted mt-1">Current Profile Picture</small>
                  </div>
                  <input type="file" class="form-control" accept="image/*" id="editProfilePicture">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" class="form-control" id="editFullName">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text" class="form-control" id="editFatherName">
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC *</label>
                  <input type="text" class="form-control" id="editCnic" placeholder="42101-1234567-1">
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control" id="editDob">
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control" id="editGender">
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
                  <input type="tel" class="form-control" id="editContact" placeholder="+92-300-1234567">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address *</label>
                  <input type="email" class="form-control" id="editEmail" placeholder="name@bbsutsd.edu.pk">
               </div>
            </div>
         </div>
         <!-- Step 2: Educational Qualifications -->
         <div class="step-content" id="edit-step-2">
            <h6 class="mb-3">Educational Qualifications</h6>
            <div class="row">

               <div class="col-12 mb-3">
                  <label class="form-label">Department *</label>
                  <select class="form-control" id="editDepartment">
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
                  <label class="form-label">Designation *</label>
                  <select class="form-control" id="editDesignation">
                     <option value="">Select Designation</option>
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
                  <input type="number" class="form-control" id="editExperience" min="0">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Joining Date *</label>
                  <input type="date" class="form-control" id="editJoiningDate">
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
<!-- Bulk Upload Modal -->
<div class="modal fade" id="bulkUploadModal" tabindex="-1" aria-labelledby="bulkUploadModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="bulkUploadModalLabel">Bulk Upload Faculty Data</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="mb-3">
               <button type="button" class="btn btn-outline-secondary btn-sm" onclick="downloadTemplate()">
                  <i class="fas fa-download me-1"></i> Download CSV Template
               </button>
               <small class="d-block text-muted mt-1">Download the template to see the required format</small>
            </div>
            <form id="bulkUploadForm" action="{{ route('faculty.bulk-upload') }}" method="POST" enctype="multipart/form-data">
               @csrf
               <div class="mb-3">
                  <label class="form-label">Upload Excel/CSV File</label>
                  <input type="file" class="form-control" name="facultyFile" accept=".csv, .xlsx" required>
                  <small class="text-muted">Allowed formats: CSV, XLSX</small>
               </div>
               <button type="submit" class="btn btn-primary w-100">
               <i class="fas fa-upload me-1"></i> Upload
               </button>
            </form>
         </div>
      </div>
   </div>
</div>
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
       const totalSteps = 2;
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

       // Fetch faculty data via AJAX
       fetch(`/faculty/edit/${teacherId}`, {
           method: 'GET',
           headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
           }
       })
       .then(response => response.json())
       .then(data => {
           // Populate form fields with fetched data
           const faculty = data.faculty;

           document.getElementById('editFullName').value = faculty.user?.name || '';
           document.getElementById('editFatherName').value = faculty.user?.father_name || '';
           document.getElementById('editEmail').value = faculty.user?.email || '';
           document.getElementById('editContact').value = faculty.user?.phone_number || '';
           document.getElementById('editCnic').value = faculty.user?.cnic || '';
           document.getElementById('editDob').value = faculty.user?.date_of_birth || '';
           document.getElementById('editGender').value = faculty.user?.gender || '';
           document.getElementById('editMaritalStatus').value = faculty.user?.marital_status || '';
           document.getElementById('editDesignation').value = faculty.designation_id || '';
           document.getElementById('editExperience').value = faculty.total_experience || '';
           document.getElementById('editJoiningDate').value = faculty.joining_date || '';
           
           // Populate department dropdown dynamically
           const departmentSelect = document.getElementById('editDepartment');
           departmentSelect.innerHTML = '<option value="">Select Department</option>';
           data.departments.forEach(dept => {
               const option = document.createElement('option');
               option.value = dept.id;
               option.textContent = dept.department_name;
               if (faculty.department?.id == dept.id) {
                   option.selected = true;
               }
               departmentSelect.appendChild(option);
           });
           
           // Display current profile image
           const profileImage = faculty.user?.profile_picture;
           const currentImageDiv = document.getElementById('currentProfileImage');
           const profilePreview = document.getElementById('editProfilePreview');
           
           if (profileImage) {
               profilePreview.src = `/${profileImage}`;
               currentImageDiv.style.display = 'block';
           } else {
               currentImageDiv.style.display = 'none';
           }
           
           // Store teacher ID for form submission
           document.getElementById('editTeacherForm').setAttribute('data-teacher-id', teacherId);
       })
       .catch(error => {
           console.error('Error fetching faculty data:', error);
           Swal.fire({
               title: 'Error!',
               text: 'Could not load faculty data.',
               icon: 'error',
               confirmButtonText: 'OK'
           });
       });

       // Show edit offcanvas
       var offcanvas = new bootstrap.Offcanvas(document.getElementById('editTeacherOffcanvas'));
       offcanvas.show();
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
               fetch(`{{ url('/faculty') }}/${teacherId}`, {
                   method: 'DELETE',
                   headers: {
                       'Accept': 'application/json',
                       'X-Requested-With': 'XMLHttpRequest',
                       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                   }
               })
               .then(response => response.json())
               .then(data => {
                   if (data.success) {
                       Swal.fire({
                           title: 'Deleted!',
                           text: data.message,
                           icon: 'success',
                           timer: 2000,
                           showConfirmButton: false
                       }).then(() => {
                           // Remove the row from table instead of reloading
                           const tableRow = document.querySelector(`tr:has(input[id="customCheckBox${teacherId}"])`);
                           if (tableRow) tableRow.remove();
                           
                           // Remove card from card view
                           const cardElement = document.querySelector(`button[onclick="deleteTeacher(${teacherId}, '${teacherName}')"]`)?.closest('.col-xl-4');
                           if (cardElement) cardElement.remove();
                       });
                   } else {
                       Swal.fire('Error!', data.message, 'error');
                   }
               })
               .catch(error => {
                   console.error('Delete error:', error);
                   Swal.fire('Error!', 'Failed to delete faculty member.', 'error');
               });
           }
       });
   }

   // Form will submit normally to the server

   // Debug: Check if form exists
   document.addEventListener('DOMContentLoaded', function() {
       const form = document.getElementById('editTeacherForm');
       console.log('Edit form found:', form);
       if (form) {
           console.log('Form action:', form.action);
           console.log('Form method:', form.method);
       }
   });

   // Handle edit form submission
   document.addEventListener('submit', function(e) {
       console.log('Any form submitted:', e.target.id);
       if (e.target.id === 'editTeacherForm') {
           e.preventDefault();
           console.log('Edit form submitted!');
           
           const teacherId = e.target.getAttribute('data-teacher-id');
           console.log('Teacher ID:', teacherId);

           const formData = new FormData();
           formData.append('name', document.getElementById('editFullName').value);
           formData.append('father_name', document.getElementById('editFatherName').value);
           formData.append('email', document.getElementById('editEmail').value);
           formData.append('phone_number', document.getElementById('editContact').value);
           formData.append('cnic', document.getElementById('editCnic').value);
           formData.append('date_of_birth', document.getElementById('editDob').value);
           formData.append('gender', document.getElementById('editGender').value);
           formData.append('marital_status', document.getElementById('editMaritalStatus').value);
           formData.append('department_id', document.getElementById('editDepartment').value);
           formData.append('designation_id', document.getElementById('editDesignation').value);
           formData.append('experience', document.getElementById('editExperience').value);
           formData.append('joining_date', document.getElementById('editJoiningDate').value);
           formData.append('_method', 'PUT');
           formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

           fetch(`{{ url('/faculty/update') }}/${teacherId}`, {
               method: 'POST',
               headers: {
                   'Accept': 'application/json',
                   'X-Requested-With': 'XMLHttpRequest'
               },
               body: formData
           })
           .then(res => res.json())
           .then(data => {
               if (data.success) {
                   Swal.fire({
                       icon: 'success',
                       title: 'Updated',
                       text: data.message,
                       timer: 2000,
                       showConfirmButton: false
                   }).then(() => location.reload());
               } else {
                   Swal.fire('Error', data.message, 'error');
               }
           })
           .catch(() => {
               Swal.fire('Error', 'Update failed', 'error');
           });
       }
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
   
   // Toggle Filters
   document.getElementById('toggleFilters')?.addEventListener('click', function() {
       const filterCard = document.getElementById('filterCard');
       if (filterCard.style.display === 'none') {
           filterCard.style.display = 'block';
       } else {
           filterCard.style.display = 'none';
       }
   });

   // Reset filters
   document.getElementById('resetFilters')?.addEventListener('click', function() {
       document.getElementById('searchInput').value = '';
       document.getElementById('departmentFilter').value = '';
       document.getElementById('designationFilter').value = '';
       document.getElementById('statusFilter').value = '';
       performSearch();
   });
   
let searchTimeout;

function performSearch() {
    const filters = {
        search: document.getElementById('searchInput')?.value || '',
        department: document.getElementById('departmentFilter')?.value || '',
        designation: document.getElementById('designationFilter')?.value || '',
        status: document.getElementById('statusFilter')?.value || ''
    };
    
    console.log('Performing search with filters:', filters);

    const params = new URLSearchParams(filters);

    fetch(`{{ route('faculty.index') }}?${params.toString()}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => {
        console.log('Response status:', res.status);
        return res.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            console.log('Updating faculty list with', data.faculties.length, 'results');
            updateFacultyList(data.faculties);
        }
    })
    .catch(err => {
        console.error('Search error:', err);
    });
}

function updateFacultyList(faculties) {
    // Update Card View
    const cardContainer = document.querySelector('#pills-list .row');
    cardContainer.innerHTML = '';
    
    // Update Table View
    const tableBody = document.querySelector('#pills-colm tbody');
    tableBody.innerHTML = '';

    if (faculties.length === 0) {
        cardContainer.innerHTML = '<div class="col-12 text-center text-muted">No faculty found</div>';
        tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No faculty found</td></tr>';
        return;
    }

    faculties.forEach(faculty => {
        // Card View HTML
        cardContainer.innerHTML += `
        <div class="col-xl-4 col-lg-6 col-sm-6">
            <div class="card">
                <div class="card-body">
                    <div class="card-use-box">
                        <div class="card__text">
                            <h4 class="mb-0">${faculty.user.name}</h4>
                            <small class="text-muted">Faculty ID: BBSU-${faculty.department?.department_name?.substring(0,2) || 'GEN'}-${String(faculty.id).padStart(3, '0')}</small><br>
                            <small class="text-primary">${faculty.user.email}</small>
                        </div>
                        <ul class="post-pos">
                            <li><span class="card__info__stats">Department: </span><span>${faculty.department?.department_name || 'N/A'}</span></li>
                            <li><span class="card__info__stats">Status: </span><span>${faculty.user.status || 'Active'}</span></li>
                        </ul>
                        <div>
                            <button class="btn btn-primary btn-sm me-2" onclick="editTeacher(${faculty.id})">
                                <i class="fas fa-edit me-1"></i>Edit
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="deleteTeacher(${faculty.id}, '${faculty.user.name}')">
                                <i class="fas fa-trash me-1"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;
        
        // Table View HTML
        tableBody.innerHTML += `
        <tr>
            <td><div class="form-check custom-checkbox"><input type="checkbox" class="form-check-input" id="customCheckBox${faculty.id}"><label class="form-check-label" for="customCheckBox${faculty.id}"></label></div></td>
            <td>
                <div class="d-flex align-items-center">
                    <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                    <div class="ms-2">
                        <p class="mb-0">${faculty.user.name}</p>
                        <small class="text-muted">Faculty ID: BBSU-${faculty.department?.department_name?.substring(0,2) || 'GEN'}-${String(faculty.id).padStart(3, '0')}</small><br>
                        <small class="text-primary">${faculty.user.email}</small>
                    </div>
                </div>
            </td>
            <td>${faculty.department?.department_name || 'N/A'}</td>
            <td>${faculty.designation_id || ''}</td>
            <td>${faculty.user.phone_number || ''}</td>
            <td><span class="badge badge-${faculty.user.status === 'Active' ? 'primary' : 'secondary'} light border-0">${faculty.user.status || 'Active'}</span></td>
            <td>
                <div class="dropdown">
                    <div class="btn-link" data-bs-toggle="dropdown">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2"></path></svg>
                    </div>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="javascript:void(0);" onclick="editTeacher(${faculty.id})">Edit</a>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="deleteTeacher(${faculty.id}, '${faculty.user.name}')">Delete</a>
                    </div>
                </div>
            </td>
        </tr>`;
    });
}

document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM Content Loaded - Setting up search');
    
    const searchInput = document.getElementById('searchInput');
    const departmentFilter = document.getElementById('departmentFilter');
    const designationFilter = document.getElementById('designationFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    console.log('Elements found:', {
        searchInput: !!searchInput,
        departmentFilter: !!departmentFilter,
        designationFilter: !!designationFilter,
        statusFilter: !!statusFilter
    });

    if (searchInput) {
        console.log('Adding input listener to search');
        searchInput.addEventListener('input', function () {
            console.log('Search input changed:', this.value);
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }

    if (departmentFilter) {
        console.log('Adding change listener to department filter');
        departmentFilter.addEventListener('change', function() {
            console.log('Department filter changed:', this.value);
            performSearch();
        });
    }
    
    if (designationFilter) {
        console.log('Adding change listener to designation filter');
        designationFilter.addEventListener('change', function() {
            console.log('Designation filter changed:', this.value);
            performSearch();
        });
    }
    
    if (statusFilter) {
        console.log('Adding change listener to status filter');
        statusFilter.addEventListener('change', function() {
            console.log('Status filter changed:', this.value);
            performSearch();
        });
    }
});

function downloadTemplate() {
    const csvContent = `name,email,father_name,cnic,date_of_birth,gender,phone_number,marital_status,department_id,designation_id,experience,joining_date,profile_image
John Doe,john@bbsutsd.edu.pk,John Father,42101-1234567-1,1990-01-15,Male,+92-300-1234567,Single,Computer Science,Professor,5,2024-01-01,john_doe.jpg
Jane Smith,jane@bbsutsd.edu.pk,Jane Father,42101-7654321-2,1985-05-20,Female,+92-301-7654321,Married,Electrical Engineering,Associate Professor,8,2023-06-15,jane_smith.jpg`;
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'faculty_template.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

document.addEventListener('DOMContentLoaded', function () {
    console.log('DOM Content Loaded - Setting up search');
    
    const searchInput = document.getElementById('searchInput');
    const departmentFilter = document.getElementById('departmentFilter');
    const designationFilter = document.getElementById('designationFilter');
    const statusFilter = document.getElementById('statusFilter');
    
    console.log('Elements found:', {
        searchInput: !!searchInput,
        departmentFilter: !!departmentFilter,
        designationFilter: !!designationFilter,
        statusFilter: !!statusFilter
    });

    if (searchInput) {
        console.log('Adding input listener to search');
        searchInput.addEventListener('input', function () {
            console.log('Search input changed:', this.value);
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
    }

    if (departmentFilter) {
        console.log('Adding change listener to department filter');
        departmentFilter.addEventListener('change', function() {
            console.log('Department filter changed:', this.value);
            performSearch();
        });
    }
    
    if (designationFilter) {
        console.log('Adding change listener to designation filter');
        designationFilter.addEventListener('change', function() {
            console.log('Designation filter changed:', this.value);
            performSearch();
        });
    }
    
    if (statusFilter) {
        console.log('Adding change listener to status filter');
        statusFilter.addEventListener('change', function() {
            console.log('Status filter changed:', this.value);
            performSearch();
        });
    }
    
    // Bulk upload form handler
    const bulkUploadForm = document.getElementById('bulkUploadForm');
    if (bulkUploadForm) {
        console.log('Bulk upload form found');
        bulkUploadForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted');
            
            const fileInput = this.querySelector('input[name="facultyFile"]');
            if (!fileInput.files.length) {
                Swal.fire('Error!', 'Please select a CSV file to upload.', 'error');
                return;
            }
            
            console.log('File selected:', fileInput.files[0].name);
            
            const formData = new FormData(this);
            
            // Show loading
            Swal.fire({
                title: 'Uploading...',
                text: 'Please wait while we process your file.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            console.log('Making request to:', '{{ route("faculty.bulk-upload") }}');
            console.log('FormData contents:');
            for (let pair of formData.entries()) {
                console.log(pair[0] + ': ' + pair[1]);
            }
            
            fetch('{{ route("faculty.bulk-upload") }}', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                Swal.close();
                
                if (data.success || data.uploaded > 0) {
                    let errorDetails = '';
                    if (data.errors > 0 && data.error_details) {
                        errorDetails = '<br><br><strong>Errors:</strong><br>' + data.error_details.slice(0, 5).join('<br>');
                        if (data.error_details.length > 5) {
                            errorDetails += '<br>... and ' + (data.error_details.length - 5) + ' more errors';
                        }
                    }
                    
                    Swal.fire({
                        icon: data.errors > 0 ? 'warning' : 'success',
                        title: data.uploaded > 0 ? 'Upload Completed!' : 'Upload Failed!',
                        html: `<p><strong>Uploaded:</strong> ${data.uploaded || 0} records</p>${data.errors > 0 ? `<p><strong>Failed:</strong> ${data.errors} records</p>` : ''}${errorDetails}`,
                        confirmButtonText: 'OK',
                        width: '600px'
                    }).then(() => {
                        document.getElementById('bulkUploadModal').querySelector('.btn-close').click();
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Upload Failed!',
                        text: data.message,
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                Swal.close();
                Swal.fire('Error!', 'Upload failed. Please check console for details.', 'error');
            });
        });
    } else {
        console.log('Bulk upload form NOT found');
    }
    
    console.log('performSearch function exists:', typeof performSearch === 'function');
    console.log('CSRF token:', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'));
});

// Function to download CSV template
function downloadTemplate() {
    const csvContent = `name,email,father_name,cnic,date_of_birth,gender,phone_number,marital_status,department_id,designation_id,experience,joining_date,profile_image
John Doe,john@bbsutsd.edu.pk,John Father,42101-1234567-1,1990-01-15,Male,+92-300-1234567,Single,Computer Science,Professor,5,2024-01-01,john_doe.jpg
Jane Smith,jane@bbsutsd.edu.pk,Jane Father,42101-7654321-2,1985-05-20,Female,+92-301-7654321,Married,Electrical Engineering,Associate Professor,8,2023-06-15,jane_smith.jpg`;
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'faculty_template.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}


</script>

