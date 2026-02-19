// Executive Dashboard JavaScript

// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // checkAuthentication(); // Removed to prevent redirect loop with Laravel Auth
    initializeCharts();
    setupEventListeners();
    setupSidebarToggle();
    setupEntryPointAnimations();
});

// Check Authentication and Role
function checkAuthentication() {
    const urlParams = new URLSearchParams(window.location.search);
    const role = urlParams.get('role');
    const user = urlParams.get('user');
    
    if (!role || !user) {
        // Redirect to login if not authenticated
        window.location.href = 'login.html';
        return;
    }
    
    // Update UI based on role
    updateUIForRole(role, user);
}

// Update UI Based on Role
function updateUIForRole(role, userName) {
    // Update user profile in top bar
    const userProfile = document.querySelector('.user-profile span');
    if (userProfile) {
        userProfile.textContent = userName;
    }
    
    // Update current user info in dashboard overview
    const currentRoleBadge = document.querySelector('.user-role-badge span');
    if (currentRoleBadge) {
        const roleNames = {
            admin: 'System Admin',
            vpaa: 'VPAA Officer', 
            staff: 'VPAA Staff'
        };
        currentRoleBadge.textContent = roleNames[role] || 'Unknown Role';
    }
    
    // Update access level
    const accessLevel = document.querySelector('.access-level span');
    if (accessLevel) {
        const accessLevels = {
            admin: 'Full System Access',
            vpaa: 'Executive Level',
            staff: 'Limited Access'
        };
        accessLevel.textContent = accessLevels[role] || 'Unknown Access';
    }
    
    // Show/hide features based on role
    updateFeaturesForRole(role);
    
    // Update role icon
    const roleIcon = document.querySelector('.user-role-badge i');
    if (roleIcon) {
        const roleIcons = {
            admin: 'fa-user-shield',
            vpaa: 'fa-user-tie',
            staff: 'fa-user'
        };
        roleIcon.className = `fas ${roleIcons[role] || 'fa-user'}`;
    }
}

// Update Features Based on Role
function updateFeaturesForRole(role) {
    // Hide all role-specific elements first
    document.querySelectorAll('[data-role-required]').forEach(el => {
        el.style.display = 'none';
    });
    
    // Show elements for current role
    document.querySelectorAll(`[data-roles~="${role}"]`).forEach(el => {
        el.style.display = '';
    });
    
    // Disable certain features for staff
    if (role === 'staff') {
        disableStaffFeatures();
    }
    
    // Enable all features for admin
    if (role === 'admin') {
        enableAdminFeatures();
    }
}

// Disable Staff Features
function disableStaffFeatures() {
    // Disable export functionality
    const exportBtn = document.querySelector('.btn-export');
    if (exportBtn) {
        exportBtn.disabled = true;
        exportBtn.style.opacity = '0.5';
        exportBtn.style.cursor = 'not-allowed';
        exportBtn.title = 'Access denied - Staff role';
    }
    
    // Disable add course functionality
    const addBtn = document.querySelector('.btn-add');
    if (addBtn) {
        addBtn.disabled = true;
        addBtn.style.opacity = '0.5';
        addBtn.style.cursor = 'not-allowed';
        addBtn.title = 'Access denied - Staff role';
    }
    
    // Hide certain sidebar items
    const settingsItem = document.querySelector('a[href="#settings"]');
    if (settingsItem) {
        settingsItem.parentElement.style.display = 'none';
    }
}

// Enable Admin Features
function enableAdminFeatures() {
    // All features are enabled by default for admin
    console.log('Admin features enabled');
}

// Logout Function
function logout() {
    localStorage.removeItem('vpaSession');
    window.location.href = 'login.html';
}

// Add logout button to user profile
document.addEventListener('DOMContentLoaded', function() {
    // Removed click handler that was interfering with logout button
    // const userProfile = document.querySelector('.user-profile');
    // if (userProfile) {
    //     userProfile.style.cursor = 'pointer';
    //     userProfile.addEventListener('click', function() {
    //         showUserMenu();
    //     });
    // }
});

