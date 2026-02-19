<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Session;

class DataUploadController extends Controller
{
    public function index()
    {
        return view('upload.index');
    }

    public function validateExcel(Request $request)
    {
        $request->validate([
            'academic_year' => 'required',
            'semester' => 'required',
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
            // Simple validation example: check if first two columns are not empty
            if (!empty($row[0]) && !empty($row[1])) {
                $validRows[] = [
                    'row_number' => $index + 2,
                    'data' => $row
                ];
            } else {
                $errorRows[] = [
                    'row_number' => $index + 2,
                    'reason' => 'Missing required fields'
                ];
            }
        }

        // Store data in session for final application
        Session::put('pending_upload', [
            'meta' => $request->only(['academic_year', 'semester', 'course', 'section']),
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

        // Here you would normally insert into database
        // For now we simulate success
        
        Session::forget('pending_upload');

        return redirect()->route('dashboard')->with('success', 'Data successfully imported for ' . $pendingData['meta']['academic_year']);
    }
}
