<?php

namespace Core\Controllers;

require_once BASE_PATH . '/vendor/autoload.php';

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SummaryReportController
{
    public function index()
    {
        (new AdminAuthGuard())->check();
        $data = [
            "title" => "Semestral Report",
            'description' => 'View and export summary reports of student applications',
            "csrfToken" => (new CsrfController())->generateCsrfToken()['csrfToken'],
            "academicPeriods" => (new \Core\Repositories\SemesterRepo())->getAll(),
            "campuses" => (new \Core\Repositories\CampusRepo())->getNamesForSelect(),
        ];
        Renderer::view('admin/reports/summary-report/index', $data, 'private-layout', ['admin/reports/summary-report/index']);
    }

    public function getSummaryReport($id)
    {
        (new AdminAuthGuard())->check();
        $reportRepo = new \Core\Repositories\ReportRepo();
        $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id);
        $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id);
        $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id);
        $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id);
        $totalEnrollees = $reportRepo->countAllEnrolleesByAcademicPeriod($id);

        $totalAcademicGrants = count($academicInternational) + count($academicInhouse) + count($academicLocalPrivate) + count($academicLocalGovernment);
        $totalAccademicGrantsPercentage = ($totalAcademicGrants / $totalEnrollees) * 100;

        $totalAcademicInternationallyFunded = count($academicInternational);
        $totalAcademicInternationallyFundedPercentage = ($totalAcademicInternationallyFunded / $totalEnrollees) * 100;

        $totalAcademicInhouse = count($academicInhouse);
        $totalAcademicInhousePercentage = ($totalAcademicInhouse / $totalEnrollees) * 100;

        $totalAcademicLocalPrivate = count($academicLocalPrivate);
        $totalAcademicLocalPrivatePercentage = ($totalAcademicLocalPrivate / $totalEnrollees) * 100;

        $totalAcademicLocalGovernment = count($academicLocalGovernment);
        $totalAcademicLocalGovernmentPercentage = ($totalAcademicLocalGovernment / $totalEnrollees) * 100;

        $totalLocallyFunded = $totalAcademicLocalPrivate + $totalAcademicLocalGovernment;
        $totalLocallyFundedPercentage = ($totalLocallyFunded / $totalEnrollees) * 100;

        $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id);
        $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id);
        $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id);
        $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id);

        $totalNonAcademicGrants = count($nonAcademicInternational) + count($nonAcademicInhouse) + count($nonAcademicLocalPrivate) + count($nonAcademicLocalGovernment);
        $totalNonAcademicGrantsPercentage = ($totalNonAcademicGrants / $totalEnrollees) * 100;

        $totalNonAcademicInternationallyFunded = count($nonAcademicInternational);
        $totalNonAcademicInternationallyFundedPercentage = ($totalNonAcademicInternationallyFunded / $totalEnrollees) * 100;

        $totalNonAcademicInhouse = count($nonAcademicInhouse);
        $totalNonAcademicInhousePercentage = ($totalNonAcademicInhouse / $totalEnrollees) * 100;

        $totalNonAcademicLocalPrivate = count($nonAcademicLocalPrivate);
        $totalNonAcademicLocalPrivatePercentage = ($totalNonAcademicLocalPrivate / $totalEnrollees) * 100;

        $totalNonAcademicLocalGovernment = count($nonAcademicLocalGovernment);
        $totalNonAcademicLocalGovernmentPercentage = ($totalNonAcademicLocalGovernment / $totalEnrollees) * 100;

        $totalNonLocallyFunded = $totalNonAcademicLocalPrivate + $totalNonAcademicLocalGovernment;
        $totalNonLocallyFundedPercentage = ($totalNonLocallyFunded / $totalEnrollees) * 100;

        $totalNumberOfGrants = $totalAcademicGrants + $totalNonAcademicGrants;
        $totalNumberOfGrantsPercentage = ($totalNumberOfGrants / $totalEnrollees) * 100;

        $data = "";
        $data .= "<tr class='bg-red-300'>
            <td class='px-4 py-2 text-gray-700 font-black'>ACADEMIC GRANTS TO STUDENTS</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalAcademicGrants . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalAccademicGrantsPercentage, 2) . "%</td>
        </tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>INTERNATIONALLY FUNDED</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalAcademicInternationallyFunded . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalAcademicInternationallyFundedPercentage, 2) . "%</td>
        </tr>";

        $academicInternationalScholarships = array_count_values(array_column($academicInternational, 'name'));
        foreach ($academicInternationalScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>INHOUSE</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalAcademicInhouse . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalAcademicInhousePercentage, 2) . "%</td>
        </tr>";
        $academicInhouseScholarships = array_count_values(array_column($academicInhouse, 'name'));
        foreach ($academicInhouseScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>LOCALLY FUNDED</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalLocallyFunded . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalLocallyFundedPercentage, 2) . "%</td>
        </tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black'>Government Based</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalAcademicLocalGovernment . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalAcademicLocalGovernmentPercentage, 2) . "%</td>
        </tr>";
        $academicLocalGovernmentScholarships = array_count_values(array_column($academicLocalGovernment, 'name'));
        foreach ($academicLocalGovernmentScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black'>Private Based</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalAcademicLocalPrivate . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalAcademicLocalPrivatePercentage, 2) . "%</td>
        </tr>";
        $academicLocalPrivateScholarships = array_count_values(array_column($academicLocalPrivate, 'name'));
        foreach ($academicLocalPrivateScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr class='bg-red-300'>
            <td class='px-4 py-2 text-gray-700 font-black'>NON-ACADEMIC GRANTS TO STUDENTS</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalNonAcademicGrants . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalNonAcademicGrantsPercentage, 2) . "%</td>
        </tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>INTERNATIONALLY FUNDED</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalNonAcademicInternationallyFunded . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalNonAcademicInternationallyFundedPercentage, 2) . "%</td>
        </tr>";
        $nonAcademicInternationalScholarships = array_count_values(array_column($nonAcademicInternational, 'name'));
        foreach ($nonAcademicInternationalScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>INHOUSE</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalNonAcademicInhouse . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalNonAcademicInhousePercentage, 2) . "%</td>
        </tr>";
        $nonAcademicInhouseScholarships = array_count_values(array_column($nonAcademicInhouse, 'name'));
        foreach ($nonAcademicInhouseScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr class='italic'>
            <td class='px-4 py-2 text-gray-700 font-black italic'>LOCALLY FUNDED</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black italic'>" . $totalNonLocallyFunded . "</td>
            <td class='px-4 py-2 text-gray-700 font-black italic'>" . number_format($totalNonLocallyFundedPercentage, 2) . "%</td>
        </tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black'>Government Based</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalNonAcademicLocalGovernment . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalNonAcademicLocalGovernmentPercentage, 2) . "%</td>
        </tr>";
        $nonAcademicLocalGovernmentScholarships = array_count_values(array_column(
            $nonAcademicLocalGovernment,
            'name'
        ));
        foreach ($nonAcademicLocalGovernmentScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black'>Private Based</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black'>" . $totalNonAcademicLocalPrivate . "</td>
            <td class='px-4 py-2 text-gray-700 font-black'>" . number_format($totalNonAcademicLocalPrivatePercentage, 2) . "%</td>
        </tr>";
        $nonAcademicLocalPrivateScholarships = array_count_values(array_column($nonAcademicLocalPrivate, 'name'));
        foreach ($nonAcademicLocalPrivateScholarships as $name => $count) {
            $data .= "<tr>
                <td class='px-4 py-2 text-gray-700'>" . $name . "</td>
                <td class='px-4 py-2 text-gray-700'>" . $count . "</td>
                <td class='px-4 py-2 text-gray-700'>" . number_format(($count / $totalEnrollees) * 100, 2) . "%</td>
            </tr>";
        }
        $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>TOTAL NUMBER OF GRANTEES/SCHOLARS</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>" . $totalNumberOfGrants . "</td>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>" . number_format($totalNumberOfGrantsPercentage, 2) . "%</td>
        </tr>";
        $data .= "<tr>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>TOTAL NUMBER OF ENROLEES</td>
            <td id='ay' class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>" . $totalEnrollees . "</td>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>100%</td>
        </tr>";

        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function downloadSummaryReportAsExcel($id)
    {
        (new AdminAuthGuard())->check();
        $reportRepo = new \Core\Repositories\ReportRepo();
        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        $campus = $role === 'campus_admin' ? (new \Core\Repositories\CampusRepo())->findOneById($campusId) : null;
        $semester = (new \Core\Repositories\SemesterRepo())->findOneById($id);
        if (!$semester) {
            http_response_code(404);
            echo "Semester not found.";
            exit;
        }
        $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id);
        $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id);
        $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id);
        $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id);
        $totalEnrollees = $reportRepo->countAllEnrolleesByAcademicPeriod($id);

        $totalAcademicGrants = count($academicInternational) + count($academicInhouse) + count($academicLocalPrivate) + count($academicLocalGovernment);
        $totalAccademicGrantsPercentage = ($totalAcademicGrants / $totalEnrollees);

        $totalAcademicInternationallyFunded = count($academicInternational);
        $totalAcademicInternationallyFundedPercentage = ($totalAcademicInternationallyFunded / $totalEnrollees);

        $totalAcademicInhouse = count($academicInhouse);
        $totalAcademicInhousePercentage = ($totalAcademicInhouse / $totalEnrollees);

        $totalAcademicLocalPrivate = count($academicLocalPrivate);
        $totalAcademicLocalPrivatePercentage = ($totalAcademicLocalPrivate / $totalEnrollees);

        $totalAcademicLocalGovernment = count($academicLocalGovernment);
        $totalAcademicLocalGovernmentPercentage = ($totalAcademicLocalGovernment / $totalEnrollees);

        $totalLocallyFunded = $totalAcademicLocalPrivate + $totalAcademicLocalGovernment;
        $totalLocallyFundedPercentage = ($totalLocallyFunded / $totalEnrollees);

        $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id);
        $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id);
        $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id);
        $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id);

        $totalNonAcademicGrants = count($nonAcademicInternational) + count($nonAcademicInhouse) + count($nonAcademicLocalPrivate) + count($nonAcademicLocalGovernment);
        $totalNonAcademicGrantsPercentage = ($totalNonAcademicGrants / $totalEnrollees);

        $totalNonAcademicInternationallyFunded = count($nonAcademicInternational);
        $totalNonAcademicInternationallyFundedPercentage = ($totalNonAcademicInternationallyFunded / $totalEnrollees);

        $totalNonAcademicInhouse = count($nonAcademicInhouse);
        $totalNonAcademicInhousePercentage = ($totalNonAcademicInhouse / $totalEnrollees);

        $totalNonAcademicLocalPrivate = count($nonAcademicLocalPrivate);
        $totalNonAcademicLocalPrivatePercentage = ($totalNonAcademicLocalPrivate / $totalEnrollees);

        $totalNonAcademicLocalGovernment = count($nonAcademicLocalGovernment);
        $totalNonAcademicLocalGovernmentPercentage = ($totalNonAcademicLocalGovernment / $totalEnrollees);

        $totalNonLocallyFunded = $totalNonAcademicLocalPrivate + $totalNonAcademicLocalGovernment;
        $totalNonLocallyFundedPercentage = ($totalNonLocallyFunded / $totalEnrollees);

        $totalNumberOfGrants = $totalAcademicGrants + $totalNonAcademicGrants;
        $totalNumberOfGrantsPercentage = ($totalNumberOfGrants / $totalEnrollees);

        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(false);
        }
        $sheet->getStyle('A1:Z100')->getFont()->setName('Times New Roman');
        $sheet->getStyle('A1:Z100')->getFont()->setSize(11);

        $sheet->getColumnDimension('A')->setWidth(80);
        $sheet->getColumnDimension('B')->setWidth(21);
        $sheet->getColumnDimension('C')->setWidth(18);

        $headerStyles = [
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];

        $sheet->setCellValue('A1', 'Republic of the Philippines')->mergeCells('A1:C1');
        $sheet->getStyle('A1')->applyFromArray($headerStyles);

        $sheet->setCellValue('A2', 'CAGAYAN STATE UNIVERSITY')->mergeCells('A2:C2');
        $sheet->getStyle('A2')->applyFromArray($headerStyles);

        if ($campus) {
            $sheet->setCellValue('A3', $campus->name)->mergeCells('A3:C3');
        } else {
            $sheet->setCellValue('A3', '')->mergeCells('A3:C3');
        }
        $sheet->getStyle('A3')->applyFromArray($headerStyles);

        if ($campus) {
            $sheet->setCellValue('A4', $campus->address)->mergeCells('A4:C4');
        } else {
            $sheet->setCellValue('A4', '')->mergeCells('A4:C4');
        }
        $sheet->getStyle('A4')->applyFromArray($headerStyles);

        $sheet->setCellValue('A6', 'OFFICE OF STUDENT DEVELOPMENT & WELFARE')->mergeCells('A6:C6');
        $sheet->getStyle('A6')->applyFromArray($headerStyles);

        $sheet->setCellValue('A7', 'Semestral Report')->mergeCells('A7:C7');
        $sheet->getStyle('A7')->applyFromArray($headerStyles);

        $sheet->setCellValue('A8', $semesterStr)->mergeCells('A8:C8');
        $sheet->getStyle('A8')->applyFromArray($headerStyles);
        $sheet->getStyle('A6:C8')->getFont()->setSize(13);

        $sheet->setCellValue('A10', 'STRATEGIC FUNCTIONS');
        $sheet->setCellValue('B10', $semester->semester . ' Semester AY' . $semester->startYear . '-' . $semester->endYear);
        $sheet->getStyle('B10')->getAlignment()->setWrapText(true);
        $sheet->setCellValue('C10', 'Percentage');
        $sheet->getStyle('A10:C10')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF2CB');
        $sheet->getStyle('A10:C10')->getFont()->setBold(true);
        $sheet->getStyle('A10:C10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        $row = 11;
        $sheet->setCellValue('A' . $row, 'ACADEMIC GRANTS TO STUDENTS');
        $sheet->setCellValue('B' . $row, $totalAcademicGrants);
        $sheet->setCellValue('C' . $row, number_format($totalAccademicGrantsPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF9393');
        $row++;
        $sheet->setCellValue('A' . $row, 'INTERNATIONALLY FUNDED');
        $sheet->setCellValue('B' . $row, $totalAcademicInternationallyFunded);
        $sheet->setCellValue('C' . $row, number_format($totalAcademicInternationallyFundedPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $academicInternationalScholarships = array_count_values(array_column($academicInternational, 'name'));
        foreach ($academicInternationalScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'INHOUSE');
        $sheet->setCellValue('B' . $row, $totalAcademicInhouse);
        $sheet->setCellValue('C' . $row, number_format($totalAcademicInhousePercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $academicInhouseScholarships = array_count_values(array_column($academicInhouse, 'name'));
        foreach ($academicInhouseScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'LOCALLY FUNDED');
        $sheet->setCellValue('B' . $row, $totalLocallyFunded);
        $sheet->setCellValue('C' . $row, number_format($totalLocallyFundedPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $sheet->setCellValue('A' . $row, 'Government Based');
        $sheet->setCellValue('B' . $row, $totalAcademicLocalGovernment);
        $sheet->setCellValue('C' . $row, number_format($totalAcademicLocalGovernmentPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        $row++;
        $academicLocalGovernmentScholarships = array_count_values(array_column($academicLocalGovernment, 'name'));
        foreach ($academicLocalGovernmentScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'Private Based');
        $sheet->setCellValue('B' . $row, $totalAcademicLocalPrivate);
        $sheet->setCellValue('C' . $row, number_format($totalAcademicLocalPrivatePercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        $row++;
        $academicLocalPrivateScholarships = array_count_values(array_column($academicLocalPrivate, 'name'));
        foreach ($academicLocalPrivateScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'NON-ACADEMIC GRANTS TO STUDENTS');
        $sheet->setCellValue('B' . $row, $totalNonAcademicGrants);
        $sheet->setCellValue('C' . $row, number_format($totalNonAcademicGrantsPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF9393');
        $row++;
        $sheet->setCellValue('A' . $row, 'INTERNATIONALLY FUNDED');
        $sheet->setCellValue('B' . $row, $totalNonAcademicInternationallyFunded);
        $sheet->setCellValue('C' . $row, number_format($totalNonAcademicInternationallyFundedPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $nonAcademicInternationalScholarships = array_count_values(array_column($nonAcademicInternational, 'name'));
        foreach ($nonAcademicInternationalScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'INHOUSE');
        $sheet->setCellValue('B' . $row, $totalNonAcademicInhouse);
        $sheet->setCellValue('C' . $row, number_format($totalNonAcademicInhousePercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $nonAcademicInhouseScholarships = array_count_values(array_column($nonAcademicInhouse, 'name'));
        foreach ($nonAcademicInhouseScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'LOCALLY FUNDED');
        $sheet->setCellValue('B' . $row, $totalNonLocallyFunded);
        $sheet->setCellValue('C' . $row, number_format($totalNonLocallyFundedPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $sheet->setCellValue('A' . $row, 'Government Based');
        $sheet->setCellValue('B' . $row, $totalNonAcademicLocalGovernment);
        $sheet->setCellValue('C' . $row, number_format($totalNonAcademicLocalGovernmentPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setItalic(true)->setBold(true);
        $row++;
        $nonAcademicLocalGovernmentScholarships = array_count_values(array_column($nonAcademicLocalGovernment, 'name'));
        foreach ($nonAcademicLocalGovernmentScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;
        $sheet->setCellValue('A' . $row, 'Private Based');
        $sheet->setCellValue('B' . $row, $totalNonAcademicLocalPrivate);
        $sheet->setCellValue('C' . $row, number_format($totalNonAcademicLocalPrivatePercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true);
        $row++;
        $nonAcademicLocalPrivateScholarships = array_count_values(array_column($nonAcademicLocalPrivate, 'name'));
        foreach ($nonAcademicLocalPrivateScholarships as $name => $count) {
            $sheet->setCellValue('A' . $row, $name);
            $sheet->setCellValue('B' . $row, $count);
            $sheet->setCellValue('C' . $row, number_format(($count / $totalEnrollees), 100));
            $row++;
        }
        $row++;

        $sheet->setCellValue('A' . $row, 'TOTAL NUMBER OF GRANTEES/SCHOLARS');
        $sheet->setCellValue('B' . $row, $totalNumberOfGrants);
        $sheet->setCellValue('C' . $row, number_format($totalNumberOfGrantsPercentage, 100));
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->getStartColor()->setARGB('C6E0B4');
        $row++;
        $sheet->setCellValue('A' . $row, 'TOTAL NUMBER OF ENROLEES');
        $sheet->setCellValue('B' . $row, $totalEnrollees);
        $sheet->setCellValue('C' . $row, 1);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A' . $row . ':C' . $row)->getFill()->getStartColor()->setARGB('B4C6E7');
        $sheet->getStyle('A10:C' . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        $sheet->getStyle('B11:B' . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle('C11:C' . $row)->getNumberFormat()->setFormatCode('0.00%');
        $row++;

        $preparedBy = $_GET['prepared_by'] ?? '';
        $preparedByPosition = $_GET['prepared_by_position'] ?? '';
        $notedBy = $_GET['noted_by'] ?? '';
        $notedByPosition = $_GET['noted_by_position'] ?? '';
        if ($preparedBy) {
            $row += 2;
            $sheet->setCellValue('A' . $row, 'Prepared by:')->getStyle('A' . $row);
            $row += 3;
            $sheet->setCellValue('A' . $row, $preparedBy)->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            $sheet->setCellValue('A' . $row, $preparedByPosition);
            $row++;
        }
        if ($notedBy) {
            $row += 2;
            $sheet->setCellValue('A' . $row, 'Noted by:')->getStyle('A' . $row);
            $row += 3;
            $sheet->setCellValue('A' . $row, $notedBy)->getStyle('A' . $row)->getFont()->setBold(true);
            $row++;
            $sheet->setCellValue('A' . $row, $notedByPosition);
        }

        if ($campus) {
            $filename = $campus->name . " Semestral Report - " . $semesterStr . ".xlsx";
        } else {
            $filename = "CSU Semestral Report - " . $semesterStr . ".xlsx";
        }

        $sheet->setTitle("SemReport_" . $semester->semester . 'Sem_AY' . $semester->startYear . '-' . $semester->endYear);
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Pragma: no-cache");
        header("Expires: 0");

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