// Show User Menu
function showUserMenu() {
    // Remove existing menu
    const existingMenu = document.querySelector('.user-menu');
    if (existingMenu) {
        existingMenu.remove();
        return;
    }
    
    // Create user menu
    const menu = document.createElement('div');
    menu.className = 'user-menu';
    menu.innerHTML = `
        <div class="user-menu-item" onclick="logout()">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </div>
    `;
    
    // Add styles
    const menuStyles = `
        .user-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            z-index: 1001;
            min-width: 150px;
            animation: slideDown 0.3s ease;
        }
        
        .user-menu-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
            color: var(--text-dark);
            font-size: 0.875rem;
        }
        
        .user-menu-item:hover {
            background: var(--bg-light);
        }
    `;
    
    // Add styles to head
    const styleSheet = document.createElement('style');
    styleSheet.textContent = menuStyles;
    document.head.appendChild(styleSheet);
    
    // Position menu
    const userProfile = document.querySelector('.user-profile');
    const rect = userProfile.getBoundingClientRect();
    menu.style.position = 'fixed';
    menu.style.top = rect.bottom + 'px';
    menu.style.right = (window.innerWidth - rect.right) + 'px';
    
    // Add to body
    document.body.appendChild(menu);
    
    // Close menu when clicking outside
    setTimeout(() => {
        document.addEventListener('click', function closeMenu() {
            menu.remove();
            document.removeEventListener('click', closeMenu);
        });
    }, 100);
}

