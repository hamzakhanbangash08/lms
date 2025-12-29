@extends('frontend.layouts.main_master')
@section('content')
<style>
   .nav-tabs-custom {
      border-bottom:none;
   }
   .nav-tabs-custom .nav-link{
      padding: 13px 30px;
   }
   .nav-tabs-custom .nav-link.active{
      background-color: #976239;
      color:#fff;
      border-radius: 7px;
      
   }
   .nav-tabs-custom .nav-link:hover{
      background-color: #976239;
      color:#fff;
      border-radius: 7px;
   }

   .input-group-append button{
      border-top-left-radius: 0px;
      border-bottom-left-radius: 0px;
   }
</style>

<div class="content-body">
    <div class="container-fluid py-4">
        
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">Topic Discussion Forum</h2>
                        <p class="text-muted">Create and manage discussion topics, moderate conversations</p>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTopicModal">
                        <i class="fas fa-plus me-2"></i>Create New Topic
                    </button>
                </div>
            </div>
        </div>

          <!-- Search & Filter Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row">
                <div class="col-md-5 mb-2 mb-md-0">
                    <div class="input-group">
                        <input type="text" class="form-control " placeholder="Search topics, keywords..." id="searchInput">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                            <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                   <select class="form-select">
                    <option value="">All Topics</option>
                    <option value="active">Active</option>
                    <option value="closed">Closed</option>
                    <option value="pending">Pending Moderation</option>
                </select>
                </div>
                <div class="col-md-2">
                    <select class="form-control " id="sortFilter">
                        <option value="recent">Most Recent</option>
                        <option value="popular">Most Popular</option>
                        <option value="unanswered">Unanswered</option>
                        <option value="oldest">Oldest First</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary btn-block" id="clearFilters">
                        <i class="fas fa-redo mr-1"></i> Clear
                    </button>
                </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Topics</h6>
                                <h3 class="mb-0">24</h3>
                            </div>
                            <div class=" bg-opacity-10 p-3 rounded">
                                <i class="fas fa-comments text-primary fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Active Discussions</h6>
                                <h3 class="mb-0">12</h3>
                            </div>
                            <div class=" bg-opacity-10 p-3 rounded">
                                <i class="fas fa-fire text-success fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Replies</h6>
                                <h3 class="mb-0">156</h3>
                            </div>
                            <div class=" bg-opacity-10 p-3 rounded">
                                <i class="fas fa-comment-dots text-info fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Pending Moderation</h6>
                                <h3 class="mb-0">3</h3>
                            </div>
                            <div class=" bg-opacity-10 p-3 rounded">
                                <i class="fas fa-exclamation-triangle text-warning fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      
        <!-- Topics List -->
        <div class="card-header bg-white mb-4 p-0 rounded">
            <ul class="nav nav-tabs nav-tabs-custom bg-white rounded gap-2 p-2" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#allTopics">All Topics</a>
                </li>
                <!-- <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#myTopics">My Topics</a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#moderation">Moderation Queue</a>
                </li>
            </ul>
        </div>

        <div class="card-body card">
            <div class="tab-content">
                
                <!-- All Topics Tab -->
                <div class="tab-pane fade show active" id="allTopics">
                    <div class="table-responsive active-projects user-tbl dt-filtertable-responsive">
                        <table class="table shorting">
                            <thead>
                                <tr>
                                    <th>Topic</th>
                                    <th>Category</th>
                                    <th>Replies</th>
                                    <th>Last Activity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">New Teaching Methodologies for 2025</h6>
                                            <small class="text-muted">Discussion about innovative teaching approaches...</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary">Academic</span></td>
                                    <td><span class="badge bg-info">23</span></td>
                                    <td><small>2 hours ago</small></td>
                                    <td><span class="badge bg-success">Active</span></td>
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
                                                <a class="dropdown-item"  data-bs-toggle="modal" data-bs-target="#viewTopicModal">
                                                View
                                                </a>
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editTopicModal">
                                                Edit
                                                </a>
                                                <a class="dropdown-item delete-btn" >
                                                    Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">Student Assessment Strategies</h6>
                                            <small class="text-muted">Share your best practices for student evaluation...</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-success">Evaluation</span></td>
                                    <td><span class="badge bg-info">15</span></td>
                                    <td><small>5 hours ago</small></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <!-- <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="viewTopic(2)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-warning" onclick="editTopic(2)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteTopic(2)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td> -->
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
                                                <a class="dropdown-item"  data-bs-toggle="modal" data-bs-target="#viewTopicModal">
                                                View
                                                </a>
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editTopicModal">
                                                Edit
                                                </a>
                                                <a class="dropdown-item delete-btn"  >
                                                    Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">Research Collaboration Opportunities</h6>
                                            <small class="text-muted">Looking for faculty interested in collaborative research...</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-warning">Research</span></td>
                                    <td><span class="badge bg-info">8</span></td>
                                    <td><small>1 day ago</small></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <!-- <td>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" onclick="viewTopic(3)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-outline-warning" onclick="editTopic(3)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" onclick="deleteTopic(3)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td> -->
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
                                                <a class="dropdown-item"  data-bs-toggle="modal" data-bs-target="#viewTopicModal">
                                                View
                                                </a>
                                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editTopicModal">
                                                Edit
                                                </a>
                                                <a class="dropdown-item delete-btn" >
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

                <!-- My Topics Tab -->
                <!-- <div class="tab-pane fade" id="myTopics">
                    <div class="table-responsive active-projects user-tbl dt-filtertable-responsive">
                        <table class="table shorting">
                            <thead>
                                <tr>
                                    <th>Topic</th>
                                    <th>Category</th>
                                    <th>Replies</th>
                                    <th>Views</th>
                                    <th>Last Activity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">My Discussion Topic</h6>
                                            <small class="text-muted">This is one of my created topics...</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary">General</span></td>
                                    <td><span class="badge bg-info">12</span></td>
                                    <td>145</td>
                                    <td><small>3 hours ago</small></td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    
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
                                                <a class="dropdown-item"  href="javascript:void(0);" >
                                                View
                                                </a>
                                                <a class="dropdown-item" href="javascript:void(0);" >
                                                Edit
                                                </a>
                                                <a class="dropdown-item" onclick="closeTopic(4)" >
                                                    Lock
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> -->

                <!-- Moderation Queue Tab -->
                <div class="tab-pane fade" id="moderation">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>3 items</strong> require moderation
                    </div>
                    <div class="list-group">
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1">Reported Comment: Inappropriate Language</h6>
                                    <p class="mb-1 text-muted">User "John Doe" posted: "This content has been flagged..."</p>
                                    <small class="text-muted">Reported by: Jane Smith • 1 hour ago</small>
                                </div>
                                <div class="btn-group btn-group-sm gap-3">
                                    <button class="btn btn-secondary rounded approve-btn">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn btn-primary rounded remove-btn" >
                                        <i class="fas fa-times"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Create Topic Modal -->
