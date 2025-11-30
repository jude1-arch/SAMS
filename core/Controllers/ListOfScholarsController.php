<?php

namespace Core\Controllers;

require_once BASE_PATH . '/vendor/autoload.php';

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\ActivityLogService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

class ListOfScholarsController
{
    public function index()
    {
        (new AdminAuthGuard())->check();
        $data = [
            "title" => "List of Scholars/Grantees",
            'description' => 'View and export the list of scholars and grantees',
            "csrfToken" => (new CsrfController())->generateCsrfToken()['csrfToken'],
            "academicPeriods" => (new \Core\Repositories\SemesterRepo())->getAll(),
        ];
        Renderer::view('admin/reports/list-of-scholars/index', $data, 'private-layout', ['admin/reports/list-of-scholars/index']);
    }

    public function getListOfScholars($id)
    {
        (new AdminAuthGuard())->check();
        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        if ($campusId) {
            $listOfScholars = (new \Core\Repositories\ApplicationRepo())->getTotalApprovedScholarsByCampusId($campusId, $id);
        } else {
            $listOfScholars = (new \Core\Repositories\ApplicationRepo())->getTotalApprovedScholars($id);
        }
        $data = "";
        foreach ($listOfScholars as $index => $scholar) {
            $data .= "<tr>";
            $data .= "<td>" . ($index + 1) . "</td>";
            $data .= "<td>" . $scholar->last_name . "</td>";
            $data .= "<td>" . $scholar->first_name . "</td>";
            $data .= "<td>" . $scholar->middle_name . "</td>";
            $data .= "<td>" . $scholar->sex . "</td>";
            $data .= "<td>" . $scholar->program . "</td>";
            $data .= "<td>" . $scholar->yearLevel . "</td>";
            $data .= "<td>" . $scholar->department . "</td>";
            $data .= "<td>" . $scholar->scholarship . "</td>";
            $data .= "<td>" . $scholar->scholarshipType . "</td>";
            $data .= "<td>" . $scholar->funding . "</td>";
            if (!$campusId) {
                $data .= "<td>" . $scholar->campus . "</td>";
            }
            $data .= "</tr>";
        }
        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
    }

    public function downloadListOfScholarsAsExcel($id)
    {
        (new AdminAuthGuard())->check();
        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        $campus = $role === 'campus_admin' ? (new \Core\Repositories\CampusRepo())->findOneById($campusId) : null;
        $semester = (new \Core\Repositories\SemesterRepo())->findOneById($id);
        if (!$semester) {
            http_response_code(404);
            echo "Semester not found.";
            exit;
        }
        if ($campusId) {
            $listOfScholars = (new \Core\Repositories\ApplicationRepo())->getTotalApprovedScholarsByCampusId($campusId, $id);
        } else {
            $acadListOfScholars = (new \Core\Repositories\ApplicationRepo())->getAllApprovedAcadScholars($id);
            $nonAcadListOfScholars = (new \Core\Repositories\ApplicationRepo())->getAllApprovedNonAcadScholars($id);
        }
        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(false);
        }
        $lastCol = $campusId ? 'L' : 'J';
        $headerStyles = [
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];

        $sheet->setCellValue('A1', '')->mergeCells('A1:' . $lastCol . '1');
        $sheet->getStyle('A1')->applyFromArray($headerStyles);

        $sheet->setCellValue('A2', 'CAGAYAN STATE UNIVERSITY')->mergeCells('A2:' . $lastCol . '2');
        $sheet->getStyle('A2')->applyFromArray($headerStyles);

        if ($campus) {
            $sheet->setCellValue('A3', $campus->name)->mergeCells('A3:' . $lastCol . '3');
        } else {
            $sheet->setCellValue('A3', '')->mergeCells('A3:' . $lastCol . '3');
        }
        $sheet->getStyle('A3')->applyFromArray($headerStyles);

        if ($campus) {
            $sheet->setCellValue('A4', $campus->address)->mergeCells('A4:' . $lastCol . '4');
        } else {
            $sheet->setCellValue('A4', '')->mergeCells('A4:' . $lastCol . '4');
        }
        $sheet->getStyle('A4')->applyFromArray($headerStyles);

        $sheet->setCellValue('A6', 'OFFICE OF STUDENT DEVELOPMENT & WELFARE')->mergeCells('A6:' . $lastCol . '6');
        $sheet->getStyle('A6')->applyFromArray($headerStyles);

