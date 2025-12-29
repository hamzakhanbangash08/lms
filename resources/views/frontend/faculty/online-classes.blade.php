<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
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
                  <!-- Department Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        <option>Computer Science</option>
                        <option>Software Engineering</option>
                        <option>Information Technology</option>
                     </select>
                  </div>
                  <!-- Program Filter -->
<div class="col-md-3">
   <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
   <select class="form-select form-select-sm select2" id="filterProgram">
      <option value="">All Programs</option>
      <option>BS</option>
      <option>MS</option>
      <option>PhD</option>
   </select>
</div>

<!-- Batch Filter -->
<div class="col-md-3">
   <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
   <select class="form-select form-select-sm select2" id="filterBatch">
      <option value="">All Batches</option>
      <option>2020</option>
      <option>2021</option>
      <option>2022</option>
      <option>2023</option>
   </select>
</div>

                  <!-- Semester Filter -->
                  <div class="col-md-3">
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
                  <!-- Course Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-book me-1"></i> Course</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Courses</option>
                        <option>Web Development</option>
                        <option>Database Systems</option>
                        <option>AI & ML</option>
                        <option>Cyber Security</option>
                     </select>
                  </div>
                  <!-- Status Filter -->
                  <div class="col-md-3">
                     <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Status</option>
                        <option>Active</option>
                        <option>In active</option>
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
                           <th>Courses</th>
                           <th>Batch</th>
                           <th>Program</th>
                           <th>Departments</th>
                           <th>Semesters</th>
                           
                           <!-- Added Description column -->
                           <th>Description</th>
                           <th>Date (Day)</th>
                           <th>Time</th>
                           <th>Type</th>
                           <th>Status</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <td>
                              <div class="form-check custom-checkbox">
                                 <input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
                                 <label class="form-check-label" for="customCheckBox2"></label>
                              </div>
                           </td>
                           <td>
                              <div class="products">
                                 <div class="d-flex align-items-center justify-content-center me-3">
                                    <div>
                                       <h6>Programming Fundamentals</h6>
                                       <span class="text-primary">INV-3456</span>
                                    </div>
                                 </div>
                              </div>
                           </td>
                           <td>2017-2021</td>
                           <td>Bachelor</td>
                           <td>Computer Science</td>
                           <td>1</td>
                           
                           <!-- Added description cell -->
                           <td>
                              <span class="text-muted">Introduction to basic programming concepts and problem-solving techniques</span>
                           </td>
                           <td>Monday, Aug 19 2025</td>
                           <!-- Day + Date -->
                           <td>10:00 AM</td>
                           <!-- Time -->
                           <td>Zoom</td>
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
                                    <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas" data-bs-target="#editOnlineClass-offcanvas" aria-controls="editOnlineClass-offcanvas">Edit</a>
                                    <!-- Added share link option -->
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="shareClassLink(this)">Share Link</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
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
<div class="offcanvas offcanvas-end" tabindex="-1" id="addOnlineClass-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Online Class</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form>
            <div class="row">
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="department">
                     <option value="">Please select</option>
                     <option>Computer Science</option>
                     <option>Software Engineering</option>
                     <option>Urdu</option>
                     <option>English</option>
                     <option>Math</option>
                     <option>BBA</option>
                  </select>
               </div>
               <!-- Program -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="program">
                     <option value="">Please select</option>
                     <option>Bachelor</option>
                     <option>Master</option>
                     <option>DAE</option>
                     <option>Technical/SkillCourse</option>
                  </select>
               </div>
               <!-- Batch -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Batch <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="batch">
                     <option value="">Please select</option>
                     <option>2021</option>
                     <option>2022</option>
                     <option>2023</option>
                     <option>2024</option>
                  </select>
               </div>
               <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="semester">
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
               <!-- Course Name -->
              <div class="col-xl-6 mb-3">
                 <label for="courseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                 <select class="default-select form-control" id="courseName" required>
                   <option value="">Select course name</option>
                   <option value="diabetes-management">Diabetes Management</option>
                   <option value="nutrition-care">Nutrition & Care</option>
                   <option value="mental-health">Mental Health Awareness</option>
                   <option value="elderly-care">Elderly Care Training</option>
                   <option value="first-aid">Basic First Aid</option>
                 </select>
               </div>

               <!-- Course Code -->
               <div class="col-xl-6 mb-3">
                  <label for="courseCode" class="form-label">Course Code</label>
                  <input type="text" class="form-control" id="courseCode" placeholder="e.g. INV-3456">
               </div>
               <!-- Added Description field -->
               <div class="col-xl-12 mb-3">
                  <label for="description" class="form-label">Description</label>
                  <textarea class="form-control" id="description" rows="3" placeholder="Enter class description..."></textarea>
               </div>
               <!-- Day & Date -->
               <div class="col-xl-6 mb-3">
                  <label for="classDate" class="form-label">Day & Date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="classDate">
               </div>
               <!-- Time -->
               <div class="col-xl-6 mb-3">
                  <label for="classTime" class="form-label">Time <span class="text-danger">*</span></label>
                  <input type="time" class="form-control" id="classTime">
               </div>
               <!-- Meeting Type -->
               <div class="col-xl-6 mb-3">
                  <label for="classLink" class="form-label">Meeting Type</label>
                  <select class="default-select form-control" id="classLink">
                     <option value="">Please select</option>
                     <option>Zoom</option>
                     <option>Google Meet</option>
                     <option>MS Teams</option>
                     <option>Other</option>
                  </select>
               </div>
               <!-- Added Meeting Link field -->
               <div class="col-xl-6 mb-3">
                  <label for="meetingLink" class="form-label">Meeting Link</label>
                  <input type="url" class="form-control" id="meetingLink" placeholder="https://zoom.us/j/123456789">
               </div>
               <!-- Status -->
               <div class="col-xl-12 mb-3">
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
      <form id="editOnlineClassForm">
         <div class="row">
            <!-- Department -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Department <span class="text-danger">*</span></label>
               <select class="form-control" id="editDepartment">
                  <option>Computer Science</option>
                  <option>Software Engineering</option>
                  <option>Urdu</option>
                  <option>English</option>
                  <option>Math</option>
                  <option>BBA</option>
               </select>
            </div>
            <!-- Semester -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Semester <span class="text-danger">*</span></label>
               <select class="form-control" id="editSemester">
                  <option value="1">1st Semester</option>
                  <option value="2">2nd Semester</option>
                  <option value="3">3rd Semester</option>
                  <option value="4">4th Semester</option>
                  <option value="5">5th Semester</option>
                  <option value="6">6th Semester</option>
                  <option value="7">7th Semester</option>
                  <option value="8">8th Semester</option>
               </select>
            </div>
            <!-- Program -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Program <span class="text-danger">*</span></label>
               <select class="form-control" id="editProgram">
                     <option>Bachelor</option>
                     <option>Master</option>
                     <option>DAE</option>
                     <option>Technical/SkillCourse</option>
               </select>
            </div>
            <!-- Batch -->
            <div class="col-xl-6 mb-3">
               <label class="form-label">Batch <span class="text-danger">*</span></label>
               <select class="form-control" id="editBatch">
                  <option>2021</option>
                  <option>2022</option>
                  <option>2023</option>
                  <option>2024</option>
               </select>
            </div>
            <!-- Course Name -->
             <div class="col-xl-6 mb-3">
                 <label for="courseName" class="form-label">Course Name <span class="text-danger">*</span></label>
                 <select class="default-select form-control" id="courseName" required>
                   <option value="diabetes-management">Diabetes Management</option>
                   <option value="nutrition-care">Nutrition & Care</option>
                   <option value="mental-health">Mental Health Awareness</option>
                   <option value="elderly-care">Elderly Care Training</option>
                   <option value="first-aid">Basic First Aid</option>
                 </select>
               </div>
            <!-- Course Code -->
            <div class="col-xl-6 mb-3">
               <label for="editCourseCode" class="form-label">Course Code</label>
               <input type="text" class="form-control" id="editCourseCode">
            </div>
            <!-- Added Description field to edit form -->
            <div class="col-xl-12 mb-3">
               <label for="editDescription" class="form-label">Description</label>
               <textarea class="form-control" id="editDescription" rows="3" placeholder="Enter class description..."></textarea>
            </div>
            <!-- Day & Date -->
            <div class="col-xl-6 mb-3">
               <label for="editClassDate" class="form-label">Day & Date <span class="text-danger">*</span></label>
               <input type="date" class="form-control" id="editClassDate">
            </div>
            <!-- Time -->
            <div class="col-xl-6 mb-3">
               <label for="editClassTime" class="form-label">Time <span class="text-danger">*</span></label>
               <input type="time" class="form-control" id="editClassTime">
            </div>
            <!-- Meeting Type -->
            <div class="col-xl-6 mb-3">
               <label for="editLink" class="form-label">Meeting Type</label>
               <select class="form-control" id="editLink">
                  <option value="1">Zoom</option>
                  <option value="2">Google Meet</option>
                  <option value="2">MS Teams</option>
                  <option value="2">Other</option>
               </select>
            </div>
            <!-- Added Meeting Link field to edit form -->
            <div class="col-xl-6 mb-3">
               <label for="editMeetingLink" class="form-label">Meeting Link</label>
               <input type="url" class="form-control" id="editMeetingLink" placeholder="https://zoom.us/j/123456789">
            </div>
            <!-- Status -->
            <div class="col-xl-12 mb-3">
               <label class="form-label">Status</label>
               <select class="form-control" id="editStatus">
                  <option>Active</option>
                  <option>Pending</option>
                  <option>Inactive</option>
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
<?php include "../include/footer.php";?>
<script>
   // Filter functionality
   document.getElementById('filterDepartment').addEventListener('change', filterTable);
   document.getElementById('filterSemester').addEventListener('change', filterTable);
   document.getElementById('filterStatus').addEventListener('change', filterTable);
   
   function filterTable() {
       const departmentFilter = document.getElementById('filterDepartment').value.toLowerCase();
       const semesterFilter = document.getElementById('filterSemester').value;
       const statusFilter = document.getElementById('filterStatus').value.toLowerCase();
       
       const rows = document.querySelectorAll('#user-tbl tbody tr');
       
       rows.forEach(row => {
           const department = row.cells[1].textContent.toLowerCase();
           const semester = row.cells[2].textContent;
           const status = row.querySelector('.badge').textContent.toLowerCase();
           
           const showRow = 
               (departmentFilter === '' || department.includes(departmentFilter)) &&
               (semesterFilter === '' || semester === semesterFilter) &&
               (statusFilter === '' || status.includes(statusFilter));
           
           row.style.display = showRow ? '' : 'none';
       });
   }
   
   // Share class link functionality
   function shareClassLink(element) {
       const row = element.closest('tr');
       const courseName = row.querySelector('.products h6').textContent;
       const courseCode = row.querySelector('.products span').textContent;
       const date = row.cells[5].textContent; // Adjusted for new column
       const time = row.cells[6].textContent; // Adjusted for new column
       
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
   
   // Existing edit functionality (updated for new column positions)
   document.querySelectorAll('.dropdown-item[data-bs-target="#editOnlineClass-offcanvas"]').forEach(btn => {
       btn.addEventListener('click', function () {
           let row = this.closest('tr');
   
           // Department
           document.getElementById('editDepartment').value = row.cells[1].innerText.trim();
   
           // Semester
           let semesterNumber = row.cells[2].innerText.trim();
           document.getElementById('editSemester').value = semesterNumber;
   
           // Course Name & Code
           document.getElementById('editCourseName').value = row.querySelector('.products h6').innerText.trim();
           document.getElementById('editCourseCode').value = row.querySelector('.products span').innerText.trim();
           
           // Description (new field)
           document.getElementById('editDescription').value = row.cells[4].innerText.trim();
   
           // Meeting Type (adjusted column index)
           let linkText = row.cells[7].innerText.trim();
           let linkSelect = document.getElementById('editLink');
           for (let option of linkSelect.options) {
               if (option.text.trim().toLowerCase() === linkText.toLowerCase()) {
                   linkSelect.value = option.value;
                   break;
               }
           }
   
           // Status (adjusted column index)
           let statusText = row.querySelector('.badge').innerText.trim();
           document.getElementById('editStatus').value = statusText;
       });
   });
</script>
<?php include "../include/script.php";?>