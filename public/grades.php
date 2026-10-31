<?php
// public/grades.php - DYNAMIC GRADES MANAGEMENT


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'student';
$canManage = in_array($userRole, ['admin', 'instructor']);
$isStudent = ($userRole === 'student');
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-book text-primary me-2"></i>Grades
            </h2>
            <p class="text-muted mb-0">
                <?php echo $isStudent ? 'View your academic performance across all modules.' : 'Manage student grades and assessments.'; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($canManage): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#gradeModal" onclick="openAddModal()">
                    <i class="fas fa-plus-circle me-2"></i>Enter Grade
                </button>
            <?php endif; ?>
            <button class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print me-2"></i> Print
            </button>
        </div>
    </div>
    
    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Current GPA</div>
                <div class="stat-value text-primary" id="gpaDisplay">0.00</div>
                <div class="mt-2">
                    <span class="badge bg-light text-dark" id="gpaChange">—</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Modules Graded</div>
                <div class="stat-value text-success" id="modulesCompleted">0</div>
                <div class="mt-2">
                    <span class="text-muted small" id="modulesTotal">of 0 total</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Overall Average</div>
                <div class="stat-value text-warning" id="overallAverage">0%</div>
                <div class="mt-2">
                    <span class="badge bg-primary" id="overallLetter">—</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Total Assessments</div>
                <div class="stat-value text-purple" id="totalAssessments">0</div>
                <div class="mt-2">
                    <span class="text-muted small" id="assessmentsTrend">—</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Grade Trend</h6>
                </div>
                <div class="card-body">
                    <canvas id="gradeTrendChart" height="140"></canvas>
                    <div id="noTrendData" class="text-center py-4 d-none">
                        <i class="fas fa-chart-line fa-3x text-muted mb-2" style="opacity:0.3"></i>
                        <p class="text-muted small mb-0">No grade data yet</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Grade Distribution</h6>
                </div>
                <div class="card-body">
                    <canvas id="gradeDistChart" height="140"></canvas>
                    <div id="noDistData" class="text-center py-4 d-none">
                        <i class="fas fa-chart-pie fa-3x text-muted mb-2" style="opacity:0.3"></i>
                        <p class="text-muted small mb-0">No grade data yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filters (Manage only for instructors/admin) -->
    <?php if ($canManage): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchGrades" placeholder="Search grades...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterStudent" onchange="renderGrades()">
                        <option value="">All Students</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterModule" onchange="renderGrades()">
                        <option value="">All Modules</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Grades Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>
                <?php echo $isStudent ? 'My Grades' : 'All Grades'; ?>
            </h5>
            <span class="badge bg-primary" id="recordCount">0 records</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <?php if ($canManage): ?>
                            <th>Student</th>
                            <?php endif; ?>
                            <th>Module</th>
                            <th>Assessment</th>
                            <th>Type</th>
                            <th>Score</th>
                            <th>Total</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="gradesBody">
                        <tr><td colspan="<?php echo $canManage ? 10 : 9; ?>" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading grades...</p>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- GRADE ENTRY MODAL (Instructor/Admin only) -->

<?php if ($canManage): ?>
<div class="modal fade" id="gradeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="gradeModalTitle">
                    <i class="fas fa-plus-circle me-2"></i>Enter New Grade
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="gradeMessage" class="alert d-none"></div>
                <form id="gradeForm">
                    <input type="hidden" id="grade_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Student *</label>
                            <select class="form-select" id="student_id" required>
                                <option value="">Select Student</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Module *</label>
                            <select class="form-select" id="module_id" required>
                                <option value="">Select Module</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Assessment Type *</label>
                            <select class="form-select" id="assessment_type" required>
                                <option value="quiz">Quiz</option>
                                <option value="exam">Exam</option>
                                <option value="assignment">Assignment</option>
                                <option value="project">Project</option>
                                <option value="practical">Practical</option>
                                <option value="final">Final Exam</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Assessment Title</label>
                            <input type="text" class="form-control" id="assessment_title" placeholder="e.g., Quiz 1 - SQL Basics">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Score *</label>
                            <input type="number" class="form-control" id="score" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Total Marks *</label>
                            <input type="number" class="form-control" id="total_marks" value="100" step="0.01" min="1" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Term</label>
                            <select class="form-select" id="term">
                                <option value="1">Term 1</option>
                                <option value="2">Term 2</option>
                                <option value="3">Term 3</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Academic Year</label>
                            <input type="text" class="form-control" id="academic_year" value="<?php echo getAcademicYear(); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Publish</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="is_published">
                                <label class="form-check-label" for="is_published">Visible to student & parent</label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveGrade()">
                    <i class="fas fa-save me-2"></i>Save Grade
                </button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<style>
