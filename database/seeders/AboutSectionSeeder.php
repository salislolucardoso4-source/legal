<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use Illuminate\Database\Seeder;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        if (AboutSection::count() > 0) {
            return;
        }

        AboutSection::create([
            'section_tag' => [
                'en' => 'About Genny Legal Office',
                'id' => 'Tentang Genny Legal Office',
                'pt' => 'Sobre o Genny Legal Office',
                'tet' => 'Kona-ba Genny Legal Office',
            ],
            'title' => [
                'en' => 'Redefining Corporate & Strategic Legal Counsel in Timor-Leste',
                'id' => 'Mendefinisikan Ulang Konsultasi Hukum Korporasi & Strategis di Timor-Leste',
                'pt' => 'Redefinindo a Consultoria Jurídica Empresarial e Estratégica em Timor-Leste',
                'tet' => 'Redefine Konsellu Jurídiku Korporativu no Estratéjiku iha Timor-Leste',
            ],
            'description' => [
                'en' => 'Headquartered in Dili, Timor-Leste, <strong>Genny Legal Office (GLO)</strong> redefines corporate legal advisory for ambitious corporations, tech startups, and international investors. Led by <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, our firm blends acute statutory mastery with agile commercial strategy.',
                'id' => 'Berkantor pusat di Dili, Timor-Leste, <strong>Genny Legal Office (GLO)</strong> menghadirkan layanan penasihat hukum korporasi bagi perusahaan ambisius, startup teknologi, dan investor internasional. Dipimpin oleh <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, firma kami memadukan penguasaan regulasi yang mendalam dengan strategi komersial yang tangkas.',
                'pt' => 'Com sede em Díli, Timor-Leste, o <strong>Genny Legal Office (GLO)</strong> redefine a assessoria jurídica empresarial para empresas ambiciosas, startups tecnológicas e investidores internacionais. Liderado pela <strong>Dra. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, o nosso escritório alia rigor jurídico a uma estratégia comercial ágil.',
                'tet' => 'Ho sede iha Dili, Timor-Leste, <strong>Genny Legal Office (GLO)</strong> oferese konsellu jurídiku korporativu ba empreza sira, startup teknolojia, no investidór internasionál sira. Lidera husi <strong>Dr. Eugenia Brandao Dasilva, SH., M.Hum.</strong>, ami-nia eskritóriu kombina domíniu lei kle\'an ho estratéjia komersiál ne\'ebé ájil.',
            ],
            'image_path' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?q=80&w=900&auto=format&fit=crop',
            'badge_title' => [
                'en' => 'GENNY LEGAL OFFICE',
                'id' => 'GENNY LEGAL OFFICE',
                'pt' => 'GENNY LEGAL OFFICE',
                'tet' => 'GENNY LEGAL OFFICE',
            ],
            'badge_subtitle' => [
                'en' => 'Providing statutory certainty & corporate protection in Timor-Leste',
                'id' => 'Memberikan kepastian hukum & perlindungan korporasi di Timor-Leste',
                'pt' => 'Garantindo segurança jurídica e proteção empresarial em Timor-Leste',
                'tet' => 'Fó sertesa legál no protesaun korporativu iha Timor-Leste',
            ],
            'feature_1_title' => [
                'en' => 'Statutory Certainty',
                'id' => 'Kepastian Hukum',
                'pt' => 'Segurança Jurídica',
                'tet' => 'Sertesa Legál',
            ],
            'feature_1_desc' => [
                'en' => 'Grounding every business move in authoritative jurisprudence and compliance.',
                'id' => 'Mendasari setiap langkah bisnis dengan yurisprudensi dan kepatuhan regulasi yang kuat.',
                'pt' => 'Alicerçando cada decisão empresarial em jurisprudência sólida e conformidade legal.',
                'tet' => 'Bazeia kada pasu negósiu ba jurisprudénsia no kumprimentu lei ne\'ebé forte.',
            ],
            'feature_2_title' => [
                'en' => 'Fee Transparency',
                'id' => 'Transparansi Biaya',
                'pt' => 'Transparência de Honorários',
                'tet' => 'Transparénsia Kustu',
            ],
            'feature_2_desc' => [
                'en' => 'Predictable monthly retainers and fixed contract review milestones.',
                'id' => 'Skema retainer bulanan yang terukur dan biaya tinjauan kontrak yang transparan.',
                'pt' => 'Avenças mensais previsíveis e honorários claros para revisão contratual.',
                'tet' => 'Retainer fulan-fulan ne\'ebé klaru no kustu revizaun kontratu ne\'ebé transparente.',
            ],
            'feature_3_title' => [
                'en' => '48-Hour SLAs',
                'id' => 'SLA 48 Jam',
                'pt' => 'SLA de 48 Horas',
                'tet' => 'SLA Oras 48',
            ],
            'feature_3_desc' => [
                'en' => 'Rapid legal opinion turnarounds for critical cross-border deals.',
                'id' => 'Penyelesaian opini hukum secara cepat untuk transaksi lintas batas yang krusial.',
                'pt' => 'Respostas céleres em pareceres jurídicos para operações transfronteiriças críticas.',
                'tet' => 'Resposta lailais ba opiniaun legál iha transasaun internasionál ne\'ebé importante.',
            ],
            'feature_4_title' => [
                'en' => 'Multilingual Team',
                'id' => 'Tim Multibahasa',
                'pt' => 'Equipa Multilingue',
                'tet' => 'Ekipa Multilinge',
            ],
            'feature_4_desc' => [
                'en' => 'Fluent in English, Portuguese, Tetum, and Indonesian jurisdictions.',
                'id' => 'Fasih dalam bahasa Inggris, Portugis, Tetum, dan hukum Indonesia.',
                'pt' => 'Fluente em Inglês, Português, Tétum e jurisdição Indonésia.',
                'tet' => 'Fluente iha lian Inglés, Portugés, Tetun, no jurisdisaun Indonézia.',
            ],
            'primary_btn_text' => [
                'en' => 'Learn More',
                'id' => 'Pelajari Selengkapnya',
                'pt' => 'Saber Mais',
                'tet' => 'Hatene Liután',
            ],
            'primary_btn_url' => '/page/about-us',
            'secondary_btn_text' => [
                'en' => 'Schedule Consultation',
                'id' => 'Jadwalkan Konsultasi',
                'pt' => 'Agendar Consulta',
                'tet' => 'Ajenda Konsultasaun',
            ],
            'secondary_btn_url' => '#consultation',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
