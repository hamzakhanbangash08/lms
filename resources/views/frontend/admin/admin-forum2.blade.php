@extends('frontend.layouts.main_master')
@section('content')
<style>
   .nav-tabs-custom {
   margin-bottom: 15px;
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
         <div class="col-md-8">
            <h2 class="mb-2">Topic Discussion Forum</h2>
            <p class="text-muted">Engage in discussions, share knowledge, and collaborate with peers</p>
         </div>
         <div class="col-md-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#createTopicOffcanvas">
            <i class="fas fa-plus-circle me-2"></i> Create New Topic
            </button>
         </div>
      </div>
      <!-- Search & Filter Section -->
      <div class="card shadow-sm mb-4">
         <div class="card-body">
            <div class="row">
               <div class="col-md-5 mb-2 mb-md-0 ">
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
                  <select class="form-control" id="categoryFilter">
                     <option value="">All Categories</option>
                     <option value="general">General Discussion</option>
                     <option value="academic">Academic Questions</option>
                     <option value="technical">Technical Support</option>
                     <option value="announcements">Announcements</option>
                     <option value="projects">Project Discussion</option>
                  </select>
               </div>
               <div class="col-md-2 mb-2 mb-md-0 ">
                  <select class="form-control " id="sortFilter">
                     <option value="recent">Most Recent</option>
                     <option value="popular">Most Popular</option>
                     <option value="unanswered">Unanswered</option>
                     <option value="oldest">Oldest First</option>
                  </select>
               </div>
               <div class="col-md-2 ">
                  <button class="btn btn-primary btn-block" id="clearFilters">
                  <i class="fas fa-redo mr-1"></i> Clear
                  </button>
               </div>
            </div>
         </div>
      </div>
      <!-- Forum Statistics -->
      <div class="row mb-4">
         <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Topics</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">342</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Members</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">247</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Replies</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1,842</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-reply-all fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Today's Posts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">24</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-calendar-day fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- tabs List -->
      <!-- Tabs Navigation -->
      <ul class="nav nav-tabs nav-tabs-custom bg-white rounded gap-2 p-2" id="forumTab" role="tablist">
         <li class="nav-item">
            <a class="nav-link active" id="discussion-Topics-tab" data-toggle="tab" href="#discussion-Topics" role="tab">
            <i class="fas fa-user-shield me-1"></i> Discussion Topics
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="permissions-tab" data-toggle="tab" href="#permissions" role="tab">
            <i class="fas fa-user-shield me-1"></i> Permissions
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="flagged-tab" data-toggle="tab" href="#flagged" role="tab">
            <i class="fas fa-flag me-2"></i> Flagged Content
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings" role="tab">
            <i class="fas fa-cog me-2"></i> Forum Settings
            </a>
         </li>
      </ul>
      <!-- Tab Content -->
      <div class="tab-content" id="forumTabContent">
         <!--  Discussion Topics Tab -->
         <div class="tab-pane fade show active" id="discussion-Topics" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="table-responsive rounded pt-3">
                  <table class="table table-hover mb-0">
                     <thead class="bg-light">
                        <tr>
                           <th style="width: 35%">Topic</th>
                           <th style="width: 15%" class="text-center">Category</th>
                           <th style="width: 10%" class="text-center">Replies</th>
                           <th style="width: 10%" class="text-center">Views</th>
                           <th style="width: 15%; text-align: center !important;" class="text-center">Last Activity</th>
                           <th style="width: 15%; text-align: center !important;" class="text-center">action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <!-- Topic 1 - Pinned -->
                        <tr class="bg-light-warning">
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-thumbtack text-warning me-2 mt-1"></i>
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Welcome to the Discussion Forum - Guidelines and Rules
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Dr. Smith (Faculty) •
                                    <i class="far fa-clock me-2"></i> Posted 2 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-info me-2">Announcements</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary me-2">45</span>
                           </td>
                           <td class="text-center">892</td>
                           <td class="text-center">
                              <small>2 hours ago</small><br>
                              <small class="text-muted">by John Doe</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">Edit</a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 2 - Hot Discussion -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-fire text-danger me-2 mt-1"></i>
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Understanding Machine Learning Algorithms
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Sarah Johnson •
                                    <i class="far fa-clock me-2"></i> Posted 5 hours ago •
                                    <i class="fas fa-heart text-danger me-1"></i> 34 Likes
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-success">Academic</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">28</span>
                           </td>
                           <td class="text-center">456</td>
                           <td class="text-center">
                              <small>15 min ago</small><br>
                              <small class="text-muted">by Mike Chen</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas"> Edit
                                    </a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 3 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Need Help: Database Connection Issues in Final Project
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Alex Rodriguez •
                                    <i class="far fa-clock me-2"></i> Posted 1 day ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-warning">Technical Support</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">12</span>
                           </td>
                           <td class="text-center">234</td>
                           <td class="text-center">
                              <small>3 hours ago</small><br>
                              <small class="text-muted">by Dr. Lee</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">
                                    Edit
                                    </a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 4 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Group Project Discussion - Team Formation
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Prof. Anderson (Faculty) •
                                    <i class="far fa-clock me-2"></i> Posted 3 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-primary">Projects</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">67</span>
                           </td>
                           <td class="text-center">1,203</td>
                           <td class="text-center">
                              <small>1 hour ago</small><br>
                              <small class="text-muted">by Emma Wilson</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">
                                    Edit
                                    </a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 5 - Unanswered -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-question-circle text-secondary me-2 mt-1"></i>
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Best Practices for RESTful API Design?
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> David Kim •
                                    <i class="far fa-clock me-2"></i> Posted 6 hours ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-secondary">General</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-secondary">0</span>
                           </td>
                           <td class="text-center">89</td>
                           <td class="text-center">
                              <small class="text-muted">No replies yet</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">
                                    Edit
                                    </a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 6 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Tips for Effective Code Review Process
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Lisa Taylor •
                                    <i class="far fa-clock me-2"></i> Posted 2 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-secondary">General</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">18</span>
                           </td>
                           <td class="text-center">345</td>
                           <td class="text-center">
                              <small>5 hours ago</small><br>
                              <small class="text-muted">by Chris Brown</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">
                                    Edit
                                    </a>
                                    <a class="dropdown-item delete-btn" >
                                    Delete
                                    </a>
                                 </div>
                              </div>
                           </td>
                        </tr>
                        <!-- Topic 7 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="#"data-bs-toggle="modal" data-bs-target="#viewTopicModal" class="font-weight-bold text-dark">
                                    Midterm Exam Preparation Resources
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                    <i class="fas fa-user-circle me-2"></i> Dr. Martinez (Faculty) •
                                    <i class="far fa-clock"></i> Posted 4 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-success">Academic</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">52</span>
                           </td>
                           <td class="text-center">987</td>
                           <td class="text-center">
                              <small>Yesterday</small><br>
                              <small class="text-muted">by Rachel Green</small>
                           </td>
                           <td>
                              <div class="dropdown text-center">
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
                                    <a class="dropdown-item" data-bs-toggle="offcanvas" data-bs-target="#editTopicOffcanvas">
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
         </div>
         <!-- Permissions Tab -->
         <div class="tab-pane fade " id="permissions" role="tabpanel">
            <div class="card  shadow mb-4">
               <div class="card-header py-3 d-flex justify-content-end align-items-center">
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addRoleModal">
                  <i class="fas fa-plus mr-1"></i> Add Role
                  </button>
               </div>
               <div class="card-body px-0">
                  <div class="table-responsive active-projects user-tbl dt-filtertable-responsive">
                     <table class="table ">
                        <thead>
                           <tr>
                              <th>Role</th>
                              <th>Create Post</th>
                              <th>Edit Post</th>
                              <th>Delete Post</th>
                              <th>Comment</th>
                              <th>Moderate</th>
                              <th>Actions</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><span class="badge badge-danger">Admin</span></td>
                              <td><input type="checkbox" class="form-check-input" checked disabled></td>
                              <td><input type="checkbox" class="form-check-input" checked disabled></td>
                              <td><input type="checkbox" class="form-check-input" checked disabled></td>
                              <td><input type="checkbox" class="form-check-input" checked disabled></td>
                              <td><input type="checkbox" class="form-check-input" checked disabled></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                 <i class="fas fa-edit"></i>
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td><span class="badge badge-warning">Moderator</span></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                 <i class="fas fa-edit"></i>
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td><span class="badge badge-success">Member</span></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td><input type="checkbox" class="form-check-input" checked></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                 <i class="fas fa-edit"></i>
                                 </button>
                              </td>
                           </tr>
                           <tr>
                              <td><span class="badge badge-secondary">Guest</span></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td><input type="checkbox" class="form-check-input"></td>
                              <td>
                                 <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                 <i class="fas fa-edit"></i>
                                 </button>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
         <!-- Flagged Content Tab -->
         <div class="tab-pane fade" id="flagged" role="tabpanel">
            <div class="card pt-3 shadow mb-4">
               <div class="card-body">
                  <!-- Filters -->
                  <div class="row mb-3">
                     <div class="col-md-4">
                        <select class="form-control form-control-sm">
                           <option>All Types</option>
                           <option>Spam</option>
                           <option>Inappropriate</option>
                           <option>Harassment</option>
                           <option>Other</option>
                        </select>
                     </div>
                     <div class="col-md-4">
                        <select class="form-control form-control-sm">
                           <option>All Status</option>
                           <option>Pending</option>
                           <option>Reviewed</option>
                           <option>Resolved</option>
                        </select>
                     </div>
                     <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm" placeholder="Search...">
                     </div>
                  </div>
                  <!-- Flagged Items -->
                  <div class="list-group">
                     <!-- Item 1 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Post: "Check out this amazing offer!"</h6>
                           <small class="text-danger">3 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Spam | By: JohnDoe123</p>
                        <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspicious link included...</p>
                        <small class="text-muted mb-2">Posted: 2 hours ago</small>
                        <div class="mt-2">
                           <span class="badge badge-warning mb-3">Pending Review</span> <br>
                           <div class="btn-group float-right gap-3" role="group">
                              <button class="btn btn-sm btn-success rounded" data-toggle="modal" data-target="#viewDetailModal">
                              <i class="fas fa-eye"></i> View
                              </button>
                              <button class="btn btn-sm btn-primary rounded">
                              <i class="fas fa-check"></i> Approve
                              </button>
                              <button class="btn btn-sm btn-danger rounded">
                              <i class="fas fa-trash"></i> Remove
                              </button>
                              <button class="btn btn-sm btn-warning rounded">
                              <i class="fas fa-ban"></i> Ban User
                              </button>
                           </div>
                        </div>
                     </div>
                     <!-- Item 2 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Comment: "This is completely inappropriate..."</h6>
                           <small class="text-danger">5 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Harassment | By: User456</p>
                        <p class="mb-2">Contains offensive language and personal attacks against another user...</p>
                        <small class="text-muted mb-2">Posted: 5 hours ago</small>
                        <div class="mt-2">
                           <span class="badge badge-warning mb-3">Pending Review</span> <br>
                           <div class="btn-group gap-3 float-right" role="group">
                              <button class="btn btn-sm rounded btn-success" data-toggle="modal" data-target="#viewDetailModal">
                              <i class="fas fa-eye"></i> View
                              </button>
                              <button class="btn btn-sm rounded btn-primary">
                              <i class="fas fa-check"></i> Approve
                              </button>
                              <button class="btn btn-sm rounded btn-danger">
                              <i class="fas fa-trash"></i> Remove
                              </button>
                              <button class="btn btn-sm rounded btn-warning">
                              <i class="fas fa-ban"></i> Ban User
                              </button>
                           </div>
                        </div>
                     </div>
                     <!-- Item 3 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Post: "Promoting external services"</h6>
                           <small class="text-danger">2 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Inappropriate | By: ModeratorX</p>
                        <p class="mb-2">Attempting to promote commercial services without permission...</p>
                        <small class="text-muted mb-2">Posted: 1 day ago</small>
                        <div class="mt-2">
                           <span class="badge badge-success mb-2">Resolved</span> <br>
                           <div class="btn-group float-right" role="group">
                              <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#viewDetailModal">
                              <i class="fas fa-eye"></i> View
                              </button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <!-- Forum Settings Tab -->
         <div class="tab-pane fade" id="settings" role="tabpanel">
            <div class="card pt-3 shadow mb-4">
               <div class="card-body">
                  <form>
                     <div class="form-group">
                        <label class="font-weight-bold">Auto-Moderation</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="autoMod" checked>
                           <label class="custom-control-label" for="autoMod">Enable automatic content filtering</label>
                        </div>
                     </div>
                     <div class="form-group">
                        <label class="font-weight-bold">Post Approval</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="postApproval">
                           <label class="custom-control-label" for="postApproval">Require admin approval for new posts</label>
                        </div>
                     </div>
                     <div class="form-group">
                        <label class="font-weight-bold">Comment Moderation</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="commentMod" checked>
                           <label class="custom-control-label" for="commentMod">Enable comment moderation queue</label>
                        </div>
                     </div>
                     <div class="form-group">
                        <label for="flagThreshold">Auto-Hide Threshold</label>
                        <input type="number" class="form-control" id="flagThreshold" value="5" placeholder="Number of flags to auto-hide content">
                        <small class="form-text text-muted">Content will be automatically hidden after receiving this many flags</small>
                     </div>
                     <div class="form-group">
                        <label for="bannedWords">Banned Words/Phrases</label>
                        <textarea class="form-control" id="bannedWords" rows="4" placeholder="Enter words or phrases separated by commas"></textarea>
                        <small class="form-text text-muted">Posts containing these words will be automatically flagged</small>
                     </div>
                     <div class="form-group">
                        <label for="spamProtection">Spam Protection Level</label>
                        <select class="form-control" id="spamProtection">
                           <option>Low</option>
                           <option selected>Medium</option>
                           <option>High</option>
                           <option>Maximum</option>
                        </select>
                     </div>
                     <hr>
                     <button type="submit" class="btn btn-primary">
                     <i class="fas fa-save mr-1"></i> Save Settings
                     </button>
                     <button type="reset" class="btn btn-secondary">
                     <i class="fas fa-undo mr-1"></i> Reset
                     </button>
                  </form>
               </div>
            </div>
         </div>
      </div>
      <!-- tabs List -->
   </div>
</div>
</div>
<!-- Create Topic Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="createTopicOffcanvas" aria-labelledby="createTopicOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 id="createTopicOffcanvasLabel" class="mb-0 text-white">
         <i class="fas fa-plus-circle me-2"></i>Create New Discussion Topic
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="createTopicForm">
         <div class="row g-3">
            <div class="col-md-12">
               <label for="topicTitle" class="form-label">Topic Title <span class="text-danger">*</span></label>
               <input type="text" class="form-control" id="topicTitle" placeholder="Enter a clear, descriptive title" required>
            </div>
            <div class="col-md-6">
               <label for="topicCategory" class="form-label">Category <span class="text-danger">*</span></label>
               <select class="form-control" id="topicCategory" required>
                  <option value="">Select a category</option>
                  <option value="general">General Discussion</option>
                  <option value="academic">Academic Questions</option>
                  <option value="technical">Technical Support</option>
                  <option value="projects">Project Discussion</option>
                  <option value="announcements">Announcements (Faculty Only)</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="program" class="form-label">Program <span class="text-danger">*</span></label>
               <select class="form-control" id="program" required>
                  <option value="">Select Program</option>
                  <option value="bscs">BS Computer Science</option>
                  <option value="bsse">BS Software Engineering</option>
                  <option value="bsit">BS Information Technology</option>
                  <option value="mscs">MS Computer Science</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
               <select class="form-control" id="department" required>
                  <option value="">Select Department</option>
                  <option value="cs">Computer Science</option>
                  <option value="ee">Electrical Engineering</option>
                  <option value="bba">Business Administration</option>
                  <option value="math">Mathematics</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
               <select class="form-control" id="semester" required>
                  <option value="">Select Semester</option>
                  <option value="1">1st Semester</option>
                  <option value="2">2nd Semester</option>
                  <option value="3">3rd Semester</option>
                  <option value="4">4th Semester</option>
                  <option value="5">5th Semester</option>
                  <option value="6">6th Semester</option>
                  <option value="7">7th Semester</option>
                  <option value="8">8th Semester</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="batch" class="form-label">Batch <span class="text-danger">*</span></label>
               <select class="form-control" id="batch" required>
                  <option value="">Select Batch</option>
                  <option value="2021">Batch 2021</option>
                  <option value="2022">Batch 2022</option>
                  <option value="2023">Batch 2023</option>
                  <option value="2024">Batch 2024</option>
               </select>
            </div>
            <div class="col-md-12">
               <label for="topicDescription" class="form-label">Description <span class="text-danger">*</span></label>
               <textarea class="form-control" id="topicDescription" rows="5" placeholder="Provide details about your topic..." required></textarea>
               <small class="text-muted d-block mt-1">
               <i class="fas fa-info-circle"></i> Be clear and specific. Use proper formatting for better readability.
               </small>
            </div>
            <div class="col-md-6">
               <label for="topicTags" class="form-label">Tags (Optional)</label>
               <input type="text" class="form-control" id="topicTags" placeholder="e.g., javascript, database, algorithm">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
               <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="notifyReplies" checked>
                  <label class="form-check-label" for="notifyReplies">Notify me when someone replies</label>
               </div>
            </div>
            <div class="col-md-12">
               <div class="alert alert-info mt-3 mb-0">
                  <i class="fas fa-exclamation-circle me-1"></i>
                  <strong>Forum Guidelines:</strong> Be respectful, stay on topic, and follow academic integrity policies.
               </div>
            </div>
         </div>
      </form>
   </div>
   <div class="offcanvas-footer border-top p-3 text-end">
      <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="offcanvas">Cancel</button>
      <button type="button" class="btn btn-primary" id="submitTopic">
      <i class="fas fa-paper-plane me-1"></i> Post Topic
      </button>
   </div>
</div>
<!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Edit Role Permissions</h5>
            <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
            </button>
         </div>
         <div class="modal-body">
            <form id="editPermissionForm">
               <div class="form-group mb-4">
                  <label>Role Name</label>
                  <input type="text" class="form-control" id="roleName" readonly>
               </div>
               <div class="d-flex justify-content-between">
                  <div class="form-check">
                     <input type="checkbox" class="form-check-input" id="createPost">
                     <label class="form-check-label" for="createPost">Create Post</label>
                  </div>
                  <div class="form-check">
                     <input type="checkbox" class="form-check-input" id="editPost">
                     <label class="form-check-label" for="editPost">Edit Post</label>
                  </div>
                  <div class="form-check">
                     <input type="checkbox" class="form-check-input" id="deletePost">
                     <label class="form-check-label" for="deletePost">Delete Post</label>
                  </div>
                  <div class="form-check">
                     <input type="checkbox" class="form-check-input" id="comment">
                     <label class="form-check-label" for="comment">Comment</label>
                  </div>
                  <div class="form-check">
                     <input type="checkbox" class="form-check-input" id="moderate">
                     <label class="form-check-label" for="moderate">Moderate</label>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary">Save Changes</button>
         </div>
      </div>
   </div>
</div>
<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Add New Role</h5>
            <button type="button" class="btn-close" data-dismiss="modal">
            </button>
         </div>
         <div class="modal-body">
            <form>
               <div class="form-group mb-4">
                  <label>Role Name</label>
                  <input type="text" class="form-control" placeholder="Enter role name">
               </div>
               <div class="form-group">
                  <label>Permissions</label>
                  <div class="d-flex justify-content-between">
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" id="perm1">
                        <label class="custom-control-label" for="perm1">Create Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm2">Edit Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm3">Delete Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm4">Comment</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm5">Moderate</label>
                     </div>
                  </div>
               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Add Role</button>
         </div>
      </div>
   </div>
</div>
<!-- View Detail Modal -->
<div class="modal fade" id="viewDetailModal" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Flagged Content Details</h5>
            <button type="button" class="btn-close" data-dismiss="modal">
            </button>
         </div>
         <div class="modal-body">
            <h6 class="font-weight-bold">Post Title:</h6>
            <p>Check out this amazing offer!</p>
            <h6 class="font-weight-bold mt-3">Content:</h6>
            <p class="border p-3 bg-light">Full post content would be displayed here with all the details...</p>
            <h6 class="font-weight-bold mt-3">Flags:</h6>
            <ul>
               <li>User: JohnDoe123 - Reason: Spam - Date: 2 hours ago</li>
               <li>User: Jane456 - Reason: Spam - Date: 2 hours ago</li>
               <li>User: ModUser - Reason: Inappropriate - Date: 1 hour ago</li>
            </ul>
            <h6 class="font-weight-bold mt-3">Author:</h6>
            <p>Username: SpammerUser | Registered: 1 week ago | Total Posts: 15</p>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Approve</button>
            <button type="button" class="btn btn-danger">Remove</button>
            <button type="button" class="btn btn-warning">Ban User</button>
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
<!-- Edit Topic Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editTopicOffcanvas" aria-labelledby="editTopicOffcanvasLabel">
   <div class="offcanvas-header">
      <h5 id="editTopicOffcanvasLabel" class="mb-0 text-white">
         <i class="fas fa-pencil-alt me-2"></i>Edit Discussion Topic
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editTopicForm">
         <div class="row g-3">
            <div class="col-md-12">
               <label for="topicTitle" class="form-label">Topic Title <span class="text-danger">*</span></label>
               <input type="text" class="form-control" id="topicTitle" placeholder="Enter a clear, descriptive title" required>
            </div>
            <div class="col-md-6">
               <label for="topicCategory" class="form-label">Category <span class="text-danger">*</span></label>
               <select class="form-control" id="topicCategory" required>
                  <option value="">Select a category</option>
                  <option value="general">General Discussion</option>
                  <option value="academic">Academic Questions</option>
                  <option value="technical">Technical Support</option>
                  <option value="projects">Project Discussion</option>
                  <option value="announcements">Announcements (Faculty Only)</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="program" class="form-label">Program <span class="text-danger">*</span></label>
               <select class="form-control" id="program" required>
                  <option value="">Select Program</option>
                  <option value="bscs">BS Computer Science</option>
                  <option value="bsse">BS Software Engineering</option>
                  <option value="bsit">BS Information Technology</option>
                  <option value="mscs">MS Computer Science</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
               <select class="form-control" id="department" required>
                  <option value="">Select Department</option>
                  <option value="cs">Computer Science</option>
                  <option value="ee">Electrical Engineering</option>
                  <option value="bba">Business Administration</option>
                  <option value="math">Mathematics</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
               <select class="form-control" id="semester" required>
                  <option value="">Select Semester</option>
                  <option value="1">1st Semester</option>
                  <option value="2">2nd Semester</option>
                  <option value="3">3rd Semester</option>
                  <option value="4">4th Semester</option>
                  <option value="5">5th Semester</option>
                  <option value="6">6th Semester</option>
                  <option value="7">7th Semester</option>
                  <option value="8">8th Semester</option>
               </select>
            </div>
            <div class="col-md-6">
               <label for="batch" class="form-label">Batch <span class="text-danger">*</span></label>
               <select class="form-control" id="batch" required>
                  <option value="">Select Batch</option>
                  <option value="2021">Batch 2021</option>
                  <option value="2022">Batch 2022</option>
                  <option value="2023">Batch 2023</option>
                  <option value="2024">Batch 2024</option>
               </select>
            </div>
            <div class="col-md-12">
               <label for="topicDescription" class="form-label">Description <span class="text-danger">*</span></label>
               <textarea class="form-control" id="topicDescription" rows="5" placeholder="Provide details about your topic..." required></textarea>
               <small class="text-muted d-block mt-1">
               <i class="fas fa-info-circle"></i> Be clear and specific. Use proper formatting for better readability.
               </small>
            </div>
            <div class="col-md-6">
               <label for="topicTags" class="form-label">Tags (Optional)</label>
               <input type="text" class="form-control" id="topicTags" placeholder="e.g., javascript, database, algorithm">
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
               <div class="form-check">
                  <input type="checkbox" class="form-check-input" id="notifyReplies" checked>
                  <label class="form-check-label" for="notifyReplies">Notify me when someone replies</label>
               </div>
            </div>
            <div class="col-md-12">
               <div class="alert alert-info mt-3 mb-0">
                  <i class="fas fa-exclamation-circle me-1"></i>
                  <strong>Forum Guidelines:</strong> Be respectful, stay on topic, and follow academic integrity policies.
               </div>
            </div>
         </div>
      </form>
   </div>
   <div class="offcanvas-footer border-top p-3 text-end">
      <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="offcanvas">Cancel</button>
      <button type="button" class="btn btn-primary" id="updateTopicBtn">
      <i class="fas fa-paper-plane me-1"></i> Update Topic
      </button>
   </div>
</div>
@endsection
<script>
   document.addEventListener('DOMContentLoaded', function() {
       // Search functionality
       document.getElementById('searchInput').addEventListener('keyup', function(e) {
           const searchTerm = e.target.value.toLowerCase();
           const rows = document.querySelectorAll('tbody tr');

           rows.forEach(row => {
               const text = row.textContent.toLowerCase();
               row.style.display = text.includes(searchTerm) ? '' : 'none';
           });
   });

   // Category filter
   document.getElementById('categoryFilter').addEventListener('change', function() {
       const category = this.value.toLowerCase();
       const rows = document.querySelectorAll('tbody tr');

       if (category === '') {
           rows.forEach(row => row.style.display = '');
           return;
       }

       rows.forEach(row => {
           const badge = row.querySelector('.badge');
           if (badge && badge.textContent.toLowerCase().includes(category)) {
               row.style.display = '';
           } else {
               row.style.display = 'none';
           }
       });
   });

   // Clear filters
   document.getElementById('clearFilters').addEventListener('click', function() {
       document.getElementById('searchInput').value = '';
       document.getElementById('categoryFilter').value = '';
       document.getElementById('sortFilter').value = 'recent';
       document.querySelectorAll('tbody tr').forEach(row => row.style.display = '');
   });

   // Modal functionality
   const createTopicModal = document.getElementById('createTopicModal');
   const createTopicBtn = document.querySelector('[data-target="#createTopicModal"]');

   if (createTopicBtn && createTopicModal) {
       createTopicBtn.addEventListener('click', function() {
           createTopicModal.style.display = 'block';
           createTopicModal.classList.add('show');
           document.body.classList.add('modal-open');

           let backdrop = document.querySelector('.modal-backdrop');
           if (!backdrop) {
               backdrop = document.createElement('div');
               backdrop.className = 'modal-backdrop fade show';
               document.body.appendChild(backdrop);
           }
       });
   }

   // Close modal
   document.querySelectorAll('[data-dismiss="modal"]').forEach(function(btn) {
       btn.addEventListener('click', function() {
           const modal = this.closest('.modal');
           if (modal) {
               modal.style.display = 'none';
               modal.classList.remove('show');
               document.body.classList.remove('modal-open');

               const backdrop = document.querySelector('.modal-backdrop');
               if (backdrop) backdrop.remove();
           }
       });
   });

   // Submit topic
   document.getElementById('submitTopic').addEventListener('click', function() {
       const form = document.getElementById('createTopicForm');
       const title = document.getElementById('topicTitle').value.trim();
       const category = document.getElementById('topicCategory').value;
       const description = document.getElementById('topicDescription').value.trim();

       if (!title || !category || !description) {
           alert('Please fill in all required fields!');
           return;
       }

       alert('Topic "' + title + '" created successfully!\n\nYou will receive notifications when someone replies.');

       // Close modal
       createTopicModal.style.display = 'none';
       createTopicModal.classList.remove('show');
       document.body.classList.remove('modal-open');

       const backdrop = document.querySelector('.modal-backdrop');
       if (backdrop) backdrop.remove();

       // Reset form
       form.reset();
   });
   });
</script>
<script>
   // Tab switching functionality
      document.addEventListener('DOMContentLoaded', function() {
      // Tab click handlers
      const tabLinks = document.querySelectorAll('#forumTab .nav-link');
      const tabPanes = document.querySelectorAll('.tab-pane');

      tabLinks.forEach(function(link) {
          link.addEventListener('click', function(e) {
              e.preventDefault();

              // Remove active class from all tabs
              tabLinks.forEach(function(l) {
                  l.classList.remove('active');
              });
              tabPanes.forEach(function(p) {
                  p.classList.remove('show', 'active');
              });

              // Add active class to clicked tab
              this.classList.add('active');

              // Show corresponding content
              const targetId = this.getAttribute('href');
              const targetPane = document.querySelector(targetId);
              if (targetPane) {
                  targetPane.classList.add('show', 'active');
              }
          });
      });

      // Action button handlers
      document.querySelectorAll('.btn-success').forEach(function(btn) {
          if (btn.innerHTML.includes('Approve')) {
              btn.addEventListener('click', function() {
                  if (confirm('Are you sure you want to approve this content?')) {
                  alert('Content approved successfully!');
                  this.closest('.list-group-item').style.opacity = '0.5';
                  }
              });
          }
      });

      document.querySelectorAll('.btn-danger').forEach(function(btn) {
          if (btn.innerHTML.includes('Remove')) {
              btn.addEventListener('click', function() {
                  if (confirm('Are you sure you want to remove this content?')) {
                  alert('Content removed successfully!');
                  this.closest('.list-group-item').remove();
                  }
              });
          }
      });

      document.querySelectorAll('.btn-warning').forEach(function(btn) {
          if (btn.innerHTML.includes('Ban User')) {
              btn.addEventListener('click', function() {
                  if (confirm('Are you sure you want to ban this user?')) {
                  alert('User has been banned!');
                  this.closest('.list-group-item').style.backgroundColor = '#f8d7da';
                  }
              });
          }
      });

      // Permission checkbox handlers
      document.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
          if (!checkbox.disabled) {
              checkbox.addEventListener('change', function() {
                  alert('Permission updated successfully!');
              });
          }
      });

      // Add Role Modal functionality
      const addRoleBtn = document.querySelector('[data-target="#addRoleModal"]');
      const addRoleModal = document.getElementById('addRoleModal');
      const addRoleSubmit = addRoleModal ? addRoleModal.querySelector('.btn-primary') : null;

      if (addRoleBtn && addRoleModal) {
          addRoleBtn.addEventListener('click', function() {
              addRoleModal.style.display = 'block';
              addRoleModal.classList.add('show');
              document.body.classList.add('modal-open');

              // Add backdrop
              let backdrop = document.querySelector('.modal-backdrop');
              if (!backdrop) {
                  backdrop = document.createElement('div');
                  backdrop.className = 'modal-backdrop fade show';
                  document.body.appendChild(backdrop);
              }
          });
      }

      // Close modal handlers
      document.querySelectorAll('[data-dismiss="modal"]').forEach(function(closeBtn) {
          closeBtn.addEventListener('click', function() {
              const modal = this.closest('.modal');
              if (modal) {
                  modal.style.display = 'none';
                  modal.classList.remove('show');
                  document.body.classList.remove('modal-open');

                  const backdrop = document.querySelector('.modal-backdrop');
                  if (backdrop) {
                  backdrop.remove();
                  }
              }
          });
      });

      // Add Role Submit
      if (addRoleSubmit) {
          addRoleSubmit.addEventListener('click', function() {
              const roleName = addRoleModal.querySelector('input[type="text"]').value;
              if (roleName.trim() === '') {
                  alert('Please enter a role name!');
                  return;
              }

              alert('Role "' + roleName + '" added successfully!');

              // Close modal
              addRoleModal.style.display = 'none';
              addRoleModal.classList.remove('show');
              document.body.classList.remove('modal-open');

              const backdrop = document.querySelector('.modal-backdrop');
              if (backdrop) {
                  backdrop.remove();
              }

              // Reset form
              addRoleModal.querySelector('form').reset();
          });
      }

      // View Detail Modal functionality
      document.querySelectorAll('[data-target="#viewDetailModal"]').forEach(function(btn) {
          btn.addEventListener('click', function() {
              const modal = document.getElementById('viewDetailModal');
              if (modal) {
                  modal.style.display = 'block';
                  modal.classList.add('show');
                  document.body.classList.add('modal-open');

                  let backdrop = document.querySelector('.modal-backdrop');
                  if (!backdrop) {
                  backdrop = document.createElement('div');
                  backdrop.className = 'modal-backdrop fade show';
                  document.body.appendChild(backdrop);
                  }
              }
          });
      });

      // Settings form submission
      const settingsForm = document.querySelector('#settings form');
      if (settingsForm) {
          settingsForm.addEventListener('submit', function(e) {
              e.preventDefault();
              alert('Settings saved successfully!');
          });
      }
      });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  <!-- sweetalert link -->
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
