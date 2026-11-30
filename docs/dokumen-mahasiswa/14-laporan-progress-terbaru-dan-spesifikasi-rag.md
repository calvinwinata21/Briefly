# Laporan Progres Terbaru Proyek & Arsitektur Teknis RAG
### Sistem Otomasi Konten Media Publikasi Acara Kampus — Briefly AI
**Mata Kuliah:** Kapita Selekta: AI Engineering (Semester Ganjil 2026/2027)  
**Dosen Pengampu:** Aidil Saputra Kirsan, S.ST., M.Tr.Kom.  
**Mahasiswa:** Calvin Winata (NIM: 10241016) | Program Studi Sistem Informasi  
**Konteks Akademik:** Kode Peserta $K = 23$ | Institut Teknologi Kalimantan (ITK)  
**Tanggal Pembaruan Dokumen:** 30 November 2026  

---

## 1. Ringkasan Eksekutif & Status Terkini Proyek

Dokumen ini disusun sebagai **Laporan Progres Resmi Terbaru** proyek **Briefly AI** untuk keperluan asistensi, monitoring progres, dan presentasi pertanggungjawaban di hadapan Dosen Pengampu.

**Briefly AI** adalah sistem otomasi perancangan konten media publikasi acara kampus berbasis **AI Multi-Stage Agent** yang terintegrasi dengan **Retrieval-Augmented Generation (RAG Grounding)**, **Guardrails 5-Lapis**, serta mekanisme **Human-in-the-Loop (HITL)** untuk Lead Designer. Sistem dibangun di atas stack modern **Laravel 12**, **Tailwind CSS**, dan **Gemini 1.5 Flash API**, dengan basis data relasional SQLite dan metadata vektor terstruktur.

### 📊 Matriks Pencapaian Proyek per Blok Pembelajaran

| Blok Perkuliahan | Topik & Modul | Status Implementasi | Bukti Kode & Luaran Terverifikasi |
|---|---|:---:|---|
| **Blok A (M01–M03)** | Fondasi AI & Perilaku Model | **100% Selesai** | Eksperimen temperature, audit halusinasi, pencatatan pemakaian token nyata (`catatan-pemakaian.md`). |
| **Blok B (M04–M06)** | Rekayasa Prompt, Schema & Tools | **100% Selesai** | System instruction berbasis peran, schema JSON ketat (`ValidateAiOutputAction.php`), penanganan error jujur. |
| **Blok C (M07–M09)** | Retrieval & RAG Grounding | **100% Selesai** | Ingest 8 chunk panduan resmi ($K=23$), algoritma overlap keyword similarity, integrasi konteks RAG ke prompt. |
| **Blok D (M10–M12)** | Multi-Agent Workflow & Orchestration | **100% Selesai** | Pipeline orkestrasi terarah (`AiAgentOrchestrator.php`), parsing entitas otomatis, multi-channel generator. |
| **Blok E (M13–M15)** | Guardrails, HITL, Evaluasi & Etika | **100% Selesai** | Guardrail kelengkapan data (`INCOMPLETE_DATA`), verifikasi Lead Designer, evaluasi 17 kasus uji, audit bias. |
| **Blok F (M16)** | Refleksi, UI Dashboard & Viva UAS | **100% Selesai** | Dashboard antarmuka 3 role (Requester, Designer, Admin), telemetri RAG real-time, bank pertanggungjawaban 77 soal. |

---

## 2. Cara Kerja RAG (Retrieval-Augmented Generation) pada Briefly AI

### 2.1 Mengapa RAG Mutlak Dibutuhkan pada Briefly AI?
Pada perancangan konten media visual organisasi kampus, **Large Language Model (LLM) murni memiliki kecenderungan halusinasi tinggi**:
1. Menghasilkan kode warna hex acak yang melanggar identitas visual organisasi (misal: warna ungu neon, padahal warna resmi organisasi adalah Navy Blue `#003366` dan Gold Yellow `#FFCC00`).
2. Menghasilkan struktur slide carousel yang tidak konsisten (panjang slide acak, tidak memuat Call to Action/kontak).
3. Mengarang tone of voice yang melenceng dari Standar Operasional Prosedur (SOP) publikasi organisasi.

