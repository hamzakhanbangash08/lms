<?php include "../include/head.php";?>
<?php include '../include/header.php'; ?>
<?php include '../include/teacher-sidebar.php'; ?>
    <div class="content-body">
        <div class="container-fluid">
             <div>
               <h4 class="heading mb-4">Absentee Notifications</h4>
            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive active-projects user-tbl  dt-filter">
                        <table id="staff-attendance" class="table shorting">
                           <div class="row">
                                <div class="col-md-5">
                                    <div class="p-3">
                                        <label for="selectDate" class="form-label">Select Date:</label>
                                        <input type="date" class="form-control" id="selectDate" name="selectDate">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="p-3">
                                        <label class="form-label">Status:</label>
                                    <select class="form-control" aria-label="Default select example">
                                    <option selected>All (Student & Staff)</option>
                                    <option>Only Staff</option>
                                    <option>Only Student</option>
                                    </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                  <div class="p-3 h-100 d-flex align-items-end">
                                        <button class="btn btn-primary w-100">Notify All</button>
                                    </div>
                                </div>
                           </div>
                           
                           <h5 class="p-3">Absent Students</h5>
                           <hr>
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check custom-checkbox ms-0">
                                            <input type="checkbox" class="form-check-input" id="checkAll" required="">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Student Name</th>
                                    <th>Department</th>
                                    <th>Semester</th>
                                    <th>Contact</th>
                                    <th>Action</th>
                                    <!-- <th>Attendance Rate</th>
                                    <th class="d-flex justify-content-center border-0">Action</th> -->
                                    
                                </tr>
                            </thead>
                            <tbody>
                              
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                       <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/profile/friends/f4.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="student-profile.php" class="text-decoration-none">
                                                <p class="mb-0">Ali Raza</p>
                                             </a>
                                             <small class="text-muted">Student ID: BBSU-CS-101</small><br>
                                             <small class="text-primary">ali.raza@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>6th</td>
                                    <td>+92-300-1234567</td>
                                    <!-- <td>0300-1234567</td> -->
                                    <td>
                                        <button class="btn btn-primary ">
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                   <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/user1.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="student-profile.php" class="text-decoration-none">
                                                <p class="mb-0">Sara Khan</p>
                                             </a>
                                             <small class="text-muted">Student ID: BBSU-EE-102</small><br>
                                             <small class="text-primary">sara.khan@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Electrical Engineering</td>
                                    <td>7th</td>
                                    <td>+92-301-2345678</td>
                                    <td>
                                        <button class="btn btn-primary " >
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                    <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/profile/friends/f4.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="student-profile.php" class="text-decoration-none">
                                                <p class="mb-0">Hassan Ali</p>
                                             </a>
                                             <small class="text-muted">Student ID: BBSU-ME-103</small><br>
                                             <small class="text-primary">hassan.ali@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Mechanical Engineering</td>
                                    <td>8th</td>
                                    <td>+92-302-3456789</td>
                                    
                                    <td>
                                        <button class="btn btn-primary ">
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                             
                                

                            </tbody>
                            
                        </table>
                        <!-- secound table -->
                         <table id="staff-attendance" class="table shorting">
                           
                           
                           <h5 class="p-3">Absent Staff</h5>
                           <hr>
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check custom-checkbox ms-0">
                                            <input type="checkbox" class="form-check-input" id="checkAll" required="">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Faculty Name</th>
                                    <th>Department</th>
                                    <th>Position</th>
                                    <th>Contact</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                       <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Dr. Muhammad Ahmed Khan</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-CS-001</small><br>
                                             <small class="text-primary">ahmed.khan@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>Professor</td>
                                    <td>0300-1112233</td>
                                    <td>
                                        <button class="btn btn-primary ">
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                   <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/profile/friends/f2.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Prof. Fatima Ali Shah</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-EE-002</small><br>
                                             <small class="text-primary">fatima.shah@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Electrical Engineering</td>
                                    <td>Associate Professor</td>
                                    <td>0300-1230002</td>
                                    <td>
                                        <button class="btn btn-primary ">
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="align-middle white-space-nowrap">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="checkbox-1" data-bulk-select-row="{&quot;id&quot;:1,&quot;name&quot;:&quot;Kit Harington&quot;,&quot;nationality&quot;:&quot;British&quot;,&quot;gender&quot;:&quot;Male&quot;,&quot;age&quot;:32}">
                                        </div>
                                    </td>
                                     <td>
                                       <div class="d-flex align-items-center">
                                          <img src="../assets/images/contacts/pic3.jpg" class="avatar rounded-circle" alt="">
                                          <div class="ms-2">
                                             <a href="profile-detail.php" class="text-decoration-none">
                                                <p class="mb-0">Dr. Hassan Ali Memon</p>
                                             </a>
                                             <small class="text-muted">Faculty ID: BBSU-ME-003</small><br>
                                             <small class="text-primary">hassan.memon@bbsutsd.edu.pk</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Mechanical Engineering</td>
                                    <td>Assistant Professor</td>
                                    <td>0300-1230004</td>
                                    <td>
                                        <button class="btn btn-primary ">
                                            Notify
                                        </button>
                                    </td>
                                </tr>
                             
                                

                            </tbody>
                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include '../include/footer.php'; ?>
<?php include '../include/script.php'; ?>