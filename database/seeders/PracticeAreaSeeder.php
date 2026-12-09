<?php

namespace Database\Seeders;

use App\Models\PracticeArea;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PracticeAreaSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('contact_messages')->update(['practice_area_id' => null]);
        PracticeArea::truncate();
        Schema::enableForeignKeyConstraints();

        $areas = [
            [
                'slug' => 'litigation-dispute-resolution',
                'icon' => 'bi-hammer',
                'title' => [
                    'en' => 'Litigation & Dispute Resolution',
                    'id' => 'Litigasi & Penyelesaian Sengketa',
                    'pt' => 'Contencioso e Resolução de Litígios',
                    'tet' => 'Litígiu no Rezolusaun Disputa',
                ],
                'category' => [
                    'en' => 'Dispute Advocacy',
                    'id' => 'Advokasi Sengketa',
                    'pt' => 'Contencioso Judicial',
                    'tet' => 'Advokasia Disputa',
                ],
                'excerpt' => [
                    'en' => 'Strategic representation in civil, commercial, and administrative litigation across all district and appellate courts in Timor-Leste.',
                    'id' => 'Representasi strategis dalam litigasi perdata, komersial, dan tata usaha negara di seluruh pengadilan distrik dan banding Timor-Leste.',
                    'pt' => 'Representação estratégica em contencioso civil, comercial e administrativo nos tribunais distritais e de recurso em Timor-Leste.',
                    'tet' => 'Reprezentasaun estratéjiku iha litígiu sivíl, komersiál, no administrativu iha tribunál distritál no rekursu iha Timor-Leste.',
                ],
                'content' => [
                    'en' => '<p>Our Litigation & Dispute Resolution team represents domestic enterprises, multinational corporations, and individuals in high-stakes commercial disputes, contractual enforcement, injunctions, and appellate advocacy.</p>',
                    'id' => '<p>Tim Litigasi & Penyelesaian Sengketa kami mewakili perusahaan domestik, korporasi multinasional, dan individu dalam sengketa komersial bernilai tinggi, eksekusi kontrak, serta upaya hukum banding.</p>',
                    'pt' => '<p>A nossa equipa de Contencioso e Resolução de Litígios representa empresas nacionais, multinacionais e particulares em litígios comerciais complexos e execução contratual.</p>',
                    'tet' => '<p>Ami-nia ekipa Litígiu no Rezolusaun Disputa reprezenta empreza nasionál no internasionál iha disputa komersiál, ezekusaun kontratu, no prosesu rekursu.</p>',
                ],
                'key_features' => ['Civil & Commercial Litigation', 'Contractual Enforcement', 'Pre-Trial Mediation & Settlement'],
                'sort_order' => 1,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'debt-restructuring-bankruptcy',
                'icon' => 'bi-arrow-repeat',
                'title' => [
                    'en' => 'Debt Restructuring & Bankruptcy',
                    'id' => 'Restrukturisasi Utang & Kepailitan',
                    'pt' => 'Reestruturação de Dívidas e Insolvência',
                    'tet' => 'Reestruturasaun Dívida no Falénsia',
                ],
                'category' => [
                    'en' => 'Insolvency & Recovery',
                    'id' => 'Kepailitan & Pemulihan',
                    'pt' => 'Insolvência e Recuperação',
                    'tet' => 'Falénsia no Rekuperasaun',
                ],
                'excerpt' => [
                    'en' => 'Comprehensive counsel for creditors and distressed businesses on workouts, debt rescheduling, collateral enforcement, and insolvency proceedings.',
                    'id' => 'Pendampingan menyeluruh bagi kreditur dan perusahaan dalam restrukturisasi utang, penjadwalan ulang kewajiban, eksekusi jaminan, dan kepailitan.',
                    'pt' => 'Assessoria completa a credores e empresas em reestruturação de passivos, execução de garantias e processos de insolvência.',
                    'tet' => 'Akompañamentu tomak ba kredór no empreza sira kona-ba reestruturasaun dívida, ezekusaun garantia, no prosesu falénsia.',
                ],
                'content' => [
                    'en' => '<p>We advise financial institutions, investors, and corporate debtors on out-of-court debt workouts, formal insolvency filings, asset recovery, and distressed business turnaround strategies.</p>',
                    'id' => '<p>Kami mendampingi lembaga keuangan, investor, dan debitur korporasi dalam negosiasi restrukturisasi utang, proses kepailitan, pemulihan aset, dan strategi penyelamatan usaha.</p>',
                    'pt' => '<p>Aconselhamos instituições financeiras, investidores e devedores societários em acordos de reestruturação, processos de insolvência e recuperação de ativos.</p>',
                    'tet' => '<p>Ami fó konsellu ba instituisaun finanseira, investidór, no devedór korporativu kona-ba akordu reestruturasaun dívida no rekuperasaun ativa.</p>',
                ],
                'key_features' => ['Creditor & Debtor Workouts', 'Collateral Enforcement', 'Insolvency & Liquidation'],
                'sort_order' => 2,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'corporate-commercial-law',
                'icon' => 'bi-building-check',
                'title' => [
                    'en' => 'Corporate & Commercial Law',
                    'id' => 'Hukum Korporasi & Komersial',
                    'pt' => 'Direito Societário e Comercial',
                    'tet' => 'Direitu Korporativu no Komersiál',
                ],
                'category' => [
                    'en' => 'Corporate Advisory',
                    'id' => 'Konsultasi Korporasi',
                    'pt' => 'Assessoria Societária',
                    'tet' => 'Konsellu Korporativu',
                ],
                'excerpt' => [
                    'en' => 'End-to-end legal structuring for company incorporation (SERVE), commercial contracts, mergers & acquisitions, and corporate governance.',
                    'id' => 'Penataan hukum menyeluruh untuk pendirian perusahaan (SERVE), kontrak komersial, merger & akuisisi, serta tata kelola perusahaan.',
                    'pt' => 'Estruturação jurídica completa para constituição de sociedades (SERVE), contratos comerciais, fusões e aquisições e governação corporativa.',
                    'tet' => 'Estruturasaun legál tomak ba rejistu kompañia (SERVE), kontratu komersiál, fuzasaun no akizisaun, no governasaun korporativu.',
                ],
                'content' => [
                    'en' => '<p>Our Corporate & Commercial practice supports businesses across their entire lifecycle—from SERVE licensing and shareholder agreements to joint ventures, M&A transactions, and regulatory compliance.</p>',
                    'id' => '<p>Praktik Korporasi & Komersial kami mendukung bisnis sepanjang siklus operasionalnya—mulai dari perizinan SERVE, perjanjian pemegang saham, joint venture, M&A, hingga kepatuhan regulasi.</p>',
                    'pt' => '<p>A nossa prática Societária e Comercial apoia empresas em todo o seu ciclo de vida, desde o licenciamento no SERVE até acordos parassociais e operações de M&A.</p>',
                    'tet' => '<p>Ami-nia prátika Korporativu no Komersiál apoia empreza sira husi lisensiamentu SERVE, akordu asionista, joint venture, to\'o kumprimentu regulatóriu.</p>',
                ],
                'key_features' => ['Company Formation & SERVE', 'Commercial Contracts & JVs', 'Corporate Governance & M&A'],
                'sort_order' => 3,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'international-arbitration',
                'icon' => 'bi-globe2',
                'title' => [
                    'en' => 'International Arbitration',
                    'id' => 'Arbitrase Internasional',
                    'pt' => 'Arbitragem Internacional',
                    'tet' => 'Arbitrajen Internasionál',
                ],
                'category' => [
                    'en' => 'Cross-Border Disputes',
                    'id' => 'Sengketa Lintas Batas',
                    'pt' => 'Litígios Transfronteiriços',
                    'tet' => 'Disputa Internasionál',
                ],
                'excerpt' => [
                    'en' => 'Representation in cross-border commercial and investment treaty arbitration under SIAC, ICC, UNCITRAL, and ICSID frameworks.',
                    'id' => 'Representasi dalam arbitrase komersial lintas batas dan sengketa investasi di bawah aturan SIAC, ICC, UNCITRAL, dan ICSID.',
                    'pt' => 'Representação em arbitragem comercial internacional e de investimento sob regras SIAC, ICC, UNCITRAL e ICSID.',
                    'tet' => 'Reprezentasaun iha arbitrajen komersiál internasionál no investimentu tuir regra SIAC, ICC, UNCITRAL, no ICSID.',
                ],
                'content' => [
                    'en' => '<p>We represent investors, contractors, and state-linked entities in complex international arbitration proceedings, arbitral award recognition, and cross-border enforcement.</p>',
                    'id' => '<p>Kami mewakili investor, kontraktor, dan entitas strategis dalam proses arbitrase internasional, pengakuan putusan arbitrase, dan eksekusi lintas yurisdiksi.</p>',
                    'pt' => '<p>Representamos investidores e contratantes em procedimentos arbitrais internacionais complexos e no reconhecimento e execução de sentenças arbitrais.</p>',
                    'tet' => '<p>Ami reprezenta investidór no kontratór sira iha prosesu arbitrajen internasionál no rekoñesimentu desizaun arbitrajen.</p>',
                ],
                'key_features' => ['SIAC, ICC & UNCITRAL Rules', 'Investment Treaty Disputes', 'Arbitral Award Enforcement'],
                'sort_order' => 4,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'banking-finance',
                'icon' => 'bi-bank2',
                'title' => [
                    'en' => 'Banking & Finance',
                    'id' => 'Perbankan & Keuangan',
                    'pt' => 'Banca e Finanças',
                    'tet' => 'Banka no Finansas',
                ],
                'category' => [
                    'en' => 'Financial Law',
                    'id' => 'Hukum Keuangan',
                    'pt' => 'Direito Financeiro',
                    'tet' => 'Direitu Finanseiru',
                ],
                'excerpt' => [
                    'en' => 'Legal structuring for syndicated loans, project finance, security documentation, regulatory banking compliance, and fintech operations.',
                    'id' => 'Strukturisasi hukum untuk kredit sindikasi, pembiayaan proyek, dokumentasi agunan, kepatuhan perbankan, serta operasional fintech.',
                    'pt' => 'Estruturação jurídica de financiamentos sindicados, project finance, garantias bancárias e conformidade regulatória.',
                    'tet' => 'Estruturasaun legál ba kréditu sindikadu, finansiamentu projetu, dokumentasaun garantia, no kumprimentu bankáriu.',
                ],
                'content' => [
                    'en' => '<p>Our Banking & Finance lawyers advise commercial banks, multilateral lenders, and corporate borrowers on facility agreements, collateral perfection, and central bank regulatory requirements.</p>',
                    'id' => '<p>Advokat Perbankan & Keuangan kami mendampingi bank komersial, lembaga pembiayaan, dan korporasi dalam perjanjian fasilitas kredit, pengikatan agunan, dan regulasi bank sentral.</p>',
                    'pt' => '<p>Os nossos advogados de Banca e Finanças assessoram bancos comerciais, financiadores multilaterais e mutuários em contratos de crédito e regulação bancária.</p>',
                    'tet' => '<p>Ami-nia advogadu Banka no Finansas fó konsellu ba banka komersiál no empreza sira kona-ba kontratu kréditu no regulasaun banku sentrál.</p>',
                ],
                'key_features' => ['Project & Corporate Finance', 'Security & Collateral Structuring', 'Banking Regulatory Compliance'],
                'sort_order' => 5,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'criminal-anti-corruption-law',
                'icon' => 'bi-shield-exclamation',
                'title' => [
                    'en' => 'Criminal & Anti-Corruption Law',
                    'id' => 'Hukum Pidana & Anti-Korupsi',
                    'pt' => 'Direito Penal e Anticorrupção',
                    'tet' => 'Direitu Penál no Anti-Korrupsaun',
                ],
                'category' => [
                    'en' => 'Defense & Compliance',
                    'id' => 'Pembelaan & Kepatuhan',
                    'pt' => 'Defesa Penal e Compliance',
                    'tet' => 'Defeza Penál no Kumprimentu',
                ],
                'excerpt' => [
                    'en' => 'Dedicated defense in white-collar criminal cases, corporate internal investigations, anti-bribery compliance, and CAC/prosecutorial inquiries.',
                    'id' => 'Pembelaan hukum dalam perkara pidana korporasi, investigasi internal, kepatuhan anti-suap, serta pendampingan pemeriksaan kejaksaan/CAC.',
                    'pt' => 'Defesa especializada em direito penal económico, investigações internas, conformidade anticorrupção e representação perante o Ministério Público.',
                    'tet' => 'Defeza espesializada iha kazu krime ekonómiku, investigasaun interna, kumprimentu anti-korrupsaun, no reprezentasaun iha Ministériu Públiku.',
                ],
                'content' => [
                    'en' => '<p>We provide rigorous criminal defense and preventive anti-corruption advisory for executives, public officials, and corporate entities facing regulatory or prosecutorial investigations.</p>',
                    'id' => '<p>Kami memberikan pembelaan pidana yang ketat serta pendampingan pencegahan anti-korupsi bagi eksekutif dan badan usaha yang menghadapi penyelidikan maupun persidangan.</p>',
                    'pt' => '<p>Prestamos defesa penal rigorosa e consultoria preventiva anticorrupção para executivos e empresas sujeitos a inquéritos regulatórios ou criminais.</p>',
                    'tet' => '<p>Ami fó defeza penál rigorozu no konsellu preventivu anti-korrupsaun ba ezekutivu no entidade korporativu sira.</p>',
                ],
                'key_features' => ['White-Collar Criminal Defense', 'Anti-Corruption & AML Compliance', 'Internal Corporate Investigations'],
                'sort_order' => 6,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'mining-energy-law',
                'icon' => 'bi-lightning-charge',
                'title' => [
                    'en' => 'Mining & Energy Law',
                    'id' => 'Hukum Pertambangan & Energi',
                    'pt' => 'Direito Mineiro e da Energia',
                    'tet' => 'Direitu Mineiru no Enerjia',
                ],
                'category' => [
                    'en' => 'Natural Resources',
                    'id' => 'Sumber Daya Alam',
                    'pt' => 'Recursos Naturais',
                    'tet' => 'Rekursu Naturál',
                ],
                'excerpt' => [
                    'en' => 'Regulatory advisory for oil & gas, mineral concessions, renewable energy projects, environmental licensing, and production sharing contracts.',
                    'id' => 'Konsultasi regulasi migas, konsesi pertambangan mineral, proyek energi terbarukan, izin lingkungan, serta kontrak bagi hasil (PSC).',
                    'pt' => 'Assessoria regulatória em petróleo e gás, concessões mineiras, energias renováveis, licenciamento ambiental e contratos de partilha de produção.',
                    'tet' => 'Konsellu regulatóriu ba petróleu no gás, konsesaun mineiru, enerjia renovável, lisensa ambientál, no kontratu partilla produsaun.',
                ],
                'content' => [
                    'en' => '<p>Timor-Leste’s energy and natural resources sector requires specialized statutory navigation. We advise operators and investors on petroleum regimes, mining permits, and infrastructure joint ventures.</p>',
                    'id' => '<p>Sektor energi dan sumber daya alam Timor-Leste menuntut kepastian regulasi khusus. Kami mendampingi operator dan investor terkait izin pertambangan, migas, dan infrastruktur energi.</p>',
                    'pt' => '<p>O setor energético e mineiro de Timor-Leste exige profundo conhecimento regulatório. Assessoramos operadores e investidores em licenças mineiras, petróleo e energias renováveis.</p>',
                    'tet' => '<p>Setór enerjia no rekursu naturál Timor-Leste presiza koñesimentu regulatóriu kle\'an. Ami apoia operadór no investidór sira iha lisensa mineiru no petróleu.</p>',
                ],
                'key_features' => ['Oil, Gas & Mineral Licensing', 'Production Sharing Contracts', 'Environmental & Land Clearances'],
                'sort_order' => 7,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'capital-markets-investment',
                'icon' => 'bi-graph-up-arrow',
                'title' => [
                    'en' => 'Capital Markets & Investment',
                    'id' => 'Pasar Modal & Investasi',
                    'pt' => 'Mercados de Capitais e Investimento',
                    'tet' => 'Merkadu Kapitál no Investimentu',
                ],
                'category' => [
                    'en' => 'Investment Law',
                    'id' => 'Hukum Investasi',
                    'pt' => 'Direito do Investimento',
                    'tet' => 'Direitu Investimentu',
                ],
                'excerpt' => [
                    'en' => 'Foreign direct investment (FDI) structuring, TradeInvest certificates, private equity, equity offerings, and cross-border capital protection.',
                    'id' => 'Strukturisasi investasi asing langsung (FDI), sertifikat TradeInvest, private equity, penawaran saham, dan perlindungan modal lintas batas.',
                    'pt' => 'Estruturação de investimento direto estrangeiro (IDE), certificados TradeInvest, private equity e proteção de capitais.',
                    'tet' => 'Estruturasaun investimentu estranjeiru diretu (IED), sertifikadu TradeInvest, private equity, no protesaun kapitál.',
                ],
                'content' => [
                    'en' => '<p>We guide international investors, venture funds, and domestic issuers through Timor-Leste’s Private Investment Law, TradeInvest incentives, securities structuring, and capital repatriation safeguards.</p>',
                    'id' => '<p>Kami memandu investor internasional dan perusahaan melalui Undang-Undang Investasi Swasta Timor-Leste, insentif TradeInvest, serta jaminan perlindungan modal.</p>',
                    'pt' => '<p>Orientamos investidores internacionais na Lei do Investimento Privado de Timor-Leste, incentivos do TradeInvest e proteção jurídica de capitais.</p>',
                    'tet' => '<p>Ami orienta investidór internasionál iha Lei Investimentu Privadu Timor-Leste, insentivu TradeInvest, no garantia protesaun kapitál.</p>',
                ],
                'key_features' => ['TradeInvest FDI Certification', 'Private Equity & Venture Deals', 'Investment Incentives & Protection'],
                'sort_order' => 8,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'maritime-shipping-law',
                'icon' => 'bi-water',
                'title' => [
                    'en' => 'Maritime & Shipping Law',
                    'id' => 'Hukum Maritim & Pelayaran',
                    'pt' => 'Direito Marítimo e de Navegação',
                    'tet' => 'Direitu Marítimu no Navegasaun',
                ],
                'category' => [
                    'en' => 'Admiralty & Trade',
                    'id' => 'Kemaritiman & Pelabuhan',
                    'pt' => 'Direito Portuário e Marítimo',
                    'tet' => 'Marítimu no Portuáriu',
                ],
                'excerpt' => [
                    'en' => 'Counsel on charterparties, bills of lading, vessel registration, port operations (Tibar Bay / Dili Port), marine insurance, and cargo claims.',
                    'id' => 'Pendampingan charterparty, bill of lading, registrasi kapal, operasional pelabuhan (Tibar Bay / Pelabuhan Dili), asuransi laut, dan klaim kargo.',
                    'pt' => 'Assessoria em contratos de fretamento, conhecimentos de embarque, registo de navios, operações portuárias e sinistros marítimos.',
                    'tet' => 'Konsellu kona-ba kontratu fretamentu, rejistu ró, operasaun portuáriu (Portu Tibar / Dili), seguru marítimu, no reklamasaun karga.',
                ],
                'content' => [
                    'en' => '<p>Our Maritime & Shipping practice serves shipowners, logistics operators, and insurers with port regulatory compliance, vessel arrest/release, and international maritime trade disputes.</p>',
                    'id' => '<p>Praktik Maritim & Pelayaran kami melayani pemilik kapal, operator logistik, dan perusahaan asuransi terkait kepatuhan pelabuhan serta sengketa perdagangan laut.</p>',
                    'pt' => '<p>A nossa prática Marítima apoia armadores, operadores logísticos e seguradoras na regulação portuária e em litígios de comércio marítimo internacional.</p>',
                    'tet' => '<p>Ami-nia prátika Marítimu apoia na\'in ba ró, operadór lojístika, no seguradora sira iha kumprimentu portuáriu no disputa komérsiu tasi.</p>',
                ],
                'key_features' => ['Port & Logistics Compliance', 'Charterparties & Cargo Claims', 'Vessel Registration & Arrest'],
                'sort_order' => 9,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'tax-law',
                'icon' => 'bi-receipt-cutoff',
                'title' => [
                    'en' => 'Tax Law',
                    'id' => 'Hukum Pajak',
                    'pt' => 'Direito Fiscal e Tributário',
                    'tet' => 'Direitu Fiskál no Impostu',
                ],
                'category' => [
                    'en' => 'Tax & Fiscal Advisory',
                    'id' => 'Konsultasi Perpajakan',
                    'pt' => 'Assessoria Fiscal',
                    'tet' => 'Konsellu Impostu',
                ],
                'excerpt' => [
                    'en' => 'Strategic corporate tax structuring, withholding tax advisory, customs & excise compliance, tax audits, and fiscal dispute representation.',
                    'id' => 'Perencanaan pajak korporasi strategis, konsultasi pajak pemotongan (withholding), kepabeanan, audit pajak, serta penyelesaian sengketa pajak.',
                    'pt' => 'Planeamento fiscal societário, retenções na fonte, conformidade aduaneira, auditorias fiscais e contencioso tributário.',
                    'tet' => 'Planeamentu impostu korporativu, retensaun impostu, kumprimentu alfándega, audítoria fiskál, no disputa impostu.',
                ],
                'content' => [
                    'en' => '<p>We help multinational and local enterprises optimize tax compliance under the Timor-Leste Taxes and Duties Act, handle tax authority audits, and resolve fiscal assessments.</p>',
                    'id' => '<p>Kami membantu perusahaan lokal dan multinasional mematuhi regulasi perpajakan Timor-Leste, menghadapi pemeriksaan pajak, dan menyelesaikan sengketa ketetapan pajak.</p>',
                    'pt' => '<p>Ajudamos empresas nacionais e multinacionais na conformidade com a Lei Tributária de Timor-Leste, auditorias fiscais e resolução de litígios tributários.</p>',
                    'tet' => '<p>Ami ajuda empreza lokál no internasionál kumpre Lei Impostu Timor-Leste, hasoru audítoria fiskál, no rezolve disputa impostu.</p>',
                ],
                'key_features' => ['Corporate & Withholding Tax', 'Tax Audit Representation', 'Customs & Fiscal Incentives'],
                'sort_order' => 10,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'slug' => 'family-inheritance-law',
                'icon' => 'bi-people-fill',
                'title' => [
                    'en' => 'Family & Inheritance Law',
                    'id' => 'Hukum Keluarga & Warisan',
                    'pt' => 'Direito da Família e Sucessões',
                    'tet' => 'Direitu Família no Eransa',
                ],
                'category' => [
                    'en' => 'Private Client',
                    'id' => 'Klien Privat',
                    'pt' => 'Clientes Particulares',
                    'tet' => 'Kliente Privadu',
                ],
                'excerpt' => [
                    'en' => 'Compassionate and discreet legal representation in estate planning, wills & probate, inheritance distribution, marital agreements, and custody.',
                    'id' => 'Pendampingan hukum yang penuh kehati-hatian dalam perencanaan warisan, wasiat, pembagian harta waris, perjanjian perkawinan, dan hak asuh.',
                    'pt' => 'Acompanhamento jurídico discreto e dedicado em planeamento sucessório, testamentos, partilhas de heranças, acordos matrimoniais e regulação parental.',
                    'tet' => 'Akompañamentu legál ho diskresaun ba planeamentu eransa, testamentu, fahe rikusoin eransa, akordu kazamentu, no guarda oan.',
                ],
                'content' => [
                    'en' => '<p>Our Family & Inheritance Law team advises private clients on civil code succession, cross-border estate administration, marital property regimes, and family dispute mediation.</p>',
                    'id' => '<p>Tim Hukum Keluarga & Warisan kami mendampingi klien privat dalam hukum waris perdata, administrasi harta lintas negara, perjanjian harta bersama, serta mediasi keluarga.</p>',
                    'pt' => '<p>A nossa equipa de Família e Sucessões assessora clientes particulares em direito sucessório, administração de heranças e resolução consensual de conflitos familiares.</p>',
                    'tet' => '<p>Ami-nia ekipa Família no Eransa fó konsellu ba kliente privadu kona-ba direitu eransa, administrasaun rikusoin, no mediasaun família.</p>',
                ],
                'key_features' => ['Wills, Estates & Succession', 'Marital Property & Custody', 'Discreet Family Mediation'],
                'sort_order' => 11,
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($areas as $area) {
            PracticeArea::create($area);
        }
    }
}
