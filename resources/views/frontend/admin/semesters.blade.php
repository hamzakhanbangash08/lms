@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-4">
               <h4 class="heading mb-0">Semesters</h4>
               <div class="d-flex align-items-center">
                  <!-- Toggle Filters -->
                  <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <!-- Add Semester Button -->
                  <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addSemesters-offcanvas" aria-controls="addSemesters-offcanvas">
                  <i class="fas fa-plus me-1"></i> Add Semester
                  </button>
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

                     <!-- Department Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                        <select id="departmentFilter" class="form-select form-select-sm select2">
                           <option value="">All Departments</option>
                           @foreach($departments as $department)
                              <option value="{{ $department->department_name }}">{{ $department->department_name }}</option>
                           @endforeach
                        </select>
                     </div>
                     <!-- Program Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                        <select id="programFilter" class="form-select form-select-sm select2">
                           <option value="">All Programs</option>
                           @foreach($programs as $program)
                              <option value="{{ $program->program_title }}">{{ $program->program_title }}</option>
                           @endforeach
                        </select>
                     </div>
                     <!-- BATCH -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-graduation-cap  me-1"></i> Batch</label>
                        <select id="batchFilter" class="form-select form-select-sm select2">
                           <option value="">All Batch</option>
                           @foreach($batches as $batch)
                              <option value="{{ $batch->batch_name }}">{{ $batch->batch_name }}</option>
                           @endforeach
                        </select>
                     </div>
                     <!-- Semester Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-layer-group me-1"></i> Semester</label>
                        <select id="semesterFilter" class="form-select form-select-sm select2">
                           <option value="">All Semesters</option>
                           <option value="1">1st</option>
                           <option value="2">2nd</option>
                           <option value="3">3rd</option>
                           <option value="4">4th</option>
                           <option value="5">5th</option>
                           <option value="6">6th</option>
                           <option value="7">7th</option>
                           <option value="8">8th</option>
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
                              <th>Batch</th>
                              <th>Semester</th>
                              <th>Total Courses</th>
                              <th>Cd Hours</th>
                              <!-- <th>Start Year</th> -->
                              <th>Links</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody id="semesterTableBody">
                           @forelse($semesters as $semester)
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox{{ $semester->id }}">
                                    <label class="form-check-label" for="customCheckBox{{ $semester->id }}"></label>
                                 </div>
                              </td>
                              <td>{{ $semester->department->department_name ?? 'N/A' }}</td>
                              <td>{{ $semester->program->program_title ?? 'N/A' }}</td>
                              <td>{{ $semester->batch->batch_name ?? 'N/A' }}</td>
                              <td>{{ $semester->semester_name }}</td>
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div>
                                          <h6>{{ $semester->details->count() }}</h6>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>{{ $semester->details->sum('credit_hours') ?? 0 }}</td>
                              <td>
                                 <a href="#" class="badge badge-primary border-0">
                                 <i class="fa fa-clock me-1"></i> Schedule
                                 </a>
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
                                       <a class="dropdown-item" href="javascript:void(0);" onclick="editSemester({{ $semester->id }})">Edit</a>
                                       <a class="dropdown-item" href="javascript:void(0);" onclick="deleteSemester({{ $semester->id }})">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           @empty
                           <tr>
                              <td colspan="9" class="text-center">No semesters found</td>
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
<!-- ... existing code ... -->
<!-- Updated edit offcanvas to match add offcanvas structure with dynamic course management -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editSemester-offcanvas" aria-labelledby="editSemesterLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editSemesterLabel">Edit Semester</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editSemesterForm" action="{{ route('semesters.store') }}" method="POST">
            @csrf
            <input type="hidden" id="semesterIdEdit" name="semester_id">
            <div class="row">
                <!-- Program Filter -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label"><span class="text-danger">*</span> Program</label>
                  <select class="form-control select2" id="editProgramSelect" name="program_id">
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-control select2" id="editDepartment" name="department_id">
                     <option value="">Please select</option>
                     @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                     @endforeach
                  </select>
               </div>

               <!-- Program Filter -->

               <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="form-control" id="editSemester" name="semester_name">
                     <option value="">Please select</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="6">6</option>
                     <option value="7">7</option>
                     <option value="8">8</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label"><span class="text-danger">*</span> Batch</label>
                  <select class="form-control select2" id="editBatch" name="batch_id">
                     <option value="">Please select</option>
                     @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>
               <h6 class="border-bottom pb-2 mb-3 text-orange">Edit the Courses</h6>
               <!-- Dynamic course container for edit -->
               <div id="editCoursesContainer">
                  <div class="subject-row border rounded p-3 mb-3 bg-light" id="edit-semester-row-1">
                     <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Course 1</h6>
                        <a role="button" class="btn-outline-success" onclick="removeEditSubjectRow(1)">
                        <i class="fa-2 fa-times fas text-orange"></i>
                        </a>
                     </div>
                     <div class="row gx-2">

                        <!-- Course Name -->
                        <div class="col-12 mb-3">
                           <!-- <label for="editCourseName1" class="form-label">Course Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" id="editCourseName1" placeholder="Enter course name"> -->
                           <label class="form-label">Course Name <span class="text-danger">*</span></label>
                           <select name="courses[]" class="default-select form-control" id="editCourse1">
                              <option value="">All Courses</option>
                              <option value="CS101">Computer Science 101</option>
                              <option value="ENG201">English Literature 201</option>
                              <option value="MATH301">Advanced Mathematics 301</option>
                              <option value="PHY101">Physics 101</option>
                              <option value="CHEM201">Chemistry 201</option>
                           </select>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="text-end">
                  <button type="button" class="btn btn-secondary mb-3 btn-icon-xxs" onclick="addEditSubjectRow()"><i class="fa-solid fa-plus"></i></button>
               </div>
            </div>
            <div class="text-end">
               <button type="button" class="btn btn-success me-1" data-bs-dismiss="offcanvas">Cancel</button>
               <button type="submit" class="btn btn-primary ms-1">Update Semester</button>
            </div>
         </form>
      </div>
   </div>
