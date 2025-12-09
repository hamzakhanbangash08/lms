@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
    <div class="container-fluid">

        <div class="row">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="heading mb-0">University Fee Vouchers</h4>
                </div>
                <div class="d-flex align-items-center">
                    <button class="btn btn-primary btn-sm me-2" type="button" data-bs-target="#generateVoucher-modal" data-bs-toggle="modal">
                        <i class="fa fa-plus-circle me-1"></i> Generate Voucher
                    </button>
                </div>
            </div>
            <div class="col-xl-12 active-p">
                <!-- Fee Vouchers Card -->
                <div class="card mb-3" id="vouchersTable" data-list='{"valueNames":["voucher_number","student_name","department","amount","due_date","status"],"page":10,"pagination":true}'>

                    <div class="card-body px-0">
                        <div class="row g-3 align-items-end mb-4 px-3">
                            <div class="col-md-3">
                                <label for="searchVouchers" class="form-label fw-semibold">Search Vouchers</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" id="searchVouchers" class="form-control border-start-0" placeholder="Enter voucher number or student name">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <!-- Updated from class filter to department filter for university context -->
                                <label for="departmentFilter" class="form-label fw-semibold">Filter by Department</label>
                                <select class="form-select js-choice" id="departmentFilter">
                                    <option value="">All Departments</option>
                                    <option value="Computer Science">Computer Science</option>
                                    <option value="Business Administration">Business Administration</option>
                                    <option value="Engineering">Engineering</option>
                                    <option value="Medicine">Medicine</option>
                                    <option value="Arts & Humanities">Arts & Humanities</option>
                                    <option value="Social Sciences">Social Sciences</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="statusFilterVoucher" class="form-label fw-semibold">Filter by Status</label>
                                <select class="form-select js-choice" id="statusFilterVoucher">
                                    <option value="">All Status</option>
                                    <option value="Pending">Pending</option>
                                    <option value="Paid">Paid</option>
                                    <option value="Overdue">Overdue</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <!-- Updated months to include Pakistani academic calendar -->
                                <label for="semesterFilter" class="form-label fw-semibold">Filter by Semester</label>
                                <select class="form-select js-choice" id="semesterFilter">
                                    <option value="">All Semesters</option>
                                    <option value="Fall 2024">Fall 2024</option>
                                    <option value="Spring 2024">Spring 2024</option>
                                    <option value="Summer 2024">Summer 2024</option>
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive active-projects user-tbl dt-filter">
                            <table id="user-tbl" class="table shorting">
                                <thead>
                                    <tr>
                                        <th data-sort="voucher_number">Voucher No.</th>
                                        <th data-sort="student_name">Student</th>
                                        <th data-sort="department">Department</th>
                                        <th data-sort="fee_type">Fee Type</th>
                                        <th data-sort="amount">Amount</th>
                                        <th data-sort="due_date">Due Date</th>
                                        <th data-sort="status">Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="list" id="table-vouchers-body">
                                    <tr class="btn-reveal-trigger">
                                        <td class="voucher_number align-middle white-space-nowrap py-2">
                                            <strong class="text-primary">UV-2024-001</strong>
                                        </td>
                                        <td class="student_name align-middle white-space-nowrap py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xl me-2">
                                                    <img class="avatar rounded-circle" src="assets/images/contacts/pic666.jpg" alt="Student Avatar">
                                                </div>
                                                <div class="flex-1">
                                                    <h5 class="mb-0 fs-10">Muhammad Ahmed Khan</h5>
                                                    <strong class="fs-11">Roll: CS-2024-001</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="department align-middle py-2">Computer Science</td>
                                        <td class="fee_type align-middle py-2">Semester Fee</td>
                                        <td class="amount align-middle py-2">
                                            <strong class="text-success">PKR 45,000</strong>
                                        </td>
                                        <td class="due_date align-middle py-2">Jan 31, 2024</td>

                                        <td>
                                            <span class="badge badge-primary light border-0">
                                                Pending <i class="ms-1 fas fa-clock"></i>
                                            </span>
                                        </td>




                                        <td>
                                            <div class="dropdown ">
                                                <div class="btn-link" data-bs-toggle="dropdown">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </div>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="view-voucher.php?id=UV-2024-001" target="_blank">
                                                        View
                                                    </a>
                                                    <a class="dropdown-item" href="#" data-bs-target="#editVoucher-modal" data-bs-toggle="modal" onclick="loadVoucherData('UV-2024-001')">
                                                        Edit
                                                    </a>
                                                    <a class="dropdown-item text-danger" href="#!" onclick="deleteVoucher('UV-2024-001')">
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="btn-reveal-trigger">
                                        <td class="voucher_number align-middle white-space-nowrap py-2">
                                            <strong class="text-primary">UV-2024-002</strong>
                                        </td>
                                        <td class="student_name align-middle white-space-nowrap py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xl me-2">
                                                    <img class="avatar rounded-circle" src="assets/images/contacts/pic555.jpg" alt="Student Avatar">
                                                </div>
                                                <div class="flex-1">
                                                    <h5 class="mb-0 fs-10">Fatima Shahid</h5>
                                                    <strong class="fs-11">Roll: BBA-2024-002</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="department align-middle py-2">Business Administration</td>
                                        <td class="fee_type align-middle py-2">Lab Fee</td>
                                        <td class="amount align-middle py-2">
                                            <strong class="text-success">PKR 8,500</strong>
                                        </td>
                                        <td class="due_date align-middle py-2">Feb 15, 2024</td>



                                        <td >
                                            <span class="badge badge-success light border-0">
                                                Paid<span class="ms-1 fas fa-check" ></span>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="dropdown ">
                                                <div class="btn-link" data-bs-toggle="dropdown">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </div>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="view-voucher.php?id=UV-2024-002" target="_blank">
                                                        View
                                                    </a>
                                                    <a class="dropdown-item" href="#" data-bs-target="#editVoucher-modal" data-bs-toggle="modal" onclick="loadVoucherData('UV-2024-002')">
                                                        Edit
                                                    </a>
                                                    <a class="dropdown-item text-danger" href="#!" onclick="deleteVoucher('UV-2024-002')">
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Added more Pakistani university students -->
                                    <tr class="btn-reveal-trigger">
                                        <td class="voucher_number align-middle white-space-nowrap py-2">
                                            <strong class="text-primary">UV-2024-003</strong>
                                        </td>
                                        <td class="student_name align-middle white-space-nowrap py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xl me-2">
                                                    <img class="avatar rounded-circle" src="assets/images/contacts/pic666.jpg" alt="Student Avatar">
                                                </div>
                                                <div class="flex-1">
                                                    <h5 class="mb-0 fs-10">Ali Hassan Malik</h5>
                                                    <strong class="fs-11">Roll: ENG-2024-003</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="department align-middle py-2">Engineering</td>
                                        <td class="fee_type align-middle py-2">Semester Fee</td>
                                        <td class="amount align-middle py-2">
                                            <strong class="text-success">PKR 52,000</strong>
                                        </td>
                                        <td class="due_date align-middle py-2">Mar 10, 2024</td>



                                        <td >
                                            <span class="badge badge-danger light border-0">
                                                Overdue<span class="ms-1 fas fa-exclamation-triangle" data-fa-transform="shrink-2"></span>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="dropdown ">
                                                <div class="btn-link" data-bs-toggle="dropdown">
                                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                </div>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="view-voucher.php?id=UV-2024-003" target="_blank">
                                                        View
                                                    </a>
                                                    <a class="dropdown-item" href="#" data-bs-target="#editVoucher-modal" data-bs-toggle="modal" onclick="loadVoucherData('UV-2024-003')">
                                                        Edit
                                                    </a>
                                                    <a class="dropdown-item text-danger" href="#!" onclick="deleteVoucher('UV-2024-003')">
                                                        Delete
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer d-flex align-items-center justify-content-center">
                        <button class="btn btn-sm btn-falcon-default me-1" type="button" title="Previous" data-list-pagination="prev">
                            <span class="fas fa-chevron-left"></span>
                        </button>
                        <ul class="pagination mb-0"></ul>
                        <button class="btn btn-sm btn-falcon-default ms-1" type="button" title="Next" data-list-pagination="next">
                            <span class="fas fa-chevron-right"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Fee Structure Offcanvas -->
