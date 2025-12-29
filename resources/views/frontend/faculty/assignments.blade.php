<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
<div class="content-body">
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-3">
               <h4 class="heading mb-0">Assignments</h4>
               <div>
                  <button class="btn btn-secondary me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#addAssignmentOffcanvas"> <i class="fas fa-plus me-1"></i> Create Assignment </button>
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
                     <!-- Program Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Programs</option>
                           <option>Bachelor</option>
                           <option>MS</option>
                           <option>DAE</option>
                           <option>Technical Skill Course</option>
                        </select>
                     </div>
                     <!-- Batch Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-users me-1"></i> Batch</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Batches</option>
                           <option>2017-2021</option>
                           <option>2018-2022</option>
                           <option>2019-2023</option>
                           <option>2020-2024</option>
                           <option>2021-2025</option>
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
                     <!-- Date Range -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-calendar-alt me-1"></i> Date Range</label>
                        <input type="text" id="AssignmentDateRange" class="form-control form-control-sm" placeholder="Select Date Range" readonly>
                     </div>
                     <!-- Status Filter -->
                     <div class="col-md-3">
                        <label class="form-label small mb-1"><i class="fas fa-tasks me-1"></i> Status</label>
                        <select class="form-select form-select-sm select2">
                           <option value="">All Status</option>
                           <option>Active</option>
                           <option>Completed</option>
                           <option>Draft</option>
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12">
            <div class="card">
               <div class="card-body px-0">
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table class="table shorting">
                        <thead>
                           <tr>
                              <th>Assignment</th>
                              <th>Course</th>
                              <th>Department</th>
                              <th>Semester</th>
                              <th>Program</th>
                              <!-- New -->
                              <th>Batch</th>
                              <!-- New -->
                              <th>Due Date</th>
                              <th>Submissions</th>
                              <th>Dowonload</th>
                              <th>Status</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>
                                 <strong>Machine Learning Project</strong><br>
                                 <small>Build a classification model using Python</small>
                              </td>
                              <td>Advanced AI & ML</td>
                              <td>Computer Science</td>
                              <td>6th</td>
                              <td>Bachelor</td>
                              <!-- New -->
                              <td>2019-2023</td>
                              <!-- New -->
                              <td>Jan 20, 2024</td>
                              <td><span class="badge bg-success">32/45</span></td>
                              <td><a href="#"  class="btn btn-secondary btn-sm  me-2">Download</a></td>
                              <td><span class="badge bg-info">Active</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <!-- actions icon -->
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">View</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editAssignmentOffcanvas">Edit</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">Show Submissions</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>Binary Tree Implementation</strong><br>
                                 <small>Implement BST with all operations</small>
                              </td>
                              <td>Data Structures</td>
                              <td>Software Engineering</td>
                              <td>4th</td>
                              <td>MS</td>
                              <!-- New -->
                              <td>2017-2021</td>
                              <!-- New -->
                              <td>Jan 18, 2024</td>
                              <td><span class="badge bg-success">38/38</span></td>
                              <td><a href="#"  class="btn btn-secondary btn-sm  me-2">Download</a></td>
                              <td><span class="badge bg-success">Completed</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <!-- actions icon -->
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">View</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#resultsModal">Results</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">Show Submissions</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>E-commerce Website</strong><br>
                                 <small>Full-stack web application</small>
                              </td>
                              <td>Web Development</td>
                              <td>Information Technology</td>
                              <td>5th</td>
                              <td>DAE</td>
                              <!-- New -->
                              <td>2020-2023</td>
                              <!-- New -->
                              <td>Jan 25, 2024</td>
                              <td><span class="badge bg-success">15/52</span></td>
                              <td><a href="#"  class="btn btn-secondary btn-sm  me-2">Download</a></td>
                              <td><span class="badge bg-info">Active</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <!-- actions icon -->
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">View</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editAssignmentOffcanvas">Edit</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#submissionsModal">Show Submissions</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>
                                 <strong>Database Design Project</strong><br>
                                 <small>Design and implement a complete database</small>
                              </td>
                              <td>Database Systems</td>
                              <td>Computer Science</td>
                              <td>7th</td>
                              <td>Technical Skill Course</td>
                              <!-- New -->
                              <td>Jan- May(2021)</td>
                              <!-- New -->
                              <td>Jan 30, 2024</td>
                              <td><span class="badge bg-secondary">0/41</span></td>
                              <td><a href="#"  class="btn btn-secondary btn-sm  me-2">Download</a></td>
                              <td><span class="badge bg-danger">Draft</span></td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <!-- actions icon -->
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                          <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#viewAssignmentModal">View</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editAssignmentOffcanvas">Edit</a>
                                       <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#publishAssignmentModal">Publish</a>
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
<?php include "../include/footer.php";?>
<?php include "../include/script.php";?>
<!-- Add Assignment Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addAssignmentOffcanvas" aria-labelledby="addAssignmentOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="addAssignmentOffcanvasLabel">Create New Assignment</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="addAssignmentForm">
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentTitle" class="form-label">Assignment Title</label>
                  <input type="text" class="form-control" id="assignmentTitle" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentCourse" class="form-label">Course</label>
                  <select class="form-select" id="assignmentCourse" required>
                     <option value="">Select Course</option>
                     <option value="ai-ml">Advanced AI & ML</option>
                     <option value="data-structures">Data Structures</option>
                     <option value="web-dev">Web Development</option>
                     <option value="database">Database Systems</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Added Assignment Type and Submission Format -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentType" class="form-label">Assignment Type</label>
                  <select class="form-select" id="assignmentType" required>
                     <option value="">Select Type</option>
                     <option value="individual">Individual Assignment</option>
                     <option value="group">Group Assignment</option>
                     <option value="project">Project Work</option>
                     <option value="lab">Lab Assignment</option>
                     <option value="research">Research Paper</option>
                     <option value="presentation">Presentation</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="submissionFormat" class="form-label">Submission Format</label>
                  <select class="form-select" id="submissionFormat" required>
                     <option value="">Select Format</option>
                     <option value="pdf">PDF Document</option>
                     <option value="doc">Word Document</option>
                     <option value="code">Source Code (ZIP)</option>
                     <option value="presentation">Presentation (PPT/PDF)</option>
                     <option value="video">Video Submission</option>
                     <option value="online">Online Submission</option>
                     <option value="multiple">Multiple Formats</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Department & Semester -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentDepartment" class="form-label">Department</label>
                  <select class="form-select" id="assignmentDepartment" required>
                     <option value="">Select Department</option>
                     <option value="cs">Computer Science</option>
                     <option value="it">Information Technology</option>
                     <option value="ece">Electronics & Communication</option>
                     <option value="mech">Mechanical Engineering</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentSemester" class="form-label">Semester</label>
                  <select class="form-select" id="assignmentSemester" required>
                     <option value="">Select Semester</option>
                     <option value="1">Semester 1</option>
                     <option value="2">Semester 2</option>
                     <option value="3">Semester 3</option>
                     <option value="4">Semester 4</option>
                     <option value="5">Semester 5</option>
                     <option value="6">Semester 6</option>
                     <option value="7">Semester 7</option>
                     <option value="8">Semester 8</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Program & Batch (New Fields) -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentProgram" class="form-label">Program</label>
                  <select class="form-select" id="assignmentProgram" required>
                     <option value="">Select Program</option>
                     <option value="bachelor">Bachelor</option>
                     <option value="ms">MS</option>
                     <option value="dae">DAE</option>
                     <option value="technical">Technical Skill Course</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentBatch" class="form-label">Batch</label>
                  <select class="form-select" id="assignmentBatch" required>
                     <option value="">Select Batch</option>
                     <option value="2017-2021">2017-2021</option>
                     <option value="2018-2022">2018-2022</option>
                     <option value="2019-2023">2019-2023</option>
                     <option value="2020-2024">2020-2024</option>
                     <option value="2021-2025">2021-2025</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentDueDate" class="form-label">Due Date</label>
                  <input type="date" class="form-control" id="assignmentDueDate" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="assignmentPoints" class="form-label">Total Points</label>
                  <input type="number" class="form-control" id="assignmentPoints" required>
               </div>
            </div>
         </div>
         <!-- Enhanced instructions section -->
         <div class="mb-3">
            <label for="assignmentInstructions" class="form-label">Teacher's Instructions</label>
            <textarea class="form-control" id="assignmentInstructions" rows="4" placeholder="Provide detailed instructions for students including:
               - Assignment objectives
               - Submission requirements
               - Grading criteria
               - Important notes and guidelines" required></textarea>
         </div>
         <!-- File Upload -->
         <div class="mb-3">
            <label for="assignmentFile" class="form-label">Upload Assignment File (optional)</label>
            <input type="file" class="form-control" id="assignmentFile" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
            <small class="text-muted">Allowed: PDF, DOC, PPT, ZIP (Max 10MB)</small>
         </div>
         <div class="mb-3">
            <label for="assignmentDescription" class="form-label">Description</label>
            <textarea class="form-control" id="assignmentDescription" rows="3" required></textarea>
         </div>
      </form>
      <div class="d-flex justify-content-end">
         <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="offcanvas">Cancel</button>
         <button type="button" class="btn btn-primary" onclick="saveAssignment()">Create Assignment</button>
      </div>
   </div>
