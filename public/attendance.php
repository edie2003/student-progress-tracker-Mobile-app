<?php
// public/attendance.php - DYNAMIC ATTENDANCE + QR SYSTEM


session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$userName = $_SESSION['full_name'] ?? 'User';
$userRole = $_SESSION['role'] ?? 'student';
$isStudent = ($userRole === 'student');
$canMark = in_array($userRole, ['admin', 'instructor']);
$isAdmin = ($userRole === 'admin');
?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- QR Code Generator (client-side, no install) -->
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>

<div class="container-fluid py-4 fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="fas fa-calendar-check text-primary me-2"></i>Attendance
            </h2>
            <p class="text-muted mb-0">
                <?php echo $isStudent ? 'Track your attendance and check in/out of classes.' : 'Monitor student attendance and generate QR codes.'; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <?php if ($isStudent): ?>
                <button class="btn btn-primary" onclick="document.getElementById('qrCodeInput').focus()">
                    <i class="fas fa-qrcode me-2"></i> Enter QR Code
                </button>
            <?php endif; ?>
            <button class="btn btn-outline-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt"></i>
            </button>
        </div>
    </div>

    
    <!-- QR GENERATION PANEL (Instructor/Admin only) -->
    
    <?php if ($canMark): ?>
    <div class="card shadow-sm mb-4" style="background: linear-gradient(135deg, rgba(108,99,255,0.05), rgba(124,58,237,0.05)); border: 2px dashed var(--primary);">
        <div class="card-body">
            <div class="row align-items-center g-3">
                <div class="col-md-1 text-center">
                    <div class="qr-panel-icon">
                        <i class="fas fa-qrcode"></i>
                    </div>
                </div>
                <div class="col-md-5">
                    <h5 class="mb-1"><i class="fas fa-bolt text-primary me-2"></i>Generate Session QR Code</h5>
                    <p class="text-muted small mb-0">Create a QR code students can scan to mark their attendance.</p>
                </div>
                <div class="col-md-4">
                    <div class="row g-2">
                        <div class="col-8">
                            <select class="form-select" id="qr_module_id">
                                <option value="">Select Module</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <select class="form-select" id="qr_duration">
                                <option value="5">5 min</option>
                                <option value="15" selected>15 min</option>
                                <option value="30">30 min</option>
                                <option value="60">60 min</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100" onclick="generateQR()" id="genQrBtn">
                        <i class="fas fa-qrcode me-1"></i>Generate
                    </button>
                </div>
            </div>

            <!-- Active QR status -->
            <div id="activeQrInfo" class="mt-3 d-none">
                <div class="alert alert-success mb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>Active QR:</strong> <code id="activeQrCode">—</code>
                        <span class="text-muted ms-2">expires in <span id="qrCountdown" class="fw-bold text-danger">—</span></span>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-success" onclick="showQRModal()">
                            <i class="fas fa-expand me-1"></i>Show QR
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="refreshQRStatus()">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- STATS CARDS -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Total Classes</div>
                <div class="stat-value" id="totalClasses">0</div>
                <div class="small text-muted mt-1"><i class="fas fa-calendar"></i> All sessions</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Present</div>
                <div class="stat-value text-success" id="presentCount">0</div>
                <div class="small text-success mt-1" id="presentRate">0%</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Absent</div>
                <div class="stat-value text-danger" id="absentCount">0</div>
                <div class="small text-danger mt-1" id="absentRate">0%</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card text-center">
                <div class="stat-label">Attendance Rate</div>
                <div class="stat-value text-primary" id="attendanceRate">0%</div>
                <div class="progress mt-2" style="height: 6px;">
                    <div class="progress-bar bg-primary" id="attendanceRateBar" style="width: 0%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- QR CHECK-IN (Student only) -->
    <?php if ($isStudent): ?>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-qrcode text-primary me-2"></i>Quick Check-in</h5>
                </div>
                <div class="card-body">
                    <div id="checkinMessage" class="alert d-none"></div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Scan or enter QR code from instructor</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-white"><i class="fas fa-qrcode"></i></span>
                            <input type="text" class="form-control" id="qrCodeInput"
                                   placeholder="QR-XXXXXXXX"
                                   style="text-transform:uppercase; letter-spacing:1px;"
                                   onkeypress="if(event.key==='Enter') checkIn()">
                            <button class="btn btn-success" onclick="checkIn()">
                                <i class="fas fa-check-circle"></i> Check In
                            </button>
                        </div>
                        <small class="text-muted">Ask your instructor to display the QR code</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-danger" onclick="checkOut()">
                            <i class="fas fa-sign-out-alt me-1"></i> Check Out
                        </button>
                        <button class="btn btn-outline-secondary" onclick="document.getElementById('qrCodeInput').value = ''">
                            <i class="fas fa-times me-1"></i> Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle text-info me-2"></i>Today's Status</h5>
                </div>
                <div class="card-body" id="todayStatus">
                    <div class="text-center py-3">
                        <div class="spinner-border spinner-border-sm text-primary"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- CHART -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-line text-primary me-2"></i>Attendance Trend (Last 30 Days)</h6>
                </div>
                <div class="card-body">
                    <canvas id="attendanceTrendChart" height="100"></canvas>
                    <div id="noTrendData" class="text-center py-5 d-none">
                        <i class="fas fa-chart-line fa-3x text-muted mb-2" style="opacity:0.3"></i>
                        <p class="text-muted small mb-0">No attendance records yet</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i>Status Breakdown</h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTERS (Admin/Instructor) -->
    <?php if ($canMark): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <select class="form-select" id="filterStudent" onchange="renderRecords()">
                        <option value="">All Students</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="filterModule" onchange="renderRecords()">
                        <option value="">All Modules</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="filterStatus" onchange="renderRecords()">
                        <option value="">All Status</option>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="excused">Excused</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" class="form-control" id="filterDate" onchange="renderRecords()">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" onclick="resetFilters()">
                        <i class="fas fa-redo me-1"></i>Reset
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ATTENDANCE RECORDS -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Attendance Records</h5>
            <span class="badge bg-primary" id="recordCount">0 records</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <?php if ($canMark): ?><th>Student</th><?php endif; ?>
                            <th>Date</th>
                            <th>Module</th>
                            <th>Status</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Duration</th>
                            <th>Marked By</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceBody">
                        <tr><td colspan="<?php echo $canMark ? 8 : 7; ?>" class="text-center py-5">
                            <div class="spinner-border text-primary"></div>
                            <p class="text-muted mt-2">Loading attendance...</p>
                        </td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white">
            <span class="text-muted small" id="paginationInfo">Loading...</span>
        </div>
    </div>