// Chart Configuration
function initializeCharts() {
    // Enrollment Trends Chart
    const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
    new Chart(enrollmentCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Undergraduate',
                data: [8500, 8800, 9200, 9100, 9500, 9800],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4
            }, {
                label: 'Graduate',
                data: [3200, 3400, 3600, 3500, 3800, 4000],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Revenue Distribution Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revenueCtx, {
        type: 'doughnut',
        data: {
            labels: ['Tuition', 'Research Grants', 'Endowments', 'Other'],
            datasets: [{
                data: [65, 20, 10, 5],
                backgroundColor: [
                    '#3b82f6',
                    '#10b981',
                    '#f59e0b',
                    '#8b5cf6'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Department Performance Chart
    const performanceCtx = document.getElementById('performanceChart').getContext('2d');
    new Chart(performanceCtx, {
        type: 'bar',
        data: {
            labels: ['CS', 'Engineering', 'Business', 'Medicine', 'Arts'],
            datasets: [{
                label: 'Student Satisfaction',
                data: [92, 88, 85, 90, 87],
                backgroundColor: '#3b82f6'
            }, {
                label: 'Completion Rate',
                data: [89, 91, 87, 93, 85],
                backgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });

    // Student Satisfaction Chart
    const satisfactionCtx = document.getElementById('satisfactionChart').getContext('2d');
    new Chart(satisfactionCtx, {
        type: 'radar',
        data: {
            labels: ['Teaching Quality', 'Resources', 'Support Services', 'Facilities', 'Career Services'],
            datasets: [{
                label: 'Current Semester',
                data: [88, 82, 85, 90, 79],
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.2)'
            }, {
                label: 'Previous Semester',
                data: [85, 80, 82, 88, 75],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.2)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                r: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
}

// Setup Event Listeners
function setupEventListeners() {
    // Filter changes
    const filters = document.querySelectorAll('.filter-group select');
    filters.forEach(filter => {
        filter.addEventListener('change', handleFilterChange);
    });

    // Reset filters button
    const resetButton = document.querySelector('.reset-filters');
    if (resetButton) {
        resetButton.addEventListener('click', resetFilters);
    }

    // Export button
    const exportButton = document.querySelector('.btn-export');
    if (exportButton) {
        exportButton.addEventListener('click', exportData);
    }

    // Add course button
    const addButton = document.querySelector('.btn-add');
    if (addButton) {
        addButton.addEventListener('click', addCourse);
    }

    // Chart period selectors
    const chartPeriods = document.querySelectorAll('.chart-period');
    chartPeriods.forEach(period => {
        period.addEventListener('change', handleChartPeriodChange);
    });

    // Table action buttons
    const actionButtons = document.querySelectorAll('.btn-action');
    actionButtons.forEach(button => {
        button.addEventListener('click', handleTableAction);
    });

    // User profile dropdown
    const userProfile = document.querySelector('.user-profile');
    if (userProfile) {
        userProfile.addEventListener('click', toggleUserMenu);
    }

    // Notifications
    const notifications = document.querySelector('.notifications');
    if (notifications) {
        notifications.addEventListener('click', toggleNotifications);
    }
}

// Sidebar Toggle for Mobile
function setupSidebarToggle() {
    // Create mobile menu toggle button
    const topBar = document.querySelector('.top-bar-left');
    const mobileToggle = document.createElement('button');
    mobileToggle.className = 'mobile-menu-toggle';
    mobileToggle.innerHTML = '<i class="fas fa-bars"></i>';
    mobileToggle.style.cssText = `
        background: none;
        border: none;
        color: var(--text-dark);
        font-size: 1.25rem;
        cursor: pointer;
        margin-right: 1rem;
        display: none;
    `;
    
    topBar.insertBefore(mobileToggle, topBar.firstChild);
    
    mobileToggle.addEventListener('click', toggleSidebar);
    
    // Show mobile toggle on small screens
    const mediaQuery = window.matchMedia('(max-width: 768px)');
    mediaQuery.addListener((e) => {
        if (e.matches) {
            mobileToggle.style.display = 'block';
        } else {
            mobileToggle.style.display = 'none';
            document.querySelector('.sidebar').classList.remove('active');
        }
    });
    
    // Initial check
    if (mediaQuery.matches) {
        mobileToggle.style.display = 'block';
    }
}

function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.classList.toggle('active');
}

// Filter Handling
function handleFilterChange(event) {
    console.log('Filter changed:', event.target.id, event.target.value);
    // Here you would typically make an API call to filter data
    updateDashboardData();
}

function resetFilters() {
    const filters = document.querySelectorAll('.filter-group select');
    filters.forEach(filter => {
        filter.selectedIndex = 0;
    });
    updateDashboardData();
}

// Data Update Functions
function updateDashboardData() {
    // Simulate data update with loading state
    showLoadingState();
    
    setTimeout(() => {
        hideLoadingState();
        // Update charts and tables with new data
        console.log('Dashboard data updated');
    }, 1000);
}

function showLoadingState() {
    // Add loading indicators
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.style.opacity = '0.5';
    });
}

function hideLoadingState() {
    // Remove loading indicators
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        card.style.opacity = '1';
    });
}

// Export Functionality
function exportData() {
    console.log('Exporting data...');
    // Simulate export functionality
    const data = generateExportData();
    downloadCSV(data, 'dashboard_export.csv');
}

function generateExportData() {
    // Generate sample CSV data
    let csv = 'Course Code,Course Name,Department,Students,Status,Completion,Credits\n';
    
    const rows = document.querySelectorAll('.course-table tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const rowData = Array.from(cells).slice(0, -1).map(cell => 
            cell.textContent.trim()
        ).join(',');
        csv += rowData + '\n';
    });
    
    return csv;
}

function downloadCSV(data, filename) {
    const blob = new Blob([data], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Add Course Function
function addCourse() {
    console.log('Adding new course...');
    // Here you would typically open a modal or navigate to a form
    alert('Add Course functionality would be implemented here');
}

// Chart Period Change
function handleChartPeriodChange(event) {
    console.log('Chart period changed:', event.target.value);
    // Update charts with new period data
    updateChartsPeriod(event.target.value);
}

function updateChartsPeriod(period) {
    // Simulate updating charts with new period data
    showLoadingState();
    setTimeout(() => {
        hideLoadingState();
        console.log('Charts updated for period:', period);
    }, 500);
}

// Table Actions
function handleTableAction(event) {
    event.stopPropagation();
    const button = event.currentTarget;
    const row = button.closest('tr');
    
    // Create dropdown menu
    const existingMenu = document.querySelector('.action-menu');
    if (existingMenu) {
        existingMenu.remove();
    }
    
    const menu = document.createElement('div');
    menu.className = 'action-menu';
    menu.innerHTML = `
        <div class="action-menu-item" onclick="viewCourseDetails()">View Details</div>
        <div class="action-menu-item" onclick="editCourse()">Edit Course</div>
        <div class="action-menu-item" onclick="viewStudents()">View Students</div>
        <div class="action-menu-item" onclick="generateReport()">Generate Report</div>
    `;
    
    menu.style.cssText = `
        position: absolute;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        min-width: 150px;
    `;
    
    const rect = button.getBoundingClientRect();
    menu.style.top = rect.bottom + 'px';
    menu.style.left = rect.left + 'px';
    
    document.body.appendChild(menu);
    
    // Close menu when clicking outside
    setTimeout(() => {
        document.addEventListener('click', function closeMenu() {
            menu.remove();
            document.removeEventListener('click', closeMenu);
        });
    }, 100);
}

// User Menu Toggle
function toggleUserMenu() {
    console.log('User menu toggled');
    // Implement user dropdown menu
}

// Notifications Toggle
function toggleNotifications() {
    console.log('Notifications toggled');
    // Implement notifications dropdown
}

// Action Menu Functions
function viewCourseDetails() {
    console.log('View course details');
}

function editCourse() {
    console.log('Edit course');
}

function viewStudents() {
    console.log('View students');
}

function generateReport() {
    console.log('Generate report');
}

// Search Functionality
const searchInput = document.querySelector('.search-bar input');
if (searchInput) {
    searchInput.addEventListener('input', function(event) {
        const searchTerm = event.target.value.toLowerCase();
        filterTable(searchTerm);
    });
}

function filterTable(searchTerm) {
    const rows = document.querySelectorAll('.course-table tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
}

// Entry Point Modal Functions
function showEntryPointModal() {
    const modal = document.getElementById('entryPointModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeEntryPointModal() {
    const modal = document.getElementById('entryPointModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Entry Point Animations
function setupEntryPointAnimations() {
    // Animate flow steps on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
            }
        });
    }, observerOptions);
    
    // Add click handlers to flow steps in modal
    const flowSteps = document.querySelectorAll('.entry-point-modal .flow-step');
    flowSteps.forEach((step, index) => {
        step.addEventListener('click', () => {
            showStepDetails(index);
        });
    });
    
    // Add click handlers to role cards in modal
    const roleCards = document.querySelectorAll('.entry-point-modal .role-card');
    roleCards.forEach(card => {
        card.addEventListener('click', () => {
            const role = card.querySelector('h4').textContent;
            showRoleDetails(role);
        });
    });
    
    // Close modal on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEntryPointModal();
        }
    });
}

// Show step details modal
function showStepDetails(stepIndex) {
    const steps = [
        { title: 'Database Connection', description: 'PostgreSQL database connection is established to verify system availability and user credentials.' },
        { title: 'User Authentication', description: 'Users enter their credentials on the login page for identity verification.' },
        { title: 'Role Validation', description: 'System checks user permissions and assigns appropriate access levels based on their role.' },
        { title: 'Dashboard Access', description: 'Users are redirected to their personalized dashboard based on their verified role and permissions.' }
    ];
    
    const step = steps[stepIndex];
    showModal(step.title, step.description);
}

// Show role details modal
function showRoleDetails(role) {
    const roleDetails = {
        'System Admin': 'System Administrators have complete access to all system features including user management, system configuration, and database administration.',
        'VPAA Officer': 'VPAA Officers have executive-level access to view all analytics, generate comprehensive reports, and oversee strategic academic initiatives.',
        'VPAA Staff': 'VPAA Staff members have limited access to specific modules relevant to their responsibilities, including course management and basic reporting.'
    };
    
    const description = roleDetails[role] || 'Role details not available.';
    showModal(role, description);
}

// Modal functionality
function showModal(title, content) {
    // Remove existing modal if any
    const existingModal = document.querySelector('.modal');
    if (existingModal) {
        existingModal.remove();
    }
    
    // Create modal
    const modal = document.createElement('div');
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-overlay" onclick="closeModal()"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3>${title}</h3>
                <button class="modal-close" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <p>${content}</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="closeModal()">Close</button>
            </div>
        </div>
    `;
    
    // Add modal styles
    const modalStyles = `
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
        
        .modal-content {
            position: relative;
            background: white;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: var(--shadow-xl);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        
        .modal-header h3 {
            margin: 0;
            color: var(--text-dark);
        }
        
        .modal-close {
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 1.25rem;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .modal-close:hover {
            background: var(--bg-light);
            color: var(--text-dark);
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-body p {
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: #1e3a8a;
        }
    `;
    
    // Add styles to head
    const styleSheet = document.createElement('style');
    styleSheet.textContent = modalStyles;
    document.head.appendChild(styleSheet);
    
    // Add modal to body
    document.body.appendChild(modal);
    
    // Close modal on escape key
    const escapeHandler = (e) => {
        if (e.key === 'Escape') {
            closeModal();
        }
    };
    document.addEventListener('keydown', escapeHandler);
    
    // Store handler for cleanup
    modal.dataset.escapeHandler = 'true';
}

// Close modal function
function closeModal() {
    const modal = document.querySelector('.modal');
    if (modal) {
        modal.remove();
        // Remove escape handler
        document.removeEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    }
}

// Add action menu styles
const style = document.createElement('style');
style.textContent = `
    .action-menu-item {
        padding: 0.5rem 1rem;
        cursor: pointer;
        font-size: 0.875rem;
        color: var(--text-dark);
        border-bottom: 1px solid var(--border-color);
        transition: background-color 0.3s ease;
    }
    
    .action-menu-item:last-child {
        border-bottom: none;
    }
    
    .action-menu-item:hover {
        background: var(--bg-light);
    }
    
    .mobile-menu-toggle {
        display: none;
    }
    
    @media (max-width: 768px) {
        .mobile-menu-toggle {
            display: block !important;
        }
    }
`;
document.head.appendChild(style);
