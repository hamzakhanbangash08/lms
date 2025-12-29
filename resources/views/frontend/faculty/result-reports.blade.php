@extends('frontend.layouts.main_master')
@section('content')

<div class="content-body">
   <div class="container-fluid py-3">
      <div class="d-flex justify-content-between align-items-center mb-3">
         <h4 class="heading mb-0">Result Reports</h4>
         <div class="d-flex align-items-center gap-2">
            <button class="btn btn-secondary btn-sm" onclick="printReport('result1')">
               <i class="fas fa-print me-1"></i> Print Result Summary
            </button>
            <button class="btn btn-primary btn-sm" onclick="printReport('result2')">
               <i class="fas fa-print me-1"></i> Print Student Results
            </button>
            <button class="btn btn-success btn-sm" onclick="exportToCSV('result1')">
               <i class="fas fa-download me-1"></i> Export Summary
            </button>
            <button class="btn btn-info btn-sm" onclick="exportToCSV('result2')">
               <i class="fas fa-download me-1"></i> Export Results
            </button>
         </div>
      </div>
      <div class="card shadow-sm rounded-3">
         <div class="card-body">
            <!-- Report Tabs -->
            <ul class="nav nav-tabs" id="resultTabs" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="result1-tab" data-bs-toggle="tab" data-bs-target="#result1" type="button" role="tab">
                     Result Summary: Course Performance
                  </button>
               </li>
               <li class="nav-item" role="presentation">
                  <button class="nav-link" id="result2-tab" data-bs-toggle="tab" data-bs-target="#result2" type="button" role="tab">
                     Student Results: Individual Performance
                  </button>
               </li>
            </ul>
            <div class="tab-content pt-3">
               <!-- RESULT 1: Course Performance Summary -->
               <div class="tab-pane fade show active" id="result1" role="tabpanel">
                  <div class="row mb-3">
                     <div class="col-md-2">
                        <select class="form-select" id="dept-filter-r1">
                           <option value="">All Departments</option>
                           <option value="Computer Science">Computer Science</option>
                           <option value="Mathematics">Mathematics</option>
                           <option value="Physics">Physics</option>
                           <option value="Engineering">Engineering</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="program-filter-r1">
                           <option value="">All Programs</option>
                           <option value="Bachelor">Bachelor</option>
                           <option value="MS">MS</option>
                           <option value="DAE">DAE</option>
                           <option value="Technical/Skill Course">Technical/Skill Course</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="batch-filter-r1">
                           <option value="">All Batches</option>
                           <option value="2019-2023">2019-2023</option>
                           <option value="2020-2024">2020-2024</option>
                           <option value="2018-2022">2018-2022</option>
                           <option value="2017-2021">2017-2021</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="semester-filter-r1">
                           <option value="">All Semesters</option>
                           <option value="1st Semester">1st Semester</option>
                           <option value="2nd Semester">2nd Semester</option>
                           <option value="3rd Semester">3rd Semester</option>
                           <option value="4th Semester">4th Semester</option>
                           <option value="5th Semester">5th Semester</option>
                           <option value="6th Semester">6th Semester</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="exam-type-filter-r1">
                           <option value="">All Exam Types</option>
                           <option value="Mid Term">Mid Term</option>
                           <option value="Final Term">Final Term</option>
                           <option value="Sessional">Sessional</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <input type="date" class="form-control" id="exam-date-r1" placeholder="Exam Date">
                     </div>
                  </div>
                  <div class="table-responsive active-projects">
                     <table class="table table-bordered table-striped" id="result1-table">
                        <thead class="thead-bgBlack">
                           <tr>
                              <th>Course Name</th>
                              <th>Course Code</th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Batch</th>
                              <th>Semester</th>
                              <th>Exam Type</th>
                              <th>Exam Date</th>
                              <th>Total Students</th>
                              <th>Appeared</th>
                              <th>Passed</th>
                              <th>Failed</th>
                              <th>Pass %</th>
                              <th>Average Marks</th>
                              <th>Highest Marks</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           // Static data for Result Summary
                           $courseResults = [
                              ['Programming Fundamentals', 'CS-101', 'Computer Science', 'Bachelor', '2019-2023', '1st Semester', 'Final Term', '2024-01-20', 45, 42, 38, 4, 90.5, 78.5, 95],
                              ['Mathematics I', 'CS-111', 'Computer Science', 'Bachelor', '2020-2024', '1st Semester', 'Mid Term', '2024-01-15', 50, 48, 35, 13, 72.9, 65.2, 88],
                              ['Data Structures', 'CS-201', 'Computer Science', 'MS', '2018-2022', '2nd Semester', 'Final Term', '2024-01-25', 35, 33, 30, 3, 90.9, 82.1, 98],
                              ['Calculus III', 'MATH-301', 'Mathematics', 'DAE', '2017-2021', '3rd Semester', 'Sessional', '2024-01-18', 28, 26, 20, 6, 76.9, 68.4, 85],
                              ['Quantum Physics', 'PHY-501', 'Physics', 'Bachelor', '2019-2023', '5th Semester', 'Final Term', '2024-01-22', 32, 30, 28, 2, 93.3, 84.7, 96],
                              ['Database Systems', 'CS-301', 'Computer Science', 'Technical/Skill Course', '2020-2024', '3rd Semester', 'Mid Term', '2024-01-16', 40, 38, 32, 6, 84.2, 75.8, 92],
                              ['Engineering Mathematics', 'ENG-201', 'Engineering', 'Bachelor', '2018-2022', '2nd Semester', 'Final Term', '2024-01-24', 55, 52, 45, 7, 86.5, 77.3, 94]
                           ];
                           
                           foreach($courseResults as $index => $row) {
                              $passPercentage = $row[12];
                              $rowClass = '';
                              if ($passPercentage >= 90) $rowClass = 'table-success';
                              elseif ($passPercentage >= 75) $rowClass = 'table-info';
                              elseif ($passPercentage < 60) $rowClass = 'table-danger';
                              
                              echo "<tr class='result1-row {$rowClass}' data-dept='{$row[2]}' data-program='{$row[3]}' data-batch='{$row[4]}' data-semester='{$row[5]}' data-exam-type='{$row[6]}' data-exam-date='{$row[7]}'>";
                              foreach($row as $cell) {
                                 echo "<td>{$cell}</td>";
                              }
                              echo "<td>
                                       <div class=\"dropdown\">
                                          <div class=\"btn-link show\" data-bs-toggle=\"dropdown\" style=\"cursor:pointer;\" aria-expanded=\"true\">
                                             <svg width=\"24\" height=\"24\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
                                                <path d=\"M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z\" stroke=\"#737B8B\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></path>
                                             </svg>
                                          </div>
                                          <ul class=\"dropdown-menu\">
                                             <li><a class=\"dropdown-item\" href=\"#\" onclick=\"viewCourseStudents('{$row[0]}', '{$row[1]}')\"><i class=\"fas fa-eye me-1\"></i> View</a></li>
                                             <li><a class=\"dropdown-item\" href=\"#\" onclick=\"printCourseReport('{$row[0]}', '{$row[1]}')\"><i class=\"fas fa-print me-1\"></i> Print</a></li>
                                          </ul>
                                       </div>
                                    </td>";
                              echo "</tr>";
                           }
                           ?>
                        </tbody>
                     </table>
                  </div>
               </div>
               
               <!-- RESULT 2: Individual Student Results -->
               <div class="tab-pane fade" id="result2" role="tabpanel">
                  <div class="row mb-3">
                     <div class="col-md-2">
                        <select class="form-select" id="dept-filter-r2">
                           <option value="">All Departments</option>
                           <option value="Computer Science">Computer Science</option>
                           <option value="Mathematics">Mathematics</option>
                           <option value="Physics">Physics</option>
                           <option value="Engineering">Engineering</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="program-filter-r2">
                           <option value="">All Programs</option>
                           <option value="BSCS">BSCS</option>
                           <option value="BS Math">BS Math</option>
                           <option value="BS Physics">BS Physics</option>
                           <option value="BS Engineering">BS Engineering</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="batch-filter-r2">
                           <option value="">All Batches</option>
                           <option value="2023">2023</option>
                           <option value="2022">2022</option>
                           <option value="2021">2021</option>
                           <option value="2020">2020</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="grade-filter-r2">
                           <option value="">All Grades</option>
                           <option value="A+">A+</option>
                           <option value="A">A</option>
                           <option value="B+">B+</option>
                           <option value="B">B</option>
                           <option value="C+">C+</option>
                           <option value="C">C</option>
                           <option value="D">D</option>
                           <option value="F">F</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <select class="form-select" id="status-filter-r2">
                           <option value="">All Status</option>
                           <option value="Pass">Pass</option>
                           <option value="Fail">Fail</option>
                           <option value="Absent">Absent</option>
                        </select>
                     </div>
                     <div class="col-md-2">
                        <input type="number" class="form-control" id="min-marks-r2" placeholder="Min Marks" min="0" max="100">
                     </div>
                  </div>
                  <div class="table-responsive active-projects">
                     <table class="table table-bordered table-striped" id="result2-table">
                        <thead class="thead-bgBlack">
                           <tr>
                              <th>Student Name</th>
                              <th>Roll No</th>
                              <th>Batch</th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Course</th>
                              <th>Course Code</th>
                              <th>Semester</th>
                              <th>Exam Type</th>
                              <th>Total Marks</th>
                              <th>Obtained Marks</th>
                              <th>Percentage</th>
                              <th>Grade</th>
                              <th>Status</th>
                              <th>Remarks</th>
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           // Static data for Individual Results
                           $studentResults = [
                              ['Ahmed Ali Khan', 'CS-2021-001', '2023', 'Computer Science', 'BSCS', 'Programming Fundamentals', 'CS-101', '1st Semester', 'Final Term', 100, 85, 85.0, 'A', 'Pass', 'Excellent'],
                              ['Fatima Noor', 'CS-2021-002', '2023', 'Computer Science', 'BSCS', 'Programming Fundamentals', 'CS-101', '1st Semester', 'Final Term', 100, 78, 78.0, 'B+', 'Pass', 'Good'],
                              ['Hassan Ahmed', 'CS-2021-003', '2022', 'Computer Science', 'BSCS', 'Data Structures', 'CS-201', '2nd Semester', 'Final Term', 100, 92, 92.0, 'A+', 'Pass', 'Outstanding'],
                              ['Ayesha Malik', 'CS-2021-004', '2022', 'Computer Science', 'BSCS', 'Data Structures', 'CS-201', '2nd Semester', 'Final Term', 100, 45, 45.0, 'F', 'Fail', 'Need Improvement'],
                              ['Omar Sheikh', 'CS-2021-005', '2021', 'Computer Science', 'BSCS', 'Database Systems', 'CS-301', '3rd Semester', 'Mid Term', 50, 42, 84.0, 'A', 'Pass', 'Very Good'],
                              ['Sara Ahmad', 'MATH-2022-001', '2022', 'Mathematics', 'BS Math', 'Calculus III', 'MATH-301', '3rd Semester', 'Sessional', 25, 22, 88.0, 'A', 'Pass', 'Excellent'],
                              ['Ali Hassan', 'PHY-2021-001', '2021', 'Physics', 'BS Physics', 'Quantum Physics', 'PHY-501', '5th Semester', 'Final Term', 100, 96, 96.0, 'A+', 'Pass', 'Outstanding'],
                              ['Zainab Ali', 'CS-2020-001', '2020', 'Computer Science', 'BSCS', 'Programming Fundamentals', 'CS-101', '1st Semester', 'Mid Term', 50, 0, 0.0, 'F', 'Absent', 'Absent'],
                              ['Muhammad Usman', 'ENG-2022-001', '2022', 'Engineering', 'BS Engineering', 'Engineering Mathematics', 'ENG-201', '2nd Semester', 'Final Term', 100, 72, 72.0, 'B', 'Pass', 'Satisfactory'],
                              ['Khadija Bibi', 'CS-2021-006', '2023', 'Computer Science', 'BSCS', 'Mathematics I', 'CS-111', '1st Semester', 'Mid Term', 50, 35, 70.0, 'B', 'Pass', 'Good']
                           ];
                           
                           foreach($studentResults as $row) {
                              $status = $row[13];
                              $grade = $row[12];
                              $rowClass = '';
                              if ($status === 'Fail' || $status === 'Absent') $rowClass = 'table-danger';
                              elseif ($grade === 'A+' || $grade === 'A') $rowClass = 'table-success';
                              elseif ($grade === 'B+' || $grade === 'B') $rowClass = 'table-info';
                              
                              echo "<tr class='result2-row {$rowClass}' data-dept='{$row[3]}' data-program='{$row[4]}' data-batch='{$row[2]}' data-grade='{$row[12]}' data-status='{$row[13]}' data-marks='{$row[10]}'>";
                              foreach($row as $cell) {
                                 echo "<td>{$cell}</td>";
                              }
                              echo "<td>
                                       <div class=\"dropdown\">
                                          <div class=\"btn-link show\" data-bs-toggle=\"dropdown\" style=\"cursor:pointer;\" aria-expanded=\"true\">
                                             <svg width=\"24\" height=\"24\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\">
                                                <path d=\"M12 13a1 1 0 100-2 1 1 0 000 2zM19 13a1 1 0 100-2 1 1 0 000 2zM5 13a1 1 0 100-2 1 1 0 000 2z\" stroke=\"#737B8B\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\"></path>
                                             </svg>
                                          </div>
                                          <ul class=\"dropdown-menu\">
                                             <li><a class=\"dropdown-item\" href=\"#\" onclick=\"viewStudentCourses('{$row[0]}', '{$row[1]}')\"><i class=\"fas fa-eye me-1\"></i> View</a></li>
                                             <li><a class=\"dropdown-item\" href=\"#\" onclick=\"printStudentReport('{$row[0]}', '{$row[1]}')\"><i class=\"fas fa-print me-1\"></i> Print</a></li>
                                          </ul>
                                       </div>
                                    </td>";
                              echo "</tr>";
                           }
                           ?>
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<!-- Added Modal for Course Students View -->
<div class="modal fade" id="courseStudentsModal" tabindex="-1" aria-labelledby="courseStudentsModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="courseStudentsModalLabel">Course Students Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div id="courseStudentsContent">
               <!-- Content will be loaded here -->
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="printModalContent('courseStudentsContent')">
               <i class="fas fa-print"></i> Print
            </button>
         </div>
      </div>
   </div>