</div>


<!-- QR DISPLAY MODAL -->

<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i>Session QR Code</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <h5 class="mb-1" id="qrModuleName">—</h5>
                <p class="text-muted small mb-3" id="qrModuleInfo">—</p>

                <!-- Big QR code -->
                <div id="qrcodeContainer" class="d-flex justify-content-center mb-3"></div>

                <!-- Manual code (fallback) -->
                <div class="mb-3">
                    <div class="text-muted small mb-1">Or type this code:</div>
                    <div class="qr-code-display" id="qrCodeText">—</div>
                </div>

                <!-- Countdown -->
                <div class="alert alert-info mb-0">
                    <i class="fas fa-clock me-2"></i>
                    Expires in <strong id="qrModalCountdown">—</strong>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.qr-panel-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--radius-md);
    background: var(--primary-gradient);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto;
}

#qrcodeContainer canvas,
#qrcodeContainer img {
    border-radius: var(--radius-md);
    border: 8px solid white;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    max-width: 100%;
}

.qr-code-display {
    font-family: 'Courier New', monospace;
    font-size: 1.5rem;
    font-weight: 700;
    letter-spacing: 3px;
    color: var(--primary);
    background: var(--gray-100);
    padding: 0.75rem 1rem;
    border-radius: var(--radius-md);
    border: 2px dashed var(--primary);
    display: inline-block;
}

