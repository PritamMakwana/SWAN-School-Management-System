<?php

namespace Modules\Page\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Page\Entities\Page;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    /**
     * Display a listing of the pages.
     *
     * @return \Illuminate\View\View
     * @url /admin/pages
     * @method GET
     */
    public function index()
    {
        $pages = Page::all();
        return view('page::index', compact('pages'));
    }

    /**
     * Show the form for creating a new page.
     *
     * @return \Illuminate\View\View
     * @url /admin/pages/create
     * @method GET
     */
    public function create()
    {
        $page = null;
        return view('page::create_edit', compact('page'));
    }

    /**
     * Store a newly created page in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @url /admin/pages
     * @method POST
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Page::create($request->all());
        return redirect()->route('pages.index')->with('success', 'Page created successfully.');
    }
    /**
     * Show the form for editing the specified page.
     *
     * @param Page $page
     * @return \Illuminate\View\View
     * @url /admin/pages/{page}/edit
     * @method GET
     */

    public function edit(Page $page)
    {
        return view('page::create_edit', compact('page'));
    }

    /**
     * Update the specified page in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Page $page
     * @return \Illuminate\Http\RedirectResponse
     * @url /admin/pages/{page}
     * @method PUT
     */
    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $page->update($request->all());
        return redirect()->route('pages.index')->with('success', 'Page updated successfully.');
    }

    /**
     * Remove the specified page from storage.
     *
     * @param Page $page
     * @return \Illuminate\Http\RedirectResponse
     * @url /admin/pages/{page}
     * @method DELETE
     */
    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted successfully.');
    }

}
