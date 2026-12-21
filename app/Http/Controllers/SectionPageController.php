<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SectionPageController extends Controller
{
    public function academy(string $locale, string $topic): View
    {
        return $this->render('academy', $topic);
    }

    public function members(string $locale, string $topic): View
    {
        return $this->render('members', $topic);
    }

    public function organizationIndex(string $locale): View
    {
        return $this->render('organization', 'overview');
    }

    public function organization(string $locale, string $topic, ?string $item = null): View
    {
        return $this->render('organization', $topic, $item);
    }

    public function publications(string $locale, string $topic): View
    {
        $publications = Schema::hasTable('publications')
            ? Publication::query()
                ->published()
                ->where('category', $topic)
                ->latest('published_at')
                ->get()
            : collect();

        return $this->render('publications', $topic, null, compact('publications'));
    }

    public function cooperation(string $locale, string $topic): View
    {
        return $this->render('cooperation', $topic);
    }

    public function awards(string $locale): View
    {
        return $this->render('awards', 'overview');
    }

    private function render(string $section, string $topic, ?string $item = null, array $data = []): View
    {
        $pages = config('academy_pages.'.$section, []);
        abort_unless(array_key_exists($topic, $pages), 404);

        if ($item !== null) {
            abort_unless(is_array($pages[$topic]) && array_key_exists($item, $pages[$topic]), 404);
        }

        $titleKey = 'sections.pages.'.$section.'.'.$topic;
        $titleKey .= $item === null ? '.title' : '.children.'.$item;

        $academyContent = $section === 'academy'
            ? app(\App\Services\AcademyContent::class)->content($topic, app()->getLocale())
            : null;
        $organizationService = $section === 'organization'
            ? app(\App\Services\OrganizationContent::class)
            : null;
        $organizationContent = $organizationService?->content($topic, $item, app()->getLocale());

        return view('pages.section', [
            'section' => $section,
            'topic' => $topic,
            'item' => $item,
            'title' => $academyContent['title'] ?? $organizationContent['title'] ?? __($titleKey),
            'academyContent' => $academyContent,
            'organizationContent' => $organizationContent,
            'organizationLinks' => $organizationService?->links($topic, app()->getLocale()) ?? [],
            ...$data,
        ]);
    }
}
