<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicationRequest;
use App\Models\Publication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PublicationController extends Controller
{
    public function index(): View
    {
        $storageReady = Schema::hasTable('publications');
        $publications = $storageReady
            ? Publication::query()->with('author')->latest('updated_at')->paginate(20)
            : new LengthAwarePaginator([], 0, 20);

        return view('admin.publications.index', compact('publications', 'storageReady'));
    }

    public function setup(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        if (Schema::hasTable('publications')) {
            return redirect()->route('admin.publications.index')
                ->with('status', __('publication_items.admin.storage_already_ready'));
        }

        try {
            if (Schema::hasTable('migrations')) {
                DB::table('migrations')
                    ->where('migration', '2026_11_08_000000_create_publications_table')
                    ->delete();
            }

            $exitCode = Artisan::call('migrate', [
                '--force' => true,
                '--path' => 'database/migrations/2026_11_08_000000_create_publications_table.php',
            ]);

            if ($exitCode !== 0 || ! Schema::hasTable('publications')) {
                throw new \RuntimeException('The publications migration did not complete.');
            }
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.publications.index')
                ->withErrors(['storage' => __('publication_items.admin.storage_error')]);
        }

        return redirect()->route('admin.publications.index')
            ->with('status', __('publication_items.admin.storage_ready'));
    }

    public function create(): View
    {
        abort_unless(Schema::hasTable('publications'), 503);

        return view('admin.publications.create');
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        $data = $this->normalizedData($request);
        $coverPath = $request->file('cover_image')?->store('publications/covers', 'public');
        $pdfPath = $request->file('pdf')?->store('publications/pdfs', 'public');

        try {
            Publication::create([
                ...$data,
                'created_by' => $request->user()->id,
                'slug' => $this->uniqueSlug($data['title_bs']),
                'cover_image_path' => $coverPath,
                'pdf_path' => $pdfPath,
            ]);
        } catch (Throwable $exception) {
            if ($coverPath) {
                Storage::disk('public')->delete($coverPath);
            }
            if ($pdfPath) {
                Storage::disk('public')->delete($pdfPath);
            }
            throw $exception;
        }

        return redirect()->route('admin.publications.index')
            ->with('status', __('publication_items.admin.saved'));
    }

    public function edit(Publication $publication): View
    {
        return view('admin.publications.edit', compact('publication'));
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $data = $this->normalizedData($request);
        $oldCover = $publication->cover_image_path;
        $oldPdf = $publication->pdf_path;
        $newCover = $request->file('cover_image')?->store('publications/covers', 'public');
        $newPdf = $request->file('pdf')?->store('publications/pdfs', 'public');

        if ($newCover) {
            $data['cover_image_path'] = $newCover;
        } elseif ($request->boolean('remove_cover_image')) {
            $data['cover_image_path'] = null;
        }

        if ($newPdf) {
            $data['pdf_path'] = $newPdf;
        } elseif ($request->boolean('remove_pdf')) {
            $data['pdf_path'] = null;
        }

        try {
            $publication->update($data);
        } catch (Throwable $exception) {
            if ($newCover) {
                Storage::disk('public')->delete($newCover);
            }
            if ($newPdf) {
                Storage::disk('public')->delete($newPdf);
            }
            throw $exception;
        }

        if ($oldCover && array_key_exists('cover_image_path', $data)) {
            Storage::disk('public')->delete($oldCover);
        }
        if ($oldPdf && array_key_exists('pdf_path', $data)) {
            Storage::disk('public')->delete($oldPdf);
        }

        return redirect()->route('admin.publications.index')
            ->with('status', __('publication_items.admin.updated'));
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $coverPath = $publication->cover_image_path;
        $pdfPath = $publication->pdf_path;
        $publication->delete();

        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }
        if ($pdfPath) {
            Storage::disk('public')->delete($pdfPath);
        }

        return redirect()->route('admin.publications.index')
            ->with('status', __('publication_items.admin.deleted'));
    }

    private function normalizedData(PublicationRequest $request): array
    {
        $data = Arr::except($request->validated(), [
            'cover_image',
            'remove_cover_image',
            'pdf',
            'remove_pdf',
        ]);

        if ($data['status'] === 'published' && blank($data['published_at'])) {
            $data['published_at'] = now();
        }
        if ($data['status'] === 'draft') {
            $data['published_at'] = null;
        }

        return $data;
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'publikacija-'.now()->format('Ymd-His');
        $slug = $base;
        $suffix = 2;

        while (Publication::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
