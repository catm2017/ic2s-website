<?php

namespace Tests\Feature;

use App\Filament\Pages\ConferenceSettings;
use App\Filament\Resources\CommitteeMembers\Pages\CreateCommitteeMember;
use App\Filament\Resources\CommitteeMembers\Pages\EditCommitteeMember;
use App\Models\CommitteeMember;
use App\Models\ConferenceSetting;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BackOfficeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('uploads');
        $this->seed(ContentSeeder::class);
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin/committee-members')->assertRedirect('/admin/login');
    }

    public static function adminPages(): array
    {
        return array_map(fn ($p) => [$p], ['/admin', '/admin/conference-settings', '/admin/committee-members', '/admin/committee-members/create',
            '/admin/important-dates', '/admin/tracks', '/admin/tracks/1/edit', '/admin/program-items', '/admin/speakers',
            '/admin/slides', '/admin/partners']);
    }

    #[DataProvider('adminPages')]
    public function test_admin_page_renders(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertOk();
    }

    public function test_admin_theme_and_collapsible_sidebar(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')
            ->assertSee('assets/css/admin.css', false)
            ->assertSee('fi-topbar-close-collapse-sidebar-btn', false)
            ->assertSee('fi-body-has-sidebar-collapsible-on-desktop', false);
    }

    public function test_settings_can_be_saved(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ConferenceSettings::class)
            ->fillForm(['starts_on' => '2027-05-10', 'ends_on' => '2027-05-11', 'venue' => 'EPT Thiès'])
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = ConferenceSetting::query()->first();
        $this->assertSame('2027-05-10', $settings->starts_on->format('Y-m-d'));
        $this->assertSame('EPT Thiès', $settings->venue);
    }

    public function test_member_can_be_created_with_a_photo_and_the_old_photo_is_removed_on_change(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(CreateCommitteeMember::class)
            ->fillForm([
                'committee' => 'junior',
                'name' => 'Awa Ndiaye',
                'role' => 'PhD candidate',
                'sort_order' => 5,
                'photo' => UploadedFile::fake()->image('awa.jpg', 400, 400),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $member = CommitteeMember::where('name', 'Awa Ndiaye')->firstOrFail();
        Storage::disk('uploads')->assertExists($member->photo);
        $this->get('/committees')->assertSee('Awa Ndiaye')->assertSee('uploads/'.$member->photo);

        $old = $member->photo;
        Livewire::test(EditCommitteeMember::class, ['record' => $member->getRouteKey()])
            ->set('data.photo', []) // what the "remove" button does in the form
            ->fillForm(['photo' => UploadedFile::fake()->image('awa2.jpg', 400, 400)])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertNotSame($old, $member->fresh()->photo, 'photo was not replaced');
        Storage::disk('uploads')->assertMissing($old);
    }
}
