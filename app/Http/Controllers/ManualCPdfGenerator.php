<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Certificate\Entities\Certificate;
use Modules\Certificate\Entities\SerialNumber;
use Modules\Certificate\Traits\CertificateCPDF;
use Modules\Unit\Entities\UnitModel;
use PDF;
use QrCode;
use Illuminate\Support\Facades\Log;

class ManualCPdfGenerator extends Controller
{
    use CertificateCPDF;

    public function index()
    {
        $groups = getSortingGroups();
        $units = getSortingUnits();
        return view('manualPdfGenerator', compact('groups', 'units'));
    }

    public function getApprovedCount(Request $request)
    {
        try {
            $certificatesCount = Certificate::where([
                'certificate_stage' => 'certificate_approved',
                'certificate_type' => $request->certificate_type,
            ])
                ->when(isset($request->group_id) && $request->group_id != 'all', function ($query) use ($request) {
                    $units = UnitModel::where('group_id', $request->group_id)->pluck('id');
                    $query->whereIn('unit_id', $units);
                })
                ->when(isset($request->unit_id) && $request->unit_id != 'all', function ($query) use ($request) {
                    $query->where('unit_id', $request->unit_id);
                });
            $data = [
                'count' => $certificatesCount->count(),
            ];
            return response()->json($data);
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function generateManualPdf(Request $request)
    {
        $certificateIds = $this->getApprovedCertificates($request);
        if (count($certificateIds) > 0) {
            foreach ($certificateIds as $id) {
                ini_set('max_execution_time', 180);
                $ifGenerated = SerialNumber::where('certificate_id', $id)->firstOrFail();
                if ($ifGenerated['certificate_generated'] != '1') {
                    $certificate = Certificate::findOrFail($id);
                    File::ensureDirectoryExists(public_path('manualpdf/c'));
                    $this->downloadCertificateC($certificate, true, 'manualpdf/c');
                    SerialNumber::where('certificate_id', $id)->update([
                        'certificate_generated' => '1',
                    ]);
                }
            }
        }
    }

    /**
     * This function is used to generate the Manual PDF ans save it to the disk
     * @param Certificate_Type
     * @return Boolean
     */

    public function generateManualPDFByType($type, $certificate)
    {
        switch ($type) {
            case "A":
                File::ensureDirectoryExists(public_path('manualpdf/a'));
                $this->downloadCertificateA(certificate: $certificate, savePath: 'manualpdf/a', manual: true);
                break;
            case "B":
                File::ensureDirectoryExists(public_path('manualpdf/b'));
                $this->downloadCertificateC($certificate, true, 'manualpdf/b');
                break;
            case "C":
                break;
        }
    }

    /**
     * This function is used to get Approved Certificates
     */

    public function getApprovedCertificates($request)
    {
        if (isset($request->unit_id)) {
            $certificateIds = Certificate::where([
                'unit_id' => $request->unit_id,
                'certificate_stage' => 'certificate_approved',
                'certificate_type' => $request->certificate_type,
            ])->pluck('id');
        } else {
            $units = UnitModel::where('group_id', $request->group_id)->pluck('id');
            $certificateIds = Certificate::whereIn(
                'unit_id',
                $units
            )->where(['certificate_stage' => 'certificate_approved', 'certificate_type' => $request->certificate_type,])->pluck('id');
        }
        return $certificateIds;
    }
}
