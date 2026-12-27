<?php

namespace Tests\Feature;

use App\Models\CommitteeMember;
use App\Models\ConferenceSetting;
use App\Models\ImportantDate;
use App\Models\Track;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(ContentSeeder::class);
    }

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], ['/', '/about', '/tracks', '/call-for-papers', '/important-dates', '/committees',
            '/program', '/past-events', '/registration', '/venue', '/contact', '/credits']);
    }

    #[DataProvider('pages')]
    public function test_page_renders(string $url): void
    {
        $this->get($url)->assertOk()->assertSee('IC2S 2027');
    }

    public function test_conference_dates_come_from_settings(): void
    {
        ConferenceSetting::current()->update(['starts_on' => '2027-06-10', 'ends_on' => '2027-06-12']);

        $this->get('/')->assertSee('10 – 12 June 2027')->assertDontSee('3 – 4 May 2027');
        $this->get('/important-dates')->assertSee('Thursday 10 – Saturday 12 June 2027');
    }

    public function test_committee_order_and_visibility(): void
    {
        CommitteeMember::where('name', 'Abibatou Sylla')->update(['sort_order' => 0]);
        CommitteeMember::where('name', 'Mohammed Malick')->update(['is_published' => false]);

        $this->get('/committees')
            ->assertSeeInOrder(['Abibatou Sylla', 'Romaysae El Aalyaoui', 'Cheikh Bengue'])
            ->assertDontSee('Mohammed Malick');
    }

    public function test_important_date_shows_tba_or_date(): void
    {
        ImportantDate::where('title', 'Paper submission deadline')->update(['date' => '2027-01-15', 'status' => 'confirmed']);

        $this->get('/important-dates')->assertSee('15 January 2027')->assertSee('To be announced');
    }

    public function test_tracks_and_topics_are_listed(): void
    {
        Track::where('slug', 'web')->update(['is_published' => false]);

        $this->get('/tracks')->assertSee('Network and system security')->assertDontSee('Web Technologies &amp; Applications', false);
        $this->get('/')->assertSee('Two tracks, one community');
    }

    public function test_presentation_feedback(): void
    {
        $this->get('/')
            ->assertDontSee('Past Events')
            ->assertSee('committees#senior', false)->assertSee('committees#junior', false)
            ->assertSee('researchers and PhD students')->assertDontSee('doctoral students');
        $this->get('/tracks')->assertDontSee('Web security and privacy');
        $this->get('/committees')->assertSee('id="senior"', false)->assertSee('id="junior"', false);
        $this->get('/important-dates')->assertSee('28 February 2027')->assertSee('3 – 4 April 2027')->assertSee('20 April 2027');
        $this->get('/about')
            ->assertSee('Co-organizing institutes')->assertDontSee('<h3>Morocco and Senegal</h3>', false)
            ->assertDontSee('supmti-rabat.svg')->assertSee('storage/partners/supmti-rabat.png', false)
            ->assertSee('researchers and PhD students a place');
    }
}
