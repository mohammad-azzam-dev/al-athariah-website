<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Public access to a book's digital copy. Files on the public disk (the hosting server)
 * are served directly by the web server; R2 gets a short-lived signed link; other disks stream.
 */
class BookFileController extends Controller
{
    public function __invoke(Book $book): Response
    {
        abort_unless($book->is_published && $book->hasFile(), 404);

        $disk = Storage::disk($book->file_disk);

        if ($book->file_disk === 'public') {
            abort_unless($disk->exists($book->file_path), 404);

            // built from the current request's address, so it works whatever APP_URL says
            return redirect()->to(asset('storage/'.ltrim($book->file_path, '/')));
        }

        $name = $book->file_name ?: ($book->title.'.'.pathinfo($book->file_path, PATHINFO_EXTENSION));
        $disposition = "inline; filename*=UTF-8''".rawurlencode($name);

        if ($disk->providesTemporaryUrls()) {
            $url = $disk->temporaryUrl($book->file_path, now()->addMinutes(config('athariyah.books.link_minutes')), [
                'ResponseContentDisposition' => $disposition,
            ]);

            return redirect()->away($url);
        }

        abort_unless($disk->exists($book->file_path), 404);

        return $disk->response($book->file_path, $name, ['Content-Disposition' => $disposition]);
    }
}
