<?php include "../include/head.php";?>
<?php include '../include/header.php'; ?>
<?php include '../include/teacher-sidebar.php'; ?>
    <div class="content-body">
        <div class="container-fluid">
             <div>
               <h4 class="heading mb-4">Faculty Attendance Overview</h4>
            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive active-projects user-tbl  dt-filter">
                        <table id="staff-attendance" class="table shorting">
                           
                            <div class="d-flex justify-content-end p-4">
                                <a href="summary-reports-staff.php" class="btn btn-primary btn-sm me-2">Summary Report</a>
                                <a href="absentee-notifications.php" class="btn btn-secondary btn-sm me-2">Absentee Notifications</a>
                            </div>
                            
                            <!-- Added date filter section -->
                            <div class="row p-4 border-bottom">
                                <div class="col-md-12">
                                    <h6 class="mb-3">Filter by Date Range</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <label for="dateFrom" class="form-label">From Date</label>
                                            <input type="date" class="form-control" id="dateFrom" name="dateFrom">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="dateTo" class="form-label">To Date</label>
                                            <input type="date" class="form-control" id="dateTo" name="dateTo">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <button type="button" class="btn btn-primary me-2" onclick="filterByDateRange()">Apply Filter</button>
                                            <button type="button" class="btn btn-outline-secondary" onclick="clearDateFilter()">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class=" d-flex justify-content-between align-content-center p-4">
                                <h5>Overall Faculty & Staff Attendance Summary:</h5>
                                <h5>
                                    Date: <span id="currentDate">Monday 4 August, 2025</span>
                                </h5>
                            </div>
                            <div class="row p-4">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div >
                                        <h2 class="text-primary count">27</h2>
                                      </div>  
                                      <div class="label text-primary"><span>Total Faculty & Staff</span></div>  
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary">
                                        <h2 class="text-purple count">18</h2>
                                    </div>  
                                      <div class="label text-primary"><span>Present</span></div>  
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="text-success"><h2 class="text-danger count">5</h2></div>  
                                      <div class="label text-primary"><span>Absent</span></div>  
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary"><h2 class="text-purple count">4</h2></div>  
                                      <div class="label text-primary"><span>On Leave</span></div>  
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
                                    <th>Department </th>
                                    <th>Total Faculty & Staff</th>
                                    <th>Present</th>
                                    <th>On Leave</th>
                                    <th>Absent</th>
                                    <th>Attendance Rate</th>
                                    <th class="d-flex justify-content-center border-0">Action</th>
                                    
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
                                    
                                    <!-- Updated to Pakistani university department -->
                                    <td><i class="fa-solid fa-users me-2"></i>Computer Science Faculty</td>
                                    <td>15</td>
                                    <td>10</td>
                                    <td>2</td>
                                    <td>3</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 60px; height: 8px;">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 66.7%" aria-valuenow="66.7" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">66.7%</small>
                                
                                    </td>
                                   <td>
                                     <a href="#"   data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-primary btn-sm me-2"><i class="fa-solid fa-check-circle me-2"></i> Mark Attendance</a>
                                   </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check custom-checkbox">
                                            <input type="checkbox" class="form-check-input" id="customCheckBox3" required="">
                                            <label class="form-check-label" for="customCheckBox3"></label>
                                        </div>
                                    </td>
                                    
                                    <!-- Updated to Pakistani university department -->
                                    <td><i class="fa-solid fa-users me-2"></i>Business Administration Faculty</td>
                                    <td>5</td>
                                    <td>3</td>
                                    <td>1</td>
                                    <td>1</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 60px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">80%</small>
                                
                                    </td>
                                   <td>
                                       <a href="#"   data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-primary btn-sm me-2"><i class="fa-solid fa-check-circle me-2"></i> Mark Attendance</a>
                                   </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="form-check custom-checkbox">
                                            <input type="checkbox" class="form-check-input" id="customCheckBox4" required="">
                                            <label class="form-check-label" for="customCheckBox4"></label>
                                        </div>
                                    </td>
                                    <!-- Updated to Pakistani university department -->
                                    <td><i class="fa-solid fa-users me-2"></i>Administrative Staff</td>
                                    <td>7</td>
                                    <td>5</td>
                                    <td>1</td>
                                    <td>1</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 60px; height: 8px;">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 71.4%" aria-valuenow="71.4" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">71.4%</small>
                                
                                    </td>
                                   <td>
                                       <a href="#"   data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-primary btn-sm me-2"><i class="fa-solid fa-check-circle me-2"></i> Mark Attendance</a>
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
                <h1 class="modal-title fs-5" id="exampleModalLabel">Mark Attendance – Computer Science Department</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                    <div id="staffModalAttendanceList" class="mt-2" style="max-height: 400px; overflow-y: auto;">
                        <!-- Updated all staff names to Pakistani names -->
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="fw-medium">Dr. Muhammad Ahmed Khan</span>
                            <div class="d-flex gap-3">
                                <div class="att-mark-check border-success">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t001" id="staff_present-t001" value="present">
                                        <label class="form-check-label mb-0" for="staff_present-t001">Present</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-danger">    
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t001" id="staff_absent-t001" value="absent">
                                        <label class="form-check-label mb-0" for="staff_absent-t001">Absent</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-warning">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t001" id="staff_leave-t001" value="leave">
                                        <label class="form-check-label mb-0" for="staff_leave-t001">Leave</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="fw-medium">Ms. Fatima Shahid</span>
                            <div class="d-flex gap-3">
                                <div class="att-mark-check border-success">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t002" id="staff_present-t002" value="present">
                                        <label class="form-check-label mb-0" for="staff_present-t002">Present</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-danger">    
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t002" id="staff_absent-t002" value="absent">
                                        <label class="form-check-label mb-0" for="staff_absent-t002">Absent</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-warning">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t002" id="staff_leave-t002" value="leave">
                                        <label class="form-check-label mb-0" for="staff_leave-t002">Leave</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="fw-medium">Prof. Dr. Ali Hassan</span>
                            <div class="d-flex gap-3">
                                <div class="att-mark-check border-success">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t003" id="staff_present-t003" value="present">
                                        <label class="form-check-label mb-0" for="staff_present-t003">Present</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-danger">    
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t003" id="staff_absent-t003" value="absent">
                                        <label class="form-check-label mb-0" for="staff_absent-t003">Absent</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-warning">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t003" id="staff_leave-t003" value="leave">
                                        <label class="form-check-label mb-0" for="staff_leave-t003">Leave</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="fw-medium">Mrs. Ayesha Malik</span>
                            <div class="d-flex gap-3">
                                <div class="att-mark-check border-success">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t004" id="staff_present-t004" value="present">
                                        <label class="form-check-label mb-0" for="staff_present-t004">Present</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-danger">    
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t004" id="staff_absent-t004" value="absent">
                                        <label class="form-check-label mb-0" for="staff_absent-t004">Absent</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-warning">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t004" id="staff_leave-t004" value="leave">
                                        <label class="form-check-label mb-0" for="staff_leave-t004">Leave</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Baki sab staff members ke liye bhi same tarah border-success, border-danger, border-warning add kar diya jae -->
                        
                        <!-- Example: -->
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <span class="fw-medium">Mr. Waqas Ali</span>
                            <div class="d-flex gap-3">
                                <div class="att-mark-check border-success">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t015" id="staff_present-t015" value="present">
                                        <label class="form-check-label mb-0" for="staff_present-t015">Present</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-danger">    
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t015" id="staff_absent-t015" value="absent">
                                        <label class="form-check-label mb-0" for="staff_absent-t015">Absent</label>
                                    </div>
                                </div>
                                <div class="att-mark-check border-warning">
                                    <div class="form-check form-check-inline mb-0">
                                        <input class="form-check-input mb-0" type="checkbox" name="staff_status-t015" id="staff_leave-t015" value="leave">
                                        <label class="form-check-label mb-0" for="staff_leave-t015">Leave</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveAttendance()">Save Attendance</button>
            </div>
        </div>
    </div>
