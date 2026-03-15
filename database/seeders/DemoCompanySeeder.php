<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Content;
use App\Models\Sector;
use Illuminate\Database\Seeder;

class DemoCompanySeeder extends Seeder
{
    public function run(): void
    {
        // Mevcut tüm şirket içeriklerini ve şirketleri sil
        Content::query()->delete();
        Company::query()->delete();

        $sectors = Sector::pluck('id', 'name');

        // Copyright-free YouTube video IDs (Blender Foundation CC BY 3.0 + diğerleri)
        // Ana demo video: "Tears of Steel" by Blender Foundation (CC BY 3.0)
        $techVideoId       = 'R6MlUcmOul8'; // Tears of Steel - CC BY 3.0 sci-fi/tech
        $videoIds = [
            'R6MlUcmOul8', // Tears of Steel - CC BY 3.0
            'YE7VzlLtp-4', // Big Buck Bunny - CC BY 3.0
            'eRsGyueVLvQ', // Sintel - CC BY 3.0
            '_cMxraX_5RE', // Elephants Dream - CC BY 3.0
            'aqz-KE-bpKQ', // Big Buck Bunny HD - CC BY 3.0
            'Y-rmzh0PI3c', // Cosmos Laundromat - CC BY 3.0
            'kVwl-Va7W68', // Caminandes - CC BY 3.0
            'ZSM3w1v-A_Y', // Agent 327 - CC BY 3.0
            'WhWc3b3KhnY', // Sprite Fright - CC BY 3.0
            'ePH4J9bMgwE', // Hero - CC BY 3.0
        ];

        $companies = [
            // 1 - Teknoloji
            [
                'name'               => 'TechVision Yazılım A.Ş.',
                'sector'             => 'Teknoloji',
                'city'               => 'İstanbul',
                'country'            => 'Türkiye',
                'founded_year'       => 2012,
                'employee_count'     => '201-500',
                'website_url'        => 'https://techvision.com.tr',
                'phone'              => '+90 (212) 555 01 01',
                'brands'             => 'TechVision Cloud, TechVision AI, TechVision ERP',
                'contact_name'       => 'Ahmet Yılmaz',
                'contact_title'      => 'CEO & Kurucu Ortak',
                'contact_phone'      => '+90 (532) 555 01 01',
                'linkedin_url'       => 'https://linkedin.com/company/techvision',
                'twitter_url'        => 'https://x.com/techvisiontr',
                'instagram_url'      => 'https://instagram.com/techvisiontr',
                'youtube_channel_url'=> 'https://youtube.com/@techvisiontr',
                'logo_path'          => 'https://placehold.co/200x200/3b82f6/ffffff?text=TV&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[0]}",
                'description'        => "TechVision Yazılım, 2012 yılında İstanbul'da kurulmuş, Türkiye'nin önde gelen yazılım ve teknoloji şirketlerinden biridir. 200'den fazla uzman mühendis ve 300'ü aşkın kurumsal müşterisiyle, bulut tabanlı ERP çözümleri, yapay zeka destekli otomasyon sistemleri ve dijital dönüşüm danışmanlığı alanlarında faaliyet göstermektedir.\n\nŞirketimiz, Ar-Ge yatırımlarına yılda gelirinin %18'ini ayırarak Türkiye'de teknoloji ekosisteminin gelişimine katkı sağlamaktadır. ISO 27001 bilgi güvenliği ve ISO 9001 kalite yönetim belgelerine sahip olan TechVision, uluslararası standartlarda hizmet sunmaktadır.",
                'is_verified'        => true,
                'video_id'           => $videoIds[0],
            ],
            // 2 - Finans
            [
                'name'               => 'FinTechPro Finansal Çözümler',
                'sector'             => 'Finans',
                'city'               => 'İstanbul',
                'country'            => 'Türkiye',
                'founded_year'       => 2016,
                'employee_count'     => '51-200',
                'website_url'        => 'https://fintechpro.com.tr',
                'phone'              => '+90 (212) 555 02 02',
                'brands'             => 'PayPro, FinAnalytics, CreditFlow',
                'contact_name'       => 'Zeynep Kaya',
                'contact_title'      => 'CEO',
                'contact_phone'      => '+90 (542) 555 02 02',
                'linkedin_url'       => 'https://linkedin.com/company/fintechpro',
                'twitter_url'        => 'https://x.com/fintechprotr',
                'instagram_url'      => 'https://instagram.com/fintechprotr',
                'facebook_url'       => 'https://facebook.com/fintechprotr',
                'logo_path'          => 'https://placehold.co/200x200/6366f1/ffffff?text=FP&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[1]}",
                'description'        => "FinTechPro, finansal teknoloji alanında Türkiye'nin en yenilikçi şirketlerinden biridir. Dijital ödeme sistemleri, kredi analitik platformları ve kurumsal finans otomasyon çözümleri geliştiren şirketimiz, Türkiye'deki 500'den fazla finans kurumuna hizmet vermektedir.\n\nBDDK lisanslı bir fintech şirketi olarak güvenlik ve uyum konularında sektörün en yüksek standartlarını uyguluyoruz. 2022 yılında 'Yılın En İyi Fintech Şirketi' ödülüne layık görüldük.",
                'is_verified'        => true,
                'video_id'           => $videoIds[1],
            ],
            // 3 - Sağlık
            [
                'name'               => 'NovaMed Sağlık Teknolojileri',
                'sector'             => 'Sağlık',
                'city'               => 'Ankara',
                'country'            => 'Türkiye',
                'founded_year'       => 2014,
                'employee_count'     => '51-200',
                'website_url'        => 'https://novamed.com.tr',
                'phone'              => '+90 (312) 555 03 03',
                'brands'             => 'NovaHIS, NovaDiag, NovaPharm',
                'contact_name'       => 'Dr. Mehmet Demir',
                'contact_title'      => 'CEO & Kurucu',
                'contact_phone'      => '+90 (505) 555 03 03',
                'linkedin_url'       => 'https://linkedin.com/company/novamed',
                'instagram_url'      => 'https://instagram.com/novamedtr',
                'youtube_channel_url'=> 'https://youtube.com/@novamedhealth',
                'logo_path'          => 'https://placehold.co/200x200/10b981/ffffff?text=NM&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[2]}",
                'description'        => "NovaMed Sağlık Teknolojileri, hastane bilgi sistemleri, teşhis yönetim platformları ve ilaç takip sistemleri geliştiren sağlık teknolojisi şirketidir. Türkiye'nin dört bir yanındaki 120'den fazla hastane ve klinikte sistemlerimiz aktif olarak kullanılmaktadır.\n\nSağlık Bakanlığı onaylı çözümlerimiz, hasta verisi güvenliği ve klinik verimlilik konularında sektör standardı haline gelmiştir. Avrupa'da 3 ülkeye ihracat yapmakta olan NovaMed, uluslararası büyüme stratejisini sürdürmektedir.",
                'is_verified'        => true,
                'video_id'           => $videoIds[2],
            ],
            // 4 - Enerji
            [
                'name'               => 'EnerjiPlus Yenilenebilir Enerji',
                'sector'             => 'Enerji',
                'city'               => 'İzmir',
                'country'            => 'Türkiye',
                'founded_year'       => 2010,
                'employee_count'     => '201-500',
                'website_url'        => 'https://enerjiplus.com.tr',
                'phone'              => '+90 (232) 555 04 04',
                'brands'             => 'SolarPlus, WindPlus, EnerjiDepo',
                'contact_name'       => 'Emre Çelik',
                'contact_title'      => 'Genel Müdür',
                'contact_phone'      => '+90 (553) 555 04 04',
                'linkedin_url'       => 'https://linkedin.com/company/enerjiplus',
                'twitter_url'        => 'https://x.com/enerjiplustr',
                'facebook_url'       => 'https://facebook.com/enerjiplus',
                'logo_path'          => 'https://placehold.co/200x200/f59e0b/ffffff?text=EP&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[3]}",
                'description'        => "EnerjiPlus, güneş ve rüzgar enerjisi alanında Türkiye'nin önde gelen yenilenebilir enerji şirketlerinden biridir. 2010 yılında İzmir'de kurulan şirketimiz, toplamda 850 MW kurulu güce ulaşmış ve 200.000'den fazla haneye temiz enerji sağlamaktadır.\n\nTürkiye'nin yeşil enerji dönüşümüne öncülük eden EnerjiPlus, son beş yılda %340 büyüme kaydetmiş ve yenilenebilir enerji sektörünün en hızlı büyüyen şirketi unvanını taşımaktadır.",
                'is_verified'        => false,
                'video_id'           => $videoIds[3],
            ],
            // 5 - Üretim
            [
                'name'               => 'ProMetal Endüstriyel Üretim',
                'sector'             => 'Üretim',
                'city'               => 'Bursa',
                'country'            => 'Türkiye',
                'founded_year'       => 1998,
                'employee_count'     => '501-1000',
                'website_url'        => 'https://prometal.com.tr',
                'phone'              => '+90 (224) 555 05 05',
                'brands'             => 'ProMetal Auto, ProMetal Industrial, ProMetal Export',
                'contact_name'       => 'Mustafa Arslan',
                'contact_title'      => 'Yönetim Kurulu Başkanı',
                'contact_phone'      => '+90 (533) 555 05 05',
                'linkedin_url'       => 'https://linkedin.com/company/prometal',
                'facebook_url'       => 'https://facebook.com/prometaltr',
                'logo_path'          => 'https://placehold.co/200x200/64748b/ffffff?text=PM&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[4]}",
                'description'        => "ProMetal Endüstriyel Üretim, 1998'den bu yana Bursa'da otomotiv ve ağır sanayi sektörlerine yüksek kaliteli metal bileşen üretimi yapmaktadır. 650'den fazla çalışanı ve 75.000 m² kapalı alanıyla Türkiye'nin en büyük metal işleme tesislerinden birini işletmekteyiz.\n\nISO 9001, ISO 14001 ve IATF 16949 sertifikalarına sahip olan şirketimiz, Avrupa'nın en büyük otomotiv üreticilerine ihracat gerçekleştirmekte ve yıllık 2 milyon Euro'luk ihracat rakamına ulaşmaktadır.",
                'is_verified'        => true,
                'video_id'           => $videoIds[4],
            ],
            // 6 - Otomotiv
            [
                'name'               => 'AutoDrive Otomotiv Teknolojileri',
                'sector'             => 'Otomotiv',
                'city'               => 'Kocaeli',
                'country'            => 'Türkiye',
                'founded_year'       => 2018,
                'employee_count'     => '51-200',
                'website_url'        => 'https://autodrive.com.tr',
                'phone'              => '+90 (262) 555 06 06',
                'brands'             => 'AutoDrive EV, AutoDrive Connect, AutoDrive Parts',
                'contact_name'       => 'Serkan Yıldız',
                'contact_title'      => 'CTO & Kurucu',
                'contact_phone'      => '+90 (544) 555 06 06',
                'linkedin_url'       => 'https://linkedin.com/company/autodrivety',
                'twitter_url'        => 'https://x.com/autodrivetr',
                'instagram_url'      => 'https://instagram.com/autodrivetr',
                'youtube_channel_url'=> 'https://youtube.com/@autodrivetr',
                'logo_path'          => 'https://placehold.co/200x200/0f172a/ffffff?text=AD&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[5]}",
                'description'        => "AutoDrive Otomotiv Teknolojileri, elektrikli araç bileşenleri, akıllı otopark sistemleri ve araç bağlantı çözümleri geliştiren yenilikçi bir otomotiv teknolojisi şirketidir. Kocaeli'ndeki Ar-Ge merkezimizde 80 mühendis, geleceğin ulaşım teknolojilerini geliştirmektedir.\n\n2023 yılında Sanayi ve Teknoloji Bakanlığı tarafından 'Teknoloji Odaklı Sanayi Hamlesi' kapsamında desteklenen AutoDrive, yerli elektrikli araç ekosisteminin geliştirilmesinde kritik rol üstlenmektedir.",
                'is_verified'        => false,
                'video_id'           => $videoIds[5],
            ],
            // 7 - Perakende
            [
                'name'               => 'RetailNova Dijital Perakende',
                'sector'             => 'Perakende',
                'city'               => 'İstanbul',
                'country'            => 'Türkiye',
                'founded_year'       => 2019,
                'employee_count'     => '51-200',
                'website_url'        => 'https://retailnova.com.tr',
                'phone'              => '+90 (216) 555 07 07',
                'brands'             => 'ShopNova, NovaPos, NovaStock',
                'contact_name'       => 'Ayşe Özkan',
                'contact_title'      => 'CEO',
                'contact_phone'      => '+90 (505) 555 07 07',
                'linkedin_url'       => 'https://linkedin.com/company/retailnova',
                'instagram_url'      => 'https://instagram.com/retailnovatr',
                'facebook_url'       => 'https://facebook.com/retailnova',
                'logo_path'          => 'https://placehold.co/200x200/ef4444/ffffff?text=RN&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[6]}",
                'description'        => "RetailNova, perakende sektöründe dijital dönüşümü hızlandıran omnichannel satış platformları ve akıllı mağaza yönetim çözümleri geliştirmektedir. 1.200'den fazla perakende mağazasında aktif olarak kullanılan yazılımlarımız, stok yönetimi, müşteri deneyimi ve satış analitiği konularında sektöre yön vermektedir.\n\n2023 yılında B Serisi yatırım turunda 15 milyon dolar yatırım alan RetailNova, Orta Doğu ve Kuzey Afrika pazarlarına açılma hedefini sürdürmektedir.",
                'is_verified'        => true,
                'video_id'           => $videoIds[6],
            ],
            // 8 - Eğitim
            [
                'name'               => 'EduMaster Online Eğitim',
                'sector'             => 'Eğitim',
                'city'               => 'Ankara',
                'country'            => 'Türkiye',
                'founded_year'       => 2017,
                'employee_count'     => '51-200',
                'website_url'        => 'https://edumaster.com.tr',
                'phone'              => '+90 (312) 555 08 08',
                'brands'             => 'EduMaster K12, EduMaster Pro, EduMaster Corp',
                'contact_name'       => 'Prof. Dr. Hasan Aktaş',
                'contact_title'      => 'Kurucu & Akademik Direktör',
                'contact_phone'      => '+90 (535) 555 08 08',
                'linkedin_url'       => 'https://linkedin.com/company/edumastertr',
                'twitter_url'        => 'https://x.com/edumastertr',
                'instagram_url'      => 'https://instagram.com/edumastertr',
                'youtube_channel_url'=> 'https://youtube.com/@edumastertr',
                'logo_path'          => 'https://placehold.co/200x200/ec4899/ffffff?text=EM&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[7]}",
                'description'        => "EduMaster, K12'den kurumsal eğitime uzanan geniş yelpazede online öğrenme platformları sunan Türkiye'nin önde gelen eğitim teknolojisi şirketidir. 500.000'den fazla aktif öğrencisi ve 3.000'i aşkın sertifikalı eğitmeni bulunan platformumuz, Türkçe eğitim içeriğinde sektörün lideridir.\n\nMEB onaylı müfredatı ve yapay zeka destekli kişiselleştirilmiş öğrenme yolları ile EduMaster, Türk eğitim sisteminin dijital dönüşümüne katkı sağlamaktadır.",
                'is_verified'        => true,
                'video_id'           => $videoIds[7],
            ],
            // 9 - Gayrimenkul
            [
                'name'               => 'MetroPark Gayrimenkul Geliştirme',
                'sector'             => 'Gayrimenkul',
                'city'               => 'İstanbul',
                'country'            => 'Türkiye',
                'founded_year'       => 2005,
                'employee_count'     => '201-500',
                'website_url'        => 'https://metropark.com.tr',
                'phone'              => '+90 (212) 555 09 09',
                'brands'             => 'MetroPark Residence, MetroPark Office, MetroPark Plaza',
                'contact_name'       => 'Caner Güneş',
                'contact_title'      => 'Genel Müdür',
                'contact_phone'      => '+90 (531) 555 09 09',
                'linkedin_url'       => 'https://linkedin.com/company/metroparkrealty',
                'instagram_url'      => 'https://instagram.com/metroparktr',
                'facebook_url'       => 'https://facebook.com/metropark',
                'youtube_channel_url'=> 'https://youtube.com/@metropark',
                'logo_path'          => 'https://placehold.co/200x200/0891b2/ffffff?text=MP&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1486325212027-8081e485255e?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[8]}",
                'description'        => "MetroPark Gayrimenkul Geliştirme, 2005'ten bu yana İstanbul başta olmak üzere Türkiye'nin büyük şehirlerinde karma kullanımlı projeler, rezidanslar ve ofis kompleksleri geliştirmektedir. 20 yıllık deneyimiyle 45 projeyi başarıyla teslim eden şirketimiz, 8.500'den fazla bağımsız birimi hayata geçirmiştir.\n\nSürdürülebilir mimari anlayışı ve LEED sertifikalı projeleriyle çevre dostu gayrimenkul geliştirme alanında sektöre öncülük eden MetroPark, 2024 yılında üç yeni projeyle portföyünü genişletmektedir.",
                'is_verified'        => false,
                'video_id'           => $videoIds[8],
            ],
            // 10 - Medya
            [
                'name'               => 'MediaBlast Dijital Medya',
                'sector'             => 'Medya',
                'city'               => 'İstanbul',
                'country'            => 'Türkiye',
                'founded_year'       => 2013,
                'employee_count'     => '51-200',
                'website_url'        => 'https://mediablast.com.tr',
                'phone'              => '+90 (212) 555 10 10',
                'brands'             => 'MediaBlast Studio, BlastAds, ContentFlow',
                'contact_name'       => 'İrem Şahin',
                'contact_title'      => 'CEO & Creative Director',
                'contact_phone'      => '+90 (543) 555 10 10',
                'linkedin_url'       => 'https://linkedin.com/company/mediablasttr',
                'twitter_url'        => 'https://x.com/mediablasttr',
                'instagram_url'      => 'https://instagram.com/mediablasttr',
                'youtube_channel_url'=> 'https://youtube.com/@mediablast',
                'logo_path'          => 'https://placehold.co/200x200/8b5cf6/ffffff?text=MB&font=montserrat',
                'cover_image_path'   => 'https://images.unsplash.com/photo-1536240478700-b869ad10e128?w=1400&q=80',
                'main_video_url'     => "https://www.youtube.com/watch?v={$videoIds[9]}",
                'description'        => "MediaBlast Dijital Medya, markaların dijital dünyada ses getiren içerikler üretmesine yardımcı olan yaratıcı bir dijital medya ajansıdır. Türkiye'nin en büyük 50 markasından 30'una hizmet veren şirketimiz, video prodüksiyon, sosyal medya yönetimi ve dijital reklam alanlarında sektörün referans noktasıdır.\n\n2023 yılında 'En İyi Dijital Ajans' ve 'Yılın Video Kampanyası' ödüllerini kazanan MediaBlast, 120 kişilik yaratıcı ekibi ve son teknoloji prodüksiyon stüdyosuyla müşterilerine uçtan uca içerik çözümleri sunmaktadır.",
                'is_verified'        => true,
                'video_id'           => $videoIds[9],
            ],
        ];

        // İçerik (video + duyuru) verileri
        $contentData = [
            0 => [ // TechVision
                'videos' => [
                    ['type' => 'interview', 'title' => 'CEO Röportajı: Yapay Zekanın Geleceği ve TechVision\'ın Vizyonu', 'description' => 'CEO Ahmet Yılmaz, yapay zeka teknolojilerinin iş dünyasına etkisini ve TechVision\'ın 2025 yılı hedeflerini anlatıyor.'],
                    ['type' => 'culture', 'title' => 'TechVision\'da Çalışmak: Mühendislerimiz Anlatıyor', 'description' => '200+ kişilik ekibimizden mühendisler, TechVision\'daki çalışma kültürünü ve kariyer gelişim imkânlarını paylaşıyor.'],
                ],
                'announcements' => [
                    ['title' => 'TechVision Cloud 3.0 Platformu Lansmanı', 'description' => 'Yapay zeka entegrasyonu ve gelişmiş otomasyon özellikleriyle yeniden tasarlanan TechVision Cloud 3.0 bugün resmen hayata geçirildi. Yeni platform, müşterilerimize %40 daha hızlı işlem süresi ve %60 daha düşük operasyonel maliyet sunuyor.'],
                ],
            ],
            1 => [ // FinTechPro
                'videos' => [
                    ['type' => 'launch', 'title' => 'PayPro 2.0: Anlık Ödeme Deneyimini Yeniden Tanımlıyoruz', 'description' => 'PayPro 2.0\'ın tüm yeni özelliklerini ve Türkiye\'nin en hızlı ödeme altyapısını tanıtıyoruz.'],
                    ['type' => 'interview', 'title' => 'Türkiye\'de Fintech Ekosistemi: CEO Zeynep Kaya ile Röportaj', 'description' => 'Fintech sektörünün durumu, düzenleyici çerçeveler ve FinTechPro\'nun Orta Doğu genişlemesi hakkında detaylı bir röportaj.'],
                ],
                'announcements' => [
                    ['title' => 'Seri B Yatırım Turumuzu Başarıyla Tamamladık', 'description' => 'FinTechPro olarak, lider venture capital firmalarından oluşan bir konsorsiyumdan 20 milyon dolar değerinde Seri B yatırımı aldığımızı duyurmaktan mutluluk duyuyoruz. Bu yatırım, MENA pazarına açılma ve ürün portföyümüzü genişletme hedeflerimizi hızlandıracak.'],
                ],
            ],
            2 => [ // NovaMed
                'videos' => [
                    ['type' => 'video', 'title' => 'NovaHIS 5.0: Hastane Bilgi Sistemi Yeni Nesle Taşınıyor', 'description' => 'Bulut tabanlı hastane bilgi sistemimiz NovaHIS 5.0\'ın yeni modülleri ve yapay zeka destekli klinik karar destek özellikleri tanıtılıyor.'],
                    ['type' => 'culture', 'title' => 'NovaMed\'de Sağlık Teknolojisi Geliştirmek', 'description' => 'Doktor, mühendis ve ürün yöneticilerinden oluşan ekibimiz, sağlık teknolojisi geliştirmenin zorluklarını ve tatminini anlatıyor.'],
                ],
                'announcements' => [
                    ['title' => 'NovaMed Polonya ve Çekya\'da Distribütörlük Anlaşması İmzaladı', 'description' => 'Avrupa pazarındaki büyümemizin bir parçası olarak, Polonya\'daki MedTech Partners ve Çekya\'daki CzechMed Solutions ile distribütörlük anlaşmaları imzaladık. 2024 yılı sonuna kadar 50 Avrupa hastanesine ulaşmayı hedefliyoruz.'],
                ],
            ],
            3 => [ // EnerjiPlus
                'videos' => [
                    ['type' => 'video', 'title' => 'Güneş Enerjisi Tesisimizin İnşaatı Tamamlandı: 200 MW Kapasite', 'description' => 'Konya\'da tamamlanan 200 MW kapasiteli güneş enerjisi santralimizin yapım sürecini ve çevresel etkilerini belgeledik.'],
                    ['type' => 'launch', 'title' => 'EnerjiDepo: Türkiye\'nin En Büyük Enerji Depolama Çözümü', 'description' => 'Endüstriyel enerji depolama çözümü EnerjiDepo\'nun lansmanını gerçekleştirdik. Ürün saatte 500 MWh enerji depolama kapasitesiyle sektörde devrim yaratacak.'],
                ],
                'announcements' => [
                    ['title' => 'Enerji Dönüşüm Yatırımlarımız 1 Milyar TL\'yi Geçti', 'description' => '2024 yılının ilk çeyreğinde gerçekleştirdiğimiz yatırımlarla toplam yatırım portföyümüz 1 milyar TL sınırını aştı. Bu yatırımlar kapsamında Ege ve Akdeniz bölgelerinde 5 yeni güneş enerjisi santrali kurulumuna başlanmıştır.'],
                ],
            ],
            4 => [ // ProMetal
                'videos' => [
                    ['type' => 'video', 'title' => 'ProMetal Üretim Tesisi Turu: 75.000 m² Endüstriyel Mükemmellik', 'description' => 'Bursa\'daki ana üretim tesisimizin sanal turuyla CNC işleme merkezlerimizi, kalite kontrol hatlarımızı ve otomasyona geçiş sürecimizi keşfedin.'],
                    ['type' => 'interview', 'title' => 'Türk Otomotiv Sanayiinde 25 Yıl: Mustafa Arslan ile Söyleşi', 'description' => 'Yönetim Kurulu Başkanımız Mustafa Arslan, Türk metal sektörünün dünü, bugünü ve geleceğini aktarıyor.'],
                ],
                'announcements' => [
                    ['title' => 'BMW Group ile 3 Yıllık Tedarik Anlaşması Yenilendi', 'description' => 'BMW Group Türkiye ile mevcut tedarik anlaşmamızı 3 yıl daha uzattık. Anlaşma kapsamında yıllık 850.000 adet elektrik motoru bileşeni ve 1,2 milyon adet şasi parçası tedarik edeceğiz.'],
                ],
            ],
            5 => [ // AutoDrive
                'videos' => [
                    ['type' => 'launch', 'title' => 'AutoDrive EV Kit: Yerli Elektrik Araç Dönüşüm Sistemi Lansman', 'description' => 'Mevcut içten yanmalı araçları elektrikli araca dönüştüren yerli çözümümüz AutoDrive EV Kit\'i tanıtıyoruz. Türkiye\'de üretilen ilk araç dönüşüm kiti!'],
                    ['type' => 'culture', 'title' => 'AutoDrive Ar-Ge Merkezi: Geleceğin Araçlarını Tasarlıyoruz', 'description' => 'Kocaeli\'ndeki Ar-Ge merkezimizde otomotiv mühendisleri, elektrik sistemleri uzmanları ve yazılım geliştiricilerden oluşan ekibimizi tanıyın.'],
                ],
                'announcements' => [
                    ['title' => 'TOGG ile Teknoloji Ortaklığı Kuruyoruz', 'description' => 'Türkiye\'nin yerli otomobili TOGG ile stratejik teknoloji ortaklığı kurduğumuzu duyurmaktan büyük mutluluk duyuyoruz. Bu ortaklık kapsamında akıllı bağlantı sistemleri ve enerji yönetim yazılımları geliştireceğiz.'],
                ],
            ],
            6 => [ // RetailNova
                'videos' => [
                    ['type' => 'video', 'title' => 'RetailNova Platform Demo: Omnichannel Perakende Yönetimi', 'description' => 'Tek ekrandan tüm kanallarınızı yönetin. RetailNova\'nın omnichannel satış platformunun canlı demosunu izleyin.'],
                    ['type' => 'interview', 'title' => 'Perakendede Dijital Devrim: CEO Ayşe Özkan Anlatıyor', 'description' => 'Türkiye perakende sektörünün dijital dönüşüm yolculuğu ve RetailNova\'nın bu dönüşümdeki rolü üzerine kapsamlı bir röportaj.'],
                ],
                'announcements' => [
                    ['title' => 'UAE ve Suudi Arabistan Pazarlarına Giriş Yapıyoruz', 'description' => 'Ortadoğu\'nun iki büyük pazarına eş zamanlı giriş yapıyoruz! Dubai ve Riyad\'daki yerel distribütörlerimizle imzalanan anlaşmalar kapsamında, bölgedeki 200\'den fazla perakende zincirine RetailNova çözümlerini sunmaya başlıyoruz.'],
                ],
            ],
            7 => [ // EduMaster
                'videos' => [
                    ['type' => 'video', 'title' => 'EduMaster AI: Kişiselleştirilmiş Öğrenmenin Geleceği', 'description' => 'Yapay zeka destekli öğrenme yolları ve adaptif içerik sistemiyle her öğrencinin kendi hızında öğrenmesini nasıl sağladığımızı anlatıyoruz.'],
                    ['type' => 'culture', 'title' => 'EduMaster\'da Çalışmak: Eğitim Teknolojisine Tutkuyla Bağlı Bir Ekip', 'description' => 'Öğretmenler, mühendisler ve içerik üreticilerinden oluşan ekibimiz, Türk eğitimine katkı sağlama motivasyonlarını paylaşıyor.'],
                ],
                'announcements' => [
                    ['title' => 'MEB Onaylı Yeni K12 Müfredatımız Yayında', 'description' => 'Milli Eğitim Bakanlığı\'nın onayıyla hayata geçen yeni K12 müfredatımız, 1. sınıftan 12. sınıfa kadar tüm dersler için 10.000\'den fazla interaktif içerik sunuyor. İlk hafta 150.000 öğrenci platforma kaydoldu.'],
                ],
            ],
            8 => [ // MetroPark
                'videos' => [
                    ['type' => 'video', 'title' => 'MetroPark Levent Residence: Şehrin Kalbinde Yaşam', 'description' => 'İstanbul Levent\'teki yeni konut projemizin 3D tur videosunu izleyin. 320 daire, sosyal tesisler ve yeşil alanlarla tasarlanmış bu proje, şehir yaşamını yeniden tanımlıyor.'],
                    ['type' => 'launch', 'title' => 'MetroPark Technopark Ofis Projesi Satışa Çıktı', 'description' => 'Teknoloji şirketlerine özel tasarlanmış, LEED Altın sertifikalı MetroPark Technopark ofis projemiz resmi olarak satışa çıktı.'],
                ],
                'announcements' => [
                    ['title' => 'MetroPark Ankara\'da İlk Projesiyle Başkent\'e Açılıyor', 'description' => 'İstanbul\'un ardından Ankara pazarına giriyoruz. Çankaya ilçesinde hayata geçirilecek MetroPark Ankara Residence projesi, 450 konut birimi ve 30.000 m² ticari alan ile 2026 yılında teslim edilecek.'],
                ],
            ],
            9 => [ // MediaBlast
                'videos' => [
                    ['type' => 'video', 'title' => 'MediaBlast 2023 Showreel: En İyi İşlerimizden Seçkiler', 'description' => 'Bu yıl hayata geçirdiğimiz en dikkat çekici kampanyalar, marka filmleri ve dijital içeriklerden oluşan yıllık showreelimizi izleyin.'],
                    ['type' => 'culture', 'title' => 'MediaBlast Studio: Yaratıcılığın Merkezine Yolculuk', 'description' => 'Beşiktaş\'taki 2000 m² stüdyomuz, post-prodüksiyon tesislerimiz ve yaratıcı ekibimizi yakından tanıyın.'],
                ],
                'announcements' => [
                    ['title' => 'Cannes Lions 2024\'te 3 Bronz Aslan Kazandık', 'description' => 'Dünyanın en prestijli reklam festivali Cannes Lions\'ta bu yıl 3 Bronz Aslan ödülü kazandık. "Doğanın Sesi" ve "Dijital Köprü" kampanyalarımız iklim değişikliği ve dijital kapsayıcılık kategorilerinde ödüle değer görüldü.'],
                ],
            ],
        ];

        foreach ($companies as $index => $companyData) {
            $sectorName = $companyData['sector'];
            $sectorId   = $sectors[$sectorName] ?? null;
            $videoId    = $companyData['video_id'];

            $company = Company::create([
                'user_id'            => null,
                'sector_id'          => $sectorId,
                'name'               => $companyData['name'],
                'slug'               => \Illuminate\Support\Str::slug($companyData['name']),
                'logo_path'          => $companyData['logo_path'],
                'cover_image_path'   => $companyData['cover_image_path'],
                'country'            => $companyData['country'],
                'city'               => $companyData['city'],
                'founded_year'       => $companyData['founded_year'],
                'description'        => $companyData['description'],
                'website_url'        => $companyData['website_url'],
                'phone'              => $companyData['phone'],
                'employee_count'     => $companyData['employee_count'],
                'brands'             => $companyData['brands'],
                'contact_name'       => $companyData['contact_name'],
                'contact_title'      => $companyData['contact_title'],
                'contact_phone'      => $companyData['contact_phone'],
                'main_video_url'     => $companyData['main_video_url'],
                'linkedin_url'       => $companyData['linkedin_url'] ?? null,
                'twitter_url'        => $companyData['twitter_url'] ?? null,
                'instagram_url'      => $companyData['instagram_url'] ?? null,
                'facebook_url'       => $companyData['facebook_url'] ?? null,
                'youtube_channel_url'=> $companyData['youtube_channel_url'] ?? null,
                'is_verified'        => $companyData['is_verified'],
                'is_approved'        => true,
            ]);

            $publishBase = now()->subDays(rand(30, 180));
            $thumbBase   = "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";

            // Videolar
            foreach ($contentData[$index]['videos'] as $vIdx => $video) {
                Content::create([
                    'company_id'    => $company->id,
                    'type'          => $video['type'],
                    'title'         => $video['title'],
                    'description'   => $video['description'],
                    'video_url'     => "https://www.youtube.com/watch?v={$videoId}",
                    'thumbnail_url' => $thumbBase,
                    'published_at'  => $publishBase->copy()->subDays($vIdx * 15),
                ]);
            }

            // Duyurular
            foreach ($contentData[$index]['announcements'] as $aIdx => $ann) {
                Content::create([
                    'company_id'    => $company->id,
                    'type'          => 'announcement',
                    'title'         => $ann['title'],
                    'description'   => $ann['description'],
                    'video_url'     => null,
                    'thumbnail_url' => null,
                    'published_at'  => $publishBase->copy()->subDays($aIdx * 10 + 5),
                ]);
            }
        }

        $this->command->info('✓ 10 şirket, 20 video ve 10 duyuru başarıyla oluşturuldu!');
    }
}
