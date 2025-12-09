@extends('frontend.layouts.main_master')
@section('content')
    <div class="content-body">
        <div class="container-fluid">
             <div>

            </div>
            <div class="card">
                <div class="card-body px-0">
                    <div class="table-responsive active-projects user-tbl  dt-filter">
                        <table id="staff-attendance" class="table shorting">

                            <div class="d-flex justify-content-end p-4">
                                <a href="summary-reports-student.php" class="btn btn-primary btn-sm me-2">Summary Report</a>
                                <a href="absentee-student-notifications.php" class="btn btn-secondary btn-sm me-2">Notification of Absentee</a>
                            </div>



                            <div class=" d-flex justify-content-between align-content-center p-4">
                                <h5>Overall Attendance Summary(Teacher):</h5>
                                <h5>
                                    Date: <span id="currentDate">Monday 4 August, 2025</span>
                                </h5>
                            </div>
                            <div class="row p-4">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div >
                                        <h2 class="text-primary count">30</h2>
                                      </div>
                                      <div class="label text-primary"><span>Total Students</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary">
                                        <h2 class="text-purple count">25</h2>
                                    </div>
                                      <div class="label text-primary"><span>Present</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="text-success"><h2 class="text-danger count">2</h2></div>
                                      <div class="label text-primary"><span>Absent</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary"><h2 class="text-purple count">3</h2></div>
                                      <div class="label text-primary"><span>On Leave</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class="btn btn-primary btn-sm "  data-bs-toggle="modal" data-bs-target="#markAttendance"><i class="fas fa-pen-to-square"></i> Mark Attendance</button>
                            </div>
                            <div class=" d-flex justify-content-between align-content-center p-4">
                                <h5>Overall Attendance Summary(Admin):</h5>
                                <h5>
                                   <span id="currentDate">Date: Monday 4August, 2025</span>
                                </h5>
                            </div>
                            <div class="row p-4">
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div >
                                        <h2 class="text-primary count">120</h2>
                                      </div>
                                      <div class="label text-primary"><span>Total Students</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary">
                                        <h2 class="text-purple count">89</h2>
                                    </div>
                                      <div class="label text-primary"><span>Present</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="text-success"><h2 class="text-danger count">18</h2></div>
                                      <div class="label text-primary"><span>Absent</span></div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6 mb-3">
                                    <div class="summary-box">
                                      <div class="count text-primary"><h2 class="text-purple count">13</h2></div>
                                      <div class="label text-primary"><span>On Leave</span></div>
                                    </div>
                                </div>
                            </div>
                            <thead>
                                <tr>
                                    <th>Semester</th>
                                    <th>Total Students</th>
                                    <th>Present</th>
                                    <th>On Leave</th>
                                    <th>Absent</th>
                                    <th >Action</th>
                                    <!-- <th class="d-flex justify-content-center border-0">Action</th> -->
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>1th Semester</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-black">15</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">10</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">2</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">3</span>
                                    </td>
                                    <td>
                                        <button class="btn btn-primary btn-sm me-2 " data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                               <tr>
                                    <td><strong>2nd Semester</strong></td>
                                    <td><span class="badge bg-black">25</span></td>
                                    <td><span class="badge bg-success">11</span></td>
                                    <td><span class="badge bg-secondary">4</span></td>
                                    <td><span class="badge bg-danger">7</span></td>
                                    <td>
                                    <button class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>3rd Semester</strong></td>
                                    <td><span class="badge bg-black">27</span></td>
                                    <td><span class="badge bg-success">11</span></td>
                                    <td><span class="badge bg-secondary">12</span></td>
                                    <td><span class="badge bg-danger">23</span></td>
                                    <td>
                                    <button class="btn btn-primary btn-sm me-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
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
                    <h1 class="modal-title fs-5" id="exampleModalLabel">BS Computer Science - Semester 1 - Attendance Details</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                    <div class="modal-body">
                        <div class="table-responsive active-projects user-tbl dt-filter">
                            <table id="modal-table" class="table shorting">
                                <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th style="text-align: center !important;">Status</th>
                                </tr>
                            </thead>
                                <tbody>
                                    <tr>
                                        <!-- <td>1</td> -->
                                        <td>Zainab Ali</td>
                                        <!-- <td>2024006</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>2</td> -->
                                        <td>Ahmed Khan</td>
                                        <!-- <td>2024007</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>3</td> -->
                                        <td>Sara Raza</td>
                                        <!-- <td>2024008</td> -->
                                        <td class="text-center"><span class="badge bg-danger">Absent</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>4</td> -->
                                        <td>Ali Raza</td>
                                        <!-- <td>2024009</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>5</td> -->
                                        <td>Fatima Noor</td>
                                        <!-- <td>2024010</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>6</td> -->
                                        <td>Usman Tariq</td>
                                        <!-- <td>2024011</td> -->
                                        <td class="text-center"><span class="badge bg-danger">Absent</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>7</td> -->
                                        <td>Hira Yousaf</td>
                                        <!-- <td>2024012</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                    <tr>
                                        <!-- <td>8</td> -->
                                        <td>Bilal Saeed</td>
                                        <!-- <td>2024013</td> -->
                                        <td class="text-center"><span class="badge bg-success">Present</span></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveAttendance()">Export Class Report</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="markAttendance" tabindex="-1" aria-labelledby="markAttendanceLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- Updated modal title for Pakistani university context -->
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Mark Student Attendance for 1st Semester</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                    <div class="modal-body">
                        <div id="studentModalAttendanceList" class="mt-2" style="max-height: 400px; overflow-y: auto;">

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Ben Diamond</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s106" id="student_present-s106" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s106">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s106" id="student_absent-s106" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s106">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s106" id="student_leave-s106" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s106">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Chloe Emerald</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s107" id="student_present-s107" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s107">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s107" id="student_absent-s107" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s107">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s107" id="student_leave-s107" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s107">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">David Ruby</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s108" id="student_present-s108" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s108">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s108" id="student_absent-s108" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s108">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s108" id="student_leave-s108" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s108">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Ella Sapphire</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s109" id="student_present-s109" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s109">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s109" id="student_absent-s109" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s109">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s109" id="student_leave-s109" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s109">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Finn Pearl</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s110" id="student_present-s110" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s110">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s110" id="student_absent-s110" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s110">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s110" id="student_leave-s110" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s110">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Grace Green</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s111" id="student_present-s111" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s111">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s111" id="student_absent-s111" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s111">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s111" id="student_leave-s111" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s111">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Harry Blue</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s112" id="student_present-s112" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s112">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s112" id="student_absent-s112" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s112">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s112" id="student_leave-s112" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s112">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Ivy Red</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s113" id="student_present-s113" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s113">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s113" id="student_absent-s113" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s113">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s113" id="student_leave-s113" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s113">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Jack Yellow</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s114" id="student_present-s114" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s114">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s114" id="student_absent-s114" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s114">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s114" id="student_leave-s114" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s114">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Kate Purple</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s115" id="student_present-s115" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s115">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s115" id="student_absent-s115" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s115">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s115" id="student_leave-s115" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s115">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Leo Orange</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s116" id="student_present-s116" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s116">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s116" id="student_absent-s116" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s116">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s116" id="student_leave-s116" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s116">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Mia Pink</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s117" id="student_present-s117" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s117">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s117" id="student_absent-s117" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s117">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s117" id="student_leave-s117" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s117">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Noah Gray</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s118" id="student_present-s118" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s118">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s118" id="student_absent-s118" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s118">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s118" id="student_leave-s118" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s118">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Olivia Gold</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s119" id="student_present-s119" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s119">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s119" id="student_absent-s119" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s119">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s119" id="student_leave-s119" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s119">Leave</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                                <div>
                                    <span class="fw-medium d-block">Peter Silver</span>
                                    <small class="text-muted d-block">Roll No: N/A</small>
                                </div>
                                <div class="d-flex gap-3">
                                    <div class="att-mark-check border-success">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s120" id="student_present-s120" value="present">
                                            <label class="form-check-label mb-0" for="student_present-s120">Present</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-danger">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s120" id="student_absent-s120" value="absent">
                                            <label class="form-check-label mb-0" for="student_absent-s120">Absent</label>
                                        </div>
                                    </div>
                                    <div class="att-mark-check border-warning">
                                        <div class="form-check form-check-inline mb-0">
                                            <input class="form-check-input mb-0" type="checkbox" name="student_status-s120" id="student_leave-s120" value="leave">
                                            <label class="form-check-label mb-0" for="student_leave-s120">Leave</label>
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

@endsection
