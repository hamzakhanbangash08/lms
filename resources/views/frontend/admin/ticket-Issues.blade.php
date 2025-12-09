@extends('frontend.layouts.main_master')
@section('content')

    <div class="content-body default-height">
        <div class="container-fluid">
            <div class="card p-5">
                <div class="row">
                    <!-- Ticket Title -->
                    <div class="col-md-6">
                        <label for="ticketTitle" class="form-label">Ticket Title</label>
                        <input type="text" class="form-control mb-3" id="ticketTitle" placeholder="Enter ticket title">
                    </div>
                        <!-- student name -->
                    <div class="col-md-6">
                        <label for="studentName" class="form-label">Student Name </label>
                        <input type="text" class="form-control mb-3" id="studentName" placeholder="Enter your name">
                    </div>
                    <!-- course -->
                    <div class="col-md-6">
                        <label class="form-label mb-3">Courses</label>
                            <select class="form-control form-white default-select mb-3" data-placeholder="Courses">
                                <option>Web Development</option>
                                <option>Data Structures</option>
                                <option>Operating Systems</option>
                                <option>Computer Science</option>
                                <option>Networking</option>
                                <option>AI & Machine Learning</option>
                        </select>
                    </div>
                        <!-- status -->
                    <div class="col-md-6">
                        <label class="form-label mb-3">Select Status</label>
                            <select class="form-control form-white default-select mb-3" data-placeholder="Select Status">
                                <option>Pending</option>
                                <option>In Progress</option>
                                <option>Completed</option>
                                <option>Cancelled</option>
                                <option>Submitted</option>
                        </select>
                    </div>
                    <!-- Due Date -->
                    <div class="col-md-6">
                        <label for="dueDate" class="form-label">Due Date</label>
                        <input type="date" class="form-control mb-3" id="dueDate">
                    </div>
                    <!-- Describe Your Issue -->
                    <div class="col-md-6">
                        <label for="studentMessage" class="form-label">Describe Your Issue</label>
                        <textarea class="form-control" id="studentMessage" rows="2" placeholder="Type your issue or message here..."></textarea>
                    </div>
                </div>


            </div>
        </div>

    </div>

@endsection
