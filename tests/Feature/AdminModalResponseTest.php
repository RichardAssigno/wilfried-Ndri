<?php

namespace Tests\Feature;

use App\Models\AboutSection;
use App\Models\Award;
use App\Models\Category;
use App\Models\Modele;
use App\Models\Temoignage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModalResponseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_modal_forms_omit_the_admin_shell_and_direct_navigation_keeps_it(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail());
        $forms = [
            ['categories', Category::firstOrFail()], ['modeles', Modele::firstOrFail()],
            ['about-sections', AboutSection::firstOrFail()], ['awards', Award::firstOrFail()],
            ['temoignages', Temoignage::firstOrFail()],
        ];
        foreach ($forms as [$resource, $item]) {
            foreach ([route('admin.'.$resource.'.create'), route('admin.'.$resource.'.edit', $item)] as $url) {
                $full = $this->get($url)->assertOk()->assertSee('id="admin-sidebar"', false);
                $modal = $this->get($url, ['X-Admin-Modal' => '1', 'X-Requested-With' => 'XMLHttpRequest'])
                    ->assertOk()->assertSee('id="admin-page-content"', false)->assertSee('data-admin-form', false)
                    ->assertDontSee('<html', false)->assertDontSee('<script', false)->assertDontSee('id="admin-sidebar"', false);
                $this->assertLessThan(strlen($full->getContent()) / 2, strlen($modal->getContent()));
            }
        }
    }

    public function test_validation_still_returns_the_modal_form_with_errors(): void
    {
        $this->actingAs(User::where('is_admin', true)->firstOrFail())
            ->withHeaders(['X-Admin-Modal' => '1', 'X-Requested-With' => 'XMLHttpRequest'])
            ->followingRedirects()->from(route('admin.categories.create'))
            ->post(route('admin.categories.store'), ['libelle' => ''])
            ->assertOk()->assertSee('admin-errors', false)->assertSee('data-admin-form', false)
            ->assertDontSee('id="admin-sidebar"', false);
    }

    public function test_modal_requests_still_require_authentication(): void
    {
        $this->get(route('admin.modeles.create'), ['X-Admin-Modal' => '1'])->assertRedirect('/login');
    }
}