<div class="offcanvas offcanvas-end settings-panel border-0" id="createFeeStructure-offcanvas" tabindex="-1" aria-labelledby="createFeeStructure-offcanvas">
    <div class="offcanvas-header settings-panel-header justify-content-between">
        <div class="z-1 py-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <!-- Updated title for university context -->
                <h5 class="mb-0 me-2">Add University Fee</h5>
            </div>
        </div>
        <div class="z-1" data-bs-theme="light">
            <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
    <div class="offcanvas-body scrollbar-overlay px-x1 h-100 pt-0">
        <div class="row g-0">
            <div class="col-lg-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form id="addFeeStructureForm">
                            <h6 class="border-bottom pb-2 mb-3">Fee Information</h6>
                            <div class="row gx-2">
                                <div class="col-12 mb-3">
                                    <!-- Updated from Grade to Department -->
                                    <label class="form-label" for="department-select">Department *</label>
                                    <select class="form-select js-choice" id="department-select" required>
                                        <option value="">Select Department</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="Business Administration">Business Administration</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Medicine">Medicine</option>
                                        <option value="Arts & Humanities">Arts & Humanities</option>
                                        <option value="Social Sciences">Social Sciences</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <!-- Updated fee types for Pakistani university -->
                                    <label class="form-label" for="fee-type">Fee Type *</label>
                                    <select class="form-select js-choice" id="fee-type" required>
                                        <option value="">Select Fee Type</option>
                                        <option value="Semester Fee">Semester Fee</option>
                                        <option value="Admission Fee">Admission Fee</option>
                                        <option value="Lab Fee">Lab Fee</option>
                                        <option value="Library Fee">Library Fee</option>
                                        <option value="Sports Fee">Sports Fee</option>
                                        <option value="Hostel Fee">Hostel Fee</option>
                                        <option value="Examination Fee">Examination Fee</option>
                                        <option value="Registration Fee">Registration Fee</option>
                                        <option value="Thesis Fee">Thesis Fee</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <!-- Updated currency to PKR -->
                                    <label class="form-label" for="fee-amount">Amount *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">PKR</span>
                                        <input class="form-control" id="fee-amount" type="number" step="1" min="0" required>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="fee-frequency">Frequency *</label>
                                    <select class="form-select js-choice" id="fee-frequency" required>
                                        <option value="">Select Frequency</option>
                                        <option value="Semester">Per Semester</option>
                                        <option value="Annual">Annual</option>
                                        <option value="One-time">One-time</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="fee-start-date">Start Date *</label>
                                    <input class="form-control" id="fee-start-date" type="date" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="fee-end-date">End Date</label>
                                    <input class="form-control" id="fee-end-date" type="date">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="fee-description">Description</label>
                                    <textarea class="form-control" id="fee-description" rows="3" placeholder="Brief description of the fee"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" id="fee-mandatory" type="checkbox" checked>
                                        <label class="form-check-label" for="fee-mandatory">Mandatory Fee</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="fee-status">Status</label>
                                    <select class="form-select" id="fee-status">
                                        <option value="Active" selected>Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="my-3">
                                <button class="btn btn-falcon-primary me-2" type="submit">Add Fee</button>
                                <button class="btn btn-falcon-secondary" type="button" data-bs-dismiss="offcanvas">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Fee Structure Offcanvas -->
