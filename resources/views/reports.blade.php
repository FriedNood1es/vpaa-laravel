@extends('layouts.dashboard')

@section('title', 'Reports - VPA Executive Dashboard')

@section('content')
<section class="reports-section">
    <!-- Section Header -->
    <div class="section-header">
        <div class="header-content">
            <h2>Reports</h2>
            <p class="section-description">Generate and view comprehensive academic performance reports</p>
        </div>
        <div class="header-actions">
            <button class="btn btn-primary" onclick="openReportGenerator()">
                <i class="fas fa-plus"></i>
                Generate Report
            </button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-content">
                <h3>Performance Reports</h3>
                <p class="stat-value">24</p>
                <span class="stat-change positive">+12% this month</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>Faculty Analysis</h3>
                <p class="stat-value">18</p>
                <span class="stat-change positive">+8% this month</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-content">
                <h3>Course Reports</h3>
                <p class="stat-value">42</p>
                <span class="stat-change negative">-3% this month</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-download"></i>
            </div>
            <div class="stat-content">
                <h3>Downloads</h3>
                <p class="stat-value">156</p>
                <span class="stat-change positive">+25% this month</span>
            </div>
        </div>
    </div>

    <!-- Report Categories -->
    <div class="report-categories">
        <h3>Report Categories</h3>
        <div class="category-grid">
            <div class="category-card" onclick="selectCategory('performance')">
                <div class="category-icon performance">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Performance Reports</h4>
                <p>Student and faculty performance analytics</p>
                <div class="category-stats">
                    <span class="report-count">24 reports</span>
                    <span class="last-updated">Updated 2 hours ago</span>
                </div>
            </div>
            
            <div class="category-card" onclick="selectCategory('faculty')">
                <div class="category-icon faculty">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h4>Faculty Analysis</h4>
                <p>Comprehensive faculty evaluation reports</p>
                <div class="category-stats">
                    <span class="report-count">18 reports</span>
                    <span class="last-updated">Updated 1 day ago</span>
                </div>
            </div>
            
            <div class="category-card" onclick="selectCategory('course')">
                <div class="category-icon course">
                    <i class="fas fa-book-open"></i>
                </div>
                <h4>Course Reports</h4>
                <p>Detailed course performance metrics</p>
                <div class="category-stats">
                    <span class="report-count">42 reports</span>
                    <span class="last-updated">Updated 3 hours ago</span>
                </div>
            </div>
            
            <div class="category-card" onclick="selectCategory('administrative')">
                <div class="category-icon administrative">
                    <i class="fas fa-cogs"></i>
                </div>
                <h4>Administrative</h4>
                <p>System and administrative reports</p>
                <div class="category-stats">
                    <span class="report-count">12 reports</span>
                    <span class="last-updated">Updated 5 hours ago</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="recent-reports">
        <div class="recent-header">
            <h3>Recent Reports</h3>
            <div class="filter-tabs">
                <button class="tab-btn active" onclick="filterReports('all')">All</button>
                <button class="tab-btn" onclick="filterReports('performance')">Performance</button>
                <button class="tab-btn" onclick="filterReports('faculty')">Faculty</button>
                <button class="tab-btn" onclick="filterReports('course')">Course</button>
            </div>
        </div>
        
        <div class="reports-list">
            <div class="report-item" data-category="performance">
                <div class="report-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="report-info">
                    <h4>Q1 2026 Performance Overview</h4>
                    <p>Comprehensive analysis of academic performance metrics</p>
                    <div class="report-meta">
                        <span class="report-date">March 15, 2026</span>
                        <span class="report-size">2.4 MB</span>
                        <span class="report-status published">Published</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn-icon" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-icon" title="Download">
                        <i class="fas fa-download"></i>
                    </button>
                    <button class="btn-icon" title="Share">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
            
            <div class="report-item" data-category="faculty">
                <div class="report-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="report-info">
                    <h4>Faculty Evaluation Summary</h4>
                    <p>Midterm faculty performance evaluation results</p>
                    <div class="report-meta">
                        <span class="report-date">March 14, 2026</span>
                        <span class="report-size">1.8 MB</span>
                        <span class="report-status draft">Draft</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn-icon" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-icon" title="Download">
                        <i class="fas fa-download"></i>
                    </button>
                    <button class="btn-icon" title="Share">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
            
            <div class="report-item" data-category="course">
                <div class="report-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="report-info">
                    <h4>Course Completion Rates</h4>
                    <p>Analysis of course completion and dropout rates</p>
                    <div class="report-meta">
                        <span class="report-date">March 13, 2026</span>
                        <span class="report-size">3.1 MB</span>
                        <span class="report-status published">Published</span>
                    </div>
                </div>
                <div class="report-actions">
                    <button class="btn-icon" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-icon" title="Download">
                        <i class="fas fa-download"></i>
                    </button>
                    <button class="btn-icon" title="Share">
                        <i class="fas fa-share"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h3>Quick Actions</h3>
        <div class="actions-grid">
            <button class="action-card" onclick="generateCustomReport()">
                <i class="fas fa-magic"></i>
                <span>Custom Report</span>
            </button>
            <button class="action-card" onclick="scheduleReport()">
                <i class="fas fa-clock"></i>
                <span>Schedule Report</span>
            </button>
            <button class="action-card" onclick="importData()">
                <i class="fas fa-upload"></i>
                <span>Import Data</span>
            </button>
            <button class="action-card" onclick="exportReports()">
                <i class="fas fa-file-export"></i>
                <span>Export All</span>
            </button>
        </div>
    </div>