        $sheet->setCellValue('A7', 'Semestral Report')->mergeCells('A7:' . $lastCol . '7');
        $sheet->getStyle('A7')->applyFromArray($headerStyles);

        $sheet->setCellValue('A8', $semesterStr)->mergeCells('A8:' . $lastCol . '8');
        $sheet->getStyle('A8')->applyFromArray($headerStyles);
        $sheet->getStyle('A8:' . $lastCol . '8')->getFont()->setSize(13);
        $row = 10;
        if ($campusId) {
            $sheet->setCellValue('A' . $row, 'LIST OF SCHOLARS/GRANTEES')->mergeCells('A' . $row . ':' . $lastCol . $row);
            $sheet->getStyle('A' . $row)->applyFromArray($headerStyles);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setSize(13);
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            $sheet->getColumnDimension('A')->setWidth(10);
            $sheet->getColumnDimension('B')->setWidth(25);
            $sheet->getColumnDimension('C')->setWidth(30);
            $sheet->getColumnDimension('D')->setWidth(18);
            $sheet->getColumnDimension('E')->setWidth(8);
            $sheet->getColumnDimension('F')->setWidth(65);
            $sheet->getColumnDimension('G')->setWidth(8);
            $sheet->getColumnDimension('H')->setWidth(15);
            $sheet->getColumnDimension('I')->setWidth(77);
            $sheet->getColumnDimension('J')->setWidth(18);
            $sheet->getColumnDimension('K')->setWidth(20);
            $sheet->getColumnDimension('L')->setWidth(25);
            $row++;
            $sheet->setCellValue('A' . $row, 'Seq. No.');
            $sheet->setCellValue('B' . $row, 'Last Name');
            $sheet->setCellValue('C' . $row, 'First Name');
            $sheet->setCellValue('D' . $row, 'Middle Name');
            $sheet->setCellValue('E' . $row, 'Sex');
            $sheet->setCellValue('F' . $row, 'Course');
            $sheet->setCellValue('G' . $row, 'Year');
            $sheet->setCellValue('H' . $row, 'College');
            $sheet->setCellValue('I' . $row, 'Name of Scholarship/Financial Assistance');
            $sheet->setCellValue('J' . $row, 'Type of Scholarship (Academic, Non-Academic)');
            $sheet->setCellValue('K' . $row, 'Funding (Inhouse, Local-Government, Local-Private, International)');
            $sheet->getStyle('J' . $row . ':K' . $row)->getAlignment()->setWrapText(true);
            $sheet->setCellValue('L' . $row, 'Amount of Grant');
            $sheet->getStyle('A' . $row . ':L' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF2CB');
            $sheet->getStyle('A' . $row . ':L' . $row)->getFont()->setBold(true);
            $sheet->getStyle('A' . $row . ':L' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            foreach ($listOfScholars as $index => $scholar) {
                $row++;
                $sheet->setCellValue('A' . $row, $index + 1);
                $sheet->setCellValue('B' . $row, $scholar->last_name);
                $sheet->setCellValue('C' . $row, $scholar->first_name);
                $sheet->setCellValue('D' . $row, $scholar->middle_name);
                $sheet->setCellValue('E' . $row, $scholar->sex);
                $sheet->setCellValue('F' . $row, $scholar->program);
                $sheet->setCellValue('G' . $row, str_replace(['st', 'nd', 'rd', 'th'], '', $scholar->yearLevel));
                $sheet->setCellValue('H' . $row, $scholar->department);
                $sheet->setCellValue('I' . $row, $scholar->scholarship);
                $sheet->setCellValue('J' . $row, $scholar->scholarshipType);
                $sheet->setCellValue('K' . $row, $scholar->funding);
                $sheet->setCellValue('L' . $row, '');
            }
        } else {
            foreach (['Academic_', 'Non-Academic_'] as $k => $type) {
                if ($k > 0) {
                    $sheet = $spreadsheet->createSheet();
                    $sheet->setTitle('Non-Academic_' . $semester->semester);
                    $sheet->setCellValue('A1', '')->mergeCells('A1:' . $lastCol . '1');
                    $sheet->getStyle('A1')->applyFromArray($headerStyles);

                    $sheet->setCellValue('A2', 'CAGAYAN STATE UNIVERSITY')->mergeCells('A2:' . $lastCol . '2');
                    $sheet->getStyle('A2')->applyFromArray($headerStyles);

                    if ($campus) {
                        $sheet->setCellValue('A3', $campus->name)->mergeCells('A3:' . $lastCol . '3');
                    } else {
                        $sheet->setCellValue('A3', '')->mergeCells('A3:' . $lastCol . '3');
                    }
                    $sheet->getStyle('A3')->applyFromArray($headerStyles);

                    if ($campus) {
                        $sheet->setCellValue('A4', $campus->address)->mergeCells('A4:' . $lastCol . '4');
                    } else {
                        $sheet->setCellValue('A4', '')->mergeCells('A4:' . $lastCol . '4');
                    }
                    $sheet->getStyle('A4')->applyFromArray($headerStyles);

                    $sheet->setCellValue('A6', 'OFFICE OF STUDENT DEVELOPMENT & WELFARE')->mergeCells('A6:' . $lastCol . '6');
                    $sheet->getStyle('A6')->applyFromArray($headerStyles);

                    $sheet->setCellValue('A7', 'Semestral Report')->mergeCells('A7:' . $lastCol . '7');
                    $sheet->getStyle('A7')->applyFromArray($headerStyles);

                    $sheet->setCellValue('A8', $semesterStr)->mergeCells('A8:' . $lastCol . '8');
                    $sheet->getStyle('A8')->applyFromArray($headerStyles);
                    $sheet->getStyle('A8:' . $lastCol . '8')->getFont()->setSize(13);
                    $row = 10;
                } else {
                    $sheet->setTitle('Academic_' . $semester->semester);
                }
                $sheet->getColumnDimension('A')->setWidth(10);
                $sheet->getColumnDimension('B')->setWidth(25);
                $sheet->getColumnDimension('C')->setWidth(30);
                $sheet->getColumnDimension('D')->setWidth(18);
                $sheet->getColumnDimension('E')->setWidth(8);
                $sheet->getColumnDimension('F')->setWidth(65);
                $sheet->getColumnDimension('G')->setWidth(8);
                $sheet->getColumnDimension('H')->setWidth(77);
                $sheet->getColumnDimension('I')->setWidth(20);
                $sheet->getColumnDimension('J')->setWidth(15);

                $row++;
                $sheet->setCellValue('A' . $row, 'Seq. No.');
                $sheet->setCellValue('B' . $row, 'Last Name');
                $sheet->setCellValue('C' . $row, 'First Name');
                $sheet->setCellValue('D' . $row, 'Middle Name');
                $sheet->setCellValue('E' . $row, 'Sex');
                $sheet->setCellValue('F' . $row, 'Course');
                $sheet->setCellValue('G' . $row, 'Year');
                $sheet->setCellValue('H' . $row, 'Name of Scholarship/Financial Assistance');
                $sheet->setCellValue('I' . $row, 'Funding (Inhouse, Local-Government, Local-Private, International)');
                $sheet->getStyle('I' . $row)->getAlignment()->setWrapText(true);
                $sheet->setCellValue('J' . $row, 'Campus');
                $sheet->getStyle('A' . $row . ':J' . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF2CB');
                $sheet->getStyle('A' . $row . ':J' . $row)->getFont()->setBold(true);
                $sheet->getStyle('A' . $row . ':J' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                foreach ($k == 0 ? $acadListOfScholars : $nonAcadListOfScholars as $index => $scholar) {
                    $row++;
                    $sheet->setCellValue('A' . $row, $index + 1);
                    $sheet->setCellValue('B' . $row, $scholar->last_name);
                    $sheet->setCellValue('C' . $row, $scholar->first_name);
                    $sheet->setCellValue('D' . $row, $scholar->middle_name);
                    $sheet->setCellValue('E' . $row, $scholar->sex);
                    $sheet->setCellValue('F' . $row, $scholar->program);
                    $sheet->setCellValue('G' . $row, str_replace(['st', 'nd', 'rd', 'th'], '', $scholar->yearLevel));
                    $sheet->setCellValue('H' . $row, $scholar->scholarship);
                    $sheet->setCellValue('I' . $row, $scholar->funding);
                    $sheet->setCellValue('J' . $row, $scholar->campus);
                }
                $sheet->getStyle('A1:Z' . $row)->getFont()->setName('Times New Roman');
                $sheet->getStyle('A1:Z' . $row)->getFont()->setSize(11);
                $sheet->getStyle('A10:' . $lastCol . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

                $preparedBy = $_GET['prepared_by'] ?? '';
                $preparedByPosition = $_GET['prepared_by_position'] ?? '';
                $notedBy = $_GET['noted_by'] ?? '';
                $notedByPosition = $_GET['noted_by_position'] ?? '';
                $certifiedBy = $_GET['certified_by'] ?? '';
                $certifiedByPosition = $_GET['certified_by_position'] ?? '';
                $row += 2;
                if ($preparedBy) {
                    $sheet->setCellValue('A' . $row, 'Prepared by:')->getStyle('A' . $row);
                    $sheet->setCellValue('A' . ($row + 3), $preparedBy)->getStyle('A' . ($row + 3))->getFont()->setBold(true);
                    $sheet->setCellValue('A' . ($row + 4), $preparedByPosition);
                }
                if ($notedBy) {
                    $sheet->setCellValue('E' . $row, 'Noted by:')->getStyle('E' . $row);
                    $sheet->setCellValue('E' . ($row + 3), $notedBy)->getStyle('E' . ($row + 3))->getFont()->setBold(true);
                    $sheet->setCellValue('E' . ($row + 4), $notedByPosition);
                }
                if ($certifiedBy) {
                    $sheet->setCellValue('H' . $row, 'Certified True Correct:')->getStyle('H' . $row);
                    $sheet->setCellValue('H' . ($row + 3), $certifiedBy)->getStyle('H' . ($row + 3))->getFont()->setBold(true);
                    $sheet->setCellValue('H' . ($row + 4), $certifiedByPosition);
                }
            }
        }

        if ($campusId) {
            $sheet->getStyle('A1:Z' . $row)->getFont()->setName('Times New Roman');
            $sheet->getStyle('A1:Z' . $row)->getFont()->setSize(11);
            $sheet->getStyle('A10:' . $lastCol . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

            $row += 2;
            $preparedBy = $_GET['prepared_by'] ?? '';
            $preparedByPosition = $_GET['prepared_by_position'] ?? '';
            $notedBy = $_GET['noted_by'] ?? '';
            $notedByPosition = $_GET['noted_by_position'] ?? '';
            if ($preparedBy) {
                $sheet->setCellValue('A' . $row, 'Prepared by:')->getStyle('A' . $row);
                $sheet->setCellValue('A' . ($row + 3), $preparedBy)->getStyle('A' . ($row + 3))->getFont()->setBold(true);
                $sheet->setCellValue('A' . ($row + 4), $preparedByPosition);
            }
            if ($notedBy) {
                $sheet->setCellValue('H' . $row, 'Noted by:')->getStyle('H' . $row);
                $sheet->setCellValue('H' . ($row + 3), $notedBy)->getStyle('H' . ($row + 3))->getFont()->setBold(true);
                $sheet->setCellValue('H' . ($row + 4), $notedByPosition);
            }
            $filename = $campus->name . " List of Grantees/Scholars - " . $semesterStr . ".xlsx";
            $sheet->setTitle("Scholars_" . $semester->semester . 'Sem_AY' . $semester->startYear . '-' . $semester->endYear);
        } else {
            $filename = "List of Grantees/Scholars - Academic Grants - " . $semesterStr . ".xlsx";
        }

        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Pragma: no-cache");
        header("Expires: 0");
        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'List of Scholars/Grantees');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function downloadListOfScholarsAsPdf($id)
    {
        (new AdminAuthGuard())->check();

        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $role = session('user,role');
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : null;
        $campus = $role === 'campus_admin' ? (new \Core\Repositories\CampusRepo())->findOneById($campusId) : null;
        $semester = (new \Core\Repositories\SemesterRepo())->findOneById($id);

        if (!$semester) {
            http_response_code(404);
            echo "Semester not found.";
            exit;
        }

        if ($campusId) {
            $listOfScholars = (new \Core\Repositories\ApplicationRepo())->getTotalApprovedScholarsByCampusId($campusId, $id);
        } else {
            $acadListOfScholars = (new \Core\Repositories\ApplicationRepo())->getAllApprovedAcadScholars($id);
            $nonAcadListOfScholars = (new \Core\Repositories\ApplicationRepo())->getAllApprovedNonAcadScholars($id);
        }

        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;

        $preparedBy = $_GET['prepared_by'] ?? '';
        $preparedByPosition = $_GET['prepared_by_position'] ?? '';
        $notedBy = $_GET['noted_by'] ?? '';
        $notedByPosition = $_GET['noted_by_position'] ?? '';
        $certifiedBy = $_GET['certified_by'] ?? '';
        $certifiedByPosition = $_GET['certified_by_position'] ?? '';

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>'
            . 'body{font:' . ($campusId ? '8pt' : '6pt') . ' "Times New Roman";margin:5px}'
            . 'table{width:100%;border-collapse:collapse;margin-top:3px}'
            . 'th,td{border:1px solid #000;padding:2px;font-size:' . ($campusId ? '7pt' : '5pt') . '}'
            . 'th{background:#FEF2CB;font-weight:bold;text-align:center}'
            . '.h{text-align:center;font-weight:bold;font-size:9pt}'
            . '.t{font-size:10pt}'
            . '.c{text-align:center}'
            . '</style></head><body>'
            . '<div class="h">CAGAYAN STATE UNIVERSITY</div>'
            . '<div class="h">' . ($campus ? htmlspecialchars($campus->name) : '') . '</div>'
            . '<div class="h">' . ($campus ? htmlspecialchars($campus->address) : '') . '</div>'
            . '<br><div class="h t">OFFICE OF STUDENT DEVELOPMENT & WELFARE</div>'
            . '<div class="h t">Semestral Report</div>'
            . '<div class="h t">' . htmlspecialchars($semesterStr) . '</div><br>';

        if ($campusId) {
            $html .= '<div class="h t">LIST OF SCHOLARS/GRANTEES</div>'
                . '<table><thead><tr>'
                . '<th>No.</th><th>Last Name</th><th>First Name</th><th>Middle</th>'
                . '<th>Sex</th><th>Course</th><th>Yr</th><th>College</th>'
                . '<th>Scholarship</th><th>Type</th><th>Funding</th><th>Amount</th>'
                . '</tr></thead><tbody>';

            foreach ($listOfScholars as $index => $scholar) {
                $html .= '<tr><td class="c">' . ($index + 1) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->last_name ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->first_name ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->middle_name ?? '') . '</td>'
                    . '<td class="c">' . htmlspecialchars($scholar->sex ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->program ?? '') . '</td>'
                    . '<td class="c">' . str_replace(['st', 'nd', 'rd', 'th'], '', $scholar->yearLevel ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->department ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->scholarship ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->scholarshipType ?? '') . '</td>'
                    . '<td>' . htmlspecialchars($scholar->funding ?? '') . '</td>'
                    . '<td></td></tr>';
            }

            $html .= '</tbody></table>';

            if ($preparedBy || $notedBy) {
                $html .= '<br><br><table style="border:none"><tr>';
                if ($preparedBy) {
                    $html .= '<td style="border:none;width:50%"><b>Prepared by:</b><br><br><br><b>'
                        . htmlspecialchars($preparedBy) . '</b><br>' . htmlspecialchars($preparedByPosition) . '</td>';
                }
                if ($notedBy) {
                    $html .= '<td style="border:none;width:50%"><b>Noted by:</b><br><br><br><b>'
                        . htmlspecialchars($notedBy) . '</b><br>' . htmlspecialchars($notedByPosition) . '</td>';
                }
                $html .= '</tr></table>';
            }
        } else {
            $html .= '<div class="h t">LIST OF SCHOLARS/GRANTEES - ACADEMIC GRANTS</div>'
                . '<table><thead><tr>'
                . '<th>No.</th><th>Last Name</th><th>First Name</th><th>Middle</th>'
                . '<th>Sex</th><th>Course</th><th>Yr</th><th>Scholarship</th><th>Funding</th><th>Campus</th>'
                . '</tr></thead><tbody>';

            foreach ($acadListOfScholars as $index => $scholar) {
                $html .= '<tr><td class="c">' . ($index + 1) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->last_name) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->first_name) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->middle_name ?? '') . '</td>'
                    . '<td class="c">' . htmlspecialchars($scholar->sex) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->program) . '</td>'
                    . '<td class="c">' . str_replace(['st', 'nd', 'rd', 'th'], '', $scholar->yearLevel) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->scholarship) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->funding) . '</td>'
                    . '<td>' . htmlspecialchars($scholar->campus) . '</td></tr>';
            }

