<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\StudentResult;
use App\Models\SubjectCourse;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;

class ExamAggregationService
{
    /**
     * Process uploaded exam data and create exam with student results
     */
    public function processExamUpload(array $examData, array $studentResultsData): Exam
    {
        DB::beginTransaction();
        
        try {
            // Create the exam record
            $exam = Exam::create([
                'subject_course_id' => $examData['subject_course_id'],
                'teacher_id' => $examData['teacher_id'],
                'exam_type' => $examData['exam_type'],
                'academic_year' => $examData['academic_year'],
                'semester' => $examData['semester'],
                'item_matrix_data' => $examData['item_matrix_data'] ?? null,
                'master_list_data' => $examData['master_list_data'] ?? null,
            ]);

            // Create student results
            foreach ($studentResultsData as $studentData) {
                StudentResult::create([
                    'exam_id' => $exam->id,
                    'student_name' => $studentData['student_name'],
                    'student_id_number' => $studentData['student_id_number'],
                    'total_score' => $studentData['total_score'],
                    'total_items' => $studentData['total_items'],
                    'percentage_score' => $studentData['percentage_score'],
                    'passed' => $studentData['passed'],
                    'item_scores' => $studentData['item_scores'] ?? null,
                ]);
            }

            DB::commit();
            
            // Trigger course analysis if both midterm and final exist
            $this->checkAndTriggerCourseAnalysis($examData['subject_course_id']);

            return $exam;

        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Check if both midterm and final exams exist and trigger course analysis
     */
    private function checkAndTriggerCourseAnalysis(int $subjectCourseId): void
    {
        $examTypes = Exam::where('subject_course_id', $subjectCourseId)
            ->distinct()
            ->pluck('exam_type')
            ->toArray();

        if (in_array('midterm', $examTypes) && in_array('final', $examTypes)) {
            $courseAnalysisService = new CourseAnalysisService();
            $courseAnalysisService->generateCourseAnalysis($subjectCourseId);
        }
    }

    /**
     * Get aggregated exam data for a subject course across all teachers
     */
    public function getAggregatedCourseData(int $subjectCourseId): array
    {
        $subjectCourse = SubjectCourse::with(['exams.teacher', 'exams.studentResults'])
            ->findOrFail($subjectCourseId);

        $aggregatedData = [
            'course_code' => $subjectCourse->course_code,
            'course_description' => $subjectCourse->course_description,
            'section' => $subjectCourse->section,
            'teachers' => [],
        ];

        // Group exams by teacher
        $examsByTeacher = $subjectCourse->exams->groupBy('teacher_id');

        foreach ($examsByTeacher as $teacherId => $teacherExams) {
            $teacher = $teacherExams->first()->teacher;
            $teacherData = [
                'teacher_name' => $teacher->full_name,
                'teacher_id' => $teacherId,
                'exams' => [],
            ];

            foreach ($teacherExams as $exam) {
                $studentResults = $exam->studentResults;
                
                $examData = [
                    'exam_type' => $exam->exam_type,
                    'academic_year' => $exam->academic_year,
                    'semester' => $exam->semester,
                    'total_students' => $studentResults->count(),
                    'total_passed' => $studentResults->where('passed', true)->count(),
                    'total_failed' => $studentResults->where('passed', false)->count(),
                    'pass_rate' => $studentResults->count() > 0 
                        ? round(($studentResults->where('passed', true)->count() / $studentResults->count()) * 100, 2)
                        : 0,
                    'item_average' => round($studentResults->avg('percentage_score'), 2),
                ];

                $teacherData['exams'][] = $examData;
            }

            $aggregatedData['teachers'][] = $teacherData;
        }

        return $aggregatedData;
    }

    /**
     * Get exam statistics by type for a subject course
     */
    public function getExamStatsByType(int $subjectCourseId): array
    {
        $exams = Exam::where('subject_course_id', $subjectCourseId)
            ->with('studentResults')
            ->get();

        $stats = [
            'midterm' => [
                'total_exams' => 0,
                'total_students' => 0,
                'total_passed' => 0,
                'pass_rate' => 0,
                'item_average' => 0,
            ],
            'final' => [
                'total_exams' => 0,
                'total_students' => 0,
                'total_passed' => 0,
                'pass_rate' => 0,
                'item_average' => 0,
            ],
        ];

        foreach ($exams as $exam) {
            $examType = $exam->exam_type;
            $studentResults = $exam->studentResults;

            $stats[$examType]['total_exams']++;
            $stats[$examType]['total_students'] += $studentResults->count();
            $stats[$examType]['total_passed'] += $studentResults->where('passed', true)->count();
        }

        // Calculate pass rates and item averages
        foreach (['midterm', 'final'] as $examType) {
            if ($stats[$examType]['total_students'] > 0) {
                $stats[$examType]['pass_rate'] = round(
                    ($stats[$examType]['total_passed'] / $stats[$examType]['total_students']) * 100, 
                    2
                );
            }

            // Calculate item average for this exam type
            $examTypeResults = StudentResult::whereHas('exam', function ($query) use ($subjectCourseId, $examType) {
                $query->where('subject_course_id', $subjectCourseId)->where('exam_type', $examType);
            })->avg('percentage_score');

            $stats[$examType]['item_average'] = round($examTypeResults, 2);
        }

        return $stats;
    }

    /**
     * Validate exam data before processing
     */
    public function validateExamData(array $examData, array $studentResultsData): array
    {
        $errors = [];

        // Validate exam data
        if (!isset($examData['subject_course_id'])) {
            $errors[] = 'Subject course ID is required';
        }

        if (!isset($examData['teacher_id'])) {
            $errors[] = 'Teacher ID is required';
        }

        if (!isset($examData['exam_type']) || !in_array($examData['exam_type'], ['midterm', 'final'])) {
            $errors[] = 'Exam type must be either midterm or final';
        }

        if (!isset($examData['academic_year'])) {
            $errors[] = 'Academic year is required';
        }

        if (!isset($examData['semester'])) {
            $errors[] = 'Semester is required';
        }

        // Validate student results data
        if (empty($studentResultsData)) {
            $errors[] = 'At least one student result is required';
        }

        foreach ($studentResultsData as $index => $studentData) {
            if (!isset($studentData['student_name']) || empty($studentData['student_name'])) {
                $errors[] = "Student name is required for result " . ($index + 1);
            }

            if (!isset($studentData['total_score']) || !is_numeric($studentData['total_score'])) {
                $errors[] = "Valid total score is required for result " . ($index + 1);
            }

            if (!isset($studentData['total_items']) || !is_numeric($studentData['total_items'])) {
                $errors[] = "Valid total items is required for result " . ($index + 1);
            }

            if (isset($studentData['total_score']) && isset($studentData['total_items'])) {
                if ($studentData['total_score'] > $studentData['total_items']) {
                    $errors[] = "Total score cannot exceed total items for result " . ($index + 1);
                }
            }
        }

        return $errors;
    }

    /**
     * Get teacher performance summary across all their exams
     */
    public function getTeacherPerformanceSummary(int $teacherId): array
    {
        $teacher = Teacher::with(['exams.studentResults', 'exams.subjectCourse'])->findOrFail($teacherId);

        $summary = [
            'teacher_name' => $teacher->full_name,
            'total_exams' => $teacher->exams->count(),
            'total_students' => 0,
            'overall_pass_rate' => 0,
            'courses' => [],
        ];

        $totalPassed = 0;
        $totalStudents = 0;

        // Group exams by subject course
        $examsByCourse = $teacher->exams->groupBy('subject_course_id');

        foreach ($examsByCourse as $subjectCourseId => $courseExams) {
            $subjectCourse = $courseExams->first()->subjectCourse;
            $courseStudentResults = [];

            foreach ($courseExams as $exam) {
                $courseStudentResults = array_merge($courseStudentResults, $exam->studentResults->toArray());
            }

            $courseTotalStudents = count($courseStudentResults);
            $courseTotalPassed = count(array_filter($courseStudentResults, fn($result) => $result['passed']));
            $coursePassRate = $courseTotalStudents > 0 ? round(($courseTotalPassed / $courseTotalStudents) * 100, 2) : 0;
            $courseItemAverage = $courseTotalStudents > 0 ? round(array_sum(array_column($courseStudentResults, 'percentage_score')) / $courseTotalStudents, 2) : 0;

            $summary['courses'][] = [
                'course_code' => $subjectCourse->course_code,
                'course_description' => $subjectCourse->course_description,
                'total_students' => $courseTotalStudents,
                'pass_rate' => $coursePassRate,
                'item_average' => $courseItemAverage,
            ];

            $totalStudents += $courseTotalStudents;
            $totalPassed += $courseTotalPassed;
        }

        $summary['total_students'] = $totalStudents;
        $summary['overall_pass_rate'] = $totalStudents > 0 ? round(($totalPassed / $totalStudents) * 100, 2) : 0;

        return $summary;
    }
}
