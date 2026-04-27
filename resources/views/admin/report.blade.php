@extends('layout.app')

@section('title', 'Reports & Analytics')

@section('content')

<style>
    /* Card Styles */
    .dash-card {
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1rem;
        background: #ffffff;
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }
    .chart-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.06) !important;
    }
    
    /* Table Styles */
    .table-modern {
        --bs-table-bg: transparent;
        margin-bottom: 0;
    }
    .table-modern thead th {
        border-bottom: 2px solid #f1f3f5;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
    }
    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px dashed #e9ecef;
        color: #495057;
        vertical-align: middle;
    }
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }
    .table-modern tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
    }

    /* Form Controls */
    .form-control-modern {
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
        box-shadow: none !important;
        transition: border-color 0.2s ease;
    }
    .form-control-modern:focus {
        border-color: #0d6efd;
    }

    /* Badges & Pills */
    .stat-pill {
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.4em 0.8em;
        border-radius: 50rem;
    }
    
    /* Chart Container */
    .chart-wrapper {
        position: relative;
        height: 250px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="main-content py-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-0 text-dark">Reports & Analytics</h4>
            <p class="text-muted small mb-0">Monitor user progress, category performance, and filter metrics.</p>
        </div>
        <div>
            <a href="{{ route('report.download') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm rounded-pill px-4">
                <i class="fas fa-file-csv"></i> Download CSV
            </a>
        </div>
    </div>

    <div class="card dash-card shadow-sm p-4 mb-4">
        <div class="d-flex align-items-center mb-3">
            <i class="fas fa-filter text-muted me-2"></i>
            <h6 class="mb-0 fw-bold text-dark">Filter Progress</h6>
        </div>
        
        <form method="GET" action="{{ route('reports') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label text-muted small fw-semibold">Grade Level</label>
                <select class="form-select form-control-modern" name="grade_level">
                    <option value="">All Grades</option>
                    @for($i = 1; $i <= 6; $i++)
                        <option value="{{ $i }}" {{ (isset($filter['grade_level']) && $filter['grade_level'] == $i) ? 'selected' : '' }}>
                            Grade {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label text-muted small fw-semibold">Section</label>
                <select class="form-select form-control-modern" name="section">
                    <option value="">All Sections</option>
                    @foreach(['A','B','C','D','E','F'] as $sec)
                        <option value="{{ $sec }}" {{ (isset($filter['section']) && $filter['section'] == $sec) ? 'selected' : '' }}>
                            Section {{ $sec }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-dark w-100 rounded-pill">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>

    <div class="card dash-card shadow-sm mb-5 overflow-hidden">
        <div class="p-4 border-bottom bg-light bg-opacity-50">
            <h6 class="mb-0 fw-bold text-dark"><i class="fas fa-list-ol text-muted me-2"></i>User Progress Report</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-modern align-middle w-100">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Category</th>
                        <th>Level</th>
                        <th class="text-center">Stars</th>
                        <th class="text-center">Points</th>
                        <th class="text-end">Date Unlocked</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($unlockedLevels as $progress)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ strtoupper(substr($progress->user->name ?? 'N', 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $progress->user->name ?? 'N/A' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">
                                    {{ ucfirst($progress->category) }}
                                </span>
                            </td>
                            <td><span class="fw-medium text-dark">Lv. {{ $progress->level }}</span></td>
                            <td class="text-center">
                                <span class="badge bg-warning bg-opacity-10 text-dark border stat-pill">
                                    <i class="fas fa-star text-warning me-1"></i> {{ $progress->stars }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info bg-opacity-10 text-dark border stat-pill">
                                    <i class="fas fa-award text-info me-1"></i> {{ $progress->points }}
                                </span>
                            </td>
                            <td class="text-end text-muted small">
                                <i class="far fa-calendar-alt me-1"></i> {{ $progress->created_at->format('M d, Y') }} <br>
                                <span style="font-size: 0.7rem;">{{ $progress->created_at->format('h:i A') }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-folder-open text-muted fs-3"></i>
                                </div>
                                <h6 class="fw-bold text-dark">No progress data found</h6>
                                <p class="text-muted small mb-0">Try adjusting your filters or wait for users to play.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mb-4 mt-5">
        <h5 class="fw-bold text-dark mb-0"><i class="fas fa-chart-pie text-muted me-2"></i>Visual Analytics</h5>
    </div>

    <div class="row g-4 mb-5">
        
        <div class="col-md-6">
            <div class="card dash-card chart-card shadow-sm h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-0 fw-bold text-dark">Average Stars per Category</h6>
                    <button class="btn btn-sm btn-light border text-muted px-3 rounded-pill" onclick="downloadChart('avgStarsChart', 'Avg_Stars_Category')" title="Download Chart">
                        <i class="fas fa-download me-1"></i> Save
                    </button>
                </div>
                <div class="chart-wrapper">
                    <canvas id="avgStarsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dash-card chart-card shadow-sm h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-0 fw-bold text-dark">Total Stars per User</h6>
                    <button class="btn btn-sm btn-light border text-muted px-3 rounded-pill" onclick="downloadChart('starsPerUserChart', 'Stars_Per_User')" title="Download Chart">
                        <i class="fas fa-download me-1"></i> Save
                    </button>
                </div>
                <div class="chart-wrapper">
                    <canvas id="starsPerUserChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dash-card chart-card shadow-sm h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-0 fw-bold text-dark">Average Points per Category</h6>
                    <button class="btn btn-sm btn-light border text-muted px-3 rounded-pill" onclick="downloadChart('avgPointsChart', 'Avg_Points_Category')" title="Download Chart">
                        <i class="fas fa-download me-1"></i> Save
                    </button>
                </div>
                <div class="chart-wrapper">
                    <canvas id="avgPointsChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card dash-card chart-card shadow-sm h-100 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="mb-0 fw-bold text-dark">Levels Unlocked per User</h6>
                    <button class="btn btn-sm btn-light border text-muted px-3 rounded-pill" onclick="downloadChart('levelsPerUserChart', 'Levels_Per_User')" title="Download Chart">
                        <i class="fas fa-download me-1"></i> Save
                    </button>
                </div>
                <div class="chart-wrapper">
                    <canvas id="levelsPerUserChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartData = @json($chartData);

    // Helper: Convert user_id to name
    const getUserName = (id) => chartData.userNames[id] ?? `User ${id}`;

    // Universal Chart.js defaults for a cleaner look
    Chart.defaults.font.family = "'Inter', 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif";
    Chart.defaults.color = '#6c757d';
    Chart.defaults.scale.grid.color = 'rgba(0, 0, 0, 0.05)';
    Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(0, 0, 0, 0.8)';
    Chart.defaults.plugins.tooltip.padding = 10;
    Chart.defaults.plugins.tooltip.cornerRadius = 8;

    // Chart 1: Average Stars per Category
    new Chart(document.getElementById('avgStarsChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(chartData.avgStarsPerCategory),
            datasets: [{
                label: 'Avg Stars',
                data: Object.values(chartData.avgStarsPerCategory),
                backgroundColor: 'rgba(255, 193, 7, 0.8)', // Bootstrap warning color
                borderRadius: 4, // Modern rounded bars
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } } // Cleaner without redundant legend
        }
    });

    // Chart 2: Average Points per Category (Pie)
    new Chart(document.getElementById('avgPointsChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(chartData.avgPointsPerCategory),
            datasets: [{
                label: 'Avg Points',
                data: Object.values(chartData.avgPointsPerCategory),
                backgroundColor: [
                    'rgba(13, 110, 253, 0.8)', // Primary
                    'rgba(25, 135, 84, 0.8)',  // Success
                    'rgba(220, 53, 69, 0.8)',  // Danger
                    'rgba(255, 193, 7, 0.8)',  // Warning
                    'rgba(111, 66, 193, 0.8)', // Purple
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });

    // Chart 3: Levels per User (Doughnut)
    new Chart(document.getElementById('levelsPerUserChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(chartData.levelsPerUser).map(getUserName),
            datasets: [{
                label: 'Levels Unlocked',
                data: Object.values(chartData.levelsPerUser),
                backgroundColor: [
                    'rgba(32, 201, 151, 0.8)', // Teal
                    'rgba(13, 202, 240, 0.8)', // Info
                    'rgba(253, 126, 20, 0.8)', // Orange
                    'rgba(102, 16, 242, 0.8)', // Indigo
                    'rgba(214, 51, 132, 0.8)', // Pink
                ],
                borderWidth: 2,
                borderColor: '#ffffff',
                cutout: '65%' // Sleeker doughnut ring
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right' }
            }
        }
    });

    // Chart 4: Total Stars per User
    new Chart(document.getElementById('starsPerUserChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(chartData.starsPerUser).map(getUserName),
            datasets: [{
                label: 'Total Stars',
                data: Object.values(chartData.starsPerUser),
                backgroundColor: 'rgba(111, 66, 193, 0.8)', // Purple
                borderRadius: 4,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // Download Function Setup
    function downloadChart(canvasId, filename) {
        const canvas = document.getElementById(canvasId);
        
        // Create a temporary canvas to draw the white background (prevents transparent PNG issues)
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = canvas.width;
        tempCanvas.height = canvas.height;
        const ctx = tempCanvas.getContext('2d');
        
        // Fill background with white
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
        
        // Draw the chart over the white background
        ctx.drawImage(canvas, 0, 0);

        const link = document.createElement('a');
        link.href = tempCanvas.toDataURL('image/png');
        link.download = filename + '.png';
        link.click();
    }
</script>

@endsection