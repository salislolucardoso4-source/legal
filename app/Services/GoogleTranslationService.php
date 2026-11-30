<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleTranslationService
{
    protected ?string $apiKey;
    protected string $endpoint;
    protected array $supportedLocales = ['en', 'id', 'pt', 'tet'];

    public function __construct()
    {
        $this->apiKey = config('services.google_translate.api_key');
        $this->endpoint = config('services.google_translate.endpoint', 'https://translation.googleapis.com/language/translate/v2');
    }

    /**
     * Translate a single text string from source to target locale with caching.
     */
    public function translate(string $text, string $target, string $source = 'en'): string
    {
        $trimmed = trim($text);
        if ($trimmed === '' || $target === $source) {
            return $text;
        }

        // Cache key based on md5 hash
        $cacheKey = "gt_trans_{$source}_{$target}_" . md5($trimmed);

        return Cache::rememberForever($cacheKey, function () use ($trimmed, $target, $source) {
            if (!empty($this->apiKey)) {
                try {
                    $googleTarget = $this->mapLocaleToGoogleCode($target);
                    $googleSource = $this->mapLocaleToGoogleCode($source);

                    $response = Http::timeout(10)->post("{$this->endpoint}?key={$this->apiKey}", [
                        'q' => $trimmed,
                        'source' => $googleSource,
                        'target' => $googleTarget,
                        'format' => str_contains($trimmed, '<') ? 'html' : 'text',
                    ]);

                    if ($response->successful()) {
                        $data = $response->json();
                        if (isset($data['data']['translations'][0]['translatedText'])) {
                            return html_entity_decode($data['data']['translations'][0]['translatedText'], ENT_QUOTES, 'UTF-8');
                        }
                    } else {
                        Log::warning('Google Translate API error: ' . $response->body());
                    }
                } catch (\Throwable $e) {
                    Log::error('Google Translate Exception: ' . $e->getMessage());
                }
            }

            // Fallback translation when API key is empty or API call fails or for Tetum
            return $this->fallbackTranslate($trimmed, $target, $source);
        });
    }

    /**
     * Translate text to all other supported locales (e.g. id, pt, tet)
     */
    public function translateToAll(string $text, string $source = 'en'): array
    {
        $results = [$source => $text];
        foreach ($this->supportedLocales as $locale) {
            if ($locale !== $source) {
                $results[$locale] = $this->translate($text, $locale, $source);
            }
        }
        return $results;
    }

    /**
     * Map internal locale codes to Google Translate API language codes.
     */
    protected function mapLocaleToGoogleCode(string $locale): string
    {
        return match ($locale) {
            'tet' => 'tet', // Tetum (ISO 639-3)
            'id' => 'id',  // Indonesian
            'pt' => 'pt',  // Portuguese
            default => 'en',
        };
    }

    /**
     * High quality legal & corporate dictionary fallback translation
     * for seamless development, testing, and offline resilience.
     */
    protected function fallbackTranslate(string $text, string $target, string $source = 'en'): string
    {
        // Tetum specific legal & UI dictionary
        $tetumDict = [
            'Home' => 'Uma',
            'About Us' => 'Kona-ba Ami',
            'About' => 'Kona-ba',
            'Services' => 'Servisu Sira',
            'Practice Areas' => 'Área Prátika Lei',
            'Legal Services' => 'Servisu Jurídiku',
            'Our Team' => 'Ami-nia Ekipe',
            'Lawyers' => 'Advogadu Sira',
            'News' => 'Notísias',
            'Articles' => 'Artigu Sira',
            'Legal Updates' => 'Atualizasaun Lei',
            'Contact' => 'Kontaktu',
            'Contact Us' => 'Kontaktu Ami',
            'Consultation' => 'Konsultasaun',
            'Book Consultation' => 'Marka Konsultasaun',
            'Read More' => 'Lee Liután',
            'View All' => 'Haree Hotu',
            'Get in Touch' => 'Halo Kontaktu',
            'Send Message' => 'Haruka Mensajen',
            'Full Name' => 'Naran Kompletu',
            'Email Address' => 'Enderesu Email',
            'Phone Number' => 'Númeru Telefoni',
            'Subject' => 'Asuntu',
            'Message' => 'Mensajen',
            'Corporate Legal Advisory & Tech Startups' => 'Asesoria Jurídika Korporativa & Tech Startups',
            'Contract Audit & Legal Opinion' => 'Auditoria Kontratu & Pareser Jurídiku',
            'Company Formation & Licensing' => 'Konstituisaun Kompañia & Lisensiamentu',
            'Monthly Corporate Retainer' => 'Retainer Mensál Korporativu',
            'Investment Law & Cross-Border Advisory' => 'Lei Investimentu & Asesoria Transfronteirisa',
            'Commercial Dispute Resolution & Litigation' => 'Rezoluisaun Disputa Komersiál & Litísiu',
            'Managing Partner & Founder' => 'Sósiu Jerente & Fundadór',
            'Senior Legal Counsel' => 'Konselleiru Jurídiku Sénior',
            'Associate Lawyer' => 'Advogadu Asosiadu',
            'Legal Consultant' => 'Konsultór Jurídiku',
            'Genny Legal Office' => 'Genny Legal Office',
            'Dili, Timor-Leste' => 'Dili, Timor-Leste',
            'Delivering strategic legal clarity and commercial protection' => 'Fó klaresimentu estratéjiku legál no protesaun komersiál',
            'All Rights Reserved' => 'Direitu Hotu Protejidu',
        ];

        // Portuguese specific legal & UI dictionary
        $ptDict = [
            'Home' => 'Início',
            'About Us' => 'Sobre Nós',
            'About' => 'Sobre',
            'Services' => 'Serviços',
            'Practice Areas' => 'Áreas de Atuação',
            'Legal Services' => 'Serviços Jurídicos',
            'Our Team' => 'Nossa Equipe',
            'Lawyers' => 'Advogados',
            'News' => 'Notícias',
            'Articles' => 'Artigos',
            'Legal Updates' => 'Atualizações Jurídicas',
            'Contact' => 'Contato',
            'Contact Us' => 'Fale Conosco',
            'Consultation' => 'Consulta',
            'Book Consultation' => 'Agendar Consulta',
            'Read More' => 'Leia Mais',
            'View All' => 'Ver Todos',
            'Get in Touch' => 'Entre em Contato',
            'Send Message' => 'Enviar Mensagem',
            'Full Name' => 'Nome Completo',
            'Email Address' => 'Endereço de E-mail',
            'Phone Number' => 'Telefone',
            'Subject' => 'Assunto',
            'Message' => 'Mensagem',
            'Corporate Legal Advisory & Tech Startups' => 'Assessoria Jurídica Corporativa & Startups',
            'Contract Audit & Legal Opinion' => 'Auditoria de Contratos & Parecer Jurídico',
            'Company Formation & Licensing' => 'Constituição de Empresas & Licenciamento',
            'Monthly Corporate Retainer' => 'Retainer Corporativo Mensal',
            'Investment Law & Cross-Border Advisory' => 'Direito de Investimento & Assessoria Internacional',
            'Commercial Dispute Resolution & Litigation' => 'Resolução de Conflitos Comerciais & Contencioso',
            'Managing Partner & Founder' => 'Sócia Fundadora & Administradora',
            'Senior Legal Counsel' => 'Consultor Jurídico Sênior',
            'Associate Lawyer' => 'Advogado Associado',
            'Legal Consultant' => 'Consultor Jurídico',
            'Genny Legal Office' => 'Genny Legal Office',
            'Dili, Timor-Leste' => 'Díli, Timor-Leste',
            'Delivering strategic legal clarity and commercial protection' => 'Proporcionando clareza jurídica estratégica e proteção comercial',
            'All Rights Reserved' => 'Todos os Direitos Reservados',
        ];

        // Indonesian specific legal & UI dictionary
        $idDict = [
            'Home' => 'Beranda',
            'About Us' => 'Tentang Kami',
            'About' => 'Tentang',
            'Services' => 'Layanan',
            'Practice Areas' => 'Bidang Praktik Hukum',
            'Legal Services' => 'Layanan Hukum',
            'Our Team' => 'Tim Advokat',
            'Lawyers' => 'Advokat & Pengacara',
            'News' => 'Berita',
            'Articles' => 'Artikel Hukum',
            'Legal Updates' => 'Kabar Hukum Terkini',
            'Contact' => 'Kontak',
            'Contact Us' => 'Hubungi Kami',
            'Consultation' => 'Konsultasi',
            'Book Consultation' => 'Jadwalkan Konsultasi',
            'Read More' => 'Baca Selengkapnya',
            'View All' => 'Lihat Semua',
            'Get in Touch' => 'Hubungi Kami',
            'Send Message' => 'Kirim Pesan',
            'Full Name' => 'Nama Lengkap',
            'Email Address' => 'Alamat Email',
            'Phone Number' => 'Nomor Telepon',
            'Subject' => 'Subjek',
            'Message' => 'Pesan',
            'Corporate Legal Advisory & Tech Startups' => 'Konsultasi Hukum Korporasi & Startup Teknologi',
            'Contract Audit & Legal Opinion' => 'Audit Kontrak & Pendapat Hukum (Legal Opinion)',
            'Company Formation & Licensing' => 'Pendirian Perusahaan & Perizinan Usaha',
            'Monthly Corporate Retainer' => 'Layanan Retainer Hukum Korporasi Bulanan',
            'Investment Law & Cross-Border Advisory' => 'Hukum Investasi & Transaksi Internasional',
            'Commercial Dispute Resolution & Litigation' => 'Penyelesaian Sengketa Komersial & Litigasi',
            'Managing Partner & Founder' => 'Managing Partner & Pendiri',
            'Senior Legal Counsel' => 'Konsultan Hukum Senior',
            'Associate Lawyer' => 'Advokat Rekan',
            'Legal Consultant' => 'Konsultan Hukum',
            'Genny Legal Office' => 'Genny Legal Office',
            'Dili, Timor-Leste' => 'Dili, Timor-Leste',
            'Delivering strategic legal clarity and commercial protection' => 'Menghadirkan kepastian hukum strategis dan perlindungan komersial',
            'All Rights Reserved' => 'Hak Cipta Dilindungi',
        ];

        $dict = match ($target) {
            'tet' => $tetumDict,
            'pt' => $ptDict,
            'id' => $idDict,
            default => [],
        };

        if (isset($dict[$text])) {
            return $dict[$text];
        }

        // Check if substring replacement matches
        $translated = $text;
        foreach ($dict as $enWord => $transWord) {
            if (str_contains($translated, $enWord)) {
                $translated = str_replace($enWord, $transWord, $translated);
            }
        }

        if ($translated !== $text) {
            return $translated;
        }

        // Return with gentle language notation if not in dictionary
        return match ($target) {
            'id' => "[ID] {$text}",
            'pt' => "[PT] {$text}",
            'tet' => "[TET] {$text}",
            default => $text,
        };
    }
}
