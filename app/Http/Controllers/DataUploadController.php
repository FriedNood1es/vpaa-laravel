<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;
use App\Services\ExamAggregationService;
use App\Models\Department;
use App\Models\SubjectCourse;
use App\Models\Teacher;

class DataUploadController extends Controller
{
    protected $examAggregationService;

    public function __construct(ExamAggregationService $examAggregationService)
    {
        $this->examAggregationService = $examAggregationService;
    }

    public function index()
    {
        // Get departments and courses for dropdown population
        $departments = Department::with('subjectCourses')->get();
        
        return view('upload.index', compact('departments'));
    }

    public function validateExcel(Request $request)
    {
        $request->validate([
            'academic_year' => 'required',
            'semester' => 'required|in:1st,2nd',
            'exam_type' => 'required|in:midterm,final',
            'course' => 'required',
            'section' => 'required',
            'excel_file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        $data = Excel::toArray([], $request->file('excel_file'))[0];

        // Remove header row
        $header = array_shift($data);
        
        $validRows = [];
        $errorRows = [];

        foreach ($data as $index => $row) {
            // Enhanced validation for student data
            if (!empty($row[0]) && !empty($row[1]) && isset($row[2]) && isset($row[3])) {
                // Calculate percentage and pass/fail status
                $totalScore = (float) $row[2];
                $totalItems = (float) $row[3];
                $percentage = $totalItems > 0 ? ($totalScore / $totalItems) * 100 : 0;
                $passed = $percentage >= 75; // Assuming 75% is passing grade

                $validRows[] = [
                    'row_number' => $index + 2,
                    'data' => $row,
                    'processed_data' => [
                        'student_name' => trim($row[0]),
                        'student_id_number' => trim($row[1]),
                        'total_score' => $totalScore,
                        'total_items' => $totalItems,
                        'percentage_score' => round($percentage, 2),
                        'passed' => $passed,
                        'item_scores' => null // Could be enhanced for item-level analysis
                    ]
                ];
            } else {
                $errorRows[] = [
                    'row_number' => $index + 2,
                    'reason' => 'Missing required fields: Student Name, ID, Score, or Total Items'
                ];
            }
        }

        // Store data in session for final application
        Session::put('pending_upload', [
            'meta' => $request->only(['academic_year', 'semester', 'exam_type', 'course', 'section']),
            'valid_data' => $validRows
        ]);

        return view('upload.validate', compact('validRows', 'errorRows'));
    }

    public function apply()
    {
        $pendingData = Session::get('pending_upload');

        if (!$pendingData) {
            return redirect()->route('upload.index')->with('error', 'No data to apply.');
        }

        try {
            // Find or create the subject course
            $subjectCourse = $this->findOrCreateSubjectCourse($pendingData['meta']);
            
            // Find or create the teacher (for now, use a default teacher)
            $teacher = $this->findOrCreateTeacher();

            // Prepare exam data
            $examData = [
                'subject_course_id' => $subjectCourse->id,
                'teacher_id' => $teacher->id,
                'exam_type' => $pendingData['meta']['exam_type'],
                'academic_year' => $pendingData['meta']['academic_year'],
                'semester' => $pendingData['meta']['semester'],
                'item_matrix_data' => null, // Could be extracted from PDF
                'master_list_data' => null, // Could be extracted from PDF
            ];

            // Prepare student results data
            $studentResultsData = collect($pendingData['valid_data'])->pluck('processed_data')->toArray();

            // Process the exam upload using our service
            $exam = $this->examAggregationService->processExamUpload($examData, $studentResultsData);

            Session::forget('pending_upload');

            return redirect()->route('dashboard')->with('success', 
                'Data successfully imported for ' . $pendingData['meta']['course'] . 
                ' (' . ucfirst($pendingData['meta']['exam_type']) . ' - ' . 
                $pendingData['meta']['academic_year'] . ' ' . $pendingData['meta']['semester'] . ' Semester)'
            );

        } catch (\Exception $e) {
            return redirect()->route('upload.index')->with('error', 
                'Failed to import data: ' . $e->getMessage()
            );
        }
    }

    private function findOrCreateSubjectCourse($meta)
    {
        // Find existing subject course or create new one
        $subjectCourse = SubjectCourse::where('course_code', $meta['course'])
            ->where('section', $meta['section'])
            ->first();

        if (!$subjectCourse) {
            // Create a default department if needed
            $department = Department::firstOrCreate([
                'code' => 'HM',
                'name' => 'Hospitality Management'
            ]);

            $subjectCourse = SubjectCourse::create([
                'department_id' => $department->id,
                'course_code' => $meta['course'],
                'course_description' => $this->getCourseDescription($meta['course']),
                'section' => $meta['section']
            ]);
        }

        return $subjectCourse;
    }

    private function findOrCreateTeacher()
    {
        // For now, create a default teacher
        // In a real system, this would be based on logged-in user
        return Teacher::firstOrCreate([
            'email' => 'teacher@school.edu',
            'first_name' => 'Default',
            'last_name' => 'Teacher'
        ]);
    }

    private function getCourseDescription($courseCode)
    {
        $descriptions = [
            'HMC 1' => 'Risk Management as Applied to Safety, Security, and Sanitation',
            'HMC 3' => 'Micro Perspective of Tourism and Hospitality'
        ];

        return $descriptions[$courseCode] ?? 'Course Description';
    }
}
