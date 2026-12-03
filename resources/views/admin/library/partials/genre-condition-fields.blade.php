<!-- 2 Kolom: Genre & Kondisi Fisik -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <!-- Genre Buku (Native Select + In-Place Add/Delete) -->
    <div>
        <label for="genre-select" class="block text-xs font-semibold text-slate-700 mb-1.5">Genre Buku <span class="text-rose-500">*</span></label>
        @php
            $genreOptions = collect($genres)->filter()->unique()->values()->toArray();
            if ($selectedGenre && !in_array($selectedGenre, ['__custom__', '__delete__']) && !in_array($selectedGenre, $genreOptions)) {
                $genreOptions[] = $selectedGenre;
            }
        @endphp

        <select
            name="genre_name"
            id="genre-select"
            required
            onchange="handleEditableSelect('genre', this.value)"
            class="admin-simple-select"
            style="width: 100%;"
        >
            <option value="" disabled @selected(!$selectedGenre)>Pilih genre buku...</option>
            @foreach ($genreOptions as $g)
                <option value="{{ $g }}" data-option-item="1" @selected($selectedGenre === $g)>{{ $g }}</option>
            @endforeach
            <option value="__custom__">+ Tambah genre</option>
            <option value="__delete__">- Hapus genre</option>
        </select>

        <div id="genre-custom-wrapper" class="hidden lib-inline-box">
            <input
                type="text"
                id="genre-custom-input"
                maxlength="50"
                disabled
                placeholder="Ketik genre buku baru..."
                class="lib-simple-input"
            >
            <button type="button" onclick="resetEditableSelect('genre')" title="Batal" class="lib-simple-btn">&times;</button>
        </div>

        <div id="genre-delete-wrapper" class="hidden lib-inline-box">
            <select id="genre-delete-select" class="admin-simple-select" style="width: 100%;"></select>
            <button type="button" id="genre-delete-btn" onclick="confirmDeleteOption('genre')" class="lib-simple-btn">Hapus</button>
            <button type="button" onclick="resetEditableSelect('genre')" title="Batal" class="lib-simple-btn">&times;</button>
        </div>

        <p id="genre-feedback" class="hidden text-[11px] mt-1"></p>
    </div>

    <!-- Kondisi Fisik Buku (Native Select + In-Place Add/Delete) -->
    <div>
        <label for="condition-select" class="block text-xs font-semibold text-slate-700 mb-1.5">Kondisi Fisik Buku <span class="text-rose-500">*</span></label>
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
            class="admin-simple-select"
            style="width: 100%;"
        >
            <option value="" disabled @selected(!$selectedCondition)>Pilih kondisi fisik...</option>
            @foreach ($conditionOptions as $cond)
                <option value="{{ $cond }}" data-option-item="1" @selected($selectedCondition === $cond)>{{ $cond }}</option>
            @endforeach
            <option value="__custom__">+ Tambah kondisi</option>
            <option value="__delete__">- Hapus kondisi</option>
        </select>

        <div id="condition-custom-wrapper" class="hidden lib-inline-box">
            <input
                type="text"
                id="condition-custom-input"
                maxlength="50"
                disabled
                placeholder="Ketik kondisi fisik buku..."
                class="lib-simple-input"
            >
            <button type="button" onclick="resetEditableSelect('condition')" title="Batal" class="lib-simple-btn">&times;</button>
        </div>

        <div id="condition-delete-wrapper" class="hidden lib-inline-box">
            <select id="condition-delete-select" class="admin-simple-select" style="width: 100%;"></select>
            <button type="button" id="condition-delete-btn" onclick="confirmDeleteOption('condition')" class="lib-simple-btn">Hapus</button>
            <button type="button" onclick="resetEditableSelect('condition')" title="Batal" class="lib-simple-btn">&times;</button>
        </div>

        <p id="condition-feedback" class="hidden text-[11px] mt-1"></p>
    </div>
</div>

<style>
    .lib-inline-box {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .lib-inline-box.hidden {
        display: none;
    }
    .lib-simple-input {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background-color: #ffffff;
        color: #1e293b;
        font-size: 13px;
    }
    .lib-simple-input:focus {
        outline: none;
        border-color: #64748b;
    }
    .lib-simple-btn {
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background-color: #f8fafc;
        color: #334155;
        font-size: 12px;
        cursor: pointer;
        white-space: nowrap;
    }
    .lib-simple-btn:hover {
        background-color: #f1f5f9;
    }
</style>
