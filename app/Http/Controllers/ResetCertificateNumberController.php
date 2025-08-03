<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Certificate\Entities\Certificate;
use Modules\Unit\Entities\UnitModel;
use Modules\Certificate\Entities\SerialNumber;
use Exception;

class ResetCertificateNumberController extends Controller
{
    public function index()
    {
        return view('reset-certificate-number.index');
    }

    public function regenrateCertificateNumber(Request $request)
    {
        try {
            if ($request->certificate_type == 'A') {
            } else if ($request->certificate_type == 'B') {
                $certificates = Certificate::where('certificate_stage', 'training_approval_pending')->where('certificate_type', 'B')->where('grade', '<>', 'FAIL')->where('grade', '<>', 'NA')->where('certificate_year', '=', '2024')->get();

                SerialNumber::whereIn('certificate_id', $certificates->pluck('id')->toArray())->delete();
                Certificate::whereIn('id', $certificates->pluck('id')->toArray())->update(['certificate_number' => NULL]);
                foreach ($certificates as $certificate) {
                    ini_set('max_execution_time', 180);
                    $unit = UnitModel::with('group')->where('id', $certificate['unit_id'])->first();
                    $serial = $this->getUniqueSerial($certificate);
                    preg_match('/[1-9]/', $unit['group']['group_code'], $groupCode);
                    $number = $groupCode[0] . str_pad($serial, 4, '0', STR_PAD_LEFT);
                    $wingName = ($certificate['wing'] == 'Airforce') ? 'AIR' : trim(strtoupper($certificate['wing']));
                    $certNumber = "B&J/B CERT/" . $wingName . '/' . trim($this->getCertificateBGenderFromRegtl($certificate['regtl_number'])) . '/' . substr($certificate['certificate_year'], -2) . '/' . $number;
                    Certificate::where('id', $certificate['id'])->update([
                        'certificate_number' => $certNumber,
                    ]);
                    SerialNumber::updateOrCreate(['certificate_id' => $certificate['id']], [
                        'certificate_id' => $certificate['id'],
                        'type' => 'B',
                        'certificate_number' => $certNumber,
                    ]);
                }
                return [
                    'status' => 'success',
                ];
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to get the unique serial
     */

    public function getUniqueSerial($certificate)
    {
        try {
            $temp = 0;
            $latest = 0;
            $year = substr($certificate['certificate_year'], -2);
            $certificates = SerialNumber::where('type', 'B')
                ->where('certificate_number', 'like', '%' . '/' . $year . '/' . '%')
                ->get();
            foreach ($certificates as $certificate) {
                $number = basename($certificate['certificate_number']);
                $temp = substr($number, -4);
                if ($temp > $latest) {
                    $latest = $temp;
                }
            }
            return $latest + 1;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to get the gender e.g SD/SW from the given regtl_number
     * @param regtl_number
     * @return String
     */
    public function getCertificateBGenderFromRegtl($regtlNumber)
    {
        if (strpos($regtlNumber, 'SD')) {
            return 'SD';
        } elseif (strpos($regtlNumber, 'SW')) {
            return 'SW';
        } else {
            return 'NA';
        }
    }
}