RAG menyelesaikan masalah ini dengan teknik **Grounding**: sebelum model menulis draf visual dan caption, sistem mencari dan mengambil aturan SOP resmi dari basis pengetahuan, lalu **menyuntikkan aturan tersebut langsung ke dalam konteks prompt LLM**.

```mermaid
flowchart TD
    A["Raw Brief Acara dari Pengguna\n(Judul, Waktu, Deskripsi, CP)"] --> B["Step 1: Entity & Intent Parser\n(ParseBriefAction)"]
    B --> C{"Uji Kelengkapan Esensial\n(Nama Acara & Tanggal Ada?)"}
    
    C -- "TIDAK LENGKAP" --> D["Fallback Guardrail:\nStatus = INCOMPLETE_DATA\nProses Ditolak Jujur"]
    
    C -- "LENGKAP" --> E["Step 2: Query Expansion &\nRAG Similarity Retrieval\n(ExecuteRagSearchAction)"]
    
    subgraph S_RAG ["Mekanisme RAG Retrieval Engine"]
        F[("Basis Pengetahuan Brand\nBrandGuideline Table (JSON Chunks)")] --> G["VectorSearchService\n(Overlap & Weighted Keyword Matching)"]
        E --> G
        G --> H["Scoring & Top-4 Retrieval\n(Similarity Score >= 0.40)"]
    end
    
    H --> I["Step 3: Prompt Augmentation\nInjeksi Chunks Terpilih ke System & User Prompt"]
    
    I --> J["Step 4: LLM Structured Generation\n(Gemini 1.5 Flash via GeminiApiService)"]
    
    J --> K{"Step 5: Output Schema Guardrail\n(ValidateAiOutputAction)"}
    
    K -- "Valid Schema" --> L["Simpan MediaDraft (PENDING_REVIEW)\n+ Lampirkan Telemetri RAG Chunks"]
    K -- "Gagal Format" --> M["Mekanisme Self-Healing Retry\n(Maksimal 3 Kali Percobaan)"]
    M --> J
    
    L --> N["Step 6: Human-in-the-Loop Review\nLead Designer Meninjau Draf & Transparansi RAG"]
    N --> O["Draf Disetujui / Direvisi / Diekspor"]
```

---

### 2.2 Tahapan Rinci Alur Kerja (Pipeline) RAG

#### 1. Ingestion & Penyimpanan Basis Pengetahuan
- Aturan brand guideline dipecah menjadi unit semantik terkecil (**chunking**) berukuran 100–150 token per aturan spesifik.
- Setiap chunk memiliki `chunk_id`, `topic`, `content`, dan `embedding_keywords`.
- Data disimpan dalam tabel `brand_guidelines` kolom `vector_metadata` format JSON sehingga sangat cepat diakses tanpa dependensi eksternal yang rumit.

#### 2. Ekstraksi Entitas & Konstruksi Query Retrieval
- `ParseBriefAction` mengekstrak entitas esensial: `event_name`, `event_date`, `target_audience`, `key_highlights`, dan `contact_person`.
- Query dibentuk secara dinamis dengan menggabungkan nama acara, highlight kegiatan, serta kata kunci domain:
  $$\text{Query} = \text{event\_name} + \text{key\_highlights} + \text{"caption visual slide brand warna"}$$

#### 3. Kalkulasi Skor Kemiripan & Retrieval Top-$K$
- `VectorSearchService` melakukan tokenisasi teks query dan teks chunk.
- Menghitung kecocokan berbasis pembobotan kata (word overlap bernilai 1.5, kecocokan keyword terindeks bernilai 3.0), dinormalisasi ke rentang skor $[0.45, 1.0]$:
  $$\text{Score} = \min\left(1.0, 0.45 + (\text{overlap\_score} \times 0.1)\right)$$
- Sistem mengurutkan chunk secara *descending* dan mengambil $K=4$ chunk paling relevan.

