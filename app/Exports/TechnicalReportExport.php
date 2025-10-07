<?php

namespace App\Exports;

use App\Models\Vapt;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Response;

class TechnicalReportExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    protected $reports;

    public function __construct($reports)
    {
        $this->reports = $reports;
    }

    public function collection()
    {
        return collect($this->reports);
    }

    public function headings(): array
    {
        return [
            'Report ID',
            'Report Title',
            'Type of Report',
            'Status',
            'Report Date',
            // Main fields
            'Executive Summary',
            'Assessment Scope',
            'Methodology',
            'Findings',
            'Remediation Guidance',
            'Conclusion',
            'Appendices',
            // Details fields
            // 'Created By',
            // 'Created At',
            // 'Updated At'
        ];
    }

    public function map($report): array
    {
        return [
            $report['Report_ID'] ?? '',
            $report['Report_Title'] ?? '',
            $report['type_of_report'] ?? '',
            $report['Status'] ?? '',
            $report['Date'] ?? '',
            // Main fields
            $report['details']['executive_summary'] ?? '',
            $report['details']['assessment_scope'] ?? '',
            $report['details']['methodology'] ?? '',
            $report['details']['findings'] ?? '',
            $report['details']['remediation_guidance'] ?? '',
            $report['details']['conclusion'] ?? '',
            $report['details']['appendices'] ?? '',
            // Details fields
            // $report['details']['created_by'] ?? '',
            // $report['details']['created_at'] ?? '',
            // $report['details']['updated_at'] ?? '',
        ];
    }
}
