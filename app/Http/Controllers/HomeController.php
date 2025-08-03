<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Modules\Certificate\Entities\Certificate;
use Modules\Group\Entities\GroupModel;
use Modules\Unit\Entities\UnitModel;
use Modules\Board\Entities\Board;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        try {
            return view('home');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to sort the Dashboard results
     * @param Request
     * @method POST /dashboard/
     * @return Renderable
     */

    public function dashboardSorting(Request $request)
    {
        try {
            $groups = getSortingGroups();
            $units = getSortingUnits($request->group_id);
            $years = getSortingYears();
            $certificate = getCertificates('ALL', true);
            $certificate->when(isset($request->year) && $request->year != 'all', function ($query) use ($request) {
                $query->where('certificate_year', $request->year);
            })
                ->when(isset($request->group_id) && $request->group_id != 'all', function ($query) use ($request) {
                    $units = UnitModel::where('group_id', $request->group_id)->get();
                    $allUnits = [];
                    foreach ($units as $item) {
                        $allUnits[] = $item['id'];
                    }
                    $query->whereIn('unit_id', $allUnits);
                })
                ->when(isset($request->unit_id) && $request->unit_id != 'all', function ($query) use ($request) {
                    $query->where('unit_id', $request->unit_id);
                });
            $certificates = $certificate->get();
            $stats = $this->generateStats($certificates);
            session()->flashInput($request->input());
            return view('home', compact('stats', 'groups', 'units', 'years'));
        } catch (Exception $e) {
            return $e->getMessage();
            return redirect()->back()->with($e->getMessage());
        }
    }

    /**
     * This function is used to fetch the Groups from the Database
     * Groups are sorted according to the permissions/roles
     */

    public function getGroupsList()
    {
        try {
            $user = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
            $role = $user['role']['name'];
            switch ($role) {
                case 'Admin':
                    return [
                        'groups' => GroupModel::all(),
                        'units' => [],
                    ];
                    break;
                case 'Directorate':
                    return [
                        'groups' => GroupModel::all(),
                        'units' => [],
                    ];
                    break;
                case 'Training':
                    return [
                        'groups' => GroupModel::all(),
                        'units' => [],
                    ];
                    break;
                case 'Group':
                    $group = GroupModel::where('user_id', auth()->user()->id)->firstOrFail();
                    return [
                        'groups' => [],
                        'units' => UnitModel::where('group_id', $group['id'])->get(),
                    ];
                    break;
                case 'Unit':
                    return [
                        'groups' => [],
                        'units' => [],
                    ];
                    break;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * This function is used to get the Certificates for the Dashboard
     * It returns the Certificates according to the Roles
     */

    public function getCertificatesList()
    {
        try {
            $user = User::with('role')->where('id', auth()->user()->id)->firstOrFail();
            $rolePriority = $user['role']['priority'];
            switch ($rolePriority) {
                case '0':
                    return Certificate::where('certificate_year', date('Y'))->get();
                    break;
                case '1':
                    return Certificate::where('certificate_year', date('Y'))->get();
                    break;
                case '2':
                    return Certificate::where('certificate_year', date('Y'))->get();
                    break;
                case '3':
                    $group = GroupModel::where('user_id', auth()->user()->id)->firstOrFail();
                    $units = UnitModel::where('group_id', $group['id'])->get();
                    $allUnits = [];
                    foreach ($units as $item) {
                        $allUnits[] = $item['id'];
                    }
                    return Certificate::whereIn('unit_id', $allUnits)->where('certificate_year', date('Y'))->get();
                    break;
                case '4':
                    $units = UnitModel::where('user_id', auth()->user()->id)->firstOrFail();
                    return Certificate::where('unit_id', $units['id'])->where('certificate_year', date('Y'))->get();
                    break;
                case '5':
                    $board = Board::where('user_id', auth()->user()->id)->first();
                    $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
                    return Certificate::whereIn('unit_id', $units)->where('certificate_year', date('Y'))->get();
                    break;
                case '6':
                    $board = Board::where('user_id', auth()->user()->id)->first();
                    $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
                    return Certificate::whereIn('unit_id', $units)->where('certificate_type', 'A')->where('certificate_year', date('Y'))->get();
                    break;
                case '7':
                    $board = Board::where('user_id', auth()->user()->id)->first();
                    $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
                    return Certificate::whereIn('unit_id', $units)->where('certificate_type', 'B')->where('certificate_year', date('Y'))->get();
                    break;
                case '8':
                    $board = Board::where('user_id', auth()->user()->id)->first();
                    $units = UnitModel::whereIn('group_id', $board->groups()->allRelatedIds()->toArray())->pluck('id');
                    return Certificate::whereIn('unit_id', $units)->where('certificate_type', 'C')->where('certificate_year', date('Y'))->get();
                    break;
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function generateStats($certificate)
    {
        try {
            $stats = [];
            $count = $this->countCertificatesByTypes($certificate);
            $stats['certificates_a'] = $count['A'];
            $stats['certificates_b'] = $count['B'];
            $stats['certificates_c'] = $count['C'];
            $stats['total_certificates'] = $count['total'];
            $countGenerated = $this->countCertificatesByGenerated($certificate);
            $stats['certificates_a_generated'] = $countGenerated['A'];
            $stats['certificates_b_generated'] = $countGenerated['B'];
            $stats['certificates_c_generated'] = $countGenerated['C'];
            $stats['total_certificates_generated'] = $countGenerated['total'];
            $stats['certificate_a_stats'] = $this->generateCertificateStats($certificate, 'A');
            $stats['certificate_b_stats'] = $this->generateCertificateStats($certificate, 'B');
            $stats['certificate_c_stats'] = $this->generateCertificateStats($certificate, 'C');
            $stats['certificate_a_stage_stats'] = $this->generateCertificateStatsByStage($certificate, 'A');
            $stats['certificate_b_stage_stats'] = $this->generateCertificateStatsByStage($certificate, 'B');
            $stats['certificate_c_stage_stats'] = $this->generateCertificateStatsByStage($certificate, 'C');
            return $stats;
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * This function is used to count certificates by the Types
     * @param Certificate array
     * @return JSON
     */

    public function countCertificatesByTypes($arr)
    {
        $a = $b = $c = $t = 0;
        $t = ($arr != null) ? count($arr) : 0;
        if ($arr != null) {
            foreach ($arr as $item) {
                if ($item['certificate_type'] == 'A') {
                    $a++;
                } elseif ($item['certificate_type'] == 'B') {
                    $b++;
                } elseif ($item['certificate_type'] == 'C') {
                    $c++;
                }
            }
        }
        return [
            'A' => $a,
            'B' => $b,
            'C' => $c,
            'total' => $t,
        ];
    }

    /**
     * This function is used to count the certificates according to their type and generated
     * @param Certificate Array
     * @return JSON
     */

    public function countCertificatesByGenerated($arr)
    {
        try {
            $a = $b = $c = 0;
            if ($arr != null) {
                foreach ($arr as $item) {
                    if ($item['certificate_stage'] == 'certificate_printed' && $item['certificate_type'] == 'A') {
                        $a++;
                    } elseif ($item['certificate_stage'] == 'certificate_printed' && $item['certificate_type'] == 'B') {
                        $b++;
                    } elseif ($item['certificate_stage'] == 'certificate_printed' && $item['certificate_type'] == 'C') {
                        $c++;
                    }
                }
            }
            return [
                'A' => $a,
                'B' => $b,
                'C' => $c,
                'total' => $a + $b + $c,
            ];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to generate the certificate stats
     * @param Certificate Array, Type e.g A,B,C
     * @return JSON
     */

    public function generateCertificateStats($arr, $type)
    {
        $fail = $aGrade = $bGrade = $cGrade = $absent = $total = $present = 0;
        if ($arr != null) {
            foreach ($arr as $item) {
                if ($item['certificate_type'] == $type) {
                    $item['grade'] = trim($item['grade']);
                    $item['exam_attendance'] =  str_replace(' ', '', strtoupper($item['exam_attendance']));
                    $total++;
                    if ($item['exam_attendance'] == 'PRESENT' || $item['exam_attendance'] == 'Present') {
                        $present++;
                    }
                    if ($item['grade'] == 'AYE') {
                        $aGrade++;
                        $temp[] = $item['id'];
                    } elseif ($item['grade'] == 'BEE') {
                        $bGrade++;
                    } elseif ($item['grade'] == 'CEE') {
                        $cGrade++;
                    } elseif ($item['grade'] == 'FAIL' && $item['exam_attendance'] == 'PRESENT') {
                        $fail++;
                    } elseif ($item['exam_attendance'] == 'ABSENT') {
                        $absent++;
                    }
                }
            }
        }
        return [
            'F' => $this->getPercentValue($fail, $total),
            'A' => $this->getPercentValue($aGrade, $total),
            'B' => $this->getPercentValue($bGrade, $total),
            'C' => $this->getPercentValue($cGrade, $total),
            'absent' => $this->getPercentValue($absent, $total),
            'present' => $this->getPercentValue($present, $total),
        ];
    }

    public function getPercentValue($value, $total)
    {
        if ($total != 0) {
            return $value;
        } else {
            return 0;
        }
    }

    /**
     * This function is used to generate the certificate stats according to their stage
     */

    public function generateCertificateStatsByStage($arr, $type)
    {
        $unit = $group = $training = $atUnitDummy = $atGroupDummy = $atTrainingDummy = $directorate = $created = $printed = $total = 0;
        if ($arr != null) {
            foreach ($arr as $item) {
                if ($item['certificate_type'] == $type) {
                    $total++;
                    if ($item['certificate_stage'] == 'certificate_created') {
                        $unit++;
                    } elseif ($item['certificate_stage'] == 'certificate_unit_approved') {
                        $group++;
                    } elseif ($item['certificate_stage'] == 'training_approval_pending') {
                        $training++;
                    } elseif ($item['certificate_stage'] == 'certificate_unit_dummy_approve_pending') {
                        $atUnitDummy++;
                    } elseif ($item['certificate_stage'] == 'certificate_group_dummy_approve_pending') {
                        $atGroupDummy++;
                    } elseif ($item['certificate_stage'] == 'training_final_approval_pending') {
                        $atTrainingDummy++;
                    } elseif ($item['certificate_stage'] == 'director_approval_pending') {
                        $directorate++;
                    } elseif ($item['certificate_stage'] == 'certificate_approved') {
                        $created++;
                    } elseif ($item['certificate_stage'] == 'certificate_printed') {
                        $printed++;
                    }
                }
            }
        }
        return [
            'at_unit' => $this->getPercentValue($unit, $total),
            'at_group' => $this->getPercentValue($group, $total),
            'at_training' => $this->getPercentValue($training, $total),
            'at_unit_dummy_approval' => $this->getPercentValue($atUnitDummy, $total),
            'at_group_dummy_approval' => $this->getPercentValue($atGroupDummy, $total),
            'at_training_dummy_approval' => $this->getPercentValue($atTrainingDummy, $total),
            'directorate_approval' => $this->getPercentValue($directorate, $total),
            'certificate_created' => $this->getPercentValue($created, $total),
            'certificate_printed' => $this->getPercentValue($printed, $total),
        ];
    }
}
