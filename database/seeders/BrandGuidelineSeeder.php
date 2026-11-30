<?php

namespace Database\Seeders;

use App\Models\BrandGuideline;
use Illuminate\Database\Seeder;

class BrandGuidelineSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('docs/dokumen-sistem-briefly/brand-guidelines-kb/brand-guidelines-8-chunks.json');
        $chunks = [];

        if (file_exists($jsonPath)) {
            $rawChunks = json_decode(file_get_contents($jsonPath), true);
            if (is_array($rawChunks)) {
                $chunks = array_map(function ($item) {
                    return [
                        'chunk_id' => $item['code'] ?? ('chunk_'.($item['chunk_id'] ?? uniqid())),
                        'code' => $item['code'] ?? 'CHK',
                        'topic' => $item['rule_title'] ?? 'Panduan Brand',
                        'rule_title' => $item['rule_title'] ?? 'Panduan Brand',
                        'category' => $item['category'] ?? 'general',
                        'content' => $item['content'] ?? '',
                        'embedding_keywords' => $item['keywords'] ?? [],
                        'keywords' => $item['keywords'] ?? [],
                        'allowed_channels' => $item['allowed_channels'] ?? ['all'],
                    ];
                }, $rawChunks);
            }
        }

        // Fallback explicit 8 chunks conforming to K = 23 (5 + (23 mod 4) = 8 chunks)
        if (count($chunks) < 8) {
            $chunks = [
                [
                    'chunk_id' => 'CHK-01',
                    'code' => 'CHK-01',
                    'topic' => 'Palet Warna Primer Organisasi',
                    'rule_title' => 'Palet Warna Primer Organisasi',
                    'category' => 'color_primary',
                    'content' => 'Palet warna primer HMSI terdiri atas Dark Navy (#0F172A) sebagai latar utama mode gelap/resmi dan Royal Blue (#3B82F6) sebagai warna identitas kartu konten dan surface header. Rasio kontras teks terhadap latar wajib memenuhi standar WCAG AA minimal 4.5:1. Teks pada latar gelap wajib berwarna putih (#FFFFFF) atau Slate-100 (#F1F5F9).',
                    'embedding_keywords' => ['warna', 'palet', 'primary', 'navy', 'blue', 'latar', 'kontras', 'hex', '#0F172A', '#3B82F6'],
                    'keywords' => ['warna', 'palet', 'primary', 'navy', 'blue', 'latar', 'kontras', 'hex', '#0F172A', '#3B82F6'],
                    'allowed_channels' => ['all'],
                ],
                [
                    'chunk_id' => 'CHK-02',
                    'code' => 'CHK-02',
                    'topic' => 'Warna Aksen dan Tombol Aksi (CTA)',
                    'rule_title' => 'Warna Aksen dan Tombol Aksi (CTA)',
                    'category' => 'color_accent',
                    'content' => 'Warna aksen wajib menggunakan Amber Gold (#F59E0B) untuk penekanan tanggal penting, batas pendaftaran, dan tombol Call to Action (CTA). Warna Emerald (#10B981) digunakan untuk status pendaftaran dibuka atau gratis. Dilarang keras menggunakan warna neon, merah muda menyala, atau gradasi pelangi yang merusak identitas resmi.',
                    'embedding_keywords' => ['aksen', 'tombol', 'cta', 'amber', 'emas', 'emerald', 'deadline', 'daftar', '#F59E0B', '#10B981'],
                    'keywords' => ['aksen', 'tombol', 'cta', 'amber', 'emas', 'emerald', 'deadline', 'daftar', '#F59E0B', '#10B981'],
                    'allowed_channels' => ['all'],
                ],
                [
                    'chunk_id' => 'CHK-03',
                    'code' => 'CHK-03',
                    'topic' => 'Tipografi Judul dan Headline Visual',
                    'rule_title' => 'Tipografi Judul dan Headline Visual',
                    'category' => 'typography_heading',
                    'content' => 'Font headline utama wajib menggunakan Plus Jakarta Sans atau Inter berbobot Bold (700) atau ExtraBold (800). Ukuran proporsional minimal 28pt setara visual poster. Judul harus ringkas, maksimal 8 kata, dan tidak menggunakan tanda seru berulang (cukup satu jika ada).',
                    'embedding_keywords' => ['font', 'tipografi', 'heading', 'judul', 'plus jakarta sans', 'inter', 'bold', 'headline'],
                    'keywords' => ['font', 'tipografi', 'heading', 'judul', 'plus jakarta sans', 'inter', 'bold', 'headline'],
                    'allowed_channels' => ['visual_slides'],
                ],
                [
                    'chunk_id' => 'CHK-04',
                    'code' => 'CHK-04',
                    'topic' => 'Tipografi Teks Isi dan Keterbacaan',
                    'rule_title' => 'Tipografi Teks Isi dan Keterbacaan',
                    'category' => 'typography_body',
                    'content' => 'Teks isi (body text) menggunakan font Inter atau Roboto berbobot Regular (400) atau Medium (500) dengan line-height 1.5. Ukuran setara minimal 14pt pada layar ponsel. Paragraf deskripsi dalam satu slide visual tidak boleh melebihi 35 kata agar slide tetap bersih dan mudah dipindai mata.',
                    'embedding_keywords' => ['body', 'teks', 'font', 'inter', 'roboto', 'paragraf', 'keterbacaan', 'ukuran'],
                    'keywords' => ['body', 'teks', 'font', 'inter', 'roboto', 'paragraf', 'keterbacaan', 'ukuran'],
                    'allowed_channels' => ['visual_slides'],
                ],
                [
                    'chunk_id' => 'CHK-05',
                    'code' => 'CHK-05',
                    'topic' => 'Arsitektur 4 Slide Carousel Publikasi',
                    'rule_title' => 'Arsitektur 4 Slide Carousel Publikasi',
                    'category' => 'layout_structure',
                    'content' => 'Materi promosi carousel wajib dirancang tepat dalam 4 slide berurutan: Slide 1 (Hook/Headline penarik perhatian dan nama acara), Slide 2 (Problem/Konteks permasalahan yang dijawab acara), Slide 3 (Offering/Silabus materi, benefit, narasumber), Slide 4 (Call to Action/Detail tanggal, tautan pendaftaran, dan narahubung).',
                    'embedding_keywords' => ['carousel', 'slide', 'hook', 'problem', 'offering', 'cta', 'struktur', '4 slide', 'tata letak'],
                    'keywords' => ['carousel', 'slide', 'hook', 'problem', 'offering', 'cta', 'struktur', '4 slide', 'tata letak'],
                    'allowed_channels' => ['visual_slides'],
                ],
                [
                    'chunk_id' => 'CHK-06',
                    'code' => 'CHK-06',
                    'topic' => 'Tone of Voice Kasual Energik (Mahasiswa)',
                    'rule_title' => 'Tone of Voice Kasual Energik (Mahasiswa)',
                    'category' => 'voice_casual',
                    'content' => 'Gaya komunikasi kasual berenergi (casual_energetic) menggunakan sapaan akrab \'Halo Rekan SI!\' atau \'Hai Sobat Kampus!\'. Kalimat bernada optimis, mengajak kolaborasi, menggunakan kata kerja aktif, dan dibatasi maksimal 3 emoji relevan per postingan. Cocok untuk workshop, kompetisi, dan gathering santai.',
                    'embedding_keywords' => ['nada', 'tone', 'kasual', 'energetik', 'casual_energetic', 'rekan si', 'emoji', 'santai', 'lomba'],
                    'keywords' => ['nada', 'tone', 'kasual', 'energetik', 'casual_energetic', 'rekan si', 'emoji', 'santai', 'lomba'],
                    'allowed_channels' => ['instagram', 'whatsapp_broadcast'],
                ],
                [
                    'chunk_id' => 'CHK-07',
                    'code' => 'CHK-07',
                    'topic' => 'Tone of Voice Formal Akademik',
                    'rule_title' => 'Tone of Voice Formal Akademik',
                    'category' => 'voice_formal',
                    'content' => 'Gaya komunikasi formal akademik (formal_academic) menggunakan bahasa Indonesia baku sesuai EYD, sapaan \'Yth. Sivitas Akademika dan Rekan Mahasiswa\'. Struktur kalimat pasif/objektif, tanpa bahasa gaul/slang, dan tanpa emoji dekoratif. Wajib digunakan untuk seminar nasional, kuliah tamu, yudisium, dan pengumuman beasiswa.',
                    'embedding_keywords' => ['formal', 'akademik', 'formal_academic', 'baku', 'eyd', 'seminar', 'sivitas akademika', 'kuliah tamu'],
                    'keywords' => ['formal', 'akademik', 'formal_academic', 'baku', 'eyd', 'seminar', 'sivitas akademika', 'kuliah tamu'],
                    'allowed_channels' => ['linkedin_post', 'whatsapp_broadcast'],
                ],
                [
                    'chunk_id' => 'CHK-08',
                    'code' => 'CHK-08',
                    'topic' => 'Aturan Kanal Publikasi dan Tagar Resmi',
                    'rule_title' => 'Aturan Kanal Publikasi dan Tagar Resmi',
                    'category' => 'channels_hashtags',
                    'content' => 'Setiap publikasi Instagram wajib mencantumkan tagar resmi: #HMSIJuara #SistemInformasi #KapitaSelektaAI #EventKampus. Salinan WhatsApp wajib menggunakan format Markdown tebal (*bold*) pada tanggal acara dan tautan pendaftaran dalam format wa.me/628... Salinan LinkedIn wajib berfokus pada pengembangan karir dan kompetensi industri.',
                    'embedding_keywords' => ['tagar', 'hashtag', 'instagram', 'whatsapp', 'linkedin', 'broadcast', 'wa.me', 'saluran'],
                    'keywords' => ['tagar', 'hashtag', 'instagram', 'whatsapp', 'linkedin', 'broadcast', 'wa.me', 'saluran'],
                    'allowed_channels' => ['instagram', 'whatsapp_broadcast', 'linkedin_post'],
                ],
            ];
        }

        BrandGuideline::updateOrCreate(
            ['id' => 1],
            [
                'organization_name' => 'Himpunan Mahasiswa Sistem Informasi (HMSI)',
                'primary_color_hex' => '#0F172A',
                'secondary_color_hex' => '#3B82F6',
                'document_path' => 'rag_documents/brand_guideline_hmsi_2026.pdf',
                'vector_metadata' => [
                    'brand_voice' => 'Informatif, energik, profesional, dan ramah mahasiswa.',
                    'font_recommendation' => 'Plus Jakarta Sans, Inter, Roboto',
                    'prohibited_elements' => 'Dilarang menggunakan warna neon/magenta, dilarang merusak rasio logo, dilarang singkatan tidak resmi.',
                    'hashtag_rules' => ['#HMSIJuara', '#SistemInformasi', '#KapitaSelektaAI', '#EventKampus'],
                    'color_palette' => [
                        'primary' => '#0F172A',
                        'secondary' => '#3B82F6',
                        'accent' => '#F59E0B',
                        'success' => '#10B981',
                        'background_light' => '#F8FAFC',
                        'dark_surface' => '#0F172A',
                    ],
                    'rag_chunks' => $chunks,
                ],
            ]
        );
    }
}