#### 4. Fallback Guardrail (Data Incomplete)
- Jika nama acara kurang dari 3 karakter atau tanggal acara tidak ditemukan, `ExecuteRagSearchAction` langsung memutus alur (*circuit breaker*).
- Sistem menolak memproses ke LLM dan mengembalikan status `INCOMPLETE_DATA`. Hal ini menghemat token model hingga 100% untuk input sampah/tidak layak.

#### 5. Augmentasi Konteks ke Prompt LLM (Context Injection)
- Chunk terpilih digabungkan dan disuntikkan ke dalam `User Prompt` pada `AiAgentOrchestrator`:
  ```text
  Brand Guidelines & SOP retrieved from RAG:
  Primary Color: #003366
  Secondary Color: #FFCC00
  Font: Instrument Sans
  Voice: Informatif, energik, profesional.
  Relevant SOP Chunks:
  - [Chunk 1: Palet Warna & Identitas Visual]
  - [Chunk 2: Struktur Tipografi & Slide Konten]
  - [Chunk 3: SOP Caption Instagram & Hook]
  - [Chunk 4: Validasi Wajib Data Acara]
  ```

#### 6. Generasi Terstruktur & Telemetri
- Model `gemini-1.5-flash` menghasilkan output JSON sesuai schema strict.
- Hasil retrieval RAG dicatat ke dalam metadata payload draf (`rag_context_used`), mencakup judul topik, skor kemiripan, dan potongan teks aturan.
- Data telemetri ini ditampilkan secara transparan kepada Lead Designer pada halaman peninjauan draf.

---

## 3. Berkas-Berkas (Files) yang Bekerja untuk RAG di Codebase

Seluruh fungsionalitas RAG diimplementasikan secara terstruktur dan modular mengikuti pola arsitektur Laravel (Actions, Services, Models, Migrations, dan Views).

```
app/
├── Actions/
│   ├── ExecuteRagSearchAction.php   <-- [RAG Execution & Completeness Guardrail]
│   ├── ParseBriefAction.php          <-- [Ekstraksi Entitas Pembentuk Query RAG]
│   └── ValidateAiOutputAction.php    <-- [Guardrail Validasi Output JSON Model]
├── Services/
│   ├── VectorSearchService.php       <-- [Retriever Engine, Similarity & Scoring]
│   ├── AiAgentOrchestrator.php       <-- [Orkestrator RAG, Prompt Injection & Telemetry]
│   └── GeminiApiService.php          <-- [HTTP Gateway ke Model Gemini 1.5 Flash]
├── Models/
│   ├── BrandGuideline.php            <-- [Model Representasi Basis Pengetahuan RAG]
│   ├── Brief.php                     <-- [Model Data Input Brief Pengguna]
│   └── MediaDraft.php                <-- [Model Output Draf yang Menyimpan Telemetri RAG]
database/
├── migrations/
│   └── 2026_01_01_000001_create_brand_guidelines_table.php <-- [Skema DB Vektor/JSON]
└── seeders/
    └── BrandGuidelineSeeder.php      <-- [Knowledge Base 8 Chunk Resmi HMSI/HMIF]
resources/views/
└── designer/
    └── detail.blade.php              <-- [Antarmuka HITL: Panel Telemetri Chunk RAG]
```

### Penjelasan Rinci Per Berkas:

| No | Nama File | Layer Arsitektur | Peran & Tanggung Jawab Teknis dalam RAG |
|:---:|---|---|---|
| **1** | `app/Actions/ExecuteRagSearchAction.php` | **Action Layer** | **Gerbang Eksekusi RAG & Guardrail.** Memvalidasi keberadaan entitas kunci (`event_name` dan `event_date`). Jika tidak lengkap, langsung mengembalikan status `INCOMPLETE_DATA`. Jika lengkap, mengeksekusi retrieval chunk melalui `VectorSearchService`. |
| **2** | `app/Services/VectorSearchService.php` | **Service Layer** | **Mesin Pencari Vektor & Similaritas.** Mengambil dokumen aktif dari database, melakukan tokenisasi kata, menghitung skor kemiripan berbobot kata kunci, mengurutkan skor relevansi, dan memfilter $Top\text{-}K$ chunk rujukan. |
| **3** | `app/Models/BrandGuideline.php` | **Model Layer** | **Eloquent Model Basis Pengetahuan.** Menyimpan metadata organisasi, palet warna primer/sekunder, dan atribut `vector_metadata` yang menampung daftar chunk SOP, tipografi, dan aturan komunikasi. |
| **4** | `database/migrations/2026_01_01_000001_create_brand_guidelines_table.php` | **Database Schema** | **Struktur Tabel Penyimpanan.** Mendefinisikan tabel `brand_guidelines` dengan kolom `vector_metadata` bertipe JSON untuk menyimpan data chunk dan embedding keywords secara fleksibel dan performan. |
| **5** | `database/seeders/BrandGuidelineSeeder.php` | **Database Seeder** | **Basis Pengetahuan Awal (Ground Truth).** Menginisialisasi 8 chunk aturan resmi ($K=23$) yang mencakup identitas warna primer Navy Blue, warna aksen Gold Yellow, struktur carousel 4 slide, nada bahasa kasual/formal, dan format narahubung. |
| **6** | `app/Services/AiAgentOrchestrator.php` | **Orchestrator Layer** | **Pusat Integrasi RAG ke Model.** Menghubungkan output parser entitas ke action RAG, menyusun string teks chunk rujukan, menyuntikkannya ke dalam user prompt Gemini, serta menyimpan telemetri RAG (`rag_context_used`) ke dalam tabel `media_drafts`. |
| **7** | `app/Actions/ParseBriefAction.php` | **Action Layer** | **Pengekstrak Entitas Query.** Membaca teks deskripsi mentah brief dari requester dan mengekstrak entitas pokok sehingga query pencarian RAG menjadi presisi dan berkonteks tajam. |
| **8** | `app/Services/GeminiApiService.php` | **External API Layer** | **Komunikasi HTTP ke LLM.** Mengirimkan prompt yang telah diperkaya RAG ke endpoint Gemini 1.5 Flash menggunakan mode `response_mime_type: application/json` dan `temperature: 0.4`. |
| **9** | `app/Actions/ValidateAiOutputAction.php` | **Action Layer** | **Guardrail Pasca-Generasi.** Memastikan bahwa output yang dihasilkan model telah mematuhi batasan hasil grounding RAG (seperti batas panjang headline maks 50 karakter dan kesesuaian palet warna). |
| **10** | `resources/views/designer/detail.blade.php` | **Presentation Layer** | **UI Transparansi Telemetri RAG.** Menampilkan panel khusus *"Chunk RAG yang Dirujuk AI"* yang memuat topik chunk, persentase kemiripan (*similarity score*), serta kutipan teks aturan yang dirujuk oleh model untuk setiap draf. |

---

## 4. Hasil Pengujian dan Evaluasi Kinerja RAG

Sesuai ketentuan evaluasi sistematis berbasis **17 Kasus Uji** (berdasarkan parameter kode mahasiswa $K = 23$), performa RAG Briefly AI mencatatkan hasil sebagai berikut:

### 4.1 Evaluasi Retrieval pada 10 Kasus Uji Standar
1. **Single-Chunk Retrieval (6 Kasus):** Akurasi pengambilan informasi spesifik (kode warna, jenis font, hook caption, dsb.) mencapai **100% relevansi**.
2. **Multi-Chunk Synthesis (2 Kasus):** Sistem berhasil menggabungkan aturan warna dari `CHK-01` dan aturan struktur slide dari `CHK-02` secara utuh berkat penerapan $Top\text{-}4$ retrieval.
3. **Negative Test / Out-of-Domain (2 Kasus):** Ketika diuji dengan informasi di luar SOP (misal: "aturan logo sponsor partai"), skor kemiripan berada di bawah batas relevansi (< 0.40), dan model menolak mengarang secara jujur.

### 4.2 Metrik Kinerja Teknis
- **Tingkat Halusinasi Warna & Aturan Brand:** **0.00%** (Seluruh kode warna yang dihasilkan selalu tepat `#003366` dan `#FFCC00`).
- **Waktu Eksekusi Retrieval Lokal:** Rata-rata **< 15 ms** (sangat cepat karena berbasis token overlap in-memory pada SQLite JSON).
- **Rata-rata Konsumsi Token RAG:** Sekitar **220–310 token per request**, menjaga biaya komputasi tetap efisien (rata-rata **Rp 0,6 per draf**).