</div>

<!-- Added JavaScript for date filtering functionality -->
<script>
// Set current date on page load
document.addEventListener('DOMContentLoaded', function() {
    const currentDate = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    document.getElementById('currentDate').textContent = currentDate.toLocaleDateString('en-US', options);
    
    // Set default date values
    const today = currentDate.toISOString().split('T')[0];
    document.getElementById('dateFrom').value = today;
    document.getElementById('dateTo').value = today;
});

// Filter attendance by date range
function filterByDateRange() {
    const dateFrom = document.getElementById('dateFrom').value;
    const dateTo = document.getElementById('dateTo').value;
    
    if (!dateFrom || !dateTo) {
        alert('Please select both from and to dates');
        return;
    }
    
    if (new Date(dateFrom) > new Date(dateTo)) {
        alert('From date cannot be later than to date');
        return;
    }
    
    console.log('[v0] Filtering attendance from', dateFrom, 'to', dateTo);
    
    // Here you would typically make an AJAX call to filter the data
    // For now, we'll just update the display
    updateAttendanceDisplay(dateFrom, dateTo);
}

// Clear date filter
function clearDateFilter() {
    document.getElementById('dateFrom').value = '';
    document.getElementById('dateTo').value = '';
    
    // Reset to current date display
    const currentDate = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };
    document.getElementById('currentDate').textContent = currentDate.toLocaleDateString('en-US', options);
    
    console.log('[v0] Date filter cleared');
}

// Update attendance display based on date range
function updateAttendanceDisplay(fromDate, toDate) {
    const fromDateObj = new Date(fromDate);
    const toDateObj = new Date(toDate);
    
    if (fromDate === toDate) {
        // Single date
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric' 
        };
        document.getElementById('currentDate').textContent = fromDateObj.toLocaleDateString('en-US', options);
    } else {
        // Date range
        const fromFormatted = fromDateObj.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
        const toFormatted = toDateObj.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
        document.getElementById('currentDate').textContent = `${fromFormatted} - ${toFormatted}`;
    }
}

// Save attendance function
function saveAttendance() {
    const attendanceData = [];
    const staffRows = document.querySelectorAll('#staffModalAttendanceList .d-flex');
    
    staffRows.forEach((row, index) => {
        const staffName = row.querySelector('.fw-medium').textContent;
        const checkedInput = row.querySelector('input[type="checkbox"]:checked');
        
        if (checkedInput) {
            attendanceData.push({
                staff: staffName,
                status: checkedInput.value,
                staffId: `t${String(index + 1).padStart(3, '0')}`
            });
        }
    });
    
    console.log('[v0] Attendance data to save:', attendanceData);
    
    // Here you would typically send the data to your PHP backend
    alert('Attendance saved successfully!');
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('exampleModal'));
    modal.hide();
}

// Handle checkbox selection (only one per staff member)
document.addEventListener('change', function(e) {
    if (e.target.type === 'checkbox' && e.target.name.startsWith('staff_status-')) {
        const staffId = e.target.name.split('-')[1];
        const allCheckboxes = document.querySelectorAll(`input[name="staff_status-${staffId}"]`);
        
        if (e.target.checked) {
            allCheckboxes.forEach(checkbox => {
                if (checkbox !== e.target) {
                    checkbox.checked = false;
                }
            });
        }
    }
});
</script>
       
<?php include '../include/footer.php'; ?>
<?php include '../include/script.php'; ?>
