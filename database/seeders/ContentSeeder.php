<?php

namespace Database\Seeders;

use App\Models\CommitteeMember;
use App\Models\ConferenceSetting;
use App\Models\ImportantDate;
use App\Models\Partner;
use App\Models\ProgramItem;
use App\Models\Slide;
use App\Models\Track;
use App\Support\UploadedImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Initial content, taken from the static HTML template.
 * Safe to run once on an empty database; it skips tables that already have rows.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (ConferenceSetting::query()->doesntExist()) {
            ConferenceSetting::create(ConferenceSetting::defaults());
        }

        $this->committees();
        $this->dates();
        $this->tracks();
        $this->program();
        $this->images();
    }

    private function committees(): void
    {
        if (CommitteeMember::query()->exists()) {
            return;
        }

        $members = [
            ['chair', 'Dr. Hachim Fall', 'Conference Chair', 'Head of the IT Department, SUPMTI Rabat', 'Morocco'],
            ['senior', 'Prof. Ahmed Zellou', 'Professor', 'ENSIAS', 'Morocco'],
            ['senior', 'Prof. Mounir Omari', 'Professor & Researcher', 'SUPMTI Rabat', 'Morocco'],
            ['senior', 'Rajaa El Ouafadi', 'Assistant Professor', 'SUPMTI Rabat · PhD candidate, INPT', 'Morocco'],
            ['junior', 'Romaysae El Aalyaoui', 'PhD candidate', 'Faculty of Sciences of Rabat · Lecturer, SUPMTI Rabat', 'Morocco'],
            ['junior', 'Cheikh Bengue', 'Member', 'Affiliation to be confirmed', 'Senegal'],
            ['junior', 'Abibatou Sylla', 'Member', 'Affiliation to be confirmed', 'Senegal'],
            ['junior', 'Mohammed Malick', 'Member', 'Affiliation to be confirmed', null],
        ];

        $order = [];
        foreach ($members as [$committee, $name, $role, $affiliation, $country]) {
            $order[$committee] = ($order[$committee] ?? 0) + 1;
            CommitteeMember::create(compact('committee', 'name', 'role', 'affiliation', 'country') + ['sort_order' => $order[$committee]]);
        }
    }

    private function dates(): void
    {
        if (ImportantDate::query()->exists()) {
            return;
        }

        $rows = [
            ['Call for Papers release', null, false],
            ['Paper submission deadline', 'Paper submission', true, '2027-02-28'],
            ['Notification of acceptance', 'Notification to authors', true],
            ['Final (camera-ready) paper', 'Final paper', true, '2027-04-20'],
            ['Registration deadline', null, false, '2027-04-03', '2027-04-04'],
        ];

        foreach ($rows as $i => $row) {
            [$title, $short, $timeline] = $row;
            ImportantDate::create([
                'title' => $title, 'short_title' => $short, 'in_timeline' => $timeline, 'sort_order' => $i + 1,
                'date' => $row[3] ?? null, 'end_date' => $row[4] ?? null, 'status' => isset($row[3]) ? 'confirmed' : 'pending',
            ]);
        }
    }

    private function tracks(): void
    {
        if (Track::query()->exists()) {
            return;
        }

        $tracks = [
            [
                'title' => 'Cybersecurity', 'slug' => 'cybersecurity', 'color' => 'green', 'icon' => 'shield',
                'summary' => 'Security of systems, networks, data and applications.',
                'topics' => ['Network and system security', 'Intrusion and anomaly detection', 'Cryptography and privacy', 'Blockchain and decentralized trust', 'Security of IoT and cloud environments', 'Digital forensics and incident response'],
                'example' => 'Evaluating methods for detecting anomalies in enterprise networks.',
            ],
            [
                'title' => 'Artificial Intelligence & Machine Learning', 'slug' => 'ai-ml', 'color' => 'gold', 'icon' => 'chip',
                'summary' => 'Models, methods and applications of AI and machine learning.',
                'topics' => ['Machine learning and deep learning', 'Natural language processing', 'Computer vision', 'AI for education, health and agriculture', 'Responsible and explainable AI', 'Datasets, benchmarks and evaluation'],
                'example' => 'Comparing model performance on classroom or research datasets.',
            ],
            [
                'title' => 'Web Technologies & Applications', 'slug' => 'web', 'color' => 'red', 'icon' => 'globe',
                'summary' => 'Design, engineering and evaluation of web systems and applications.',
                'topics' => ['Web engineering and architectures', 'Accessibility and usability', 'Web performance and optimization', 'Web services, APIs and the semantic web', 'Mobile and progressive web apps'],
                'example' => 'Measuring accessibility and performance in web applications.',
            ],
        ];

        foreach ($tracks as $i => $track) {
            Track::create($track + ['sort_order' => $i + 1]);
        }
    }

    private function program(): void
    {
        if (ProgramItem::query()->exists()) {
            return;
        }

        $track = fn (string $slug) => Track::where('slug', $slug)->value('id');

        $items = [
            ['2027-05-03', '08:30', 'Registration & welcome coffee', 'break'],
            ['2027-05-03', '09:30', 'Opening ceremony', 'ceremony'],
            ['2027-05-03', '10:30', 'Keynote talk', 'keynote', null, true],
            ['2027-05-03', '11:30', 'Session — Cybersecurity', 'session', 'cybersecurity'],
            ['2027-05-03', '13:00', 'Lunch', 'break'],
            ['2027-05-03', '14:30', 'Session — AI & Machine Learning', 'session', 'ai-ml'],
            ['2027-05-03', '16:30', 'Networking', 'other'],
            ['2027-05-04', '09:00', 'Keynote talk', 'keynote', null, true],
            ['2027-05-04', '10:00', 'Session — Web Technologies & Applications', 'session', 'web'],
            ['2027-05-04', '12:00', 'Doctoral students session', 'session'],
            ['2027-05-04', '13:00', 'Lunch', 'break'],
            ['2027-05-04', '14:30', 'Morocco – Senegal joint research round table', 'other'],
            ['2027-05-04', '16:00', 'Awards & closing ceremony', 'ceremony'],
        ];

        foreach ($items as $row) {
            [$day, $time, $title, $type] = $row;
            ProgramItem::create([
                'day' => $day, 'starts_at' => $time, 'title' => $title, 'type' => $type,
                'track_id' => isset($row[4]) ? $track($row[4]) : null,
                'is_tba' => $row[5] ?? false,
            ]);
        }
    }

    private function images(): void
    {
        $disk = Storage::disk(UploadedImage::DISK);

        // Copy a bundled template image into storage/app/public so it can be replaced from the back-office.
        $copy = function (string $asset, string $target) use ($disk): ?string {
            $source = public_path('assets/img/'.$asset);
            if (! is_file($source)) {
                return null;
            }
            $disk->put($target, file_get_contents($source));

            return $target;
        };

        if (Slide::query()->doesntExist()) {
            $slides = [
                ['Hassan Tower, Rabat', 'rabat-01.jpg', 'Hassan_Tower.jpg'],
                ['Kasbah of the Udayas, Rabat', 'rabat-02.jpg', 'Kasbah_des_Oudaias_P1060356.JPG'],
                ['Mausoleum of Mohammed V, Rabat', 'rabat-03.jpg', 'Mausoleum_of_Mohammed_V_Rabat_Morocco.jpg'],
                ['The Bou Regreg river, Rabat', 'rabat-04.jpg', 'BouRegreg.jpg'],
                ['Bab Oudaya gate, Rabat', 'rabat-05.jpg', 'Bab_Oudaia2.jpg'],
            ];
            foreach ($slides as $i => [$caption, $file, $commons]) {
                Slide::create([
                    'caption' => $caption,
                    'image' => $copy('slider/'.$file, 'slides/'.$file),
                    'fallback_url' => 'https://commons.wikimedia.org/wiki/Special:FilePath/'.$commons.'?width=1920',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        if (Partner::query()->doesntExist()) {
            Partner::create(['name' => 'SUPMTI Rabat', 'subtitle' => 'GENIUS Laboratory · Morocco', 'logo' => $copy('logos/supmti-rabat.png', 'partners/supmti-rabat.png'), 'sort_order' => 1]);
            Partner::create(['name' => 'École Polytechnique de Thiès', 'subtitle' => 'Senegal', 'logo' => $copy('logos/ept-senegal.svg', 'partners/ept-senegal.svg'), 'sort_order' => 2]);
        }
    }
}
