<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index()
    {
        $helpPage =  Page::where('name', 'Help')->first();
        $faqPage =  Page::where('name', 'FAQs')->first();
        $privacyPage = Page::where('name', 'Privacy_Policy')->first();
        $termPage = Page::where('name', 'Terms_Conditions')->first();

        return view('admin.pages.index', compact('helpPage', 'faqPage', 'privacyPage', 'termPage'));
    }

    public function update(Request $request)
    {
        $type = $request->type;

        if (!$type) {
            return back()->with('error', 'Page type is required!');
        }

        $page = Page::where('name', $type)->first();

        if (!$page) {
            return back()->with('error', 'Invalid page type!');
        }

        if ($type == 'FAQs') {
            $page = Page::where('name', $type)->first();
            if ($request->ans) {
                foreach ($request->ans as $key => $value) {
                    $content[] = [
                        'que' => $request->que[$key],
                        'ans' => $request->ans[$key]
                    ];
                }
                $page->content = $content;
            }

            $page->save();
            return back()->with('success', str_replace('_', ' ', $type) . ' Updated Successfully!');
        }

        $page->update([
            'content' => $request->content,
        ]);

        return back()->with('success', str_replace('_', ' ', $type) . ' Updated Successfully!');
    }
}
