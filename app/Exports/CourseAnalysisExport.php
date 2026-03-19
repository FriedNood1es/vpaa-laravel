<?php

namespace App\Exports;

use App\Models\CourseAnalysis;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CourseAnalysisExport implements WithMultipleSheets, ShouldAutoSize, WithStyles
{
    protected $analyses;
    protected $performanceData;

    public function __construct($analyses, $performanceData = [])
    {
        $this->analyses = $analyses;
        $this->performanceData = $performanceData;
    }

    public function sheets(): array
    {
        $sheets = [];

        // Course Analysis Summary Sheet
        $sheets[] = new CourseAnalysisSummarySheet($this->analyses);

        // Performance Data Sheet for each course
        if (is_array($this->performanceData)) {
            foreach ($this->performanceData as $subjectCourseId => $data) {
                if (!empty($data)) {
                    $sheets[] = new CoursePerformanceDataSheet($data, $subjectCourseId);
                }
            }
        } elseif (!empty($this->performanceData)) {
            // Single course performance data
            $sheets[] = new CoursePerformanceDataSheet($this->performanceData, 'single');
        }

        return $sheets;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

class CourseAnalysisSummarySheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $analyses;

    public function __construct($analyses)
    {
        $this->analyses = $analyses;
    }

    public function collection()
    {
        $data = collect();
        
        foreach ($this->analyses as $analysis) {
            $data->push([
                'Course Code' => $analysis->subjectCourse->course_code ?? 'N/A',
                'Course Description' => $analysis->subjectCourse->course_description ?? 'N/A',
                'Department' => $analysis->subjectCourse->department->name ?? 'N/A',
                'Midterm Pass Rate (%)' => $analysis->midterm_pass_rate ?? 0,
                'Final Pass Rate (%)' => $analysis->final_pass_rate ?? 0,
                'Overall Item Average (%)' => $analysis->overall_item_average ?? 0,
                'Problem Description' => $analysis->problem_description ?? 'N/A',
                'Recommended Solution' => $analysis->recommended_solution ?? 'N/A',
                'Analysis Date' => $analysis->created_at->format('Y-m-d H:i:s'),
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Course Code',
            'Course Description',
            'Department',
            'Midterm Pass Rate (%)',
            'Final Pass Rate (%)',
            'Overall Item Average (%)',
            'Problem Description',
            'Recommended Solution',
            'Analysis Date',
        ];
    }

    public function title(): string
    {
        return 'Course Analysis Summary';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:I1' => ['fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'E2EFDA']]],
        ];
    }
}

class CoursePerformanceDataSheet implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    protected $performanceData;
    protected $subjectCourseId;

    public function __construct($performanceData, $subjectCourseId)
    {
        $this->performanceData = $performanceData;
        $this->subjectCourseId = $subjectCourseId;
    }

    public function collection()
    {
        $data = collect();
        
        foreach ($this->performanceData as $performance) {
            $data->push([
                'Course Code' => $performance['course_code'] ?? 'N/A',
                'Course Description' => $performance['course_description'] ?? 'N/A',
                'Section' => $performance['section'] ?? 'N/A',
                'Teacher' => $performance['teacher'] ?? 'N/A',
                'Exam Type' => $performance['exam_type'] ?? 'N/A',
                'Total Students' => $performance['students_count'] ?? 0,
                'Passed' => $performance['passed'] ?? 0,
                'Failed' => $performance['failed'] ?? 0,
                'Item Average' => $performance['item_average'] ?? '0%',
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Course Code',
            'Course Description',
            'Section',
            'Teacher',
            'Exam Type',
            'Total Students',
            'Passed',
            'Failed',
            'Item Average',
        ];
    }

    public function title(): string
    {
        if ($this->subjectCourseId === 'single') {
            return 'Performance Data';
        }
        
        $courseCode = 'Course ' . $this->subjectCourseId;
        if (isset($this->performanceData[0]['course_code'])) {
            $courseCode = $this->performanceData[0]['course_code'];
        }
        
        return $courseCode . ' Performance';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A1:I1' => ['fill' => ['fillType' => 'solid', 'color' => ['rgb' => 'F2F2F2']]],
        ];
    }
}
