<?php

namespace Modules\Home\Http\Controllers;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Home\Entities\HomeSlider;

class HomeSlidersController extends Controller
{
    /**
     * Display a listing of the resource.
     * @param Request $request
     * @return Renderable
     * @method GET /home-sliders
     */
    public function index(Request $request)
    {
        try {
            $homeSliders = HomeSlider::all();
            return view('home::homeSliders.index', compact('homeSliders'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }



    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     * @method POST /home-sliders/store
     */
    public function store(Request $request): RedirectResponse
    {
        try {

            $request->validate([
                'title' => 'required',
                'image' => 'required|mimes:jpeg,png,jpg|max:2048',
            ]);

            $imagePath = saveImage($request->image, 'home_sliders/images');

            $data = [
                'title' => $request->title,
                'image' => $imagePath,
            ];

            HomeSlider::create($data);

            return redirect()->route('home.sliders.index')->with('success', 'Home slider created successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     *  @param String $id
     * @return Renderable
     * @method GET /home-sliders/edit
     */
    public function edit($id)
    {
        try {
            $homeSlider = HomeSlider::find($id);
            return $homeSlider;
        } catch (Exception $e) {
            return redirect()->route('home.sliders.index')->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     *  @param String $id
     *  @param Request $request
     * @return Renderable
     * @method PUT /home-sliders/update
     */
    public function update(Request $request, $id): RedirectResponse
    {
        try {

            $request->validate([

                'title' => 'required',
            ]);

            $slider = HomeSlider::findOrFail($id);

            if ($request->hasFile('image')) {
                $request->validate([
                    'image' => 'required|mimes:jpeg,png,jpg|max:2048',
                ]);

                deleteImage($slider->image);

                $imagePath = saveImage($request->image, 'home_sliders/images');

                $data = [
                    'title' => $request->title,
                    'image' => $imagePath,
                ];
            } else {
                $data = [
                    'title' => $request->title,
                ];
            }
            $slider->update($data);

            return redirect()->route('home.sliders.index')->with('success', 'Home slider updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     * @method DELETE /home-sliders/delete/{id}
     */
    public function destroy($id)
    {
        try {
            $slider = HomeSlider::findOrFail($id);
            deleteImage($slider->image);
            $slider->delete();

            return response()->json(['success' => 'Home Slider deleted successfully.']);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
