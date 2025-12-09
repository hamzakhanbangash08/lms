@extends('frontend.layouts.main_master')
@section('content')
<style>
   .notification-item:hover {
   background-color: #f8f9fa;
   }
   .badge {
   font-size: 0.75rem;
   padding: 0.25rem 0.5rem;
   }
   /* Added custom file upload styling to match image */
   .file-upload-wrapper {
   position: relative;
   }
   .file-input {
   position: absolute;
   opacity: 0;
   width: 100%;
   height: 100%;
   cursor: pointer;
   }
   .file-upload-display {
   display: flex;
   align-items: center;
   padding: 0.375rem 0.75rem;
   border: 1px solid #ced4da;
   border-radius: 0.375rem;
   background-color: #fff;
   min-height: 50px;
   margin-top: -34px;
   }
   .file-choose-btn {
   background-color: #6c757d;
   border-color: #6c757d;
   color: white;
   font-size: 0.875rem;
   padding: 0.25rem 0.75rem;
   margin-right: 0.75rem;
   pointer-events: none;
   }
   .file-name {
   font-size: 0.875rem;
   }
   /* Updated text-danger color for supported formats */
   .text-danger {
   color: #dc3545 !important;
   }
   .form-control:focus {
   border-color: #80bdff;
   box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
   }