<div class="modal fade" id="createTopicModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Topic</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="createTopicForm">
                    <div class="mb-3">
                        <label class="form-label">Topic Title *</label>
                        <input type="text" class="form-control" placeholder="Enter topic title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="academic">Academic</option>
                            <option value="research">Research</option>
                            <option value="evaluation">Evaluation</option>
                            <option value="general">General Discussion</option>
                            <option value="announcements">Announcements</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" rows="5" placeholder="Describe your topic in detail..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tags</label>
                        <input type="text" class="form-control" placeholder="Add tags separated by commas">
                        <label class="">e.g., teaching, methodology, online-learning</label>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pinTopic">
                            <label class="form-check-label" for="pinTopic">
                                Pin this topic (appears at top)
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="allowReplies" checked>
                            <label class="form-check-label" for="allowReplies">
                                Allow replies from other faculty
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="createTopic()">Create Topic</button>
            </div>
        </div>
    </div>
</div>

<!-- View Topic Modal -->
<div class="modal fade" id="viewTopicModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title">View Teaching Methodologies for 2025</h5>
                    <small class="">Posted by Dr. Sarah Johnson • 2 hours ago</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-4">
                    <p>Discussion about innovative teaching approaches and methodologies that we can implement in the upcoming semester...</p>
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge bg-primary">Academic</span>
                        <span class="badge bg-secondary">teaching</span>
                        <span class="badge bg-secondary">methodology</span>
                    </div>
                </div>

                <hr>

                <h6 class="mb-3">Replies (23)</h6>
                
                <!-- Reply Item -->
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex">
                            <img src="../assets/images/profile/friends/f4.jpg" class="rounded-circle me-3" width="40" height="40" alt="">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1">Prof. Michael Chen</h6>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <p class="mb-2">Great topic! I've been experimenting with flipped classroom approaches and seeing good results...</p>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-outline-primary"><i class="fas fa-thumbs-up"></i> 5</button>
                                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-reply"></i> Reply</button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-flag"></i> Report</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Reply Form -->
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-3">Add Your Reply</h6>
                        <textarea class="form-control mb-3" rows="3" placeholder="Write your reply..."></textarea>
                        <button class="btn btn-primary">Post Reply</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- edit Topic Modal -->
