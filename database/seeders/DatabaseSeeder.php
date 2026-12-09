<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\LegalDocument;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Meltech',
                'email' => 'meltechsolusindo@gmail.com',
                'password' => Hash::make('12345'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'CV. Meltech Solusindo',
                'tagline' => 'Desain, Maintenance & Repair, Installation Mekanikal Elektrikal',
                'about' => 'MELTECH SOLUSINDO merupakan perusahaan jasa yang memberikan pelayanan terintegrasi dalam bidang Mekanikal Elektrikal, mulai dari disain/perancangan, pelaksanaan/instalasi, pemeliharaan dan perawatan. Meltech Solusindo mulai dirintis pada tahun 2002. Meltech Solusindo mempunyai tenaga ahli dan staf yang berpengalaman dan berkualitas dalam bidang mekanikal elektrikal untuk berbagai macam gedung perkantoran, perguruan tinggi, rumah sakit, hotel, laboratorium, pusat perbelanjaan dan lain lain. Perusahaan kami juga melakukan kerjasama dengan beberapa konsultan dalam rangka menyempurnakan dan mengembangkan kemampuan, keahlian dan alih teknologi.',
                'vision' => 'Menjadi perusahaan yang tangguh dan unggul yang memberikan pelayanan terintegrasi dalam bidang mekanikal elektrikal.',
                'mission' => 'Memberikan pelayanan terintegrasi dalam bidang mekanikal elektrikal mulai dari disain, instalasi, perawatan dan perbaikan.',
                'founded_year' => 2002,
                'address' => 'JL. Pasir Luhur, Mendiro RT 04, RW 26 Sukoharjo, Ngaglik, Sleman, Yogyakarta',
                'phone' => '0274-2860-071',
                'whatsapp' => '6281228600710',
                'email' => 'meltechsolusindo@gmail.com',
                'website' => 'www.meltechsolusindo.com',
                'logo' => 'uploads/company/logo.png',
                'hero_image' => 'uploads/company/hero.jpg',
                'about_image' => 'uploads/company/about.jpg',
                'org_image' => 'uploads/company/struktur.png',
                'bank' => 'Mandiri, Kantor Cabang Pembantu UII No. rek. 137-00-1104465-4 Atas Nama : CV. Meltech Solusindo',
                'socials' => [
                    'facebook' => '',
                    'instagram' => '',
                    'linkedin' => '',
                    'youtube' => '',
                ],
                'maps_embed' => 'https://www.google.com/maps?q=JL.+Pasir+Luhur+Mendiro+Sukoharjo+Ngaglik+Sleman+Yogyakarta&output=embed',
            ]
        );

        $desain = Category::updateOrCreate(
            ['slug' => 'desain'],
            ['name' => 'Desain', 'description' => 'Perancangan dan desain sistem mekanikal elektrikal.', 'sort' => 1]
        );

        $pelaksanaan = Category::updateOrCreate(
            ['slug' => 'pelaksanaan'],
            ['name' => 'Pelaksanaan', 'description' => 'Instalasi dan pelaksanaan pekerjaan mekanikal elektrikal.', 'sort' => 2]
        );

        $designProjects = [
            'Gedung Kuliah FTI UII', 'Gedung Perpustakaan UII', 'Gedung Fakultas Hukum UII (Jl. Taman Siswa)',
            'Gedung Lab Kedokteran UII', 'Pertamina Tower FEB UGM', 'Gedung Kuliah FK UGM',
            'Gedung Pascasarjana FMIPA UGM', 'Gedung Kuliah Filsafat UGM', 'Gedung Kuliah dan Lab FK UNS',
            'Gedung Kuliah dan Lab Anatomi Unwahas Semarang', 'Gedung Politeknik Negeri Indramayu (Poindra)',
            'Gedung Politeknik Kesehatan Mataram (Poltekkes)', 'RSA UGM Tahap III', 'RSUD Dr. Wahidin Mojokerto',
            'RSUD Kota Yogyakarta (Ranap VIP dan Kelas III)', 'RSUD Tidar Magelang (IGD, Ranap VIP)',
            'RSJ Soeroyo Magelang', 'RSJ Ghrasia Yogyakarta', 'RS Hidayatullah Yogyakarta',
            'RS Mulia Hati Wonogiri', 'RS Harapan Ibu Purbalingga', 'RS Carmon Medika Purbalingga',
            'RSI Klaten', 'RS Gladiol Magelang',
        ];

        $implementationProjects = [
            'Gedung Perpustakaan UII', 'Gedung Lab Kedokteran UII', 'Gedung Fakultas MIPA UII',
            'Islamic Center / Masjid UAD', 'Gedung Kuliah PAUD Kampus 4', 'Gedung Lab dan Ruang Dosen Kampus 3 UAD',
            'Hatchery Januputro', 'Breading 1, 2, 3 Januputro', 'Pasar Raya Januputro Klaten',
            'Pasar Raya Januputro Sleman', 'Power House TM-TR MIPA UII', 'Hydrant & Sprinkle Hotel Zodiak',
            'Hydrant & Sprinkle Hotel The Cube', 'Hotel Arrayan', 'Hotel Grand Rohan Jogja',
            'Hotel Amaranta Prambanan', 'Hotel Swiss Bell Bandara Kulonprogo', 'Fakultas Hukum UII',
            'Fakultas Ilmu Agama Islam UII', 'Kampus UNY Gunung Kidul',
        ];

        foreach ($designProjects as $index => $title) {
            Portfolio::updateOrCreate(
                ['category_id' => $desain->id, 'title' => $title],
                ['is_featured' => $index < 6, 'sort' => $index + 1]
            );
        }

        foreach ($implementationProjects as $index => $title) {
            Portfolio::updateOrCreate(
                ['category_id' => $pelaksanaan->id, 'title' => $title],
                ['is_featured' => $index < 6, 'sort' => $index + 1]
            );
        }

        $products = [
            ['name' => 'Daikin', 'brand' => 'Daikin', 'image' => 'uploads/products/daikin.png', 'specifications' => 'Schneider, ABB (Peralatan Distribusi Listrik / MCB, MCCB, ACB)', 'description' => 'Authorized dealer solusi tata udara dan distribusi listrik untuk kebutuhan komersial dan industri.'],
            ['name' => 'Pralon', 'brand' => 'Pralon', 'image' => 'uploads/products/pralon.png', 'specifications' => 'Pipa PVC Pralon, Rucika (Conduit, Pipa AW, D, HDPE)', 'description' => 'Penyedia pipa dan perlengkapan plumbing berkualitas untuk instalasi air bersih dan air kotor.'],
            ['name' => 'Rifeng', 'brand' => 'Rifeng', 'image' => 'uploads/products/rifeng.png', 'specifications' => 'Air Conditioning "Daikin, Gree"', 'description' => 'Solusi sistem pendingin ruangan dengan produk terpercaya dan layanan purna jual.'],
            ['name' => 'CCTV Vivotek & Hikvision', 'brand' => 'Vivotek, Hikvision', 'image' => 'uploads/products/pipa.png', 'specifications' => 'CCTV "Vivotek, HIKVISION"', 'description' => 'Sistem pengawasan dan keamanan terintegrasi untuk gedung, kampus, dan fasilitas publik.'],
            ['name' => 'HixVision', 'brand' => 'Panasonic, Transtel, Sangoma, Ericsson LG', 'image' => 'uploads/products/cctv.png', 'specifications' => 'Telepon / PABX Panasonic, Transtel, Sangoma, Ericsson LG', 'description' => 'Sistem komunikasi suara dan PABX untuk perkantoran dan institusi.'],
            ['name' => 'Protector', 'brand' => 'Protector', 'image' => 'uploads/products/protector.png', 'specifications' => 'Fire Protection Protector (alarm, perlengkapan hydrant, APAR)', 'description' => 'Perlindungan kebakaran lengkap mulai dari alarm, hydrant, hingga APAR.'],
            ['name' => 'Rheem', 'brand' => 'Rheem', 'image' => 'uploads/products/pabx.png', 'specifications' => 'Water Heater "Rheem"', 'description' => 'Pemanas air berkualitas untuk hotel, rumah sakit, dan hunian.'],
        ];

        foreach ($products as $index => $product) {
            Product::updateOrCreate(
                ['name' => $product['name']],
                $product + [
                    'is_active' => true,
                    'is_featured' => $index < 4,
                    'sort' => $index + 1,
                ]
            );
        }

        $projects = [
            ['title' => 'Hotel Swiss Bell Bandara Kulonprogo', 'image' => 'uploads/projects/hotel-swiss-bell.png', 'sector' => 'Hotel', 'description' => 'Hotel Swiss Bell Bandara Kulonprogo.'],
            ['title' => 'Hotel Amaranta Prambanan', 'image' => 'uploads/projects/hotel-amaranta.png', 'sector' => 'Hotel', 'description' => 'Hotel Amaranta Prambanan.'],
            ['title' => 'Universitas Negeri Yogyakarta Kampus Gunung Kidul', 'image' => 'uploads/projects/uny-gunungkidul.png', 'sector' => 'Pendidikan', 'description' => 'Universitas Negeri Yogyakarta Kampus Gunung Kidul.'],
            ['title' => 'Fakultas Ilmu Agama Islam Universitas Islam Indonesia', 'image' => 'uploads/projects/uii-aii.png', 'sector' => 'Pendidikan', 'description' => 'Fakultas Ilmu Agama Islam Universitas Islam Indonesia.'],
            ['title' => 'Gedung Fakultas Hukum Universitas Islam Indonesia', 'image' => 'uploads/projects/uii-hukum.png', 'sector' => 'Pendidikan', 'description' => 'Gedung Fakultas Hukum Universitas Islam Indonesia.'],
        ];

        foreach ($projects as $index => $project) {
            Project::updateOrCreate(
                ['title' => $project['title']],
                $project + [
                    'is_published' => true,
                    'is_featured' => true,
                    'sort' => $index + 1,
                ]
            );
        }

        $services = [
            [
                'title' => 'Ventilation & Air Conditioning (HVAC/Tata Udara)',
                'icon' => 'pi pi-sun',
                'short_description' => 'Perancangan dan instalasi sistem tata udara yang efisien.',
                'items' => [],
            ],
            [
                'title' => 'Plumbing',
                'icon' => 'pi pi-filter',
                'short_description' => 'Sistem air bersih, air panas, air kotor dan pengolahan limbah.',
                'items' => [
                    'Sistem air bersih dingin',
                    'Sistem air bersih panas',
                    'Sistem air kotor, air bekas & Instalasi Pengolah Limbah (IPAL)',
                ],
            ],
            [
                'title' => 'Fire Fighting (Pemadam Kebakaran)',
                'icon' => 'pi pi-exclamation-triangle',
                'short_description' => 'Proteksi kebakaran menyeluruh untuk keselamatan gedung.',
                'items' => [
                    'Pompa kebakaran dan pemipaannya',
                    'Hydrant dan Sprinkle',
                    'Pemadam api ringan / APAR (Fire Extinguisher)',
                ],
            ],
            [
                'title' => 'Vertical Transportation (Transportasi Dalam Gedung)',
                'icon' => 'pi pi-arrows-v',
                'short_description' => 'Solusi transportasi vertikal gedung yang aman.',
                'items' => [
                    'Passenger Lift (lift penumpang)',
                    'Bed Elevator',
                    'Escalator (tangga berjalan)',
                ],
            ],
            [
                'title' => 'Electrical',
                'icon' => 'pi pi-bolt',
                'short_description' => 'Sistem kelistrikan gedung dari sumber daya hingga distribusi.',
                'items' => [
                    'Sumber daya listrik PLN tegangan menengah (15KV), kubikal, trafo',
                    'Sumber daya listrik PLN tegangan rendah 400/230 V',
                    'Sumber daya listrik cadangan diesel generating set 400/230 V / UPS System',
                    'Panel utama tegangan rendah, LVMDP',
                    'Distribusi daya ke beban listrik',
                    'Penerangan umum (general lighting) dan penerangan darurat (emergency lighting dan exit light)',
                    'Penerangan luar bangunan',
                    'Kotak-kontak biasa (KKB) dan power outlet',
                    'Grounding',
                    'Penangkal petir bangunan',
                ],
            ],
            [
                'title' => 'Communication & Control (Electronic)',
                'icon' => 'pi pi-wifi',
                'short_description' => 'Sistem komunikasi, kontrol, dan keamanan elektronik.',
                'items' => [
                    'Deteksi Kebakaran (Fire Detection System)',
                    'Tata Suara (Sound System)',
                    'Telepon / PABX',
                    'MATV',
                    'CCTV',
                    'Nurse Call',
                ],
            ],
            [
                'title' => 'Medical Gas',
                'icon' => 'pi pi-heart',
                'short_description' => 'Instalasi gas medis untuk fasilitas kesehatan.',
                'items' => [
                    'Central Gas oksigen, Nitrogen, Vacuum, Compressed air',
                    'Pemipaan Central Gas',
                    'Outlet Gas Medis',
                ],
            ],
        ];

        foreach ($services as $index => $service) {
            $items = $service['items'];
            unset($service['items']);

            $record = Service::updateOrCreate(
                ['title' => $service['title']],
                $service + ['is_active' => true, 'sort' => $index + 1]
            );

            $record->items()->delete();
            foreach ($items as $itemIndex => $item) {
                $record->items()->create(['name' => $item, 'sort' => $itemIndex + 1]);
            }
        }

        $testimonials = [
            'MELTECH SOLUSINDO merupakan perusahaan jasa yang memberikan pelayanan terintegrasi dalam bidang Mekanikal Elektrikal, mulai dari disain/perancangan, pelaksanaan/instalasi, pemeliharaan dan perawatan.',
            'Meltech Solusindo mulai dirintis pada tahun 2002 yang mempunyai tenaga ahli dan staf yang berpengalaman dan berkualitas dalam bidang mekanikal elektrikal untuk berbagai macam gedung perkantoran, perguruan tinggi, rumah sakit, hotel, laboratorium, pusat perbelanjaan dan lain lain.',
            'Perusahaan kami juga melakukan kerjasama dengan beberapa konsultan dalam rangka menyempurnakan dan mengembangkan kemampuan, keahlian dan alih teknologi.',
        ];

        foreach ($testimonials as $index => $message) {
            Testimonial::updateOrCreate(
                ['name' => 'Widodo', 'message' => $message],
                ['role' => 'Customer', 'rating' => 5, 'is_active' => true, 'sort' => $index + 1]
            );
        }

        $legalDocuments = [
            ['title' => 'Nomor Induk Berusaha (NIB)', 'number' => '9120001110923', 'icon' => 'pi pi-id-card', 'description' => 'Tanggal 02 Januari 2019'],
            ['title' => 'Izin Usaha Jasa Konstruksi', 'number' => 'KBLI 42212, 42213', 'icon' => 'pi pi-building', 'description' => 'Tanggal 02 Januari 2019'],
            ['title' => 'Izin Usaha Perdagangan', 'number' => 'KBLI 47793, 47726', 'icon' => 'pi pi-shopping-cart', 'description' => 'Tanggal 02 Januari 2019'],
            ['title' => 'Tanda Daftar Perusahaan', 'number' => '120234703913', 'icon' => 'pi pi-file', 'description' => 'Pencatatan pendaftaran perusahaan'],
            ['title' => 'Surat Keterangan Terdaftar', 'number' => 'PEM-0001416ER/WPJ.23/KP.0103/2013', 'icon' => 'pi pi-verified', 'description' => 'Surat keterangan terdaftar pajak'],
            ['title' => 'Akte Pendirian', 'number' => 'Yuli Iswadi, SH', 'icon' => 'pi pi-file-edit', 'description' => 'NPWP Badan Usaha 31.682.547.0.542.000'],
        ];

        foreach ($legalDocuments as $index => $document) {
            LegalDocument::updateOrCreate(
                ['title' => $document['title']],
                $document + ['sort' => $index + 1]
            );
        }

        $this->call(OrganizationMemberSeeder::class);
    }
}