</style>
<div class="content-body">
   <div class="container-fluid">
      <!-- Header Section with Announcement Button -->
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <h4 class="heading mb-0">Announcements</h4>
               <div  class="d-flex gap-3">
                  <div>
                   <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#announcementModal">
                        <i class="fas fa-bullhorn me-2"></i>Add Announcement
                    </button>
                 </div>
                  <div>
                     <button class="btn btn-secondary me-2" id="toggleFilters">
                     <i class="fas fa-filter me-1"></i> Filters
                     </button>
                  </div>
               </div>
            </div>
            <!-- Filter Card (hidden by default) -->
            <div class="card mb-3" id="filterCard" style="display:none;">
               <div class="card-body">
                  <div class="row g-3">
                     <!-- Department Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Departments</option>
                           <option>Computer Science</option>
                           <option>Software Engineering</option>
                           <option>Information Technology</option>
                        </select>
                     </div>
                     <!-- program-->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> program</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All program</option>
                           <option>BS</option>
                           <option>MS</option>
                           <option>PHD</option>
                        </select>
                     </div>
                     <!-- batch-->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Batch</option>
                           <option>2021–2025</option>
                           <option>2024–2026</option>
                           <option>	2023–2027</option>
                        </select>
                     </div>
                     <!-- Semester Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Semester</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Semesters</option>
                           <option>1st Semester</option>
                           <option>2nd Semester</option>
                           <option>3rd Semester</option>
                           <option>4th Semester</option>
                           <option>5th Semester</option>
                           <option>6th Semester</option>
                           <option>7th Semester</option>
                           <option>8th Semester</option>
                        </select>
                     </div>
                     <!-- Type Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1">
                        <i class="fas fa-list me-1"></i> Type
                        </label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Types</option>
                           <option>Urgent</option>
                           <option>Events</option>
                           <option>Info</option>
                           <option>General</option>
                        </select>
                     </div>
                     <!-- Date Range -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Date Range</label>
                        <input type="text" id="facultyannouncementDatePicker" class="form-control form-control-sm" placeholder="Select Date Range" readonly>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Notifications Listing -->
      <div class="row">
         <div class="col-md-12">
            <div class="card profile-card card-bx">
               <div class="card-body p-0">
                  <!-- Notification Item 1 -->
                  <div class="notification-item border-bottom p-3">
                     <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                           <div class="d-flex align-items-center mb-2">
                              <span class="badge bg-danger me-2">Urgent</span>
                              <h6 class="mb-0">Final Exam Schedule Released</h6>
                           </div>
                           <p class="text-muted mb-2">Final examinations for Fall 2024 semester will commence from December 15, 2024. Students are advised to check their exam schedule on the portal.</p>
                           <div class="d-flex align-items-center text-muted">
                              <small><i class="fas fa-users me-1"></i>Sent to: All Students</small>
                              <small class="ms-3"><i class="fas fa-clock me-1"></i>2 hours ago</small>
                           </div>
                        </div>
                        <div class="dropdown">
                           <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                           <i class="fas fa-ellipsis-v"></i>
                           </button>
                           <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">View</a></li>
                              <li><a class="dropdown-item text-danger" href="#">Download</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <!-- Notification Item 2 -->
                  <div class="notification-item border-bottom p-3">
                     <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                           <div class="d-flex align-items-center mb-2">
                              <span class="badge bg-warning me-2">Important</span>
                              <h6 class="mb-0">Fee Payment Deadline Extended</h6>
                           </div>
                           <p class="text-muted mb-2">Due to technical issues, the fee payment deadline has been extended to November 30, 2024. Late fee charges will not apply until December 5, 2024.</p>
                           <div class="d-flex align-items-center text-muted">
                              <small><i class="fas fa-users me-1"></i>Sent to: All Students</small>
                              <small class="ms-3"><i class="fas fa-clock me-1"></i>1 day ago</small>
                           </div>
                        </div>
                        <div class="dropdown">
                           <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                           <i class="fas fa-ellipsis-v"></i>
                           </button>
                           <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">View</a></li>
                              <li><a class="dropdown-item text-danger" href="#">Download</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <!-- Notification Item 3 -->
                  <div class="notification-item border-bottom p-3">
                     <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                           <div class="d-flex align-items-center mb-2">
                              <span class="badge bg-info me-2">Info</span>
                              <h6 class="mb-0">Spring 2025 Course Registration</h6>
                           </div>
                           <p class="text-muted mb-2">Course registration for Spring 2025 semester will begin on December 1, 2024. Students must clear all dues before registration.</p>
                           <div class="d-flex align-items-center text-muted">
                              <small><i class="fas fa-users me-1"></i>Sent to: All Students</small>
                              <small class="ms-3"><i class="fas fa-clock me-1"></i>2 days ago</small>
                           </div>
                        </div>
                        <div class="dropdown">
                           <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                           <i class="fas fa-ellipsis-v"></i>
                           </button>
                           <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">View</a></li>
                              <li><a class="dropdown-item text-danger" href="#">Download</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <!-- Notification Item 4 -->
                  <div class="notification-item border-bottom p-3">
                     <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                           <div class="d-flex align-items-center mb-2">
                              <span class="badge bg-success me-2">General</span>
                              <h6 class="mb-0">Library Hours Extended</h6>
                           </div>
                           <p class="text-muted mb-2">University library will remain open until 10:00 PM during exam period. Additional study spaces have been arranged in the main hall.</p>
                           <div class="d-flex align-items-center text-muted">
                              <small><i class="fas fa-users me-1"></i>Sent to: All Users</small>
                              <small class="ms-3"><i class="fas fa-clock me-1"></i>3 days ago</small>
                           </div>
                        </div>
                        <div class="dropdown">
                           <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                           <i class="fas fa-ellipsis-v"></i>
                           </button>
                           <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">View</a></li>
                              <li><a class="dropdown-item text-danger" href="#">Download</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
                  <!-- Notification Item 5 -->
                  <div class="notification-item p-3">
                     <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                           <div class="d-flex align-items-center mb-2">
                              <span class="badge bg-primary me-2">Event</span>
                              <h6 class="mb-0">Annual Sports Day 2024</h6>
                           </div>
                           <p class="text-muted mb-2">Annual Sports Day will be held on December 10, 2024. Registration for various sports activities is now open. Contact sports department for details.</p>
                           <div class="d-flex align-items-center text-muted">
                              <small><i class="fas fa-users me-1"></i>Sent to: All Users</small>
                              <small class="ms-3"><i class="fas fa-clock me-1"></i>1 week ago</small>
                           </div>
                        </div>
                        <div class="dropdown">
                           <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown">
                           <i class="fas fa-ellipsis-v"></i>
                           </button>
                           <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="#">View</a></li>
                              <li><a class="dropdown-item text-danger" href="#">Download</a></li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Send Announcement Modal -->
