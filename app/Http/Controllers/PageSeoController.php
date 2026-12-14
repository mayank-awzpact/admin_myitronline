<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Page SEO: lets the Digital team set Title, Meta Description and H1 for any
 * page of myitronline.com. The website reads tbl_page_seo on every request,
 * so a saved change is live on the next page load.
 */
class PageSeoController extends Controller
{
    private const TABLE = 'tbl_page_seo';

    public function index(Request $request)
    {
        $query = DB::table(self::TABLE)->orderBy('page_path');

        if ($search = trim((string) $request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('page_path', 'like', "%{$search}%")
                  ->orWhere('page_name', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%");
            });
        }

        $pages = $query->paginate(25)->withQueryString();

        return view('page_seo.index', compact('pages'));
    }

    public function create()
    {
        return view('page_seo.form', ['page' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table(self::TABLE)->insert($data);

        return redirect()->route('page-seo.index')->with('success', 'SEO saved for ' . $data['page_path'] . '. It is live now.');
    }

    public function edit($id)
    {
        $page = DB::table(self::TABLE)->where('id', $id)->first();
        abort_unless($page, 404);

        return view('page_seo.form', compact('page'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(DB::table(self::TABLE)->where('id', $id)->exists(), 404);

        $data = $this->validated($request, (int) $id);
        $data['updated_at'] = now();

        DB::table(self::TABLE)->where('id', $id)->update($data);

        return redirect()->route('page-seo.index')->with('success', 'SEO updated for ' . $data['page_path'] . '. It is live now.');
    }

    public function destroy($id)
    {
        DB::table(self::TABLE)->where('id', $id)->delete();

        return redirect()->route('page-seo.index')->with('success', 'Removed. The page uses its default Title/Description/H1 again.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        // Accept a full URL or a path; store just the path, e.g. "/about-us"
        $path = trim((string) $request->input('page_path'));
        $parsed = parse_url($path, PHP_URL_PATH);
        $path = '/' . trim($parsed !== null && $parsed !== false ? $parsed : $path, '/');
        $request->merge(['page_path' => $path]);

        $request->validate([
            'page_path' => ['required', 'string', 'max:255', 'unique:' . self::TABLE . ',page_path' . ($ignoreId ? ',' . $ignoreId : '')],
            'page_name' => ['nullable', 'string', 'max:150'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'h1' => ['nullable', 'string', 'max:255'],
        ], [
            'page_path.unique' => 'This page already has SEO settings. Edit the existing entry instead.',
        ]);

        return [
            'page_path' => $path,
            'page_name' => $request->input('page_name'),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'h1' => $request->input('h1'),
            'is_active' => $request->boolean('is_active') ? 1 : 0,
            'updated_by' => auth()->id(),
        ];
    }
}