</div>
<!-- View Assignment Modal -->
<div class="modal fade" id="viewAssignmentModal" tabindex="-1" aria-labelledby="viewAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="viewAssignmentLabel">Assignment Details</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-8">
                  <h6><strong>Assignment Title:</strong> Machine Learning Project</h6>
                  <p><strong>Course:</strong> Advanced AI & ML</p>
                  <p>
                     <strong>Department:</strong> Computer Science | 
                     <strong>Semester:</strong> 6th | 
                     <strong>Program:</strong> Bachelor | 
                     <strong>Batch:</strong> 2020-2024
                  </p>
                  <p><strong>Assignment Type:</strong> <span class="badge bg-info">Individual Assignment</span></p>
                  <p><strong>Submission Format:</strong> <span class="badge bg-secondary">Source Code (ZIP)</span></p>
                  <p><strong>Due Date:</strong> Jan 20, 2024 | <strong>Total Points:</strong> 100</p>
               </div>
               <div class="col-md-4">
                  <div class="card bg-light">
                     <div class="card-body text-center">
                        <h6>Submission Status</h6>
                        <div class="mb-2">
                           <span class="badge bg-success">32 Submitted</span>
                           <span class="badge bg-danger">13 Pending</span>
                        </div>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#submissionsModal">View All Submissions</button>
                     </div>
                  </div>
               </div>
            </div>
            <hr>
            <div class="mb-3">
               <h6><strong>Teacher's Instructions:</strong></h6>
               <div class="bg-light p-3 rounded">
                  <p>Build a classification model using Python and scikit-learn library. Your project should include:</p>
                  <ul>
                     <li>Data preprocessing and cleaning</li>
                     <li>Feature selection and engineering</li>
                     <li>Model training with at least 3 different algorithms</li>
                     <li>Performance evaluation and comparison</li>
                     <li>Detailed documentation and code comments</li>
                  </ul>
                  <p><strong>Submission Requirements:</strong></p>
                  <ul>
                     <li>Submit as ZIP file containing all source code</li>
                     <li>Include README.md with setup instructions</li>
                     <li>Provide sample dataset or data source information</li>
                     <li>Include requirements.txt for dependencies</li>
                  </ul>
               </div>
            </div>
            <div class="mb-3">
               <h6><strong>Description:</strong></h6>
               <p>Build a classification model using Python and demonstrate your understanding of machine learning concepts.</p>
            </div>
            <div class="mb-3">
               <h6><strong>Attached Files:</strong></h6>
               <div class="d-flex gap-2">
                  <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-download"></i> project_guidelines.pdf</a>
                  <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-download"></i> sample_dataset.csv</a>
                  <a href="#" class="btn btn-outline-primary btn-sm"><i class="fas fa-download"></i> evaluation_rubric.pdf</a>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-success" onclick="downloadAssignment()"><i class="fas fa-download"></i> Download Assignment Package</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<!-- Grade Assignment Modal -->
