<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Modules\Certificate\Entities\Certificate;
use Modules\Certificate\Entities\SerialNumber;
use Modules\Unit\Entities\UnitModel;
use Modules\Certificate\Http\Controllers\Stage\CertificateBStageController;
use DateTime;
use Modules\Certificate\Entities\CertificatePdf;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function fixSerial()
    {
        try {
            $serials = SerialNumber::with('certificate')->where('id', '>=', 27877)->get();
            $ending = 17846;
            foreach ($serials as $serial) {
                $number = substr($serial['certificate_number'], 0, -5);
                $newNumber = $number . $ending;
                $serial['certificate_number'] = $newNumber;
                $serial->update([
                    'certificate_number' => $newNumber
                ]);
                $serial->certificate->update([
                    'certificate_number' => $newNumber
                ]);
                $ending++;
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    public function fixYear()
    {
        try {
            $serials = SerialNumber::with('certificate')->where('id', '>=', 28216)->get();
            foreach ($serials as $serial) {
                if (strpos($serial['certificate_number'], '/00/')) {
                    $newNumber = str_replace('/00/', '/22/', $serial['certificate_number']);
                    $serial->update([
                        'certificate_number' => $newNumber
                    ]);
                    $serial->certificate->update([
                        'certificate_number' => $newNumber
                    ]);
                }
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Copy Certificate Year From exam_held_at and held_year accordingly
     */

    public function copyCertificateYear()
    {
        try {
            $certifictes = Certificate::all();
            foreach ($certifictes as $certificte) {
                if ($certificte['certificate_type'] == 'C') {
                    if (strtotime($certificte['held_year'])) {
                        $certificte->update([
                            'certificate_year' => date('Y', strtotime($certificte['held_year']))
                        ]);
                    }
                } else {
                    if (strtotime($certificte['exam_held_at'])) {
                        $certificte->update([
                            'certificate_year' => date('Y', strtotime($certificte['exam_held_at']))
                        ]);
                    }
                }
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Make Wing Uppercase
     */

    public function makeWingUppercase()
    {
        try {
            $certifictes = Certificate::select('id', 'wing')->get();
            foreach ($certifictes as $certificte) {
                set_time_limit(0);
                if ($certificte['wing'] == 'Airforce' || $certificte['wing'] == 'AIRFORCE') {
                    $wing = 'AIR';
                } else {
                    $wing = strtoupper($certificte['wing']);
                }
                $certificte->update([
                    'wing' => $wing
                ]);
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Remove Space from REGTL
     */

    public function removeRgtlSpaces()
    {
        try {
            $certifictes = Certificate::where([
                'unit_id' => 59
            ])->get();
            foreach ($certifictes as $certificte) {
                $certificte->update([
                    'regtl_number' => str_replace(' ', '', $certificte['regtl_number']),
                    'certificate_year' => '2023',
                ]);
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Remove 2023 Certificate Number
     */

    public function remove2023CertificateNumber()
    {
        try {
            $certifictes = Certificate::where([
                'certificate_type' => 'B',
                'certificate_stage' => 'certificate_approved',
                'certificate_year' => '2023',
            ])->get();
            foreach ($certifictes as $certificte) {
                $serial = SerialNumber::where('certificate_id', $certificte['id'])->first();
                $serial->delete();
                $certificte->update([
                    'certificate_stage' => 'certificate_created',
                    'certificate_number' => null,
                ]);
            }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Remove 2023 Certificate Number
     */

    public function fixCertificateBCertificateNumber()
    {
        try {
            $certifictes = Certificate::where([
                'certificate_type' => 'B',
                'certificate_year' => '2023',
            ])->whereIn('certificate_stage', ['training_approval_pending', 'certificate_approved', 'certificate_printed'])->get();
            foreach ($certifictes as $certificate) {
                (new CertificateBStageController())->generateCertificateNumber($certificate, true);
            }

            // $certifictes = Certificate::where([
            //     'unit_id' => 59,
            //     'certificate_year' => '2023',
            //     'certificate_type' => 'A',
            // ])->get();
            // foreach ($certifictes as $certificte) {
            //     $newDate = date('d-m', strtotime($certificte['exam_held_at'])) . "-" . date('Y');
            //     $certificte->update([
            //         'exam_held_at' => $newDate
            //     ]);
            // }
        } catch (Exception $e) {
            dd($e->getMessage());
        }
    }

    /**
     * Clean all certificate numbers
     */

    public function cleanCertificateNumbers()
    {
        try {
            $certificates = Certificate::where([
                'certificate_year' => '2023',
                'certificate_type' => 'B'
            ])->whereNotNull('certificate_number')->get();
            //dd($certificates);
            foreach ($certificates as $certificate) {
                $certificate->update([
                    'certificate_number' => null
                ]);
                $serial = SerialNumber::where('certificate_id', $certificate['id'])->first();
                $serial->delete();
                $pdf = CertificatePdf::where('certificate_id', $certificate['id'])->first();
                @unlink($pdf['pdf_location']);
                $pdf->delete();
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
