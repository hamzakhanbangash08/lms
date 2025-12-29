<?php include "../include/head.php";?>
<?php include '../include/header.php'; ?>
<?php include '../include/teacher-sidebar.php'; ?>
    <div class="content-body">
        <div class="container-fluid">
             <div>
               <h4 class="heading mb-4">Staff Attendance Summary Report</h4>
            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive active-projects user-tbl  dt-filter">
                        <table id="staff-attendance" class="table shorting">
                            <div class="row mb-3">
                                <!-- Department -->
                                <div class="col-md-6">
                                    <div class="p-3">
                                        <label class="form-label">Department:</label>
                                        <select class="form-control">
                                            <option selected>Select Department</option>
                                            <option>Computer Science</option>
                                            <option>Electrical Engineering</option>
                                            <option>Mechanical Engineering</option>
                                            <option>Business Administration</option>
                                        </select>
                                    </div>
                                </div>

                               

                                <!-- Courses -->
                                <div class="col-md-6">
                                    <div class="p-3">
                                        <label class="form-label">Date:</label>
                                        <input type="date" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <thead>
                                <tr>
                                    <th>
                                        <div class="form-check custom-checkbox ms-0">
                                            <input type="checkbox" class="form-check-input" id="checkAll" required="">
                                            <label class="form-check-label" for="checkAll"></label>
                                        </div>
                                    </th>
                                    <th>Faculty</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Total Days</th>
                                    <th>Present</th>
                                    <th>Absent	</th>
                                    <th>Late</th>
                                    <th>Leave</th>
                                    <th>Present %</th>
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
                                             <small class="text-primary">ahmed.khan@gmail.com</small>
                                          </div>
                                       </div>
                                    </td>
                                    <td>Computer Science</td>
                                    <td>Professor</td>
                                    <td>23</td>
                                    <td><span class="badge bg-primary">19</span></td>
                                    <td><span class="badge bg-secondary ">1</span></td>
                                    <td><span class="badge bg-warning text-dark">2</span></td>
                                    <td><span class="badge bg-secondary">1</span></td>
                                    <td><strong>82.61%</strong></td>
                                    <td>
                                        <button class="btn btn-primary btn-sm me-2 "data-bs-toggle="modal" data-bs-target="#exampleModal"  >
                                            <i class="fas fa-eye"></i>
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
     <!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <!-- Updated modal title for Pakistani university context -->
                <h1 class="modal-title fs-5" id="exampleModalLabel">Dr. Muhammad Ahmed Khan - Attendance Details</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4 align-items-center">
                    <div class="col-md-3 text-center">
                        <img src="../assets/images/contacts/pic2.jpg" alt="Dr. Muhammad Ahmed Khan" width="100" height="100" class="rounded-circle border border-primary p-1 mb-3" onerror="this.src='https://via.placeholder.com/100x100/007bff/ffffff?text=M'">
                        <h5 class="fw-bold text-primary">Dr. Muhammad Ahmed Khan</h5>
                        <p class="text-muted mb-0">Professor</p>
                    </div>
                   <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary mb-2">Staff Information</h6>
                                <p class="mb-1"><small class="text-muted">Department:</small> <strong>Computer Science</strong></p>
                                <p class="mb-1"><small class="text-muted">Gender:</small> <strong>Male</strong></p>
                                <p class="mb-1"><small class="text-muted">Status:</small> <span class="badge bg-success">Active</span></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <h6 class="text-primary mb-2">Contact Information</h6>
                                <p class="mb-1"><small class="text-muted">Email:</small> <strong>ahmed.khan@gmail.com</strong></p>
                                <p class="mb-1"><small class="text-muted">Phone:</small> <strong>0300-1112233</strong></p>
                                <p class="mb-1"><small class="text-muted">Session:</small> <strong>2024-2025</strong></p>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="table-responsive active-projects user-tbl dt-filter">
                    <table id="modal-table" class="table shorting">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th style="text-align: center !important;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                                <tr>
                                    <td>2025-07-18</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-19</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-22</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary ">Absent</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-23</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-24</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-25</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-26</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-29</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-30</td>
                                    <td class="text-center">
                                        <span class="badge bg-primary">Present</span>
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td>2025-07-31</td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary ">Absent</span>
                                    </td>
                                </tr>
                            
                        </tbody>
                    </table>
                </div>
                             
                               
             
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveAttendance()">Export Report</button>
            </div>
        </div>
    </div>
</div>


   
<?php include '../include/footer.php'; ?>
<?php include '../include/script.php'; ?>