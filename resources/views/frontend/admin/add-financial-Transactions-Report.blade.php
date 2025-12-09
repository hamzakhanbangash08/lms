@extends('frontend.layouts.main_master')
@section('content')

        <div class="content-body">
			<div class="container-fluid">
				<!-- row -->
				<div class="row">

					<div class="col-xl-12 col-lg-12">
						<div class="card profile-card card-bx m-b30">
							<div class="card-header">
								<h6 class="title">Enter Fee Details</h6>
							</div>
							<form class="profile-form">
								<div class="card-body">
									<div class="row">
                                        <div class="col-sm-6 m-b30">
                                            <label class="form-label">Student Name</label>
                                            <input type="text" class="form-control" name="student-Name" placeholder="Student Name">
                                        </div>
                                        <div class="col-sm-6 m-b30">
                                            <label class="form-label">Roll Number</label>
                                            <input type="text" class="form-control" name="roll-Number" placeholder="Roll Number">
                                        </div>
                                        <div class="col-sm-6 m-b30">
											<label class="form-label">Program</label>
											<select class="default-select form-control " id="Program">
												<option data-display="Select">Select  Program</option>
												<option value="BS Computer Science">BS Computer Science</option>
                                                <option value="BS Software Engineering">BS Software Engineering</option>
                                                <option value="BS Information Technology">BS Information Technology</option>
                                                <option value="BS Data Science">BS Data Science</option>
											</select>
                                        </div>
                                        <div class="col-sm-6 m-b30">
											<label class="form-label">Semester</label>
											<select class="default-select form-control " id="Semester">
												<option data-display="Select">Select  Semester</option>
												<option value="1">Semester 1</option>
                                                <option value="2">Semester 2</option>
                                                <option value="3">Semester 3</option>
                                                <option value="4">Semester 4</option>
											</select>
                                        </div>

										<div class="col-sm-6 m-b30">
											<label class="form-label">Total Fee</label>
											<input type="number" class="form-control" placeholder="Total Fee" id="total" required>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">paid</label>
											<input type="number" class="form-control" placeholder="Paid Amount" id="paid" required>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Remaining</label>
											<input type="number" class="form-control" placeholder="Remaining" id="Remaining" required>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Due Date</label>
											<input type="date" class="form-control" id="due" required>
										</div>

                                        <div class="col-sm-6 m-b30">
											<label class="form-label">Status</label>
											<select class="default-select form-control " id="Remarks">
												<option data-display="Select">Select  Status</option>
                                                <option value="Paid">Paid</option>
                                                <option value="Partial">Partial</option>
                                                <option value="Unpaid">Unpaid</option>
											</select>
                                        </div>
									</div>
								</div>
								<div class="card-footer">
									<button class="btn btn-primary">Save</button>

								</div>
							</form>
						</div>
					</div>
				</div>
            </div>
        </div>
@endsection
