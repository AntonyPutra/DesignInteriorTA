/**
 * Pratama Design Studio — Multilingual Translation Controller (ID <-> EN)
 * Seamlessly switches entire website text instantly with persistent preference.
 */
(() => {
  const translations = {
    id: {
      // Nav
      "nav.home": "Beranda",
      "nav.about": "Tentang",
      "nav.services": "Layanan",
      "nav.portfolio": "Portofolio",
      "nav.ai_search": "Cari AI",
      "nav.ai_portfolio": "Cari AI Portofolio",
      "nav.estimator": "Estimator",
      "nav.estimator_group": "Kalkulator Estimasi",
      "nav.cost_estimator": "Cost Estimator",
      "nav.cost_estimator_sub": "Kalkulator Standar RAB",
      "nav.ai_estimator": "AI Smart Estimator",
      "nav.ai_estimator_sub": "RAB Otomatis via AI",
      "nav.contact": "Kontak",
      "nav.consult": "Konsultasi",
      "nav.mode_label": "Mode Tampilan",
      "nav.lang_label": "Pilihan Bahasa",

      // Footer & AI Portfolio
      "footer.menu_title": "Menu Utama",
      "footer.contact_title": "Hubungi Kami",
      "footer.location_title": "Lokasi Kami",
      "ai_port.placeholder": "Ceritakan ruangan impian Anda (misal: dapur kayu ala Japandi)...",
      "ai_port.btn_search": "Cari Inspirasi",
      "ai_port.showing_for": "Menampilkan hasil AI untuk:",
      "ai_port.reset": "Reset Pencarian",
      "ai_port.all": "Semua",
      "ai_port.in_category": "dalam kategori",
      "ai_port.cta_title": "Tertarik dengan Proyek Serupa?",
      "ai_port.cta_desc": "Konsultasikan kebutuhan desain interior Anda bersama kami. Gratis pre-layout concept sebelum agreement.",
      "ai_port.cta_btn": "Konsultasi Proyek",

      // Services Subpage
      "services.page_eyebrow": "What We Do",
      "services.page_desc": "Kami menyediakan layanan desain interior & exterior yang komprehensif — dari konsultasi awal hingga proyek selesai.",
      "services.sec_eyebrow": "Layanan Lengkap",
      "services.sec_title": "Solusi Interior & Exterior Design",
      "services.sec_desc": "Setiap layanan kami dirancang untuk memberikan hasil terbaik sesuai kebutuhan dan anggaran Anda.",
      "services.how_eyebrow": "Proses Kerja",
      "services.how_title": "Bagaimana Kami Bekerja",
      "services.step1_title": "Hubungi Kami",
      "services.step1_desc": "Hubungi via WhatsApp atau isi form konsultasi online.",
      "services.step2_title": "Diskusi & Survey",
      "services.step2_desc": "Tim kami akan diskusi kebutuhan dan survey lokasi Anda.",
      "services.step3_title": "Desain & Proposal",
      "services.step3_desc": "Kami siapkan desain 3D, RAB, dan proposal lengkap.",
      "services.step4_title": "Eksekusi & Serah Terima",
      "services.step4_desc": "Proses fit-out dengan pengawasan ketat hingga selesai.",
      "services.cta_title": "Siap Memulai Proyek Anda?",
      "services.cta_desc": "Konsultasikan kebutuhan desain interior Anda. Gratis pre-layout concept sebelum agreement.",
      "services.cta_btn": "Konsultasi Sekarang",
      "services.card_cta": "Konsultasi Layanan Ini",

      // About Default Description & Portfolio Callout
      "about.company_default_desc": "Pratama Design Studio adalah perusahaan desain interior dan eksterior yang berdiri sejak tahun 2021, berlokasi di Jakarta, Indonesia. Kami berkomitmen untuk menghadirkan solusi desain yang estetis, fungsional, dan sesuai dengan kebutuhan serta budget klien.\n\nDengan pengalaman menangani berbagai proyek mulai dari residential, F&B, office, hingga booth, kami siap mewujudkan ruang impian Anda menjadi kenyataan.",
      "portfolio.callout_eyebrow": "Konsultasi Desain & Build",
      "portfolio.callout_title": "Tertarik Mewujudkan Ruang Impian Anda?",
      "portfolio.callout_desc": "Diskusikan ide, ukuran ruang, dan preferensi estetika Anda bersama tim arsitek dan desainer interior Pratama.",
      "portfolio.callout_btn": "Konsultasikan Proyek",

      // Modal aliases & file upload
      "modal.subtitle": "Diskusikan kebutuhan interior atau eksterior Anda dengan tim desainer dan kontraktor Pratama.",
      "modal.name_label": "Nama Lengkap",
      "modal.name_ph": "Nama Anda",
      "modal.email_label": "Email",
      "modal.email_ph": "nama@email.com",
      "modal.phone_label": "Nomor WhatsApp / HP",
      "modal.phone_ph": "+62 8...",
      "modal.service_label": "Jenis Layanan",
      "modal.notes_label": "Detail Proyek / Pesan",
      "modal.notes_ph": "Ceritakan ukuran lokasi, konsep yang diinginkan, atau estimasi jadwal...",
      "modal.file_label": "Berkas Referensi / Denah (Opsional)",
      "modal.file_title": "Pilih foto inspirasi, denah, atau sketsa",
      "modal.file_hint": "Format: JPG, PNG, PDF · Maks. 5MB",
      "modal.btn_submit": "Kirim Pesan Konsultasi",

      // Contact Page
      "contact.page_title": "Hubungi Kami",
      "contact.page_eyebrow": "Kontak Studio",
      "contact.page_desc": "Ada pertanyaan atau ingin mendiskusikan proyek Anda? Kami siap membantu. Hubungi kami melalui saluran yang paling nyaman untuk Anda.",
      "contact.wa_label": "WhatsApp (Utama)",
      "contact.wa_sub": "Respon cepat · Setiap hari",
      "contact.wa_btn": "Chat Sekarang",
      "contact.email_sub": "Respon dalam 1×24 jam",
      "contact.email_btn": "Kirim Email",
      "contact.ig_sub": "Lihat portofolio terbaru",
      "contact.ig_btn": "Follow Kami",
      "contact.addr_title": "Alamat Kantor",
      "contact.addr_note": "Kunjungan sebaiknya dengan janji terlebih dahulu",
      "contact.web_title": "Website Resmi",
      "contact.web_desc": "Kunjungi website resmi kami untuk informasi terlengkap",
      "contact.hours_title": "Jam Operasional",
      "contact.hours_mon_sat": "Senin — Sabtu",
      "contact.hours_sun": "Minggu / Hari Libur",
      "contact.hours_sun_val": "Hanya via WhatsApp",
      "contact.cta_eyebrow": "Mulai Proyek",
      "contact.cta_title": "Siap Berdiskusi tentang Proyek Anda?",
      "contact.cta_desc": "Isi form konsultasi kami untuk mendapatkan respons lebih cepat. Tim kami akan menghubungi Anda dalam 1×24 jam untuk mendiskusikan kebutuhan desain Anda.",
      "contact.cta_b1": "Konsultasi awal gratis, tanpa komitmen",
      "contact.cta_b2": "Pre-layout concept gratis sebelum agreement",
      "contact.cta_b3": "Tim berpengalaman multi-segmen",
      "contact.cta_b4": "Transparansi anggaran & timeline",
      "contact.direct_title": "Hubungi Kami Langsung",
      "contact.form_label": "Form Konsultasi",
      "contact.form_sub": "Isi Form Detail Proyek",

      // Cost Estimator Page
      "est.page_title": "Cost Estimator",
      "est.page_eyebrow": "Kalkulator Biaya Proyek",
      "est.page_desc": "Hitung estimasi awal biaya desain interior & fit-out secara instan dan transparan sesuai kebutuhan ruangan Anda.",
      "est.tab_std": "Kalkulator Standar",
      "est.tab_ai": "AI Smart Estimator",
      "est.param_header": "Parameter Ruangan & Proyek",
      "est.param_badge": "Kustomisasi Lengkap",
      "est.service_label": "Jenis Layanan / Segmen",
      "est.service_ph": "-- Pilih Jenis Layanan Interior --",
      "est.service_hint": "Biaya per satuan disesuaikan dengan tingkat kerumitan dan satuan (m² untuk luas ruang, m¹ untuk furnitur memanjang).",
      "est.area_label": "Perkiraan Luas Area (m²)",
      "est.area_ph": "Contoh: 36",
      "est.area_hint": "Masukkan luas area (m²) atau panjang kabinet (m¹) yang direncanakan.",
      "est.grade_label": "Grade Kualitas Material & Finishing",
      "est.specs_prefix": "Spesifikasi Material",
      "est.addons_label": "Kustomisasi Komponen (Add-on / Opsional)",
      "est.addons_badge": "Centang sesuai kebutuhan",
      "est.addons_hint": "Hapus centang jika komponen sudah tersedia di lokasi (misal: meja cor dapur untuk Kitchen Set).",
      "est.result_header": "Hasil Estimasi Anggaran",
      "est.result_badge": "Estimasi Awal",
      "est.ready_title": "Siap Menghitung",
      "est.ready_desc": "Pilih jenis layanan dan tentukan dimensi/luas di form sebelah kiri untuk memunculkan estimasi biaya.",
      "est.sum_service": "Layanan:",
      "est.sum_area": "Dimensi / Luas:",
      "est.sum_grade": "Grade Material:",
      "est.sum_addons": "Add-on Terpilih:",
      "est.sum_design": "Jasa Desain:",
      "est.range_label": "Estimasi Rentang Biaya",
      "est.upto": "sampai dengan",
      "est.disclaimer_title": "Catatan Penting (Disclaimer):",
      "est.btn_copy": "Copy Link & Ringkasan WhatsApp",
      "est.btn_consult": "Konsultasikan Anggaran Resmi",
      "est.btn_wa": "Kirim Hasil ke WhatsApp Admin",
      "est.guide_title": "Standar Kisaran Biaya Dasar",
      "est.cta_title": "Ingin Rincian Anggaran yang Presisi?",
      "est.cta_desc": "Konsultasikan visi ruang Anda langsung dengan desainer Pratama Design Studio. Kami bantu survei lapangan, pre-layout concept, dan rincian BQ transparan.",
      "est.cta_btn_form": "Isi Form Konsultasi Gratis",
      "est.cta_btn_wa": "Hubungi via WhatsApp",

      // AI Smart Estimator Page
      "ai_est.page_title": "AI Smart Cost Estimator",
      "ai_est.page_eyebrow": "Kalkulator Cerdas Berbasis AI",
      "ai_est.page_desc": "Ceritakan impian, ukuran, dan kebutuhan ruangan Anda secara bebas. AI studio kami akan membedah item pekerjaan, menghitung estimasi volume, dan menyusun draf RAB transparan.",
      "ai_est.header_title": "Parameter & Kebutuhan Ruang",
      "ai_est.header_sub": "Didukung oleh Sistem Estimasi AI 9Router Pratama Studio",
      "ai_est.header_badge": "Tarif Resmi Studio",
      "ai_est.presets_title": "Inspirasi Cepat / Quick Presets",
      "ai_est.presets_hint": "Klik untuk mengisi otomatis",
      "ai_est.specs_title": "Spesifikasi Ruangan",
      "ai_est.specs_sync": "Tersinkronisasi otomatis ke prompt",
      "ai_est.prompt_label": "Detail Kebutuhan & Spesifikasi Perabot",
      "ai_est.prompt_ph": "Jelaskan kebutuhan interior Anda, misalnya: Saya ingin membuat master bedroom 4x5 meter bergaya Japandi. Membutuhkan wardrobe pintu geser kaca cermin, bed frame 180x200 dengan storage laci, nakas kanan kiri gantung, meja rias minimalis, dan panel kisi-kisi kayu di headboard...",
      "ai_est.prompt_tip": "Tips: Sebutkan dimensi ruangan, jenis furniture, dan material yang diinginkan untuk estimasi yang semakin akurat.",
      "ai_est.btn_generate": "Analisis & Hitung RAB via AI",

      // Hero
      "hero.eyebrow": "PT Pratama Berkah Utama",
      "hero.title_sub": "Design Studio",
      "hero.desc": "Mewujudkan ruang yang harmonis — menyatukan estetika yang indah dengan fungsi yang nyaman untuk kehidupan sehari-hari.",
      "hero.footer_profile": "Profil Perusahaan",
      "hero.footer_est": "Berdiri 2021",

      // About
      "about.title": "Tentang Kami",
      "about.lead": "Pratama Design Studio & Build adalah studio desain interior dan eksterior yang berfokus pada konsultasi, perencanaan, produksi, fit-out, hingga renovasi.",
      "about.desc": "Kami hadir untuk menciptakan ruang yang mendukung kebutuhan dan gaya hidup pengguna — memadukan karakter visual yang kuat dengan fungsi yang praktis. Berbasis di Jakarta, tim kami menangani proyek residensial, ritel, F&B, dan perkantoran, didukung oleh workshop dan fasilitas produksi milik sendiri.",
      "about.v1": "Profesionalisme",
      "about.v2": "Integritas",
      "about.v3": "Inovasi",
      "about.v4": "Perhatian pada Detail",
      "about.caption": "Pratamaid / Desain dan bangun interior & eksterior",

      // About Rich Content (Profil, Visi Misi, Keunggulan, Principal)
      "about.profile_tag": "PROFIL PERUSAHAAN",
      "about.profile_title": "PT Pratama Berkah Utama",
      "about.p1": "Pratama Design Studio adalah brand dari PT Pratama Berkah Utama, perusahaan yang bergerak di bidang interior & exterior design & build. Berdiri sejak tahun 2021 dan berkantor di Jakarta, Indonesia.",
      "about.p2": "Kami menyediakan layanan lengkap mulai dari konsultasi fit-out, perencanaan proyek, manajemen anggaran, visualisasi 3D digital, proses produksi custom interior, hingga pelaksanaan fit-out dan renovasi secara end-to-end.",
      "about.p3": "Dengan pengalaman menangani berbagai jenis proyek — landed house, apartment, F&B, booth, dan office — kami hadir sebagai mitra terpercaya untuk mewujudkan ruang impian Anda dengan standar kualitas tinggi.",
      "about.badge_sub": "INTERIOR · EXTERIOR · DESIGN & BUILD",
      "about.stat_projects": "Proyek Selesai",
      "about.stat_years": "Tahun Pengalaman",
      "about.stat_cities": "Kota Jangkauan",
      "about.fact_est": "Berdiri",
      "about.fact_loc": "Lokasi",
      "about.fact_loc_val": "Jakarta, Indonesia",
      "about.fact_port": "Portfolio",
      "about.fact_port_val": "20+ Proyek",
      "about.fact_cov": "Jangkauan",
      "about.fact_cov_val": "Multi-Kota",

      // Vision & Mission
      "about.vision_tag": "ARAH PERUSAHAAN",
      "about.vision_title": "Visi & Misi",
      "about.vis_title": "Visi",
      "about.vis_desc": "Menjadi perusahaan desain interior terpercaya yang tidak hanya mengutamakan estetika, tetapi juga fungsionalitas ruang bagi pemiliknya — menghadirkan karya yang bertahan lama, bermakna, dan mencerminkan kepribadian penghuninya.",
      "about.mis_title": "Misi",
      "about.mis_desc": "Memahami kebutuhan klien secara mendalam dan menerjemahkannya menjadi desain yang menarik, praktis, fungsional, dan sesuai dengan anggaran yang tersedia — dengan komunikasi yang transparan sepanjang proses.",

      // Advantages
      "about.adv_tag": "MENGAPA KAMI",
      "about.adv_title": "Keunggulan Pratama Design Studio",
      "about.adv_desc": "Kami hadir sebagai mitra terpercaya yang memberikan layanan desain interior komprehensif dengan standar kualitas tinggi dan nilai yang transparan.",
      "about.adv_btn": "Mulai Konsultasi",
      "about.adv1_title": "One-Stop Solution",
      "about.adv1_desc": "Dari konsultasi hingga fit-out selesai, semua ditangani oleh satu tim.",
      "about.adv2_title": "Free Pre-Layout & Konsultasi",
      "about.adv2_desc": "Klien mendapat konsep denah awal dan konsultasi fit-out gratis sebelum agreement.",
      "about.adv3_title": "Fleksibel dalam Budget",
      "about.adv3_desc": "Kami menyesuaikan desain dan material dengan anggaran yang dimiliki klien.",
      "about.adv4_title": "Workshop & Fasilitas Produksi Sendiri",
      "about.adv4_desc": "Produksi furniture dan elemen interior custom dilakukan di workshop kami sendiri.",
      "about.adv5_title": "Pengalaman Multi-Segmen",
      "about.adv5_desc": "Berpengalaman menangani residential, F&B, retail, dan office project.",
      "about.adv6_title": "Mampu Multi-Kota",
      "about.adv6_desc": "Kami dapat menangani proyek di berbagai kota di Indonesia.",

      // Principal Card
      "about.principal_tag": "FOUNDER & CEO",
      "about.principal_name": "Kaleb Wahyu Pratama",
      "about.principal_desc": "Sebagai Founder dan CEO Pratama Design Studio, Kaleb memimpin setiap proyek dengan visi desain yang kuat dan komitmen terhadap kualitas. Beliau berpengalaman dalam menangani proyek interior & exterior residential, F&B, dan commercial di berbagai kota Indonesia.",
      "about.tag_interior": "Interior Design",
      "about.tag_pm": "Project Management",
      "about.tag_db": "Design & Build",

      // About Standalone Page Extras
      "about.hero_story": "KISAH KAMI",
      "about.hero_title": "Tentang Kami",
      "about.hero_subtitle": "Kami adalah perusahaan desain interior & exterior yang berpusat di Jakarta, berkomitmen menghadirkan ruang yang estetis dan fungsional bagi setiap klien.",
      "about.cta_title": "Tertarik Bekerja Sama?",
      "about.cta_desc": "Konsultasikan kebutuhan desain Anda bersama kami. Gratis dan tanpa kewajiban.",
      "about.cta_btn": "Konsultasi Sekarang",

      // Services
      "services.title": "Layanan Kami",
      "services.subtitle": "Dukungan proyek menyeluruh, dari diskusi awal di lokasi hingga instalasi dan sentuhan akhir.",
      "services.s1_title": "Konsultasi Fit-Out",
      "services.s1_desc": "Perencanaan ruang berdasarkan kebutuhan pengguna, anggaran, dan pengukuran lokasi sebelum eksekusi.",
      "services.s2_title": "Rencana & Jadwal Proyek",
      "services.s2_desc": "Konsep desain, spesifikasi, dan perencanaan teknis yang disusun dalam jalur eksekusi yang jelas dan terstruktur.",
      "services.s3_title": "Anggaran Proyek",
      "services.s3_desc": "Pengendalian biaya yang bertujuan menghadirkan kualitas terbaik dalam anggaran proyek yang telah disepakati.",
      "services.s4_title": "Render Digital 3D",
      "services.s4_desc": "Visualisasi 3D untuk menyamakan ekspektasi desain sebelum proses konstruksi dan produksi dimulai.",
      "services.s5_title": "Produksi",
      "services.s5_desc": "Elemen interior custom diproduksi melalui workshop mandiri dan diselaraskan dengan spesifikasi proyek.",
      "services.s6_title": "Fit-Out & Renovasi",
      "services.s6_desc": "Eksekusi lapangan yang mengubah desain yang telah disetujui menjadi ruang yang fungsional dan terselesaikan.",

      // Statement
      "statement.text": "<span>Mengubah Ide</span> menjadi Ruang yang Hidup",

      // Portfolio
      "portfolio.eyebrow": "Portofolio Proyek",
      "portfolio.title": "Karya Kami",
      "portfolio.btn_all": "Lihat Semua Proyek",
      "portfolio.overlay": "Selengkapnya",
      "portfolio.filter_all": "Semua Karya",
      "portfolio.page_desc": "Setiap proyek adalah cerminan dari kolaborasi kami dengan klien — menciptakan ruang yang fungsional, estetis, dan penuh makna.",
      "portfolio.showing": "Menampilkan",
      "portfolio.projects_unit": "proyek",
      "portfolio.category_prefix": "Kategori:",
      "portfolio.empty_title": "Belum Ada Proyek",
      "portfolio.empty_desc": "Proyek dalam kategori ini belum tersedia saat ini.",
      "portfolio.related_eyebrow": "Proyek Serupa",
      "portfolio.related_title": "Karya Terkait Lainnya",
      "portfolio.view_all_category": "Lihat Semua",

      // Process
      "process.eyebrow": "Alur Kerja Kami",
      "process.title": "Cara Kerja Kami",
      "process.subtitle": "Tahapan terstruktur, transparan, dan terarah dari awal konsultasi hingga instalasi interior berkualitas tinggi.",
      "process.step1_tag": "Tahap 01",
      "process.step1_title": "Konsultasi Awal",
      "process.step1_desc": "Diskusi mendalam mengenai kebutuhan ruang, preferensi gaya, pengukuran lokasi langsung, dan estimasi rencana anggaran secara transparan.",
      "process.step2_tag": "Tahap 02",
      "process.step2_title": "Perencanaan & Konsep",
      "process.step2_desc": "Penyusunan denah tata letak (layout), kurasi material & palet warna (moodboard), serta penjadwalan pengerjaan proyek yang jelas.",
      "process.step3_tag": "Tahap 03",
      "process.step3_title": "Visualisasi 3D",
      "process.step3_desc": "Penyajian render 3D fotorealistis dan gambar teknis kerja (shop drawing) agar Anda melihat hasil nyata sebelum tahap produksi dimulai.",
      "process.step4_tag": "Tahap 04",
      "process.step4_title": "Produksi & Fit-Out",
      "process.step4_desc": "Fabrikasi furniture custom di workshop mandiri dengan material pilihan, serta instalasi on-site presisi hingga ruang siap dihuni.",
      "process.philosophy_eyebrow": "Filosofi Desain",
      "process.philosophy_quote": "“Setiap sudut ruang memiliki cerita. Kami merancang harmoni antara keindahan estetika dan kenyamanan fungsi hunian.”",

      // Testimonials
      "testi.eyebrow": "Kata Klien Kami",
      "testi.title": "Kepercayaan Mereka,<br>Kebanggaan Kami",
      "testi.q1": "\"Kami sangat puas dengan hasil desain ruang tamu kami. Tim Pratama benar-benar memahami keinginan kami dan menghadirkan ruang yang elegan, nyaman, dan fungsional sesuai budget yang disepakati.\"",
      "testi.q2": "\"Prosesnya sangat terstruktur dari awal hingga akhir. Visualisasi 3D yang diberikan sangat membantu kami membayangkan hasilnya sebelum konstruksi dimulai. Hasilnya melebihi ekspektasi!\"",
      "testi.q3": "\"Komunikasi tim sangat baik dan responsif. Mereka selalu memberikan laporan perkembangan pekerjaan setiap harinya. Sangat puas dengan hasilnya!\"",
      "testi.q4": "\"Pratama Design Studio mengubah ruang kantor kami menjadi tempat yang produktif dan representatif. Desainnya modern dan profesional, sangat sesuai dengan identitas perusahaan kami.\"",
      "testi.q5": "\"Saya rekomendasikan Pratama untuk siapa saja yang mencari interior premium dengan harga yang masuk akal. Material yang digunakan berkualitas tinggi dan finishing-nya sangat rapi.\"",
      "testi.q6": "\"Workshop mandiri mereka adalah nilai tambah yang besar! Furnitur custom yang diproduksi sangat presisi dan sesuai gambar teknis. Tidak ada celah antara desain dan hasil akhirnya.\"",
      "testi.q7": "\"Stand pameran kami di ICE BSD mendapat perhatian luar biasa berkat desain Pratama yang menonjol dan fungsional. Mereka sangat profesional dalam mengelola proyek dengan tenggat waktu yang ketat.\"",
      "testi.q8": "\"Detail perhatian mereka luar biasa. Setiap sudut ruangan diperhatikan dengan baik. Dari pemilihan warna hingga pencahayaan, semuanya kohesif dan menciptakan suasana yang hangat.\"",
      "testi.q9": "\"Mulai dari konsultasi hingga serah terima kunci, semuanya berjalan lancar. Tim yang ramah, berpengalaman, dan sangat mendengarkan keinginan klien. Akan menggunakan jasa mereka lagi!\"",

      // CTA Consultation
      "cta.title": "Siap Mewujudkan Ruang Impian Anda?",
      "cta.desc": "Konsultasikan kebutuhan desain interior Anda bersama tim kami.<br>Gratis pre-layout concept dan estimasi awal.",
      "cta.btn_wa": "CHAT VIA WHATSAPP",
      "cta.btn_form": "ISI FORM KONSULTASI",

      // Principal (Kept for fallback)
      "principal.title": "Kenali Principal Kami",
      "principal.role": "Pendiri & CEO",
      "principal.bio": "Pratamaid berdiri pada akhir tahun 2021 dan terus berkembang melalui proyek residensial, ritel, dan perkantoran. Komitmen studio adalah menghadirkan ruang yang memiliki nilai estetika tinggi sekaligus sangat fungsional.",
      "principal.caption": "Tim studio Pratamaid",

      // Modal
      "modal.kicker": "KONSULTASI DESAIN",
      "modal.title": "Mulai Proyek Anda",
      "modal.desc": "Diskusikan kebutuhan interior atau eksterior Anda dengan tim desainer dan kontraktor Pratama.",
      "modal.name": "Nama Lengkap",
      "modal.name_placeholder": "Nama Anda",
      "modal.email": "Email",
      "modal.email_placeholder": "nama@email.com",
      "modal.phone": "Nomor WhatsApp / HP",
      "modal.phone_placeholder": "+62 8...",
      "modal.service": "Jenis Layanan",
      "modal.opt_res": "Interior Rumah Tinggal (Landed House)",
      "modal.opt_apt": "Interior Apartemen",
      "modal.opt_com": "Komersial / F&B / Cafe / Resto",
      "modal.opt_off": "Kantor / Office & Reception",
      "modal.opt_bth": "Booth Pameran",
      "modal.opt_cns": "Konsultasi & Estimasi Biaya",
      "modal.msg": "Detail Proyek / Pesan",
      "modal.msg_placeholder": "Ceritakan ukuran lokasi, konsep yang diinginkan, atau estimasi jadwal...",
      "modal.submit": "Kirim Pesan Konsultasi",
      "modal.success": "Terima kasih! Pesan Anda telah terkirim. Tim Pratama akan segera menghubungi Anda.",

      // Footer
      "footer.desc": "Pratama Design Studio & Build spesialis konsultasi interior dan eksterior, desain arsitektur, perencanaan tata ruang, produksi custom workshop, dan renovasi di Jakarta.",
      "footer.menu_title": "Menu Utama",
      "footer.contact_title": "Hubungi Kami",
      "footer.location_title": "Lokasi Kami",
      "footer.hours": "Jam Kerja: Senin – Sabtu 08:30 – 17:30",
      "footer.map_badge": "Buka di Maps",
      "footer.copyright": "© 2026 PT Pratama Berkah Utama. Seluruh hak cipta dilindungi.",
      "footer.tagline": "Desain & Bangun Interior dan Eksterior · Jakarta",
      "footer.nav_home": "Beranda",
      "footer.nav_about": "Tentang Kami",
      "footer.nav_services": "Layanan",
      "footer.nav_portfolio": "Portofolio",
      "footer.nav_process": "Cara Kerja Kami",
      "footer.nav_testimonials": "Kata Klien Kami",
      "footer.nav_principal": "Konsultasi Desain",
      "footer.nav_consult": "Form Konsultasi"
    },
    en: {
      // Nav
      "nav.home": "Home",
      "nav.about": "About",
      "nav.services": "Services",
      "nav.portfolio": "Portfolio",
      "nav.ai_search": "AI Search",
      "nav.ai_portfolio": "AI Portfolio Search",
      "nav.estimator": "Estimator",
      "nav.estimator_group": "Cost Calculators",
      "nav.cost_estimator": "Cost Estimator",
      "nav.cost_estimator_sub": "Standard RAB Calculator",
      "nav.ai_estimator": "AI Smart Estimator",
      "nav.ai_estimator_sub": "Automated AI RAB",
      "nav.contact": "Contact",
      "nav.consult": "Consultation",
      "nav.mode_label": "Display Mode",
      "nav.lang_label": "Language",

      // Footer & AI Portfolio
      "footer.menu_title": "Main Menu",
      "footer.contact_title": "Contact Us",
      "footer.location_title": "Our Location",
      "ai_port.placeholder": "Describe your dream space (e.g. warm Japandi wooden kitchen)...",
      "ai_port.btn_search": "Find Inspiration",
      "ai_port.showing_for": "Showing AI results for:",
      "ai_port.reset": "Reset Search",
      "ai_port.all": "All",
      "ai_port.in_category": "in category",
      "ai_port.cta_title": "Interested in a Similar Project?",
      "ai_port.cta_desc": "Consult your interior design needs with us. Free pre-layout concept before agreement.",
      "ai_port.cta_btn": "Consult Project",

      // Services Subpage
      "services.page_eyebrow": "What We Do",
      "services.page_desc": "We provide comprehensive interior & exterior design services — from initial consultation to project handover.",
      "services.sec_eyebrow": "Full Services",
      "services.sec_title": "Interior & Exterior Design Solutions",
      "services.sec_desc": "Every service is tailored to deliver the best quality within your needs and budget.",
      "services.how_eyebrow": "Work Process",
      "services.how_title": "How We Work",
      "services.step1_title": "Contact Us",
      "services.step1_desc": "Reach us via WhatsApp or fill out the online consultation form.",
      "services.step2_title": "Discussion & Survey",
      "services.step2_desc": "Our team will discuss your needs and conduct an on-site survey.",
      "services.step3_title": "Design & Proposal",
      "services.step3_desc": "We prepare 3D visuals, BoQ estimates, and a complete proposal.",
      "services.step4_title": "Execution & Handover",
      "services.step4_desc": "Supervised fit-out and workshop production until final handover.",
      "services.cta_title": "Ready to Start Your Project?",
      "services.cta_desc": "Consult your interior design needs with us. Free pre-layout concept before agreement.",
      "services.cta_btn": "Consult Now",
      "services.card_cta": "Consult This Service",

      // About Default Description & Portfolio Callout
      "about.company_default_desc": "Pratama Design Studio is an interior and exterior design & build company established in 2021, based in Jakarta, Indonesia. We are committed to delivering aesthetic, functional design solutions tailored to each client's needs and budget.\n\nWith extensive experience across residential, F&B, office, and exhibition booth projects, we are ready to bring your dream space to life.",
      "portfolio.callout_eyebrow": "Design & Build Consultation",
      "portfolio.callout_title": "Ready to Bring Your Dream Space to Life?",
      "portfolio.callout_desc": "Discuss your ideas, room dimensions, and aesthetic preferences with Pratama's architects and interior designers.",
      "portfolio.callout_btn": "Consult Project",

      // Modal aliases & file upload
      "modal.subtitle": "Discuss your interior or exterior needs with Pratama's design and contractor team.",
      "modal.name_label": "Full Name",
      "modal.name_ph": "Your Name",
      "modal.email_label": "Email",
      "modal.email_ph": "name@email.com",
      "modal.phone_label": "WhatsApp / Phone",
      "modal.phone_ph": "+62 8...",
      "modal.service_label": "Service Type",
      "modal.notes_label": "Project Details / Message",
      "modal.notes_ph": "Tell us your location size, preferred concept, or target timeline...",
      "modal.file_label": "Reference File / Floor Plan (Optional)",
      "modal.file_title": "Choose inspiration photo, layout, or sketch",
      "modal.file_hint": "Format: JPG, PNG, PDF · Max. 5MB",
      "modal.btn_submit": "Send Consultation Request",

      // Contact Page
      "contact.page_title": "Contact Us",
      "contact.page_eyebrow": "Get in Touch",
      "contact.page_desc": "Have a question or want to discuss your project? We are ready to help. Reach out through your preferred channel.",
      "contact.wa_label": "WhatsApp (Primary)",
      "contact.wa_sub": "Fast response · Daily",
      "contact.wa_btn": "Chat Now",
      "contact.email_sub": "Response within 24 hours",
      "contact.email_btn": "Send Email",
      "contact.ig_sub": "View latest portfolio",
      "contact.ig_btn": "Follow Us",
      "contact.addr_title": "Office Address",
      "contact.addr_note": "Visits are recommended by prior appointment",
      "contact.web_title": "Official Website",
      "contact.web_desc": "Visit our official website for complete information",
      "contact.hours_title": "Operating Hours",
      "contact.hours_mon_sat": "Monday — Saturday",
      "contact.hours_sun": "Sunday / Public Holiday",
      "contact.hours_sun_val": "WhatsApp only",
      "contact.cta_eyebrow": "Start a Project",
      "contact.cta_title": "Ready to Discuss Your Project?",
      "contact.cta_desc": "Fill out our consultation form for a faster response. Our team will contact you within 24 hours to discuss your design needs.",
      "contact.cta_b1": "Free initial consultation, no commitment",
      "contact.cta_b2": "Free pre-layout concept before agreement",
      "contact.cta_b3": "Experienced multi-segment team",
      "contact.cta_b4": "Transparent budget & timeline",
      "contact.direct_title": "Contact Us Directly",
      "contact.form_label": "Consultation Form",
      "contact.form_sub": "Fill Project Details Form",

      // Cost Estimator Page
      "est.page_title": "Cost Estimator",
      "est.page_eyebrow": "Project Cost Calculator",
      "est.page_desc": "Calculate an instant, transparent initial budget estimate for your interior design & fit-out project.",
      "est.tab_std": "Standard Calculator",
      "est.tab_ai": "AI Smart Estimator",
      "est.param_header": "Room & Project Parameters",
      "est.param_badge": "Full Customization",
      "est.service_label": "Service / Segment Type",
      "est.service_ph": "-- Select Interior Service Type --",
      "est.service_hint": "Unit rates are adjusted based on complexity and unit (m² for room area, m¹ for linear furniture).",
      "est.area_label": "Estimated Area (m²)",
      "est.area_ph": "Example: 36",
      "est.area_hint": "Enter planned floor area (m²) or cabinet length (m¹).",
      "est.grade_label": "Material & Finishing Grade",
      "est.specs_prefix": "Material Specifications",
      "est.addons_label": "Component Customization (Add-on / Optional)",
      "est.addons_badge": "Check as needed",
      "est.addons_hint": "Uncheck if a component already exists on site (e.g. concrete kitchen counter for Kitchen Set).",
      "est.result_header": "Budget Estimate Result",
      "est.result_badge": "Initial Estimate",
      "est.ready_title": "Ready to Calculate",
      "est.ready_desc": "Select a service type and enter your room dimensions on the left to display the cost estimate.",
      "est.sum_service": "Service:",
      "est.sum_area": "Dimensions / Area:",
      "est.sum_grade": "Material Grade:",
      "est.sum_addons": "Selected Add-ons:",
      "est.sum_design": "Design Fee:",
      "est.range_label": "Estimated Cost Range",
      "est.upto": "up to",
      "est.disclaimer_title": "Important Note (Disclaimer):",
      "est.btn_copy": "Copy Link & WhatsApp Summary",
      "est.btn_consult": "Consult Official Budget",
      "est.btn_wa": "Send Result to Admin WhatsApp",
      "est.guide_title": "Standard Base Rate Guide",
      "est.cta_title": "Need a Precise Budget Breakdown?",
      "est.cta_desc": "Consult your space vision directly with Pratama Design Studio designers. We provide site surveys, pre-layout concepts, and transparent BoQs.",
      "est.cta_btn_form": "Fill Free Consultation Form",
      "est.cta_btn_wa": "Contact via WhatsApp",

      // AI Smart Estimator Page
      "ai_est.page_title": "AI Smart Cost Estimator",
      "ai_est.page_eyebrow": "AI-Powered Cost Calculator",
      "ai_est.page_desc": "Describe your dream space, dimensions, and needs freely. Our studio AI will break down work items, estimate volumes, and draft a transparent BoQ.",
      "ai_est.header_title": "Room Parameters & Requirements",
      "ai_est.header_sub": "Powered by Pratama Studio 9Router AI Estimator",
      "ai_est.header_badge": "Official Studio Rates",
      "ai_est.presets_title": "Quick Presets / Inspiration",
      "ai_est.presets_hint": "Click to auto-fill",
      "ai_est.specs_title": "Room Specifications",
      "ai_est.specs_sync": "Auto-synced to prompt",
      "ai_est.prompt_label": "Detailed Needs & Furniture Specifications",
      "ai_est.prompt_ph": "Describe your interior needs, e.g.: I want a 4x5m Japandi master bedroom with a sliding mirror wardrobe, 180x200 storage bed frame, floating nightstands, minimalist vanity, and wood slat headboard panel...",
      "ai_est.prompt_tip": "Tip: Mention room dimensions, furniture items, and preferred materials for a more accurate estimate.",
      "ai_est.btn_generate": "Analyze & Calculate BoQ via AI",

      // Hero
      "hero.eyebrow": "PT Pratama Berkah Utama",
      "hero.title_sub": "Design Studio",
      "hero.desc": "Elevating spaces through harmonious blend of function and aesthetic interior design.",
      "hero.footer_profile": "Company Profile",
      "hero.footer_est": "Est. 2021",

      // About
      "about.title": "About Us",
      "about.lead": "Pratama Design Studio & Build specializes in interior and exterior consultancy, design, production, fit-out, and renovation.",
      "about.desc": "The studio focuses on creating spaces that support user needs and lifestyle, combining visual character with practical function. Based in Jakarta, our team handles residential, retail, F&B, and office projects, supported by our own workshop and production facilities.",
      "about.v1": "Professionalism",
      "about.v2": "Integrity",
      "about.v3": "Innovation",
      "about.v4": "Attention to Detail",
      "about.caption": "Pratamaid / Interior & exterior design and build",

      // About Rich Content (Profil, Visi Misi, Keunggulan, Principal)
      "about.profile_tag": "COMPANY PROFILE",
      "about.profile_title": "PT Pratama Berkah Utama",
      "about.p1": "Pratama Design Studio is a brand of PT Pratama Berkah Utama, an interior & exterior design & build company established in 2021 and headquartered in Jakarta, Indonesia.",
      "about.p2": "We provide comprehensive end-to-end services from fit-out consultation, project planning, budget management, digital 3D visualization, custom interior production, to final execution and renovation.",
      "about.p3": "With experience delivering diverse projects — landed houses, apartments, F&B, exhibition booths, and offices — we stand as your trusted partner to bring your dream spaces to life with premium quality standards.",
      "about.badge_sub": "INTERIOR · EXTERIOR · DESIGN & BUILD",
      "about.stat_projects": "Projects Completed",
      "about.stat_years": "Years Experience",
      "about.stat_cities": "Cities Covered",
      "about.fact_est": "Established",
      "about.fact_loc": "Location",
      "about.fact_loc_val": "Jakarta, Indonesia",
      "about.fact_port": "Portfolio",
      "about.fact_port_val": "20+ Projects",
      "about.fact_cov": "Coverage",
      "about.fact_cov_val": "Multi-City",

      // Vision & Mission
      "about.vision_tag": "COMPANY DIRECTION",
      "about.vision_title": "Vision & Mission",
      "about.vis_title": "Vision",
      "about.vis_desc": "To be a trusted interior design studio that prioritizes not only visual aesthetics, but also true spatial functionality for its owners — crafting enduring, meaningful spaces that reflect the distinct personality of their occupants.",
      "about.mis_title": "Mission",
      "about.mis_desc": "To deeply understand client needs and translate them into attractive, practical, and functional designs aligned with available budgets — supported by transparent communication throughout every step.",

      // Advantages
      "about.adv_tag": "WHY CHOOSE US",
      "about.adv_title": "Why Pratama Design Studio",
      "about.adv_desc": "We serve as a reliable partner delivering comprehensive interior design services with uncompromising quality standards and transparent value.",
      "about.adv_btn": "Start Consultation",
      "about.adv1_title": "One-Stop Solution",
      "about.adv1_desc": "From initial consultation to final fit-out handover, everything is executed seamlessly by a single in-house team.",
      "about.adv2_title": "Free Pre-Layout & Consultation",
      "about.adv2_desc": "Clients receive an initial space layout concept and fit-out consultation free of charge before signing any agreement.",
      "about.adv3_title": "Budget Flexibility",
      "about.adv3_desc": "We tailor our design concepts and material curation to match our clients' allocated budget parameters.",
      "about.adv4_title": "Dedicated In-House Workshop",
      "about.adv4_desc": "Custom furniture fabrication and bespoke interior components are handcrafted in our own dedicated workshop facility.",
      "about.adv5_title": "Multi-Sector Experience",
      "about.adv5_desc": "Proven expertise managing residential, F&B, commercial retail, and office environments.",
      "about.adv6_title": "Multi-City Delivery",
      "about.adv6_desc": "Fully equipped to execute projects across multiple metropolitan regions throughout Indonesia.",

      // Principal Card
      "about.principal_tag": "FOUNDER & CEO",
      "about.principal_name": "Kaleb Wahyu Pratama",
      "about.principal_desc": "As Founder and CEO of Pratama Design Studio, Kaleb leads every project with a bold design vision and unwavering dedication to quality craftsmanship. He brings extensive experience executing residential, F&B, and commercial projects across Indonesian cities.",
      "about.tag_interior": "Interior Design",
      "about.tag_pm": "Project Management",
      "about.tag_db": "Design & Build",

      // About Standalone Page Extras
      "about.hero_story": "OUR STORY",
      "about.hero_title": "About Us",
      "about.hero_subtitle": "We are an interior & exterior design and build studio based in Jakarta, committed to creating aesthetic and functional spaces for every client.",
      "about.cta_title": "Interested in Working Together?",
      "about.cta_desc": "Consult your interior design needs with our expert team. Free and no obligation.",
      "about.cta_btn": "Consult Now",

      // Services
      "services.title": "What We Do",
      "services.subtitle": "One-stop project support, from first site conversation to installation and final touches.",
      "services.s1_title": "Fit-Out Consultation",
      "services.s1_desc": "Planning spaces around user needs, budget, and site measurements before execution.",
      "services.s2_title": "Project Plan & Schedule",
      "services.s2_desc": "Design concept, specifications, and technical planning organized into a clear execution path.",
      "services.s3_title": "Project Budgeting",
      "services.s3_desc": "Cost control aimed at achieving the best possible quality within the agreed project budget.",
      "services.s4_title": "Digital Rendering",
      "services.s4_desc": "3D visualization to align design expectations before construction and production begin.",
      "services.s5_title": "Production",
      "services.s5_desc": "Custom interior elements produced through our workshop and coordinated with project specifications.",
      "services.s6_title": "Fit-Out & Renovation",
      "services.s6_desc": "On-site execution that transforms approved designs into functional, finished environments.",

      // Statement
      "statement.text": "<span>Transforming Ideas</span> into Living Spaces",

      // Portfolio
      "portfolio.eyebrow": "Project Portfolio",
      "portfolio.title": "Selected Works",
      "portfolio.btn_all": "View All Projects",
      "portfolio.overlay": "View Detail",
      "portfolio.filter_all": "All Works",
      "portfolio.page_desc": "Every project reflects our collaboration with clients — creating spaces that are functional, aesthetic, and meaningful.",
      "portfolio.showing": "Showing",
      "portfolio.projects_unit": "projects",
      "portfolio.category_prefix": "Category:",
      "portfolio.empty_title": "No Projects Yet",
      "portfolio.empty_desc": "Projects in this category are not available at the moment.",
      "portfolio.related_eyebrow": "Related Projects",
      "portfolio.related_title": "More Similar Works",
      "portfolio.view_all_category": "View All",

      // Process
      "process.eyebrow": "How We Work",
      "process.title": "Our Work Process",
      "process.subtitle": "Structured, transparent, and guided stages from initial consultation to premium interior installation.",
      "process.step1_tag": "Step 01",
      "process.step1_title": "Initial Consultation",
      "process.step1_desc": "In-depth discussion on spatial needs, style preferences, direct site measurements, and transparent budget estimation.",
      "process.step2_tag": "Step 02",
      "process.step2_title": "Planning & Concept",
      "process.step2_desc": "Layout planning, material and color palette curation (moodboard), and structured project scheduling.",
      "process.step3_tag": "Step 03",
      "process.step3_title": "3D Visualization",
      "process.step3_desc": "Photorealistic 3D renders and detailed technical drawings so you can visualize the result before production starts.",
      "process.step4_tag": "Step 04",
      "process.step4_title": "Production & Fit-Out",
      "process.step4_desc": "Custom furniture fabrication in our dedicated workshop with selected materials, and precise on-site installation.",
      "process.philosophy_eyebrow": "Design Philosophy",
      "process.philosophy_quote": "“Every corner of a space has a story. We craft harmony between aesthetic beauty and the comfort of living function.”",

      // Testimonials
      "testi.eyebrow": "Client Testimonials",
      "testi.title": "Their Trust,<br>Our Pride",
      "testi.q1": "\"We are extremely satisfied with our living room design. The Pratama team truly understood our wishes and delivered an elegant, comfortable, and functional space within the agreed budget.\"",
      "testi.q2": "\"The process was very well-structured from start to finish. The 3D visualization provided helped us clearly imagine the result before construction began. The outcome exceeded expectations!\"",
      "testi.q3": "\"The team's communication was excellent and responsive. They provided daily updates on the work progress. Very happy with the final result!\"",
      "testi.q4": "\"Pratama Design Studio transformed our office into a productive and prestigious workplace. The design is modern and professional, perfectly matching our corporate identity.\"",
      "testi.q5": "\"I highly recommend Pratama to anyone seeking premium interior quality at a reasonable price. The materials used are top-grade and the finishing is immaculate.\"",
      "testi.q6": "\"Their dedicated workshop is a huge advantage! Custom furniture was fabricated with great precision according to technical drawings. Zero gap between design and execution.\"",
      "testi.q7": "\"Our exhibition booth at ICE BSD received extraordinary attention thanks to Pratama's standout and functional design. Highly professional with tight project deadlines.\"",
      "testi.q8": "\"Their attention to detail is outstanding. Every corner of the room was thoughtfully addressed. From color palettes to lighting, everything is cohesive and warm.\"",
      "testi.q9": "\"From the first consultation to key handover, everything went smoothly. A friendly, experienced team that truly listens to client desires. Will definitely work with them again!\"",

      // CTA Consultation
      "cta.title": "Ready to Bring Your Dream Space to Life?",
      "cta.desc": "Consult your interior design needs with our team.<br>Free pre-layout concept and initial estimate.",
      "cta.btn_wa": "CHAT VIA WHATSAPP",
      "cta.btn_form": "FILL CONSULTATION FORM",

      // Principal (Kept for fallback)
      "principal.title": "Meet Our Principal",
      "principal.role": "Founder & CEO",
      "principal.bio": "Pratamaid was established at the end of 2021 and has grown across residential, retail, and office work. The studio's commitment is to deliver spaces that are visually considered and highly functional.",
      "principal.caption": "Pratamaid studio team",

      // Modal
      "modal.kicker": "DESIGN CONSULTATION",
      "modal.title": "Start Your Project",
      "modal.desc": "Discuss your interior or exterior project with Pratama's design and build team.",
      "modal.name": "Full Name",
      "modal.name_placeholder": "Your Name",
      "modal.email": "Email Address",
      "modal.email_placeholder": "name@email.com",
      "modal.phone": "WhatsApp / Phone Number",
      "modal.phone_placeholder": "+62 8...",
      "modal.service": "Service Type",
      "modal.opt_res": "Residential Interior (Landed House)",
      "modal.opt_apt": "Apartment Interior",
      "modal.opt_com": "Commercial / F&B / Cafe / Resto",
      "modal.opt_off": "Office & Reception Interior",
      "modal.opt_bth": "Exhibition Booth",
      "modal.opt_cns": "Consultation & Estimation",
      "modal.msg": "Project Details / Message",
      "modal.msg_placeholder": "Tell us about your space size, preferred style, or timeline...",
      "modal.submit": "Send Consultation Request",
      "modal.success": "Thank you! Your message has been sent. The Pratama team will contact you shortly.",

      // Footer
      "footer.desc": "Pratama Design Studio & Build specializes in interior and exterior consultancy, architectural design, space planning, custom workshop production, and renovation in Jakarta.",
      "footer.menu_title": "Main Menu",
      "footer.contact_title": "Contact Us",
      "footer.location_title": "Our Location",
      "footer.hours": "Working Hours: Monday – Saturday 08:30 – 17:30",
      "footer.map_badge": "Open in Maps",
      "footer.copyright": "© 2026 PT Pratama Berkah Utama. All rights reserved.",
      "footer.tagline": "Interior & Exterior Design and Build · Jakarta",
      "footer.nav_home": "Home",
      "footer.nav_about": "About Us",
      "footer.nav_services": "Services",
      "footer.nav_portfolio": "Portfolio",
      "footer.nav_process": "How We Work",
      "footer.nav_testimonials": "Client Testimonials",
      "footer.nav_principal": "Design Consultation",
      "footer.nav_consult": "Consultation Form"
    }
  };

  window.PRATAMA_TRANSLATIONS = translations;

  /**
   * Apply language to all elements with data-i18n attributes
   */
  window.setLanguage = function(lang, persist) {
    if (persist === undefined) persist = true;
    var activeLang = (lang === 'en') ? 'en' : 'id';
    var dict = translations[activeLang];
    if (!dict) return;

    // Set attributes on root & body
    document.documentElement.setAttribute('data-lang', activeLang);
    document.documentElement.setAttribute('lang', activeLang);
    if (document.body) {
      document.body.setAttribute('data-lang', activeLang);
    }

    // Persist choice
    if (persist) {
      try {
        localStorage.setItem('pratama_lang', activeLang);
      } catch (e) {}
    }

    // Update text content / innerHTML
    var i18nEls = document.querySelectorAll('[data-i18n]');
    for (var i = 0; i < i18nEls.length; i++) {
      var key = i18nEls[i].getAttribute('data-i18n');
      if (dict[key] !== undefined) {
        i18nEls[i].innerHTML = dict[key];
      }
    }

    // Update input placeholders
    var phEls = document.querySelectorAll('[data-i18n-placeholder]');
    for (var j = 0; j < phEls.length; j++) {
      var phKey = phEls[j].getAttribute('data-i18n-placeholder');
      if (dict[phKey] !== undefined) {
        phEls[j].setAttribute('placeholder', dict[phKey]);
      }
    }

    // Update aria-label
    var ariaEls = document.querySelectorAll('[data-i18n-aria-label]');
    for (var k = 0; k < ariaEls.length; k++) {
      var ariaKey = ariaEls[k].getAttribute('data-i18n-aria-label');
      if (dict[ariaKey] !== undefined) {
        ariaEls[k].setAttribute('aria-label', dict[ariaKey]);
      }
    }

    // Update title attribute
    var titleEls = document.querySelectorAll('[data-i18n-title]');
    for (var t = 0; t < titleEls.length; t++) {
      var titleKey = titleEls[t].getAttribute('data-i18n-title');
      if (dict[titleKey] !== undefined) {
        titleEls[t].setAttribute('title', dict[titleKey]);
      }
    }

    // Update all lang toggle buttons visual state
    var langBtns = document.querySelectorAll('.lang-toggle-btn');
    var isEn = (activeLang === 'en');
    for (var b = 0; b < langBtns.length; b++) {
      if (isEn) {
        langBtns[b].classList.add('is-en');
      } else {
        langBtns[b].classList.remove('is-en');
      }
      langBtns[b].setAttribute('aria-checked', String(isEn));
      langBtns[b].setAttribute('title', isEn ? 'Switch to Indonesian (ID)' : 'Ubah ke Bahasa Inggris (EN)');
    }
  };

  /**
   * Toggle between ID and EN — exposed globally on window so onclick="" works
   */
  window.toggleLanguage = function() {
    var current = document.documentElement.getAttribute('data-lang') || 'id';
    try {
      var stored = localStorage.getItem('pratama_lang');
      if (stored) current = stored;
    } catch(e) {}
    var target = (current === 'en') ? 'id' : 'en';
    window.setLanguage(target, true);
  };

  // Initial language preference lookup
  var initialLang = 'id';
  try {
    var _stored = localStorage.getItem('pratama_lang');
    if (_stored === 'id' || _stored === 'en') initialLang = _stored;
  } catch (e) {}

  // Early attribute set to prevent flash of untranslated content
  document.documentElement.setAttribute('data-lang', initialLang);

  // NOTE: Click binding and full DOM translation init is handled by
  // the inline script in app.blade.php (runs after DOM is fully ready).
  // translations.js only provides the dictionary (PRATAMA_TRANSLATIONS)
  // and helper functions (setLanguage, toggleLanguage) on window.
})();