.grade-row {
    transition: var(--transition);
}
.grade-row:hover {
    background: var(--gray-50);
}
.percentage-cell {
    font-weight: 700;
}
.grade-A { color: #22C55E; }
.grade-B { color: #6C63FF; }
.grade-C { color: #F59E0B; }
.grade-D { color: #F97316; }
.grade-F { color: #EF4444; }
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const canManage = <?php echo $canManage ? 'true' : 'false'; ?>;
const isStudent = <?php echo $isStudent ? 'true' : 'false'; ?>;
let grades = [];
let students = [];
let modules = [];
let charts = { trend: null, dist: null };


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) {
        window.location.href = 'login.php';
        return;
    }
    
    if (canManage) {
        await Promise.all([loadStudents(), loadModules()]);
    }
    
    await loadGrades();
    
    if (canManage) {
        const searchInput = document.getElementById('searchGrades');
        if (searchInput) searchInput.addEventListener('input', debounce(renderGrades, 300));
    }
});

function debounce(fn, delay) {
    let t;
    return (...args) => { clearTimeout(t); t = setTimeout(() => fn(...args), delay); };
}


// LOAD DATA

async function loadStudents() {
    try {
        const res = await fetch('../api/apis.php?action=students', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            students = data.data || [];
            
            const modalSelect = document.getElementById('student_id');
            if (modalSelect) {
                modalSelect.innerHTML = '<option value="">Select Student</option>' +
                    students.map(s => `<option value="${s.student_id}">${escapeHtml(s.full_name)} (${s.reg_number})</option>`).join('');
            }
            
            const filterSelect = document.getElementById('filterStudent');
            if (filterSelect) {
                filterSelect.innerHTML = '<option value="">All Students</option>' +
                    students.map(s => `<option value="${s.student_id}">${escapeHtml(s.full_name)}</option>`).join('');
            }
        }
    } catch (e) { console.error(e); }
}

async function loadModules() {
    try {
        const res = await fetch('../api/apis.php?action=modules', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            modules = data.data || [];
            
            const modalSelect = document.getElementById('module_id');
            if (modalSelect) {
                modalSelect.innerHTML = '<option value="">Select Module</option>' +
                    modules.map(m => `<option value="${m.module_id}">${escapeHtml(m.module_name)} (${m.module_code})</option>`).join('');
            }
            
            const filterSelect = document.getElementById('filterModule');
            if (filterSelect) {
                filterSelect.innerHTML = '<option value="">All Modules</option>' +
                    modules.map(m => `<option value="${m.module_id}">${escapeHtml(m.module_name)}</option>`).join('');
            }
        }
    } catch (e) { console.error(e); }
}

async function loadGrades() {
    try {
        const res = await fetch('../api/apis.php?action=grades', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        
        if (data.success) {
            grades = data.data.grades || [];
            
            document.getElementById('gpaDisplay').textContent = (data.data.gpa || 0).toFixed(2);
            
            computeStats();
            renderCharts();
            renderGrades();
        }
    } catch (e) {
        console.error(e);
        document.getElementById('gradesBody').innerHTML = 
            '<tr><td colspan="10" class="text-center py-4 text-danger">Failed to load grades</td></tr>';
    }
}


// COMPUTE STATS

function computeStats() {
    const moduleIds = new Set(grades.map(g => g.module_id));
    document.getElementById('modulesCompleted').textContent = moduleIds.size;
    document.getElementById('modulesTotal').textContent = `of ${modules.length || moduleIds.size} total`;
    
    if (grades.length > 0) {
        const avg = grades.reduce((sum, g) => sum + parseFloat(g.percentage || 0), 0) / grades.length;
        document.getElementById('overallAverage').textContent = avg.toFixed(1) + '%';
        
        const letter = avg >= 80 ? 'A' : avg >= 70 ? 'B' : avg >= 60 ? 'C' : avg >= 50 ? 'D' : 'F';
        const letterBadge = document.getElementById('overallLetter');
        letterBadge.textContent = letter;
        letterBadge.className = `badge bg-${letter === 'A' ? 'success' : letter === 'B' ? 'primary' : letter === 'C' ? 'warning' : letter === 'D' ? 'info' : 'danger'}`;
    }
    
    document.getElementById('totalAssessments').textContent = grades.length;
    document.getElementById('recordCount').textContent = grades.length + ' record(s)';
}


// CHARTS

function renderCharts() {
    if (grades.length === 0) {
        document.getElementById('noTrendData').classList.remove('d-none');
        document.getElementById('noDistData').classList.remove('d-none');
        return;
    }
    
    // Grade Trend Chart (last 10)
    const recentGrades = grades.slice(-10);
    const trendCtx = document.getElementById('gradeTrendChart');
    if (trendCtx) {
        if (charts.trend) charts.trend.destroy();
        charts.trend = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: recentGrades.map(g => g.assessment_title || g.assessment_type || ''),
                datasets: [{
                    label: 'Score %',
                    data: recentGrades.map(g => parseFloat(g.percentage || 0)),
                    borderColor: '#6C63FF',
                    backgroundColor: 'rgba(108, 99, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#6C63FF',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }
                }
            }
        });
    }
    
    // Grade Distribution Chart
    const distribution = { A: 0, B: 0, C: 0, D: 0, F: 0 };
    grades.forEach(g => {
        const letter = g.letter_grade || 'F';
        if (distribution[letter] !== undefined) distribution[letter]++;
    });
    
    const distCtx = document.getElementById('gradeDistChart');
    if (distCtx) {
        if (charts.dist) charts.dist.destroy();
        charts.dist = new Chart(distCtx, {
            type: 'doughnut',
            data: {
                labels: ['A', 'B', 'C', 'D', 'F'],
                datasets: [{
                    data: [distribution.A, distribution.B, distribution.C, distribution.D, distribution.F],
                    backgroundColor: ['#22C55E', '#6C63FF', '#F59E0B', '#F97316', '#EF4444'],
                    borderWidth: 0,
                    cutout: '65%'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } }
                }
            }
        });
    }
}


