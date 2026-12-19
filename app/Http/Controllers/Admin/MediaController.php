<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Markdown;
use App\Support\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Photos added inside an article, and the article preview */
class MediaController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        $request->validate(['photo' => ['required', ...array_slice(Media::RULE, 1)]], [], ['photo' => 'photo']);

        return response()->json(['url' => Media::url(Media::store($request->file('photo'), 'articles'))]);
    }

    public function preview(Request $request): JsonResponse
    {
        return response()->json(['html' => Markdown::html((string) $request->input('text'))]);
    }
}