<div class="offcanvas offcanvas-end settings-panel border-0" id="editFeeStructure-offcanvas" tabindex="-1" aria-labelledby="editFeeStructure-offcanvas">
    <div class="offcanvas-header settings-panel-header justify-content-between">
        <div class="z-1 py-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <!-- Updated title for university context -->
                <h5 class="mb-0 me-2">Edit University Fee</h5>
            </div>
        </div>
        <div class="z-1" data-bs-theme="light">
            <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>
    <div class="offcanvas-body scrollbar-overlay px-x1 h-100 pt-0">
        <div class="row g-0">
            <div class="col-lg-12">
                <div class="card mb-3">
                    <div class="card-body">
                        <form id="editFeeStructureForm">
                            <h6 class="border-bottom pb-2 mb-3">Fee Structure</h6>
                            <div class="row gx-2">
                                <div class="col-12 mb-3">
                                    <!-- Updated from Grade to Department -->
                                    <label class="form-label" for="edit-department-select">Department *</label>
                                    <select class="form-select js-choice" id="edit-department-select" required>
                                        <option value="">Select Department</option>
                                        <option value="Computer Science">Computer Science</option>
                                        <option value="Business Administration">Business Administration</option>
                                        <option value="Engineering">Engineering</option>
                                        <option value="Medicine">Medicine</option>
                                        <option value="Arts & Humanities">Arts & Humanities</option>
                                        <option value="Social Sciences">Social Sciences</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <!-- Updated fee types for Pakistani university -->
                                    <label class="form-label" for="edit-fee-type">Fee Type *</label>
                                    <select class="form-select js-choice" id="edit-fee-type" required>
                                        <option value="">Select Fee Type</option>
                                        <option value="Semester Fee">Semester Fee</option>
                                        <option value="Admission Fee">Admission Fee</option>
                                        <option value="Lab Fee">Lab Fee</option>
                                        <option value="Library Fee">Library Fee</option>
                                        <option value="Sports Fee">Sports Fee</option>
                                        <option value="Hostel Fee">Hostel Fee</option>
                                        <option value="Examination Fee">Examination Fee</option>
                                        <option value="Registration Fee">Registration Fee</option>
                                        <option value="Thesis Fee">Thesis Fee</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <!-- Updated currency to PKR -->
                                    <label class="form-label" for="edit-fee-amount">Amount *</label>
                                    <div class="input-group">
                                        <span class="input-group-text">PKR</span>
                                        <input class="form-control" id="edit-fee-amount" type="number" step="1" min="0" required>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="edit-fee-frequency">Frequency *</label>
                                    <select class="form-select js-choice" id="edit-fee-frequency" required>
                                        <option value="">Select Frequency</option>
                                        <option value="Semester">Per Semester</option>
                                        <option value="Annual">Annual</option>
                                        <option value="One-time">One-time</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="edit-fee-start-date">Start Date *</label>
                                    <input class="form-control" id="edit-fee-start-date" type="date" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label" for="edit-fee-end-date">End Date</label>
                                    <input class="form-control" id="edit-fee-end-date" type="date">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="edit-fee-description">Description</label>
                                    <textarea class="form-control" id="edit-fee-description" rows="3" placeholder="Brief description of the fee"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" id="edit-fee-mandatory" type="checkbox">
                                        <label class="form-check-label" for="edit-fee-mandatory">Mandatory Fee</label>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="edit-fee-status">Status</label>
                                    <select class="form-select js-choice" id="edit-fee-status">
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="my-3">
                                <button class="btn btn-falcon-primary me-2" type="submit">Update Fee</button>
                                <button class="btn btn-falcon-secondary" type="button" data-bs-dismiss="offcanvas">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Fee Head Modal -->
