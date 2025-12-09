@extends('frontend.layouts.main_master')
@section('content')

        <div class="content-body">
			<div class="container-fluid">
				<!-- row -->
				<div class="row">

					<div class="col-xl-12 col-lg-12">
						<div class="card profile-card card-bx m-b30">
							<div class="card-header">
								<h6 class="title">Student Result Entry Form</h6>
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
											<label class="form-label">Subject</label>
											<select class="default-select form-control " id="Subject">
												<option data-display="Select">Select  Subject</option>
												<option value="BS Computer Science">BS Computer Science</option>
                                                <option value="BS Software Engineering">BS Software Engineering</option>
                                                <option value="BS Information Technology">BS Information Technology</option>
                                                <option value="BS Data Science">BS Data Science</option>
											</select>
                                        </div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Quiz </label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="number" class="form-control me-2 text-center" placeholder="Obtained" >
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="number" class="form-control ms-2 text-center" placeholder="Total" >
                                                </div>
                                            </div>
										</div>
										<div class="col-sm-6 mb-3">
                                            <label class="form-label">Assignment</label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                <input type="number" class="form-control text-center" placeholder="Obtained" style="height: 38px;">
                                                </div>
                                                <div class="col-md-6">
                                                <input type="number" class="form-control text-center" placeholder="Total" style="height: 38px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 m-b30">
											<label class="form-label">Exam </label>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="number" class="form-control me-2 text-center" placeholder="35" >
                                                </div>
                                                <div class="col-md-6">
                                                <input type="number" class="form-control ms-2 text-center" placeholder="25" >
                                                </div>
                                            </div>
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Total Marks</label>
											<input type="text" class="form-control" placeholder="e.g. 50">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Obtained Marks</label>
											<input type="text" class="form-control" placeholder="e.g. 50">
										</div>
										<div class="col-sm-6 m-b30">
											<label class="form-label">Percentage</label>
											<input type="text" class="form-control" placeholder="Auto-calculated" id="percentage" readonly>
										</div>

                                        <div class="col-sm-6 m-b30">
											<label class="form-label">Grade</label>
											<select class="default-select form-control " id="Remarks">
												<option data-display="Select">Select  Grade</option>
												<option value="">Select Remarks</option>
                                                <option value="Excellent">Excellent</option>
                                                <option value="Very Good">Very Good</option>
                                                <option value="Good">Good</option>
                                                <option value="Average">Average</option>
                                                <option value="Needs Improvement">Needs Improvement</option>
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