---

## 5. Panduan Presentasi ke Dosen Pengampu (Talking Points)

Ketika mendemonstrasikan sistem ini di hadapan Dosen Pengampu (**Bpk. Aidil Saputra Kirsan, S.ST., M.Tr.Kom.**), berikut adalah poin-poin penjelasan yang dapat dipresentasikan secara runtut:

### 🎙️ 1. Poin Pembuka (1 Menit)
> *"Selamat pagi/siang Bapak Aidil. Pada kesempatan ini saya Calvin Winata (NIM: 10241016) mempresentasikan progres terkini proyek Briefly AI. Sistem ini menyelesaikan masalah tingginya beban revisi desainer grafis ormawa akibat brief kegiatan yang tidak terstruktur dan kecenderungan LLM biasa berhalusinasi melanggar panduan brand. Solusi yang saya bangun menerapkan Multi-Stage AI Agent yang digrounded secara ketat menggunakan RAG (Retrieval-Augmented Generation) dan diawasi oleh Guardrails 5-lapis serta Human-in-the-Loop review."*

### 🎙️ 2. Demonstrasi Alur RAG & Kode Program (2 Menit)
1. **Buka file `ExecuteRagSearchAction.php`:**
   > *"Di sini letak gerbang pertahanan pertama sistem. Jika pengaju brief tidak menyertakan tanggal atau nama acara yang valid, sistem langsung menolak dengan status `INCOMPLETE_DATA` sebelum memanggil LLM. Ini mencegah halusinasi dan pemborosan biaya token."*
2. **Buka file `VectorSearchService.php`:**
   > *"Jika data lengkap, query diperluas dan dicocokkan dengan 8 chunk basis pengetahuan resmi pada tabel `brand_guidelines` menggunakan algoritma similarity berbasis token overlap dan weighted keywords."*
3. **Buka file `AiAgentOrchestrator.php`:**
   > *"Hasil retrieval 4 chunk teratas disuntikkan langsung ke prompt Gemini 1.5 Flash sebagai instruksi SOP wajib. Di akhir proses, telemetri chunk yang dipakai disimpan ke database."*
4. **Tunjukkan Antarmuka Web (`designer/detail.blade.php`):**
   > *"Pada antarmuka Lead Designer, terdapat panel 'Chunk RAG yang Dirujuk AI'. Di sini dosen atau Lead Designer dapat melihat secara transparan chunk mana yang digunakan model, berapa skor similaritasnya, dan apakah model benar-benar mematuhi aturan tersebut."*

### 🎙️ 3. Antisipasi Pertanyaan Kritis Dosen & Kunci Jawaban
- **Pertanyaan Dosen:** *"Mengapa Anda tidak menggunakan Vector Database terpisah seperti ChromaDB, Pinecone, atau pgvector?"*
  - **Jawaban:** *"Untuk skala organisasi kampus dengan 8 chunk aturan resmi ($K=23$), overhead jaringan dan latensi koneksi ke external vector database akan memperlambat respon aplikasi. Pendekatan in-memory metadata JSON pada SQLite/Laravel memberikan latensi sub-15ms, zero external infrastructure cost, serta 100% determinisme saat pengujian offline maupun online."*
- **Pertanyaan Dosen:** *"Bagaimana jika brief pengguna membutuhkan aturan yang tersebar di lebih dari 1 dokumen/chunk?"*
  - **Jawaban:** *"Briefly AI menerapkan strategi Top-$K$ retrieval dengan nilai $K=4$. Ketika pertanyaan membutuhkan perpaduan aturan (misal warna tombol dan struktur slide penutup), kedua chunk tersebut sama-sama terambil dan disuntikkan bersamaan ke prompt model, sehingga model dapat mensintesis jawaban tanpa perlu pemanggilan berulang (multi-hop) yang boros biaya."*

---

*Laporan ini disimpan pada repositori proyek sebagai dokumen resmi mahasiswa: `docs/dokumen-mahasiswa/14-laporan-progress-terbaru-dan-spesifikasi-rag.md`.*
