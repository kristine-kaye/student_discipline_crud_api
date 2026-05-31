<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Discipline Record System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        /* Dashboard */
        .dashboard {
            display: flex;
            height: 100vh;
            background: white;
        }

        .sidebar {
            width: 280px;
            background: #000;
            color: white;
            padding: 20px;
            overflow-y: auto;
            border-right: 3px solid #333;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 30px;
            text-align: center;
            border-bottom: 2px solid #fff;
            padding-bottom: 15px;
        }

        .nav-menu {
            list-style: none;
        }

        .nav-menu li {
            margin-bottom: 15px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 4px;
            transition: background 0.3s;
            cursor: pointer;
            font-weight: 500;
        }

        .nav-menu a:hover {
            background: #333;
        }

        .nav-menu a.active {
            background: white;
            color: #000;
        }

        .logout-btn {
            background: #666;
            color: white;
            border: none;
            padding: 12px 15px;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 30px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background: #888;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .header {
            background: white;
            padding: 20px;
            border-bottom: 2px solid #000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #000;
            font-size: 24px;
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .section {
            display: none;
        }

        .section.active {
            display: block;
        }

        /* Forms */
        .form-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 2px solid #000;
            margin-bottom: 20px;
            max-width: 600px;
        }

        .form-container h2 {
            color: #000;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #000;
            font-weight: 600;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #000;
            border-radius: 4px;
            font-family: inherit;
            font-size: 14px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .cleaning-area-display {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 4px;
            border: 2px solid #000;
            margin-top: 10px;
        }

        .cleaning-area-display strong {
            color: #000;
            font-size: 16px;
        }

        .cleaning-area-display .area-name {
            color: #333;
            font-size: 18px;
            margin-top: 5px;
            font-weight: 600;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-submit {
            background: #000;
            color: white;
            flex: 1;
        }

        .btn-submit:hover {
            background: #333;
        }

        .btn-reset {
            background: #ddd;
            color: #000;
            flex: 1;
        }

        .btn-reset:hover {
            background: #bbb;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 8px;
            border: 2px solid #000;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #000;
            color: white;
        }

        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        .btn-small {
            padding: 6px 12px;
            margin: 0 4px;
            font-size: 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #000;
            color: white;
        }

        .btn-edit:hover {
            background: #333;
        }

        .btn-delete {
            background: #666;
            color: white;
        }

        .btn-delete:hover {
            background: #888;
        }

        .btn-restore {
            background: #333;
            color: white;
        }

        .btn-restore:hover {
            background: #555;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            max-width: 500px;
            width: 90%;
            border: 3px solid #000;
        }

        .modal-content h2 {
            color: #000;
            margin-bottom: 20px;
            font-size: 20px;
        }

        .modal-content p {
            color: #333;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-cancel {
            background: #ddd;
            color: #000;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-cancel:hover {
            background: #bbb;
        }

        .btn-confirm {
            background: #000;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn-confirm:hover {
            background: #333;
        }

        /* Reports */
        .report-btn {
            background: #000;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 10px 0;
            font-weight: 600;
            transition: background 0.3s;
        }

        .report-btn:hover {
            background: #333;
        }

        .filter-group {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #000;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-ics {
            background: #f0f0f0;
            color: #000;
            border: 1px solid #000;
        }

        .badge-icje {
            background: #e0e0e0;
            color: #000;
            border: 1px solid #000;
        }

        .badge-ihs {
            background: #d0d0d0;
            color: #000;
            border: 1px solid #000;
        }

        .badge-ias {
            background: #c0c0c0;
            color: #000;
            border: 1px solid #000;
        }

        .badge-ibfs {
            background: #b0b0b0;
            color: #fff;
            border: 1px solid #000;
        }

        .badge-ite {
            background: #a0a0a0;
            color: #fff;
            border: 1px solid #000;
        }

        .status-active {
            color: #000;
            font-weight: 600;
        }

        .status-archived {
            color: #666;
            text-decoration: line-through;
        }

        .cleaning-badge {
            background: #ffeb3b;
            color: #000;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            border: 1px solid #000;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        @media print {
            .sidebar, .header, .btn-group, .btn-small {
                display: none;
            }
            .modal {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>Menu</h2>
            <ul class="nav-menu">
                <li><a class="nav-link active" data-section="dashboard">📊 Dashboard</a></li>
                <li><a class="nav-link" data-section="add-violation">➕ Add Violation</a></li>
                <li><a class="nav-link" data-section="records">📋 Records</a></li>
                <li><a class="nav-link" data-section="archive">🗑️ Archive</a></li>
                <li><a class="nav-link" data-section="cleaning-areas">🧹 Cleaning Areas</a></li>
                <li><a class="nav-link" data-section="reports">📄 Reports</a></li>
            </ul>
            <button class="logout-btn" id="logoutBtn">Logout</button>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 id="pageTitle">Dashboard</h1>
                <div id="userInfo">Admin: <?php echo htmlspecialchars($_SESSION['admin_email']); ?></div>
            </div>

            <div class="content">
                <!-- Dashboard Section -->
                <div class="section active" id="dashboard-section">
                    <div style="background: white; padding: 30px; border-radius: 8px; border: 2px solid #000;">
                        <h2 style="color: #000; margin-bottom: 20px;">Welcome to Student Discipline Record System</h2>
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                            <div style="background: #f0f0f0; padding: 20px; border-radius: 8px; border-left: 4px solid #000;">
                                <div style="font-size: 24px; font-weight: bold; color: #000;" id="totalViolations">0</div>
                                <div style="color: #666;">Total Violations</div>
                            </div>
                            <div style="background: #f0f0f0; padding: 20px; border-radius: 8px; border-left: 4px solid #000;">
                                <div style="font-size: 24px; font-weight: bold; color: #000;" id="totalStudents">0</div>
                                <div style="color: #666;">Total Students</div>
                            </div>
                            <div style="background: #f0f0f0; padding: 20px; border-radius: 8px; border-left: 4px solid #000;">
                                <div style="font-size: 24px; font-weight: bold; color: #000;" id="totalArchived">0</div>
                                <div style="color: #666;">Archived Records</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add Violation Section -->
                <div class="section" id="add-violation">
                    <div class="form-container">
                        <h2>Add Student Violation</h2>
                        <form id="violationForm">
                            <input type="hidden" id="violationId" name="id">
                            <div class="form-group">
                                <label for="studentName">Student Name</label>
                                <input type="text" id="studentName" name="studentName" required>
                            </div>
                            <div class="form-group">
                                <label for="studentID">Student ID</label>
                                <input type="text" id="studentID" name="studentID" required>
                                <small style="color: #666; font-size: 12px;">Enter Student ID to auto-assign cleaning area</small>
                            </div>
                            <div class="form-group">
                                <label for="program">Program</label>
                                <input type="text" id="program" name="program" required>
                            </div>
                            <div class="form-group">
                                <label for="year">Year Level</label>
                                <select id="year" name="year" required>
                                    <option value="">Select Year</option>
                                    <option value="1st Year">1st Year</option>
                                    <option value="2nd Year">2nd Year</option>
                                    <option value="3rd Year">3rd Year</option>
                                    <option value="4th Year">4th Year</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="institute">Institute</label>
                                <select id="institute" name="institute" required>
                                    <option value="">Select Institute</option>
                                    <option value="ICS">ICS - Institute of Computer Studies</option>
                                    <option value="ICJE">ICJE - Institute of Criminology</option>
                                    <option value="IHS">IHS - Institute of Health & Sciences</option>
                                    <option value="IAS">IAS - Institute Arts & Sciences</option>
                                    <option value="IBFS">IBFS - Institute of Business & Financial Services</option>
                                    <option value="ITE">ITE - Institute of Teacher Education</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="violationDate">Date of Violation</label>
                                <input type="date" id="violationDate" name="violationDate" required>
                            </div>
                            <div class="form-group">
                                <label for="violationDetails">Violation Details</label>
                                <textarea id="violationDetails" name="violationDetails" placeholder="Describe the violation..." required></textarea>
                            </div>
                            
                            <!-- Auto-assigned Cleaning Area Display -->
                            <div id="cleaningAreaDisplay" class="cleaning-area-display" style="display: none;">
                                <strong>🧹 Assigned Cleaning Area:</strong>
                                <div class="area-name" id="assignedAreaName">-</div>
                            </div>
                            <input type="hidden" id="cleaningArea" name="cleaningArea">

                            <div class="btn-group">
                                <button type="submit" class="btn btn-submit" id="submitBtn">Add Violation</button>
                                <button type="reset" class="btn btn-reset" onclick="resetForm()">Clear</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Records Section -->
                <div class="section" id="records">
                    <div class="filter-group">
                        <select id="instituteFilter" style="flex: 1; min-width: 150px;">
                            <option value="">All Institutes</option>
                            <option value="ICS">ICS</option>
                            <option value="ICJE">ICJE</option>
                            <option value="IHS">IHS</option>
                            <option value="IAS">IAS</option>
                            <option value="IBFS">IBFS</option>
                            <option value="ITE">ITE</option>
                        </select>
                        <input type="text" id="searchInput" placeholder="Search by name or ID..." style="flex: 1; min-width: 150px; padding: 10px; border: 1px solid #000; border-radius: 4px;">
                    </div>
                    <div class="table-container">
                        <table id="recordsTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>ID</th>
                                    <th>Program</th>
                                    <th>Institute</th>
                                    <th>Year</th>
                                    <th>Date</th>
                                    <th>Cleaning Area</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="recordsBody">
                                <tr><td colspan="8" class="loading">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Archive Section -->
                <div class="section" id="archive">
                    <div class="table-container">
                        <table id="archiveTable">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>ID</th>
                                    <th>Institute</th>
                                    <th>Cleaning Area</th>
                                    <th>Archived Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="archiveBody">
                                <tr><td colspan="6" class="loading">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cleaning Areas Section -->
                <div class="section" id="cleaning-areas">
                    <div style="background: white; padding: 25px; border-radius: 8px; border: 2px solid #000;">
                        <h2 style="color: #000; margin-bottom: 20px;">🧹 Cleaning Area Assignments</h2>
                        <p style="color: #666; margin-bottom: 20px;">Cleaning areas are automatically assigned based on Student ID number. The system uses a rotation algorithm to distribute areas evenly.</p>
                        
                        <div style="background: #f0f0f0; padding: 20px; border-radius: 8px; border: 1px solid #000;">
                            <h3 style="color: #000; margin-bottom: 15px;">Available Cleaning Areas:</h3>
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 10px;">
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Parking Lot – Right Wing</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Parking Lot - Left Wing</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Fountain</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Lobby</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Eco Park</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Rooms</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Computer Laboratories</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Comfort Room</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Canteen</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Covered Court (CC)</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Pool Area</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Oval</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Bleachers</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Tangub Asenso Building (TAB)</div>
                                <div style="background: white; padding: 12px; border-radius: 4px; border-left: 3px solid #000;">Annex Building</div>
                            </div>
                        </div>

                        <div style="margin-top: 20px;">
                            <button class="report-btn" onclick="generateCleaningReport()">📋 View Current Assignments</button>
                        </div>

                        <div id="cleaningAssignmentReport" style="margin-top: 20px;"></div>
                    </div>
                </div>

                <!-- Reports Section -->
                <div class="section" id="reports">
                    <div style="background: white; padding: 25px; border-radius: 8px; border: 2px solid #000;">
                        <h2 style="color: #000; margin-bottom: 20px;">Generate Reports</h2>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <button class="report-btn" onclick="window.print()">🖨️ Print Report</button>
                        </div>
                        <div style="margin-top: 30px;">
                            <h3 style="color: #000; margin-bottom: 15px;">Institute Summary</h3>
                            <div id="reportContent" style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #000;">
                                <p style="color: #666;">Loading statistics...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <h2>⚠️ Delete Record</h2>
            <p>Are you sure you want to delete this violation record? This action will move it to the archive.</p>
            <div class="modal-buttons">
                <button class="btn-cancel" onclick="cancelDelete()">Cancel</button>
                <button class="btn-confirm" onclick="confirmDelete()">Yes, Delete</button>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal" id="logoutModal">
        <div class="modal-content">
            <h2>🚪 Logout</h2>
            <p>Are you sure you want to logout?</p>
            <div class="modal-buttons">
                <button class="btn-cancel" onclick="cancelLogout()">Cancel</button>
                <button class="btn-confirm" onclick="confirmLogout()">Yes, Logout</button>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>
</html>