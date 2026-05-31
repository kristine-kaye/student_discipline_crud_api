let deleteRecordId = null;
let editingId = null;

// Cleaning Areas List
const CLEANING_AREAS = [
    'Parking Lot – Right Wing',
    'Parking Lot - Left Wing',
    'Fountain',
    'Lobby',
    'Eco Park',
    'Rooms',
    'Computer Laboratories',
    'Comfort Room',
    'Canteen',
    'Covered Court (CC)',
    'Pool Area',
    'Oval',
    'Bleachers',
    'Tangub Asenso Building (TAB)',
    'Annex Building'
];

// Function to assign cleaning area based on Student ID
function assignCleaningArea(studentID) {
    const numericValue = studentID.replace(/\D/g, '');
    if (!numericValue) {
        return CLEANING_AREAS[Math.floor(Math.random() * CLEANING_AREAS.length)];
    }
    const index = parseInt(numericValue) % CLEANING_AREAS.length;
    return CLEANING_AREAS[index];
}

// Auto-assign cleaning area when Student ID is entered
document.getElementById('studentID').addEventListener('input', (e) => {
    const studentID = e.target.value.trim();
    if (studentID.length > 0) {
        const assignedArea = assignCleaningArea(studentID);
        document.getElementById('assignedAreaName').textContent = assignedArea;
        document.getElementById('cleaningArea').value = assignedArea;
        document.getElementById('cleaningAreaDisplay').style.display = 'block';
    } else {
        document.getElementById('cleaningAreaDisplay').style.display = 'none';
    }
});

// Navigation
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', (e) => {
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        e.target.classList.add('active');
        const section = e.target.getAttribute('data-section');
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        
        const sectionId = section === 'dashboard' ? 'dashboard-section' : section;
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            targetSection.classList.add('active');
        }
        
        document.getElementById('pageTitle').textContent = e.target.textContent;
        
        if (section === 'dashboard') loadStatistics();
        if (section === 'records') loadRecords();
        if (section === 'archive') loadArchive();
        if (section === 'reports') generateReport();
        if (section === 'cleaning-areas') generateCleaningReport();
    });
});

// Logout
document.getElementById('logoutBtn').addEventListener('click', () => {
    document.getElementById('logoutModal').classList.add('active');
});

function cancelLogout() {
    document.getElementById('logoutModal').classList.remove('active');
}

function confirmLogout() {
    fetch('api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'action=logout'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = 'login.php';
        }
    });
}

// Add/Update Violation Form
document.getElementById('violationForm').addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    const action = editingId ? 'update_violation' : 'add_violation';
    formData.append('action', action);
    
    if (editingId) {
        formData.set('id', editingId);
    }
    
    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const cleaningArea = document.getElementById('cleaningArea').value;
            alert(`✅ Violation record ${editingId ? 'updated' : 'added'} successfully!\n\n🧹 Assigned Cleaning Area: ${cleaningArea}`);
            resetForm();
            loadRecords();
            loadStatistics();
        } else {
            alert('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        alert('❌ Error: ' + error.message);
    });
});

function resetForm() {
    document.getElementById('violationForm').reset();
    document.getElementById('cleaningAreaDisplay').style.display = 'none';
    document.getElementById('submitBtn').textContent = 'Add Violation';
    editingId = null;
}

// Load Statistics
function loadStatistics() {
    fetch('api.php?action=get_statistics')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('totalViolations').textContent = data.data.totalViolations;
                document.getElementById('totalStudents').textContent = data.data.totalStudents;
                document.getElementById('totalArchived').textContent = data.data.totalArchived;
            }
        });
}

// Load Records
function loadRecords() {
    const institute = document.getElementById('instituteFilter').value;
    const search = document.getElementById('searchInput').value;
    
    let url = 'api.php?action=get_violations&status=active';
    if (institute) url += '&institute=' + encodeURIComponent(institute);
    if (search) url += '&search=' + encodeURIComponent(search);
    
    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateRecordsTable(data.data);
            }
        });
}