<div class="modal fade" id="gradeAssignmentModal" tabindex="-1" aria-labelledby="gradeAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="gradeAssignmentLabel">Grade Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <form>
               <div class="mb-3">
                  <label for="studentName" class="form-label">Student</label>
                  <input type="text" id="studentName" class="form-control" value="John Doe" readonly>
               </div>
               <div class="mb-3">
                  <label for="gradePoints" class="form-label">Points</label>
                  <input type="number" id="gradePoints" class="form-control" max="100">
               </div>
               <div class="mb-3">
                  <label for="gradeFeedback" class="form-label">Feedback</label>
                  <textarea id="gradeFeedback" class="form-control" rows="3"></textarea>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-success">Submit Grade</button>
         </div>
      </div>
   </div>
</div>
<!-- Results Modal -->
<div class="modal fade" id="resultsModal" tabindex="-1" aria-labelledby="resultsLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="resultsLabel">Assignment Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <table class="table table-bordered">
               <thead>
                  <tr>
                     <th>Student</th>
                     <th>Points</th>
                     <th>Feedback</th>
                  </tr>
               </thead>
               <tbody>
                  <tr>
                     <td>John Doe</td>
                     <td>95</td>
                     <td>Excellent work!</td>
                  </tr>
                  <tr>
                     <td>Jane Smith</td>
                     <td>88</td>
                     <td>Good effort, improve model tuning.</td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
