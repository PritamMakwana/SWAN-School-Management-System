<?php

namespace Modules\Tutor\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Tutor\Entities\TutorDivisionCharges;

class TutorDivisionChargesController extends Controller
{
    /**
     * Store or update division charges for a tutor.
     *
     * @method POST
     * @url /api/tutor/division-charges-add
     *
     * @param Request $request - The incoming request containing division_id, half_hour_charge, and full_hour_charge.
     * @return JsonResponse - Returns a success message with the stored/updated charge details.
     *
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'division_id' => 'required|exists:divisions,id',
                'half_hour_charge' => 'nullable|numeric',
                'full_hour_charge' => 'nullable|numeric',
            ]);

            $tutorId = Auth::id();

            $charge = TutorDivisionCharges::where('tutor_id', $tutorId)
                ->where('division_id', $validated['division_id'])
                ->first();

            $data = [];
            if (!$charge) {
                $charge = TutorDivisionCharges::create([
                    'tutor_id' => $tutorId,
                    'division_id' => $validated['division_id'],
                    'half_hour_charge' => $validated['half_hour_charge'],
                    'full_hour_charge' => $validated['full_hour_charge'],
                ]);

                $data = [
                    'message' => 'Charges inserted successfully',
                    'data' => $charge,
                ];
            } else {

                $charge->update([
                    'half_hour_charge' => $validated['half_hour_charge'],
                    'full_hour_charge' => $validated['full_hour_charge'],
                ]);

                $data = [
                    'message' => 'Charges updated successfully',
                    'data' => $charge,
                ];
            }

            $all = TutorDivisionCharges::where('tutor_id', $tutorId)->get();

            $return = ['data' => ['data' => $data, 'all' => $all, 'status' => 'success'], 'type' => 'success'];

            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

    /**
     * Display all division charges with tutor and division details.
     *
     * @method GET
     * @url /api/tutor/division-charges-show
     */
    public function show()
    {
        try {
            $charges = TutorDivisionCharges::where('tutor_id', Auth::id())->with(['tutor.user', 'division'])->get();
            $return = ['data' => ['data' => $charges, 'status' => 'success'], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }

}
