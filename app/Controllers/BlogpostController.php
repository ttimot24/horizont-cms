<?php

namespace App\Controllers;

use App\Controllers\Trait\UploadsImage;
use App\Model\Blogpost;
use App\Model\BlogpostCategory;
use App\Model\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;

class BlogpostController extends Controller
{
    use UploadsImage;

    // TODO Use model path
    protected $imagePath = 'images/blogposts';

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {

        if ($request->wantsJson()) {

            $blogposts = Blogpost::paginateSortAndFilter(
                array_merge($request->all(), [
                    'filter' => array_merge(
                        $request->input('filter', []),
                        $request->user()?->isAdmin() ? [] : ['active' => 1]
                    ),
                ])
            );

            foreach ($request->input('with', []) as $relation) {
                $blogposts->load(Blogpost::loadable($relation));
            }

            return response()->json($blogposts);
        }

        return view('blogposts.index', [
            'all_blogposts' => Blogpost::paginateSortAndFilter([
                'sort' => $request->input('sort', 'id,desc'),
            ]),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        return view('blogposts.form', [
            'users' => User::whereHas('role', function ($query): void {
                $query->whereJsonContains('rights', 'user.update');
            })->get(),
            'categories' => BlogpostCategory::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $request->validate(Blogpost::$rules);

        $blogpost = new Blogpost($request->all());
        $blogpost->text = clean($request->input('text'));
        $blogpost->slug = str_slug($request->input('title'), '-');
        $blogpost->comments_enabled = 1;

        $blogpost->author()->associate(
            Gate::allows('update', 'user') && $request->has('author_id') ?
            User::findOrFail($request->input('author_id')) : $request->user()
        );

        $this->uploadImage($blogpost);

        $blogpost->save();

        $blogpost->categories()->attach($request->input('category_ids', []));

        return $blogpost->save() ? redirect(route('blogpost.edit', ['blogpost' => $blogpost]))->withMessage(['success' => trans('message.successfully_created_blogpost')])
            : redirect()->back()->withInput()->withMessage(['danger' => trans('message.something_went_wrong')]);
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(Request $request, Blogpost $blogpost)
    {

        if ($request->wantsJson()) {
            foreach ($request->input('with', []) as $relation) {
                $blogpost->load(Blogpost::loadable($relation));
            }

            return response()->json($blogpost);
        }

        return view('blogposts.view', [
            'blogpost' => $blogpost,
            'previous_blogpost' => Blogpost::where('id', '<', $blogpost->id)->max('id'),
            'next_blogpost' => Blogpost::where('id', '>', $blogpost->id)->min('id'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(Blogpost $blogpost)
    {

        return view('blogposts.form', [
            'blogpost' => $blogpost,
            'categories' => BlogpostCategory::all(),
            'users' => User::whereHas('role', function ($query): void {
                $query->whereJsonContains('rights', 'user.update');
            })->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, Blogpost $blogpost)
    {

        if ($request->has('duplicate')) {
            $blogpost = $blogpost->replicate();
            $blogpost->active = 0;
        } else {

            $blogpost->fill($request->all());
            $blogpost->text = clean($request->input('text'));

            $blogpost->slug = str_slug($request->input('title', $blogpost->title), '-');
            $blogpost->categories()->sync($request->input('category_ids', $blogpost->categories->pluck('id')->toArray()));

            $blogpost->author()->associate(
                Gate::allows('update', 'user') && $request->has('author_id') ?
                User::findOrFail($request->input('author_id')) : $request->user()
            );

            $this->uploadImage($blogpost);

        }

        if ($blogpost->save()) {
            return redirect()->back()->with('blogpost', $blogpost)->withMessage(['success' => trans('message.successfully_updated_blogpost')]);
        }

        return redirect()->back()->withInput()->withMessage(['danger' => trans('message.something_went_wrong')]);
    }

    /**
     * Remove the specified resource from database.
     *
     * @return Response
     */
    public function destroy(Blogpost $blogpost)
    {

        if ($blogpost->delete()) {
            return redirect(route('blogpost.index'))->withMessage(['success' => trans('message.successfully_deleted_blogpost')]);
        }

        return redirect(route('blogpost.index'))->withMessage(['danger' => trans('message.something_went_wrong')]);
    }
}