.status-present { background: rgba(34, 197, 94, 0.1); color: #16A34A; }
.status-absent { background: rgba(239, 68, 68, 0.1); color: #DC2626; }
.status-late { background: rgba(245, 158, 11, 0.1); color: #D97706; }
.status-excused { background: rgba(6, 182, 212, 0.1); color: #0891B2; }

.duration-badge {
    font-size: 0.75rem;
    padding: 0.2rem 0.5rem;
    background: var(--gray-100);
    border-radius: var(--radius-full);
    color: var(--gray-600);
    font-weight: 600;
}
</style>

<script>

// STATE

const token = localStorage.getItem('token');
const isStudent = <?php echo $isStudent ? 'true' : 'false'; ?>;
const canMark = <?php echo $canMark ? 'true' : 'false'; ?>;
let attendanceRecords = [];
let students = [];
let modules = [];
let charts = { trend: null, status: null };
let activeQr = null;
let qrCountdownInterval = null;
let qrObj = null;


// INIT

document.addEventListener('DOMContentLoaded', async () => {
    if (!token) { window.location.href = 'login.php'; return; }

    if (canMark) {
        await Promise.all([loadStudents(), loadModules()]);
        await refreshQRStatus();
    }

    await loadAttendance();
});


// LOAD FILTERS

async function loadStudents() {
    try {
        const res = await fetch('../api/apis.php?action=manage-users&role=student', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();
        if (data.success) {
            students = data.data || [];
            const select = document.getElementById('filterStudent');
            if (select) {
                select.innerHTML = '<option value="">All Students</option>' +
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

            const filterSelect = document.getElementById('filterModule');
            if (filterSelect) {
                filterSelect.innerHTML = '<option value="">All Modules</option>' +
                    modules.map(m => `<option value="${m.module_id}">${escapeHtml(m.module_name)}</option>`).join('');
            }

            const qrSelect = document.getElementById('qr_module_id');
            if (qrSelect) {
                qrSelect.innerHTML = '<option value="">Select Module</option>' +
                    modules.map(m => `<option value="${m.module_id}">${escapeHtml(m.module_name)}</option>`).join('');
            }
        }
    } catch (e) { console.error(e); }
}


// LOAD ATTENDANCE

async function loadAttendance() {
    try {
        const res = await fetch('../api/apis.php?action=attendance', {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            attendanceRecords = data.data.records || [];
            const summary = data.data.summary || {};

            const total = summary.total || 0;
            const present = summary.present || 0;
            const absent = total - present;

            document.getElementById('totalClasses').textContent = total;
            document.getElementById('presentCount').textContent = present;
            document.getElementById('absentCount').textContent = absent;
            document.getElementById('attendanceRate').textContent = (summary.percentage || 0) + '%';
            document.getElementById('attendanceRateBar').style.width = (summary.percentage || 0) + '%';

            if (total > 0) {
                document.getElementById('presentRate').textContent = Math.round((present / total) * 100) + '%';
                document.getElementById('absentRate').textContent = Math.round((absent / total) * 100) + '%';
            }

            if (isStudent) renderTodayStatus();
            renderCharts();
            renderRecords();
        }
    } catch (e) {
        console.error(e);
        document.getElementById('attendanceBody').innerHTML =
            '<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load attendance</td></tr>';
    }
}


// TODAY'S STATUS (Student)

function renderTodayStatus() {
    const container = document.getElementById('todayStatus');
    if (!container) return;

    const today = new Date().toISOString().split('T')[0];
    const todayRecords = attendanceRecords.filter(r => r.date === today);

    if (todayRecords.length === 0) {
        container.innerHTML = `
            <div class="text-center py-3">
                <i class="fas fa-hourglass-half fa-3x text-warning mb-3" style="opacity:0.6"></i>
                <h6 class="text-muted">Not Checked In Yet</h6>
                <p class="text-muted small">Enter the QR code from your instructor to mark attendance</p>
            </div>
        `;
        return;
    }

    let html = '';
    todayRecords.forEach(r => {
        html += `
            <div class="d-flex align-items-center gap-3 p-3 mb-2 rounded" style="background: rgba(34,197,94,0.08);">
                <div class="text-success"><i class="fas fa-check-circle fa-2x"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-bold">${escapeHtml(r.module_name)}</div>
                    <div class="small text-muted">
                        <i class="fas fa-sign-in-alt me-1"></i>${formatTime(r.check_in_time) || 'N/A'}
                        ${r.check_out_time ? ` • <i class="fas fa-sign-out-alt me-1"></i>${formatTime(r.check_out_time)}` : ''}
                    </div>
                </div>
                <span class="badge bg-${r.status === 'present' ? 'success' : r.status === 'late' ? 'warning' : 'danger'}">${r.status}</span>
            </div>
        `;
    });
    container.innerHTML = html;
}


// CHARTS

function renderCharts() {
    if (attendanceRecords.length === 0) {
        document.getElementById('noTrendData').classList.remove('d-none');
        return;
    }

    const dates = {};
    const today = new Date();
    for (let i = 29; i >= 0; i--) {
        const d = new Date(today);
        d.setDate(d.getDate() - i);
        dates[d.toISOString().split('T')[0]] = { total: 0, present: 0 };
    }

    attendanceRecords.forEach(r => {
        if (dates[r.date]) {
            dates[r.date].total++;
            if (r.status === 'present') dates[r.date].present++;
        }
    });

    const labels = Object.keys(dates);
    const data = labels.map(k => dates[k].total > 0 ? Math.round((dates[k].present / dates[k].total) * 100) : 0);

    const trendCtx = document.getElementById('attendanceTrendChart');
    if (trendCtx) {
        if (charts.trend) charts.trend.destroy();
        charts.trend = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels.map(l => {
                    const d = new Date(l);
                    return d.getDate() + '/' + (d.getMonth() + 1);
                }),
                datasets: [{
                    label: 'Attendance %',
                    data: data,
                    borderColor: '#6C63FF',
                    backgroundColor: 'rgba(108, 99, 255, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointBackgroundColor: '#6C63FF'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } }
            }
        });
    }

    const statusCounts = { present: 0, absent: 0, late: 0, excused: 0 };
    attendanceRecords.forEach(r => {
        if (statusCounts[r.status] !== undefined) statusCounts[r.status]++;
    });

    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        if (charts.status) charts.status.destroy();
        charts.status = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Late', 'Excused'],
                datasets: [{
                    data: [statusCounts.present, statusCounts.absent, statusCounts.late, statusCounts.excused],
                    backgroundColor: ['#22C55E', '#EF4444', '#F59E0B', '#06B6D4'],
                    borderWidth: 0, cutout: '65%'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 10 } } }
            }
        });
    }
}


// RENDER RECORDS

function renderRecords() {
    let filtered = [...attendanceRecords];

    if (canMark) {
        const sf = document.getElementById('filterStudent').value;
        const mf = document.getElementById('filterModule').value;
        const stf = document.getElementById('filterStatus').value;
        const df = document.getElementById('filterDate').value;

        if (sf) filtered = filtered.filter(r => String(r.student_id) === String(sf));
        if (mf) filtered = filtered.filter(r => String(r.module_id) === String(mf));
        if (stf) filtered = filtered.filter(r => r.status === stf);
        if (df) filtered = filtered.filter(r => r.date === df);
    }

    const tbody = document.getElementById('attendanceBody');
    const colspan = canMark ? 8 : 7;

    if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="${colspan}" class="text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3" style="opacity:0.3"></i>
            <h5 class="text-muted">No attendance records</h5>
        </td></tr>`;
        document.getElementById('recordCount').textContent = '0 records';
        document.getElementById('paginationInfo').textContent = 'Showing 0 records';
        return;
    }

    let html = '';
    filtered.slice(0, 100).forEach(r => {
        const statusClass = `status-${r.status}`;
        const duration = calculateDuration(r.check_in_time, r.check_out_time);

        html += `
            <tr>
                ${canMark ? `<td><strong>${escapeHtml(r.student_name || 'Student')}</strong></td>` : ''}
                <td><i class="fas fa-calendar text-muted me-1"></i>${formatDate(r.date)}</td>
                <td>${escapeHtml(r.module_name || 'N/A')}</td>
                <td><span class="badge ${statusClass}">${escapeHtml(r.status)}</span></td>
                <td>${formatTime(r.check_in_time) || '-'}</td>
                <td>${formatTime(r.check_out_time) || '-'}</td>
                <td>${duration ? `<span class="duration-badge">${duration}</span>` : '-'}</td>
                <td><small class="text-muted">${escapeHtml(r.marked_by_name || 'System')}</small></td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
    document.getElementById('recordCount').textContent = filtered.length + ' record(s)';
    document.getElementById('paginationInfo').textContent = `Showing ${Math.min(filtered.length, 100)} of ${filtered.length} record(s)`;
}


// GENERATE QR (Instructor/Admin)

async function generateQR() {
    const moduleId = document.getElementById('qr_module_id').value;
    const duration = document.getElementById('qr_duration').value;
    const btn = document.getElementById('genQrBtn');

    if (!moduleId) {
        showToast('Please select a module', 'warning');
        return;
    }

    const originalHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';

    try {
        const res = await fetch('../api/apis.php?action=generate-qr', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token },
            body: JSON.stringify({
                module_id: parseInt(moduleId),
                duration_minutes: parseInt(duration),
                session_date: new Date().toISOString().split('T')[0]
            })
        });
        const data = await res.json();

        if (data.success) {
            activeQr = data.data;
            showToast('QR code generated!', 'success');
            refreshQRStatus();
            showQRModal();
        } else {
            showToast(data.message || 'Generation failed', 'error');
        }
    } catch (e) {
        showToast('Network error', 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
    }
}


