<?php

namespace Modules\Home\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Home\Entities\Feature;

class FeaturesController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param Request $request
     * @return Renderable
     * @method GET /features
     */
    public function index(Request $request)
    {
        try {
            $features = Feature::all();
            return view('home::features.index', compact('features'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     * @method POST /features/store
     */
    public function store(Request $request): RedirectResponse
    {
        try {

            $request->validate([
                'title' => 'required',
                'image' => 'required|mimes:jpeg,png,jpg|max:2048',
            ]);

            $imagePath = saveImage($request->image, 'features/images');

            $data = [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $imagePath,
            ];

            Feature::create($data);

            return redirect()->route('features.index')->with('success', 'Features created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @param Request $request
     * @return JSON
     * @method GET /features/edit/{id}
     */
    public function edit($id)
    {
        try {
            $feature = Feature::find($id);
            return $feature;
        } catch (Exception $e) {
            return redirect()->route('features.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     * @param int $id
     * @param Request $request
     * @return Renderable
     * @method PUT /features/update/{id}
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {

            $request->validate([

                'title' => 'required',
            ]);

            $feature = Feature::findOrFail($id);

            if ($request->hasFile('image')) {
                $request->validate([
                    'image' => 'required|mimes:jpeg,png,jpg|max:2048',
                ]);

                deleteImage($feature->image);

                $imagePath = saveImage($request->image, 'features/images');

                $data = [
                    'title' => $request->title,
                    'description' => $request->description,
                    'image' => $imagePath,
                ];
            } else {
                $data = [
                    'title' => $request->title,
                    'description' => $request->description,

                ];
            }
            $feature->update($data);

            return redirect()->route('features.index')->with('success', 'Features updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     * @method DELETE /features/delete/{id}
     */
    public function destroy($id)
    {
        try {
            $feature = Feature::findOrFail($id);
            deleteImage($feature->image);
            $feature->delete();

            return response()->json(['success' => 'Feature deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
