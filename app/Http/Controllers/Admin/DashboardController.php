<?php

namespace App\Http\Controllers\Admin;

use App\Data\LibraryData;
use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $byProgramme = Book::query()->selectRaw('programme, count(*) as total, sum(case when file_path is not null then 1 else 0 end) as with_files')
            ->groupBy('programme')->get()->keyBy('programme');

        return view('admin.dashboard', [
            'stats' => [
                'total' => Book::count(),
                'published' => Book::published()->count(),
                'with_files' => Book::whereNotNull('file_path')->count(),
                'storage' => (int) Book::sum('file_size'),
            ],
            'byProgramme' => $byProgramme,
            'programmes' => collect(LibraryData::catalogue()['programmes'])->pluck('pageLabel', 'id')->all(),
            'latest' => Book::query()->latest('updated_at')->limit(8)->get(),
            'disk' => config('athariyah.books.disk'),
            'diskLabel' => config('athariyah.books.disk') === 'public' ? 'خادم الموقع' : strtoupper(config('athariyah.books.disk')),
            'diskProblem' => $this->diskProblem(),
        ]);
    }

    /** Whether the configured storage for digital copies has its credentials. */
    /** null when uploads will work, otherwise what the admin needs to do (Arabic). */
    private function diskProblem(): ?string
    {
        $disk = config('athariyah.books.disk');
        $cfg = config("filesystems.disks.{$disk}");
        if (! $cfg) {
            return "قرص التخزين «{$disk}» غير معرّف في config/filesystems.php.";
        }
        if (($cfg['driver'] ?? null) === 's3') {
            return filled($cfg['key'] ?? null) && filled($cfg['secret'] ?? null) && filled($cfg['bucket'] ?? null) && filled($cfg['endpoint'] ?? null)
                ? null
                : 'لرفع النسخ الرقمية إلى Cloudflare R2 أضف قيم R2_ACCESS_KEY_ID و R2_SECRET_ACCESS_KEY و R2_BUCKET و R2_ENDPOINT في ملف .env.';
        }
        $root = $cfg['root'] ?? null;
        if ($root && ! is_dir($root) && ! @mkdir($root, 0755, true)) {
            return "تعذّر إنشاء مجلد التخزين {$root}؛ تأكد من صلاحيات الكتابة على مجلد storage.";
        }
        if ($root && ! is_writable($root)) {
            return "مجلد التخزين {$root} غير قابل للكتابة؛ امنح الخادم صلاحية الكتابة على مجلد storage.";
        }
        if ($disk === 'public' && ! file_exists(public_path('storage'))) {
            return 'شغّل الأمر php artisan storage:link مرة واحدة على الخادم حتى تُفتح الملفات المرفوعة للزوار.';
        }

        return null;
    }
}