</div>
<!-- Adding the complete add offcanvas structure -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addSemesters-offcanvas" aria-labelledby="addSemestersLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addSemestersLabel">Add Semester</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="addSemesterForm" action="{{ route('semesters.store') }}" method="POST">  
                      @csrf
            <div class="row">
                <!-- Program Filter -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label"><span class="text-danger">*</span> Program</label>
                  <select class="default-select form-control" id="addProgram" name="program_id">
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="addDepartment" name="department_id">
                     <option value="">Please select</option>
                     @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                     @endforeach
                  </select>
               </div>
              <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="addSemester" name="semester_name">
                     <option value="">Please select</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     <option value="6">6</option>
                     <option value="7">7</option>
                     <option value="8">8</option>
                  </select>
               </div>
                <!-- BATCH -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label"><span class="text-danger">*</span> Batch</label>
                  <select class="default-select form-control" id="addBatch" name="batch_id">
                     <option value="">Please select</option>
                     @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>

               <h6 class="border-bottom pb-2 mb-3 text-orange">Add the Courses</h6>
               <!-- Dynamic course container -->
               <div id="coursesContainer">
                  <div class="subject-row border rounded p-3 mb-3 bg-light" id="semester-row-1">
                     <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="mb-0">Course 1</h6>
                        <a role="button" class="btn-outline-success" onclick="removeSubjectRow(1)">
                        <i class="fa-2 fa-times fas text-orange"></i>
                        </a>
                     </div>
                     <div class="row gx-2">
                        <!-- Course Name -->
                        <div class="col-12">
                           <!-- <label for="courseName1" class="form-label">Course Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" id="courseName1" placeholder="Enter course name"> -->
                           <label class="form-label">Course Name <span class="text-danger">*</span></label>
                          <select name="courses[]" class="default-select form-control">
                              <option value="">All Courses</option>
                              <option value="CS101">Computer Science 101</option>
                              <option value="ENG201">English Literature 201</option>
                              <option value="MATH301">Advanced Mathematics 301</option>
                              <option value="PHY101">Physics 101</option>
                              <option value="CHEM201">Chemistry 201</option>
                           </select>
                        </div>

                     </div>
                  </div>
               </div>
               <div class="text-end">
                  <button type="button" class="btn btn-secondary mb-3 btn-icon-xxs" onclick="addSubjectRow()"><i class="fa-solid fa-plus"></i></button>
               </div>
            </div>
            <div class="text-end">
               <button type="button" class="btn btn-success me-1" data-bs-dismiss="offcanvas">Cancel</button>
               <button type="submit" class="btn btn-primary ms-1">Add Semester</button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
   document.querySelectorAll('.dropdown-item[data-bs-target="#editSemester-offcanvas"]').forEach(btn => {
       btn.addEventListener('click', function () {
           // Example: Fill fields from row data
           let row = this.closest('tr');
           document.getElementById('editSemester').value = row.cells[1].innerText.trim();
           document.getElementById('editDepartment').value = row.cells[2].innerText.trim();
           document.getElementById('editCourseName1').value = row.querySelector('h6').innerText.trim();
           document.getElementById('editCourseCode1').value = row.querySelector('span').innerText.trim();
           document.getElementById('editCreditHours1').value = row.cells[4].innerText.trim();
       });
   });
