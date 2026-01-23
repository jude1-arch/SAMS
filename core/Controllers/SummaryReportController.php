<?php

namespace Core\Controllers;

require_once BASE_PATH . '/vendor/autoload.php';

use Core\Middlewares\AdminAuthGuard;
use Core\Renderer;
use Core\Services\ActivityLogService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;
use Dompdf\Options;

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

    public function getSummaryReportHeadAdmin($id)
    {
        (new AdminAuthGuard())->check();
        $reportRepo = new \Core\Repositories\ReportRepo();
        $campusRepo = new \Core\Repositories\CampusRepo();
        $campuses = $campusRepo->getIdNamesForSelect();
        $perMainCategoryCounts = [];
        $perCategoryCounts = [];
        $perScholarshipCounts = [];

        $data = "";
        foreach ($campuses as $campus) {
            $campusName = $campus->name;
            $campusId = $campus->id;
            $enrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);
            $campusEnrollees[$campusName] = $enrollees;

            $academicGrants = $reportRepo->getAcademicGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicGrants);
            $perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campusName] = array_sum($grouped);

            $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicInternational);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$scholarshipName][$campusName] = $count;
            }

            $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicInhouse);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$scholarshipName][$campusName] = $count;
            }

            $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalGov = $this->groupGrantsByScholarship($academicLocalGovernment);
            $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalPrivate = $this->groupGrantsByScholarship($academicLocalPrivate);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = array_sum($groupedLocalPrivate) + array_sum($groupedLocalGov);

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$campusName] = array_sum($groupedLocalGov);
            foreach ($groupedLocalGov as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$scholarshipName][$campusName] = $count;
            }

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$campusName] = array_sum($groupedLocalPrivate);
            foreach ($groupedLocalPrivate as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicGrants = $reportRepo->getNonAcademicGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicGrants);
            $perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campusName] = array_sum($grouped);

            $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicInternational);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicInhouse);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalGov = $this->groupGrantsByScholarship($nonAcademicLocalGovernment);
            $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalPrivate = $this->groupGrantsByScholarship($nonAcademicLocalPrivate);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = array_sum($groupedLocalPrivate) + array_sum($groupedLocalGov);

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$campusName] = array_sum($groupedLocalGov);
            foreach ($groupedLocalGov as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$scholarshipName][$campusName] = $count;
            }

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$campusName] = array_sum($groupedLocalPrivate);
            foreach ($groupedLocalPrivate as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$scholarshipName][$campusName] = $count;
            }
        }
        foreach ($perMainCategoryCounts as $k => $mainCategory) {
            $data .= "<tr class='bg-red-300'>
                <td class='px-4 py-2 text-gray-700 font-black'>$k</td>";
            foreach ($campuses as $campus) {
                $campusName = $campus->name;
                $count = $mainCategory[$campusName] ?? 0;
                $data .= "<td class='px-4 py-2 text-gray-700 font-black'>{$count}</td>";
            }
            $total = array_sum($mainCategory);
            $data .= "<td class='px-4 py-2 text-gray-700 font-black'>{$total}</td>";
            $totalPercentage = $total > 0 ? number_format(($total / array_sum($campusEnrollees)) * 100, 2) : 0;
            $data .= "<td class='px-4 py-2 text-gray-700 font-black'>{$totalPercentage}%</td>";
            $data .= "</tr>";
            foreach ($perCategoryCounts[$k] as $j => $category) {
                $data .= "<tr class='italic'>
                    <td class='px-4 py-2 text-gray-700 font-black italic'>{$j}</td>";
                foreach ($campuses as $campus) {
                    $campusName = $campus->name;
                    $count = $category[$campusName] ?? 0;
                    $data .= "<td class='px-4 py-2 text-gray-700 font-black italic'>{$count}</td>";
                }
                $total = array_sum($category);
                $data .= "<td class='px-4 py-2 text-gray-700 font-black italic'>{$total}</td>";
                $totalPercentage = $total > 0 ? number_format(($total / array_sum($campusEnrollees)) * 100, 2) : 0;
                $data .= "<td class='px-4 py-2 text-gray-700 font-black italic'>{$totalPercentage}%</td>";
                $data .= "</tr>";
                if (isset($perScholarshipCounts[$k][$j])) {
                    foreach ($perScholarshipCounts[$k][$j] as $scholarshipName => $scholarshipCounts) {
                        $data .= "<tr>
                            <td class='px-4 py-2 text-gray-700'>{$scholarshipName}</td>";
                        foreach ($campuses as $campus) {
                            $campusName = $campus->name;
                            $count = $scholarshipCounts[$campusName] ?? 0;
                            $data .= "<td class='px-4 py-2 text-gray-700'>{$count}</td>";
                        }
                        $total = array_sum($scholarshipCounts);
                        $data .= "<td class='px-4 py-2 text-gray-700'>{$total}</td>";
                        $totalPercentage = $total > 0 ? number_format(($total / array_sum($campusEnrollees)) * 100, 2) : 0;
                        $data .= "<td class='px-4 py-2 text-gray-700'>{$totalPercentage}%</td>";
                        $data .= "</tr>";
                    }
                    $data .= "<tr class='h-[25px]'><td colspan='3'></td><td></td><td></td></tr>";
                }
            }
        }
        $data .= "<tr class='sticky bottom-5'>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>TOTAL NUMBER OF GRANTS</td>";
        foreach ($campuses as $campus) {
            $campusName = $campus->name;
            $totalGrants = ($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campusName] ?? 0) + ($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campusName] ?? 0);
            $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>{$totalGrants}</td>";
        }
        $overallTotal = array_sum($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS']) + array_sum($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']);
        $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>{$overallTotal}</td>";
        $overallTotalPercentage = $overallTotal > 0 ? number_format(($overallTotal / array_sum($campusEnrollees)) * 100, 2) : 0;
        $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#C6E0B4]'>{$overallTotalPercentage}%</td>";
        $data .= "</tr>";
        $data .= "<tr class='sticky bottom-3'>
            <td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>TOTAL NUMBER OF ENROLEES</td>";
        foreach ($campuses as $campus) {
            $campusName = $campus->name;
            $enrollees = $campusEnrollees[$campusName] ?? 0;
            $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>{$enrollees}</td>";
        }
        $totalEnrollees = array_sum($campusEnrollees);
        $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>{$totalEnrollees}</td>";
        $data .= "<td class='px-4 py-2 text-gray-700 font-black bg-[#B4C6E7]'>100%</td>";
        $data .= "</tr>";
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
    }

    public function getSummaryReport($id)
    {
        $role = session('user,role');
        if ($role !== "campus_admin") {
            $this->getSummaryReportHeadAdmin($id);
            exit;
        }
        (new AdminAuthGuard())->check();
        $reportRepo = new \Core\Repositories\ReportRepo();
        $campusId = $role === 'campus_admin' ? session('user,campus_id') : 0;
        $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
        $totalEnrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);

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

        $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);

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

    public function downloadSummaryReportAsExcelHeadAdmin($id)
    {
        (new AdminAuthGuard())->check();
        $reportRepo = new \Core\Repositories\ReportRepo();
        $semester = (new \Core\Repositories\SemesterRepo())->findOneById($id);
        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;
        $campusRepo = new \Core\Repositories\CampusRepo();
        $campuses = $campusRepo->getIdNamesForSelect();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        foreach (range('A', 'Z') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(false);
        }
        $sheet->getStyle('A1:Z1000')->getFont()->setName('Times New Roman');
        $sheet->getStyle('A1:Z1000')->getFont()->setSize(11);
        $lastCol = chr(ord('A') + count($campuses) + 1);
        $secondToLastCol = chr(ord('A') + count($campuses));

        $sheet->getColumnDimension('A')->setWidth(80);
        foreach ($campuses as $index => $campus) {
            $col = chr(ord('B') + $index);
            $sheet->getColumnDimension($col)->setWidth(15);
        }
        $sheet->getColumnDimension($secondToLastCol)->setWidth(20);
        $sheet->getColumnDimension($lastCol)->setWidth(25);

        $headerStyles = [
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            ],
        ];
        $sheet->setCellValue('A1', 'Republic of the Philippines')->mergeCells('A1:' . $lastCol . '1');
        $sheet->getStyle('A1')->applyFromArray($headerStyles);

        $sheet->setCellValue('A2', 'CAGAYAN STATE UNIVERSITY')->mergeCells('A2:' . $lastCol . '2');
        $sheet->getStyle('A2')->applyFromArray($headerStyles);

        $sheet->getStyle('A4')->applyFromArray($headerStyles);

        $sheet->setCellValue('A6', 'OFFICE OF STUDENT DEVELOPMENT & WELFARE')->mergeCells('A6:' . $lastCol . '6');
        $sheet->getStyle('A6')->applyFromArray($headerStyles);

        $sheet->setCellValue('A7', 'Summary Report')->mergeCells('A7:' . $lastCol . '7');
        $sheet->getStyle('A7')->applyFromArray($headerStyles);

        $sheet->setCellValue('A8', $semesterStr)->mergeCells('A8:' . $lastCol . '8');
        $sheet->getStyle('A8')->applyFromArray($headerStyles);
        $sheet->getStyle('A6:' . $lastCol . '8')->getFont()->setSize(13);

        $sheet->setCellValue('A10', 'STRATEGIC FUNCTIONS');
        foreach ($campuses as $index => $campus) {
            $col = chr(ord('B') + $index);
            $sheet->setCellValue($col . '10', $campus->name);
            $sheet->getStyle($col . '10')->getAlignment()->setWrapText(true);
        }
        $sheet->setCellValue($secondToLastCol . '10', 'Total');
        $sheet->setCellValue($lastCol . '10', 'Percentage');
        $sheet->getStyle('A10:' . $lastCol . '10')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFEF2CB');
        $sheet->getStyle('A10:' . $lastCol . '10')->getFont()->setBold(true);
        $sheet->getStyle('A10:' . $lastCol . '10')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);

        foreach ($campuses as $campus) {
            $campusName = $campus->name;
            $campusId = $campus->id;
            $enrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);
            $campusEnrollees[$campusName] = $enrollees;

            $academicGrants = $reportRepo->getAcademicGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicGrants);
            $perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campusName] = array_sum($grouped);

            $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicInternational);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$scholarshipName][$campusName] = $count;
            }

            $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($academicInhouse);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$scholarshipName][$campusName] = $count;
            }

            $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalGov = $this->groupGrantsByScholarship($academicLocalGovernment);
            $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalPrivate = $this->groupGrantsByScholarship($academicLocalPrivate);
            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = array_sum($groupedLocalPrivate) + array_sum($groupedLocalGov);

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$campusName] = array_sum($groupedLocalGov);
            foreach ($groupedLocalGov as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$scholarshipName][$campusName] = $count;
            }

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$campusName] = array_sum($groupedLocalPrivate);
            foreach ($groupedLocalPrivate as $scholarshipName => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicGrants = $reportRepo->getNonAcademicGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicGrants);
            $perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campusName] = array_sum($grouped);

            $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicInternational);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $grouped = $this->groupGrantsByScholarship($nonAcademicInhouse);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = array_sum($grouped);
            foreach ($grouped as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$scholarshipName][$campusName] = $count;
            }

            $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalGov = $this->groupGrantsByScholarship($nonAcademicLocalGovernment);
            $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $groupedLocalPrivate = $this->groupGrantsByScholarship($nonAcademicLocalPrivate);
            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = array_sum($groupedLocalPrivate) + array_sum($groupedLocalGov);

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$campusName] = array_sum($groupedLocalGov);
            foreach ($groupedLocalGov as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$scholarshipName][$campusName] = $count;
            }

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$campusName] = array_sum($groupedLocalPrivate);
            foreach ($groupedLocalPrivate as $scholarshipName => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$scholarshipName][$campusName] = $count;
            }
        }
        $row = 11;
        foreach ($perMainCategoryCounts as $k => $mainCategory) {
            $sheet->setCellValue('A' . $row, $k);
            foreach ($campuses as $index => $campus) {
                $campusName = $campus->name;
                $campusCol = chr(ord('B') + $index);
                $count = $mainCategory[$campusName] ?? 0;
                $sheet->setCellValue($campusCol . $row, $count);
            }
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true)->setSize(14);
            $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FF9393');
            $total = array_sum($mainCategory);
            $sheet->setCellValue($secondToLastCol . $row, $total);
            $totalPercentage = $total > 0 ? ($total / array_sum($campusEnrollees)) : 0;
            $sheet->setCellValue($lastCol . $row, number_format($totalPercentage, 100));
            $row++;
            foreach ($perCategoryCounts[$k] as $j => $category) {
                $row++;
                $sheet->setCellValue('A' . $row, $j);
                foreach ($campuses as $index => $campus) {
                    $campusName = $campus->name;
                    $campusCol = chr(ord('B') + $index);
                    $count = $category[$campusName] ?? 0;
                    $sheet->setCellValue($campusCol . $row, $count);
                }
                $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true)->setSize(11)->setItalic(true);
                $total = array_sum($category);
                $sheet->setCellValue($secondToLastCol . $row, $total);
                $totalPercentage = $total > 0 ? ($total / array_sum($campusEnrollees)) : 0;
                $sheet->setCellValue($lastCol . $row, number_format($totalPercentage, 100));
                if (isset($perScholarshipCounts[$k][$j])) {
                    $row++;
                    foreach ($perScholarshipCounts[$k][$j] as $scholarshipName => $scholarshipCounts) {
                        $sheet->setCellValue('A' . $row, $scholarshipName);
                        foreach ($campuses as $index => $campus) {
                            $campusName = $campus->name;
                            $campusCol = chr(ord('B') + $index);
                            $count = $scholarshipCounts[$campusName] ?? 0;
                            $sheet->setCellValue($campusCol . $row, $count);
                        }
                        $total = array_sum($scholarshipCounts);
                        $sheet->setCellValue($secondToLastCol . $row, $total);
                        $totalPercentage = $total > 0 ? ($total / array_sum($campusEnrollees)) : 0;
                        $sheet->setCellValue($lastCol . $row, number_format($totalPercentage, 100));
                        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(false)->setSize(11);
                        $row++;
                    }
                }
            }
            $row++;
        }
        $sheet->setCellValue('A' . $row, 'TOTAL NUMBER OF GRANTS');
        foreach ($campuses as $index => $campus) {
            $campusName = $campus->name;
            $totalGrants = ($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campusName] ?? 0) + ($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campusName] ?? 0);
            $sheet->setCellValue(chr(ord('B') + $index) . $row, $totalGrants);
        }
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true)->setSize(14);
        $overallTotal = array_sum($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS']) + array_sum($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']);
        $sheet->setCellValue($secondToLastCol . $row, $overallTotal);
        $overallTotalPercentage = $overallTotal > 0 ? ($overallTotal / array_sum($campusEnrollees)) : 0;
        $sheet->setCellValue($lastCol . $row, number_format($overallTotalPercentage, 100));
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->getStartColor()->setARGB('C6E0B4');
        $row++;
        $sheet->setCellValue('A' . $row, 'TOTAL NUMBER OF ENROLEES');
        foreach ($campuses as $index => $campus) {
            $campusName = $campus->name;
            $enrollees = $campusEnrollees[$campusName] ?? 0;
            $sheet->setCellValue(chr(ord('B') + $index) . $row, $enrollees);
        }
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFont()->setBold(true)->setSize(14);
        $totalEnrollees = array_sum($campusEnrollees);
        $sheet->setCellValue($secondToLastCol . $row, $totalEnrollees);
        $sheet->setCellValue($lastCol . $row, 1);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A' . $row . ':' . $lastCol . $row)->getFill()->getStartColor()->setARGB('B4C6E7');

        $sheet->getStyle($secondToLastCol . '11:' . $secondToLastCol . $row)->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle($lastCol . '11:' . $lastCol . $row)->getNumberFormat()->setFormatCode('0.00%');

        $sheet->getStyle('A10:' . $lastCol . $row)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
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

        $filename = "Consolidated_" . $semester->semester . 'Sem_AY' . $semester->startYear . '-' . $semester->endYear . ".xlsx";
        $sheet->setTitle("Consolidated_" . $semester->semester . 'Sem_AY' . $semester->startYear . '-' . $semester->endYear);
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Pragma: no-cache");
        header("Expires: 0");
        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'Summary Report');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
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

        if ($role !== 'campus_admin') {
            $this->downloadSummaryReportAsExcelHeadAdmin($id);
            return;
        }

        $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
        $totalEnrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);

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

        $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);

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
        $sheet->getStyle('A1:Z1000')->getFont()->setName('Times New Roman');
        $sheet->getStyle('A1:Z1000')->getFont()->setSize(11);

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
        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'Summary Report');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function groupGrantsByScholarship($grants)
    {
        $result = [];
        foreach ($grants as $grant) {
            $name = $grant->name ?? 'Unnamed Scholarship';
            if (!isset($result[$name])) {
                $result[$name] = 0;
            }
            $result[$name]++;
        }
        return $result;
    }