</div>

<!-- Added Modal for Student Courses View -->
<div class="modal fade" id="studentCoursesModal" tabindex="-1" aria-labelledby="studentCoursesModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="studentCoursesModalLabel">Student Course Results</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
         </div>
         <div class="modal-body">
            <div id="studentCoursesContent">
               <!-- Content will be loaded here -->
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="printModalContent('studentCoursesContent')">
               <i class="fas fa-print"></i> Print
            </button>
         </div>
      </div>
   </div>
</div>

<script>
   function applyResult1Filters() {
      const dept = document.getElementById('dept-filter-r1').value;
      const program = document.getElementById('program-filter-r1').value;
      const batch = document.getElementById('batch-filter-r1').value;
      const semester = document.getElementById('semester-filter-r1').value;
      const examType = document.getElementById('exam-type-filter-r1').value;
      const examDate = document.getElementById('exam-date-r1').value;
      
      const rows = document.querySelectorAll('.result1-row');
      rows.forEach(row => {
         let show = true;
         
         if (dept && row.dataset.dept !== dept) show = false;
         if (program && row.dataset.program !== program) show = false;
         if (batch && row.dataset.batch !== batch) show = false;
         if (semester && row.dataset.semester !== semester) show = false;
         if (examType && row.dataset.examType !== examType) show = false;
         if (examDate && row.dataset.examDate !== examDate) show = false;
         
         row.style.display = show ? '' : 'none';
      });
   }
   
   function applyResult2Filters() {
      const dept = document.getElementById('dept-filter-r2').value;
      const program = document.getElementById('program-filter-r2').value;
      const batch = document.getElementById('batch-filter-r2').value;
      const grade = document.getElementById('grade-filter-r2').value;
      const status = document.getElementById('status-filter-r2').value;
      const minMarks = document.getElementById('min-marks-r2').value;
      
      const rows = document.querySelectorAll('.result2-row');
      rows.forEach(row => {
         let show = true;
         
         if (dept && row.dataset.dept !== dept) show = false;
         if (program && row.dataset.program !== program) show = false;
         if (batch && row.dataset.batch !== batch) show = false;
         if (grade && row.dataset.grade !== grade) show = false;
         if (status && row.dataset.status !== status) show = false;
         if (minMarks && parseFloat(row.dataset.marks) < parseFloat(minMarks)) show = false;
         
         row.style.display = show ? '' : 'none';
      });
   }
   
   function printReport(reportType) {
      const printWindow = window.open('', '_blank');
      let content = '';
      
      if (reportType === 'result1') {
         const table = document.getElementById('result1-table');
         content = `
            <html>
            <head>
               <title>Course Performance Summary Report</title>
               <style>
                  body { font-family: Arial, sans-serif; margin: 20px; }
                  .header { text-align: center; margin-bottom: 30px; }
                  .university-name { font-size: 24px; font-weight: bold; color: #2c3e50; }
                  .report-title { font-size: 18px; margin-top: 10px; color: #34495e; }
                  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                  th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
                  th { background-color: #f8f9fa; font-weight: bold; }
                  .table-success { background-color: #d4edda; }
                  .table-info { background-color: #d1ecf1; }
                  .table-danger { background-color: #f8d7da; }
                  .print-date { text-align: right; margin-top: 20px; font-size: 12px; }
               </style>
            </head>
            <body>
               <div class="header">
                  <div class="university-name">Pakistani University</div>
                  <div class="report-title">Course Performance Summary Report</div>
               </div>
               ${table.outerHTML}
               <div class="print-date">Generated on: ${new Date().toLocaleDateString()}</div>
            </body>
            </html>
         `;
      } else {
         const table = document.getElementById('result2-table');
         content = `
            <html>
            <head>
               <title>Individual Student Results Report</title>
               <style>
                  body { font-family: Arial, sans-serif; margin: 20px; }
                  .header { text-align: center; margin-bottom: 30px; }
                  .university-name { font-size: 24px; font-weight: bold; color: #2c3e50; }
                  .report-title { font-size: 18px; margin-top: 10px; color: #34495e; }
                  table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                  th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 11px; }
                  th { background-color: #f8f9fa; font-weight: bold; }
                  .table-success { background-color: #d4edda; }
                  .table-info { background-color: #d1ecf1; }
                  .table-danger { background-color: #f8d7da; }
                  .print-date { text-align: right; margin-top: 20px; font-size: 12px; }
               </style>
            </head>
            <body>
               <div class="header">
                  <div class="university-name">Pakistani University</div>
                  <div class="report-title">Individual Student Results Report</div>
               </div>
               ${table.outerHTML}
               <div class="print-date">Generated on: ${new Date().toLocaleDateString()}</div>
            </body>
            </html>
         `;
      }
      
      printWindow.document.write(content);
      printWindow.document.close();
      printWindow.print();
   }
   
   function exportToCSV(reportType) {
      let csv = '';
      let filename = '';
      
      if (reportType === 'result1') {
         const table = document.getElementById('result1-table');
         filename = 'course_performance_summary.csv';
         
         // Get headers
         const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent);
         csv += headers.join(',') + '\n';
         
         // Get visible rows
         const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none');
         rows.forEach(row => {
            const cells = Array.from(row.cells).map(cell => `"${cell.textContent}"`);
            csv += cells.join(',') + '\n';
         });
      } else {
         const table = document.getElementById('result2-table');
         filename = 'individual_student_results.csv';
         
         // Get headers
         const headers = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent);
         csv += headers.join(',') + '\n';
         
         // Get visible rows
         const rows = Array.from(table.querySelectorAll('tbody tr')).filter(row => row.style.display !== 'none');
         rows.forEach(row => {
            const cells = Array.from(row.cells).map(cell => `"${cell.textContent}"`);
            csv += cells.join(',') + '\n';
         });
      }
      
      // Download CSV
      const blob = new Blob([csv], { type: 'text/csv' });
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = filename;
      a.click();
      window.URL.revokeObjectURL(url);
   }
   
   const courseStudentsData = {
      'Programming Fundamentals': [
         {name: 'Ahmed Ali Khan', rollNo: 'CS-2021-001', totalMarks: 100, obtainedMarks: 85, percentage: 85.0, grade: 'A', status: 'Pass'},
         {name: 'Fatima Noor', rollNo: 'CS-2021-002', totalMarks: 100, obtainedMarks: 78, percentage: 78.0, grade: 'B+', status: 'Pass'},
         {name: 'Zainab Ali', rollNo: 'CS-2020-001', totalMarks: 100, obtainedMarks: 0, percentage: 0.0, grade: 'F', status: 'Absent'},
         {name: 'Hassan Raza', rollNo: 'CS-2021-007', totalMarks: 100, obtainedMarks: 92, percentage: 92.0, grade: 'A+', status: 'Pass'},
         {name: 'Aisha Khan', rollNo: 'CS-2021-008', totalMarks: 100, obtainedMarks: 67, percentage: 67.0, grade: 'B', status: 'Pass'}
      ],
      'Data Structures': [
         {name: 'Hassan Ahmed', rollNo: 'CS-2021-003', totalMarks: 100, obtainedMarks: 92, percentage: 92.0, grade: 'A+', status: 'Pass'},
         {name: 'Ayesha Malik', rollNo: 'CS-2021-004', totalMarks: 100, obtainedMarks: 45, percentage: 45.0, grade: 'F', status: 'Fail'},
         {name: 'Ali Raza', rollNo: 'CS-2021-009', totalMarks: 100, obtainedMarks: 88, percentage: 88.0, grade: 'A', status: 'Pass'},
         {name: 'Sara Bibi', rollNo: 'CS-2021-010', totalMarks: 100, obtainedMarks: 73, percentage: 73.0, grade: 'B', status: 'Pass'}
      ]
   };

   const studentCoursesData = {
      'Ahmed Ali Khan': [
         {course: 'Programming Fundamentals', courseCode: 'CS-101', totalMarks: 100, obtainedMarks: 85, percentage: 85.0, grade: 'A', status: 'Pass'},
         {course: 'Mathematics I', courseCode: 'CS-111', totalMarks: 50, obtainedMarks: 42, percentage: 84.0, grade: 'A', status: 'Pass'},
         {course: 'English', courseCode: 'ENG-101', totalMarks: 100, obtainedMarks: 78, percentage: 78.0, grade: 'B+', status: 'Pass'}
      ],
      'Hassan Ahmed': [
         {course: 'Data Structures', courseCode: 'CS-201', totalMarks: 100, obtainedMarks: 92, percentage: 92.0, grade: 'A+', status: 'Pass'},
         {course: 'Database Systems', courseCode: 'CS-301', totalMarks: 100, obtainedMarks: 88, percentage: 88.0, grade: 'A', status: 'Pass'},
         {course: 'Software Engineering', courseCode: 'CS-401', totalMarks: 100, obtainedMarks: 85, percentage: 85.0, grade: 'A', status: 'Pass'}
      ]
   };

   function viewCourseStudents(courseName, courseCode) {
      const students = courseStudentsData[courseName] || [];
      
      let content = `
         <div class="mb-3">
            <h6><strong>Course:</strong> ${courseName} (${courseCode})</h6>
            <p class="text-muted">Total Students: ${students.length}</p>
         </div>
         <div class="table-responsive">
            <table class="table table-bordered table-striped">
               <thead class="thead-bgBlack">
                  <tr>
                     <th>Student Name</th>
                     <th>Roll No</th>
                     <th>Total Marks</th>
                     <th>Obtained Marks</th>
                     <th>Percentage</th>
                     <th>Grade</th>
                     <th>Status</th>
                  </tr>
               </thead>
               <tbody>
      `;
      
      students.forEach(student => {
         const rowClass = student.status === 'Fail' || student.status === 'Absent' ? 'table-danger' : 
                         student.grade === 'A+' || student.grade === 'A' ? 'table-success' : 'table-info';
         
         content += `
            <tr class="${rowClass}">
               <td>${student.name}</td>
               <td>${student.rollNo}</td>
               <td>${student.totalMarks}</td>
               <td>${student.obtainedMarks}</td>
               <td>${student.percentage}%</td>
               <td>${student.grade}</td>
               <td>${student.status}</td>
            </tr>
         `;
      });
      
      content += `
               </tbody>
            </table>
         </div>
      `;
      
      document.getElementById('courseStudentsContent').innerHTML = content;
      document.getElementById('courseStudentsModalLabel').textContent = `${courseName} - Students Results`;
      
      const modal = new bootstrap.Modal(document.getElementById('courseStudentsModal'));
      modal.show();
   }

   function viewStudentCourses(studentName, rollNo) {
      const courses = studentCoursesData[studentName] || [];
      
      let content = `
         <div class="mb-3">
            <h6><strong>Student:</strong> ${studentName} (${rollNo})</h6>
            <p class="text-muted">Total Courses: ${courses.length}</p>
         </div>
         <div class="table-responsive">
            <table class="table table-bordered table-striped">
               <thead class="thead-bgBlack">
                  <tr>
                     <th>Course Name</th>
                     <th>Course Code</th>
                     <th>Total Marks</th>
                     <th>Obtained Marks</th>
                     <th>Percentage</th>
                     <th>Grade</th>
                     <th>Status</th>
                  </tr>
               </thead>
               <tbody>
      `;
      
      courses.forEach(course => {
         const rowClass = course.status === 'Fail' || course.status === 'Absent' ? 'table-danger' : 
                         course.grade === 'A+' || course.grade === 'A' ? 'table-success' : 'table-info';
         
         content += `
            <tr class="${rowClass}">
               <td>${course.course}</td>
               <td>${course.courseCode}</td>
               <td>${course.totalMarks}</td>
               <td>${course.obtainedMarks}</td>
               <td>${course.percentage}%</td>
               <td>${course.grade}</td>
               <td>${course.status}</td>
            </tr>
         `;
      });
      
      content += `
               </tbody>
            </table>
         </div>
      `;
      
      document.getElementById('studentCoursesContent').innerHTML = content;
      document.getElementById('studentCoursesModalLabel').textContent = `${studentName} - Course Results`;
      
      const modal = new bootstrap.Modal(document.getElementById('studentCoursesModal'));
      modal.show();
   }

   function printCourseReport(courseName, courseCode) {
      viewCourseStudents(courseName, courseCode);
      setTimeout(() => {
         printModalContent('courseStudentsContent');
      }, 500);
   }

   function printStudentReport(studentName, rollNo) {
      viewStudentCourses(studentName, rollNo);
      setTimeout(() => {
         printModalContent('studentCoursesContent');
      }, 500);
   }

   function printModalContent(contentId) {
      const content = document.getElementById(contentId).innerHTML;
      const printWindow = window.open('', '_blank');
      
      const printContent = `
         <html>
         <head>
            <title>Result Report</title>
            <style>
               body { font-family: Arial, sans-serif; margin: 20px; }
               .header { text-align: center; margin-bottom: 30px; }
               .university-name { font-size: 24px; font-weight: bold; color: #2c3e50; }
               .report-title { font-size: 18px; margin-top: 10px; color: #34495e; }
               table { width: 100%; border-collapse: collapse; margin-top: 20px; }
               th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
               th { background-color: #f8f9fa; font-weight: bold; }
               .table-success { background-color: #d4edda; }
               .table-info { background-color: #d1ecf1; }
               .table-danger { background-color: #f8d7da; }
               .print-date { text-align: right; margin-top: 20px; font-size: 12px; }
               h6 { margin-bottom: 10px; }
               .text-muted { color: #6c757d; }
            </style>
         </head>
         <body>
            <div class="header">
               <div class="university-name">Pakistani University</div>
               <div class="report-title">Detailed Result Report</div>
            </div>
            ${content}
            <div class="print-date">Generated on: ${new Date().toLocaleDateString()}</div>
         </body>
         </html>
      `;
      
      printWindow.document.write(printContent);
      printWindow.document.close();
      printWindow.print();
   }

   // Auto-apply filters when inputs change
   document.getElementById('dept-filter-r1').addEventListener('change', applyResult1Filters);
   document.getElementById('program-filter-r1').addEventListener('change', applyResult1Filters);
   document.getElementById('batch-filter-r1').addEventListener('change', applyResult1Filters);
   document.getElementById('semester-filter-r1').addEventListener('change', applyResult1Filters);
   document.getElementById('exam-type-filter-r1').addEventListener('change', applyResult1Filters);
   document.getElementById('exam-date-r1').addEventListener('change', applyResult1Filters);
   
   document.getElementById('dept-filter-r2').addEventListener('change', applyResult2Filters);
   document.getElementById('program-filter-r2').addEventListener('change', applyResult2Filters);
   document.getElementById('batch-filter-r2').addEventListener('change', applyResult2Filters);
   document.getElementById('grade-filter-r2').addEventListener('change', applyResult2Filters);
   document.getElementById('status-filter-r2').addEventListener('change', applyResult2Filters);
   document.getElementById('min-marks-r2').addEventListener('input', applyResult2Filters);
</script>
@endsection
