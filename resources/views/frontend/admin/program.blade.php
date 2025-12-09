@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <div class="container-fluid">
      <!-- Header -->
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="heading mb-0">Program Management</h4>
            <div class="d-flex align-items-center">
               <!-- Toggle Filters -->
               <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <!-- Add Semester Button -->
               <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addProgram-offcanvas" aria-controls="addProgram-offcanvas">
               <i class="fas fa-plus me-1"></i> Add Program
               </button>
            </div>
         </div>
         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- Program Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Programs</option>
                        <option>Bachelor Programs (4 years)</option>
                        <option>DAE Programs (3 years)</option>
                        <option>Master Programs (2 years)</option>
                        <option>Short Technical/Skill Courses (6 months)</option>
                     </select>
                  </div>
                  <!-- Department Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select class="form-select form-select-sm select2">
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
                  <!-- Semester Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-layer-group me-1"></i> Duration</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Durations</option>
                        <option>4 Year</option>
                        <option>2 Year</option>
                        <option>3 Years</option>
                        <option>6 months</option>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Program Table -->
      <div class="card">
         <div class="card-body px-0">
            <div class="table-responsive active-projects user-tbl dt-filter">
               <table class="table">
                  <thead>
                     <tr>
                        <th>Program Type</th>
                        <th>Departments</th>
                        <th>Duration</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <td>Bachelor Programs (4 years)</td>
                        <td>Computer Science, Software Engineering</td>
                        <td>8 Semesters</td>
                        <td>
                           <div class="dropdown">
                              <div class="btn-link" data-bs-toggle="dropdown">
                                 <i class="fas fa-ellipsis-v"></i>
                              </div>
                              <div class="dropdown-menu dropdown-menu-end">
                                 <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editProgram-offcanvas">Edit</a>
                                 <a class="dropdown-item text-danger" href="#">Delete</a>
                              </div>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <td>DAE Programs (3 years)</td>
                        <td>Mechanical Engineering</td>
                        <td>3 Years (Annual)</td>
                        <td>
                           <div class="dropdown">
                              <div class="btn-link" data-bs-toggle="dropdown">
                                 <i class="fas fa-ellipsis-v"></i>
                              </div>
                              <div class="dropdown-menu dropdown-menu-end">
                                 <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editProgram-offcanvas">Edit</a>
                                 <a class="dropdown-item text-danger" href="#">Delete</a>
                              </div>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <td>Master Programs (2 years)</td>
                        <td>Business Administration</td>
                        <td>4 Semesters</td>
                        <td>
                           <div class="dropdown">
                              <div class="btn-link" data-bs-toggle="dropdown">
                                 <i class="fas fa-ellipsis-v"></i>
                              </div>
                              <div class="dropdown-menu dropdown-menu-end">
                                 <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editProgram-offcanvas">Edit</a>
                                 <a class="dropdown-item text-danger" href="#">Delete</a>
                              </div>
                           </div>
                        </td>
                     </tr>
                     <tr>
                        <td>Short Technical/Skill Courses (6 months)</td>
                        <td>Arts & Design</td>
                        <td>6 Months</td>
                        <td>
                           <div class="dropdown">
                              <div class="btn-link" data-bs-toggle="dropdown">
                                 <i class="fas fa-ellipsis-v"></i>
                              </div>
                              <div class="dropdown-menu dropdown-menu-end">
                                 <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editProgram-offcanvas">Edit</a>
                                 <a class="dropdown-item text-danger" href="#">Delete</a>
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
<!-- Add Program Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addProgram-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Program</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="addProgramForm">
         <!-- Program Title -->
         <div class="mb-3">
            <label class="form-label">Program Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programTitle" name="programTitle" placeholder="Enter Program Title">
         </div>
         <!-- Duration -->
         <div class="mb-3">
            <label class="form-label">Duration <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programDuration" name="programDuration" placeholder="e.g. 4 Years, 6 Months">
         </div>
         <!-- Associated Departments -->
         <div class="mb-3">
            <label class="form-label"><i class="fas fa-building me-1"></i> Associated Department(s) <span class="text-danger">*</span></label>
            <select id="departmentsAdd" name="departments[]" class="select2" multiple="multiple" style="width:100%;">
               <option value="Civil Engineering">Civil Engineering</option>
               <option value="Electrical Engineering">Electrical Engineering</option>
               <option value="Mechanical Engineering">Mechanical Engineering</option>
               <option value="Electronics">Electronics</option>
               <option value="Robotics & AI">Robotics & AI</option>
               <option value="Computer Science">Computer Science</option>
               <option value="Artificial Intelligence">Artificial Intelligence</option>
               <option value="English">English</option>
               <option value="Physics">Physics</option>
               <option value="MBA">MBA</option>
               <option value="M.Sc. Computer Science">M.Sc. Computer Science</option>
               <option value="M.Sc. Electrical Engineering">M.Sc. Electrical Engineering</option>
               <option value="M.A. English">M.A. English</option>
               <option value="M.Sc. Physics">M.Sc. Physics</option>
               <option value="Petroleum">Petroleum</option>
               <option value="Auto Diesel Tech">Auto Diesel Tech</option>
               <option value="Solar Technician">Solar Technician</option>
               <option value="Mobile Repair">Mobile Repair</option>
               <option value="Others">Others</option>
            </select>
         </div>
         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Program</button>
         </div>
      </form>
   </div>
</div>
<!-- Edit Program Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editProgram-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Edit Program</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editProgramForm">
         <!-- Program Title -->
         <div class="mb-3">
            <label class="form-label">Program Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programTitleEdit" name="programTitle" placeholder="Enter Program Title">
         </div>
         <!-- Duration -->
         <div class="mb-3">
            <label class="form-label">Duration <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programDurationEdit" name="programDuration" placeholder="e.g. 4 Years, 6 Months">
         </div>
         <!-- Associated Departments -->
         <div class="mb-3">
            <label class="form-label"><i class="fas fa-building me-1"></i> Associated Department(s) <span class="text-danger">*</span></label>
            <select id="departmentsEdit" name="departments[]" class="select2" multiple="multiple" style="width:100%;">
               <option value="Civil Engineering">Civil Engineering</option>
               <option value="Electrical Engineering">Electrical Engineering</option>
               <option value="Mechanical Engineering">Mechanical Engineering</option>
               <option value="Electronics">Electronics</option>
               <option value="Robotics & AI">Robotics & AI</option>
               <option value="Computer Science">Computer Science</option>
               <option value="Artificial Intelligence">Artificial Intelligence</option>
               <option value="English">English</option>
               <option value="Physics">Physics</option>
               <option value="MBA">MBA</option>
               <option value="M.Sc. Computer Science">M.Sc. Computer Science</option>
               <option value="M.Sc. Electrical Engineering">M.Sc. Electrical Engineering</option>
               <option value="M.A. English">M.A. English</option>
               <option value="M.Sc. Physics">M.Sc. Physics</option>
               <option value="Petroleum">Petroleum</option>
               <option value="Auto Diesel Tech">Auto Diesel Tech</option>
               <option value="Solar Technician">Solar Technician</option>
               <option value="Mobile Repair">Mobile Repair</option>
               <option value="Others">Others</option>
            </select>
         </div>
         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Update Program</button>
         </div>
      </form>
   </div>
</div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