// RENDER GRADES

function renderGrades() {
    const search = canManage ? (document.getElementById('searchGrades').value || '').toLowerCase() : '';
    const studentFilter = canManage ? document.getElementById('filterStudent').value : '';
    const moduleFilter = canManage ? document.getElementById('filterModule').value : '';
    
    let filtered = [...grades];
    
    if (search) {
        filtered = filtered.filter(g => 
            (g.module_name || '').toLowerCase().includes(search) ||
            (g.assessment_title || '').toLowerCase().includes(search) ||
            (g.student_name || '').toLowerCase().includes(search)
        );
    }
    if (studentFilter) filtered = filtered.filter(g => String(g.student_id) === String(studentFilter));
    if (moduleFilter) filtered = filtered.filter(g => String(g.module_id) === String(moduleFilter));
    
    const tbody = document.getElementById('gradesBody');
    const colspan = canManage ? 10 : 9;
    
    if (filtered.length === 0) {
        tbody.innerHTML = `
            <tr><td colspan="${colspan}" class="text-center py-5">
                <i class="fas fa-book fa-4x text-muted mb-3" style="opacity:0.3"></i>
                <h5 class="text-muted">No grades found</h5>
                ${canManage ? `<button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#gradeModal" onclick="openAddModal()">
                    <i class="fas fa-plus me-2"></i>Enter First Grade
                </button>` : '<p class="text-muted small">Your grades will appear here once published</p>'}
            </td></tr>`;
        document.getElementById('recordCount').textContent = '0 records';
        return;
    }
    
    let html = '';
    filtered.forEach(g => {
        const pct = parseFloat(g.percentage || 0);
        const letter = g.letter_grade || 'F';
        const pctClass = `grade-${letter}`;
        
        const statusBadge = g.is_published == 1
            ? '<span class="badge bg-success">Published</span>'
            : '<span class="badge bg-warning">Pending</span>';
        
        const typeIcon = {
            quiz: 'fa-question-circle',
            exam: 'fa-file-alt',
            assignment: 'fa-tasks',
            project: 'fa-project-diagram',
            practical: 'fa-tools',
            final: 'fa-graduation-cap'
        }[g.assessment_type] || 'fa-file';
        
        html += `
            <tr class="grade-row">
                ${canManage ? `<td><strong>${escapeHtml(g.student_name || 'Student')}</strong></td>` : ''}
                <td><strong>${escapeHtml(g.module_name || 'N/A')}</strong></td>
                <td>${escapeHtml(g.assessment_title || '-')}</td>
                <td>
                    <span class="badge bg-light text-dark border">
                        <i class="fas ${typeIcon} me-1"></i>${escapeHtml((g.assessment_type || '').charAt(0).toUpperCase() + (g.assessment_type || '').slice(1))}
                    </span>
                </td>
                <td>${g.score}</td>
                <td>${g.total_marks}</td>
                <td class="percentage-cell ${pctClass}">${pct}%</td>
                <td><span class="badge bg-primary">${letter}</span></td>
                <td>${statusBadge}</td>
                <td class="text-center">
                    ${canManage && g.is_published != 1 ? `
                        <button class="btn btn-sm btn-success me-1" onclick="publishGrade(${g.grade_id})" title="Publish">
                            <i class="fas fa-check"></i>
                        </button>` : ''}
                    ${canManage ? `
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteGrade(${g.grade_id})" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>` : ''}
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = `Showing ${filtered.length} of ${grades.length} record(s)`;
}


// MODAL

function openAddModal() {
    document.getElementById('gradeModalTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Enter New Grade';
    document.getElementById('gradeForm').reset();
    document.getElementById('grade_id').value = '';
    document.getElementById('total_marks').value = 100;
    document.getElementById('academic_year').value = '<?php echo getAcademicYear(); ?>';
    document.getElementById('gradeMessage').classList.add('d-none');
}


// SAVE GRADE

async function saveGrade() {
    const msg = document.getElementById('gradeMessage');
    msg.classList.add('d-none');
    
    const data = {
        student_id: document.getElementById('student_id').value,
        module_id: document.getElementById('module_id').value,
        assessment_type: document.getElementById('assessment_type').value,
        assessment_title: document.getElementById('assessment_title').value.trim(),
        score: document.getElementById('score').value,
        total_marks: document.getElementById('total_marks').value,
        term: document.getElementById('term').value,
        academic_year: document.getElementById('academic_year').value,
        is_published: document.getElementById('is_published').checked ? 1 : 0,
    };
    
    if (!data.student_id || !data.module_id || !data.assessment_type || !data.score || !data.total_marks) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Student, module, type, score, and total marks are required';
        msg.classList.remove('d-none');
        return;
    }
    
    if (parseFloat(data.score) > parseFloat(data.total_marks)) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Score cannot exceed total marks';
        msg.classList.remove('d-none');
        return;
    }
    
    try {
        const res = await fetch('../api/apis.php?action=grades', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify(data)
        });
        const result = await res.json();
        
        if (result.success) {
            msg.className = 'alert alert-success';
            msg.textContent = 'Grade saved successfully!';
            msg.classList.remove('d-none');
            
            setTimeout(() => {
                bootstrap.Modal.getInstance(document.getElementById('gradeModal')).hide();
                loadGrades();
            }, 800);
        } else {
            msg.className = 'alert alert-danger';
            msg.textContent = result.message || 'Save failed';
            msg.classList.remove('d-none');
        }
    } catch (e) {
        msg.className = 'alert alert-danger';
        msg.textContent = 'Network error';
        msg.classList.remove('d-none');
    }
}