<!-- Edit Assignment Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editAssignmentOffcanvas" aria-labelledby="editAssignmentLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editAssignmentLabel">Edit Assignment</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editAssignmentForm">
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentTitle" class="form-label">Assignment Title</label>
                  <input type="text" class="form-control" id="editAssignmentTitle" value="Database Design Project" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentCourse" class="form-label">Course</label>
                  <select class="form-select" id="editAssignmentCourse" required>
                     <option value="">Select Course</option>
                     <option value="ai-ml">Advanced AI & ML</option>
                     <option value="data-structures">Data Structures</option>
                     <option value="web-dev">Web Development</option>
                     <option value="database" selected>Database Systems</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Assignment Type & Submission Format -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentType" class="form-label">Assignment Type</label>
                  <select class="form-select" id="editAssignmentType" required>
                     <option value="">Select Type</option>
                     <option value="individual">Individual Assignment</option>
                     <option value="group">Group Assignment</option>
                     <option value="project" selected>Project Work</option>
                     <option value="lab">Lab Assignment</option>
                     <option value="research">Research Paper</option>
                     <option value="presentation">Presentation</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editSubmissionFormat" class="form-label">Submission Format</label>
                  <select class="form-select" id="editSubmissionFormat" required>
                     <option value="">Select Format</option>
                     <option value="pdf">PDF Document</option>
                     <option value="doc">Word Document</option>
                     <option value="code">Source Code (ZIP)</option>
                     <option value="presentation">Presentation (PPT/PDF)</option>
                     <option value="video">Video Submission</option>
                     <option value="online">Online Submission</option>
                     <option value="multiple" selected>Multiple Formats</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Department & Semester -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentDepartment" class="form-label">Department</label>
                  <select class="form-select" id="editAssignmentDepartment" required>
                     <option value="">Select Department</option>
                     <option value="cs" selected>Computer Science</option>
                     <option value="it">Information Technology</option>
                     <option value="ece">Electronics & Communication</option>
                     <option value="mech">Mechanical Engineering</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentSemester" class="form-label">Semester</label>
                  <select class="form-select" id="editAssignmentSemester" required>
                     <option value="1">Semester 1</option>
                     <option value="2">Semester 2</option>
                     <option value="3">Semester 3</option>
                     <option value="4">Semester 4</option>
                     <option value="5">Semester 5</option>
                     <option value="6">Semester 6</option>
                     <option value="7" selected>Semester 7</option>
                     <option value="8">Semester 8</option>
                  </select>
               </div>
            </div>
         </div>
         <!-- Program & Batch -->
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentProgram" class="form-label">Program</label>
                  <select class="form-select" id="editAssignmentProgram" required>
                     <option value="">Select Program</option>
                     <option value="bachelor">Bachelor</option>
                     <option value="ms" selected>MS</option>
                     <option value="dae">DAE</option>
                     <option value="technical">Technical Skill Course</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentBatch" class="form-label">Batch</label>
                  <select class="form-select" id="editAssignmentBatch" required>
                     <option value="">Select Batch</option>
                     <option value="2017-2021">2017-2021</option>
                     <option value="2018-2022">2018-2022</option>
                     <option value="2019-2023">2019-2023</option>
                     <option value="2020-2024" selected>2020-2024</option>
                     <option value="2021-2025">2021-2025</option>
                  </select>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentDueDate" class="form-label">Due Date</label>
                  <input type="date" class="form-control" id="editAssignmentDueDate" value="2024-01-30" required>
               </div>
            </div>
            <div class="col-md-6">
               <div class="mb-3">
                  <label for="editAssignmentPoints" class="form-label">Total Points</label>
                  <input type="number" class="form-control" id="editAssignmentPoints" value="100" required>
               </div>
            </div>
         </div>
         <!-- Instructions -->
         <div class="mb-3">
            <label for="editAssignmentInstructions" class="form-label">Teacher's Instructions</label>
            <textarea class="form-control" id="editAssignmentInstructions" rows="4" required>Include ERD, Normalization steps, and Queries with explanation.</textarea>
         </div>
         <!-- File Upload -->
         <div class="mb-3">
            <label for="editAssignmentFile" class="form-label">Upload Assignment File (optional)</label>
            <input type="file" class="form-control" id="editAssignmentFile" accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">
            <small class="text-muted">Allowed: PDF, DOC, PPT, ZIP (Max 10MB)</small>
         </div>
         <div class="mb-3">
            <label for="editAssignmentDescription" class="form-label">Description</label>
            <textarea class="form-control" id="editAssignmentDescription" rows="3" required>Design and implement a complete database with documentation.</textarea>
         </div>
      </form>
      <div class="d-flex justify-content-end">
         <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="offcanvas">Cancel</button>
         <button type="button" class="btn btn-warning" onclick="updateAssignment()">Save Changes</button>
      </div>
   </div>
