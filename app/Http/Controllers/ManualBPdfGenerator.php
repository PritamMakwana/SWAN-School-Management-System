<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Certificate\Entities\Certificate;
use Modules\Certificate\Entities\SerialNumber;
use Modules\Certificate\Traits\CertificateBPDF;
use Modules\Unit\Entities\UnitModel;
use PDF;
use QrCode;
use Illuminate\Support\Facades\Log;

class ManualBPdfGenerator extends Controller
{
    use CertificateBPDF;

    public function index()
    {
        $groups = getSortingGroups();
        $units = getSortingUnits();
        return view('manualBPdfGenerator', compact('groups', 'units'));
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
                    File::ensureDirectoryExists(public_path('manualpdf/b'));
                    $response = $this->downloadCertificateB(certificate: $certificate, savePath: 'manualpdf/b', manual: true);
                    SerialNumber::where('certificate_id', $id)->update([
                        'certificate_generated' => '1',
                    ]);
                }
            }
        }
    }

    /**
     * This function is used to get Approved Certificates
     */

    public function getApprovedCertificates($request)
    {
        $certificateIds = Certificate::where([
            'certificate_stage' => 'certificate_approved',
            'certificate_type' => $request->certificate_type,
            'unit_id' => $request->unit_id,
        ]);

        // if (isset($request->group_id) && $request->group_id != 'all') {
        //     $units = UnitModel::where('group_id', $request->group_id)->pluck('id');
        //     $certificateIds->whereIn('unit_id', $units);
        // } elseif (isset($request->unit_id) && $request->unit_id != 'all') {
        //     $certificateIds->where([
        //         'unit_id' => $request->unit_id,
        //         'certificate_stage' => 'certificate_approved',
        //     ]);
        // }

        return $certificateIds->pluck('id');
    }
}