// PUBLISH GRADE

async function publishGrade(gradeId) {
    if (!confirm('Publish this grade? It will become visible to the student and their parents.')) return;
    
    try {
        const res = await fetch('../api/apis.php?action=grades&sub=publish', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ grade_id: gradeId })
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Grade published', 'success');
            loadGrades();
        } else {
            showToast(result.message || 'Failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// DELETE GRADE

async function deleteGrade(gradeId) {
    if (!confirm('Delete this grade? This cannot be undone.')) return;
    
    try {
        const res = await fetch(`../api/apis.php?action=grades&id=${gradeId}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const result = await res.json();
        
        if (result.success) {
            showToast('Grade deleted', 'success');
            loadGrades();
        } else {
            showToast(result.message || 'Delete failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    }
}


// HELPERS

function resetFilters() {
    document.getElementById('searchGrades').value = '';
    document.getElementById('filterStudent').value = '';
    document.getElementById('filterModule').value = '';
    renderGrades();
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str).replace(/[&<>"']/g, m => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));
}

function showToast(message, type = 'info') {
    const colors = { success: '#22C55E', error: '#EF4444', info: '#6C63FF', warning: '#F59E0B' };
    const toast = document.createElement('div');
    toast.style.cssText = `
        position: fixed; top: 90px; right: 20px; padding: 14px 24px;
        background: ${colors[type]}; color: white; border-radius: 10px;
        font-weight: 600; z-index: 9999; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    `;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>