function updateRecordsTable(violations) {
    const body = document.getElementById('recordsBody');
    
    if (violations.length === 0) {
        body.innerHTML = '<tr><td colspan="8" class="empty-state">No records found</td></tr>';
        return;
    }

    body.innerHTML = violations.map(v => `
        <tr>
            <td class="status-active">${escapeHtml(v.student_name)}</td>
            <td>${escapeHtml(v.student_id)}</td>
            <td>${escapeHtml(v.program)}</td>
            <td><span class="badge badge-${v.institute.toLowerCase()}">${v.institute}</span></td>
            <td>${escapeHtml(v.year_level)}</td>
            <td>${v.violation_date}</td>
            <td><span class="cleaning-badge">🧹 ${escapeHtml(v.cleaning_area)}</span></td>
            <td>
                <button class="btn-small btn-edit" onclick="editViolation(${v.id})">Edit</button>
                <button class="btn-small btn-delete" onclick="deleteViolation(${v.id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

// Load Archive
function loadArchive() {
    fetch('api.php?action=get_violations&status=archived')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateArchiveTable(data.data);
            }
        });
}

function updateArchiveTable(violations) {
    const body = document.getElementById('archiveBody');
    
    if (violations.length === 0) {
        body.innerHTML = '<tr><td colspan="6" class="empty-state">No archived records</td></tr>';
        return;
    }

    body.innerHTML = violations.map(v => `
        <tr>
            <td class="status-archived">${escapeHtml(v.student_name)}</td>
            <td>${escapeHtml(v.student_id)}</td>
            <td><span class="badge badge-${v.institute.toLowerCase()}">${v.institute}</span></td>
            <td><span class="cleaning-badge">🧹 ${escapeHtml(v.cleaning_area)}</span></td>
            <td>${v.violation_date}</td>
            <td>
                <button class="btn-small btn-restore" onclick="restoreViolation(${v.id})">Restore</button>
            </td>
        </tr>
    `).join('');
}

// Delete Violation
function deleteViolation(id) {
    deleteRecordId = id;
    document.getElementById('deleteModal').classList.add('active');
}

function cancelDelete() {
    deleteRecordId = null;
    document.getElementById('deleteModal').classList.remove('active');
}

function confirmDelete() {
    const formData = new FormData();
    formData.append('action', 'delete_violation');
    formData.append('id', deleteRecordId);
    
    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Record moved to archive!');
            loadRecords();
            loadStatistics();
        }
        document.getElementById('deleteModal').classList.remove('active');
        deleteRecordId = null;
    });
}

// Restore Violation
function restoreViolation(id) {
    const formData = new FormData();
    formData.append('action', 'restore_violation');
    formData.append('id', id);
    
    fetch('api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ Record restored!');
            loadArchive();
            loadRecords();
            loadStatistics();
        }
    });
}

// Edit Violation
function editViolation(id) {
    fetch(`api.php?action=get_violations&status=active`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const violation = data.data.find(v => v.id == id);
                if (violation) {
                    editingId = id;
                    document.getElementById('studentName').value = violation.student_name;
                    document.getElementById('studentID').value = violation.student_id;
                    document.getElementById('program').value = violation.program;
                    document.getElementById('year').value = violation.year_level;
                    document.getElementById('institute').value = violation.institute;
                    document.getElementById('violationDate').value = violation.violation_date;
                    document.getElementById('violationDetails').value = violation.violation_details;
                    document.getElementById('cleaningArea').value = violation.cleaning_area;
                    
                    document.getElementById('assignedAreaName').textContent = violation.cleaning_area;
                    document.getElementById('cleaningAreaDisplay').style.display = 'block';
                    document.getElementById('submitBtn').textContent = 'Update Violation';
                    
                    document.querySelector('.nav-link[data-section="add-violation"]').click();
                    document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
}

// Generate Report
function generateReport() {
    fetch('api.php?action=get_statistics')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = '<div style="text-align: center; margin-bottom: 20px;"><h3 style="color: #000;">Violation Summary by Institute</h3></div>';
                
                const institutes = ['ICS', 'ICJE', 'IHS', 'IAS', 'IBFS', 'ITE'];
                institutes.forEach(inst => {
                    const instData = data.data.byInstitute.find(i => i.institute === inst);
                    const count = instData ? instData.count : 0;
                    html += `
                        <div style="margin: 10px 0; padding: 10px; background: #f0f0f0; border-left: 4px solid #000; border-radius: 4px;">
                            <strong>${inst}:</strong> ${count} violations
                        </div>
                    `;
                });

                document.getElementById('reportContent').innerHTML = html;
            }
        });
}

// Generate Cleaning Report
function generateCleaningReport() {
    fetch('api.php?action=get_cleaning_assignments')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const assignments = data.data;
                
                if (assignments.length === 0) {
                    document.getElementById('cleaningAssignmentReport').innerHTML = `
                        <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #000;">
                            <p style="color: #666; text-align: center;">No active assignments at this time.</p>
                        </div>
                    `;
                    return;
                }

                // Group by cleaning area
                const areaGroups = {};
                CLEANING_AREAS.forEach(area => {
                    areaGroups[area] = assignments.filter(a => a.cleaning_area === area);
                });

                let html = '<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; border: 1px solid #000;">';
                html += '<h3 style="color: #000; margin-bottom: 15px;">Current Cleaning Assignments</h3>';
                
                CLEANING_AREAS.forEach(area => {
                    const students = areaGroups[area];
                    html += `
                        <div style="margin-bottom: 20px; padding: 15px; background: white; border-radius: 4px; border-left: 4px solid #000;">
                            <strong style="color: #000; font-size: 16px;">🧹 ${escapeHtml(area)}</strong>
                            <div style="margin-top: 10px; color: #666;">
                                ${students.length > 0 ? 
                                    students.map(s => `
                                        <div style="padding: 5px 0; border-bottom: 1px solid #eee;">
                                            ${escapeHtml(s.student_name)} (${escapeHtml(s.student_id)}) - ${s.institute}
                                        </div>
                                    `).join('') : 
                                    '<em style="color: #999;">No students assigned</em>'
                                }
                            </div>
                            <div style="margin-top: 5px; color: #000; font-weight: 600;">
                                Total: ${students.length} student${students.length !== 1 ? 's' : ''}
                            </div>
                        </div>
                    `;
                });
                
                html += '</div>';
                document.getElementById('cleaningAssignmentReport').innerHTML = html;
            }
        });
}

// Filter Records
document.getElementById('instituteFilter').addEventListener('change', loadRecords);
document.getElementById('searchInput').addEventListener('input', loadRecords);

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Initialize
loadStatistics();
loadRecords();