</div>
<!-- Enhanced Submissions Modal with detailed student submission tracking -->
<!-- Submissions Modal -->
<div class="modal fade" id="submissionsModal" tabindex="-1" aria-labelledby="submissionsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="submissionsModalLabel">Assignment Submissions - Machine Learning Project</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <!-- Added submission statistics and filters -->
            <div class="row mb-3">
               <div class="col-md-3">
                  <div class="card bg-secondary text-white">
                     <div class="card-body text-center">
                        <h4 style="color: #fff;">32</h4>
                        <small>Submitted</small>
                     </div>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="card bg-danger text-white">
                     <div class="card-body text-center">
                        <h4 style="color: #fff;">13</h4>
                        <small>Not Submitted</small>
                     </div>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="card bg-primary text-white">
                     <div class="card-body text-center">
                        <h4 style="color: #fff;">8</h4>
                        <small>Graded</small>
                     </div>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="card bg-info text-white">
                     <div class="card-body text-center">
                        <h4 style="color: #fff;">24</h4>
                        <small>Pending Review</small>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Added filter tabs for submission status -->
            <ul class="nav nav-tabs mb-3" id="submissionTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button">All Students</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="submitted-tab" data-bs-toggle="tab" data-bs-target="#submitted" type="button">Submitted (32)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="not-submitted-tab" data-bs-toggle="tab" data-bs-target="#not-submitted" type="button">Not Submitted (13)</button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="graded-tab" data-bs-toggle="tab" data-bs-target="#graded" type="button">Graded (8)</button>
               </li>
            </ul>
            <div class="tab-content" id="submissionTabContent">
               <!-- All Students Tab -->
               <div class="tab-pane fade show active" id="all" role="tabpanel">
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr>
                              <th>Student Name</th>
                              <th>Roll Number</th>
                              <th>Submission Date</th>
                              <th>File</th>
                              <th>Status</th>
                              <th>Grade</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>John Doe</td>
                              <td>CS-2021-001</td>
                              <td>Jan 15, 2024 2:30 PM</td>
                              <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> ml_project.zip</a></td>
                              <td><span class="badge bg-success">Submitted</span></td>
                              <td><span class="badge bg-warning">Pending</span></td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="reviewSubmission('john-doe')"><i class="fas fa-eye me-2"></i>Review</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="gradeSubmission('john-doe')"><i class="fas fa-star me-2"></i>Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="downloadSubmission('john-doe')"><i class="fas fa-download me-2"></i>Download</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>Jane Smith</td>
                              <td>CS-2021-002</td>
                              <td>Jan 16, 2024 1:15 PM</td>
                              <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> ai_classifier.zip</a></td>
                              <td><span class="badge bg-success">Submitted</span></td>
                              <td><span class="badge bg-success">95/100</span></td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="reviewSubmission('jane-smith')"><i class="fas fa-eye me-2"></i>Review</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="viewGrade('jane-smith')"><i class="fas fa-chart-line me-2"></i>View Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="editGrade('jane-smith')"><i class="fas fa-edit me-2"></i>Edit Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="downloadSubmission('jane-smith')"><i class="fas fa-download me-2"></i>Download</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>Mark Taylor</td>
                              <td>CS-2021-003</td>
                              <td>-</td>
                              <td>-</td>
                              <td><span class="badge bg-danger">Not Submitted</span></td>
                              <td>-</td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="sendReminder('mark-taylor')"><i class="fas fa-bell me-2"></i>Send Reminder</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="allowLateSubmission('mark-taylor')"><i class="fas fa-clock me-2"></i>Allow Late Submission</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- Submitted Tab -->
               <div class="tab-pane fade" id="submitted" role="tabpanel">
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr>
                              <th>Student Name</th>
                              <th>Roll Number</th>
                              <th>Submission Date</th>
                              <th>File</th>
                              <th>Grade Status</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>John Doe</td>
                              <td>CS-2021-001</td>
                              <td>Jan 15, 2024 2:30 PM</td>
                              <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> ml_project.zip</a></td>
                              <td><span class="badge bg-warning">Pending Review</span></td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="reviewSubmission('john-doe')"><i class="fas fa-eye me-2"></i>Review</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="gradeSubmission('john-doe')"><i class="fas fa-star me-2"></i>Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="downloadSubmission('john-doe')"><i class="fas fa-download me-2"></i>Download</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>Jane Smith</td>
                              <td>CS-2021-002</td>
                              <td>Jan 16, 2024 1:15 PM</td>
                              <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> ai_classifier.zip</a></td>
                              <td><span class="badge bg-success">Graded (95/100)</span></td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="reviewSubmission('jane-smith')"><i class="fas fa-eye me-2"></i>Review</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="viewGrade('jane-smith')"><i class="fas fa-chart-line me-2"></i>View Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="downloadSubmission('jane-smith')"><i class="fas fa-download me-2"></i>Download</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- Not Submitted Tab -->
               <div class="tab-pane fade" id="not-submitted" role="tabpanel">
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr>
                              <th>Student Name</th>
                              <th>Roll Number</th>
                              <th>Days Overdue</th>
                              <th>Last Reminder</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>Mark Taylor</td>
                              <td>CS-2021-003</td>
                              <td><span class="badge bg-danger">5 days</span></td>
                              <td>Jan 22, 2024</td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="sendReminder('mark-taylor')"><i class="fas fa-bell me-2"></i>Send Reminder</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="allowLateSubmission('mark-taylor')"><i class="fas fa-clock me-2"></i>Allow Late Submission</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                           <tr>
                              <td>Sarah Wilson</td>
                              <td>CS-2021-004</td>
                              <td><span class="badge bg-danger">3 days</span></td>
                              <td>Jan 20, 2024</td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="sendReminder('sarah-wilson')"><i class="fas fa-bell me-2"></i>Send Reminder</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="allowLateSubmission('sarah-wilson')"><i class="fas fa-clock me-2"></i>Allow Late Submission</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
               <!-- Graded Tab -->
               <div class="tab-pane fade" id="graded" role="tabpanel">
                  <div class="table-responsive">
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr>
                              <th>Student Name</th>
                              <th>Roll Number</th>
                              <th>Submission Date</th>
                              <th>Grade</th>
                              <th>Feedback</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td>Jane Smith</td>
                              <td>CS-2021-002</td>
                              <td>Jan 16, 2024 1:15 PM</td>
                              <td><span class="badge bg-success">95/100</span></td>
                              <td>Excellent implementation of ML algorithms</td>
                              <td>
                                 <!-- Converted individual actions to dropdown format -->
                                 <div class="dropdown">
                                    <div class="btn-link show" data-bs-toggle="dropdown" style="cursor:pointer;" aria-expanded="true">
                                       <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                          <path d="M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <ul class="dropdown-menu">
                                       <li><a class="dropdown-item" href="#" onclick="reviewSubmission('jane-smith')"><i class="fas fa-eye me-2"></i>Review</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="editGrade('jane-smith')"><i class="fas fa-edit me-2"></i>Edit Grade</a></li>
                                       <li><a class="dropdown-item" href="#" onclick="downloadSubmission('jane-smith')"><i class="fas fa-download me-2"></i>Download</a></li>
                                       <li>
                                          <hr class="dropdown-divider">
                                       </li>
                                       <li><a class="dropdown-item" href="#" onclick="sendFeedback('jane-smith')"><i class="fas fa-comment me-2"></i>Send Feedback</a></li>
                                    </ul>
                                 </div>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <!-- Removed individual buttons and replaced with single close button since actions are now in dropdown -->
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         </div>
      </div>
   </div>
