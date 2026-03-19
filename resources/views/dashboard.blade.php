@extends('layouts.dashboard')

@section('title', 'Dashboard - VPA Executive Dashboard')

@section('content')
<!-- Dashboard Header Actions -->
<div class="dashboard-actions" style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
    <!-- Selection Controls -->
    <div class="selection-controls" style="display: flex; gap: 1rem; align-items: center;">
        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Academic Year</label>
            <select id="dashboard_academic_year" class="form-control" style="padding: 0.5rem; border-radius: 6px; border: 1px solid #ddd;" onchange="updateDashboardSemester()">
                <option value="">Select Year</option>
                <option value="2025-2026" {{ $academicYear == '2025-2026' ? 'selected' : '' }}>2025-2026</option>
                <option value="2024-2025" {{ $academicYear == '2024-2025' ? 'selected' : '' }}>2024-2025</option>
            </select>
        </div>
        
        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Semester</label>
            <select id="dashboard_semester" class="form-control" style="padding: 0.5rem; border-radius: 6px; border: 1px solid #ddd;" onchange="updateDashboardGradingPhase()" disabled>
                <option value="">Select Semester</option>
                <option value="1st" {{ request('semester') == '1st' ? 'selected' : '' }}>1st Semester</option>
                <option value="2nd" {{ request('semester') == '2nd' ? 'selected' : '' }}>2nd Semester</option>
            </select>
        </div>
        
        <div class="form-group">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Term</label>
            <select id="dashboard_grading_phase" class="form-control" style="padding: 0.5rem; border-radius: 6px; border: 1px solid #ddd;" onchange="updateDashboard()" disabled>
                <option value="">Select Term</option>
                <option value="midterm" {{ $gradingPhase == 'midterm' ? 'selected' : '' }}>Midterm</option>
                <option value="final" {{ $gradingPhase == 'final' ? 'selected' : '' }}>Final</option>
            </select>
        </div>
    </div>
    
    <!-- Upload Button -->
    <a href="{{ route('upload.index') }}" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; padding: 0.75rem 1.5rem; background: #991b1b; color: white; border-radius: 8px; font-weight: 600;">
        <i class="fas fa-file-excel"></i>
        <span>Upload Excel Data</span>
    </a>
</div>

<!-- Midterm Performance Summary Section -->
<section class="midterm-section">
    <h2>
        @if($semester)
            {{ ucfirst($semester) }} Semester {{ ucfirst($gradingPhase) }} Performance Summary — AY {{ $academicYear }}
        @else
            {{ ucfirst($gradingPhase) }} Performance Summary — AY {{ $academicYear }}
        @endif
    </h2>
    
    <!-- PSA: Temporary Test Data -->
    <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem; color: #92400e;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
            <strong>Note:</strong> The data below is temporary test data for demonstration purposes only.
        </div>
    </div>
    
    @if(($academicYear == '2025-2026' && $semester == '1st' && $gradingPhase == 'midterm'))
    <div class="midterm-table-wrapper">
        <table class="midterm-table">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Description</th>
                    <th>Section</th>
                    <th># of Students</th>
                    <th>Teachers</th>
                    <th>Students</th>
                    <th>Passed</th>
                    <th>Failed</th>
                    <th>Item Average</th>
                    <th>Item Analysis Link Result</th>
                </tr>
            </thead>
            <tbody>
                <!-- HMC 1 -->
                <tr>
                    <td rowspan="3">HMC 1</td>
                    <td rowspan="3">Risk Management as Applied to Safety, Security, and Sanitation</td>
                    <td rowspan="3">10</td>
                    <td rowspan="3">228</td>
                    <td>Quinto</td>
                    <td>23</td>
                    <td>22</td>
                    <td>1</td>
                    <td rowspan="3">88.4%</td>
                    <td rowspan="3">
                        <a href="#" class="link-analysis">View Link</a>
                    </td>
                </tr>
                <tr>
                    <td>Bariquit</td>
                    <td>21</td>
                    <td>19</td>
                    <td>2</td>
                </tr>
                <tr>
                    <td>Quinones</td>
                    <td>25</td>
                    <td>18</td>
                    <td>7</td>
                </tr>

                <!-- HMC 3 -->
                <tr>
                    <td rowspan="3">HMC 3</td>
                    <td rowspan="3">Micro Perspective of Tourism and Hospitality</td>
                    <td rowspan="3">9</td>
                    <td rowspan="3">347</td>
                    <td>Quinto</td>
                    <td>39</td>
                    <td>39</td>
                    <td>0</td>
                    <td rowspan="3">91.2%</td>
                    <td rowspan="3">
                        <a href="#" class="link-analysis">View Link</a>
                    </td>
                </tr>
                <tr>
                    <td>Eroy</td>
                    <td>40</td>
                    <td>38</td>
                    <td>2</td>
                </tr>
                <tr>
                    <td>Bruno</td>
                    <td>32</td>
                    <td>32</td>
                    <td>0</td>
                </tr>
            </tbody>
        </table>
    </div>
    @elseif($academicYear == '2025-2026' && $semester == '2nd' && $gradingPhase == 'midterm')
    <div class="midterm-table-wrapper">
        <table class="midterm-table">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Description</th>
                    <th>Section</th>
                    <th># of Students</th>
                    <th>Teachers</th>
                    <th>Students</th>
                    <th>Passed</th>
                    <th>Failed</th>
                    <th>Item Average</th>
                    <th>Item Analysis Link Result</th>
                </tr>
            </thead>
            <tbody>
                <!-- HMC 1 - 2nd Semester Data -->
                <tr>
                    <td rowspan="3">HMC 1</td>
                    <td rowspan="3">Risk Management as Applied to Safety, Security, and Sanitation</td>
                    <td rowspan="3">11</td>
                    <td rowspan="3">195</td>
                    <td>Santos</td>
                    <td>20</td>
                    <td>18</td>
                    <td>2</td>
                    <td rowspan="3">85.2%</td>
                    <td rowspan="3">
                        <a href="#" class="link-analysis">View Link</a>
                    </td>
                </tr>
                <tr>
                    <td>Reyes</td>
                    <td>22</td>
                    <td>20</td>
                    <td>2</td>
                </tr>
                <tr>
                    <td>Mendoza</td>
                    <td>18</td>
                    <td>15</td>
                    <td>3</td>
                </tr>

                <!-- HMC 3 - 2nd Semester Data -->
                <tr>
                    <td rowspan="3">HMC 3</td>
                    <td rowspan="3">Micro Perspective of Tourism and Hospitality</td>
                    <td rowspan="3">8</td>
                    <td rowspan="3">298</td>
                    <td>Del Rosario</td>
                    <td>35</td>
                    <td>32</td>
                    <td>3</td>
                    <td rowspan="3">89.1%</td>
                    <td rowspan="3">
                        <a href="#" class="link-analysis">View Link</a>
                    </td>
                </tr>
                <tr>
                    <td>Torres</td>
                    <td>28</td>
                    <td>25</td>
                    <td>3</td>
                </tr>
                <tr>
                    <td>Villanueva</td>
                    <td>24</td>
                    <td>20</td>
                    <td>4</td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
    <div class="placeholder-content" style="padding: 2rem; background: white; border-radius: 8px; border: 1px solid #e3e3e0; text-align: center; color: #706f6c;">
        <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
        <p>
            @if($semester)
                No data available for AY {{ $academicYear }}, {{ ucfirst($semester) }} Semester {{ ucfirst($gradingPhase) }}.
            @else
                No data available for AY {{ $academicYear }}, {{ ucfirst($gradingPhase) }}.
            @endif
        </p>
    </div>
    @endif
