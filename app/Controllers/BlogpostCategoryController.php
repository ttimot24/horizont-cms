<?php

namespace App\Controllers;

use App\Controllers\Trait\UploadsImage;
use App\Model\BlogpostCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

class BlogpostCategoryController extends Controller
{
    use UploadsImage;

    protected $itemPerPage = 25;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {

        $all_categories = BlogpostCategory::paginateSortAndFilter();

        if ($request->wantsJson()) {
            foreach ($request->input('with', []) as $relation) {
                $all_categories->load(BlogpostCategory::loadable($relation));
            }

            return response()->json($all_categories);
        }

        return view('blogposts.category.index', [
            'all_category' => $all_categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        $blogpost_category = new BlogpostCategory($request->all());
        $blogpost_category->author()->associate($request->user());

        $this->uploadImage($blogpost_category);

        if ($blogpost_category->save()) {
            return redirect()->back()->withMessage(['success' => trans('message.successfully_created_blogpost_category')]);
        } else {
            return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show(Request $request, BlogpostCategory $blogpostcategory)
    {

        if ($request->wantsJson()) {
            foreach ($request->input('with', []) as $relation) {
                $blogpostcategory->load(BlogpostCategory::loadable($relation));
            }

            return response()->json($blogpostcategory);
        }

        return view('blogposts.category.view', ['category' => $blogpostcategory]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit(BlogpostCategory $blogpostcategory)
    {

        return view('blogposts.category.edit', [
            'category' => $blogpostcategory,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, BlogpostCategory $blogpostcategory)
    {

        $blogpostcategory->name = $request->input('name');

        $this->uploadImage($blogpostcategory);

        if ($blogpostcategory->save()) {
            return redirect()->back()->withMessage(['success' => trans('message.successfully_updated_blogpost_category')]);
        } else {
            return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
        }
    }

    /**
     * Remove the specified resource from database.
     *
     * @param  BlogpostCategory  $id
     * @return Response
     */
    public function destroy(BlogpostCategory $blogpostcategory)
    {

        if ($blogpostcategory->delete()) {
            return redirect()->back()->withMessage(['success' => trans('message.successfully_deleted_blogpost_category')]);
        }

        return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
    }
}