// REFRESH QR STATUS

async function refreshQRStatus() {
    const moduleId = document.getElementById('qr_module_id')?.value;
    if (!moduleId) {
        // Check any module for active QR
        try {
            const res = await fetch('../api/apis.php?action=active-qr&module_id=0', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            // Skip
        } catch (e) { }
        return;
    }

    try {
        const res = await fetch(`../api/apis.php?action=active-qr&module_id=${moduleId}`, {
            headers: { 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success && data.data) {
            activeQr = data.data;
            renderActiveQr();
        } else {
            activeQr = null;
            document.getElementById('activeQrInfo').classList.add('d-none');
            if (qrCountdownInterval) clearInterval(qrCountdownInterval);
        }
    } catch (e) { console.error(e); }
}

function renderActiveQr() {
    const info = document.getElementById('activeQrInfo');
    info.classList.remove('d-none');

    document.getElementById('activeQrCode').textContent = activeQr.qr_code;

    if (qrCountdownInterval) clearInterval(qrCountdownInterval);
    updateQrCountdown();
    qrCountdownInterval = setInterval(updateQrCountdown, 1000);
}

function updateQrCountdown() {
    if (!activeQr) return;

    const expiresAt = new Date(activeQr.expires_at).getTime();
    const now = Date.now();
    const diff = Math.max(0, Math.floor((expiresAt - now) / 1000));

    if (diff <= 0) {
        document.getElementById('activeQrInfo').classList.add('d-none');
        document.getElementById('qrModalCountdown').textContent = 'Expired';
        if (qrCountdownInterval) clearInterval(qrCountdownInterval);
        return;
    }

    const min = Math.floor(diff / 60);
    const sec = diff % 60;
    const display = `${min}:${String(sec).padStart(2, '0')}`;

    const el1 = document.getElementById('qrCountdown');
    const el2 = document.getElementById('qrModalCountdown');
    if (el1) el1.textContent = display;
    if (el2) el2.textContent = display;
}


// SHOW QR MODAL

function showQRModal() {
    if (!activeQr) {
        showToast('No active QR code', 'warning');
        return;
    }

    document.getElementById('qrModuleName').textContent = activeQr.module_name || 'Module';
    document.getElementById('qrModuleInfo').textContent =
        `Session: ${activeQr.session_date} • Valid until ${activeQr.end_time}`;
    document.getElementById('qrCodeText').textContent = activeQr.qr_code;

    // Generate QR using qrcodejs
    const container = document.getElementById('qrcodeContainer');
    container.innerHTML = '';
    qrObj = new QRCode(container, {
        text: activeQr.qr_code,
        width: 256,
        height: 256,
        colorDark: '#1a1a1a',
        colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
    });

    new bootstrap.Modal(document.getElementById('qrModal')).show();
}


// STUDENT CHECK-IN

async function checkIn() {
    const qrCode = document.getElementById('qrCodeInput').value.trim().toUpperCase();
    const messageDiv = document.getElementById('checkinMessage');

    if (!qrCode) {
        messageDiv.className = 'alert alert-warning';
        messageDiv.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Please enter a QR code';
        messageDiv.classList.remove('d-none');
        return;
    }

    messageDiv.className = 'alert alert-info';
    messageDiv.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing check-in...';
    messageDiv.classList.remove('d-none');

    try {
        const res = await fetch('../api/apis.php?action=attendance&sub=checkin', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token
            },
            body: JSON.stringify({ qr_code: qrCode })
        });
        const data = await res.json();

        if (data.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.innerHTML = `<i class="fas fa-check-circle me-2"></i>${data.message}`;
            document.getElementById('qrCodeInput').value = '';
            await loadAttendance();
            setTimeout(() => messageDiv.classList.add('d-none'), 4000);
        } else {
            messageDiv.className = 'alert alert-danger';
            messageDiv.innerHTML = `<i class="fas fa-times-circle me-2"></i>${data.message || 'Check-in failed'}`;
        }
    } catch (e) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-times-circle me-2"></i>Network error';
    }
}


