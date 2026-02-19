@extends('layouts.dashboard')

@section('title', 'Validate Data - VPA Executive Dashboard')

@section('content')
<section class="validate-section">
    <div class="section-header" style="margin-bottom: 2rem;">
        <a href="{{ route('upload.index') }}" style="text-decoration: none; color: #706f6c; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem;">
            <i class="fas fa-arrow-left"></i> Back to Upload
        </a>
        <h2>Validate Excel Data</h2>
    </div>

    <div class="results-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
        <!-- Valid Rows -->
        <div class="result-card" style="background: white; padding: 1.5rem; border-radius: 12px; border: 1px solid #e3e3e0; border-top: 4px solid #10b981;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <i class="fas fa-check-circle" style="color: #10b981; font-size: 1.5rem;"></i>
                <h3 style="margin: 0;">Valid Rows ({{ count($validRows) }})</h3>
            </div>
            <div style="max-height: 300px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #eee;">
                            <th style="padding: 0.5rem;">Row</th>
                            <th style="padding: 0.5rem;">Data Preview</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($validRows as $row)
                        <tr style="border-bottom: 1px solid #f9f9f9;">
                            <td style="padding: 0.5rem;">{{ $row['row_number'] }}</td>
                            <td style="padding: 0.5rem; color: #706f6c;">{{ implode(', ', array_slice($row['data'], 0, 3)) }}...</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Error Rows -->
        <div class="result-card" style="background: white; padding: 1.5rem; border-radius: 12px; border: 1px solid #e3e3e0; border-top: 4px solid #ef4444;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <i class="fas fa-exclamation-circle" style="color: #ef4444; font-size: 1.5rem;"></i>
                <h3 style="margin: 0;">Error Rows ({{ count($errorRows) }})</h3>
            </div>
            @if(count($errorRows) > 0)
                <div style="max-height: 300px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.875rem;">
                        <thead>
                            <tr style="text-align: left; border-bottom: 1px solid #eee;">
                                <th style="padding: 0.5rem;">Row</th>
                                <th style="padding: 0.5rem;">Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($errorRows as $row)
                            <tr style="border-bottom: 1px solid #f9f9f9;">
                                <td style="padding: 0.5rem;">{{ $row['row_number'] }}</td>
                                <td style="padding: 0.5rem; color: #ef4444;">{{ $row['reason'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="color: #10b981; font-weight: 500;">No errors found!</p>
            @endif
        </div>
    </div>

    <div class="actions" style="display: flex; justify-content: flex-end; gap: 1rem;">
        @if(count($errorRows) > 0)
            <a href="{{ route('upload.index') }}" class="btn" style="padding: 0.75rem 2rem; background: #f3f4f6; color: #1b1b18; border: 1px solid #ddd; border-radius: 8px; font-weight: 600; text-decoration: none;">
                Fix and Reupload
            </a>
        @else
            <form action="{{ route('upload.apply') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem; background: #991b1b; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                    Apply and Insert Data
                </button>
            </form>
        @endif
    </div>
</section>
@endsection