</div>
<!-- Added Review Submission Modal -->
<div class="modal fade" id="reviewSubmissionModal" tabindex="-1" aria-labelledby="reviewSubmissionLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="reviewSubmissionLabel">Review Submission - John Doe</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <div class="row">
               <div class="col-md-8">
                  <div class="card">
                     <div class="card-header">
                        <h6>Submission Details</h6>
                     </div>
                     <div class="card-body">
                        <p><strong>Student:</strong> John Doe (CS-2021-001)</p>
                        <p><strong>Submitted:</strong> Jan 15, 2024 at 2:30 PM</p>
                        <p><strong>File:</strong> <a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-download"></i> ml_project.zip</a></p>
                        <p><strong>File Size:</strong> 2.5 MB</p>
                        <hr>
                        <h6>Student Comments:</h6>
                        <div class="bg-light p-3 rounded">
                           <p>I have implemented three different classification algorithms (Random Forest, SVM, and Logistic Regression) and compared their performance on the provided dataset. The Random Forest model achieved the highest accuracy of 94.2%.</p>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="card">
                     <div class="card-header">
                        <h6>Grading Panel</h6>
                     </div>
                     <div class="card-body">
                        <form id="gradingForm">
                           <div class="mb-3">
                              <label for="gradePoints" class="form-label">Points (out of 100)</label>
                              <input type="number" class="form-control" id="gradePoints" min="0" max="100">
                           </div>
                           <div class="mb-3">
                              <label class="form-label">Grading Criteria</label>
                              <div class="row">
                                 <div class="col-6">
                                    <small>Code Quality (25pts)</small>
                                    <input type="number" class="form-control form-control-sm" max="25">
                                 </div>
                                 <div class="col-6">
                                    <small>Documentation (15pts)</small>
                                    <input type="number" class="form-control form-control-sm" max="15">
                                 </div>
                              </div>
                              <div class="row mt-2">
                                 <div class="col-6">
                                    <small>Implementation (40pts)</small>
                                    <input type="number" class="form-control form-control-sm" max="40">
                                 </div>
                                 <div class="col-6">
                                    <small>Results (20pts)</small>
                                    <input type="number" class="form-control form-control-sm" max="20">
                                 </div>
                              </div>
                           </div>
                           <div class="mb-3">
                              <label for="gradeFeedback" class="form-label">Feedback</label>
                              <textarea class="form-control" id="gradeFeedback" rows="4" placeholder="Provide detailed feedback on the submission..."></textarea>
                           </div>
                           <div class="d-grid">
                              <button type="button" class="btn btn-success" onclick="submitGrade()">Submit Grade</button>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Publish Assignment Modal -->
