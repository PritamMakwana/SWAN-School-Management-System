<?php

namespace Modules\Profile\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Models\User;
use Exception;
use File;


class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        try {
            $user = User::where('id', auth()->user()->id)->firstOrFail();
            return view('profile::index', compact('user'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('profile::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('profile::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('profile::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'profile_image' => 'sometimes|mimes:jpg,jpeg,png,gif',
            ]);
            $user = User::where('id', auth()->user()->id);

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone,
            ]);
            if ($request->hasFile('profile_image')) {
                $image = User::select('profile_pic')->where('id', auth()->user()->id)->first();
                if (isset($image['profile_pic']) && filter_var($image['profile_pic'], FILTER_VALIDATE_URL)) {
                    $oldImage = parse_url($image['profile_pic'], PHP_URL_PATH);
                    $oldImagePath = public_path($oldImage);
                    File::delete($oldImagePath);
                }
                $imageName = time() . bin2hex(random_bytes(5)) . '.' . $request->profile_image->extension();
                $request->profile_image->move(public_path('profile/image'), $imageName);
                $imagePath = url('profile/image' . '/' . $imageName);
                $user->update([
                    'profile_pic' => $imagePath,
                ]);
            }
            return redirect()->back()->with('success', 'Profile Updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
