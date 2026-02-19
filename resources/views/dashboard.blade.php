@extends('layouts.dashboard')

@section('title', 'Dashboard - VPA Executive Dashboard')

@section('content')
<!-- Dashboard Header Actions -->
<div class="dashboard-actions" style="margin-bottom: 1.5rem; display: flex; justify-content: flex-end;">
    <a href="{{ route('upload.index') }}" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none; padding: 0.75rem 1.5rem; background: #991b1b; color: white; border-radius: 8px; font-weight: 600;">
        <i class="fas fa-file-excel"></i>
        <span>Upload Excel Data</span>
    </a>
</div>

<!-- Midterm Performance Summary Section -->
<section class="midterm-section">
    <h2>Midterm Performance Summary — AY {{ $academicYear }} ({{ ucfirst($gradingPhase) }})</h2>
    
    <!-- PSA: Temporary Test Data -->
    <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem; color: #92400e;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
            <strong>Note:</strong> The data below is temporary test data for demonstration purposes only.
        </div>
    </div>
    
    @if($academicYear == '2025-2026' && $gradingPhase == 'midterm')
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
    @else
    <div class="placeholder-content" style="padding: 2rem; background: white; border-radius: 8px; border: 1px solid #e3e3e0; text-align: center; color: #706f6c;">
        <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; display: block; opacity: 0.5;"></i>
        <p>No data available for AY {{ $academicYear }} ({{ ucfirst($gradingPhase) }}).</p>
    </div>
    @endif
</section>
@endsection
