<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\BlogCategory;
use App\Models\Partner;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class BlogTestimonialPartnerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Blog Categories
        $categoriesData = [
            [
                'name' => [
                    'en' => 'Foreign Investment & Corporate Law',
                    'id' => 'Investasi Asing & Hukum Korporasi',
                    'pt' => 'Investimento Estrangeiro e Direito Societário',
                    'tet' => 'Investimentu Estranjeiru no Direitu Korporativu',
                ],
                'slug' => 'foreign-investment-corporate-law',
                'description' => [
                    'en' => 'Regulatory guidelines, foreign investment permits, SERVE company registration, and governance.',
                    'id' => 'Pedoman regulasi, izin investasi asing, pendaftaran perusahaan di SERVE, dan tata kelola.',
                    'pt' => 'Diretrizes regulatórias, autorizações de investimento, registo de empresas no SERVE e governação.',
                    'tet' => 'Mata-dalan regulatóriu, lisensa investimentu estranjeiru, rejistu kompañia iha SERVE, no governasaun.',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => [
                    'en' => 'Litigation & Commercial Dispute Resolution',
                    'id' => 'Litigasi & Penyelesaian Sengketa Komersial',
                    'pt' => 'Contencioso e Resolução de Litígios Comerciais',
                    'tet' => 'Litígiu no Rezolusaun Disputa Komersiál',
                ],
                'slug' => 'litigation-dispute-resolution',
                'description' => [
                    'en' => 'Court representation, arbitration proceedings, contractual enforcement, and mediation in Dili.',
                    'id' => 'Representasi pengadilan, proses arbitrase, penegakan kontrak, dan mediasi di Dili.',
                    'pt' => 'Representação judicial, processos arbitrais, execução contratual e mediação em Díli.',
                    'tet' => 'Reprezentasaun tribunál, prosesu arbitrajen, ezekusaun kontratu, no mediasaun iha Dili.',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => [
                    'en' => 'Land, Property & Real Estate Law',
                    'id' => 'Hukum Pertanahan & Properti',
                    'pt' => 'Direito Imobiliário e Propriedade de Terras',
                    'tet' => 'Direitu Rai no Propriedade Imobiliária',
                ],
                'slug' => 'land-property-real-estate',
                'description' => [
                    'en' => 'Land title verification, long-term commercial leases, concession agreements, and property due diligence.',
                    'id' => 'Verifikasi hak atas tanah, sewa komersial jangka panjang, perjanjian konsesi, dan uji tuntas.',
                    'pt' => 'Verificação de títulos fundiários, arrendamentos comerciais de longo prazo e auditoria imobiliária.',
                    'tet' => 'Verifikasaun títulu rai, alugér komersiál prazu naruk, akordu konsesaun, no audítoria rai.',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => [
                    'en' => 'Banking, Finance & Tax Compliance',
                    'id' => 'Perbankan, Keuangan & Kepatuhan Pajak',
                    'pt' => 'Banca, Finanças e Conformidade Fiscal',
                    'tet' => 'Banka, Finansas no Kumprimentu Fiskál',
                ],
                'slug' => 'banking-finance-tax-law',
                'description' => [
                    'en' => 'Timor-Leste tax structuring, withholding taxes, cross-border financing, and loan security documentation.',
                    'id' => 'Strukturisasi pajak Timor-Leste, pemotongan pajak, pembiayaan lintas batas, dan agunan kredit.',
                    'pt' => 'Estruturação fiscal em Timor-Leste, retenções na fonte, financiamento transfronteiriço e garantias.',
                    'tet' => 'Estruturasaun impostu Timor-Leste, retensaun impostu, finansiamentu liur rai, no dokumentasaun garantia.',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => [
                    'en' => 'Labor, Employment & Immigration',
                    'id' => 'Ketenagakerjaan & Imigrasi',
                    'pt' => 'Trabalho, Emprego e Imigração',
                    'tet' => 'Traballu, Empregu no Imigrasaun',
                ],
                'slug' => 'labor-employment-immigration',
                'description' => [
                    'en' => 'Employment contracts, work visas, SEFOPE labor compliance, and expatriate residency permits.',
                    'id' => 'Kontrak kerja, visa kerja, kepatuhan ketenagakerjaan SEFOPE, dan izin tinggal ekspatriat.',
                    'pt' => 'Contratos de trabalho, vistos de trabalho, conformidade laboral na SEFOPE e autorizações de residência.',
                    'tet' => 'Kontratu serbisu, vistu serbisu, kumprimentu traballu SEFOPE, no lisensa rezidénsia ba estranjeiru.',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $cData) {
            $cat = BlogCategory::updateOrCreate(
                ['slug' => $cData['slug']],
                $cData
            );
            $categoryMap[$cData['slug']] = $cat->id;
        }

        // 2. Link existing articles to categories
        $articles = Article::all();
        if ($articles->count() > 0) {
            $catIds = array_values($categoryMap);
            foreach ($articles as $index => $art) {
                $art->blog_category_id = $catIds[$index % count($catIds)];
                $art->save();
            }
        }

        // 3. Seed Testimonials
        $testimonialsData = [
            [
                'client_name' => 'Marcus Aurelius Vance',
                'client_company' => 'Pacific Rim Mineral Resources Ltd.',
                'client_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop',
                'client_position' => [
                    'en' => 'Managing Director & Lead Investor',
                    'id' => 'Direktur Utama & Investor Utama',
                    'pt' => 'Diretor-Geral e Investidor Principal',
                    'tet' => 'Diretór Jerál no Investidór Prinsipál',
                ],
                'content' => [
                    'en' => 'Genny Legal Office provided unmatched clarity and strategic insight when establishing our foreign investment vehicle in Dili. Dr. Eugenia Brandao and her team navigated SERVE registration and TradeInvest requirements with surgical precision.',
                    'id' => 'Genny Legal Office memberikan kejelasan dan wawasan strategis tak tertandingi saat mendirikan entitas investasi asing kami di Dili. Dr. Eugenia Brandao dan tim menyelesaikan registrasi SERVE dan TradeInvest dengan sangat presisi.',
                    'pt' => 'O Genny Legal Office proporcionou uma clareza e visão estratégica inigualáveis ao constituirmos a nossa entidade de investimento em Díli. A equipa assegurou o registo no SERVE e no TradeInvest com rigor irrepreensível.',
                    'tet' => 'Eskritóriu Genny Legal fó matadalan no vizaun estratéjiku ne\'ebé di\'ak tebes bainhira ami harii entidade investimentu iha Dili. Ekipa lidera husi Dr. Eugenia rezolve rejistu SERVE no TradeInvest ho loloos tebes.',
                ],
                'rating' => 5,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'Maria Helena da Costa',
                'client_company' => 'Dili Commercial Ventures S.A.',
                'client_avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop',
                'client_position' => [
                    'en' => 'Chief Financial Officer',
                    'id' => 'Direktur Keuangan (CFO)',
                    'pt' => 'Diretora Financeira (CFO)',
                    'tet' => 'Diretora Finanseira (CFO)',
                ],
                'content' => [
                    'en' => 'For complex commercial leasing and statutory tax structuring in Timor-Leste, Genny Legal is our trusted counsel. Their bilingual documentation in Portuguese, English, and Tetum eliminated all cross-border misunderstandings.',
                    'id' => 'Untuk penyewaan komersial yang kompleks dan penataan kepatuhan pajak di Timor-Leste, Genny Legal adalah penasihat terpercaya kami. Dokumentasi multibahasa mereka menghapus segala risiko kesalahpahaman.',
                    'pt' => 'Para arrendamentos comerciais complexos e conformidade fiscal em Timor-Leste, o Genny Legal é o nosso consultor de total confiança. O domínio trilingue em português, inglês e tétum garantiu total segurança jurídica.',
                    'tet' => 'Ba alugér komersiál ne\'ebé komplikadu no kumprimentu fiskál iha Timor-Leste, Genny Legal mak ami-nia advogadu konfiadu. Dokumentasaun lian tolu (Tetum, Portugés, Inglés) asegura seguransa legál totál.',
                ],
                'rating' => 5,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'Liam Alexander Thorne',
                'client_company' => 'Sunrise Energy & Infrastructure Corp.',
                'client_avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop',
                'client_position' => [
                    'en' => 'Regional Counsel - Asia Pacific',
                    'id' => 'Penasihat Hukum Regional - Asia Pasifik',
                    'pt' => 'Consultor Jurídico Regional - Ásia-Pacífico',
                    'tet' => 'Konsellu Jurídiku Rejionál - Ázia-Pasífiku',
                ],
                'content' => [
                    'en' => 'Their litigation and contract enforcement capabilities in the Dili District Court are outstanding. The advocacy is tenacious, highly professional, and grounded in profound knowledge of both civil law and customary legal nuances.',
                    'id' => 'Kemampuan litigasi dan penegakan kontrak mereka di Pengadilan Distrik Dili sangat luar biasa. Advokasinya gigih, sangat profesional, dan berakar pada pemahaman hukum perdata yang mendalam.',
                    'pt' => 'A capacidade contenciosa e de execução de contratos no Tribunal Distrital de Díli é verdadeiramente excecional. O patrocínio judiciário é combativo, altamente profissional e alicerçado num domínio profundo do direito civil.',
                    'tet' => 'Kapasidade litígiu no ezekusaun kontratu iha Tribunál Distritál Dili di\'ak tebes. Sira-nia advokasia forte, profisionál tebes, no bazeia ba kompreensaun kle\'an kona-ba direitu sivíl.',
                ],
                'rating' => 5,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'client_name' => 'Senhor Antonio Soares',
                'client_company' => 'Timor Agro-Export Syndicate',
                'client_avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?q=80&w=200&auto=format&fit=crop',
                'client_position' => [
                    'en' => 'President & Co-Founder',
                    'id' => 'Presiden & Pendiri Bersama',
                    'pt' => 'Presidente e Co-fundador',
                    'tet' => 'Prezidente no Fundadór Hamutuk',
                ],
                'content' => [
                    'en' => 'Working with Genny Legal gives our enterprise complete confidence. Their prompt advice on labor relations, SEFOPE compliance, and maritime export licenses made our expansion seamless and fully compliant.',
                    'id' => 'Bekerja bersama Genny Legal memberikan perusahaan kami keyakinan penuh. Nasihat cepat mereka tentang ketenagakerjaan, SEFOPE, dan lisensi ekspor maritim membuat ekspansi kami berjalan lancar.',
                    'pt' => 'Trabalhar com o Genny Legal confere à nossa empresa plena tranquilidade. O seu aconselhamento célere em relações laborais, SEFOPE e licenças de exportação permitiu uma expansão sem sobressaltos.',
                    'tet' => 'Serbisu hamutuk ho Genny Legal fó konfiansa tomak ba ami-nia empreza. Sira-nia konsellu lailais kona-ba relasaun traballu, SEFOPE, no lisensa esportasaun halo ami-nia espansaun la\'o ho susesu.',
                ],
                'rating' => 5,
                'sort_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($testimonialsData as $tData) {
            Testimonial::updateOrCreate(
                ['client_name' => $tData['client_name']],
                $tData
            );
        }

        // 4. Seed Partners & Institutional Clients
        $partnersData = [
            [
                'name' => 'SERVE, I.P.',
                'logo_path' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=200&auto=format&fit=crop',
                'website_url' => 'https://serve.gov.tl',
                'category' => [
                    'en' => 'Business Registration & Licensing Agency',
                    'id' => 'Badan Pendaftaran & Perizinan Usaha',
                    'pt' => 'Serviço de Registo e Verificação Empresarial',
                    'tet' => 'Servisu Rejistu no Verifikasaun Emprezariál',
                ],
                'description' => [
                    'en' => 'Primary statutory entity in Timor-Leste for commercial registration and business licensing.',
                    'id' => 'Entitas hukum utama di Timor-Leste untuk pendaftaran komersial dan perizinan bisnis.',
                    'pt' => 'Entidade pública de referência para o registo comercial e licenciamento de empresas em Timor-Leste.',
                    'tet' => 'Entidade públiku prinsipál iha Timor-Leste ba rejistu komersiál no lisensiamentu empreza.',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'TradeInvest Timor-Leste',
                'logo_path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=200&auto=format&fit=crop',
                'website_url' => 'https://tradeinvest.tl',
                'category' => [
                    'en' => 'Investment & Export Promotion Agency',
                    'id' => 'Badan Promosi Investasi & Ekspor',
                    'pt' => 'Agência de Promoção de Investimento e Exportação',
                    'tet' => 'Ajénsia Promosaun Investimentu no Esportasaun',
                ],
                'description' => [
                    'en' => 'National agency providing investor facilitation and special investment certificates.',
                    'id' => 'Badan nasional penyedia fasilitasi investor dan sertifikat investasi khusus.',
                    'pt' => 'Agência governamental de apoio a investidores e atribuição de certificados de investimento.',
                    'tet' => 'Ajénsia nasionál ne\'ebé apoia investidór no fó sertifikadu investimentu espesiál.',
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'BNCTL - Banco Nacional',
                'logo_path' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?q=80&w=200&auto=format&fit=crop',
                'website_url' => 'https://bnctl.tl',
                'category' => [
                    'en' => 'Commercial Banking & Corporate Finance',
                    'id' => 'Perbankan Komersial & Keuangan Korporasi',
                    'pt' => 'Banca Comercial e Financiamento Societário',
                    'tet' => 'Banka Komersiál no Finansas Korporativu',
                ],
                'description' => [
                    'en' => 'National Commercial Bank of Timor-Leste facilitating commercial financing facilities.',
                    'id' => 'Bank Komersial Nasional Timor-Leste yang memfasilitasi fasilitas pembiayaan bisnis.',
                    'pt' => 'Banco Comercial Nacional de Timor-Leste, prestador de serviços bancários e crédito empresarial.',
                    'tet' => 'Banka Komersiál Nasionál Timor-Leste ne\'ebé apoia servisu finanseiru ba empreza.',
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Timor Telecom',
                'logo_path' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=200&auto=format&fit=crop',
                'website_url' => 'https://timortelecom.tl',
                'category' => [
                    'en' => 'Telecommunications & Digital Services',
                    'id' => 'Telekomunikasi & Layanan Digital',
                    'pt' => 'Telecomunicações e Serviços Digitais',
                    'tet' => 'Telekomunikasaun no Servisu Dijitál',
                ],
                'description' => [
                    'en' => 'Major telecommunications carrier and digital infrastructure operator across Timor-Leste.',
                    'id' => 'Operator telekomunikasi utama dan infrastruktur digital di seluruh wilayah Timor-Leste.',
                    'pt' => 'Operador histórico e líder de telecomunicações e infraestrutura digital em Timor-Leste.',
                    'tet' => 'Operadór telekomunikasaun prinsipál no infraestrutura dijitál iha Timor-Leste tomak.',
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Chamber of Commerce (CCI-TL)',
                'logo_path' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?q=80&w=200&auto=format&fit=crop',
                'website_url' => 'https://cci-tl.org',
                'category' => [
                    'en' => 'Commerce & Industry Association',
                    'id' => 'Kamar Dagang & Industri',
                    'pt' => 'Câmara de Comércio e Indústria de Timor-Leste',
                    'tet' => 'Kámara Komérsiu no Indústria Timor-Leste',
                ],
                'description' => [
                    'en' => 'Apex private sector association representing national and international businesses.',
                    'id' => 'Asosiasi sektor swasta utama yang mewakili bisnis nasional dan internasional.',
                    'pt' => 'Associação de topo do setor privado representativa do tecido empresarial em Timor-Leste.',
                    'tet' => 'Asosiasaun setór privadu nasionál ne\'ebé reprezenta empreza sira hotu.',
                ],
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($partnersData as $pData) {
            Partner::updateOrCreate(
                ['name' => $pData['name']],
                $pData
            );
        }
    }
}
