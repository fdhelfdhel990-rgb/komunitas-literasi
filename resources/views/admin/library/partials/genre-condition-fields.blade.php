<!-- 2 Kolom: Genre (Searchable) & Kondisi Fisik -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <!-- Genre Buku (Searchable Dropdown + In-Place Add/Delete) -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Genre Buku <span class="text-rose-500">*</span></label>
        @php
            $genreOptions = collect($genres)->filter()->unique()->values()->toArray();
            if ($selectedGenre && !in_array($selectedGenre, ['__custom__', '__delete__']) && !in_array($selectedGenre, $genreOptions)) {
                $genreOptions[] = $selectedGenre;
            }
        @endphp

        <div class="relative" id="genre-dropdown-container">
            <input type="hidden" id="genre-value-input" name="genre_name" value="{{ $selectedGenre }}" required>

            <button 
                type="button" 
                id="genre-dropdown-btn"
                onclick="toggleGenreDropdown()"
                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-[#0A2373] transition cursor-pointer text-left"
            >
                <span id="genre-selected-label" class="truncate {{ $selectedGenre ? 'text-slate-800' : 'text-slate-400' }}">
                    {{ $selectedGenre ?: 'Pilih genre buku...' }}
                </span>
                <i class="fa-solid fa-chevron-down text-[11px] text-slate-600 ml-2 shrink-0"></i>
            </button>

            <div 
                id="genre-dropdown-panel" 
                class="hidden absolute left-0 right-0 top-full mt-1 bg-white rounded-xl border border-slate-200 shadow-lg z-40 p-1.5 space-y-1"
            >
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-[11px]"></i>
                    <input 
                        type="text" 
                        id="genre-search-input" 
                        placeholder="Cari genre..." 
                        oninput="filterGenreOptions(this.value)"
                        class="w-full pl-7 pr-2.5 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#0A2373] bg-slate-50/50"
                    >
                </div>

                <div id="genre-options-list" class="max-h-36 overflow-y-auto space-y-0.5 text-xs text-slate-700">
                    @foreach ($genreOptions as $g)
                        <div 
                            onclick="selectGenreOption('{{ addslashes($g) }}')" 
                            class="genre-option px-2.5 py-1.5 rounded-lg hover:bg-slate-100 cursor-pointer flex items-center justify-between {{ $selectedGenre === $g ? 'bg-slate-100 font-semibold text-slate-900' : '' }}"
                            data-name="{{ strtolower($g) }}"
                            data-value="{{ $g }}"
                        >
                            <span class="truncate">{{ $g }}</span>
                            @if ($selectedGenre === $g)
                                <i class="fa-solid fa-check text-[10px] text-slate-600"></i>
                            @endif
                        </div>
                    @endforeach
                    <div id="genre-no-results" class="hidden text-center py-2 text-slate-400 text-[11px]">
                        Genre tidak ditemukan
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-1 space-y-0.5 text-xs">
                    <button 
                        type="button" 
                        onclick="openGenreCustomMode()" 
                        class="w-full text-left px-2.5 py-1.5 rounded-lg text-slate-700 hover:bg-slate-100 cursor-pointer transition"
                    >
                        + Tambah genre
                    </button>
                    <button 
                        type="button" 
                        id="genre-open-delete-btn"
                        onclick="openGenreDeleteMode()" 
                        class="{{ empty($genreOptions) ? 'hidden' : '' }} w-full text-left px-2.5 py-1.5 rounded-lg text-slate-700 hover:bg-slate-100 cursor-pointer transition"
                    >
                        - Hapus genre
                    </button>
                </div>
            </div>
        </div>

        <div id="genre-custom-wrapper" class="hidden relative">
            <input 
                type="text" 
                id="genre-custom-input" 
                maxlength="255" 
                disabled
                placeholder="Ketik genre buku baru..." 
                class="w-full pl-3.5 pr-9 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-[#0A2373] transition"
            >
            <button type="button" onclick="resetGenreDropdown()" title="Kembali ke pilihan genre" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <div id="genre-delete-wrapper" class="hidden flex items-center gap-1.5">
            <select id="genre-delete-select" class="w-full px-3 py-2.5 rounded-xl border border-rose-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-rose-400 transition cursor-pointer"></select>
            <button type="button" id="genre-delete-btn" onclick="confirmDeleteGenre()" class="px-3 py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 cursor-pointer shrink-0">Hapus</button>
            <button type="button" onclick="resetGenreDropdown()" title="Batal" class="p-2 text-slate-400 hover:text-slate-600 cursor-pointer shrink-0">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>

        <p id="genre-feedback" class="hidden text-[11px] mt-1"></p>
    </div>

    <!-- Kondisi Fisik Buku -->
    <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kondisi Fisik Buku <span class="text-rose-500">*</span></label>
        @php
            $conditionOptions = $conditions ?? \App\Models\Book::CONDITIONS;
            if ($selectedCondition && !in_array($selectedCondition, ['__custom__', '__delete__']) && !in_array($selectedCondition, $conditionOptions)) {
                $conditionOptions[] = $selectedCondition;
            }
        @endphp
        <select 
            name="condition" 
            id="condition-select"
            required
            onchange="handleEditableSelect('condition', this.value)"
            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-[#0A2373] transition cursor-pointer"
        >
            @foreach ($conditionOptions as $cond)
                <option value="{{ $cond }}" @selected($selectedCondition === $cond)>{{ $cond }}</option>
            @endforeach
            <option value="__custom__">+ Tambah kondisi</option>
            @if (!empty(array_diff($conditionOptions, \App\Models\Book::CONDITIONS)))
                <option value="__delete__">- Hapus kondisi</option>
            @endif
        </select>
        <div id="condition-custom-wrapper" class="hidden relative">
            <input 
                type="text" 
                id="condition-custom-input" 
                maxlength="50" 
                disabled
                placeholder="Ketik kondisi fisik buku..." 
                class="w-full pl-3.5 pr-9 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-[#0A2373] transition"
            >
            <button type="button" onclick="resetEditableSelect('condition')" title="Kembali ke pilihan kondisi" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        <div id="condition-delete-wrapper" class="hidden flex items-center gap-1.5">
            <select id="condition-delete-select" class="w-full px-3 py-2.5 rounded-xl border border-rose-200 text-xs sm:text-sm text-slate-800 bg-white focus:outline-none focus:border-rose-400 transition cursor-pointer"></select>
            <button type="button" id="condition-delete-btn" onclick="confirmDeleteOption('condition')" class="px-3 py-2.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold hover:bg-rose-100 cursor-pointer shrink-0">Hapus</button>
            <button type="button" onclick="resetEditableSelect('condition')" title="Batal" class="p-2 text-slate-400 hover:text-slate-600 cursor-pointer shrink-0">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        </div>
        <p id="condition-feedback" class="hidden text-[11px] mt-1"></p>
    </div>
</div>
