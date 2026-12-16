<?php

namespace Tests\Feature\Admin;

use App\Models\Event;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleCrudTest extends TestCase
{
    use RefreshDatabase;

    private function adminModuleRoutes(): array
    {
        return [
            'admin.hero-slides.index', 'admin.pages.index', 'admin.study-programs.index',
            'admin.facilities.index', 'admin.testimonials.index', 'admin.site-links.index',
            'admin.events.index', 'admin.users.index',
        ];
    }

    public function test_admin_can_access_all_module_indexes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        foreach ($this->adminModuleRoutes() as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }

        $this->actingAs($admin)->get(route('admin.posts.index'))->assertOk();
    }

    public function test_editor_is_forbidden_on_non_post_modules(): void
    {
        $editor = User::factory()->editor()->create();

        foreach ($this->adminModuleRoutes() as $route) {
            $this->actingAs($editor)->get(route($route))->assertForbidden();
        }

        $createRoutes = [
            'admin.hero-slides.create', 'admin.pages.create', 'admin.study-programs.create',
            'admin.facilities.create', 'admin.testimonials.create', 'admin.site-links.create',
            'admin.events.create', 'admin.users.create',
        ];
        foreach ($createRoutes as $route) {
            $this->actingAs($editor)->get(route($route))->assertForbidden();
        }
    }

    public function test_guest_is_redirected_to_login_on_admin_crud(): void
    {
        foreach ($this->adminModuleRoutes() as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_admin_crud_for_simple_modules(): void
    {
        $admin = User::factory()->admin()->create();

        // Program studi
        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'department' => 'Teknik Elektro', 'name' => 'Teknik Informatika Uji', 'level' => 'D3',
            'accreditation' => 'Baik', 'sort_order' => 1,
        ])->assertRedirect(route('admin.study-programs.index'));
        $program = StudyProgram::where('name', 'Teknik Informatika Uji')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.study-programs.update', $program), [
            'department' => 'Teknik Elektro', 'name' => 'Teknik Informatika Uji', 'level' => 'D4',
            'accreditation' => 'Baik Sekali', 'sort_order' => 2,
        ])->assertRedirect(route('admin.study-programs.index'));
        $this->assertSame('D4', $program->fresh()->level);

        // Fasilitas
        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Lab Uji', 'description' => 'Deskripsi lab uji', 'location' => 'Gedung Uji',
        ])->assertRedirect(route('admin.facilities.index'));
        $facility = Facility::where('name', 'Lab Uji')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.facilities.destroy', $facility))
            ->assertRedirect(route('admin.facilities.index'));
        $this->assertModelMissing($facility);

        // Testimoni
        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'quote' => 'Kutipan uji.', 'name' => 'Penguji', 'role' => 'Alumni', 'is_active' => '1',
        ])->assertRedirect(route('admin.testimonials.index'));
        $this->assertDatabaseHas('testimonials', ['name' => 'Penguji', 'is_active' => true]);

        // Tautan
        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'Sistem Uji', 'url' => 'https://example.test', 'is_active' => '1',
        ])->assertRedirect(route('admin.site-links.index'));
        $this->assertDatabaseHas('site_links', ['label' => 'Sistem Uji']);

        // Agenda + slug otomatis & validasi tanggal
        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Agenda Uji Kampus', 'start_date' => now()->addWeek()->format('Y-m-d\TH:i'),
            'end_date' => now()->addWeek()->addDay()->format('Y-m-d\TH:i'), 'location' => 'Aula Uji',
        ])->assertRedirect(route('admin.events.index'));
        $this->assertDatabaseHas('events', ['slug' => 'agenda-uji-kampus']);

        $this->actingAs($admin)->post(route('admin.events.store'), [
            'title' => 'Agenda Terbalik', 'start_date' => now()->addWeek()->format('Y-m-d\TH:i'),
            'end_date' => now()->subDay()->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('end_date');

        // Hero slide
        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Slide Uji Unik', 'description' => 'Deskripsi slide uji', 'is_active' => '1',
        ])->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', ['title' => 'Slide Uji Unik']);
    }

    public function test_admin_full_crud_for_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'key' => 'sambutan', 'title' => 'Sambutan Uji', 'content' => 'Isi sambutan uji.',
        ])->assertRedirect(route('admin.pages.index'));

        $page = Page::where('key', 'sambutan')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.pages.update', $page), [
            'key' => 'sambutan', 'title' => 'Sambutan Uji Baru', 'content' => 'Isi baru.',
        ])->assertRedirect(route('admin.pages.index'));
        $this->assertSame('Isi baru.', $page->fresh()->content);

        $this->actingAs($admin)->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'));
        $this->assertModelMissing($page);
    }

    public function test_admin_crud_users_and_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Editor Baru', 'email' => 'editor-baru@example.test', 'role' => 'editor',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $editor = User::where('email', 'editor-baru@example.test')->firstOrFail();
        $this->assertTrue($editor->isEditor());

        $this->actingAs($admin)->put(route('admin.users.update', $editor), [
            'name' => 'Editor Berubah', 'email' => 'editor-baru@example.test', 'role' => 'editor',
            'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertSame('Editor Berubah', $editor->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))->assertForbidden();
        $this->assertModelExists($admin);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $editor))
            ->assertRedirect(route('admin.users.index'));
        $this->assertModelMissing($editor);
    }
}