</script>
<script>
   let editCourseCounter = 1; // starting number for edit formz

   // Remove course row in edit form, but keep at least one
   function removeEditSubjectRow(id) {
       const rows = document.querySelectorAll('#editCoursesContainer .subject-row');
       if (rows.length > 1) {
           const row = document.getElementById(`edit-semester-row-${id}`);
           if (row) {
               row.remove();
           }
       } else {
           Swal.fire({
               icon: 'warning',
               title: 'At least one course is required',
               text: 'You must keep at least one course row.',
               confirmButtonText: 'OK'
           });
       }
   }

   // Add new course row in edit form
   function addEditSubjectRow() {
       editCourseCounter++;

       const template = document.getElementById('edit-semester-row-1');
       if (!template) return;

       // Clone the first .subject-row
       const clone = template.cloneNode(true);

       // Update its ID
       clone.id = `edit-semester-row-${editCourseCounter}`;

       // Update title text
       const title = clone.querySelector('h6');
       if (title) {
           title.textContent = `Course ${editCourseCounter}`;
       }

       // Update the remove button onclick to match new ID
       const removeBtn = clone.querySelector('a[role="button"]');
       if (removeBtn) {
           removeBtn.setAttribute('onclick', `removeEditSubjectRow(${editCourseCounter})`);
       }

       // Update all input/select IDs to be unique and add name attributes
       clone.querySelectorAll('input, select').forEach(element => {
           const currentId = element.id;
           if (currentId) {
               const newId = currentId.replace(/\d+$/, editCourseCounter);
               element.id = newId;

               // Update corresponding label's for attribute
               const label = clone.querySelector(`label[for="${currentId}"]`);
               if (label) {
                   label.setAttribute('for', newId);
               }
           }
           
           // Add name attribute for course selects
           if (element.tagName === 'SELECT' && !element.name) {
               element.name = 'courses[]';
           }
       });

       // Clear all input/select values
       clone.querySelectorAll('input').forEach(input => input.value = '');
       clone.querySelectorAll('select').forEach(select => select.selectedIndex = 0);

       // Insert before the "Add Course" button section
       document.getElementById('editCoursesContainer').appendChild(clone);
   }

   let courseCounter = 1; // starting number for add form

   // Remove course row, but keep at least one
   function removeSubjectRow(id) {
       const rows = document.querySelectorAll('#coursesContainer .subject-row');
       if (rows.length > 1) {
           const row = document.getElementById(`semester-row-${id}`);
           if (row) {
               row.remove();
           }
       } else {
           Swal.fire({
               icon: 'warning',
               title: 'At least one course is required',
               text: 'You must keep at least one course row.',
               confirmButtonText: 'OK'
           });
       }
   }

   // Add new course row
   function addSubjectRow() {
    courseCounter++;

    const template = document.getElementById('semester-row-1');
    if (!template) return;

    // Destroy select2 before cloning
    template.querySelectorAll('select').forEach(select => {
        if ($(select).hasClass('select2-hidden-accessible')) {
            $(select).select2('destroy');
        }
    });

    const clone = template.cloneNode(true);
    clone.id = `semester-row-${courseCounter}`;

    // Update heading
    clone.querySelector('h6').textContent = `Course ${courseCounter}`;

    // Update remove button
    clone.querySelector('a[role="button"]')
        .setAttribute('onclick', `removeSubjectRow(${courseCounter})`);

    // Reset & fix selects
    clone.querySelectorAll('select').forEach(select => {
        select.value = ''; // 🔴 THIS IS IMPORTANT
        if (!select.name) {
            select.name = 'courses[]';
        }
    });

    // Append row
    document.getElementById('coursesContainer').appendChild(clone);

    // Re-initialize select2
    $('#coursesContainer select.default-select').select2({
        width: '100%'
    });
}

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
    
    // Initialize select2
    $('.select2').select2({
        width: '100%'
    });
    
    // Toggle filters
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Reset filters
    $('#resetFilters').click(function() {
        $('#departmentFilter, #programFilter, #batchFilter, #semesterFilter').val('').trigger('change');
        searchSemesters();
    });

    // Filter functionality
    let searchTimeout;
    $('#departmentFilter, #programFilter, #batchFilter, #semesterFilter').on('input change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchSemesters();
        }, 300);
    });

    // Make searchSemesters function global
    window.searchSemesters = searchSemesters;

    function searchSemesters() {
        const departmentFilter = $('#departmentFilter').val();
        const programFilter = $('#programFilter').val();
        const batchFilter = $('#batchFilter').val();
        const semesterFilter = $('#semesterFilter').val();
        
        $.ajax({
            url: '{{ route('semesters.index') }}',
            method: 'GET',
            data: {
                department: departmentFilter,
                program: programFilter,
                batch: batchFilter,
                semester: semesterFilter
            },
            success: function(response) {
                updateTable(response.semesters);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(semesters) {
        let tbody = $('#semesterTableBody');
        tbody.empty();
        
        if (semesters.length === 0) {
            tbody.append('<tr><td colspan="9" class="text-center">No semesters found</td></tr>');
            return;
        }
        
        semesters.forEach(function(semester) {
            tbody.append(`
                <tr>
                    <td>
                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="customCheckBox${semester.id}">
                            <label class="form-check-label" for="customCheckBox${semester.id}"></label>
                        </div>
                    </td>
                    <td>${semester.department ? semester.department.department_name : 'N/A'}</td>
                    <td>${semester.program ? semester.program.program_title : 'N/A'}</td>
                    <td>${semester.batch ? semester.batch.batch_name : 'N/A'}</td>
                    <td>${semester.semester_name}</td>
                    <td>
                        <div class="products">
                            <div class="d-flex align-items-center justify-content-center me-3">
                                <div>
                                    <h6>${semester.details ? semester.details.length : 0}</h6>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>${semester.details ? semester.details.reduce((sum, detail) => sum + (detail.credit_hours || 0), 0) : 0}</td>
                    <td>
                        <a href="#" class="badge badge-primary border-0">
                            <i class="fa fa-clock me-1"></i> Schedule
                        </a>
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
                                <a class="dropdown-item" href="javascript:void(0);" onclick="editSemester(${semester.id})">Edit</a>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="deleteSemester(${semester.id})">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }
});

// Edit semester function
function editSemester(semesterId) {
    fetch(`/semesters/${semesterId}/edit`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const semester = data.semester;
        console.log('Semester data:', semester); // Debug log
        
        // Set basic values
        document.getElementById('editSemester').value = semester.semester_name || '';
        document.getElementById('editDepartment').value = semester.department_id || '';
        document.getElementById('editProgramSelect').value = semester.program_id || '';
        document.getElementById('editBatch').value = semester.batch_id || '';
        document.getElementById('semesterIdEdit').value = semesterId;
        
        // Reset course counter
        editCourseCounter = 1;
        
        // Clear all course rows except first
        const container = document.getElementById('editCoursesContainer');
        const allRows = container.querySelectorAll('.subject-row');
        for (let i = 1; i < allRows.length; i++) {
            allRows[i].remove();
        }
        
        // Reset first course dropdown
        const firstSelect = document.querySelector('#edit-semester-row-1 select');
        if (firstSelect) {
            firstSelect.value = '';
        }
        
        // Populate courses
        if (semester.details && semester.details.length > 0) {
            console.log('Course details:', semester.details); // Debug log
            
            // Set first course
            if (firstSelect && semester.details[0]) {
                firstSelect.value = semester.details[0].course_code;
                console.log('Set first course:', semester.details[0].course_code); // Debug log
            }
            
            // Add remaining courses
            for (let i = 1; i < semester.details.length; i++) {
                addEditSubjectRow();
                setTimeout(() => {
                    const newSelect = document.querySelector(`#edit-semester-row-${editCourseCounter} select`);
                    if (newSelect) {
                        newSelect.value = semester.details[i].course_code;
                        console.log(`Set course ${i+1}:`, semester.details[i].course_code); // Debug log
                    }
                }, 50);
            }
        }
        
        // Initialize select2
        setTimeout(() => {
            $('#editProgramSelect, #editDepartment, #editBatch').select2({
                dropdownParent: $('#editSemester-offcanvas'),
                width: '100%'
            });
        }, 200);
    })
    .catch(error => {
        console.error('Error:', error);
    });

    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editSemester-offcanvas'));
    offcanvas.show();
}

// Handle edit form submission
$('#editSemesterForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("semesters.store") }}', {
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
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: data.message,
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Update failed', 'error');
    });
});

// Delete semester function
function deleteSemester(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/semesters/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Deleted!', 'Semester has been deleted.', 'success')
                    .then(() => location.reload());
                } else {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            });
        }
    });
}
</script>