</section>

<script>
function updateDashboardSemester() {
    const academicYear = document.getElementById('dashboard_academic_year').value;
    const semesterSelect = document.getElementById('dashboard_semester');
    const gradingPhaseSelect = document.getElementById('dashboard_grading_phase');
    
    // Reset semester and grading phase
    semesterSelect.value = '';
    gradingPhaseSelect.value = '';
    semesterSelect.disabled = true;
    gradingPhaseSelect.disabled = true;
    
    // Enable semester if academic year is selected
    if (academicYear) {
        semesterSelect.disabled = false;
    } else {
        semesterSelect.disabled = true;
    }
}

function updateDashboardGradingPhase() {
    const semester = document.getElementById('dashboard_semester').value;
    const gradingPhaseSelect = document.getElementById('dashboard_grading_phase');
    
    // Clear current options
    gradingPhaseSelect.innerHTML = '<option value="">Select Term</option>';
    
    if (semester) {
        gradingPhaseSelect.disabled = false;
        
        // Add term options based on semester
        const terms = [
            { value: 'midterm', text: 'Midterm' },
            { value: 'final', text: 'Final' }
        ];
        
        terms.forEach(term => {
            const option = document.createElement('option');
            option.value = term.value;
            option.textContent = term.text;
            gradingPhaseSelect.appendChild(option);
        });
    } else {
        gradingPhaseSelect.disabled = true;
    }
}

function updateDashboard() {
    const academicYear = document.getElementById('dashboard_academic_year').value;
    const semester = document.getElementById('dashboard_semester').value;
    const gradingPhase = document.getElementById('dashboard_grading_phase').value;
    
    if (academicYear && semester && gradingPhase) {
        // Redirect to updated dashboard with new parameters
        const url = new URL(window.location);
        url.searchParams.set('academic_year', academicYear);
        url.searchParams.set('semester', semester);
        url.searchParams.set('grading_phase', gradingPhase);
        window.location.href = url.toString();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const academicYear = '{{ request('academic_year', '2025-2026') }}';
    const semester = '{{ request('semester', '') }}';
    const gradingPhase = '{{ $gradingPhase }}';
    
    const semesterSelect = document.getElementById('dashboard_semester');
    const gradingPhaseSelect = document.getElementById('dashboard_grading_phase');
    
    // Enable semester if academic year exists
    if (academicYear) {
        semesterSelect.disabled = false;
    }
    
    // Enable grading phase if semester exists
    if (semester) {
        gradingPhaseSelect.disabled = false;
        // Populate grading phase options
        updateDashboardGradingPhase();
        // Set current value
        gradingPhaseSelect.value = gradingPhase;
    }
});
</script>
@endsection
