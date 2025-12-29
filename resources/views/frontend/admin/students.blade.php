@extends('frontend.layouts.main_master')
@section('content')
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
                  @foreach ($students as $student)
                  <div class="col-xl-4 col-lg-6 col-sm-6">
                     <div class="card">
                        <div class="card-body">
                           <div class="card-use-box">
                              <div class="crd-bx-img">
                                 <img src="{{ $student->user->profile_picture ? '../' . $student->user->profile_picture : '../assets/images/profile/friends/f4.jpg' }}" class="rounded-circle" alt="">
                                 <div class="active"></div>
                              </div>
                              <div class="card__text">
                                 <h4 class="mb-0">{{ $student->user->name }}</h4>
                                 <small class="text-muted">Student ID: {{ $student->student_id ?? 'N/A' }}</small><br>
                                 <small class="text-primary">{{ $student->user->email }}</small>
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
                                    <span>{{ $student->department->department_name ?? 'N/A' }}</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Year: </span>
                                    <span>{{ $student->semester ? $student->semester->semester_name : 'N/A' }}</span>
                                 </li>
                                 <li>
                                    <span class="card__info__stats">Enrollment Date: </span>
                                    <span>{{ $student->created_at ? $student->created_at->format('d M Y') : 'N/A' }}</span>
                                 </li>
                              </ul>
                              <div>
                                 <button class="btn btn-primary btn-sm me-2" onclick="editStudent({{ $student->id }})">
                                 <i class="fas fa-edit me-1"></i>Edit
                                 </button>
                                 <button class="btn btn-danger btn-sm" onclick="deleteStudent({{ $student->id }}, '{{ $student->user->name }}')">
                                 <i class="fas fa-trash me-1"></i>Delete
                                 </button>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  @endforeach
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
                               @foreach ($students as $student )
                                <tr>
                                 <td>
                                    <div class="form-check custom-checkbox">
                                       <input type="checkbox" class="form-check-input" id="stuCheck1" required="">
                                       <label class="form-check-label" for="stuCheck1"></label>
                                    </div>
                                 </td>
                                 <td>
                                    <div class="d-flex align-items-center">
                                       <img src="{{ $student->user->profile_picture ? '../' . $student->user->profile_picture : '../assets/images/profile/friends/f4.jpg' }}" class="avatar rounded-circle" alt="">
                                       <div class="ms-2">
                                          <a href="student-profile.php" class="text-decoration-none">
                                             <p class="mb-0">{{ $student->user->name }}</p>
                                          </a>
                                          <small class="text-muted">{{$student->student_id ?? ''}}</small><br>
                                          <small class="text-primary">{{ $student->user->email }}</small>
                                       </div>
                                    </div>      
                                 </td>
                                 <td>{{ $student->user->father_name }}</td>
                                 <td>{{ $student->department->department_name }}</td>
                                 <td>{{ $student->batch->batch_name }}</td>
                                 <td>{{ $student->program->program_title }}</td>
                                 <td>{{ $student->semester ? $student->semester->semester_name : 'N/A' }}</td>
                                 <td>{{ $student->user->phone_number }}</td>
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
                                             href="javascript:void(0);" onclick="editStudent({{ $student->id }})">
                                          Edit
                                          </a>
                                          <a class="dropdown-item" href="javascript:void(0);" onclick="deleteStudent({{ $student->id }}, '{{ $student->user->name }}')">Delete</a>
                                       </div>
                                    </div>
                                 </td>
                              </tr>
                               @endforeach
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
      <form id="addStudentForm" action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
         @csrf
         <!-- Step 1: Personal Information -->
         <div class="step-content active" id="step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" name="profilePicture" id="profilePicture" accept="image/*">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" class="form-control" name="fullName" id="fullName" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text" class="form-control" name="fatherName" id="fatherName" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC / B-Form *</label>
                  <input type="text" class="form-control" name="cnic" id="cnic" placeholder="42101-1234567-1" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control" name="dob" id="dob" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control" name="gender" id="gender" required>
                     <option value="">Select Gender</option>
                     <option value="Male">Male</option>
                     <option value="Female">Female</option>
                     <option value="Other">Other</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Blood Group</label>
                  <select class="form-control" name="bloodGroup" id="bloodGroup">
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
                  <input type="tel" class="form-control" name="contact" id="contact" placeholder="+92-300-1234567" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" class="form-control" name="email" id="email" placeholder="student@bbsutsd.edu.pk">
               </div>
            </div>
         </div>

         <!-- Step 4: Enrollment Information -->
         <div class="step-content" id="step-2">
            <h6 class="mb-3">Enrollment Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Select Background *</label>
                  <select class="form-control" name="background" id="background" required>
                  <option value="">Select Background</option>
                  <option value="fsc_free_medical">FSC- Pre Medical </option>
                  <option value="fsc_free_engineering">FSC- Pre Engineering </option>
                  <option value="ics">ICS</option>
                  <option value="icom">I-Com</option>
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Program *</label>
                  <select class="form-control" name="program" id="program" required>
                     <option value="">Select Program</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Batch *</label>
                  <select class="form-control" name="batch" id="batch" required>
                     <option value="">Select Batch</option>
                     @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Department/Subject *</label>
                  <select class="form-control" name="department" id="department" required>
                     <option value="">Select Department/Subject</option>
                     <!-- Dynamic options will be loaded here -->
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Student ID *</label>
                  <input type="text" class="form-control" name="studentId" id="studentId" placeholder="BBSU-CS-2025-001" required>
               </div>
               <div class="col-9 mb-3">
                  <label class="form-label">Admission Date *</label>
                  <input type="date" class="form-control" name="admissionDate" id="admissionDate" required>
               </div>
               <div class="col-3 my-auto pt-3">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="flexCheckDefault" value="1" id="flexCheckDefault">
                     <label class="form-check-label" for="flexCheckDefault">
                        Late Addmission
                     </label>
                  </div>
               </div>
               <div class="col-12 mb-3" id="admissionDateDiv" style="display: none;">
               <label class="form-label">Class Start Date *</label>
               <input type="date" class="form-control start-date" id="classStartDate" required>
               </div>

               <div class="col-6 mb-3">
                  <label class="form-label">Semester</label>
                  <select class="form-control" name="semester" id="semester">
                     <option value="">Select Semester</option>
                     @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" name="status" id="status">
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
      <form id="editStudentForm" method="POST">
         @csrf
         @method('PUT')
         <input type="hidden" id="studentIdEdit" name="student_id">
         <!-- Step 1: Personal Information -->
         <div class="step-content active" id="edit-step-1">
            <h6 class="mb-3">Personal Information</h6>
            <div class="row">
               <div class="col-12 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" name="profilePicture" id="editProfilePicture" accept="image/*">
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Full Name *</label>
                  <input type="text" class="form-control" name="fullName" id="editFullName" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Father's Name *</label>
                  <input type="text" class="form-control" name="fatherName" id="editFatherName" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">CNIC / B-Form *</label>
                  <input type="text" class="form-control" name="cnic" id="editCnic" placeholder="42101-1234567-1" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Date of Birth *</label>
                  <input type="date" class="form-control" name="dob" id="editDob" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Gender *</label>
                  <select class="form-control" name="gender" id="editGender" required>
                     <option value="">Select Gender</option>
                     <option value="Male">Male</option>
                     <option value="Female">Female</option>
                     <option value="Other">Other</option>
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Blood Group</label>
                  <select class="form-control" name="bloodGroup" id="editBloodGroup">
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
                  <input type="tel" class="form-control" name="contact" id="editContact" placeholder="+92-300-1234567" required>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Email Address</label>
                  <input type="email" class="form-control" name="email" id="editEmail" placeholder="student@bbsutsd.edu.pk">
               </div>
            </div>
         </div>



         <!-- Step 4: Enrollment Information -->
         <div class="step-content" id="edit-step-2">
            <h6 class="mb-3">Enrollment Information</h6>
            <div class="row">
            <div class="col-12 mb-3">
            <label class="form-label">Select Background *</label>
            <select class="form-control" name="background" id="editBackground" required>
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
                  <select class="form-control" name="program" id="editProgram" required>
                     <option value="">Select Program</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Select Batch *</label>
                  <select class="form-control" name="batch" id="editBatch" required>
                     <option value="">Select Batch</option>
                     @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>
               <!-- Department/Subject Dropdown -->
               <div class="col-12 mb-3">
                  <label class="form-label">Select Department/Subject *</label>
                  <select class="form-control" name="department" id="editDepartment" required>
                     <option value="">Select Department/Subject</option>
                     <!-- Dynamic options will be loaded here -->
                  </select>
               </div>
               <div class="col-12 mb-3">
                  <label class="form-label">Student ID *</label>
                  <input type="text" class="form-control" name="studentId" id="editStudentId" required>
               </div>
               <div class="col-9 mb-3">
                  <label class="form-label">Admission Date *</label>
                  <input type="date" class="form-control" name="admissionDate" id="editAdmissionDate" required>
               </div>
               <div class="col-3 my-auto pt-3">
                  <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="lateAdmission" value="1" id="editLateAdmission">
                     <label class="form-check-label" for="editLateAdmission">
                           Late Admission
                     </label>
                  </div>
               </div>
               <div class="col-12" id="editDateInputContainer" style="display:none;">
                  <label class="form-label">Class Start Date *</label>
                  <input type="date" class="form-control start-date" name="classStartDate" id="editClassStartDate" required>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Semester</label>
                  <select class="form-control" name="semester" id="editSemester">
                     <option value="">Select Semester</option>
                     @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" name="status" id="editStatus">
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
            <button type="submit" class="btn btn-primary" id="editSubmitBtn" style="display: none;" onclick="submitEditForm()">Save Changes</button>
         </div>
      </form>
   </div>
