<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Menu;
use App\Models\Page;
use App\Models\PracticeArea;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with initial data based on gennylegal.com.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        // 1. Admin User
        User::firstOrCreate(
            ['email' => 'admin@gennylegal.com'],
            [
                'name' => 'Managing Partner (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // 2. Sliders (Revolution Slider multi-layer style)
        Slider::truncate();
        Slider::create([
            'badge_text' => [
                'en' => 'Premier Law Firm in Timor-Leste',
                'id' => 'Firma Hukum Terkemuka di Timor-Leste',
                'pt' => 'Sociedade de Advogados Líder em Timor-Leste',
                'tet' => 'Eskritóriu Advogadu Prinsipál iha Timor-Leste',
            ],
            'title' => [
                'en' => 'Strategic Clarity. Proactive Mitigation. Commercial Certainty.',
                'id' => 'Kepastian Strategis. Mitigasi Proaktif. Perlindungan Komersial.',
                'pt' => 'Clareza Estratégica. Mitigação Proativa. Certeza Comercial.',
                'tet' => 'Klaresimentu Estratéjiku. Mitigasaun Proativu. Sertesa Komersiál.',
            ],
            'subtitle' => [
                'en' => 'Integrated Corporate Legal Counsel for Companies, Startups & Investors',
                'id' => 'Konsultan Hukum Korporasi Terpadu untuk Perusahaan, Startup & Investor',
                'pt' => 'Assessoria Jurídica Integrada para Empresas, Startups e Investidores',
                'tet' => 'Asesoria Jurídika Integrada ba Kompañia, Startups no Investidór Sira',
            ],
            'description' => [
                'en' => 'Genny Legal Office provides statutory certainty, regulatory compliance, and principled dispute resolution tailored for the modern economy of Timor-Leste and cross-border commerce.',
                'id' => 'Genny Legal Office menghadirkan kepastian hukum undang-undang, kepatuhan regulasi, dan advokasi sengketa komersial terpercaya di Timor-Leste serta perdagangan internasional.',
                'pt' => 'A Genny Legal Office proporciona certeza jurídica, conformidade regulatória e resolução de litígios adaptada à economia moderna de Timor-Leste e além-fronteiras.',
                'tet' => 'Genny Legal Office fó sertesa legál, konformidade regulamentu no rezolve disputa komersiál tuir nesesidade ekonomia Timor-Leste nian.',
            ],
            'bg_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1920&auto=format&fit=crop',
            'cta_button_text' => [
                'en' => 'Schedule Consultation',
                'id' => 'Jadwalkan Konsultasi',
                'pt' => 'Agendar Consulta',
                'tet' => 'Marka Konsultasaun',
            ],
            'cta_button_url' => '#consultation',
            'secondary_button_text' => [
                'en' => 'Explore Practice Areas',
                'id' => 'Bidang Praktik Hukum',
                'pt' => 'Áreas de Atuação',
                'tet' => 'Área Prátika Lei',
            ],
            'secondary_button_url' => '#practice-areas',
            'layer_alignment' => 'left',
            'layer_animation' => 'fade-up',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Slider::create([
            'badge_text' => [
                'en' => 'Corporate Retainer & Rapid Audit',
                'id' => 'Retainer Korporasi & Audit Kilat',
                'pt' => 'Avença Corporativa & Auditoria Rápida',
                'tet' => 'Retainer Korporativu & Auditoria Lalais',
            ],
            'title' => [
                'en' => 'Your Dedicated External In-House Legal Counsel',
                'id' => 'Penasihat Hukum In-House Eksternal Tepercaya Anda',
                'pt' => 'O Seu Consultor Jurídico In-House Externo Dedicado',
                'tet' => 'Ita-nia Konsultór Jurídiku In-House Dedikadu',
            ],
            'subtitle' => [
                'en' => 'Predictable Fee Models with 48-Hour Contract Audit Turnaround',
                'id' => 'Struktur Biaya Transparan dengan Hasil Audit Kontrak dalam 48 Jam',
                'pt' => 'Honorários Previsíveis com Auditoria de Contratos em 48 Horas',
                'tet' => 'Kustu Transparente ho Auditoria Kontratu iha Oras 48 nia laran',
            ],
            'description' => [
                'en' => 'Protect your commercial interests with continuous statutory monitoring, regulatory licensing, contract risk mitigation, and executive legal advisories.',
                'id' => 'Lindungi kepentingan bisnis Anda dengan pemantauan regulasi berkesinambungan, perizinan kementerian, serta analisis klausul berisiko tinggi.',
                'pt' => 'Proteja os seus interesses empresariais com monitorização estatutária contínua, licenciamento regulamentar e mitigação de riscos contratuais.',
                'tet' => 'Proteje Ita-nia negósiu ho monitorizasaun lei regulár, lisensiamentu no analiza risku kontratu komersiál.',
            ],
            'bg_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1920&auto=format&fit=crop',
            'cta_button_text' => [
                'en' => 'View Retainer Service',
                'id' => 'Pelajari Retainer',
                'pt' => 'Ver Serviços de Avença',
                'tet' => 'Haree Servisu Retainer',
            ],
            'cta_button_url' => '/page/monthly-corporate-retainer',
            'secondary_button_text' => [
                'en' => 'Our Partners',
                'id' => 'Profil Advokat',
                'pt' => 'Nossa Equipe',
                'tet' => 'Ami-nia Ekipe',
            ],
            'secondary_button_url' => '#team',
            'layer_alignment' => 'left',
            'layer_animation' => 'slide-left',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Slider::create([
            'badge_text' => [
                'en' => 'Commercial Litigation & Advocacy',
                'id' => 'Litigasi & Advokasi Sengketa Komersial',
                'pt' => 'Contencioso Comercial & Arbitragem',
                'tet' => 'Litísiu Komersiál & Defende Disputa',
            ],
            'title' => [
                'en' => 'Principled Representation in High-Stakes Disputes',
                'id' => 'Representasi Hukum Berintegritas pada Perkara Signifikan',
                'pt' => 'Representação Fiel em Conflitos Comerciais Complexos',
                'tet' => 'Reprezentasaun Legál ho Integridade iha Kazu Importante',
            ],
            'subtitle' => [
                'en' => 'Led by Founder Dr. Eugenia Brandao Dasilva, SH., M.Hum.',
                'id' => 'Dipimpin oleh Pendiri Dr. Eugenia Brandao Dasilva, SH., M.Hum.',
                'pt' => 'Sob a Liderança da Fundadora Dra. Eugenia Brandao Dasilva, SH., M.Hum.',
                'tet' => 'Maneja husi Fundadór Dra. Eugenia Brandao Dasilva, SH., M.Hum.',
            ],
            'description' => [
                'en' => 'Strategic case intake, methodical statutory research, assertive negotiation, and definitive court representation that preserves shareholder value.',
                'id' => 'Penerimaan perkara terstruktur, riset hukum mendalam, negosiasi taktis, serta pendampingan pengadilan yang melindungi aset pemegang saham.',
                'pt' => 'Instrução processual estratégica, pesquisa jurídica aprofundada, negociação assertiva e representação judicial definitiva.',
                'tet' => 'Estrutura kazu estratéjiku, peskiza lei kle\'an, negosiasaun forte no defende kazu iha tribunál.',
            ],
            'bg_image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?q=80&w=1920&auto=format&fit=crop',
            'cta_button_text' => [
                'en' => 'Discuss Your Case',
                'id' => 'Konsultasikan Kasus Anda',
                'pt' => 'Discuta o Seu Caso',
                'tet' => 'Ko\'alia Kona-ba Kazu',
            ],
            'cta_button_url' => '#consultation',
            'secondary_button_text' => [
                'en' => 'Legal Updates',
                'id' => 'Wawasan Hukum',
                'pt' => 'Artigos e Pareceres',
                'tet' => 'Artigu & Notísia',
            ],
            'secondary_button_url' => '#articles',
            'layer_alignment' => 'center',
            'layer_animation' => 'zoom-in',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 3. Practice Areas
        PracticeArea::truncate();
        $practices = [
            [
                'title' => [
                    'en' => 'Corporate Legal Advisory & Tech Startups',
                    'id' => 'Konsultasi Hukum Korporasi & Startup Teknologi',
                    'pt' => 'Assessoria Jurídica Corporativa & Startups',
                    'tet' => 'Asesoria Jurídika Korporativa & Tech Startups',
                ],
                'slug' => 'corporate-legal-advisory-tech-startups',
                'category' => ['en' => 'Corporate & Digital Law', 'id' => 'Hukum Perusahaan & Digital', 'pt' => 'Direito Corporativo & Digital', 'tet' => 'Lei Korporativu & Dijitál'],
                'icon' => 'bi-cpu',
                'featured_image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Comprehensive legal architecture for emerging technology ventures, venture funding rounds, shareholder covenants, and corporate governance.',
                    'id' => 'Arsitektur hukum komprehensif bagi perusahaan teknologi baru, pendanaan modal ventura, perjanjian pemegang saham, dan tata kelola korporasi.',
                    'pt' => 'Estruturação jurídica integral para novas empresas de tecnologia, rondas de investimento de risco, pactos sociais e governação.',
                    'tet' => 'Estrutura legál kompletu ba kompañia teknolojia foun, investimentu foun, akordu na\'in ba asosiasaun no jestaun korporativa.',
                ],
                'content' => [
                    'en' => '<p>Modern digital enterprises operate across borderless environments that demand nimble yet airtight legal foundations. Genny Legal Office crafts custom governance structures, term sheets, seed equity agreements, intellectual property assignments, and cross-border platform terms of service.</p><p>We help founders navigate local data privacy standards, payment gateway regulatory clearances, telecommunications regulations in Timor-Leste, and investor rights agreements designed to secure subsequent financing rounds.</p>',
                    'id' => '<p>Perusahaan digital modern beroperasi melintasi batas geografis yang membutuhkan pondasi hukum gesit namun kokoh. Genny Legal Office merancang tata kelola khusus, term sheet pendanaan, perjanjian pengalihan kekayaan intelektual (IP), serta syarat layanan platform digital.</p><p>Kami mendampingi para pendiri startup dalam memenuhi regulasi perlindungan data, izin gerbang pembayaran, telekomunikasi di Timor-Leste, dan perjanjian hak investor yang berstandar internasional.</p>',
                    'pt' => '<p>As empresas digitais operam em ambientes sem fronteiras que exigem bases jurídicas ágeis e seguras. A Genny Legal Office concebe estruturas de governação personalizadas, memorandos de entendimento, acordos de cessão de propriedade intelectual e termos de utilização de plataformas.</p>',
                    'tet' => '<p>Empreza dijitál sira presiza fundasaun legál ne\'ebé forte no lais. Genny Legal Office prepara estrutura jestaun espesiál, akordu finansiamentu, protesaun propriedade intelektuál, no regra uzu plataforma nian.</p>',
                ],
                'key_features' => ['Tech Incorporation', 'Founder & Vesting Agreements', 'IP Assignment & Protection', 'Financing Term Sheets', 'Regulatory Sandbox Guidance'],
                'sort_order' => 1,
            ],
            [
                'title' => [
                    'en' => 'Contract Audit & Legal Opinion (48h Turnaround)',
                    'id' => 'Audit Kontrak & Legal Opinion (Selesai 48 Jam)',
                    'pt' => 'Auditoria Contratual & Pareceres Jurídicos (48 Horas)',
                    'tet' => 'Auditoria Kontratu & Pareser Jurídiku (Oras 48)',
                ],
                'slug' => 'contract-audit-legal-opinion',
                'category' => ['en' => 'Risk Mitigation', 'id' => 'Mitigasi Risiko', 'pt' => 'Mitigação de Riscos', 'tet' => 'Mitigasaun Risku'],
                'icon' => 'bi-file-earmark-check',
                'featured_image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Fast-track institutional review of commercial contracts, exposure clauses, indemnity liabilities, and statutory compliance within 48 business hours.',
                    'id' => 'Telaah kelembagaan cepat untuk kontrak komersial, klausul eksposur risiko, ganti rugi, dan kepatuhan undang-undang dalam 48 jam kerja.',
                    'pt' => 'Revisão institucional célere de contratos comerciais, cláusulas de responsabilidade, indemnizações e conformidade legal em 48 horas úteis.',
                    'tet' => 'Revisaun lalais ba kontratu komersiál, klausula risku, indemnizasaun no konformidade lei nian iha oras serbisu 48 nia laran.',
                ],
                'content' => [
                    'en' => '<p>Signing contracts without precise statutory verification creates latent liabilities that jeopardize corporate solvency. Our 48-Hour Contract Audit isolates ambiguous definitions, unfair penalty thresholds, unilateral termination rights, and defective dispute clauses.</p><p>We provide formal, written Legal Opinions with actionable redlines and risk ratings that arm negotiation teams with superior legal leverage.</p>',
                    'id' => '<p>Menandatangani kontrak tanpa verifikasi hukum yang presisi menimbulkan kewajiban tersembunyi yang berisiko bagi kelangsungan usaha. Audit Kontrak 48 Jam kami mengidentifikasi definisi ambigu, klausul penalti tidak seimbang, dan hak pemutusan sepihak.</p><p>Kami memberikan Pendapat Hukum (Legal Opinion) tertulis resmi dengan rekomendasi redline konkret untuk memperkuat posisi tawar Anda dalam negosiasi.</p>',
                    'pt' => '<p>Assinar contratos sem verificação jurídica rigorosa gera passivos ocultos. A nossa auditoria em 48 horas deteta cláusulas ambíguas, penalidades desproporcionais e riscos de rescisão unilateral.</p>',
                    'tet' => '<p>Asina kontratu la ho verifikasaun legál lori risku boot ba kompañia. Ami-nia auditoria iha oras 48 identifika lalais klausula ne\'ebé bele fó prezuizu ba Ita-boot nia instituisaun.</p>',
                ],
                'key_features' => ['48-Hour SLA Guarantee', 'Clause-by-Clause Redlining', 'Liability Cap Assessment', 'Statutory Enforceability Review', 'Formal Written Legal Opinion'],
                'sort_order' => 2,
            ],
            [
                'title' => [
                    'en' => 'Company Formation & Operational Licensing',
                    'id' => 'Pendirian Perusahaan & Perizinan Operasional Usaha',
                    'pt' => 'Constituição de Empresas & Licenciamento Operacional',
                    'tet' => 'Konstituisaun Kompañia & Lisensiamentu Negósiu',
                ],
                'slug' => 'company-formation-licensing',
                'category' => ['en' => 'Regulatory & Establishment', 'id' => 'Regulasi & Pendirian', 'pt' => 'Regulação & Estabelecimento', 'tet' => 'Regulamentu & Konstituisaun'],
                'icon' => 'bi-building-check',
                'featured_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Seamless legal establishment of domestic limited liability companies (Lda), joint ventures, foreign branch registrations (SERVE), and sector permits in Timor-Leste.',
                    'id' => 'Pendirian badan usaha perseroan terbatas (Lda), joint venture, kantor cabang penanaman modal asing di SERVE, dan izin operasional sektoral di Timor-Leste.',
                    'pt' => 'Constituição integral de sociedades por quotas (Lda), sucursais de investimento estrangeiro no SERVE e obtenção de licenças sectoriais em Timor-Leste.',
                    'tet' => 'Hari\'i kompañia Lda, sukursál empreza estranjeira iha SERVE, no hetan lisensa operasionál ministeriál iha Timor-Leste.',
                ],
                'content' => [
                    'en' => '<p>Establishing a business footprint in Timor-Leste requires navigation through SERVE (Serviço de Registo e Verificação Empresarial), the General Directorate of Revenue (TIN tax issuance), TradeInvest Timor-Leste, and specific ministry licensing boards.</p><p>Genny Legal Office orchestrates the entire establishment lifecycle: drafting statutory articles of association, shareholder resolutions, capital deposit verification, operational licenses, and immigration/work permit compliance for expatriate executives.</p>',
                    'id' => '<p>Mendirikan bisnis di Timor-Leste melibatkan prosedur di SERVE, Direktorat Jenderal Pajak (penerbitan TIN), TradeInvest Timor-Leste, serta kementerian teknis terkait.</p><p>Genny Legal Office mengawal seluruh proses: penyusunan akta pendirian, anggaran dasar (estatuto), verifikasi setoran modal, izin operasional, hingga izin tinggal dan kerja bagi tenaga kerja ahli ekspatriat.</p>',
                    'pt' => '<p>A abertura de empresas em Timor-Leste exige articulação com o SERVE, Direcção-Geral de Receitas, TradeInvest e ministérios tutores. A nossa equipa assegura a redação dos estatutos, registo comercial e licenciamento pleno.</p>',
                    'tet' => '<p>Hari\'i negósiu iha Timor-Leste presiza koordenasaun ho SERVE, Diresaun Tributária, TradeInvest no ministériu sira. Ami ajuda prosesu tomak to\'o hetan lisensa operasionál kompletu.</p>',
                ],
                'key_features' => ['SERVE Full Registration', 'Tax Identification Number (TIN)', 'Statutory Articles of Association', 'Sectoral Ministerial Permits', 'Expatriate Work Authorizations'],
                'sort_order' => 3,
            ],
            [
                'title' => [
                    'en' => 'Monthly Corporate Retainer (External Legal Counsel)',
                    'id' => 'Layanan Retainer Korporasi Bulanan (In-House Counsel)',
                    'pt' => 'Avença Jurídica Mensal (Apoio Jurídico Contínuo)',
                    'tet' => 'Retainer Mensál Korporativu (Asesoria Kontínua)',
                ],
                'slug' => 'monthly-corporate-retainer',
                'category' => ['en' => 'Institutional Advisory', 'id' => 'Konsultasi Lembaga', 'pt' => 'Assessoria Institucional', 'tet' => 'Asesoria Institusionál'],
                'icon' => 'bi-shield-shaded',
                'featured_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Comprehensive legal infrastructure for enterprises requiring dedicated counsel, ongoing compliance audits, board advisory, and priority response SLAs without internal overhead.',
                    'id' => 'Infrastruktur hukum lengkap bagi korporasi yang memerlukan penasihat hukum berdedikasi, audit kepatuhan rutin, dan jaminan respon prioritas tanpa beban biaya overhead internal.',
                    'pt' => 'Apoio jurídico corporativo permanente com tempo de resposta prioritário, auditorias preventivas e consultoria executiva sem os custos de uma assessoria interna.',
                    'tet' => 'Apoiu jurídiku permanente ba kompañia sira ne\'ebé presiza asesoria dedikadu, kumpri regulamentu, no resposta prioridade la ho despeza funsionáriu foun.',
                ],
                'content' => [
                    'en' => '<p>Corporate retainers provide proactive defense rather than reactive damage control. Our monthly retainers act as your full-service legal department: fielding daily commercial queries, vetting vendor agreements, drafting employment contracts, and representing executive interests in administrative engagements.</p>',
                    'id' => '<p>Layanan retainer korporasi memberikan perlindungan proaktif, bukan sekadar penanganan reaktif saat masalah muncul. Kami bertindak sebagai divisi hukum eksternal Anda: meninjau kontrak harian, perjanjian ketenagakerjaan, dan mewakili kepentingan direksi.</p>',
                    'pt' => '<p>A avença jurídica oferece segurança preventiva aos órgãos de gestão. Tratamos dos assuntos contratuais quotidianos, relações laborais e representação institucional.</p>',
                    'tet' => '<p>Retainer fó protesaun proativu antes mosu problema. Ami sai hanesan departamentu jurídiku ba Ita-boot nia kompañia loroloron.</p>',
                ],
                'key_features' => ['Dedicated Partner Lead', 'Priority SLA Response', 'Employment & Labor Compliance', 'Vendor & Procurement Review', 'Predictable Monthly Invoicing'],
                'sort_order' => 4,
            ],
            [
                'title' => [
                    'en' => 'Investment Law & Cross-Border Advisory',
                    'id' => 'Hukum Investasi & Transaksi Lintas Batas',
                    'pt' => 'Direito do Investimento & Assessoria Transfronteiriça',
                    'tet' => 'Lei Investimentu & Asesoria Transfronteirisa',
                ],
                'slug' => 'investment-law-cross-border',
                'category' => ['en' => 'International Business', 'id' => 'Bisnis Internasional', 'pt' => 'Negócios Internacionais', 'tet' => 'Negósiu Internasionál'],
                'icon' => 'bi-globe2',
                'featured_image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Advising foreign investors, multinationals, and sovereign entities on Timor-Leste Private Investment Law, tax exemptions, bilateral treaties, and foreign exchange repatriation.',
                    'id' => 'Mendampingi investor asing dan perusahaan multinasional mengenai Undang-Undang Investasi Swasta Timor-Leste, fasilitas pembebasan pajak, dan repatriasi modal.',
                    'pt' => 'Aconselhamento a investidores estrangeiros sobre a Lei do Investimento Privado de Timor-Leste, benefícios fiscais e repatriação de capitais.',
                    'tet' => 'Apoia investidór estranjeiru sira konaba Lei Investimentu Privadu Timor-Leste, benefísiu impostu no transferénsia kapitál ba li\'ur.',
                ],
                'content' => [
                    'en' => '<p>Timor-Leste offers competitive fiscal incentives under its Private Investment legislation, including customs duty exemptions, income tax holidays, and investment stability certificates issued via TradeInvest. We guide foreign direct investments (FDI) from pre-entry structuring to certified investor status.</p>',
                    'id' => '<p>Timor-Leste menawarkan berbagai insentif fiskal menarik di bawah undang-undang investasi swasta, termasuk pembebasan bea masuk dan pembebasan pajak penghasilan dari TradeInvest. Kami memandu investasi langsung luar negeri dari tahap strukturisasi hingga operasional.</p>',
                    'pt' => '<p>Timor-Leste oferece incentivos fiscais competitivos através da TradeInvest. Orientamos a estruturação de IDE, certificados de investidor e acordos bilaterais.</p>',
                    'tet' => '<p>Timor-Leste fó fasilidade impostu oioin liuhusi TradeInvest. Ami orienta investimentu estranjeiru husi inísiu to\'o hetan sertifikadu investidór.</p>',
                ],
                'key_features' => ['TradeInvest Investor Certificate', 'Fiscal Exemption Applications', 'Double Taxation Treaty Advisory', 'Capital Repatriation Structure', 'Foreign Ownership Safeguards'],
                'sort_order' => 5,
            ],
            [
                'title' => [
                    'en' => 'Commercial Dispute Resolution & Litigation',
                    'id' => 'Penyelesaian Sengketa Komersial & Litigasi Pengadilan',
                    'pt' => 'Resolução de Conflitos Comerciais & Litígio Judicial',
                    'tet' => 'Rezoluisaun Disputa Komersiál & Litísiu Tribunál',
                ],
                'slug' => 'commercial-dispute-resolution-litigation',
                'category' => ['en' => 'Dispute Advocacy', 'id' => 'Advokasi Sengketa', 'pt' => 'Resolução de Conflitos', 'tet' => 'Rezolve Disputa'],
                'icon' => 'bi-hammer',
                'featured_image' => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1200&auto=format&fit=crop',
                'excerpt' => [
                    'en' => 'Formidable representation in commercial breach-of-contract, shareholder conflicts, debt recovery, real estate claims, and tribunal litigation across Timor-Leste jurisdiction.',
                    'id' => 'Representasi kokoh dalam sengketa ingkar janji (wanprestasi), perselisihan pemegang saham, pemulihan piutang, dan litigasi pengadilan di wilayah hukum Timor-Leste.',
                    'pt' => 'Representação rigorosa em incumprimentos contratuais, conflitos entre sócios, recuperação de créditos e contencioso judicial nos tribunais timorenses.',
                    'tet' => 'Defende kazu ho firmeza iha kazu kontra-kontratu, problema entre sósiu, rekuperasaun tusan, no litísiu iha tribunál sira iha Timor-Leste.',
                ],
                'content' => [
                    'en' => '<p>When negotiations break down, commercial disputes require resolute, legally authoritative representation before the District Courts (Tribunal de Primeira Instância) and Court of Appeal (Tribunal de Recurso) in Dili. We deploy rigorous evidential strategies to protect our clients\' rights and recover tangible assets.</p>',
                    'id' => '<p>Ketika perundingan damai menemui jalan buntu, sengketa bisnis membutuhkan pembelaan yang tegas dan berwibawa di hadapan Pengadilan Distrik serta Pengadilan Banding (Tribunal de Recurso) di Dili. Kami menyusun strategi pembuktian terencana demi melindungi aset klien.</p>',
                    'pt' => '<p>Quando o diálogo se esgota, asseguramos a defesa contenciosa perante os Tribunais de Primeira Instância e o Tribunal de Recurso de Díli, visando a salvaguarda de ativos e indemnizações.</p>',
                    'tet' => '<p>Wainhira negosiasaun la hetan solusaun, ami defende Ita-nia kazu iha Tribunál Primeira Instánsia no Tribunál Rekursu Díli ho estratéjia prova ne\'ebé forte.</p>',
                ],
                'key_features' => ['Pre-Litigation Settlement Strategy', 'Dili District Court Representation', 'Court of Appeal (Tribunal de Recurso)', 'Asset Freezing & Injunctive Relief', 'Debt Recovery Enforcement'],
                'sort_order' => 6,
            ],
        ];

        foreach ($practices as $p) {
            PracticeArea::create($p);
        }

        // 4. Team Members
        TeamMember::truncate();
        TeamMember::create([
            'name' => 'Eugenia Brandao Dasilva',
            'title_prefix' => 'Dr.',
            'title_suffix' => 'SH., M.Hum.',
            'role' => [
                'en' => 'Managing Partner & Founder',
                'id' => 'Managing Partner & Pendiri',
                'pt' => 'Sócia Fundadora & Administradora',
                'tet' => 'Sósiu Jerente & Fundadór',
            ],
            'bio' => [
                'en' => 'Dr. Eugenia Brandao Dasilva is the founder and Managing Partner of Genny Legal Office. With extensive scholarly and practical mastery of civil, corporate, and private investment law in Timor-Leste and Southeast Asia, she has advised international consortiums, state entities, and prominent domestic enterprises on high-stakes regulatory frameworks and commercial transactions.',
                'id' => 'Dr. Eugenia Brandao Dasilva adalah pendiri dan Managing Partner Genny Legal Office. Berbekal penguasaan akademis dan praktis mendalam di bidang hukum perdata, korporasi, dan investasi swasta di Timor-Leste dan Asia Tenggara, beliau telah menjadi penasihat konsorsium internasional, badan usaha terkemuka, dan investor strategis.',
                'pt' => 'A Dra. Eugenia Brandao Dasilva é a fundadora e Sócia Administradora da Genny Legal Office. Com vasta experiência no direito civil, comercial e investimento privado em Timor-Leste, presta assessoria a consórcios internacionais e grandes empresas.',
                'tet' => 'Dra. Eugenia Brandao Dasilva mak fundadór no Sósiu Jerente Genny Legal Office nian. Ho esperiénsia boot iha lei sivíl, komersiál no investimentu privadu iha Timor-Leste, nia fó ona asesoria ba konsórsiu internasionál no empreza boot sira.',
            ],
            'specialization' => [
                'en' => 'Corporate Law, Investment Regulations, Complex Commercial Litigation, Cross-Border Transactions',
                'id' => 'Hukum Korporasi, Regulasi Investasi Asing, Litigasi Komersial Kompleks, Transaksi Internasional',
                'pt' => 'Direito Societário, Regulação do Investimento, Contencioso Comercial, Negócios Internacionais',
                'tet' => 'Lei Korporativu, Regulamentu Investimentu, Litísiu Komersiál Kompleksu, Transasaun Internasionál',
            ],
            'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=800&auto=format&fit=crop',
            'email' => 'eugenia@gennylegal.com',
            'phone' => '+670 7723 8899',
            'linkedin_url' => 'https://linkedin.com/in/gennylegal',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        TeamMember::create([
            'name' => 'Antonio Guterres Freitas',
            'title_prefix' => 'Adv.',
            'title_suffix' => 'Lic.Dir.',
            'role' => [
                'en' => 'Senior Partner — Dispute Resolution & Regulatory Practice',
                'id' => 'Partner Senior — Penyelesaian Sengketa & Regulasi',
                'pt' => 'Sócio Sénior — Contencioso & Regulação',
                'tet' => 'Sósiu Sénior — Rezolusaun Disputa & Regulamentu',
            ],
            'bio' => [
                'en' => 'A seasoned advocate licensed by the Timor-Leste Legal Bar Council with over 14 years of active courtroom trial practice in commercial contracts, tax disputes, and administrative tribunal appeals.',
                'id' => 'Advokat berlisensi Dewan Asosiasi Advokat Timor-Leste dengan pengalaman lebih dari 14 tahun dalam persidangan kontrak komersial, sengketa pajak, dan banding administratif.',
                'pt' => 'Advogado sénior com mais de 14 anos de experiência forense em litígios comerciais, questões fiscais e recursos judiciais em Timor-Leste.',
                'tet' => 'Advogadu sénior ho esperiénsia tinan 14 liu iha tribunál sira Timor-Leste nian iha kazu komersiál no impostu.',
            ],
            'specialization' => [
                'en' => 'Court Litigation, Ministry Licensing Appeals, Commercial Arbitration, Tax Disputes',
                'id' => 'Litigasi Pengadilan, Banding Izin Kementerian, Arbitrase Komersial, Sengketa Pajak',
                'pt' => 'Contencioso Judicial, Recursos Administrativos, Arbitragem Comercial, Direito Fiscal',
                'tet' => 'Litísiu Tribunál, Rekursu Lisensa Ministeriál, Arbitrajen Komersiál, Disputa Impostu',
            ],
            'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=800&auto=format&fit=crop',
            'email' => 'antonio.freitas@gennylegal.com',
            'phone' => '+670 7731 4455',
            'linkedin_url' => 'https://linkedin.com/company/gennylegal',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        TeamMember::create([
            'name' => 'Mariana Ximenes Belo',
            'title_prefix' => '',
            'title_suffix' => 'LL.M.',
            'role' => [
                'en' => 'Senior Associate — Corporate & Digital Advisory',
                'id' => 'Associate Senior — Korporasi & Bisnis Digital',
                'pt' => 'Associada Sénior — Assessoria Empresarial & Digital',
                'tet' => 'Asosiada Sénior — Asesoria Korporativa & Dijitál',
            ],
            'bio' => [
                'en' => 'Specializes in corporate governance, startup venture capital documentation, foreign exchange compliance, and labor law advisory for international non-governmental and corporate organizations.',
                'id' => 'Spesialis dalam tata kelola perusahaan, dokumentasi pendanaan startup, kepatuhan devisa, dan hukum ketenagakerjaan bagi organisasi internasional dan perusahaan swasta.',
                'pt' => 'Especialista em direito societário, financiamento de startups, conformidade cambial e direito do trabalho para entidades internacionais.',
                'tet' => 'Espesialista iha lei komersiál, finansiamentu ba startup, kumpri regulamentu kámbiu no lei serbisu nian ba empreza internasionál.',
            ],
            'specialization' => [
                'en' => 'Tech Law, Employment Law, M&A Due Diligence, SERVE Registrations',
                'id' => 'Hukum Teknologi, Ketenagakerjaan, Due Diligence M&A, Pendaftaran SERVE',
                'pt' => 'Direito Tecnológico, Direito Laboral, Auditoria Societária, Registos no SERVE',
                'tet' => 'Lei Teknolojia, Lei Serbisu, Due Diligence M&A, Rejistu iha SERVE',
            ],
            'photo' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?q=80&w=800&auto=format&fit=crop',
            'email' => 'mariana.belo@gennylegal.com',
            'phone' => '+670 7745 2211',
            'linkedin_url' => 'https://linkedin.com/company/gennylegal',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 5. Dynamic Pages
        Page::truncate();
        $aboutPage = Page::create([
            'title' => [
                'en' => 'About Genny Legal Office',
                'id' => 'Tentang Genny Legal Office',
                'pt' => 'Sobre a Genny Legal Office',
                'tet' => 'Kona-ba Genny Legal Office',
            ],
            'slug' => 'about-us',
            'excerpt' => [
                'en' => 'Redefining legal counsel in Timor-Leste through institutional rigor, commercial pragmatism, and unyielding integrity.',
                'id' => 'Mendefinisikan ulang konsultasi hukum di Timor-Leste melalui ketelitian kelembagaan, pragmatisme komersial, dan integritas tinggi.',
                'pt' => 'Redefinir a advocacia empresarial em Timor-Leste com rigor técnico, pragmatismo comercial e integridade exemplar.',
                'tet' => 'Halo definisaun foun ba asesoria legál iha Timor-Leste ho kualidade téknika, pragmatizmu no integridade.',
            ],
            'content' => [
                'en' => '<h2>About Genny-Legal Office (GLO)</h2><p>Genny-Legal Office (GLO) is an integrated corporate, investment, and digital legal consultancy headquartered in Dili, Timor-Leste. Founded by <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, our practice was born out of a clear market need: ambitious corporations, growing startups, and international investors require fast, transparent, and legally definitive representation.</p><h3>Our Strategic Vision</h3><p>We believe legal counsel should accelerate commercial objectives rather than bottleneck them. By blending acute statutory knowledge of Timor-Leste jurisprudence with modern corporate agility, GLO delivers proactive risk mitigation that protects assets and bolsters shareholder confidence.</p><h3>Core Principles</h3><ul><li><strong>Statutory Precision:</strong> Meticulous research rooted in the civil code, investment acts, and administrative procedures.</li><li><strong>Fee Transparency:</strong> Predictable retainers and fixed-fee audit frameworks with zero hidden charges.</li><li><strong>Commercial Pragmatism:</strong> Solutions crafted to withstand executive scrutiny and economic realities.</li><li><strong>Global Standard, Local Fluency:</strong> Multilingual capabilities bridging English, Portuguese, Indonesian, and Tetum.</li></ul>',
                'id' => '<h2>Tentang Genny-Legal Office (GLO)</h2><p>Genny-Legal Office (GLO) adalah kantor konsultan hukum korporasi, investasi, dan hukum digital terpadu yang berpusat di Dili, Timor-Leste. Didirikan oleh <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, firma kami hadir untuk menjawab kebutuhan nyata pelaku usaha: layanan hukum yang cepat, transparan, dan berkepastian hukum definitif.</p><h3>Visi Strategis Kami</h3><p>Kami meyakini bahwa bantuan hukum harus menjadi akselerator tujuan bisnis, bukan penghambat operasional. Dengan memadukan pemahaman mendalam atas yurisprudensi Timor-Leste dan ketangkasan korporasi modern, GLO menghadirkan mitigasi risiko proaktif demi melindungi aset dan memperkuat keyakinan pemegang saham.</p>',
                'pt' => '<h2>Sobre a Genny-Legal Office (GLO)</h2><p>A Genny-Legal Office (GLO) é uma consultoria jurídica corporativa e de investimento com sede em Díli, Timor-Leste. Fundada pela <strong>Dra. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, destacamo-nos pelo rigor técnico e resposta célere às exigências do investimento internacional e das empresas locais.</p>',
                'tet' => '<h2>Kona-ba Genny-Legal Office (GLO)</h2><p>Genny-Legal Office (GLO) mak eskritóriu advogadu no asesoria legál korporativa ne\'ebé lokaliza iha Díli, Timor-Leste. Hari\'i husi <strong>Dra. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, ami fó apoiu legál ne\'ebé lalais, transparente no ho kualidade aas ba empreza no investidór sira.</p>',
            ],
            'meta_title' => [
                'en' => 'About Genny Legal Office — Premier Law Firm in Timor-Leste',
                'id' => 'Tentang Genny Legal Office — Firma Hukum Terkemuka Timor-Leste',
                'pt' => 'Sobre a Genny Legal Office — Sociedade de Advogados em Timor-Leste',
                'tet' => 'Kona-ba Genny Legal Office — Eskritóriu Advogadu iha Timor-Leste',
            ],
            'meta_description' => [
                'en' => 'Learn about Genny Legal Office, founded by Dr. Eugenia Brandao Dasilva, SH., M.Hum. Delivering corporate legal services, company licensing, and commercial dispute resolution in Dili, Timor-Leste.',
                'id' => 'Profil Genny Legal Office yang didirikan oleh Dr. Eugenia Brandao Dasilva, SH., M.Hum. Melayani hukum korporasi, perizinan, dan litigasi sengketa bisnis di Dili.',
                'pt' => 'Conheça a Genny Legal Office e a equipa liderada pela Dra. Eugenia Brandao Dasilva. Serviços jurídicos corporativos e contencioso em Díli.',
                'tet' => 'Koñese Genny Legal Office ne\'ebé maneja husi Dra. Eugenia Brandao Dasilva. Servisu legál korporativu no litísiu iha Díli.',
            ],
            'banner_image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=1200&auto=format&fit=crop',
            'is_published' => true,
        ]);

        $retainerPage = Page::create([
            'title' => [
                'en' => 'Corporate Legal Retainer Services',
                'id' => 'Layanan Retainer Hukum Korporasi Bulanan',
                'pt' => 'Serviços de Avença Jurídica Corporativa',
                'tet' => 'Servisu Retainer Jurídiku Korporativu',
            ],
            'slug' => 'corporate-retainer',
            'excerpt' => [
                'en' => 'Secure your ongoing commercial operations with predictable external in-house legal counsel.',
                'id' => 'Amankan seluruh kegiatan operasional bisnis Anda dengan layanan penasihat hukum in-house eksternal.',
                'pt' => 'Garanta a segurança jurídica contínua da sua empresa com honorários previsíveis.',
                'tet' => 'Garante seguransa legál kontinua ba Ita-nia kompañia ho kustu mensál transparente.',
            ],
            'content' => [
                'en' => '<h2>Dedicated External In-House Legal Counsel</h2><p>Hiring a full-time, internal corporate legal department carries prohibitive overheads for growing enterprises, whereas calling ad-hoc lawyers on an hourly basis introduces billing uncertainty. The Genny Legal Office Corporate Retainer combines the best of both worlds: dedicated legal counsel on demand with fixed, transparent monthly billing.</p><h3>Retainer Coverage Includes:</h3><ul><li>Unlimited contract audits and standard template preparation (NDAs, master service agreements, supply covenants).</li><li>Continuous labor law advisory, employment agreement drafting, and disciplinary dispute compliance.</li><li>Liaison with regulatory authorities: SERVE, Ministry of Finance, and ministerial license renewals.</li><li>Executive board briefings and statutory liability risk mapping.</li><li>Guaranteed response SLA: urgent contract feedback within 24 to 48 hours.</li></ul>',
                'id' => '<h2>Penasihat Hukum In-House Eksternal Tepercaya</h2><p>Merekrut staf legal in-house penuh waktu membutuhkan biaya besar, sementara menyewa advokat per jam sering menimbulkan ketidakpastian biaya. Layanan Retainer Genny Legal Office memberikan solusi ideal: bantuan hukum ahli yang selalu siap dengan skema biaya bulanan tetap dan transparan.</p><h3>Cakupan Retainer Kami:</h3><ul><li>Review dan penyusunan kontrak tanpa batas (NDA, perjanjian kerjasama komersial, kontrak vendor).</li><li>Konsultasi hukum ketenagakerjaan dan kepatuhan regulasi ketenagakerjaan.</li><li>Pendampingan berkala ke instansi pemerintah: SERVE, Kementerian Keuangan, dan kementerian teknis.</li><li>Jaminan respon cepat dalam 24 hingga 48 jam untuk review dokumen mendesak.</li></ul>',
                'pt' => '<h2>Consultoria Jurídica Permanente para Empresas</h2><p>A nossa avença corporativa funciona como o seu departamento jurídico externo, garantindo pareceres céleres, revisão de contratos e mediação laboral com honorários mensais fixos e sem surpresas.</p>',
                'tet' => '<h2>Asesoria Jurídika Permanente ba Kompañia</h2><p>Ami-nia servisu retainer serbisu hanesan departamentu jurídiku ba Ita-nia kompañia, fó asisténsia legál lais, haree kontratu no kumpri lei serbisu ho kustu mensál fixu.</p>',
            ],
            'meta_title' => [
                'en' => 'Corporate Legal Retainer — Genny Legal Office',
                'id' => 'Retainer Hukum Perusahaan — Genny Legal Office',
                'pt' => 'Avença Jurídica para Empresas — Genny Legal Office',
                'tet' => 'Retainer Jurídiku Kompañia — Genny Legal Office',
            ],
            'banner_image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=1200&auto=format&fit=crop',
            'is_published' => true,
        ]);

        // 6. Navigation Menus
        Menu::truncate();
        
        // Header Menus
        $mHome = Menu::create([
            'title' => ['en' => 'Home', 'id' => 'Beranda', 'pt' => 'Início', 'tet' => 'Uma'],
            'type' => 'custom',
            'custom_url' => '/',
            'location' => 'header',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $mAbout = Menu::create([
            'title' => ['en' => 'About Us', 'id' => 'Tentang Kami', 'pt' => 'Sobre Nós', 'tet' => 'Kona-ba Ami'],
            'type' => 'page',
            'page_id' => $aboutPage->id,
            'location' => 'header',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $mPractice = Menu::create([
            'title' => ['en' => 'Practice Areas', 'id' => 'Bidang Praktik', 'pt' => 'Áreas de Atuação', 'tet' => 'Área Prátika'],
            'type' => 'custom',
            'custom_url' => '#practice-areas',
            'location' => 'header',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Submenus for Practice Areas
        $subPractices = PracticeArea::all();
        $subOrder = 1;
        foreach ($subPractices as $sp) {
            Menu::create([
                'parent_id' => $mPractice->id,
                'title' => $sp->title,
                'type' => 'custom',
                'custom_url' => '/practice-area/' . $sp->slug,
                'location' => 'header',
                'sort_order' => $subOrder++,
                'is_active' => true,
            ]);
        }

        $mRetainer = Menu::create([
            'title' => ['en' => 'Retainer', 'id' => 'Retainer', 'pt' => 'Avença', 'tet' => 'Retainer'],
            'type' => 'page',
            'page_id' => $retainerPage->id,
            'location' => 'header',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $mTeam = Menu::create([
            'title' => ['en' => 'Our Team', 'id' => 'Tim Advokat', 'pt' => 'Nossa Equipe', 'tet' => 'Ami-nia Ekipe'],
            'type' => 'custom',
            'custom_url' => '#team',
            'location' => 'header',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $mNews = Menu::create([
            'title' => ['en' => 'Insights', 'id' => 'Wawasan Hukum', 'pt' => 'Artigos', 'tet' => 'Notísias'],
            'type' => 'custom',
            'custom_url' => '#articles',
            'location' => 'header',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $mContact = Menu::create([
            'title' => ['en' => 'Contact', 'id' => 'Kontak', 'pt' => 'Contacto', 'tet' => 'Kontaktu'],
            'type' => 'custom',
            'custom_url' => '#consultation',
            'location' => 'header',
            'sort_order' => 7,
            'is_active' => true,
        ]);

        // Footer Menus
        Menu::create([
            'title' => ['en' => 'About Genny Legal Office', 'id' => 'Tentang Genny Legal Office', 'pt' => 'Sobre a Genny Legal', 'tet' => 'Kona-ba Genny Legal'],
            'type' => 'page',
            'page_id' => $aboutPage->id,
            'location' => 'footer',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Menu::create([
            'title' => ['en' => 'Monthly Retainer Plans', 'id' => 'Layanan Retainer Bulanan', 'pt' => 'Planos de Avença Mensal', 'tet' => 'Planu Retainer Mensál'],
            'type' => 'page',
            'page_id' => $retainerPage->id,
            'location' => 'footer',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Menu::create([
            'title' => ['en' => 'Core Practice Areas', 'id' => 'Bidang Layanan Utama', 'pt' => 'Principais Áreas de Atuação', 'tet' => 'Área Prátika Prinsipál'],
            'type' => 'custom',
            'custom_url' => '#practice-areas',
            'location' => 'footer',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Menu::create([
            'title' => ['en' => 'Direct Consultation Intake', 'id' => 'Pendaftaran Konsultasi', 'pt' => 'Agendamento Direto', 'tet' => 'Marka Konsultasaun'],
            'type' => 'custom',
            'custom_url' => '#consultation',
            'location' => 'footer',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // 7. Articles / News
        Article::truncate();
        Article::create([
            'title' => [
                'en' => 'Navigating Timor-Leste Private Investment Law: Tax Incentives and Foreign Ownership',
                'id' => 'Panduan Hukum Investasi Swasta Timor-Leste: Insentif Pajak dan Kepemilikan Asing',
                'pt' => 'Guia sobre a Lei do Investimento Privado em Timor-Leste: Benefícios Fiscais e Propriedade Estrangeira',
                'tet' => 'Maneja Lei Investimentu Privadu Timor-Leste: Insentivu Impostu no Na\'in Estranjeiru',
            ],
            'slug' => 'navigating-timor-leste-private-investment-law',
            'category' => ['en' => 'Investment Law', 'id' => 'Hukum Investasi', 'pt' => 'Direito do Investimento', 'tet' => 'Lei Investimentu'],
            'excerpt' => [
                'en' => 'An essential briefing for international investors detailing statutory tax exemptions, SERVE compliance, and capital repatriation rules.',
                'id' => 'Analisis penting bagi investor internasional mengenai fasilitas pembebasan pajak, kepatuhan SERVE, dan ketentuan repatriasi modal.',
                'pt' => 'Análise indispensável para investidores externos sobre isenções aduaneiras e certificação na TradeInvest.',
                'tet' => 'Analiza importante ba investidór estranjeiru sira konaba insentivu impostu no sertifikasaun TradeInvest.',
            ],
            'content' => [
                'en' => '<p>Timor-Leste presents a strategically positioned jurisdiction for regional commerce, backed by a USD-denominated fiscal economy and attractive statutory incentives under the Private Investment Law (Lei do Investimento Privado). Investors securing a Declaration of Investment Benefit (Certificado de Investidor) from TradeInvest can access multi-year income tax reductions, customs duty exemptions on capital machinery, and guaranteed foreign currency repatriation.</p><p>However, successful qualification demands rigorous corporate structuring: articles of association must reflect local employment quotas, environmental guidelines, and clear asset valuations verified by licensed accounting and legal practitioners.</p>',
                'id' => '<p>Timor-Leste memiliki posisi strategis untuk perdagangan regional dengan perekonomian berbasis mata uang Dolar AS (USD) serta insentif menarik di bawah Undang-Undang Investasi Swasta (Lei do Investimento Privado). Investor yang mengantongi Sertifikat Manfaat Investasi dari TradeInvest berhak atas pengurangan pajak penghasilan, pembebasan bea masuk mesin modal, dan jaminan repatriasi devisa.</p><p>Akan tetapi, kepatuhan hukum menuntut penyusunan anggaran dasar perusahaan yang cermat, pemenuhan kuota tenaga kerja lokal, dan audit aset yang akurat.</p>',
                'pt' => '<p>Timor-Leste oferece um regime favorável ao investimento privado com liquidação em USD e isenções fiscais competitivas através da TradeInvest.</p>',
                'tet' => '<p>Timor-Leste fó oportunidade boot ba investimentu ho osan Dólar (USD) no fasilidade impostu liuhusi TradeInvest.</p>',
            ],
            'featured_image' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Dr. Eugenia Brandao Dasilva',
            'published_at' => now()->subDays(3),
            'is_published' => true,
            'views_count' => 142,
        ]);

        Article::create([
            'title' => [
                'en' => 'Contract Audits: Why 48 Hours Can Save Months in Court',
                'id' => 'Audit Kontrak: Mengapa 48 Jam Mampu Mencegah Sengketa Pengadilan Berbulan-bulan',
                'pt' => 'Auditoria Contratual: Como 48 Horas Podem Evitar Meses em Tribunal',
                'tet' => 'Auditoria Kontratu: Tansá Oras 48 Bele Salva Fali Fulan Barak iha Tribunál',
            ],
            'slug' => 'contract-audits-48-hours-can-save-months-in-court',
            'category' => ['en' => 'Contract Law', 'id' => 'Hukum Perjanjian', 'pt' => 'Direito Contratual', 'tet' => 'Lei Kontratu'],
            'excerpt' => [
                'en' => 'How pre-execution contract scrubbing uncovers unilateral termination risks and defective arbitration clauses before liabilities crystallize.',
                'id' => 'Bagaimana audit klausul sebelum penandatanganan mampu mendeteksi risiko terminasi sepihak dan klausul arbitrase yang cacat sebelum sengketa terjadi.',
                'pt' => 'A importância da revisão jurídica preventiva para afastar cláusulas leoninas e penalidades desproporcionadas.',
                'tet' => 'Importánsia haree uluk kontratu antes asina hodi hasees klausula ne\'ebé la justu no fó prezuizu.',
            ],
            'content' => [
                'en' => '<p>In corporate transactions, standard commercial templates often conceal punitive indemnification clauses, ambiguous force majeure definitions, and defective dispute resolution mechanisms. A rapid 48-hour audit conducted by specialist legal counsel eliminates these vulnerabilities before signatures bind your balance sheet.</p>',
                'id' => '<p>Dalam transaksi bisnis, draf kontrak standar kerap menyembunyikan klausul ganti rugi yang memberatkan, definisi force majeure yang kabur, dan forum penyelesaian sengketa yang cacat hukum. Audit kontrak kilat 48 jam mengeliminasi celah tersebut sebelum dokumen mengikat neraca keuangan Anda.</p>',
                'pt' => '<p>Rever contratos antes da assinatura é a forma mais eficaz de proteger o património societário contra litígios futuros.</p>',
                'tet' => '<p>Revisaun legál ba kontratu antes asina proteje kompañia nia rikusoin husi problema iha futuru.</p>',
            ],
            'featured_image' => 'https://images.unsplash.com/photo-1450133064473-71024230f91b?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Antonio Guterres Freitas',
            'published_at' => now()->subDays(7),
            'is_published' => true,
            'views_count' => 98,
        ]);

        Article::create([
            'title' => [
                'en' => 'Establishing Tech Startups in Timor-Leste: IP Protection & Governance Checklist',
                'id' => 'Mendirikan Startup Teknologi di Timor-Leste: Panduan Perlindungan Hak Cipta & Tata Kelola',
                'pt' => 'Criação de Startups Tecnológicas em Timor-Leste: Proteção de Propriedade Intelectual',
                'tet' => 'Hari\'i Startups Teknolojia iha Timor-Leste: Protesaun Propriedade Intelektuál',
            ],
            'slug' => 'establishing-tech-startups-timor-leste-ip-checklist',
            'category' => ['en' => 'Startup & Digital Law', 'id' => 'Hukum Startup & Digital', 'pt' => 'Startups & Tecnologia', 'tet' => 'Startups & Teknolojia'],
            'excerpt' => [
                'en' => 'Step-by-step statutory essentials for tech founders: founder vesting covenants, software copyright registration, and payment gateway licensing.',
                'id' => 'Langkah penting hukum bagi pendiri startup: klausul vesting pemegang saham, perlindungan hak cipta kode program, dan perizinan gateway pembayaran.',
                'pt' => 'Checklist jurídico essencial para fundadores de tecnologia: cessão de código-fonte e pactos parassociais.',
                'tet' => 'Matadalan legál ba fundadór teknolójiku sira: akordu jestaun, proteje kódigu software no lisensa sistema pagamentu.',
            ],
            'content' => [
                'en' => '<p>As digital commerce accelerates across Dili and Southeast Asia, tech entrepreneurs must guarantee that code repositories, trademarks, and user databases are owned solely by the corporate legal entity rather than individual programmers or early co-founders.</p>',
                'id' => '<p>Seiring pesatnya ekonomi digital di Dili dan kawasan Asia Tenggara, para pendiri startup wajib memastikan bahwa hak cipta source code, merek dagang, dan basis data pengguna terdaftar atas nama badan hukum perusahaan secara sah.</p>',
                'pt' => '<p>Garantir que a propriedade intelectual pertence à sociedade comercial e não a indivíduos é o primeiro passo para o sucesso de uma startup.</p>',
                'tet' => '<p>Fundadór sira tenke asegura katak direitu propriedade intelektuál rejistu duni iha kompañia nia naran atu labele iha disputa.</p>',
            ],
            'featured_image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1200&auto=format&fit=crop',
            'author_name' => 'Mariana Ximenes Belo',
            'published_at' => now()->subDays(12),
            'is_published' => true,
            'views_count' => 215,
        ]);

        // 8. General Settings
        Setting::truncate();
        $settings = [
            'site_name' => [
                'en' => 'Genny Legal Office',
                'id' => 'Genny Legal Office',
                'pt' => 'Genny Legal Office',
                'tet' => 'Genny Legal Office',
            ],
            'site_tagline' => [
                'en' => 'Statutory Certainty, Proactive Risk Mitigation, and Commercial Dispute Advocacy',
                'id' => 'Kepastian Hukum, Mitigasi Risiko Proaktif, dan Advokasi Sengketa Komersial',
                'pt' => 'Certeza Jurídica, Mitigação Proativa de Riscos e Defesa Comercial',
                'tet' => 'Sertesa Legál, Mitigasaun Risku Proativu no Defende Disputa Komersiál',
            ],
            'address' => [
                'en' => 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste',
                'id' => 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste',
                'pt' => 'Rua de Nu Laran, Bairo Pite, Díli, Timor-Leste',
                'tet' => 'Rua de Nu Laran, Bairo Pite, Díli, Timor-Leste',
            ],
            'contact_email' => ['value' => 'info@gennylegal.com'],
            'contact_phone' => ['value' => '+67078743386'],
            'contact_whatsapp' => ['value' => '+67078743386'],
            'office_hours' => [
                'en' => 'Monday - Friday: 08:30 - 17:30 (TLT)',
                'id' => 'Senin - Jumat: 08:30 - 17:30 (TLT)',
                'pt' => 'Segunda a Sexta: 08:30 - 17:30 (TLT)',
                'tet' => 'Segunda to\'o Sesta: 08:30 - 17:30 (TLT)',
            ],
            'social_linkedin' => ['value' => 'https://linkedin.com/company/gennylegal'],
            'social_facebook' => ['value' => 'https://facebook.com/gennylegal'],
            'social_twitter' => ['value' => 'https://twitter.com/gennylegal'],
            'google_maps_embed' => ['value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3947.241513222165!2d125.5684!3d-8.5568!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2cfd600000000000%3A0x0!2sDili%2C+Timor-Leste!5e0!3m2!1sen!2s!4v1600000000000!5m2!1sen!2s'],
            'google_translate_api_key' => ['value' => config('services.google_translate.api_key', '')],
            'google_translate_auto_sync' => ['value' => '1'],
        ];

        foreach ($settings as $k => $v) {
            Setting::create([
                'key' => $k,
                'value' => $v,
                'group' => str_starts_with($k, 'social_') ? 'social' : (str_starts_with($k, 'google_') ? 'translation' : 'general'),
            ]);
        }

        require_once __DIR__ . '/BlogTestimonialPartnerSeeder.php';
        $this->call(BlogTestimonialPartnerSeeder::class);

        require_once __DIR__ . '/LanguageSeeder.php';
        $this->call(LanguageSeeder::class);

        require_once __DIR__ . '/AboutSectionSeeder.php';
        $this->call(AboutSectionSeeder::class);

        require_once __DIR__ . '/PracticeAreaSeeder.php';
        $this->call(PracticeAreaSeeder::class);

        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();
    }
}