            $html .= '</tbody></table>';

            if ($preparedBy || $notedBy || $certifiedBy) {
                $html .= '<div style="margin-top: 30px;"><table style="border: none;"><tr>';
                if ($preparedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Prepared by:</strong><br><br><br>
                        <strong>' . htmlspecialchars($preparedBy) . '</strong><br>
                        ' . htmlspecialchars($preparedByPosition) . '
                    </td>';
                }
                if ($notedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Noted by:</strong><br><br><br>
                        <strong>' . htmlspecialchars($notedBy) . '</strong><br>
                        ' . htmlspecialchars($notedByPosition) . '
                    </td>';
                }
                if ($certifiedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Certified True Correct:</strong><br><br><br>
                        <strong>' . htmlspecialchars($certifiedBy) . '</strong><br>
                        ' . htmlspecialchars($certifiedByPosition) . '
                    </td>';
                }
                $html .= '</tr></table></div>';
            }

            $html .= '<div style="page-break-before: always;"></div>
            <div class="h">CAGAYAN STATE UNIVERSITY</div>
            <br>
            <div class="h t">OFFICE OF STUDENT DEVELOPMENT & WELFARE</div>
            <div class="h t">Semestral Report</div>
            <div class="h t">' . htmlspecialchars($semesterStr) . '</div>
            <br>
            <div class="h t">LIST OF SCHOLARS/GRANTEES - NON-ACADEMIC GRANTS</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 30px;">Seq. No.</th>
                        <th>Last Name</th>
                        <th>First Name</th>
                        <th>Middle Name</th>
                        <th style="width: 30px;">Sex</th>
                        <th>Course</th>
                        <th style="width: 30px;">Year</th>
                        <th>Name of Scholarship/Financial Assistance</th>
                        <th>Funding</th>
                        <th>Campus</th>
                    </tr>
                </thead>
                <tbody>';

