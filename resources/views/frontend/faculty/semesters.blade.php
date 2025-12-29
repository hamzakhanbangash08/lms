<?php include "../include/head.php";?>
<?php include "../include/header.php";?>
<?php include "../include/teacher-sidebar.php";?>
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
               <h4 class="heading mb-0">Semesters</h4>
            </div>
            <div class="d-flex align-items-center">
               <button class="btn btn-primary btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#addSemesters-offcanvas" aria-controls="addSemesters-offcanvas">
               <i class="fas fa-plus me-1"></i> Add Semester
               </button>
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
                              <th>Semester</th>
                              <th>Department</th>
                              <th>Total Courses</th>
                              <th>Cd Hours</th>
                              <!-- <th>Start Year</th> -->
                              <th>Links</th>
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
                              <td>1</td>
                              <td>Computer Science</td>
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <!-- <div class="avatar avatar-md rounded bg-light d-flex align-items-center justify-content-center me-3">
                                          <img src="../assets/images/logo/python.png" alt="">
                                          </div> -->
                                       <div>
                                          <h6>5 </h6>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>18</td>
                              <!-- <td>06 Feb 2023</td> -->
                              <td>
                                 <a href="class1.php" class="badge badge-primary  border-0">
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
                                       <!-- <a class="dropdown-item" href="profile-detail.php">View</a> -->
                                       <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas" data-bs-target="#editSemester-offcanvas" aria-controls="editSemesters-offcanvas">Edit</a>
                                       <a class="dropdown-item" href="javascript:void(0);"> Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <!-- Software Engineering Department -->
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox3">
                                    <label class="form-check-label" for="customCheckBox3"></label>
                                 </div>
                              </td>
                              <td>2</td>
                              <td>Software Engineering</td>
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div>
                                          <h6>4</h6>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>22</td>
                              <td>
                                 <a href="class2.php" class="badge badge-primary border-0">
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
                                       <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas" data-bs-target="#editSemester-offcanvas" aria-controls="editSemesters-offcanvas">Edit</a>
                                       <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                 </div>
                              </td>
                           </tr>
                           <!-- Information Technology Department -->
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox4">
                                    <label class="form-check-label" for="customCheckBox4"></label>
                                 </div>
                              </td>
                              <td>3</td>
                              <td>Information Technology</td>
                              <td>
                                 <div class="products">
                                    <div class="d-flex align-items-center justify-content-center me-3">
                                       <div>
                                          <h6>6</h6>
                                       </div>
                                    </div>
                                 </div>
                              </td>
                              <td>20</td>
                              <td>
                                 <a href="class3.php" class="badge badge-primary border-0">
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
                                       <a class="dropdown-item" href="javascript:void(0);" type="button" data-bs-toggle="offcanvas" data-bs-target="#editSemester-offcanvas" aria-controls="editSemesters-offcanvas">Edit</a>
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
<!-- ... existing code ... -->
<!-- Updated edit offcanvas to match add offcanvas structure with dynamic course management -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editSemester-offcanvas" aria-labelledby="editSemesterLabel">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editSemesterLabel">Edit Semester</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editSemesterForm">
            <div class="row">
               <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="editSemester">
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
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="editDepartment">
                     <option value="">Please select</option>
                     <option>Computer Science</option>
                     <option>Software Engineering</option>
                     <option>Urdu</option>
                     <option>English</option>
                     <option>Math</option>
                     <option>BBA</option>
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
                        <div class="col-xl-6 mb-3">
                           <label class="form-label">Instructors <span class="text-danger">*</span></label>
                           <select multiple class="default-select form-control" id="editInstructors1">
                              <option value="">Please select</option>
                              <option>Instructors1</option>
                              <option>Instructors2</option>
                              <option>Instructors3</option>
                              <option>Instructors4</option>
                              <option>Instructors5</option>
                           </select>
                        </div>
                        <!-- Course Name -->
                        <div class="col-xl-6 mb-3">
                           <label for="editCourseName1" class="form-label">Course Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" id="editCourseName1" placeholder="Enter course name">
                        </div>
                        <!-- Credit Hours -->
                        <div class="col-xl-6 mb-3">
                           <label for="editCreditHours1" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                           <input type="number" class="form-control" id="editCreditHours1" placeholder="e.g. 18">
                        </div>
                        <!-- Course Code -->
                        <div class="col-xl-6 mb-3">
                           <label for="editCourseCode1" class="form-label">Course Code</label>
                           <input type="text" class="form-control" id="editCourseCode1" placeholder="e.g. INV-3456">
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
         <form id="addSemesterForm">
            <div class="row">
               <!-- Semester -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Semester <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="addSemester">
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
               <!-- Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department <span class="text-danger">*</span></label>
                  <select class="default-select form-control" id="addDepartment">
                     <option value="">Please select</option>
                     <option>Computer Science</option>
                     <option>Software Engineering</option>
                     <option>Urdu</option>
                     <option>English</option>
                     <option>Math</option>
                     <option>BBA</option>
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
                        <div class="col-xl-6 mb-3">
                           <label class="form-label">Instructors <span class="text-danger">*</span></label>
                           <select multiple class="default-select form-control" id="instructors1">
                              <option value="">Please select</option>
                              <option>Instructors1</option>
                              <option>Instructors2</option>
                              <option>Instructors3</option>
                              <option>Instructors4</option>
                              <option>Instructors5</option>
                           </select>
                        </div>
                        <!-- Course Name -->
                        <div class="col-xl-6 mb-3">
                           <label for="courseName1" class="form-label">Course Name <span class="text-danger">*</span></label>
                           <input type="text" class="form-control" id="courseName1" placeholder="Enter course name">
                        </div>
                        <!-- Credit Hours -->
                        <div class="col-xl-6 mb-3">
                           <label for="creditHours1" class="form-label">Credit Hours <span class="text-danger">*</span></label>
                           <input type="number" class="form-control" id="creditHours1" placeholder="e.g. 18">
                        </div>
                        <!-- Course Code -->
                        <div class="col-xl-6 mb-3">
                           <label for="courseCode1" class="form-label">Course Code</label>
                           <input type="text" class="form-control" id="courseCode1" placeholder="e.g. INV-3456">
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
<?php include "../include/footer.php";?>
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
   let editCourseCounter = 1; // starting number for edit form
   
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
   
       // Update all input/select IDs to be unique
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
   
       // Clone the first .subject-row
       const clone = template.cloneNode(true);
   
       // Update its ID
       clone.id = `semester-row-${courseCounter}`;
   
       // Update title text
       const title = clone.querySelector('h6');
       if (title) {
           title.textContent = `Course ${courseCounter}`;
       }
   
       // Update the remove button onclick to match new ID
       const removeBtn = clone.querySelector('a[role="button"]');
       if (removeBtn) {
           removeBtn.setAttribute('onclick', `removeSubjectRow(${courseCounter})`);
       }
   
       // Update all input/select IDs to be unique
       clone.querySelectorAll('input, select').forEach(element => {
           const currentId = element.id;
           if (currentId) {
               const newId = currentId.replace(/\d+$/, courseCounter);
               element.id = newId;
               
               // Update corresponding label's for attribute
               const label = clone.querySelector(`label[for="${currentId}"]`);
               if (label) {
                   label.setAttribute('for', newId);
               }
           }
       });
   
       // Clear all input/select values
       clone.querySelectorAll('input').forEach(input => input.value = '');
       clone.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
   
       // Insert before the "Add Course" button section
       document.getElementById('coursesContainer').appendChild(clone);
   }
</script>
<?php include "../include/script.php";?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>