<<<<<<< HEAD
     public function downloadSummaryReportAsPdf($id)
=======
    public function downloadSummaryReportAsPdf($id)
>>>>>>> 59a3d2134048898fbbdbd23e95e8790795303433
    {
        (new AdminAuthGuard())->check();

        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');
        set_time_limit(300);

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

        if ($role !== 'campus_admin') {
            $this->downloadSummaryReportAsPdfHeadAdmin($id);
            return;
        }

        $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);
        $totalEnrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);

        $totalAcademicGrants = count($academicInternational) + count($academicInhouse) + count($academicLocalPrivate) + count($academicLocalGovernment);
        $totalAccademicGrantsPercentage = $totalEnrollees > 0 ? ($totalAcademicGrants / $totalEnrollees) * 100 : 0;

        $totalAcademicInternationallyFunded = count($academicInternational);
        $totalAcademicInternationallyFundedPercentage = $totalEnrollees > 0 ? ($totalAcademicInternationallyFunded / $totalEnrollees) * 100 : 0;

        $totalAcademicInhouse = count($academicInhouse);
        $totalAcademicInhousePercentage = $totalEnrollees > 0 ? ($totalAcademicInhouse / $totalEnrollees) * 100 : 0;

        $totalAcademicLocalPrivate = count($academicLocalPrivate);
        $totalAcademicLocalPrivatePercentage = $totalEnrollees > 0 ? ($totalAcademicLocalPrivate / $totalEnrollees) * 100 : 0;

        $totalAcademicLocalGovernment = count($academicLocalGovernment);
        $totalAcademicLocalGovernmentPercentage = $totalEnrollees > 0 ? ($totalAcademicLocalGovernment / $totalEnrollees) * 100 : 0;

        $totalLocallyFunded = $totalAcademicLocalPrivate + $totalAcademicLocalGovernment;
        $totalLocallyFundedPercentage = $totalEnrollees > 0 ? ($totalLocallyFunded / $totalEnrollees) * 100 : 0;

        $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
        $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);

        $totalNonAcademicGrants = count($nonAcademicInternational) + count($nonAcademicInhouse) + count($nonAcademicLocalPrivate) + count($nonAcademicLocalGovernment);
        $totalNonAcademicGrantsPercentage = $totalEnrollees > 0 ? ($totalNonAcademicGrants / $totalEnrollees) * 100 : 0;

        $totalNonAcademicInternationallyFunded = count($nonAcademicInternational);
        $totalNonAcademicInternationallyFundedPercentage = $totalEnrollees > 0 ? ($totalNonAcademicInternationallyFunded / $totalEnrollees) * 100 : 0;

        $totalNonAcademicInhouse = count($nonAcademicInhouse);
        $totalNonAcademicInhousePercentage = $totalEnrollees > 0 ? ($totalNonAcademicInhouse / $totalEnrollees) * 100 : 0;

        $totalNonAcademicLocalPrivate = count($nonAcademicLocalPrivate);
        $totalNonAcademicLocalPrivatePercentage = $totalEnrollees > 0 ? ($totalNonAcademicLocalPrivate / $totalEnrollees) * 100 : 0;

        $totalNonAcademicLocalGovernment = count($nonAcademicLocalGovernment);
        $totalNonAcademicLocalGovernmentPercentage = $totalEnrollees > 0 ? ($totalNonAcademicLocalGovernment / $totalEnrollees) * 100 : 0;

        $totalNonLocallyFunded = $totalNonAcademicLocalPrivate + $totalNonAcademicLocalGovernment;
        $totalNonLocallyFundedPercentage = $totalEnrollees > 0 ? ($totalNonLocallyFunded / $totalEnrollees) * 100 : 0;

        $totalNumberOfGrants = $totalAcademicGrants + $totalNonAcademicGrants;
        $totalNumberOfGrantsPercentage = $totalEnrollees > 0 ? ($totalNumberOfGrants / $totalEnrollees) * 100 : 0;

        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;

        $preparedBy = $_GET['prepared_by'] ?? '';
        $preparedByPosition = $_GET['prepared_by_position'] ?? '';
        $notedBy = $_GET['noted_by'] ?? '';
        $notedByPosition = $_GET['noted_by_position'] ?? '';

        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                * { margin: 0; padding: 0; }
                body { font-family: "Times New Roman", Times, serif; font-size: 10pt; margin: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; }
                th, td { border: 1px solid #000; padding: 4px; text-align: left; font-size: 9pt; }
                th { background-color: #FEF2CB; font-weight: bold; text-align: center; }
                .header { text-align: center; font-weight: bold; margin-bottom: 2px; font-size: 10pt; }
                .title { font-size: 12pt; }
                .bold { font-weight: bold; }
                .italic { font-style: italic; }
                .bg-red { background-color: #FF9393; }
                .bg-green { background-color: #C6E0B4; }
                .bg-blue { background-color: #B4C6E7; }
                .signature-section { margin-top: 30px; }
                .signature-block { display: inline-block; width: 45%; margin-right: 5%; vertical-align: top; }
            </style>
        </head>
        <body>
            <div class="header">Republic of the Philippines</div>
            <div class="header">CAGAYAN STATE UNIVERSITY</div>
            <div class="header">' . ($campus ? htmlspecialchars($campus->name) : '') . '</div>
            <div class="header">' . ($campus ? htmlspecialchars($campus->address) : '') . '</div>
            <br>
            <div class="header title">OFFICE OF STUDENT DEVELOPMENT & WELFARE</div>
            <div class="header title">Semestral Report</div>
            <div class="header title">' . htmlspecialchars($semesterStr) . '</div>
            <br>
            <table>
                <thead>
                    <tr>
                        <th>STRATEGIC FUNCTIONS</th>
                        <th>' . $semester->semester . ' Semester AY' . $semester->startYear . '-' . $semester->endYear . '</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>';

        $html .= '<tr class="bg-red bold"><td>ACADEMIC GRANTS TO STUDENTS</td><td>' . number_format($totalAcademicGrants) . '</td><td>' . number_format($totalAccademicGrantsPercentage, 2) . '%</td></tr>';
        $html .= '<tr class="italic bold"><td>INTERNATIONALLY FUNDED</td><td>' . number_format($totalAcademicInternationallyFunded) . '</td><td>' . number_format($totalAcademicInternationallyFundedPercentage, 2) . '%</td></tr>';

        $academicInternationalScholarships = array_count_values(array_column($academicInternational, 'name'));
        foreach ($academicInternationalScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="italic bold"><td>INHOUSE</td><td>' . number_format($totalAcademicInhouse) . '</td><td>' . number_format($totalAcademicInhousePercentage, 2) . '%</td></tr>';

        $academicInhouseScholarships = array_count_values(array_column($academicInhouse, 'name'));
        foreach ($academicInhouseScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="italic bold"><td>LOCALLY FUNDED</td><td>' . number_format($totalLocallyFunded) . '</td><td>' . number_format($totalLocallyFundedPercentage, 2) . '%</td></tr>';
        $html .= '<tr class="bold"><td>Government Based</td><td>' . number_format($totalAcademicLocalGovernment) . '</td><td>' . number_format($totalAcademicLocalGovernmentPercentage, 2) . '%</td></tr>';

        $academicLocalGovernmentScholarships = array_count_values(array_column($academicLocalGovernment, 'name'));
        foreach ($academicLocalGovernmentScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="bold"><td>Private Based</td><td>' . number_format($totalAcademicLocalPrivate) . '</td><td>' . number_format($totalAcademicLocalPrivatePercentage, 2) . '%</td></tr>';

        $academicLocalPrivateScholarships = array_count_values(array_column($academicLocalPrivate, 'name'));
        foreach ($academicLocalPrivateScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="bg-red bold"><td>NON-ACADEMIC GRANTS TO STUDENTS</td><td>' . number_format($totalNonAcademicGrants) . '</td><td>' . number_format($totalNonAcademicGrantsPercentage, 2) . '%</td></tr>';
        $html .= '<tr class="italic bold"><td>INTERNATIONALLY FUNDED</td><td>' . number_format($totalNonAcademicInternationallyFunded) . '</td><td>' . number_format($totalNonAcademicInternationallyFundedPercentage, 2) . '%</td></tr>';

        $nonAcademicInternationalScholarships = array_count_values(array_column($nonAcademicInternational, 'name'));
        foreach ($nonAcademicInternationalScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="italic bold"><td>INHOUSE</td><td>' . number_format($totalNonAcademicInhouse) . '</td><td>' . number_format($totalNonAcademicInhousePercentage, 2) . '%</td></tr>';

        $nonAcademicInhouseScholarships = array_count_values(array_column($nonAcademicInhouse, 'name'));
        foreach ($nonAcademicInhouseScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="italic bold"><td>LOCALLY FUNDED</td><td>' . number_format($totalNonLocallyFunded) . '</td><td>' . number_format($totalNonLocallyFundedPercentage, 2) . '%</td></tr>';
        $html .= '<tr class="italic bold"><td>Government Based</td><td>' . number_format($totalNonAcademicLocalGovernment) . '</td><td>' . number_format($totalNonAcademicLocalGovernmentPercentage, 2) . '%</td></tr>';

        $nonAcademicLocalGovernmentScholarships = array_count_values(array_column($nonAcademicLocalGovernment, 'name'));
        foreach ($nonAcademicLocalGovernmentScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="bold"><td>Private Based</td><td>' . number_format($totalNonAcademicLocalPrivate) . '</td><td>' . number_format($totalNonAcademicLocalPrivatePercentage, 2) . '%</td></tr>';

        $nonAcademicLocalPrivateScholarships = array_count_values(array_column($nonAcademicLocalPrivate, 'name'));
        foreach ($nonAcademicLocalPrivateScholarships as $name => $count) {
            $percentage = $totalEnrollees > 0 ? ($count / $totalEnrollees) * 100 : 0;
            $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($name) . '</td><td>' . number_format($count) . '</td><td>' . number_format($percentage, 2) . '%</td></tr>';
        }

        $html .= '<tr class="bg-green bold"><td>TOTAL NUMBER OF GRANTEES/SCHOLARS</td><td>' . number_format($totalNumberOfGrants) . '</td><td>' . number_format($totalNumberOfGrantsPercentage, 2) . '%</td></tr>';
        $html .= '<tr class="bg-blue bold"><td>TOTAL NUMBER OF ENROLEES</td><td>' . number_format($totalEnrollees) . '</td><td>100.00%</td></tr>';

        $html .= '</tbody></table>';

        if ($preparedBy || $notedBy) {
            $html .= '<div class="signature-section"><table style="border: none;"><tr>';
            if ($preparedBy) {
                $html .= '<td style="border: none; width: 50%;">
                    <strong>Prepared by:</strong><br><br><br>
                    <strong>' . htmlspecialchars($preparedBy) . '</strong><br>
                    ' . htmlspecialchars($preparedByPosition) . '
                </td>';
            }
            if ($notedBy) {
                $html .= '<td style="border: none; width: 50%;">
                    <strong>Noted by:</strong><br><br><br>
                    <strong>' . htmlspecialchars($notedBy) . '</strong><br>
                    ' . htmlspecialchars($notedByPosition) . '
                </td>';
            }
            $html .= '</tr></table></div>';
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
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = ($campus ? $campus->name . " " : "") . "Semestral Report - " . $semesterStr . ".pdf";
        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'Summary Report');

        $dompdf->stream($filename, array("Attachment" => true));
        exit;
    }
    public function downloadSummaryReportAsPdfHeadAdmin($id)
    {
        (new AdminAuthGuard())->check();

        $oldMemoryLimit = ini_get('memory_limit');
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $reportRepo = new \Core\Repositories\ReportRepo();
        $semester = (new \Core\Repositories\SemesterRepo())->findOneById($id);
        $semesterStr = $semester->semester . ' Semester - Academic Year ' . $semester->startYear . '-' . $semester->endYear;
        $campusRepo = new \Core\Repositories\CampusRepo();
        $campuses = $campusRepo->getIdNamesForSelect();

        $perMainCategoryCounts = [];
        $perCategoryCounts = [];
        $perScholarshipCounts = [];
        $campusEnrollees = [];

        foreach ($campuses as $campus) {
            $campusName = $campus->name;
            $campusId = $campus->id;
            $enrollees = $reportRepo->countAllEnrolleesByCampusId($campusId);
            $campusEnrollees[$campusName] = $enrollees;

            $academicInternational = $reportRepo->getAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $academicInhouse = $reportRepo->getAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $academicLocalPrivate = $reportRepo->getAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $academicLocalGovernment = $reportRepo->getAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);

            $nonAcademicInternational = $reportRepo->getNonAcademicInternationalGrantsByAcademicPeriod($id, $campusId);
            $nonAcademicInhouse = $reportRepo->getNonAcademicInhouseGrantsByAcademicPeriod($id, $campusId);
            $nonAcademicLocalPrivate = $reportRepo->getNonAcademicLocalPrivateGrantsByAcademicPeriod($id, $campusId);
            $nonAcademicLocalGovernment = $reportRepo->getNonAcademicLocalGovernmentGrantsByAcademicPeriod($id, $campusId);

            $perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campusName] = count($academicInternational) + count($academicInhouse) + count($academicLocalPrivate) + count($academicLocalGovernment);

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$campusName] = count($academicInternational);
            foreach (array_count_values(array_column($academicInternational, 'name')) as $name => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$name][$campusName] = $count;
            }

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = count($academicInhouse);
            foreach (array_count_values(array_column($academicInhouse, 'name')) as $name => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$name][$campusName] = $count;
            }

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = count($academicLocalPrivate) + count($academicLocalGovernment);

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$campusName] = count($academicLocalGovernment);
            foreach (array_count_values(array_column($academicLocalGovernment, 'name')) as $name => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$name][$campusName] = $count;
            }

            $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$campusName] = count($academicLocalPrivate);
            foreach (array_count_values(array_column($academicLocalPrivate, 'name')) as $name => $count) {
                $perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$name][$campusName] = $count;
            }

            $perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campusName] = count($nonAcademicInternational) + count($nonAcademicInhouse) + count($nonAcademicLocalPrivate) + count($nonAcademicLocalGovernment);

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$campusName] = count($nonAcademicInternational);
            foreach (array_count_values(array_column($nonAcademicInternational, 'name')) as $name => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$name][$campusName] = $count;
            }

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campusName] = count($nonAcademicInhouse);
            foreach (array_count_values(array_column($nonAcademicInhouse, 'name')) as $name => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$name][$campusName] = $count;
            }

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campusName] = count($nonAcademicLocalPrivate) + count($nonAcademicLocalGovernment);

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$campusName] = count($nonAcademicLocalGovernment);
            foreach (array_count_values(array_column($nonAcademicLocalGovernment, 'name')) as $name => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$name][$campusName] = $count;
            }

            $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$campusName] = count($nonAcademicLocalPrivate);
            foreach (array_count_values(array_column($nonAcademicLocalPrivate, 'name')) as $name => $count) {
                $perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$name][$campusName] = $count;
            }
        }

        $preparedBy = $_GET['prepared_by'] ?? '';
        $preparedByPosition = $_GET['prepared_by_position'] ?? '';
        $notedBy = $_GET['noted_by'] ?? '';
        $notedByPosition = $_GET['noted_by_position'] ?? '';

        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                * { margin: 0; padding: 0; }
                body { font-family: "Times New Roman", Times, serif; font-size: 8pt; margin: 10px; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; }
                th, td { border: 1px solid #000; padding: 3px; text-align: left; font-size: 7pt; }
                th { background-color: #FEF2CB; font-weight: bold; text-align: center; }
                .header { text-align: center; font-weight: bold; margin-bottom: 2px; font-size: 10pt; }
                .title { font-size: 11pt; }
                .bold { font-weight: bold; }
                .italic { font-style: italic; }
                .bg-red { background-color: #FF9393; }
                .bg-green { background-color: #C6E0B4; }
                .bg-blue { background-color: #B4C6E7; }
                .right-align { text-align: right; }
            </style>
        </head>
        <body>
            <div class="header">Republic of the Philippines</div>
            <div class="header">CAGAYAN STATE UNIVERSITY</div>
            <br>
            <div class="header title">OFFICE OF STUDENT DEVELOPMENT & WELFARE</div>
            <div class="header title">Summary Report</div>
            <div class="header title">' . htmlspecialchars($semesterStr) . '</div>
            <br>
            <table>
                <thead>
                    <tr>
                        <th>STRATEGIC FUNCTIONS</th>';

        foreach ($campuses as $campus) {
            $html .= '<th>' . htmlspecialchars($campus->name) . '</th>';
        }
        $html .= '<th>Total</th><th>Percentage</th></tr></thead><tbody>';

        $html .= '<tr class="bg-red bold"><td>ACADEMIC GRANTS TO STUDENTS</td>';
        foreach ($campuses as $campus) {
            $count = $perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        $html .= '<tr class="italic bold"><td>INTERNATIONALLY FUNDED</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'])) {
            foreach ($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INTERNATIONALLY FUNDED'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="italic bold"><td>INHOUSE</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'])) {
            foreach ($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['INHOUSE'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="italic bold"><td>LOCALLY FUNDED</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        $html .= '<tr class="bold"><td>Government Based</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'])) {
            foreach ($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Government Based'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="bold"><td>Private Based</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'])) {
            foreach ($perScholarshipCounts['ACADEMIC GRANTS TO STUDENTS']['Private Based'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="bg-red bold"><td>NON-ACADEMIC GRANTS TO STUDENTS</td>';
        foreach ($campuses as $campus) {
            $count = $perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        $html .= '<tr class="italic bold"><td>INTERNATIONALLY FUNDED</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'])) {
            foreach ($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INTERNATIONAL'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="italic bold"><td>INHOUSE</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'])) {
            foreach ($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['INHOUSE'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="italic bold"><td>LOCALLY FUNDED</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['LOCALLY FUNDED']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        $html .= '<tr class="italic bold"><td>Government Based</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'])) {
            foreach ($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['GOVERNMENT BASED'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $html .= '<tr class="bold"><td>Private Based</td>';
        foreach ($campuses as $campus) {
            $count = $perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($count) . '</td>';
        }
        $total = array_sum($perCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED']);
        $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';

        if (isset($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'])) {
            foreach ($perScholarshipCounts['NON-ACADEMIC GRANTS TO STUDENTS']['PRIVATE BASED'] as $scholarshipName => $scholarshipCounts) {
                $html .= '<tr><td>&nbsp;&nbsp;&nbsp;' . htmlspecialchars($scholarshipName) . '</td>';
                foreach ($campuses as $campus) {
                    $count = $scholarshipCounts[$campus->name] ?? 0;
                    $html .= '<td class="right-align">' . number_format($count) . '</td>';
                }
                $total = array_sum($scholarshipCounts);
                $percentage = array_sum($campusEnrollees) > 0 ? ($total / array_sum($campusEnrollees)) * 100 : 0;
                $html .= '<td class="right-align">' . number_format($total) . '</td><td class="right-align">' . number_format($percentage, 2) . '%</td></tr>';
            }
        }

        $overallTotal = array_sum($perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS']) + array_sum($perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS']);
        $html .= '<tr class="bg-green bold"><td>TOTAL NUMBER OF GRANTEES/SCHOLARS</td>';
        foreach ($campuses as $campus) {
            $acadCount = $perMainCategoryCounts['ACADEMIC GRANTS TO STUDENTS'][$campus->name] ?? 0;
            $nonAcadCount = $perMainCategoryCounts['NON-ACADEMIC GRANTS TO STUDENTS'][$campus->name] ?? 0;
            $html .= '<td class="right-align">' . number_format($acadCount + $nonAcadCount) . '</td>';
        }
        $overallTotalPercentage = array_sum($campusEnrollees) > 0 ? ($overallTotal / array_sum($campusEnrollees)) * 100 : 0;
        $html .= '<td class="right-align">' . number_format($overallTotal) . '</td><td class="right-align">' . number_format($overallTotalPercentage, 2) . '%</td></tr>';

        $html .= '<tr class="bg-blue bold"><td>TOTAL NUMBER OF ENROLEES</td>';
        foreach ($campuses as $campus) {
            $html .= '<td class="right-align">' . number_format($campusEnrollees[$campus->name]) . '</td>';
        }
        $totalEnrollees = array_sum($campusEnrollees);
        $html .= '<td class="right-align">' . number_format($totalEnrollees) . '</td><td class="right-align">100.00%</td></tr>';

        $html .= '</tbody></table>';

        if ($preparedBy || $notedBy) {
            $html .= '<div style="margin-top: 30px;"><table style="border: none;"><tr>';
            if ($preparedBy) {
                $html .= '<td style="border: none; width: 50%;">
                    <strong>Prepared by:</strong><br><br><br>
                    <strong>' . htmlspecialchars($preparedBy) . '</strong><br>
                    ' . htmlspecialchars($preparedByPosition) . '
                </td>';
            }
            if ($notedBy) {
                $html .= '<td style="border: none; width: 50%;">
                    <strong>Noted by:</strong><br><br><br>
                    <strong>' . htmlspecialchars($notedBy) . '</strong><br>
                    ' . htmlspecialchars($notedByPosition) . '
                </td>';
            }
            $html .= '</tr></table></div>';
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
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = "Consolidated_" . $semester->semester . 'Sem_AY' . $semester->startYear . '-' . $semester->endYear . ".pdf";
        $activityLogService = new ActivityLogService();
        $activityLogService->logFileDownload($filename, 'Summary Report');

        $dompdf->stream($filename, array("Attachment" => true));
        exit;
    }
}
