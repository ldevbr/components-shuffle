<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Exibe uma página pelo slug.
     */
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)
            ->published()
            ->firstOrFail();

        return view('pages.show', compact('page'));
    }

    /**
     * Lista todas as páginas publicadas.
     */
    public function index()
    {
        $pages = Page::published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('pages.index', compact('pages'));
    }
}
