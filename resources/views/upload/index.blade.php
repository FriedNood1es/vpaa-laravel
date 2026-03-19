@extends('layouts.dashboard')

@section('title', 'Upload Data - VPA Executive Dashboard')

@section('content')
<section class="upload-section">
    <div class="section-header" style="margin-bottom: 2rem;">
        <a href="{{ route('dashboard') }}" style="text-decoration: none; color: #706f6c; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
        <h2>Upload Data</h2>
    </div>

    <div class="upload-card" style="background: white; padding: 2rem; border-radius: 12px; border: 1px solid #e3e3e0; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <form action="{{ route('upload.validate') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Academic Year</label>
                    <select name="academic_year" id="academic_year" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ddd;" required onchange="updateSemesterOptions()">
                        <option value="">Select Year</option>
                        <option value="2025-2026">2025-2026</option>
                        <option value="2024-2025">2024-2025</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Semester</label>
                    <select name="semester" id="semester" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ddd;" required onchange="updateExamTypeOptions()">
                        <option value="">Select Semester</option>
                        <option value="1st">1st Semester</option>
                        <option value="2nd">2nd Semester</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Exam Type</label>
                    <select name="exam_type" id="exam_type" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ddd;" required disabled>
                        <option value="">Select Exam Type</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Course</label>
                    <select name="course" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ddd;" required>
                        <option value="">Select Course</option>
                        <option value="HMC 1">HMC 1</option>
                        <option value="HMC 3">HMC 3</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Section</label>
                    <input type="text" name="section" class="form-control" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #ddd;" placeholder="e.g. 10" required>
                </div>
            </div>

            <div class="file-upload-area" style="border: 2px dashed #ddd; padding: 3rem; text-align: center; border-radius: 12px; margin-bottom: 2rem; cursor: pointer;">
                <input type="file" name="excel_file" id="excel_file" style="display: none;" accept=".xlsx,.xls,.csv" required onchange="updateFileName(this)">
                <label for="excel_file" style="cursor: pointer;">
                    <i class="fas fa-file-excel" style="font-size: 3rem; color: #991b1b; margin-bottom: 1rem; display: block;"></i>
                    <span id="file-label" style="font-weight: 500; color: #1b1b18;">Click to upload Excel file</span>
                    <p style="font-size: 0.875rem; color: #706f6c; margin-top: 0.5rem;">Only .xlsx, .xls, or .csv files are supported</p>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; background: #991b1b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Validate
                </button>
            </div>
        </form>
    </div>
</section>

<script>
function updateFileName(input) {
    const label = document.getElementById('file-label');
    if (input.files && input.files[0]) {
        label.textContent = input.files[0].name;
        label.style.color = '#991b1b';
    }
}

function updateSemesterOptions() {
    const academicYear = document.getElementById('academic_year').value;
    const semesterSelect = document.getElementById('semester');
    const examTypeSelect = document.getElementById('exam_type');
    
    // Reset semester and exam type
    semesterSelect.value = '';
    examTypeSelect.value = '';
    examTypeSelect.disabled = true;
    
    // Enable semester if academic year is selected
    if (academicYear) {
        semesterSelect.disabled = false;
    } else {
        semesterSelect.disabled = true;
    }
}

function updateExamTypeOptions() {
    const semester = document.getElementById('semester').value;
    const examTypeSelect = document.getElementById('exam_type');
    
    // Clear current options
    examTypeSelect.innerHTML = '<option value="">Select Exam Type</option>';
    
    if (semester) {
        examTypeSelect.disabled = false;
        
        // Add exam type options based on semester
        const examTypes = [
            { value: 'midterm', text: 'MIDTERM' },
            { value: 'final', text: 'FINAL' }
        ];
        
        examTypes.forEach(type => {
            const option = document.createElement('option');
            option.value = type.value;
            option.textContent = type.text;
            examTypeSelect.appendChild(option);
        });
    } else {
        examTypeSelect.disabled = true;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    const examTypeSelect = document.getElementById('exam_type');
    examTypeSelect.disabled = true;
});
</script>
@endsection
