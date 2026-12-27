@extends('layouts.app')

@section('title', 'Form Konsultasi')
@section('meta_description', 'Isi form konsultasi desain interior Pratama Design Studio. Gratis konsultasi awal dan pre-layout concept.')

@section('content')

<x-subpage-hero
    title="Form Konsultasi"
    title-key="cons.page_title"
    eyebrow="Hubungi Kami"
    eyebrow-key="cons.page_eyebrow"
    description="Ceritakan kebutuhan desain interior Anda. Tim desainer kami siap memberikan saran terbaik dan menyusun estimasi rencana ruang impian Anda."
    desc-key="cons.page_desc"
    :breadcrumbs="['Konsultasi' => '']"
    image-keyword="apartment"
>
    <div class="flex flex-wrap gap-2.5">
        @foreach([
            ['✓ Gratis Pre-Layout Concept', 'cons.badge_1'],
            ['✓ Tanpa Biaya Konsultasi', 'cons.badge_2'],
            ['✓ Respon Cepat 1×24 Jam', 'cons.badge_3'],
        ] as [$item, $bKey])
        <span class="text-xs font-medium px-3 py-1.5 rounded-full"
              style="background-color: rgba(181,91,72,0.22); color: #f7a696; border: 1px solid rgba(181,91,72,0.35);"
              data-i18n="{{ $bKey }}">
            {{ $item }}
        </span>
        @endforeach
    </div>
</x-subpage-hero>

