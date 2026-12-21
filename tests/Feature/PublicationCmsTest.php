<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicationCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_can_manage_publications(): void
    {
        $member = User::factory()->create(['role' => User::ROLE_MEMBER]);

        $this->get(route('admin.publications.index'))->assertRedirect('/login');
        $this->actingAs($member)->get(route('admin.publications.index'))->assertForbidden();
    }

    public function test_administrator_can_publish_edit_and_delete_a_pdf_publication(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.publications.store'), [
            'category' => 'sar',
            'title_bs' => 'SAR broj 20',
            'title_en' => 'SAR issue 20',
            'description_bs' => 'Opis časopisa.',
            'description_en' => 'Journal description.',
            'publication_year' => 2026,
            'volume' => '5',
            'issue' => '2',
            'pdf' => UploadedFile::fake()->create('sar-20.pdf', 250, 'application/pdf'),
            'status' => 'published',
            'published_at' => '',
        ])->assertRedirect(route('admin.publications.index'));

        $publication = Publication::sole();
        $this->assertTrue($publication->isPublished());
        Storage::disk('public')->assertExists($publication->pdf_path);

        $this->get('/bs/publications/sar')
            ->assertOk()
            ->assertSee('SAR broj 20')
            ->assertSee(Storage::disk('public')->url($publication->pdf_path));

        $this->get('/en/publications/sar')
            ->assertOk()
            ->assertSee('SAR issue 20')
            ->assertSee('Journal description.');

        $this->actingAs($admin)->put(route('admin.publications.update', $publication), [
            'category' => 'publishing',
            'title_bs' => 'Knjiga Akademije',
            'title_en' => '',
            'description_bs' => 'Opis knjige.',
            'description_en' => '',
            'publication_year' => 2025,
            'volume' => '',
            'issue' => '',
            'status' => 'published',
            'published_at' => $publication->published_at->format('Y-m-d H:i:s'),
        ])->assertRedirect(route('admin.publications.index'));

        $publication->refresh();
        $this->assertSame('publishing', $publication->category);
        $this->get('/en/publications/publishing')
            ->assertOk()
            ->assertSee('Knjiga Akademije');

        $pdfPath = $publication->pdf_path;
        $this->actingAs($admin)
            ->delete(route('admin.publications.destroy', $publication))
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseMissing('publications', ['id' => $publication->id]);
        Storage::disk('public')->assertMissing($pdfPath);
    }

    public function test_published_publication_requires_pdf_or_external_link(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.publications.store'), [
            'category' => 'publishing',
            'title_bs' => 'Publikacija bez dokumenta',
            'status' => 'published',
        ])->assertSessionHasErrors('pdf');

        $this->assertDatabaseCount('publications', 0);
    }
}
