@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-4">
               <div>
                  <h4 class="heading mb-0">Department Management</h4>
               </div>
               <div class="d-flex align-items-center">
                  <!-- Filter Toggle -->
                  <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <!-- Add Department Button -->
                  <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addDept-offcanvas" aria-controls="addDept-offcanvas">
                  <i class="fas fa-plus me-1"></i> Add Department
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
                     <!-- Head of Department Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-user-tie me-1"></i> Head of Department</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All HODs</option>
                           <option>Dr. Sarah Khan</option>
                           <option>Prof. Amir Ali</option>
                           <option>Ms. Fatima Javed</option>
                           <option>Dr. Noman Tariq</option>
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12 active-p">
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
                              <th>Department</th>
                              <th>Program</th>
                              <th>Head Of Dept.</th>
                              <!-- <th>Postion</th> -->
                              <th>Mobile</th>
                              <!--                               <th>Start Year</th>
                                 -->                              <!-- <th>Status</th> -->
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <!-- First Record -->
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
                                    <label class="form-check-label" for="customCheckBox2"></label>
                                 </div>
                              </td>
                              <td>Computer Science</td>
                              <td>BS</td>
                              <td>
                                 <div class="d-flex align-items-center">
                                    <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                                    <div class="ms-2">
                                       <a href="profile-detail.php" class="text-decoration-none">
                                          <p class="mb-0">Dr. Muhammad Ahmed Khan</p>
                                       </a>
                                       <small class="text-primary">ahmed.khan@bbsutsd.edu.pk</small>
                                    </div>
                                 </div>
                              </td>
                              <!-- <td>Professor</td> -->
                              <td>+92-300-1234567</td>
                              <!-- <td>06 Feb 2023</td> -->
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                          xmlns="http://www.w3.org/2000/svg">
                                          <path
                                             d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas"
                                          data-bs-target="#editDepartment-offcanvas"
                                          aria-controls="editDepartment-offcanvas">Edit</a>
                                       <a class="dropdown-item" href="javascript:void(0);"> Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <!-- New Record -->
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox3" required="">
                                    <label class="form-check-label" for="customCheckBox3"></label>
                                 </div>
                              </td>
                              <td>Motor Cycle Mechanic</td>
                              <td>DAE</td>
                              <td>
                                 <div class="d-flex align-items-center">
                                    <img src="../assets/images/contacts/pic3.jpg" class="avatar rounded-circle" alt="">
                                    <div class="ms-2">
                                       <a href="profile-detail.php" class="text-decoration-none">
                                          <p class="mb-0">Mr. Imran Ali</p>
                                       </a>
                                       <small class="text-primary">imran.ali@bbsutsd.edu.pk</small>
                                    </div>
                                 </div>
                              </td>
                              <td>+92-333-9876543</td>
                              <!-- <td>15 Mar 2024</td> -->
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                          xmlns="http://www.w3.org/2000/svg">
                                          <path
                                             d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas"
                                          data-bs-target="#editDepartment-offcanvas"
                                          aria-controls="editDepartment-offcanvas">Edit</a>
                                       <a class="dropdown-item" href="javascript:void(0);"> Delete</a>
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
<div class="offcanvas offcanvas-end " tabindex="-1" id="addDept-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="#gridSystemModal">Add Department</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form>
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" multiple="multiple" id="program">
                     <option value="">Please select</option>
                     <option>BS</option>
                     <option>MS</option>
                     <option>DAE</option>
                     <option>PhD</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="department" placeholder="Enter Department Name">
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Head of Department<span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="staffName">
                     <option value="" disabled selected>Please select</option>
                     <option value="muhammad_ahmed_khan">Muhammad Ahmed Khan</option>
                     <option value="sara_khalid">Sara Khalid</option>
                     <option value="ali_khan">Ali Khan</option>
                     <option value="sana_rauf">Sana Rauf</option>
                     <option value="fatima_ahmed">Fatima Ahmed</option>
                     <option value="hamza_ali">Hamza Ali</option>
                     <option value="ahmed_hassan">Ahmed Hassan</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control" id="profilePic" accept="image/*">
                  <small class="text-muted">Max size: 2MB | JPG, PNG</small>
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="email" placeholder="e.g. example@domain.com">
               </div>
               <!-- <div class="col-xl-6 mb-3">
                  <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="position" placeholder="e.g. Professor">
                  </div> -->
               <div class="col-xl-6 mb-3">
                  <label for="mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="mobile" placeholder="+92-300-1234567">
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="default-select form-control" id="status">
                     <option value="">Please select</option>
                     <option>Active</option>
                     <option>Pending</option>
                     <option>Inactive</option>
                  </select>
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success me-1">Cancel</button>
               <button class="btn btn-primary ms-1">Add Department</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="offcanvas offcanvas-end " tabindex="-1" id="editDepartment-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editCourseLabel">Edit Department</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editDepartmentForm">
            <input type="hidden" id="departmentId">
            <div class="row">
               <!-- Current Picture Preview -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" multiple="multiple" id="program">
                     <option value="">Please select</option>
                     <option>BS</option>
                     <option>MS</option>
                     <option>DAE</option>
                     <option>PhD</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="department" placeholder="Enter Department Name">
               </div>
               <!-- Head of Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Head of Department<span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="staffName">
                     <option value="" disabled selected>Please select</option>
                     <option value="muhammad_ahmed_khan">Muhammad Ahmed Khan</option>
                     <option value="sara_khalid">Sara Khalid</option>
                     <option value="ali_khan">Ali Khan</option>
                     <option value="sana_rauf">Sana Rauf</option>
                     <option value="fatima_ahmed">Fatima Ahmed</option>
                     <option value="hamza_ali">Hamza Ali</option>
                     <option value="ahmed_hassan">Ahmed Hassan</option>
                  </select>
               </div>
               <!-- Email -->
               <div class="col-xl-6 mb-3">
                  <label for="editEmail" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="editEmail" value="ahmed.khan@bbsutsd.edu.pk">
               </div>
               <!-- Position -->
               <!-- <div class="col-xl-6 mb-3">
                  <label for="editPosition" class="form-label">Position <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editPosition" value="Professor">
                  </div> -->
               <!-- Mobile -->
               <div class="col-xl-6 mb-3">
                  <label for="editMobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editMobile" value="+92-300-1234567">
               </div>
               <!-- Status -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="default-select form-control" id="editStatus">
                     <option value="">Please select</option>
                     <option selected>Active</option>
                     <option>Pending</option>
                     <option>Inactive</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <div class="mb-2">
                     <img id="currentPicPreview" src="../assets/images/contacts/pic2.jpg" alt="Current Picture"
                        style="max-width: 120px; border-radius: 8px; border: 1px solid #ddd;">
                  </div>
                  <input type="file" class="form-control" id="editProfilePic" accept="image/*">
                  <small class="text-muted">Max size: 2MB | JPG, PNG</small>
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success ms-1">Cancel</button>
               <button type="submit" form="editCourseForm" class="btn btn-primary me-1">Update Department</button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection
<script>
   // Live preview for new uploaded picture
   document.getElementById('editProfilePic').addEventListener('change', function(event) {
       const file = event.target.files[0];
       if (file) {
           const preview = document.getElementById('currentPicPreview');
           preview.src = URL.createObjectURL(file);
       }
   });
</script>