<div class="modal fade" id="addFeeHeadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Fee Head</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addFeeHeadForm">
                    <div class="mb-3">
                        <label class="form-label">Fee Head Name *</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select js-choice" required>
                            <option value="">Select Type</option>
                            <option value="Mandatory">Mandatory</option>
                            <option value="Optional">Optional</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Default Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs </span>
                            <input type="number" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select js-choice">
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-falcon-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Add Fee Head</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Fee Head Modal -->
<div class="modal fade" id="editFeeHeadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Fee Head</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editFeeHeadForm">
                    <div class="mb-3">
                        <label class="form-label">Fee Head Name *</label>
                        <input type="text" class="form-control" value="Tuition Fee" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" rows="3">Basic tuition fee for academic instruction</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Type *</label>
                        <select class="form-select js-choice" required>
                            <option value="Mandatory" selected>Mandatory</option>
                            <option value="Optional">Optional</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Default Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">Rs </span>
                            <input type="text" class="form-control" value="Varies by grade">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select js-choice">
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-falcon-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary">Update Fee Head</button>
            </div>
        </div>
    </div>
</div>

<!-- Generate Voucher Modal -->
<div class="modal fade" id="generateVoucher-modal" tabindex="-1" aria-labelledby="generateVoucherLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <!-- Updated title for university context -->
                <h5 class="modal-title" id="generateVoucherLabel">Generate University Fee Voucher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="generateVoucherForm">
                    <!-- Student Selection -->
                    <h6 class="border-bottom pb-2 mb-3">Student Information</h6>
                    <div class="row gx-2">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="student-select">Select Student *</label>
                            <select class="form-select js-choice" id="student-select" required onchange="loadStudentInfo()">
                                <option value="">Choose Student</option>
                                <!-- Updated student data with Pakistani names and university roll numbers -->
                                <option value="CS-2024-001">Muhammad Ahmed Khan - CS-2024-001</option>
                                <option value="BBA-2024-002">Fatima Shahid - BBA-2024-002</option>
                                <option value="ENG-2024-003">Ali Hassan Malik - ENG-2024-003</option>
                                <option value="MED-2024-004">Ayesha Noor - MED-2024-004</option>
                                <option value="ART-2024-005">Hassan Ali Shah - ART-2024-005</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated from Class to Department -->
                            <label class="form-label" for="student-department">Department</label>
                            <input class="form-control" id="student-department" type="text" readonly>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated from Guardian to Emergency Contact for university context -->
                            <label class="form-label" for="emergency-contact-name">Emergency Contact</label>
                            <input class="form-control" id="emergency-contact-name" type="text" readonly>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated from Guardian Phone to Emergency Contact Phone -->
                            <label class="form-label" for="emergency-contact-phone">Contact Phone</label>
                            <input class="form-control" id="emergency-contact-phone" type="text" readonly>
                        </div>
                    </div>
                    <!-- Fee Details -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Fee Details</h6>
                    <div class="row gx-2">
                        <div class="col-6 mb-3">
                            <!-- Updated fee types for Pakistani university -->
                            <label class="form-label" for="voucher-fee-type">Fee Type *</label>
                            <select class="form-select js-choice" id="voucher-fee-type" required>
                                <option value="">Select Fee Type</option>
                                <option value="Semester Fee">Semester Fee</option>
                                <option value="Admission Fee">Admission Fee</option>
                                <option value="Lab Fee">Lab Fee</option>
                                <option value="Library Fee">Library Fee</option>
                                <option value="Sports Fee">Sports Fee</option>
                                <option value="Hostel Fee">Hostel Fee</option>
                                <option value="Examination Fee">Examination Fee</option>
                                <option value="Registration Fee">Registration Fee</option>
                                <option value="Thesis Fee">Thesis Fee</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated from Fee Month to Semester -->
                            <label class="form-label" for="fee-semester">Semester *</label>
                            <select class="form-select js-choice" id="fee-semester" required>
                                <option value="">Select Semester</option>
                                <option value="Fall 2024">Fall 2024</option>
                                <option value="Spring 2024">Spring 2024</option>
                                <option value="Summer 2024">Summer 2024</option>
                                <option value="Fall 2023">Fall 2023</option>
                                <option value="Spring 2023">Spring 2023</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated currency from $ to PKR -->
                            <label class="form-label" for="voucher-fee-amount">Amount (PKR) *</label>
                            <input class="form-control" id="voucher-fee-amount" type="number" step="1" min="0" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="due-date">Due Date *</label>
                            <input class="form-control" id="due-date" type="date" required>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated currency from $ to PKR -->
                            <label class="form-label" for="late-fee">Late Fee (PKR)</label>
                            <input class="form-control" id="late-fee" type="number" step="1" min="0" value="0">
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated currency from $ to PKR -->
                            <label class="form-label" for="discount">Discount (PKR)</label>
                            <input class="form-control" id="discount" type="number" step="1" min="0" value="0">
                        </div>
                    </div>
                    <!-- Additional Information -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Additional Information</h6>
                    <div class="row gx-2">
                        <div class="col-12 mb-3">
                            <label class="form-label" for="voucher-notes">Notes/Instructions</label>
                            <textarea class="form-control" id="voucher-notes" rows="3" placeholder="Enter any special instructions or notes"></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="generateVoucher()">Generate Voucher</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Voucher Modal -->