// STUDENT CHECK-OUT

async function checkOut() {
    const messageDiv = document.getElementById('checkinMessage');

    if (!confirm('Check out from your current session?')) return;

    try {
        const res = await fetch('../api/apis.php?action=attendance&sub=checkout', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token }
        });
        const data = await res.json();

        if (data.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.innerHTML = `<i class="fas fa-check-circle me-2"></i>${data.message}`;
            messageDiv.classList.remove('d-none');
            await loadAttendance();
            setTimeout(() => messageDiv.classList.add('d-none'), 4000);
        } else {
            messageDiv.className = 'alert alert-danger';
            messageDiv.innerHTML = `<i class="fas fa-times-circle me-2"></i>${data.message || 'Check-out failed'}`;
            messageDiv.classList.remove('d-none');
        }
    } catch (e) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="fas fa-times-circle me-2"></i>Network error';
        messageDiv.classList.remove('d-none');
    }
}


// REFRESH

async function refreshData() {
    document.getElementById('attendanceBody').innerHTML =
        '<tr><td colspan="8" class="text-center py-5"><div class="spinner-border text-primary"></div></td></tr>';
    await loadAttendance();
    if (canMark) await refreshQRStatus();
    showToast('Attendance refreshed', 'success');
}


// HELPERS

function resetFilters() {
    if (document.getElementById('filterStudent')) document.getElementById('filterStudent').value = '';
    if (document.getElementById('filterModule')) document.getElementById('filterModule').value = '';
    if (document.getElementById('filterStatus')) document.getElementById('filterStatus').value = '';
    if (document.getElementById('filterDate')) document.getElementById('filterDate').value = '';
    renderRecords();
}

function formatDate(dateStr) {
    if (!dateStr) return '';
    const d = new Date(dateStr);
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function formatTime(timeStr) {
    if (!timeStr) return '';
    const [h, m] = timeStr.split(':');
    const hour = parseInt(h);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const h12 = hour % 12 || 12;
    return `${h12}:${m} ${ampm}`;
}

function calculateDuration(checkIn, checkOut) {
    if (!checkIn || !checkOut) return '';
    const [h1, m1] = checkIn.split(':').map(Number);
    const [h2, m2] = checkOut.split(':').map(Number);
    let minutes = (h2 * 60 + m2) - (h1 * 60 + m1);
    if (minutes < 0) minutes += 24 * 60;
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    if (h === 0) return `${m}m`;
    return `${h}h ${m}m`;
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
    toast.style.cssText = `position:fixed;top:90px;right:20px;padding:14px 24px;
        background:${colors[type]};color:white;border-radius:10px;font-weight:600;
        z-index:9999;box-shadow:0 8px 32px rgba(0,0,0,0.2);`;
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>

<?php include 'includes/footer.php'; ?>