            foreach ($nonAcadListOfScholars as $index => $scholar) {
                $html .= '<tr>
                    <td class="center">' . ($index + 1) . '</td>
                    <td>' . htmlspecialchars($scholar->last_name ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->first_name ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->middle_name ?? '') . '</td>
                    <td class="center">' . htmlspecialchars($scholar->sex ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->program ?? '') . '</td>
                    <td class="center">' . str_replace(['st', 'nd', 'rd', 'th'], '', $scholar->yearLevel ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->scholarship ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->funding ?? '') . '</td>
                    <td>' . htmlspecialchars($scholar->campus ?? '') . '</td>
                </tr>';
            }

            $html .= '</tbody></table>';

            if ($preparedBy || $notedBy || $certifiedBy) {
                $html .= '<div style="margin-top: 30px;"><table style="border: none;"><tr>';
                if ($preparedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Prepared by:</strong><br><br><br>
                        <strong>' . htmlspecialchars($preparedBy) . '</strong><br>
                        ' . htmlspecialchars($preparedByPosition) . '
                    </td>';
                }
                if ($notedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Noted by:</strong><br><br><br>
                        <strong>' . htmlspecialchars($notedBy) . '</strong><br>
                        ' . htmlspecialchars($notedByPosition) . '
                    </td>';
                }
                if ($certifiedBy) {
                    $html .= '<td style="border: none; width: 33%;">
                        <strong>Certified True Correct:</strong><br><br><br>
                        <strong>' . htmlspecialchars($certifiedBy) . '</strong><br>
                        ' . htmlspecialchars($certifiedByPosition) . '
                    </td>';
                }
                $html .= '</tr></table></div>';
            }
        }

        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('chroot', realpath(BASE_PATH));
        $options->set('enable_css_float', false);
        $options->set('enable_javascript', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $campusId ? 'landscape' : 'portrait');
        $dompdf->render();

        if ($campusId) {
            $filename = $campus->name . " List of Grantees-Scholars - " . $semesterStr . ".pdf";
        } else {
            $filename = "List of Grantees-Scholars - " . $semesterStr . ".pdf";
        }

        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'List of Scholars/Grantees');

        $dompdf->stream($filename, array("Attachment" => true));
        exit;
    }
}
