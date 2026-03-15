<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $techId    = \App\Models\Sector::where('slug', 'teknoloji')->value('id');
        $energyId  = \App\Models\Sector::where('slug', 'enerji')->value('id');
        $financeId = \App\Models\Sector::where('slug', 'finans')->value('id');
        $autoId    = \App\Models\Sector::where('slug', 'otomotiv')->value('id');

        $companies = [
            ['name' => 'Tesla',               'slug' => 'tesla',               'sector_id' => $autoId,    'city' => 'Austin',        'country' => 'ABD',     'founded_year' => 2003, 'main_video_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'description' => 'Dünyanın sürdürülebilir enerjiye geçişini elektrikli otomobiller ve yenilenebilir enerji çözümleriyle hızlandırıyoruz.'],
            ['name' => 'NexTech Solutions',   'slug' => 'nextech-solutions',   'sector_id' => $techId,    'city' => 'San Francisco', 'country' => 'ABD',     'founded_year' => 2012, 'main_video_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'description' => 'Kurumsal işletmeler için yenilikçi yapay zeka ve makine öğrenimi entegrasyon araçlarının lider sağlayıcısı.'],
            ['name' => 'Global Finance Group','slug' => 'global-finance-group','sector_id' => $financeId, 'city' => 'New York',      'country' => 'ABD',     'founded_year' => 1998, 'main_video_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'description' => 'Kapsamlı hizmetler sunan lider bir küresel yatırım bankacılığı ve yatırım yönetimi firması.'],
            ['name' => 'Green Energy Inc.',   'slug' => 'green-energy-inc',    'sector_id' => $energyId,  'city' => 'Berlin',        'country' => 'Almanya', 'founded_year' => 2010, 'main_video_url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw', 'description' => 'Sürdürülebilir rüzgar, güneş ve batarya depolama çözümleri geliştiriyoruz.'],
        ];

        foreach ($companies as $data) {
            $company = \App\Models\Company::create(array_merge($data, ['is_approved' => true, 'is_verified' => true]));

            // Test içerikleri
            \App\Models\Content::create([
                'company_id'   => $company->id,
                'type'         => 'interview',
                'title'        => $company->name . ' — CEO Röportajı 2024',
                'description'  => 'CEO\'muzdan yıllık değerlendirme ve vizyon paylaşımı.',
                'video_url'    => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'thumbnail_url'=> 'https://images.unsplash.com/photo-1573164713988-8665fc963095?auto=format&fit=crop&q=80&w=800',
                'published_at' => now()->subDays(4),
            ]);

            \App\Models\Content::create([
                'company_id'   => $company->id,
                'type'         => 'announcement',
                'title'        => $company->name . ' — Yeni Yatırım Turu Duyurusu',
                'description'  => 'Şirketimiz büyüme hedefleri doğrultusunda yeni bir yatırım turu tamamladı.',
                'published_at' => now()->subWeek(),
            ]);
        }
    }
}