<div class="modal fade" id="publishAssignmentModal" tabindex="-1" aria-labelledby="publishAssignmentLabel" aria-hidden="true">
   <div class="modal-dialog modal-md">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="publishAssignmentLabel">Publish Assignment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
         </div>
         <div class="modal-body">
            <h6><strong>Assignment Title:</strong> Database Design Project</h6>
            <p><strong>Course:</strong> Database Systems</p>
            <p><strong>Status:</strong> <span class="badge bg-secondary">Draft</span></p>
            <hr>
            <p>Are you sure you want to publish this assignment? Once published, it will be visible to all students and they can start submissions.</p>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-success" onclick="publishAssignment()">
            <i class="fas fa-upload"></i> Publish Now
            </button>
         </div>
      </div>
   </div>
</div>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
   function publishAssignment() {
      // Yahan aap apni API call ya DB update kar sakte ho
      // Successfully publish hone ke baad:
      Swal.fire({
         title: 'Published!',
         text: 'The assignment has been published successfully.',
         icon: 'success',
         confirmButtonText: 'OK'
      });
   
      // Modal close karna
      var publishModal = bootstrap.Modal.getInstance(document.getElementById('publishAssignmentModal'));
      publishModal.hide();
   }
</script>
<script>
   function closeAllModals() {
       // Close all modals before opening a new one
       $('.modal').modal('hide');
       $('.offcanvas').offcanvas('hide');
   }
   
   function reviewSubmission(studentId) {
       closeAllModals();
       setTimeout(() => {
           $('#reviewSubmissionModal').modal('show');
       }, 300);
   }
   
   function gradeSubmission(studentId) {
       closeAllModals();
       setTimeout(() => {
           $('#gradeAssignmentModal').modal('show');
       }, 300);
   }
   
   $(document).ready(function() {
       // Handle dropdown actions with proper modal management
       $('[data-bs-toggle="modal"]').on('click', function(e) {
           e.preventDefault();
           closeAllModals();
           const targetModal = $(this).attr('data-bs-target');
           setTimeout(() => {
               $(targetModal).modal('show');
           }, 300);
       });
       
       $('[data-bs-toggle="offcanvas"]').on('click', function(e) {
           e.preventDefault();
           closeAllModals();
           const targetOffcanvas = $(this).attr('data-bs-target');
           setTimeout(() => {
               $(targetOffcanvas).offcanvas('show');
           }, 300);
       });
       
       // Close modal when clicking outside or on close button
       $('.modal').on('hidden.bs.modal', function () {
           $('body').removeClass('modal-open');
           $('.modal-backdrop').remove();
       });
   });
   
   function downloadAllSubmissions() {
       // Implementation for downloading all submissions as ZIP
       alert('Downloading all submissions...');
   }
   
   function exportGrades() {
       // Implementation for exporting grades to Excel
       alert('Exporting grades to Excel...');
   }
   
   function downloadAssignment() {
       // Implementation for downloading assignment package
       alert('Downloading assignment package...');
   }
   
   function sendReminder(studentId) {
       // Implementation for sending reminder to student
       alert('Reminder sent to student');
   }
   
   
   function submitGrade() {
       // Implementation for submitting grade
       alert('Grade submitted successfully');
       closeAllModals();
   }
   
   function saveAssignment() {
       // Implementation for saving assignment
       alert('Assignment created successfully');
       closeAllModals();
   }
   
   function reviewAllSubmissions() {
       alert('Opening review interface for all submissions...');
   }
   
   
   
   function publishResults() {
       alert('Publishing results to all students...');
   }
   
   function downloadSubmission(studentId) {
       alert('Downloading submission for student: ' + studentId);
   }
   
   function allowLateSubmission(studentId) {
       alert('Allowing late submission for student: ' + studentId);
   }
   
   function sendFeedback(studentId) {
       alert('Opening feedback form for student: ' + studentId);
   }
</script>
<script>
   flatpickr("#AssignmentDateRange", {
       mode: "range",
       dateFormat: "Y-m-d",
       allowInput: true
   });
</script>
<script type="text/javascript">
   $('.select2').select2({
    dropdownParent: $('#filterCard'),
    dropdownAutoWidth: true,
    width: '100',
    dropdownPosition: 'below' // agar aapke pass latest select2 hai
});

</script>