{{-- ============================================================ --}}
{{-- CONSULTATION FORM                                             --}}
{{-- ============================================================ --}}
<section class="py-16 lg:py-20" style="background-color: var(--paper);">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if(session('success'))
        <div class="mb-8">
            <div class="rounded-2xl p-8 text-center border" style="background-color: rgba(37,211,102,0.08); border-color: rgba(37,211,102,0.3);">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
                     style="background-color: rgba(37,211,102,0.15);">
                    <i class="fas fa-check text-2xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-semibold mb-2" style="font-family: var(--serif); color: var(--text-heading);">Form Berhasil Terkirim!</h3>
                <p class="text-sm leading-relaxed mb-4" style="color: var(--text-lead);">{{ session('success') }}</p>
                @if(session('whatsapp_link'))
                <p class="text-xs" style="color: var(--muted);">
                    @if(session('whatsapp_sent_auto'))
                        Notifikasi detail proyek telah otomatis diteruskan ke WhatsApp admin. Anda juga dapat membuka chat langsung:
                    @else
                        Mengarahkan ke WhatsApp admin dengan rincian proyek Anda... Jika tab WhatsApp tidak terbuka otomatis, klik tombol di bawah:
                    @endif
                </p>
                <a href="{{ session('whatsapp_link') }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 rounded-full text-sm font-semibold text-white shadow-sm"
                   style="background-color: #25D366;">
                    <i class="fab fa-whatsapp"></i>
                    Kirim Detail ke WhatsApp Admin
                </a>
                @else
                <p class="text-xs" style="color: var(--muted);">
                    Sambil menunggu, Anda bisa menghubungi kami langsung via WhatsApp:
                </p>
                <a href="https://wa.me/6282213641995" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 mt-3 px-5 py-2.5 rounded-full text-sm font-semibold text-white shadow-sm"
                   style="background-color: #25D366;">
                    <i class="fab fa-whatsapp"></i>
                    Chat WhatsApp
                </a>
                @endif
            </div>
        </div>
        @endif

        {{-- Form Card --}}
        <div class="rounded-2xl overflow-hidden border" style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">

            {{-- Form Header --}}
            <div class="px-8 py-5" style="background-color: var(--brown-deep);">
                <h2 class="text-white font-semibold text-base" data-i18n="cons.form_header">Data Konsultasi</h2>
                <p class="text-xs mt-0.5" style="color: rgba(255,255,255,0.6);" data-i18n="cons.form_sub">
                    Lengkapi formulir di bawah ini dengan informasi proyek Anda
                </p>
            </div>

            <form action="{{ route('consultation.store') }}" method="POST" enctype="multipart/form-data" class="p-7 lg:p-8">
                @csrf

                {{-- Section: Data Diri --}}
                <div class="mb-8">
                    <h3 class="font-semibold mb-4 flex items-center gap-2" style="font-family: var(--serif); font-size: 1.15rem; color: var(--text-heading);">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs text-white" style="background-color: var(--accent); font-size: 0.6rem;">1</span>
                        <span data-i18n="cons.sec1">Data Diri</span>
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-5">

                        {{-- Nama --}}
                        <div>
                            <label class="form-label" for="name">
                                <span data-i18n="cons.name">Nama Lengkap</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   required
                                   data-i18n-placeholder="cons.name_ph"
                                   placeholder="Masukkan nama lengkap Anda"
                                   class="form-input @error('name') border-red-400 @enderror">
                            @error('name')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- WhatsApp --}}
                        <div>
                            <label class="form-label" for="whatsapp">
                                <span data-i18n="cons.wa">Nomor WhatsApp</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sm font-medium" style="color: var(--muted);">
                                    <i class="fab fa-whatsapp"></i>
                                </span>
                                <input type="tel" id="whatsapp" name="whatsapp"
                                       value="{{ old('whatsapp') }}"
                                       required
                                       placeholder="08xx-xxxx-xxxx"
                                       class="form-input pl-9 @error('whatsapp') border-red-400 @enderror">
                            </div>
                            @error('whatsapp')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="sm:col-span-2">
                            <label class="form-label" for="email">
                                Email <span class="text-xs font-normal" style="color: var(--muted);" data-i18n="cons.opt">(opsional)</span>
                            </label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="email@contoh.com"
                                   class="form-input @error('email') border-red-400 @enderror">
                            @error('email')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Section: Detail Proyek --}}
                <div class="mb-8">
                    <h3 class="font-semibold mb-4 flex items-center gap-2" style="font-family: var(--serif); font-size: 1.15rem; color: var(--text-heading);">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs text-white" style="background-color: var(--accent); font-size: 0.6rem;">2</span>
                        <span data-i18n="cons.sec2">Detail Proyek</span>
                    </h3>
                    <div class="grid sm:grid-cols-2 gap-5">

                        {{-- Lokasi Proyek --}}
                        <div class="sm:col-span-2">
                            <label class="form-label" for="project_location">
                                <span data-i18n="cons.location">Lokasi Proyek</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <input type="text" id="project_location" name="project_location"
                                   value="{{ old('project_location') }}"
                                   required
                                   data-i18n-placeholder="cons.location_ph"
                                   placeholder="Contoh: Cengkareng, Jakarta Barat"
                                   class="form-input @error('project_location') border-red-400 @enderror">
                            @error('project_location')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Jenis Proyek --}}
                        <div>
                            <label class="form-label" for="project_type">
                                <span data-i18n="cons.proj_type">Jenis Proyek</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <select id="project_type" name="project_type"
                                    required
                                    class="form-input @error('project_type') border-red-400 @enderror">
                                <option value="">-- Pilih Jenis Proyek --</option>
                                @foreach(['Rumah', 'Apartemen', 'Café/Restaurant', 'Booth', 'Office', 'Lainnya'] as $opt)
                                <option value="{{ $opt }}" {{ old('project_type') == $opt ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                            @error('project_type')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Jenis Ruangan --}}
                        <div>
                            <label class="form-label" for="room_type">
                                <span data-i18n="cons.room_type">Jenis Ruangan</span> <span style="color: var(--accent);">*</span>
                            </label>
                            <select id="room_type" name="room_type"
                                    required
                                    class="form-input @error('room_type') border-red-400 @enderror">
                                <option value="">-- Pilih Jenis Ruangan --</option>
                                @foreach(['Full House', 'Living Room', 'Bedroom', 'Kitchen Set', 'Pantry', 'Office Room', 'Booth', 'F&B Space', 'Lainnya'] as $opt)
                                <option value="{{ $opt }}" {{ old('room_type') == $opt ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                            @error('room_type')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Luas Area --}}
                        <div>
                            <label class="form-label" for="area_size">
                                Luas Area <span style="color: var(--accent);">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" id="area_size" name="area_size"
                                       value="{{ old('area_size') }}"
                                       required
                                       placeholder="0"
                                       min="1" step="0.5"
                                       class="form-input pr-12 @error('area_size') border-red-400 @enderror">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm font-medium" style="color: var(--muted);">m²</span>
                            </div>
                            @error('area_size')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Estimasi Budget --}}
                        <div>
                            <label class="form-label" for="estimated_budget">
                                Estimasi Budget <span class="text-xs font-normal" style="color: var(--muted);">(opsional)</span>
                            </label>
                            <select id="estimated_budget" name="estimated_budget"
                                    class="form-input">
                                <option value="">-- Pilih Range Budget --</option>
                                @foreach([
                                    'Di bawah Rp 20 Juta',
                                    'Rp 20 - 50 Juta',
                                    'Rp 50 - 100 Juta',
                                    'Rp 100 - 200 Juta',
                                    'Rp 200 - 500 Juta',
                                    'Di atas Rp 500 Juta',
                                    'Belum ditentukan',
                                ] as $opt)
                                <option value="{{ $opt }}" {{ old('estimated_budget') == $opt ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Design Style --}}
                        <div class="sm:col-span-2">
                            <label class="form-label" for="design_style">
                                Style Desain yang Disukai <span class="text-xs font-normal" style="color: var(--muted);">(opsional)</span>
                            </label>
                            <select id="design_style" name="design_style"
                                    class="form-input">
                                <option value="">-- Pilih Style Desain --</option>
                                @foreach(['Modern Minimalist', 'Modern Contemporary', 'Modern Luxury', 'Japandi', 'Classic', 'Eclectic', 'Industrial', 'Lainnya'] as $opt)
                                <option value="{{ $opt }}" {{ old('design_style') == $opt ? 'selected' : '' }}>
                                    {{ $opt }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Section: Pesan & Referensi --}}
                <div class="mb-8">
                    <h3 class="font-semibold mb-4 flex items-center gap-2" style="font-family: var(--serif); font-size: 1.15rem; color: var(--text-heading);">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs text-white" style="background-color: var(--accent); font-size: 0.6rem;">3</span>
                        <span data-i18n="cons.sec3">Pesan &amp; Referensi</span>
                    </h3>
                    <div class="space-y-5">

                        {{-- Pesan --}}
                        <div>
                            <label class="form-label" for="message">
                                <span data-i18n="cons.message">Kebutuhan / Pesan Tambahan</span> <span class="text-xs font-normal" style="color: var(--muted);" data-i18n="cons.opt">(opsional)</span>
                            </label>
                            <textarea id="message" name="message" rows="4"
                                      data-i18n-placeholder="cons.message_ph"
                                      placeholder="Ceritakan lebih detail kebutuhan desain interior Anda, konsep yang diinginkan, atau pertanyaan lainnya..."
                                      class="form-input resize-none">{{ old('message') }}</textarea>
                        </div>

                        {{-- Upload Referensi --}}
                        <div>
                            <label class="form-label" for="reference_file">
                                <span data-i18n="cons.upload">Upload Referensi</span> <span class="text-xs font-normal" style="color: var(--muted);" data-i18n="cons.upload_hint">(opsional — JPG, PNG, PDF · Maks. 5MB)</span>
                            </label>
                            <div class="relative">
                                <input type="file" id="reference_file" name="reference_file"
                                       accept=".jpg,.jpeg,.png,.pdf"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       onchange="updateFileName(this)">
                                <div id="file-upload-area"
                                     class="border-2 border-dashed rounded-xl p-6 text-center transition-colors duration-200"
                                     style="border-color: var(--line); background-color: var(--paper);">
                                    <i class="fas fa-cloud-upload-alt text-2xl mb-2" style="color: var(--muted);"></i>
                                    <p class="text-sm font-medium" style="color: var(--text-lead);" data-i18n="cons.drop_text">
                                        Drag &amp; drop atau klik untuk pilih file
                                    </p>
                                    <p id="file-name" class="text-xs mt-1" style="color: var(--muted);" data-i18n="cons.no_file">Belum ada file dipilih</p>
                                </div>
                            </div>
                            @error('reference_file')
                            <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="pt-4 border-t" style="border-color: var(--line);">
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-10 py-4 rounded-xl text-sm font-semibold text-white transition-all duration-200 hover:opacity-90 hover:-translate-y-px shadow-md"
                            style="background-color: var(--accent);">
                        <i class="fas fa-paper-plane"></i>
                        <span data-i18n="cons.btn_submit">Kirim Form Konsultasi</span>
                    </button>
                    <p class="text-xs mt-3" style="color: var(--muted);">
                        <i class="fas fa-shield-alt mr-1" style="color: var(--accent);"></i>
                        <span data-i18n="cons.privacy">Data Anda terlindungi dan tidak akan disebarkan kepada pihak ketiga.</span>
                    </p>
                </div>
            </form>
        </div>

        {{-- Contact quick links --}}
        <div class="mt-8 grid sm:grid-cols-3 gap-4">
            @foreach([
                ['fab fa-whatsapp',  'WhatsApp',  '+62 822 1364 1995', 'https://wa.me/6282213641995', '#25D366'],
                ['fas fa-envelope',  'Email',     'pratamadsb@gmail.com','mailto:pratamadsb@gmail.com', '#B85C4A'],
                ['fab fa-instagram', 'Instagram', '@pratamaid.studio', 'https://instagram.com/pratamaid.studio', '#E1306C'],
            ] as [$icon, $label, $value, $href, $color])
            <a href="{{ $href }}" target="_blank" rel="noopener noreferrer"
               class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200 hover:-translate-y-0.5 border"
               style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0"
                     style="background-color: {{ $color }}15;">
                    <i class="{{ $icon }}" style="color: {{ $color }};"></i>
                </div>
                <div>
                    <div class="text-xs font-medium" style="color: var(--muted);">{{ $label }}</div>
                    <div class="text-sm font-semibold" style="color: var(--text-heading);">{{ $value }}</div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
function updateFileName(input) {
    const fileNameEl = document.getElementById('file-name');
    const uploadArea = document.getElementById('file-upload-area');
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const sizeMB = (file.size / (1024*1024)).toFixed(2);
        fileNameEl.textContent = `${file.name} (${sizeMB} MB)`;
        fileNameEl.style.color = 'var(--text-heading)';
        uploadArea.style.borderColor = 'var(--accent)';
        uploadArea.style.backgroundColor = 'var(--paper)';
    } else {
        fileNameEl.textContent = 'Belum ada file dipilih';
        fileNameEl.style.color = '';
        uploadArea.style.borderColor = 'var(--line)';
        uploadArea.style.backgroundColor = 'var(--paper)';
    }
}
</script>
@endsection