<div class="modal fade" id="announcementModal" tabindex="-1" aria-labelledby="announcementModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="announcementModalLabel">
               <i class="fas fa-bullhorn me-2"></i>Send New Announcement
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <form class="profile-form">
            <div class="modal-body">
               <div class="row">
                  <!-- Row 1: Announcement Title + Priority Level -->
                  <div class="col-sm-6 m-b30">
                     <label class="form-label">Announcement Title <span class="text-danger">*</span></label>
                     <input type="text" class="form-control" placeholder="Enter announcement title" required>
                  </div>
                  <div class="col-sm-6 m-b30">
                     <label class="form-label">Priority Level <span class="text-danger">*</span></label>
                     <select class="default-select form-control custum-padding-drpwon" required>
                        <option value="">Select Priority</option>
                        <option value="urgent">Urgent</option>
                        <option value="important">Important</option>
                        <option value="info">Info</option>
                        <option value="general">General</option>
                        <option value="event">Event</option>
                     </select>
                  </div>
                  <!-- Row 2: Send To -->
                  <div class="col-sm-12 m-b30 mt-4">
                     <label class="form-label">Send To</label>
                     <select class="default-select form-control custum-padding-drpwon" required>
                        <option value="">Select Recipients</option>
                        <option value="all">All Users</option>
                        <option value="students">Students Only</option>
                        <option value="teachers">Teachers Only</option>
                        <option value="course-coordinator">Course Coordinator</option>
                        <option value="admin">Admin Only</option>
                     </select>
                  </div>
                  <!-- Row 3: Message (full width) -->
                  <div class="col-sm-12 m-b30  mt-4">
                     <label class="form-label">Message <span class="text-danger">*</span></label>
                     <textarea class="form-control" rows="5" placeholder="Enter the announcement message..." required></textarea>
                  </div>
                  <!-- Row 4: Attach Document (full width) -->
                  <div class="col-sm-12 m-b30  mt-4">
                     <label class="form-label">Attach Document (Optional)</label>
                     <div class="file-upload-wrapper">
                        <input type="file" class="form-control" id="lectureMaterials" multiple="" accept=".pdf,.ppt,.pptx,.doc,.docx">
                     </div>
                     <small class="text-danger mt-1">Supported formats: PDF, DOCX, JPG, PNG (Max: 10MB)</small>
                  </div>
                  <!-- Row 5: Effective Date + Reference Number -->
                  <div class="col-sm-6 m-b30">
                     <label class="form-label">Effective Date</label>
                     <input type="date" class="form-control" id="effectiveDate" placeholder="mm/dd/yyyy">
                  </div>
                  <div class="col-sm-6 m-b30">
                     <label class="form-label">Reference Number</label>
                     <input type="text" class="form-control" placeholder="e.g., EDU/2024/001" id="referenceNumber">
                  </div>
               </div>
            </div>
            <!-- Updated footer buttons to match image styling -->
            <div class="modal-footer">
               <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
               <button type="submit" class="btn btn-danger">
               <i class="fas fa-paper-plane me-2"></i>Send Announcement
               </button>
            </div>
         </form>
      </div>
   </div>
</div>

<script>
   document.addEventListener('DOMContentLoaded', function() {
       const fileInput = document.getElementById('documentUpload');
       const fileName = document.querySelector('.file-name');

       if (fileInput && fileName) {
           fileInput.addEventListener('change', function() {
               if (this.files && this.files.length > 0) {
                   fileName.textContent = this.files[0].name;
                   fileName.classList.remove('text-muted');
                   fileName.classList.add('text-dark');
               } else {
                   fileName.textContent = 'No file chosen';
                   fileName.classList.remove('text-dark');
                   fileName.classList.add('text-muted');
               }
           });
       }
   });
</script>
@endsection
<script>
   document.addEventListener("DOMContentLoaded", function() {
     flatpickr("#facultyannouncementDatePicker", {
       dateFormat: "Y-m-d"
     });
   });
</script>