</section>

<style>
/* Reports Section Styles */
.reports-section {
    max-width: 1400px;
    margin: 0 auto;
}

/* Section Header */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid var(--border-color);
}

.header-content h2 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.section-description {
    color: var(--text-light);
    font-size: 1rem;
    margin: 0;
}

.header-actions {
    display: flex;
    gap: 1rem;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), #1e3a8a);
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(153, 27, 27, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(153, 27, 27, 0.4);
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: var(--bg-white);
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    background: linear-gradient(135deg, var(--primary-color), #1e3a8a);
}

.stat-content h3 {
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-light);
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
}

.stat-change {
    font-size: 0.75rem;
    font-weight: 500;
}

.stat-change.positive {
    color: #10b981;
}

.stat-change.negative {
    color: var(--accent-color);
}

/* Report Categories */
.report-categories {
    background: var(--bg-white);
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}

.report-categories h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1.5rem;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 1.5rem;
}

.category-card {
    background: var(--bg-light);
    border-radius: 12px;
    padding: 1.5rem;
    border: 1px solid var(--border-color);
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
}

.category-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-color);
}

.category-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    margin: 0 auto 1rem;
}

.category-icon.performance {
    background: linear-gradient(135deg, #3b82f6, #1e40af);
}

.category-icon.faculty {
    background: linear-gradient(135deg, #10b981, #059669);
}

.category-icon.course {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.category-icon.administrative {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
}

.category-card h4 {
    font-size: 1.125rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.category-card p {
    font-size: 0.875rem;
    color: var(--text-light);
    margin-bottom: 1rem;
}

.category-stats {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.report-count {
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--primary-color);
}

.last-updated {
    font-size: 0.75rem;
    color: var(--text-light);
}

/* Recent Reports */
.recent-reports {
    background: var(--bg-white);
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}

.recent-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.recent-header h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-dark);
}

.filter-tabs {
    display: flex;
    gap: 0.5rem;
}

.tab-btn {
    background: transparent;
    border: 1px solid var(--border-color);
    padding: 0.5rem 1rem;
    border-radius: 6px;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn.active,
.tab-btn:hover {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.reports-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.report-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: var(--bg-light);
    border-radius: 8px;
    border: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.report-item:hover {
    background: white;
    box-shadow: var(--shadow-sm);
}

.report-icon {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: white;
    background: linear-gradient(135deg, var(--primary-color), #1e3a8a);
}

.report-info {
    flex: 1;
}

.report-info h4 {
    font-size: 1rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 0.25rem;
}

.report-info p {
    font-size: 0.875rem;
    color: var(--text-light);
    margin-bottom: 0.5rem;
}

.report-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.75rem;
}

.report-date {
    color: var(--text-light);
}

.report-size {
    color: var(--text-light);
}

.report-status {
    padding: 0.25rem 0.5rem;
    border-radius: 4px;
    font-weight: 500;
}

.report-status.published {
    background: #dcfce7;
    color: #166534;
}

.report-status.draft {
    background: #fef3c7;
    color: #92400e;
}

.report-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-icon {
    background: transparent;
    border: none;
    color: var(--text-light);
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.btn-icon:hover {
    background: white;
    color: var(--primary-color);
}

/* Quick Actions */
.quick-actions {
    background: var(--bg-white);
    border-radius: 12px;
    padding: 2rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border-color);
}

.quick-actions h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 1.5rem;
}

.actions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
}

.action-card {
    background: var(--bg-light);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 1rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
    font-weight: 500;
    color: var(--text-dark);
}

.action-card:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.action-card i {
    font-size: 1.5rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .section-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .category-grid {
        grid-template-columns: 1fr;
    }
    
    .recent-header {
        flex-direction: column;
        gap: 1rem;
        align-items: flex-start;
    }
    
    .filter-tabs {
        flex-wrap: wrap;
    }
    
    .report-item {
        flex-direction: column;
        text-align: center;
    }
    
    .report-meta {
        justify-content: center;
    }
    
    .actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>

<script>
function openReportGenerator() {
    // Placeholder for report generator modal
    console.log('Opening report generator...');
}

function selectCategory(category) {
    console.log('Selected category:', category);
    // Add category selection logic
}

function filterReports(category) {
    // Update active tab
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
    
    // Filter reports
    document.querySelectorAll('.report-item').forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}

function generateCustomReport() {
    console.log('Generating custom report...');
}

function scheduleReport() {
    console.log('Opening schedule report...');
}

function importData() {
    console.log('Opening import data...');
}

function exportReports() {
    console.log('Exporting all reports...');
}
</script>
@endsection