<div class="modal fade" id="editVoucher-modal" tabindex="-1" aria-labelledby="editVoucherLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <!-- Updated title for university context -->
                <h5 class="modal-title" id="editVoucherLabel">Edit University Fee Voucher</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editVoucherForm">
                    <input type="hidden" id="edit-voucher-id">
                    <!-- Voucher Information -->
                    <h6 class="border-bottom pb-2 mb-3">Voucher Information</h6>
                    <div class="row gx-2">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="edit-voucher-number">Voucher Number</label>
                            <input class="form-control" id="edit-voucher-number" type="text" readonly>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="edit-voucher-status">Status</label>
                            <select class="form-select js-choice" id="edit-voucher-status">
                                <option value="Pending">Pending</option>
                                <option value="Paid">Paid</option>
                                <option value="Overdue">Overdue</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <!-- Student Information -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Student Information</h6>
                    <div class="row gx-2">
                        <div class="col-6 mb-3">
                            <label class="form-label" for="edit-student-name">Student Name</label>
                            <input class="form-control" id="edit-student-name" type="text" readonly>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated from Class to Department -->
                            <label class="form-label" for="edit-student-department">Department</label>
                            <input class="form-control" id="edit-student-department" type="text" readonly>
                        </div>
                    </div>
                    <!-- Fee Details -->
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Fee Details</h6>
                    <div class="row gx-2">
                        <div class="col-6 mb-3">
                            <!-- Updated fee types for Pakistani university -->
                            <label class="form-label" for="edit-voucher-fee-type">Fee Type</label>
                            <select class="form-select js-choice" id="edit-voucher-fee-type">
                                <option value="Semester Fee">Semester Fee</option>
                                <option value="Admission Fee">Admission Fee</option>
                                <option value="Lab Fee">Lab Fee</option>
                                <option value="Library Fee">Library Fee</option>
                                <option value="Sports Fee">Sports Fee</option>
                                <option value="Hostel Fee">Hostel Fee</option>
                                <option value="Examination Fee">Examination Fee</option>
                                <option value="Registration Fee">Registration Fee</option>
                                <option value="Thesis Fee">Thesis Fee</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated currency from $ to PKR -->
                            <label class="form-label" for="edit-voucher-fee-amount">Amount (PKR)</label>
                            <input class="form-control" id="edit-voucher-fee-amount" type="number" step="1" min="0">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label" for="edit-due-date">Due Date</label>
                            <input class="form-control" id="edit-due-date" type="date">
                        </div>
                        <div class="col-6 mb-3">
                            <!-- Updated currency from $ to PKR -->
                            <label class="form-label" for="edit-late-fee">Late Fee (PKR)</label>
                            <input class="form-control" id="edit-late-fee" type="number" step="1" min="0">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="updateVoucher()">Update Voucher</button>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    // University Fee Management Page JavaScript
    // Load fee structure data for editing
    function loadFeeStructureForEdit(feeId) {
        const sampleData = {
            'cs_semester': {
                department: 'Computer Science',
                feeType: 'Semester Fee',
                amount: 45000,
                frequency: 'Semester',
                startDate: '2024-01-01',
                endDate: '2024-06-30',
                description: 'Semester fee for Computer Science students',
                mandatory: true,
                status: 'Active'
            },
            'eng_lab': {
                department: 'Engineering',
                feeType: 'Lab Fee',
                amount: 12000,
                frequency: 'Semester',
                startDate: '2024-01-01',
                endDate: '2024-06-30',
                description: 'Laboratory fee for Engineering students',
                mandatory: true,
                status: 'Active'
            },
            'med_semester': {
                department: 'Medicine',
                feeType: 'Semester Fee',
                amount: 85000,
                frequency: 'Semester',
                startDate: '2024-01-01',
                endDate: '2024-06-30',
                description: 'Semester fee for Medicine students',
                mandatory: true,
                status: 'Active'
            }
        };
        const data = sampleData[feeId];
        if (data) {
            document.getElementById('edit-department-select').value = data.department;
            document.getElementById('edit-fee-type').value = data.feeType;
            document.getElementById('edit-fee-amount').value = data.amount;
            document.getElementById('edit-fee-frequency').value = data.frequency;
            document.getElementById('edit-fee-start-date').value = data.startDate;
            document.getElementById('edit-fee-end-date').value = data.endDate;
            document.getElementById('edit-fee-description').value = data.description;
            document.getElementById('edit-fee-mandatory').checked = data.mandatory;
            document.getElementById('edit-fee-status').value = data.status;
        }
    }

    const studentsData = {
        'CS-2024-001': {
            name: 'Muhammad Ahmed Khan',
            department: 'Computer Science',
            emergencyContact: 'Abdul Rahman Khan',
            phone: '0300-1234567'
        },
        'BBA-2024-002': {
            name: 'Fatima Shahid',
            department: 'Business Administration',
            emergencyContact: 'Muhammad Shahid',
            phone: '0300-9876543'
        },
        'ENG-2024-003': {
            name: 'Ali Hassan Malik',
            department: 'Engineering',
            emergencyContact: 'Hassan Malik',
            phone: '0300-5555555'
        },
        'MED-2024-004': {
            name: 'Ayesha Noor',
            department: 'Medicine',
            emergencyContact: 'Dr. Noor Ahmad',
            phone: '0300-7777777'
        },
        'ART-2024-005': {
            name: 'Hassan Ali Shah',
            department: 'Arts & Humanities',
            emergencyContact: 'Ali Shah',
            phone: '0300-8888888'
        }
    };

    const vouchersData = {
        'UV-2024-001': {
            voucherNumber: 'UV-2024-001',
            studentName: 'Muhammad Ahmed Khan',
            studentDepartment: 'Computer Science',
            feeType: 'Semester Fee',
            amount: 45000,
            dueDate: '2024-01-31',
            lateFee: 0,
            status: 'Pending'
        },
        'UV-2024-002': {
            voucherNumber: 'UV-2024-002',
            studentName: 'Fatima Shahid',
            studentDepartment: 'Business Administration',
            feeType: 'Lab Fee',
            amount: 8500,
            dueDate: '2024-02-15',
            lateFee: 0,
            status: 'Paid'
        },
        'UV-2024-003': {
            voucherNumber: 'UV-2024-003',
            studentName: 'Ali Hassan Malik',
            studentDepartment: 'Engineering',
            feeType: 'Semester Fee',
            amount: 52000,
            dueDate: '2024-03-10',
            lateFee: 2500,
            status: 'Overdue'
        }
    };

    function loadStudentInfo() {
        const studentId = document.getElementById('student-select').value;
        const student = studentsData[studentId];

        if (student) {
            document.getElementById('student-department').value = student.department;
            document.getElementById('emergency-contact-name').value = student.emergencyContact;
            document.getElementById('emergency-contact-phone').value = student.phone;
        } else {
            document.getElementById('student-department').value = '';
            document.getElementById('emergency-contact-name').value = '';
            document.getElementById('emergency-contact-phone').value = '';
        }
    }

    function generateVoucher() {
        const form = document.getElementById('generateVoucherForm');

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Generate university voucher number with UV prefix
        const voucherNumber = 'UV-' + new Date().getFullYear() + '-' + String(Math.floor(Math.random() * 1000)).padStart(3, '0');

        const modal = bootstrap.Modal.getInstance(document.getElementById('generateVoucher-modal'));
        modal.hide();

        const studentSelect = document.getElementById('student-select');
        const studentName = studentSelect.options[studentSelect.selectedIndex].text.split(' - ')[0];
        const feeType = document.getElementById('voucher-fee-type').value;
        const amount = document.getElementById('voucher-fee-amount').value;
        const dueDate = document.getElementById('due-date').value;

        const params = new URLSearchParams({
            voucher_number: voucherNumber,
            student_name: studentName,
            fee_type: feeType,
            amount: amount,
            due_date: dueDate
        });

        window.open(`view-voucher.php?${params.toString()}`, '_blank');
    }

    function loadVoucherData(voucherId) {
        const voucher = vouchersData[voucherId];
        if (!voucher) return;

        document.getElementById('edit-voucher-id').value = voucherId;
        document.getElementById('edit-voucher-number').value = voucher.voucherNumber;
        document.getElementById('edit-student-name').value = voucher.studentName;
        document.getElementById('edit-student-department').value = voucher.studentDepartment;
        document.getElementById('edit-voucher-fee-type').value = voucher.feeType;
        document.getElementById('edit-voucher-fee-amount').value = voucher.amount;
        document.getElementById('edit-due-date').value = voucher.dueDate;
        document.getElementById('edit-late-fee').value = voucher.lateFee;
        document.getElementById('edit-voucher-status').value = voucher.status;
    }

    function updateVoucher() {
        const voucherId = document.getElementById('edit-voucher-id').value;
        alert('University fee voucher updated successfully!');
        const modal = bootstrap.Modal.getInstance(document.getElementById('editVoucher-modal'));
        modal.hide();
        location.reload();
    }

    function deleteVoucher(voucherId) {
        if (confirm('Are you sure you want to delete this university fee voucher?')) {
            alert('University fee voucher deleted successfully!');
            location.reload();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Fee Management Form submissions
        const addFeeStructureForm = document.getElementById('addFeeStructureForm');
        if (addFeeStructureForm) {
            addFeeStructureForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Add your form submission logic here
                alert('Fee added successfully!');
                // Close offcanvas
                const offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('createFeeStructure-offcanvas'));
                offcanvas.hide();
            });
        }

        const editFeeStructureForm = document.getElementById('editFeeStructureForm');
        if (editFeeStructureForm) {
            editFeeStructureForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // Add your form submission logic here
                alert('Fee updated successfully!');
                // Close offcanvas
                const offcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('editFeeStructure-offcanvas'));
                offcanvas.hide();
            });
        }

        // Set default start date for fee structure
        const feeStartDateField = document.getElementById('fee-start-date');
        if (feeStartDateField) {
            const today = new Date().toISOString().split('T')[0];
            feeStartDateField.value = today;
        }

        // Fee Voucher default due date
        const dueDateField = document.getElementById('due-date');
        if (dueDateField) {
            const today = new Date();
            const futureDate = new Date(today.getTime() + (30 * 24 * 60 * 60 * 1000));
            dueDateField.value = futureDate.toISOString().split('T')[0];
        }

        const departmentFilter = document.getElementById('departmentFilter');
        const statusFilterVoucher = document.getElementById('statusFilterVoucher');
        const semesterFilter = document.getElementById('semesterFilter');
        const searchInput = document.getElementById('searchVouchers');

        [departmentFilter, statusFilterVoucher, semesterFilter, searchInput].forEach(element => {
            if (element) {
                element.addEventListener('change', filterVoucherTable);
                element.addEventListener('input', filterVoucherTable);
            }
        });

        function filterVoucherTable() {
            const departmentValue = departmentFilter ? departmentFilter.value.toLowerCase() : '';
            const statusValue = statusFilterVoucher ? statusFilterVoucher.value.toLowerCase() : '';
            const semesterValue = semesterFilter ? semesterFilter.value.toLowerCase() : '';
            const searchValue = searchInput ? searchInput.value.toLowerCase() : '';

            const tableRows = document.querySelectorAll('#table-vouchers-body tr');

            tableRows.forEach(row => {
                const voucherNumber = row.querySelector('.voucher_number')?.textContent.toLowerCase() || '';
                const studentName = row.querySelector('.student_name')?.textContent.toLowerCase() || '';
                const departmentText = row.querySelector('.department')?.textContent.toLowerCase() || '';
                const statusText = row.querySelector('.status')?.textContent.toLowerCase() || '';

                const matchesDepartment = !departmentValue || departmentText.includes(departmentValue);
                const matchesStatus = !statusValue || statusText.includes(statusValue);
                const matchesSearch = !searchValue || voucherNumber.includes(searchValue) || studentName.includes(searchValue);

                if (matchesDepartment && matchesStatus && matchesSearch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    });
</script>
