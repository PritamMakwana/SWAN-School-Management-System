<?php

namespace Modules\School\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\School\Entities\School;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Exception;

class SchoolController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param Request $request
     * @return Renderable
     * @method GET admin/school/
     */
    public function index()
    {
        try {
            $schools = School::all();
            return view('school::school.index', compact('schools'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     * @method POST admin/school/store
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'country' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:10',
            ]);

            $imagePath = "";
            if ($request->hasFile('image')) {
                $imagePath = saveImage($request->image, 'SchoolImages');
            }

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $imagePath,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'pincode' => $request->pincode,
            ];

            School::create($data);

            return redirect()->route('school.index')->with('success', 'School created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @param Request $request
     * @return JSON
     * @method GET /school/edit/{id}
     */
    public function edit($id)
    {
        try {
            $school = School::findOrFail($id);
            return $school;
        } catch (Exception $e) {
            return redirect()->route('school.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param Request $request
     * @return Renderable
     * @method PUT/school/update/{id}
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
                'country' => 'nullable|string|max:255',
                'state' => 'nullable|string|max:255',
                'city' => 'nullable|string|max:255',
                'pincode' => 'nullable|string|max:10',
            ]);

            $school = School::findOrFail($id);

            $imagePath = $school->image;
            if ($request->hasFile('image')) {
                if ($school->image) {
                    deleteImage($school->image);
                }
                $imagePath = saveImage($request->image, 'SchoolImages');
            }

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $imagePath,
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'pincode' => $request->pincode,
            ];

            $school->update($data);

            return redirect()->route('school.index')->with('success', 'School updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     * @method DELETE /video/destroy/{id}
     */
    public function destroy($id)
    {
        try {
            $school = School::findOrFail($id);
            if ($school->image) {
                deleteImage($school->image);
            }
            $school->delete();
            return response()->json(['success' => 'School deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
