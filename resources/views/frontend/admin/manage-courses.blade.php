@extends('frontend.layouts.main_master')
@section('content')
<style>
   .create-course{
   font-size: 13px !important;
   color: var(--primary);
   font-weight: 400;
   padding: 6px 12px;
   border-radius: 0.25rem;
   background: var(--rgba-primary-1);
   border:none;
   cursor: pointer;
   }
   .create-course:hover{
   background-color: #452b90;
   color:#fff;
   }
</style>

<div class="content-body">
   <div class="container-fluid">
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="heading mb-0">My Courses</h4>
            <div>
               <button class="btn btn-secondary me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addCourse-offcanvas" aria-controls="addCourseOffcanvas">
               <i class="fas fa-plus me-1"></i> Create Course
               </button>
               <!-- 🆕 Bulk Upload Button -->
               <button
                  class="btn btn-success btn-sm"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#bulkUploadModal"
                  >
               <i class="fas fa-upload me-1"></i> Bulk Upload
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
                     <select id="programFilter" class="form-select form-select-sm select2">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                           <option value="{{ $program->program_title }}">{{ $program->program_title }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Batch Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tag me-1"></i> Batch</label>
                     <select id="batchFilter" class="form-select form-select-sm select2">
                        <option value="">All Batches</option>
                        @foreach($batches as $batch)
                           <option value="{{ $batch->batch_name }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Department Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select id="departmentFilter" class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                           <option value="{{ $department->department_name }}">{{ $department->department_name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Semester Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Semester</label>
                     <select id="semesterFilter" class="form-select form-select-sm select2">
                        <option value="">All Semesters</option>
                        @foreach($semesters as $semester)
                           <option value="{{ $semester->semester_name }}">{{ $semester->semester_name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Course Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-book me-1"></i> Course</label>
                     <input type="text" id="courseFilter" class="form-control form-control-sm" placeholder="Search by course name...">
                  </div>
                  <!-- Status Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                     <select id="statusFilter" class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                     </select>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <div class="row">
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body">
                  <div class="row task">
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-primary count">68</h2>
                              <span>Total </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-sven">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-purple count">7</h2>
                              <span>Undergraduate </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-odd">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-warning count">13</h2>
                              <span>Postgraduate </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-eleven">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-danger count">11</h2>
                              <span>Online </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-success count">21</h2>
                              <span>Completed </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                     <div class="col-xl-2 col-sm-4 col-6">
                        <div class="task-summary task-even">
                           <div class="d-flex align-items-baseline">
                              <h2 class="text-danger count">16</h2>
                              <span>Ongoing </span>
                           </div>
                           <p>Courses</p>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body p-0">
                  <div class="table-responsive active-projects task-table dt-filter">
                     <div class="tbl-caption  ">
                     </div>
                     <table id="empoloyeestbl2" class="table">
                        <thead>
                           <tr>
                              <th>
                                 <input type="checkbox" class="form-check-input" id="checkAll" required="">
                              </th>
                              <!-- <th>ID</th> -->
                              <th>Name</th>
                              <th>Cd Hours</th>
                              <th>Minimum Contact Hours (MCH)</th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Semester</th>
                              <!-- <th>Start Date</th>
                                 <th>End Date</th> -->
                              <th>instructors </th>
                              <th>Status</th>
                              <th>action</th>
                           </tr>
                        </thead>
                        <tbody id="courseTableBody">
                           @foreach($courses as $course)
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox{{ $course->id }}">
                                    <label class="form-check-label" for="customCheckBox{{ $course->id }}"></label>
                                 </div>
                              </td>
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/figma.png" alt="">
                                       </div>
                                       <div>
                                          <h6>{{ $course->course_name }}</h6>
                                          <span class="text-primary">{{ $course->course_code }}</span>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>{{ $course->credit_hours }}</td>
                              <td>{{ $course->minimum_contact_hours }}</td>
                              <td>{{ $course->department->department_name ?? 'N/A' }}</td>
                              <td>{{ $course->program->program_title ?? 'N/A' }}</td>
                              <td>{{ $course->batch->batch_name ?? 'N/A' }} ({{ $course->batch->session_year ?? '' }})</td>
                              <td>{{ $course->semester->semester_name ?? 'N/A' }}</td>
                              <td>
                                 <!-- <div class="avatar-list avatar-list-stacked">
                                    <img src="../assets/images/contacts/pic666.jpg" class="avatar avatar-md rounded-circle" alt="">
                                 </div> -->
                                 {{ $course->instructor->name }}
                              </td>
                              <td>
                                 <span class="badge badge-{{ $course->status == 'Active' ? 'primary' : 'secondary' }} light border-0">
                                    {{ $course->status }} <i class="fa fa-check-circle me-1"></i>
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
                                       <a class="dropdown-item" href="javascript:void(0);" role="button"
                                          data-bs-toggle="offcanvas"
                                          data-bs-target="#editCourse-offcanvas"
                                          onclick="editCourse({{ $course->id }})">Edit</a>
                                       <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display: inline;">
                                          @csrf
                                          @method('DELETE')
                                          <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete {{ $course->course_name }}?')">Delete</button>
                                       </form>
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
<!--**********************************
   Content body end
   ***********************************-->
<div class="offcanvas offcanvas-end " tabindex="-1" id="addCourse-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="#gridSystemModal">Add Course</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form action="{{ route('courses.store') }}" method="POST" id="addCourseForm">
            @csrf
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label for="courseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="course_name" id="courseName" placeholder="Enter course name" required>
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="courseCode" class="form-label">Course Code <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" name="course_code" id="courseCode" placeholder="e.g. INV-1000" required>
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="creditHours" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="credit_hours" id="creditHours" placeholder="e.g. 2" required>
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="mch" class="form-label">Minimum Contact Hours (MCH) <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="minimum_contact_hours" id="mch" placeholder="e.g. 30" required>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" name="program_id" id="program" required>
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                     <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" name="department_id" id="department" required>
                     <option value="">Please select</option>
                     @foreach($departments as $department)
                     <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                     @endforeach
                  </select>
               </div>


               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" name="semester_id" id="semester" required>
                     <option value="">Please select</option>
                     @foreach($semesters as $semester)
                     <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="default-select form-control" name="batch_id" id="batch" required>
                     <option value="">Please select </option>
                     @foreach($batches as $batch)
                     <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Instructors <span class="text-danger">*</span></label>
                  <select class="default-select form-control" name="instructor_dropdown_id" id="instructors" required>
                     @foreach($instructors as $instructor)
                     <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                     @endforeach
                  </select>
                  <small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple</small>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" name="course_description" id="courseDescription" placeholder="Enter course details"></textarea>
               </div>
               <div class="col-12">
                  <div class="d-flex align-items-center mb-2">
                     <input type="checkbox" name="is_optional" value="1" id="optionalCourse" class="form-check-input me-2">
                     <label for="optionalCourse" class="mb-0">Optional Course</label>
                  </div>
               </div>
               <!-- Radio buttons container (initially hidden) -->
               <div id="courseRadios" class="col-12 mt-2" style="display: none;">
                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="course_options[]" value="FSC - Pre Medical" id="fscPreMedical">
                           <label class="form-check-label" for="fscPreMedical">FSC - Pre Medical</label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="course_options[]" value="FSC - Pre Engineering" id="fscPreEngineering">
                           <label class="form-check-label" for="fscPreEngineering">FSC - Pre Engineering</label>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="course_options[]" value="ICS" id="ics">
                           <label class="form-check-label" for="ics">ICS</label>
                        </div>
                        <div class="form-check">
                           <input class="form-check-input" type="checkbox" name="course_options[]" value="I-Com" id="icom">
                           <label class="form-check-label" for="icom">I-Com</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="text-end">
               <button type="button" class="btn btn-success me-1" data-bs-dismiss="offcanvas">Cancel</button>
               <button type="submit" class="btn btn-primary ms-1">Add Course</button>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
document.getElementById('optionalCourse').addEventListener('change', function() {
    const courseRadios = document.getElementById('courseRadios');
    if (this.checked) {
        courseRadios.style.display = 'block';
    } else {
        courseRadios.style.display = 'none';
    }
});
</script>
<div class="offcanvas offcanvas-end " tabindex="-1" id="editCourse-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editCourseLabel">Edit Course</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editCourseForm" method="POST" action="{{ route('courses.store') }}">
            @csrf
            <input type="hidden" id="courseId" name="course_id">
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label for="editCourseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editCourseName" name="course_name">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editCourseCode" class="form-label">Course Code <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editCourseCode" name="course_code">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editCreditHours" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="editCreditHours" name="credit_hours">
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="editMCH" class="form-label">Minimum Contact Hours (MCH) <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" id="editMCH" name="minimum_contact_hours">
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="form-control" id="editProgram" name="program_id">
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                     <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-control" id="editDepartment" name="department_id">
                     <option value="">Please select</option>
                     @foreach($departments as $department)
                     <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="form-control" id="editSemester" name="semester_id">
                     <option value="">Please select</option>
                     @foreach($semesters as $semester)
                     <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="form-control" id="editBatch" name="batch_id">
                     <option value="">Please select</option>
                     @foreach($batches as $batch)
                     <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>

               <div class="col-xl-12 mb-3">
                  <label class="form-label">Instructors</label>
                  <select id="editInstructors" class="form-control" name="instructor_dropdown_id">
                     <option value="">Please select</option>
                     @foreach($instructors as $instructor)
                     <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Course Description</label>
                  <textarea rows="3" class="form-control" id="editCourseDescription" name="course_description"></textarea>
               </div>
               <!-- Example Edit Course form -->
               <div class="col-12">
               <div class="d-flex align-items-center mb-2">
                  <input type="checkbox" id="editOptionalCourse" class="form-check-input me-2">
                  <label for="editOptionalCourse" class="mb-0">Optional Course</label>
               </div>
               </div>

               <!-- Courses container (initially hidden) -->
               <div id="editCourseRadios" class="col-12 mt-2" style="display: none;">
               <div class="row">
                  <div class="col-md-6">
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editFscPreMedical">
                     <label class="form-check-label" for="editFscPreMedical" contenteditable="true">FSC - Pre Medical</label>
                     </div>
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editFscPreEngineering">
                     <label class="form-check-label" for="editFscPreEngineering" contenteditable="true">FSC - Pre Engineering</label>
                     </div>
                  </div>
                  <div class="col-md-6">
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editIcs">
                     <label class="form-check-label" for="editIcs" contenteditable="true">ICS</label>
                     </div>
                     <div class="form-check">
                     <input class="form-check-input" type="checkbox" name="editCourseOption" id="editIcom">
                     <label class="form-check-label" for="editIcom" contenteditable="true">I-Com</label>
                     </div>
                  </div>
               </div>
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success ms-1">Cancel</button>
               <button type="submit" form="editCourseForm" class="btn btn-primary me-1">Update Course</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
   <div class="modal-dialog modal-dialog-center">
      <div class="modal-content">
         <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel1">Invite Employee</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-xl-12">
                  <label class="form-label">Email ID<span class="text-danger">*</span></label>
                  <input type="email" class="form-control" placeholder="hello@gmail.com">
                  <label class="form-label mt-3">Employment date<span class="text-danger">*</span></label>
                  <input class="form-control" type="date">
                  <div class="row">
                     <div class="col-xl-6">
                        <label class="form-label mt-3">First Name<span class="text-danger">*</span></label>
                        <div class="input-group">
                           <input type="text" class="form-control" placeholder="Name">
                        </div>
                     </div>
                     <div class="col-xl-6">
                        <label class="form-label mt-3">Last Name<span class="text-danger">*</span></label>
                        <div class="input-group">
                           <input type="text" class="form-control" placeholder="Surname">
                        </div>
                     </div>
                  </div>
                  <div class="mt-3 invite">
                     <label class="form-label">Send invitation email<span class="text-danger">*</span></label>
                     <input type="email" class="form-control " placeholder="+ invite">
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save changes</button>
         </div>
      </div>
   </div>
</div>
<!-- bulk upload modal -->
<!-- 🧾 Bulk Upload Modal -->
<div
   class="modal fade"
   id="bulkUploadModal"
   tabindex="-1"
   aria-labelledby="bulkUploadModalLabel"
   aria-hidden="true"
   >
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="bulkUploadModalLabel">
               <i class="fas fa-upload me-2"></i> Bulk Upload Courses
            </h5>
            <button
               type="button"
               class="btn-close"
               data-bs-dismiss="modal"
               aria-label="Close"
               ></button>
         </div>
         <div class="modal-body">
            <form id="bulkUploadForm" enctype="multipart/form-data">
               <div class="mb-3">
                  <label for="bulkFile" class="form-label">Upload CSV File</label>
                  <input
                     class="form-control"
                     type="file"
                     id="bulkFile"
                     name="bulkFile"
                     accept=".csv"
                     required
                     />
                  <small class="text-muted">
                  Only CSV files are allowed. <br />Example headers:
                  <code>Course_name,Department,Instructor,Program</code>
                  </small>
               </div>
               <div class="d-flex justify-content-end">
                  <button type="submit" class="btn btn-success">
                  <i class="fas fa-cloud-upload-alt me-1"></i> Upload
                  </button>
               </div>
            </form>
         </div>
      </div>
   </div>
</div>
<!-- end bulk upload -->
<!--**********************************
   Footer start
   ***********************************-->
@endsection

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize select2
    $('.select2').select2({
        width: '100%'
    });
    
    // Toggle filters
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Filter functionality
    let searchTimeout;
    $('#programFilter, #batchFilter, #departmentFilter, #semesterFilter, #courseFilter, #statusFilter').on('input change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchCourses();
        }, 300);
    });

    function searchCourses() {
        const programFilter = $('#programFilter').val();
        const batchFilter = $('#batchFilter').val();
        const departmentFilter = $('#departmentFilter').val();
        const semesterFilter = $('#semesterFilter').val();
        const courseFilter = $('#courseFilter').val();
        const statusFilter = $('#statusFilter').val();
        
        $.ajax({
            url: '{{ route('course.index') }}',
            method: 'GET',
            data: {
                program: programFilter,
                batch: batchFilter,
                department: departmentFilter,
                semester: semesterFilter,
                course: courseFilter,
                status: statusFilter
            },
            success: function(response) {
                updateTable(response.courses);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(courses) {
        let tbody = $('#courseTableBody');
        tbody.empty();
        
        if (courses.length === 0) {
            tbody.append('<tr><td colspan="11" class="text-center">No courses found</td></tr>');
            return;
        }
        
        courses.forEach(function(course) {
            tbody.append(`
                <tr>
                    <td>
                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="customCheckBox${course.id}">
                            <label class="form-check-label" for="customCheckBox${course.id}"></label>
                        </div>
                    </td>
                    <td>
                        <div class="products">
                            <div class="d-flex align-items-center justify-content-center me-3">
                                <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                    <img src="../assets/images/logo/figma.png" alt="">
                                </div>
                                <div>
                                    <h6>${course.course_name}</h6>
                                    <span class="text-primary">${course.course_code}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>${course.credit_hours}</td>
                    <td>${course.minimum_contact_hours}</td>
                    <td>${course.department ? course.department.department_name : 'N/A'}</td>
                    <td>${course.program ? course.program.program_title : 'N/A'}</td>
                    <td>${course.batch ? course.batch.batch_name + ' (' + course.batch.session_year + ')' : 'N/A'}</td>
                    <td>${course.semester ? course.semester.semester_name : 'N/A'}</td>
                    <td>${course.instructor ? course.instructor.name : 'N/A'}</td>
                    <td>
                        <span class="badge badge-${course.status == 'Active' ? 'primary' : 'secondary'} light border-0">
                            ${course.status} <i class="fa fa-check-circle me-1"></i>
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
                                <a class="dropdown-item" href="javascript:void(0);" onclick="editCourse(${course.id})">Edit</a>
                                <form action="/courses/${course.id}" method="POST" style="display: inline;">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="dropdown-item" onclick="return confirm('Are you sure you want to delete ${course.course_name}?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }
});

function editCourse(courseId) {
       fetch(`/courses/${courseId}/edit`, {
           method: 'GET',
           headers: {
               'Accept': 'application/json',
               'X-Requested-With': 'XMLHttpRequest'
           }
       })
       .then(response => response.json())
       .then(data => {
           const course = data.course;
           
           // Set basic fields
           document.getElementById('courseId').value = courseId;
           document.getElementById('editCourseName').value = course.course_name || '';
           document.getElementById('editCourseCode').value = course.course_code || '';
           document.getElementById('editCreditHours').value = course.credit_hours || '';
           document.getElementById('editMCH').value = course.minimum_contact_hours || '';
           document.getElementById('editCourseDescription').value = course.course_description || '';
           
           // Set dropdowns with a small delay
           setTimeout(() => {
               if (course.program_id) document.getElementById('editProgram').value = course.program_id;
               if (course.department_id) document.getElementById('editDepartment').value = course.department_id;
               if (course.semester_id) document.getElementById('editSemester').value = course.semester_id;
               if (course.batch_id) document.getElementById('editBatch').value = course.batch_id;
               if (course.instructor_dropdown_id) document.getElementById('editInstructors').value = course.instructor_dropdown_id;
           }, 100);
           
           // Set optional course checkbox
           document.getElementById('editOptionalCourse').checked = course.is_optional || false;
           
           // Show/hide course options based on is_optional
           const courseRadios = document.getElementById('editCourseRadios');
           if (course.is_optional) {
               courseRadios.style.display = 'block';
               // Set course options checkboxes if they exist
               if (course.course_options) {
                   course.course_options.forEach(option => {
                       const checkbox = document.querySelector(`input[name="editCourseOption"][value="${option}"]`);
                       if (checkbox) checkbox.checked = true;
                   });
               }
           } else {
               courseRadios.style.display = 'none';
           }
       })
       .catch(error => {
           console.error('Error fetching course data:', error);
           alert('Error loading course data');
       });

       var offcanvas = new bootstrap.Offcanvas(document.getElementById('editCourse-offcanvas'));
       offcanvas.show();
   }

   // Handle edit form submission
   $(document).ready(function() {
       $('#editCourseForm').on('submit', function(e) {
           e.preventDefault();
           
           const courseId = document.getElementById('courseId').value;
           const formData = new FormData();
           formData.append('_token', '{{ csrf_token() }}');
           formData.append('course_id', courseId);
           formData.append('course_name', document.getElementById('editCourseName').value);
           formData.append('course_code', document.getElementById('editCourseCode').value);
           formData.append('credit_hours', document.getElementById('editCreditHours').value);
           formData.append('minimum_contact_hours', document.getElementById('editMCH').value);
           formData.append('program_id', document.getElementById('editProgram').value);
           formData.append('department_id', document.getElementById('editDepartment').value);
           formData.append('semester_id', document.getElementById('editSemester').value);
           formData.append('batch_id', document.getElementById('editBatch').value);
           formData.append('instructor_dropdown_id', document.getElementById('editInstructors').value);
           formData.append('course_description', document.getElementById('editCourseDescription').value);
           
           if (document.getElementById('editOptionalCourse').checked) {
               formData.append('is_optional', '1');
           }
           
           fetch('{{ route('courses.store') }}', {
               method: 'POST',
               headers: {
                   'Accept': 'application/json',
                   'X-Requested-With': 'XMLHttpRequest'
               },
               body: formData
           })
           .then(response => response.json())
           .then(data => {
               if (data.success) {
                   alert(data.message);
                   location.reload();
               }
           })
           .catch(error => {
               alert('Update failed');
           });
       });
   });

</script>

<script>
   $(document).ready(function() {

     var counters = $(".count");
     var countersQuantity = counters.length;
     var counter = [];

     for (i = 0; i < countersQuantity; i++) {
   	counter[i] = parseInt(counters[i].innerHTML);
     }

     var count = function(start, value, id) {
   	var localStart = start;
   	setInterval(function() {
   	  if (localStart < value) {
   		localStart++;
   		counters[id].innerHTML = localStart;
   	  }
   	}, 500);
     }

     for (j = 0; j < countersQuantity; j++) {
   	count(0, counter[j], j);
     }


   });



</script>


<!-- <script>
  const checkbox = document.getElementById('optionalCourse');
  const radioContainer = document.getElementById('courseRadios');

  checkbox.addEventListener('change', function() {
    if (this.checked) {
      radioContainer.style.display = 'block';
    } else {
      radioContainer.style.display = 'none';

      const radios = radioContainer.querySelectorAll('input[type="radio"]');
      radios.forEach(r => r.checked = false);
    }
  });
</script> -->

<script>
  // Generic function to toggle course container
  function toggleCourseContainer(checkboxId, containerId) {
    const checkbox = document.getElementById(checkboxId);
    const container = document.getElementById(containerId);

    checkbox.addEventListener('change', function() {
      if (this.checked) {
        container.style.display = 'block';
      } else {
        container.style.display = 'none';
        // Uncheck all checkboxes inside container
        const checkboxes = container.querySelectorAll('input[type="checkbox"]');
        checkboxes.forEach(c => c.checked = false);
      }
    });
  }

  // Call for Add Course
  toggleCourseContainer('optionalCourse', 'courseRadios');

  // Call for Edit Course
  toggleCourseContainer('editOptionalCourse', 'editCourseRadios');



  // Show success message if session has success
  @if(session('success'))
      alert('{{ session('success') }}');
  @endif
</script>
