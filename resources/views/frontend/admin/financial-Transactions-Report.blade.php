@extends('frontend.layouts.main_master')
@section('content')

    <div class="content-body">
        <div class="container-fluid">
            <div class="tab-content" id="attendance-repot">
					<div class="row">
						<div class="col-lg-12">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h5 class="mb-0">Financial transactions (fees and payments)</h5>
								<div class="d-flex align-items-center">
									<a  href="add-financial-Transactions-Report.php" class="btn btn-primary btn-sm ms-2">+ Add fees and payments</a>
								</div>
							</div>
						</div>
						<!-- table -->
						<div class="" id="pills-colm" role="tabpanel" aria-labelledby="pills-colm-tab">
							<div class="card">
								<div class="card-body px-0">
                                    <div class="student-info ms-4 mb-3">
                                        <p><strong>Name:</strong> John Doe</p>
                                        <p><strong>Roll No:</strong> 2023-ABC-001</p>
                                        <p><strong>Program:</strong> BS Computer Science</p>
                                        <p><strong>Semester:</strong> 4th</p>
                                    </div>
								  <div class="table-responsive active-projects user-tbl  dt-filter">
                                    <h5 class="mb-2 ms-4 fee-summry">Fee Summary</h5>
									<table id="attendance-report" class="table shorting">
										<thead>
											<tr>
												<th>
													<div class="form-check custom-checkbox ms-0">
														<input type="checkbox" class="form-check-input" id="checkAll" required="">
														<label class="form-check-label" for="checkAll"></label>
													</div>
												</th>
												<th>Total Fee</th>
												<th>Paid</th>
												<th>Remaining</th>
												<th>Due Date</th>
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
                                                <td>PKR 60,000</td>
                                                <td>PKR 45,000</td>
                                                <td>PKR 15,000</td>
                                                <td>2025-08-15</td>
                                                <td>Partial</td>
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
															<a class="dropdown-item" href="#">Edit</a>
															<a class="dropdown-item" href="#">Delete</a>
														</div>
													</div>
												</td>
											</tr>
										</tbody>

									</table>
								</div>

                                <!-- table 2 -->
                                 <div class="card-body px-0">
								  <div class="table-responsive active-projects user-tbl  dt-filter">
                                    <h5 class="mb-2 ms-4 Payment-History">Payment History</h5>
									<table id="attendance-report" class="table shorting">
										<thead>
											<tr>
												<th>
													<div class="form-check custom-checkbox ms-0">
														<input type="checkbox" class="form-check-input" id="checkAll" required="">
														<label class="form-check-label" for="checkAll"></label>
													</div>
												</th>
												<th>Date</th>
												<th>Amount</th>
												<th>Method</th>
												<th>Reference No.</th>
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
                                                <td>2025-06-10</td>
                                                <td>PKR 25,000</td>
                                                <td>Bank Transfer</td>
                                                <td>BTX-98347</td>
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
															<a class="dropdown-item" href="#">Edit</a>
															<a class="dropdown-item" href="#">Delete</a>
														</div>
													</div>
												</td>
											</tr>
											<tr>
                                                <td>
													<div class="form-check custom-checkbox">
														<input type="checkbox" class="form-check-input" id="customCheckBox2" required="">
														<label class="form-check-label" for="customCheckBox2"></label>
													</div>
												</td>
                                                <td>PKR 60,000</td>
                                                <td>PKR 45,000</td>
                                                <td>PKR 15,000</td>
                                                <td>2025-08-15</td>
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
															<a class="dropdown-item" href="#">Edit</a>
															<a class="dropdown-item" href="#">Delete</a>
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
						<!-- table -->
					</div>
				</div>
        </div>
    </div>


@endsection
