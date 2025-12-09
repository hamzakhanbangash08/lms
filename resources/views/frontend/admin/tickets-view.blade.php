@extends('frontend.layouts.main_master')
@section('content')

        <div class="content-body default-height">
			<div class="container-fluid">


				<div class="tab-content">
					<div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body px-4">
                                    <div class="col-md-12 d-flex justify-content-end">
                                        <div class="gap-1">
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fa-solid fa-check" style="color: #fff;"></i>
                                                Close
                                            </button>
                                            <button class="btn btn-primary btn-sm">
                                                <i class="fas fa-ban" style="color: #fff;"></i>
                                                Ban visitor
                                            </button>
                                            <button class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-trash" style="color: #fff;"></i>
                                                Delete
                                            </button>

                                            <button class="btn btn-primary btn-sm">
                                                <i class="fa-solid fa-arrow-left-long fa-flip-horizontal back-button" style="color: #fff; font-size: 16px;"></i>
                                            </button>
                                        </div>


                                    </div>
                                    <div class="col-md-10"></div>
                                </div>
                            </div>

                        </div>
						<div class="col-lg-12">
							<div class=" align-items-center mb-3">
								<h5 class="mb-0 veiw-main-heading">Ticket: Assignment Issues</h5>

							</div>
						</div>
						<!-- table -->

                        <div class="card">
                            <div class="card-body px-4">
                                <h5 class="view-heading">Ticket: Assignment 1 Issue</h5>
                                <p class="view-phara"><strong class="view-strong">Student:</strong> Ali Raza</p>
                                <p class="view-phara"><strong class="view-strong">Course:</strong> Web Development</p>
                                <p class="view-phara"><strong class="view-strong">Status:</strong> <span class="">Open</span></p>
                                <p class="view-phara"><strong class="view-strong">Message:</strong> Sir, I uploaded Assignment 1 yesterday, but it still shows as not submitted. Kindly check.</p>
                                <hr>


                                <div class="d-flex">
                                    <div class="">
                                         <button id="showBtn" class="btn btn-primary btn-sm"type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                                            <i class="fa-solid fa-share fa-flip-horizontal" style="color: #ffffff;"></i>
                                        Reply
                                    </button>
                                    </div>
                                </div>
                                <div class="collapse" id="collapseExample">
                                    <div class=" card-body">
                                        <label for="reply" class="form-label"><strong>Reply:</strong></label>
                                        <textarea id="reply" class="form-control" rows="3" placeholder="Write your reply here..."></textarea>
                                        <div class="d-flex gap-3 justify-content-end mt-3">
                                        <button id="deleteBtn" class="btn btn-primary btn-sm">Delete</button>
                                        <button class="btn btn-primary btn-sm">Send Reply</button>
                                        <button class="btn btn-primary btn-sm">Mark as Resolved</button>
                                    </div>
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
