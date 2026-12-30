<?php

namespace App\Controllers;

use App\Interfaces\ThemeEngineInterface;
use App\Model\Settings;
use App\Services\Theme;
use App\Services\ThemeEngine;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ThemeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        return view('theme.index', [
            'active_theme' => new Theme($request->settings['theme']),
            'all_themes' => collect(array_slice(scandir('themes'), 2))->map(function ($theme) {
                return new Theme($theme);
            }),
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($theme)
    {

        if (request()->wantsJson()) {
            $theme = new Theme($theme);

            return response()->json($theme);
        }

        return null;
    }

    public function create()
    {
        $repo_status = true;

        try {

            $themes = json_decode(file_get_contents(Config::get('horizontcms.sattelite_url').'/get_themes.php'));

            if ($themes == null) {
                throw new \Exception('Could not fetch Themes');
            }
        } catch (\Exception $e) {
            Log::warning('Could not fetch themes from repository: '.$e->getMessage());
            $themes = [];
            $repo_status = false;
        }

        return view('theme.store', ['online_themes' => $themes, 'repo_status' => $repo_status]);
    }

    /**
     * Display config page.
     *
     * @return Response
     */
    //TODO: REGISTER ROUTE
    public function config($slug)
    {

        $websiteController = new WebsiteController(request(), app()->make(ThemeEngineInterface::class));
        $websiteController->before();

        $theme_engine = new ThemeEngine(request());
        $theme_engine->setTheme(new Theme(request()->settings['theme']));

        $theme_engine->boot();

        \Website::initalize($theme_engine);

        return view('theme.config', [
            'active_theme' => new Theme(request()->settings['theme']),
            'website_content' => $websiteController->index(request()->input('page')),
        ]);
    }

    public function edit($theme)
    {

        if (! Settings::has('custom_css_'.snake_case($theme))) {
            $theme_css = new Settings;
            $theme_css->setting = 'custom_css_'.snake_case($theme);
            $theme_css->value = '';
            $theme_css->more = 1;
            $theme_css->save();
        }

        $theme = new Theme($theme == null ? request()->settings['theme'] : $theme);

        $translations = [];

        foreach ($theme->getSupportedLanguages() as $lang) {
            $translations[$lang] = json_decode(file_get_contents($theme->getPath().$theme->languagePath.'/'.$lang.'.json'));
        }

        return view('theme.form', ['option' => empty(request()->input('option')) ? 'style' : request()->input('option'), 'translations' => $translations, 'theme' => $theme->getRootDir(), 'settings' => request()->settings]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {

        if ($request->hasFile('up_file')) {

            $file_name = $request->up_file[0]->store('framework/temp');

            $zip = new \ZipArchive;
            if ($zip->open('storage/'.$file_name) === true) {
                $zip->extractTo('themes/');
                $zip->close();

                Storage::delete('storage/'.$file_name);

                return redirect()->back()->withMessage(['success' => trans('Succesfully uploaded the theme!')]);
            } else {
                return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
            }

        }

        return redirect()->back()->withMessage(['danger' => trans('No file uploaded!')]);
    }

    public function update($theme)
    {
        if (! request()->has('theme_subject')) {

            request()->validate([
                'theme' => 'required|string',
            ]);

            if (Settings::where('setting', 'theme')->update(['value' => $theme])) {
                return redirect()->back()->withMessage(['success' => trans('message.successfully_changed_theme')]);
            } else {
                return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
            }

        } elseif (request()->input('theme_subject') == 'translations') {
            return $this->updateTranslations($theme);
        }
    }

    //TODO: REGISTER ROUTE
    public function updateTranslations($theme)
    {

        try {
            $theme = new Theme($theme == null ? request()->settings['theme'] : $theme);

            foreach ($theme->getSupportedLanguages() as $lang) {

                file_put_contents($theme->getPath().config('theme:theme.language.path', 'resources/lang').$lang.'.json', json_encode(request()->input($lang, new \stdClass)));
            }

            return redirect()->back()->withMessage(['success' => trans('message.successfully_saved_settings')]);
        } catch (\Exception $e) {
            Log::error($e);

            return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
        }
    }

    public function destroy($theme)
    {

        if (File::deleteDirectory('themes/'.$theme)) {
            return redirect()->back()->withMessage(['success' => trans('Succesfully deleted the theme!')]);
        } else {
            return redirect()->back()->withMessage(['danger' => trans('message.something_went_wrong')]);
        }
    }
}
