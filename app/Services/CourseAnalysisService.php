<?php

namespace App\Services;

use App\Models\CourseAnalysis;
use App\Models\SubjectCourse;
use App\Models\Exam;
use App\Models\StudentResult;
use Illuminate\Support\Facades\DB;

class CourseAnalysisService
{
    /**
     * Generate course analysis for a specific subject course
     */
    public function generateCourseAnalysis(int $subjectCourseId): CourseAnalysis
    {
        $subjectCourse = SubjectCourse::findOrFail($subjectCourseId);
        
        // Get all exams for this subject course
        $exams = Exam::where('subject_course_id', $subjectCourseId)
            ->with(['studentResults', 'teacher'])
            ->get();

        // Separate midterm and final exams
        $midtermExams = $exams->where('exam_type', 'midterm');
        $finalExams = $exams->where('exam_type', 'final');

        // Calculate midterm statistics
        $midtermStats = $this->calculateExamStats($midtermExams);
        
        // Calculate final statistics
        $finalStats = $this->calculateExamStats($finalExams);

        // Calculate overall statistics
        $overallStats = $this->calculateOverallStats($midtermStats, $finalStats);

        // Generate intervention remarks
        $interventionRemarks = $this->generateInterventionRemarks($overallStats['pass_rate']);

        // Create or update course analysis
        $courseAnalysis = CourseAnalysis::updateOrCreate(
            ['subject_course_id' => $subjectCourseId],
            [
                'midterm_pass_rate' => $midtermStats['pass_rate'],
                'final_pass_rate' => $finalStats['pass_rate'],
                'midterm_item_average' => $midtermStats['item_average'],
                'final_item_average' => $finalStats['item_average'],
                'overall_item_average' => $overallStats['item_average'],
                'problem_description' => $interventionRemarks['problem'],
                'recommended_solution' => $interventionRemarks['solution'],
            ]
        );

        return $courseAnalysis;
    }

    /**
     * Calculate statistics for a collection of exams
     */
    private function calculateExamStats($exams): array
    {
        if ($exams->isEmpty()) {
            return [
                'total_students' => 0,
                'total_passed' => 0,
                'total_failed' => 0,
                'pass_rate' => 0,
                'item_average' => 0,
            ];
        }

        $allStudentResults = StudentResult::whereIn('exam_id', $exams->pluck('id'))->get();

        $totalStudents = $allStudentResults->count();
        $totalPassed = $allStudentResults->where('passed', true)->count();
        $totalFailed = $totalStudents - $totalPassed;
        $passRate = $totalStudents > 0 ? ($totalPassed / $totalStudents) * 100 : 0;
        $itemAverage = $allStudentResults->avg('percentage_score');

        return [
            'total_students' => $totalStudents,
            'total_passed' => $totalPassed,
            'total_failed' => $totalFailed,
            'pass_rate' => round($passRate, 2),
            'item_average' => round($itemAverage, 2),
        ];
    }

    /**
     * Calculate overall statistics combining midterm and final
     */
    private function calculateOverallStats(array $midtermStats, array $finalStats): array
    {
        $totalStudents = $midtermStats['total_students'] + $finalStats['total_students'];
        $totalPassed = $midtermStats['total_passed'] + $finalStats['total_passed'];
        $passRate = $totalStudents > 0 ? ($totalPassed / $totalStudents) * 100 : 0;

        // Calculate weighted average of item averages
        $midtermWeight = $midtermStats['total_students'];
        $finalWeight = $finalStats['total_students'];
        $totalWeight = $midtermWeight + $finalWeight;
        
        $itemAverage = $totalWeight > 0 
            ? (($midtermStats['item_average'] * $midtermWeight) + ($finalStats['item_average'] * $finalWeight)) / $totalWeight 
            : 0;

        return [
            'total_students' => $totalStudents,
            'total_passed' => $totalPassed,
            'total_failed' => $totalStudents - $totalPassed,
            'pass_rate' => round($passRate, 2),
            'item_average' => round($itemAverage, 2),
        ];
    }

    /**
     * Generate intervention remarks based on pass rate
     */
    private function generateInterventionRemarks(float $passRate): array
    {
        if ($passRate >= 80) {
            return [
                'problem' => 'Students demonstrate strong understanding.',
                'solution' => 'Maintain current teaching strategy with periodic assessments.',
            ];
        } elseif ($passRate >= 60) {
            return [
                'problem' => 'Moderate student performance observed.',
                'solution' => 'Provide additional reinforcement activities.',
            ];
        } elseif ($passRate >= 40) {
            return [
                'problem' => 'Significant number of students failed.',
                'solution' => 'Conduct targeted remediation and review sessions.',
            ];
        } else {
            return [
                'problem' => 'Major learning gaps detected.',
                'solution' => 'Re-teach core competencies and redesign assessment approach.',
            ];
        }
    }

    /**
     * Get course performance data for table display
     */
    public function getCoursePerformanceData(int $subjectCourseId): array
    {
        $subjectCourse = SubjectCourse::with(['department', 'exams.teacher', 'exams.studentResults'])
            ->findOrFail($subjectCourseId);

        $performanceData = [];

        foreach ($subjectCourse->exams as $exam) {
            $teacherName = $exam->teacher->full_name;
            $studentResults = $exam->studentResults;
            
            $totalStudents = $studentResults->count();
            $totalPassed = $studentResults->where('passed', true)->count();
            $totalFailed = $totalStudents - $totalPassed;
            $itemAverage = $studentResults->avg('percentage_score');

            $performanceData[] = [
                'course_code' => $subjectCourse->course_code,
                'course_description' => $subjectCourse->course_description,
                'section' => $subjectCourse->section,
                'total_students' => $totalStudents,
                'teacher' => $teacherName,
                'students_count' => $totalStudents,
                'passed' => $totalPassed,
                'failed' => $totalFailed,
                'item_average' => round($itemAverage, 2) . '%',
                'exam_type' => $exam->exam_type,
            ];
        }

        return $performanceData;
    }

    /**
     * Generate analysis for all subject courses
     */
    public function generateAllCourseAnalyses(): array
    {
        $subjectCourses = SubjectCourse::all();
        $results = [];

        foreach ($subjectCourses as $course) {
            try {
                $analysis = $this->generateCourseAnalysis($course->id);
                $results[] = [
                    'subject_course_id' => $course->id,
                    'course_code' => $course->course_code,
                    'course_description' => $course->course_description,
                    'status' => 'success',
                    'analysis' => $analysis,
                ];
            } catch (\Exception $e) {
                $results[] = [
                    'subject_course_id' => $course->id,
                    'course_code' => $course->course_code,
                    'course_description' => $course->course_description,
                    'status' => 'error',
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }
}
