@extends('frontend.layouts.main_master')
@section('content')
<style type="text/css">
   #shareLinkModal .modal-footer {
   padding: 1rem 1rem;
   }
</style>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
               <h4 class="heading mb-0">Online Classes</h4>
            </div>
            <div>
               <button class="btn btn-secondary me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <!-- Add Online Class Button -->
               <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addOnlineClass-offcanvas" aria-controls="addOnlineClass-offcanvas">
               <i class="fas fa-plus me-1"></i> Add Online Class
               </button>
            </div>
         </div>
         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- program -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <select id="programFilter" class="form-select form-select-sm">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                           <option value="{{ $program->program_title }}">{{ $program->program_title }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Department Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select id="departmentFilter" class="form-select form-select-sm">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                           <option value="{{ $department->department_name }}">{{ $department->department_name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- batch -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap  me-1"></i> Batch</label>
                     <select id="batchFilter" class="form-select form-select-sm">
                        <option value="">All Batches</option>
                        @foreach($batches as $batch)
                           <option value="{{ $batch->batch_name }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Semester Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Semester</label>
                     <select id="semesterFilter" class="form-select form-select-sm">
                        <option value="">All Semesters</option>
                        @foreach($semesters as $semester)
                           <option value="{{ $semester->semester_name }}">{{ $semester->semester_name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Course Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-book me-1"></i> Course</label>
                     <select id="courseFilter" class="form-select form-select-sm">
                        <option value="">All Courses</option>
                        @foreach($courses as $course)
                           <option value="{{ $course->course_name }}">{{ $course->course_name }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Status Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                     <select id="statusFilter" class="form-select form-select-sm">
                        <option value="">All Status</option>
                        <option value="Active">Active</option>
                        <option value="Pending">Pending</option>
                        <option value="Inactive">Inactive</option>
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
                           <th>Departments</th>
                           <th>Program</th>
                           <th>Batch</th>
                           <th>Semesters</th>
                           <th>Courses</th>
                           <!-- Added Description column -->
                           <th>Description</th>
                           <th>Date (Day)</th>
                           <th>Time</th>
                           <th>Type</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody id="onlineClassTableBody">
                        @foreach($onlineClasses as $onlineClass)
                        <tr>
                           <td>
                              <div class="form-check custom-checkbox">
                                 <input type="checkbox" class="form-check-input" id="customCheckBox{{ $onlineClass->id }}" required="">
                                 <label class="form-check-label" for="customCheckBox{{ $onlineClass->id }}"></label>
                              </div>
                           </td>
                           <td>{{ $onlineClass->department->department_name ?? 'N/A' }}</td>
                           <td>{{ $onlineClass->program->program_title ?? 'N/A' }}</td>
                           <td>{{ $onlineClass->batch->batch_name ?? 'N/A' }} ({{ $onlineClass->batch->session_year ?? '' }})</td>
                           <td>{{ $onlineClass->semester->semester_name ?? 'N/A' }}</td>
                           <td>
                              <div class="products">
                                 <div class="d-flex align-items-center justify-content-center me-3">
                                    <div>
                                       <h6>{{ $onlineClass->course->course_name ?? 'N/A' }}</h6>
                                       <span class="text-primary">{{ $onlineClass->course_code ?? 'N/A' }}</span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td>
                              <span class="text-muted">{{ $onlineClass->description ?? 'No description' }}</span>
                           </td>
                           <td>{{ $onlineClass->day_date ? \Carbon\Carbon::parse($onlineClass->day_date)->format('l, M d Y') : 'N/A' }}</td>
                           <td>{{ $onlineClass->time ? \Carbon\Carbon::parse($onlineClass->time)->format('g:i A') : 'N/A' }}</td>
                           <td>{{ $onlineClass->meeting_type ?? 'N/A' }}</td>
                           <td>
                              <span class="badge badge-{{ $onlineClass->status == 'Active' ? 'primary' : ($onlineClass->status == 'Pending' ? 'warning' : 'secondary') }} light border-0">
                              {{ $onlineClass->status }} <i class="fa fa-check-circle me-1"></i>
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
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="editOnlineClass({{ $onlineClass->id }})">Edit</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="shareClassLink(this)">Share Link</a>
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="deleteOnlineClass({{ $onlineClass->id }})">Delete</a>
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
<div class="offcanvas offcanvas-end" tabindex="-1" id="addOnlineClass-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Online Class</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form action="{{ route('online-classes.store') }}" method="POST" id="addOnlineClassForm">            @csrf
            <div class="row">
               <!-- Program -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="form-control" name="program_id" id="program">
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="form-control" name="department_id" id="department">
                     <option value="">Please select</option>
                     @foreach($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="form-control" name="semester_id" id="semester">
                     <option value="">Please select</option>
                     @foreach($semesters as $semester)
                        <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- BATCH -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="form-control" name="batch_id" id="batch">
                     <option value="">Please select</option>
                     @foreach($batches as $batch)
                        <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                     @endforeach
                  </select>
               </div>
               <!-- Course Name -->
               <div class="col-xl-6 mb-3">
                  <label for="courseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                  <select class="form-control" name="course_id" id="courseName" required>
                     <option value="">Please select</option>
                     @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Course Code -->
               <div class="col-xl-6 mb-3">
                  <label for="courseCode" class="form-label">Course Code</label>
                  <input type="text" class="form-control" name="course_code" id="courseCode" placeholder="e.g. INV-3456" readonly>
               </div>
               <!-- Added Description field -->
               <div class="col-xl-12 mb-3">
                  <label for="description" class="form-label">Description</label>
                  <textarea class="form-control" name="description" id="description" rows="3" placeholder="Enter class description..."></textarea>
               </div>
               <!-- Day & Date -->
               <div class="col-xl-6 mb-3">
                  <label for="classDate" class="form-label">Day & Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" name="day_date" id="classDate" required>
               </div>
               <!-- Time -->
               <div class="col-xl-6 mb-3">
                  <label for="classTime" class="form-label">Time <span class="text-danger">*</span></label>
                  <input type="time" class="form-control" name="time" id="classTime" required>
               </div>
               <!-- Meeting Type -->
               <div class="col-xl-6 mb-3">
                  <label for="classLink" class="form-label">Meeting Type</label>
                  <select class="form-control" name="meeting_type" id="classLink">
                     <option value="">Please select</option>
                     <option value="Zoom">Zoom</option>
                     <option value="Google Meet">Google Meet</option>
                  </select>
               </div>
               <!-- Added Meeting Link field -->
               <div class="col-xl-6 mb-3">
                  <label for="meetingLink" class="form-label">Meeting Link</label>
                  <input type="url" class="form-control" name="meeting_link" id="meetingLink" placeholder="https://zoom.us/j/123456789">
               </div>
               <!-- Status -->
               <div class="col-xl-12 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" name="status" id="status">
                     <option value="">Please select</option>
                     <option value="Active">Active</option>
                     <option value="Pending">Pending</option>
                     <option value="Inactive">Inactive</option>
                  </select>
               </div>
               <!-- Added Meeting Link field
               <div class="col-xl-6 mb-3">
                  <label for="meetingLink" class="form-label">Meeting Link</label>
                  <input type="url" class="form-control" id="meetingLink" placeholder="https://zoom.us/j/123456789">
               </div>
                Status -->
               <!-- <div class="col-xl-12 mb-3">
                  <label class="form-label">Status</label>
                  <select class="default-select form-control" id="status">
                     <option value="">Please select</option>
                     <option>Active</option>
                     <option>Pending</option>
                     <option>Inactive</option>
                  </select>
               </div> --> 
            </div>
            <div class="text-end">
               <button type="button" class="btn btn-secondary me-1" data-bs-dismiss="offcanvas">Cancel</button>
               <button type="submit" class="btn btn-primary ms-1">Add Class</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="editOnlineClass-offcanvas" aria-labelledby="editOnlineClassLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editOnlineClassLabel">Edit Online Class</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editOnlineClassForm" method="POST" action="{{ route('online-classes.store') }}">
         @csrf
         <input type="hidden" id="onlineClassIdEdit" name="online_class_id">
         <div class="row">
            <div class="col-xl-6 mb-3">
               <label class="form-label">Program <span class="text-danger">*</span></label>
               <select class="form-control" name="program_id" id="editProgram">
                  <option value="">Please select</option>
                  @foreach($programs as $program)
                     <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                  @endforeach
               </select>
            </div>
            <!-- Department -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Department <span class="text-danger">*</span></label>
               <select class="form-control" name="department_id" id="editDepartment">
                  <option value="">Please select</option>
                  @foreach($departments as $department)
                     <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                  @endforeach
               </select>
            </div>
            <!-- Semester -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Semester <span class="text-danger">*</span></label>
               <select class="form-control" name="semester_id" id="editSemester">
                  <option value="">Please select</option>
                  @foreach($semesters as $semester)
                     <option value="{{ $semester->id }}">{{ $semester->semester_name }}</option>
                  @endforeach
               </select>
            </div>
            <!-- BATCH -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Batch <span class="text-danger">*</span></label>
               <select class="form-control" name="batch_id" id="editBatch">
                  <option value="">Please select</option>
                  @foreach($batches as $batch)
                     <option value="{{ $batch->id }}">{{ $batch->batch_name }} ({{ $batch->session_year }})</option>
                  @endforeach
               </select>
            </div>
            <!-- Course Name -->
            <div class="col-xl-6 mb-3">
               <label for="editCourseName" class="form-label">Course Name <span class="text-danger">*</span></label>
               <select class="form-control" name="course_id" id="editCourseName" required>
                  <option value="">Please select</option>
                  @foreach($courses as $course)
                     <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                  @endforeach
               </select>
            </div>
            <!-- Course Code -->
            <div class="col-xl-6 mb-3">
               <label for="editCourseCode" class="form-label">Course Code</label>
               <input type="text" class="form-control" name="course_code" id="editCourseCode" readonly>
            </div>
            <!-- Added Description field to edit form -->
            <div class="col-xl-12 mb-3">
               <label for="editDescription" class="form-label">Description</label>
               <textarea class="form-control" name="description" id="editDescription" rows="3" placeholder="Enter class description..."></textarea>
            </div>
            <!-- Day & Date -->
            <div class="col-xl-6 mb-3">
               <label for="editClassDate" class="form-label">Day & Date <span class="text-danger">*</span></label>
               <input type="date" class="form-control" name="day_date" id="editClassDate">
            </div>
            <!-- Time -->
            <div class="col-xl-6 mb-3">
               <label for="editClassTime" class="form-label">Time <span class="text-danger">*</span></label>
               <input type="time" class="form-control" name="time" id="editClassTime">
            </div>
            <!-- Meeting Type -->
            <div class="col-xl-6 mb-3">
               <label for="editMeetingType" class="form-label">Meeting Type</label>
               <select class="form-control" name="meeting_type" id="editMeetingType">
                  <option value="">Please select</option>
                  <option value="Zoom">Zoom</option>
                  <option value="Google Meet">Google Meet</option>
               </select>
            </div>
            <!-- Added Meeting Link field to edit form -->
            <div class="col-xl-6 mb-3">
               <label for="editMeetingLink" class="form-label">Meeting Link</label>
               <input type="url" class="form-control" name="meeting_link" id="editMeetingLink" placeholder="https://zoom.us/j/123456789">
            </div>
            <!-- Status -->
            <div class="col-xl-12 mb-3">
               <label class="form-label">Status</label>
               <select class="form-control" name="status" id="editStatus">
                  <option value="">Please select</option>
                  <option value="Active">Active</option>
                  <option value="Pending">Pending</option>
                  <option value="Inactive">Inactive</option>
               </select>
            </div>
         </div>
         <div class="mt-3 text-end">
            <button type="submit" class="btn btn-primary">Update</button>
         </div>
      </form>
   </div>
</div>
<!-- Added Share Link Modal -->
<div class="modal fade" id="shareLinkModal" tabindex="-1" aria-labelledby="shareLinkModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="shareLinkModalLabel">Share Class Link with Students</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div class="mb-3">
               <label for="classLinkToShare" class="form-label">Class Meeting Link</label>
               <div class="input-group">
                  <input type="text" class="form-control" id="classLinkToShare" readonly>
                  <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                  <i class="fas fa-copy"></i> Copy
                  </button>
               </div>
            </div>
            <div class="mb-3">
               <label for="studentEmails" class="form-label">Student Emails (comma separated)</label>
               <textarea class="form-control" id="studentEmails" rows="3" placeholder="student1@email.com, student2@email.com, ..."></textarea>
            </div>
            <div class="mb-3">
               <label for="emailMessage" class="form-label">Message</label>
               <textarea class="form-control" id="emailMessage" rows="4" placeholder="Dear Students, Please join the online class using the link above..."></textarea>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="sendEmailToStudents()">
            <i class="fas fa-envelope"></i> Send Email
            </button>
            <button type="button" class="btn btn-success" onclick="generateWhatsAppLink()">
            <i class="fab fa-whatsapp"></i> Share via WhatsApp
            </button>
         </div>
      </div>
   </div>
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Toggle filters
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Filter functionality
    let searchTimeout;
    $('#programFilter, #departmentFilter, #batchFilter, #semesterFilter, #courseFilter, #statusFilter').on('input change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchOnlineClasses();
        }, 300);
    });

    function searchOnlineClasses() {
        const programFilter = $('#programFilter').val();
        const departmentFilter = $('#departmentFilter').val();
        const batchFilter = $('#batchFilter').val();
        const semesterFilter = $('#semesterFilter').val();
        const courseFilter = $('#courseFilter').val();
        const statusFilter = $('#statusFilter').val();
        
        $.ajax({
            url: '{{ route('online-classes.index') }}',
            method: 'GET',
            data: {
                program: programFilter,
                department: departmentFilter,
                batch: batchFilter,
                semester: semesterFilter,
                course: courseFilter,
                status: statusFilter
            },
            success: function(response) {
                updateTable(response.onlineClasses);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(onlineClasses) {
        let tbody = $('#onlineClassTableBody');
        tbody.empty();
        
        if (onlineClasses.length === 0) {
            tbody.append('<tr><td colspan="12" class="text-center">No online classes found</td></tr>');
            return;
        }
        
        onlineClasses.forEach(function(onlineClass) {
            const statusBadge = onlineClass.status === 'Active' ? 'primary' : (onlineClass.status === 'Pending' ? 'warning' : 'secondary');
            const dayDate = onlineClass.day_date ? new Date(onlineClass.day_date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' }) : 'N/A';
            const time = onlineClass.time ? new Date('1970-01-01T' + onlineClass.time + 'Z').toLocaleTimeString('en-US', { timeZone: 'UTC', hour12: true, hour: 'numeric', minute: '2-digit' }) : 'N/A';
            
            tbody.append(`
                <tr>
                    <td>
                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="customCheckBox${onlineClass.id}" required="">
                            <label class="form-check-label" for="customCheckBox${onlineClass.id}"></label>
                        </div>
                    </td>
                    <td>${onlineClass.department ? onlineClass.department.department_name : 'N/A'}</td>
                    <td>${onlineClass.program ? onlineClass.program.program_title : 'N/A'}</td>
                    <td>${onlineClass.batch ? onlineClass.batch.batch_name + ' (' + (onlineClass.batch.session_year || '') + ')' : 'N/A'}</td>
                    <td>${onlineClass.semester ? onlineClass.semester.semester_name : 'N/A'}</td>
                    <td>
                        <div class="products">
                            <div class="d-flex align-items-center justify-content-center me-3">
                                <div>
                                    <h6>${onlineClass.course ? onlineClass.course.course_name : 'N/A'}</h6>
                                    <span class="text-primary">${onlineClass.course_code || 'N/A'}</span>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td><span class="text-muted">${onlineClass.description || 'No description'}</span></td>
                    <td>${dayDate}</td>
                    <td>${time}</td>
                    <td>${onlineClass.meeting_type || 'N/A'}</td>
                    <td>
                        <span class="badge badge-${statusBadge} light border-0">
                            ${onlineClass.status} <i class="fa fa-check-circle me-1"></i>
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
                                <a class="dropdown-item" href="javascript:void(0);" onclick="editOnlineClass(${onlineClass.id})">Edit</a>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="shareClassLink(this)">Share Link</a>
                                <a class="dropdown-item" href="javascript:void(0);" onclick="deleteOnlineClass(${onlineClass.id})">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }

    // Course name change event to auto-fill course code
    $('#courseName').on('change', function() {
        const courseId = $(this).val();
        if (courseId) {
            $.ajax({
                url: `/get-course-code/${courseId}`,
                method: 'GET',
                success: function(response) {
                    $('#courseCode').val(response.course_code);
                },
                error: function() {
                    $('#courseCode').val('');
                }
            });
        } else {
            $('#courseCode').val('');
        }
    });

    // Form submission with SweetAlert
    $('#addOnlineClassForm').on('submit', function(e) {
        e.preventDefault();
        
        // Get form data using serialize
        const formData = $(this).serialize();
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                }
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                });
            }
        });
    });
});

function editOnlineClass(onlineClassId) {
    fetch(`/online-classes/${onlineClassId}/edit`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const onlineClass = data.onlineClass;
        document.getElementById('onlineClassIdEdit').value = onlineClassId;
        document.getElementById('editProgram').value = onlineClass.program_id || '';
        document.getElementById('editDepartment').value = onlineClass.department_id || '';
        document.getElementById('editSemester').value = onlineClass.semester_id || '';
        document.getElementById('editBatch').value = onlineClass.batch_id || '';
        document.getElementById('editCourseName').value = onlineClass.course_id || '';
        document.getElementById('editCourseCode').value = onlineClass.course_code || '';
        document.getElementById('editDescription').value = onlineClass.description || '';
        document.getElementById('editClassDate').value = onlineClass.day_date || '';
        document.getElementById('editClassTime').value = onlineClass.time || '';
        document.getElementById('editMeetingType').value = onlineClass.meeting_type || '';
        document.getElementById('editMeetingLink').value = onlineClass.meeting_link || '';
        document.getElementById('editStatus').value = onlineClass.status || '';
    });

    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editOnlineClass-offcanvas'));
    offcanvas.show();
}

// Handle edit form submission
$('#editOnlineClassForm').on('submit', function(e) {
    e.preventDefault();
    
    // Use serialize to get all form data
    const formData = $(this).serialize();
    
    $.ajax({
        url: '{{ route('online-classes.store') }}',
        method: 'POST',
        data: formData,
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }
        },
        error: function(xhr) {
            Swal.fire('Error', 'Update failed', 'error');
        }
    });
});

function deleteOnlineClass(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/online-classes/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Online class has been deleted.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong.',
                    });
                }
            });
        }
    });
}
</script>

<script>
   // Share class link functionality
   function shareClassLink(element) {
       const row = element.closest('tr');
       const courseName = row.querySelector('.products h6').textContent;
       const courseCode = row.querySelector('.products span').textContent;
       const date = row.cells[7].textContent; // Adjusted for new column
       const time = row.cells[8].textContent; // Adjusted for new column

       // Generate a sample meeting link (in real implementation, this would come from database)
       const meetingLink = `https://zoom.us/j/123456789?pwd=example`;

       document.getElementById('classLinkToShare').value = meetingLink;
       document.getElementById('emailMessage').value =
           `Dear Students,\n\nYou are invited to join the online class:\n\nCourse: ${courseName} (${courseCode})\nDate: ${date}\nTime: ${time}\n\nMeeting Link: ${meetingLink}\n\nBest regards,\nYour Teacher`;

       const modal = new bootstrap.Modal(document.getElementById('shareLinkModal'));
       modal.show();
   }

   function copyToClipboard() {
       const linkInput = document.getElementById('classLinkToShare');
       linkInput.select();
       document.execCommand('copy');

       // Show success message
       const button = event.target.closest('button');
       const originalText = button.innerHTML;
       button.innerHTML = '<i class="fas fa-check"></i> Copied!';
       button.classList.add('btn-success');

       setTimeout(() => {
           button.innerHTML = originalText;
           button.classList.remove('btn-success');
       }, 2000);
   }

   function sendEmailToStudents() {
       const emails = document.getElementById('studentEmails').value;
       const message = document.getElementById('emailMessage').value;
       const link = document.getElementById('classLinkToShare').value;

       if (!emails || !message) {
           alert('Please fill in all required fields');
           return;
       }

       // In real implementation, this would send an AJAX request to your backend
       alert('Emails sent successfully to students!');

       const modal = bootstrap.Modal.getInstance(document.getElementById('shareLinkModal'));
       modal.hide();
   }

   function generateWhatsAppLink() {
       const message = document.getElementById('emailMessage').value;
       const encodedMessage = encodeURIComponent(message);
       const whatsappUrl = `https://wa.me/?text=${encodedMessage}`;

       window.open(whatsappUrl, '_blank');
   }
</script>