<div class="modal fade" id="editTopicModal" tabindex="-1" aria-labelledby="editTopicLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="editTopicLabel">
          <i class="fas fa-pencil-alt me-2"></i> Edit Discussion Topic
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form id="createTopicForm">
          <div class="form-group mb-3">
            <label for="topicTitle">Topic Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="topicTitle"
              placeholder="Enter a clear, descriptive title" required>
          </div>

          <div class="form-group mb-3">
            <label for="topicCategory">Category <span class="text-danger">*</span></label>
            <select class="form-control" id="topicCategory" required>
              <option value="">Select a category</option>
              <option value="general">General Discussion</option>
              <option value="academic">Academic Questions</option>
              <option value="technical">Technical Support</option>
              <option value="projects">Project Discussion</option>
              <option value="announcements">Announcements (Faculty Only)</option>
            </select>
          </div>

          <div class="form-group mb-3">
            <label for="topicDescription">Description <span class="text-danger">*</span></label>
            <textarea class="form-control" id="topicDescription" rows="6"
              placeholder="Provide details about your topic..." required></textarea>
            <small class="form-text text-muted">
              <i class="fas fa-info-circle"></i> Be clear and specific. Use proper formatting for better readability.
            </small>
          </div>

          <div class="form-group mb-3">
            <label>Tags (Optional)</label>
            <input type="text" class="form-control" id="topicTags"
              placeholder="e.g., javascript, database, algorithm (comma separated)">
          </div>

          <div class="form-group form-check mb-3">
            <input type="checkbox" class="form-check-input" id="notifyReplies" checked>
            <label class="form-check-label" for="notifyReplies">
              Notify me when someone replies to this topic
            </label>
          </div>

          <div class="alert alert-info mb-0">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Forum Guidelines:</strong> Be respectful, stay on topic, and follow academic integrity policies.
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="submitTopic">
          <i class="fas fa-paper-plane me-1"></i> Update Topic
        </button>
      </div>

    </div>
  </div>
</div>



@endsection
<script>
    function closeTopic(id) {
        if(confirm('Close this topic? No more replies will be allowed.')) {
            alert('Topic closed: ' + id);
            // Add AJAX call to close topic
        }
    }

    function approveContent(id) {
        alert('Content approved: ' + id);
        // Add AJAX call to approve content
    }

    function removeContent(id) {
        if(confirm('Remove this content permanently?')) {
            alert('Content removed: ' + id);
            // Add AJAX call to remove content
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Delete button click
    document.querySelectorAll('.delete-btn').forEach((btn) => {
      btn.addEventListener('click', function () {
        Swal.fire({
          title: 'Are you sure?',
          text: "This record will be deleted!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
          if (result.isConfirmed) {
            // delete the row
            this.closest('tr').remove();
            Swal.fire('Deleted!', 'Record has been deleted.', 'success');
          }
        });
      });
    });
  </script>

 <!-- Approve button -->
  <script>
    document.querySelector('.approve-btn').addEventListener('click', function () {
      Swal.fire({
        title: 'Approve this item?',
        text: "Do you want to approve this submission?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Approve'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire('Approved!', 'The item has been approved.', 'success');
        }
      });
    });

    // ✅ Remove button
    document.querySelector('.remove-btn').addEventListener('click', function () {
      Swal.fire({
        title: 'Are you sure?',
        text: "This item will be removed permanently!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Remove it!'
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire('Removed!', 'The item has been deleted.', 'success');
        }
      });
    });
  </script>