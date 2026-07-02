<?php

namespace Database\Seeders;

use App\Models\Link;
use App\Models\Transition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Seeds realistic mock data for development and demonstration purposes.
 *
 * Creates a test user, a few short links, and hundreds of realistic
 * transition records with varied IPs, countries, browsers, and referrers.
 */
class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test user.
        $user = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name'     => 'Demo User',
                'password' => bcrypt('password'),
            ]
        );

        $this->command->info("Demo user: demo@example.com / password");

        // Create sample links.
        $links = [
            ['original_url' => 'https://laravel.com/docs/12.x', 'code' => 'larvel'],
            ['original_url' => 'https://filamentphp.com/docs/3.x/panels/installation', 'code' => 'filamt'],
            ['original_url' => 'https://github.com/laravel/laravel', 'code' => 'ghlarv'],
            ['original_url' => 'https://stackoverflow.com/questions/tagged/laravel', 'code' => 'soflrv'],
        ];

        $createdLinks = [];
        foreach ($links as $linkData) {
            $createdLinks[] = Link::firstOrCreate(
                ['code' => $linkData['code']],
                array_merge($linkData, ['user_id' => $user->id])
            );
        }

        // Realistic data pools.
        $countries = [
            'United States', 'Germany', 'United Kingdom', 'France', 'Japan',
            'Brazil', 'Canada', 'Australia', 'India', 'Netherlands',
            'Poland', 'Spain', 'Italy', 'Sweden', 'South Korea',
        ];

        $browsers = [
            'Chrome', 'Chrome', 'Chrome', 'Chrome',  // weighted: Chrome is most common
            'Safari', 'Safari',
            'Firefox',
            'Edge',
            'Opera',
            'Yandex Browser',
        ];

        $referrers = [
            'google.com', 'google.com', 'google.com',  // weighted
            'twitter.com', 'twitter.com',
            'facebook.com',
            'reddit.com',
            'linkedin.com',
            'github.com',
            'Direct', 'Direct', 'Direct',  // direct traffic is common
            'youtube.com',
            'habr.com',
            'stackoverflow.com',
        ];

        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:121.0) Gecko/20100101 Firefox/121.0',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 Edg/120.0.0.0',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36 OPR/106.0.0.0',
            'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
        ];

        $ips = [
            '8.8.8.8', '1.1.1.1', '203.0.113.42', '198.51.100.7',
            '93.184.216.34', '151.101.1.140', '185.199.108.153',
            '104.16.132.229', '13.107.42.14', '216.58.214.206',
        ];

        // Generate transitions.
        $this->command->info("Generating mock transitions...");

        foreach ($createdLinks as $link) {
            $transitionCount = rand(80, 250);

            $transitions = [];
            for ($i = 0; $i < $transitionCount; $i++) {
                $transitions[] = [
                    'link_id'    => $link->id,
                    'ip_address' => $ips[array_rand($ips)],
                    'country'    => $countries[array_rand($countries)],
                    'browser'    => $browsers[array_rand($browsers)],
                    'user_agent' => $userAgents[array_rand($userAgents)],
                    'referrer'   => $referrers[array_rand($referrers)],
                    'created_at' => Carbon::now()
                        ->subDays(rand(0, 29))
                        ->subHours(rand(0, 23))
                        ->subMinutes(rand(0, 59)),
                ];
            }

            // Bulk insert in chunks for efficiency.
            foreach (array_chunk($transitions, 100) as $chunk) {
                Transition::insert($chunk);
            }

            $this->command->info("  Link [{$link->code}]: {$transitionCount} transitions created.");
        }

        $this->command->info("Demo seeding complete!");
    }
}
