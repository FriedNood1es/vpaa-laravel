<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CourseAnalysisService;
use App\Services\ExamAggregationService;
use App\Models\CourseAnalysis;
use App\Models\SubjectCourse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CourseAnalysisExport;

class CourseAnalysisController extends Controller
{
    protected $courseAnalysisService;
    protected $examAggregationService;

    public function __construct(
        CourseAnalysisService $courseAnalysisService,
        ExamAggregationService $examAggregationService
    ) {
        $this->courseAnalysisService = $courseAnalysisService;
        $this->examAggregationService = $examAggregationService;
    }

    /**
     * Display course analysis page
     */
    public function index()
    {
        $subjectCourses = SubjectCourse::with(['department', 'courseAnalysis'])
            ->get();

        return view('course-analysis.index', compact('subjectCourses'));
    }

    /**
     * Generate course analysis for a specific subject course
     */
    public function generate(Request $request)
    {
        $request->validate([
            'subject_course_id' => 'required|exists:subject_courses,id',
        ]);

        try {
            $analysis = $this->courseAnalysisService->generateCourseAnalysis(
                $request->subject_course_id
            );

            return response()->json([
                'success' => true,
                'message' => 'Course analysis generated successfully',
                'analysis' => $analysis,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate course analysis: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate course analysis for all subject courses
     */
    public function generateAll()
    {
        try {
            $results = $this->courseAnalysisService->generateAllCourseAnalyses();

            $successCount = count(array_filter($results, fn($r) => $r['status'] === 'success'));
            $errorCount = count(array_filter($results, fn($r) => $r['status'] === 'error'));

            return response()->json([
                'success' => true,
                'message' => "Analysis generation completed. Success: {$successCount}, Errors: {$errorCount}",
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate course analyses: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get course performance data for a specific subject course
     */
    public function getPerformanceData(Request $request)
    {
        $request->validate([
            'subject_course_id' => 'required|exists:subject_courses,id',
        ]);

        try {
            $performanceData = $this->courseAnalysisService->getCoursePerformanceData(
                $request->subject_course_id
            );

            return response()->json([
                'success' => true,
                'data' => $performanceData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get performance data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get aggregated course data across all teachers
     */
    public function getAggregatedData(Request $request)
    {
        $request->validate([
            'subject_course_id' => 'required|exists:subject_courses,id',
        ]);

        try {
            $aggregatedData = $this->examAggregationService->getAggregatedCourseData(
                $request->subject_course_id
            );

            return response()->json([
                'success' => true,
                'data' => $aggregatedData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get aggregated data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get exam statistics by type for a subject course
     */
    public function getExamStats(Request $request)
    {
        $request->validate([
            'subject_course_id' => 'required|exists:subject_courses,id',
        ]);

        try {
            $stats = $this->examAggregationService->getExamStatsByType(
                $request->subject_course_id
            );

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get exam statistics: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export course analysis to Excel
     */
    public function export(Request $request)
    {
        $request->validate([
            'subject_course_id' => 'nullable|exists:subject_courses,id',
        ]);

        try {
            if ($request->subject_course_id) {
                // Export single course analysis
                $analysis = CourseAnalysis::with('subjectCourse.department')
                    ->where('subject_course_id', $request->subject_course_id)
                    ->firstOrFail();

                $performanceData = $this->courseAnalysisService->getCoursePerformanceData(
                    $request->subject_course_id
                );

                return Excel::download(
                    new CourseAnalysisExport([$analysis], $performanceData),
                    'course_analysis_' . $analysis->subjectCourse->course_code . '.xlsx'
                );
            } else {
                // Export all course analyses
                $analyses = CourseAnalysis::with('subjectCourse.department')->get();
                $allPerformanceData = [];

                foreach ($analyses as $analysis) {
                    $performanceData = $this->courseAnalysisService->getCoursePerformanceData(
                        $analysis->subject_course_id
                    );
                    $allPerformanceData[$analysis->subject_course_id] = $performanceData;
                }

                return Excel::download(
                    new CourseAnalysisExport($analyses, $allPerformanceData),
                    'all_course_analyses.xlsx'
                );
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to export course analysis: ' . $e->getMessage());
        }
    }

    /**
     * Get teacher performance summary
     */
    public function getTeacherPerformance(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        try {
            $summary = $this->examAggregationService->getTeacherPerformanceSummary(
                $request->teacher_id
            );

            return response()->json([
                'success' => true,
                'data' => $summary,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get teacher performance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show detailed course analysis for a specific course
     */
    public function show($subjectCourseId)
    {
        $subjectCourse = SubjectCourse::with([
            'department',
            'courseAnalysis',
            'exams.teacher',
            'exams.studentResults'
        ])->findOrFail($subjectCourseId);

        $performanceData = $this->courseAnalysisService->getCoursePerformanceData($subjectCourseId);
        $aggregatedData = $this->examAggregationService->getAggregatedCourseData($subjectCourseId);
        $examStats = $this->examAggregationService->getExamStatsByType($subjectCourseId);

        return view('course-analysis.show', compact(
            'subjectCourse',
            'performanceData',
            'aggregatedData',
            'examStats'
        ));
    }
}