</div>
<!-- End Edit Student Off-canvas -->
@endsection

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
       const editPrevBtn = document.getElementById('editPrevBtn');
       const editNextBtn = document.getElementById('editNextBtn');
       const editSubmitBtn = document.getElementById('editSubmitBtn');
       
       editPrevBtn.style.display = currentEditStep === 1 ? 'none' : 'block';
       editNextBtn.style.display = currentEditStep === totalSteps ? 'none' : 'block';
       editSubmitBtn.style.display = currentEditStep === totalSteps ? 'block' : 'none';

       // Mark completed steps
       for (let i = 1; i < currentEditStep; i++) {
           document.querySelector(`#editStudentOffcanvas [data-step="${i}"]`).classList.add('completed');
       }
   }

   // Function to handle edit student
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

       // Fetch student data
       fetch(`/students/${studentId}/edit`, {
           method: 'GET',
           headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
           }
       })
       .then(response => response.json())
       .then(data => {
           if (data.success) {
               const student = data.student;
               
               // Populate personal info
               document.getElementById('studentIdEdit').value = studentId;
               document.getElementById('editFullName').value = student.user.name || '';
               document.getElementById('editFatherName').value = student.user.father_name || '';
               document.getElementById('editCnic').value = student.user.cnic || '';
               document.getElementById('editDob').value = student.user.date_of_birth || '';
               document.getElementById('editGender').value = student.user.gender || '';
               document.getElementById('editBloodGroup').value = student.user.blood_group || '';
               document.getElementById('editContact').value = student.user.phone_number || '';
               document.getElementById('editEmail').value = student.user.email || '';
               
               // Show current profile picture if exists
               if (student.user.profile_picture) {
                   const profileContainer = document.getElementById('editProfilePicture').parentElement;
                   let existingImg = profileContainer.querySelector('.current-profile-img');
                   if (existingImg) existingImg.remove();
                   
                   const imgDiv = document.createElement('div');
                   imgDiv.className = 'current-profile-img mt-2';
                   imgDiv.innerHTML = `<small class="text-muted">Current Picture:</small><br><img src="../${student.user.profile_picture}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;" alt="Current Profile">`;
                   profileContainer.appendChild(imgDiv);
               }
               
               // Populate enrollment info
               document.getElementById('editProgram').value = student.program_id || '';
               document.getElementById('editBatch').value = student.batch_id || '';
               document.getElementById('editDepartment').value = student.department_id || '';
               document.getElementById('editStudentId').value = student.student_id || '';
               document.getElementById('editAdmissionDate').value = student.admission_date || '';
               document.getElementById('editSemester').value = student.semester_id || '';
               document.getElementById('editStatus').value = student.status || '';
           }
       })
       .catch(error => {
           console.error('Error fetching student data:', error);
           Swal.fire('Error', 'Failed to load student data', 'error');
       });

       // Show edit offcanvas
       var offcanvas = new bootstrap.Offcanvas(document.getElementById('editStudentOffcanvas'));
       offcanvas.show();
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
               // Make AJAX call to delete the student
               fetch(`/students/${studentId}`, {
                   method: 'DELETE',
                   headers: {
                       'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                       'Content-Type': 'application/json',
                       'X-Requested-With': 'XMLHttpRequest'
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
                           location.reload();
                       });
                   } else {
                       Swal.fire({
                           title: 'Error!',
                           text: data.message,
                           icon: 'error'
                       });
                   }
               })
               .catch(error => {
                   console.error('Error:', error);
                   Swal.fire({
                       title: 'Error!',
                       text: 'An error occurred while deleting the student.',
                       icon: 'error'
                   });
               });
           }
       });
   }

   // Handle add form submission
   document.getElementById('addStudentForm').addEventListener('submit', function(e) {
       e.preventDefault();

       // Create FormData object to handle file upload
       const formData = new FormData();
       
       // Add all form fields to FormData
       formData.append('fullName', document.getElementById('fullName').value);
       formData.append('fatherName', document.getElementById('fatherName').value);
       formData.append('cnic', document.getElementById('cnic').value);
       formData.append('dob', document.getElementById('dob').value);
       formData.append('gender', document.getElementById('gender').value);
       formData.append('bloodGroup', document.getElementById('bloodGroup').value);
       formData.append('contact', document.getElementById('contact').value);
       formData.append('email', document.getElementById('email').value);
       formData.append('background', document.getElementById('background').value);
       formData.append('program', document.getElementById('program').value);
       formData.append('batch', document.getElementById('batch').value);
       formData.append('department', document.getElementById('department').value);
       formData.append('studentId', document.getElementById('studentId').value);
       formData.append('admissionDate', document.getElementById('admissionDate').value);
       formData.append('semester', document.getElementById('semester').value);
       formData.append('status', document.getElementById('status').value);
       
       // Add profile picture if selected
       const profilePicture = document.getElementById('profilePicture').files[0];
       if (profilePicture) {
           formData.append('profilePicture', profilePicture);
       }
       
       // Add late admission checkbox
       if (document.getElementById('flexCheckDefault').checked) {
           formData.append('flexCheckDefault', '1');
       }
       
       // Add CSRF token
       formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

       // Send AJAX request
       fetch('/students/store', {
           method: 'POST',
           body: formData,
           headers: {
               'X-Requested-With': 'XMLHttpRequest'
           }
       })
       .then(response => response.json())
       .then(data => {
           if (data.success) {
               Swal.fire({
                   title: 'Success!',
                   text: data.message,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               }).then(() => {
                   // Close offcanvas and reload page
                   var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('addStudentOffcanvas'));
                   offcanvas.hide();
                   location.reload();
               });
           } else {
               Swal.fire({
                   title: 'Error!',
                   text: data.message,
                   icon: 'error'
               });
           }
       })
       .catch(error => {
           console.error('Error:', error);
           Swal.fire({
               title: 'Error!',
               text: 'An error occurred while adding the student.',
               icon: 'error'
           });
       });
   });

   // Function to submit edit form
   function submitEditForm() {
       const studentId = document.getElementById('studentIdEdit').value;
       const form = document.getElementById('editStudentForm');
       const formData = new FormData(form);
       formData.append('_method', 'PUT');
       
       fetch(`/students/${studentId}`, {
           method: 'POST',
           body: formData,
           headers: {
               'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
               'X-Requested-With': 'XMLHttpRequest'
           }
       })
       .then(response => response.json())
       .then(data => {
           if (data.success) {
               Swal.fire({
                   title: 'Updated!',
                   text: data.message,
                   icon: 'success',
                   timer: 2000,
                   showConfirmButton: false
               }).then(() => {
                   var offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editStudentOffcanvas'));
                   offcanvas.hide();
                   location.reload();
               });
           } else {
               Swal.fire({
                   title: 'Error!',
                   text: data.message,
                   icon: 'error'
               });
           }
       })
       .catch(error => {
           console.error('Error:', error);
           Swal.fire({
               title: 'Error!',
               text: 'An error occurred while updating the student.',
               icon: 'error'
           });
       });
   }

   // Handle edit form submission - wrapped in DOMContentLoaded
   document.addEventListener('DOMContentLoaded', function() {
       const editForm = document.getElementById('editStudentForm');
       if (editForm) {
           editForm.addEventListener('submit', function(e) {
               e.preventDefault();
               submitEditForm();
           });
       }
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
   document.getElementById("toggleFilters").addEventListener("click", function() {
      const card = document.getElementById("filterCard");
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
   // Load departments dynamically on page load
   $(document).ready(function() {
       console.log('Loading departments...');
       loadDepartments();
   });

   function loadDepartments() {
       $.ajax({
           url: '/get-departments-by-program',
           method: 'GET',
           success: function(data) {
               console.log('Departments loaded:', data);
               const departmentSelect = $('#department');
               const editDepartmentSelect = $('#editDepartment');
               
               // Clear existing options except first one
               departmentSelect.find('option:not(:first)').remove();
               if (editDepartmentSelect.length) {
                   editDepartmentSelect.find('option:not(:first)').remove();
               }
               
               // Add grouped options
               Object.keys(data).forEach(function(groupName) {
                   if (data[groupName].length > 0) {
                       const optgroup = $('<optgroup>').attr('label', groupName);
                       
                       data[groupName].forEach(function(department) {
                           optgroup.append($('<option>').val(department.id).text(department.department_name));
                       });
                       
                       departmentSelect.append(optgroup);
                       
                       if (editDepartmentSelect.length) {
                           const editOptgroup = $('<optgroup>').attr('label', groupName);
                           data[groupName].forEach(function(department) {
                               editOptgroup.append($('<option>').val(department.id).text(department.department_name));
                           });
                           editDepartmentSelect.append(editOptgroup);
                       }
                   }
               });
           },
           error: function(xhr, status, error) {
               console.error('Failed to load departments:', error);
               console.error('Response:', xhr.responseText);
           }
       });
   }

   // Initialize Select2 when edit offcanvas is shown
   $('#editStudentOffcanvas').on('shown.bs.offcanvas', function () {
       $('.select2').select2({
           dropdownParent: $('#editStudentOffcanvas'),
           width: '100%'
       });
   });

   // Initialize Select2 when add offcanvas is shown
   $('#addStudentOffcanvas').on('shown.bs.offcanvas', function () {
       $('.select2').select2({
           dropdownParent: $('#addStudentOffcanvas'),
           width: '100%'
       });
   });

   // Initialize Select2 for filters
   $(document).ready(function() {
       $('.select2').select2({
           width: '100%'
       });
   });
</script>