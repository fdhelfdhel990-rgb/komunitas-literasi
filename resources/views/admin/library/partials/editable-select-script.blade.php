<script>
    const editableSelectConfigs = {
        condition: {
            fieldName: 'condition',
            deleteUrl: '{{ route('admin.library.conditions.destroy') }}',
            protectedValues: @json(\App\Models\Book::CONDITIONS),
        }
    };

    // --- Searchable Genre Dropdown ---
    function toggleGenreDropdown() {
        const panel = document.getElementById('genre-dropdown-panel');
        const search = document.getElementById('genre-search-input');
        if (!panel) return;
        panel.classList.toggle('hidden');
        if (!panel.classList.contains('hidden') && search) {
            search.value = '';
            filterGenreOptions('');
            search.focus();
        }
    }

    function filterGenreOptions(query) {
        const q = (query || '').toLowerCase().trim();
        const options = document.querySelectorAll('#genre-options-list .genre-option');
        let visibleCount = 0;

        options.forEach(opt => {
            const name = opt.getAttribute('data-name') || '';
            if (!q || name.includes(q)) {
                opt.classList.remove('hidden');
                visibleCount++;
            } else {
                opt.classList.add('hidden');
            }
        });

        const noRes = document.getElementById('genre-no-results');
        if (noRes) {
            noRes.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function selectGenreOption(value) {
        const hiddenInput = document.getElementById('genre-value-input');
        const label = document.getElementById('genre-selected-label');
        const panel = document.getElementById('genre-dropdown-panel');

        if (hiddenInput) hiddenInput.value = value;
        if (label) {
            label.textContent = value;
            label.classList.remove('text-slate-400');
            label.classList.add('text-slate-800');
        }

        document.querySelectorAll('#genre-options-list .genre-option').forEach(opt => {
            const isMatch = opt.getAttribute('data-value') === value;
            opt.classList.toggle('bg-slate-100', isMatch);
            opt.classList.toggle('font-semibold', isMatch);
            opt.classList.toggle('text-slate-900', isMatch);
            const icon = opt.querySelector('i');
            if (icon) icon.remove();
            if (isMatch) {
                opt.insertAdjacentHTML('beforeend', '<i class="fa-solid fa-check text-[10px] text-slate-600"></i>');
            }
        });

        if (panel) panel.classList.add('hidden');
    }

    function openGenreCustomMode() {
        const container = document.getElementById('genre-dropdown-container');
        const panel = document.getElementById('genre-dropdown-panel');
        const hiddenInput = document.getElementById('genre-value-input');
        const customWrapper = document.getElementById('genre-custom-wrapper');
        const customInput = document.getElementById('genre-custom-input');
        const deleteWrapper = document.getElementById('genre-delete-wrapper');
        const feedback = document.getElementById('genre-feedback');

        if (feedback) feedback.classList.add('hidden');
        if (panel) panel.classList.add('hidden');
        if (container) container.classList.add('hidden');
        if (deleteWrapper) deleteWrapper.classList.add('hidden');

        if (hiddenInput) {
            hiddenInput.disabled = true;
            hiddenInput.removeAttribute('name');
        }

        customWrapper.classList.remove('hidden');
        customInput.name = 'genre_name';
        customInput.disabled = false;
        customInput.required = true;
        customInput.focus();
    }

    function openGenreDeleteMode() {
        const container = document.getElementById('genre-dropdown-container');
        const panel = document.getElementById('genre-dropdown-panel');
        const customWrapper = document.getElementById('genre-custom-wrapper');
        const deleteWrapper = document.getElementById('genre-delete-wrapper');
        const deleteSelect = document.getElementById('genre-delete-select');
        const deleteBtn = document.getElementById('genre-delete-btn');
        const feedback = document.getElementById('genre-feedback');

        if (feedback) feedback.classList.add('hidden');
        if (panel) panel.classList.add('hidden');

        const options = Array.from(document.querySelectorAll('#genre-options-list .genre-option'));
        deleteSelect.innerHTML = '';
        if (options.length === 0) {
            deleteSelect.add(new Option('Tidak ada genre yang dapat dihapus', ''));
            deleteSelect.disabled = true;
            deleteBtn.disabled = true;
        } else {
            options.forEach(opt => {
                const val = opt.getAttribute('data-value');
                deleteSelect.add(new Option(val, val));
            });
            deleteSelect.disabled = false;
            deleteBtn.disabled = false;
        }

        if (container) container.classList.add('hidden');
        if (customWrapper) customWrapper.classList.add('hidden');
        deleteWrapper.classList.remove('hidden');
    }

    function resetGenreDropdown() {
        const container = document.getElementById('genre-dropdown-container');
        const hiddenInput = document.getElementById('genre-value-input');
        const customWrapper = document.getElementById('genre-custom-wrapper');
        const customInput = document.getElementById('genre-custom-input');
        const deleteWrapper = document.getElementById('genre-delete-wrapper');

        customWrapper.classList.add('hidden');
        customInput.removeAttribute('name');
        customInput.disabled = true;
        customInput.required = false;
        customInput.value = '';

        deleteWrapper.classList.add('hidden');

        hiddenInput.name = 'genre_name';
        hiddenInput.disabled = false;
        container.classList.remove('hidden');
    }

    async function confirmDeleteGenre() {
        const deleteSelect = document.getElementById('genre-delete-select');
        const deleteBtn = document.getElementById('genre-delete-btn');
        const feedback = document.getElementById('genre-feedback');
        const hiddenInput = document.getElementById('genre-value-input');
        const label = document.getElementById('genre-selected-label');
        const openDeleteBtn = document.getElementById('genre-open-delete-btn');
        const targetValue = deleteSelect.value;

        if (!targetValue) return;

        deleteBtn.disabled = true;
        try {
            const response = await fetch('{{ route('admin.library.genres.destroy') }}', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ name: targetValue }),
            });
            const data = await response.json();

            if (!response.ok) {
                feedback.textContent = data.message || 'Gagal menghapus genre.';
                feedback.className = 'text-[11px] mt-1 text-rose-600';
                feedback.classList.remove('hidden');
                return;
            }

            document.querySelectorAll('#genre-options-list .genre-option').forEach(opt => {
                if (opt.getAttribute('data-value') === targetValue) opt.remove();
            });

            const remaining = document.querySelectorAll('#genre-options-list .genre-option');
            if (hiddenInput && hiddenInput.value === targetValue) {
                if (remaining.length > 0) {
                    selectGenreOption(remaining[0].getAttribute('data-value'));
                } else {
                    hiddenInput.value = '';
                    if (label) {
                        label.textContent = 'Pilih genre buku...';
                        label.classList.add('text-slate-400');
                    }
                }
            }
            if (openDeleteBtn && remaining.length === 0) {
                openDeleteBtn.classList.add('hidden');
            }

            resetGenreDropdown();
            feedback.textContent = data.message || 'Genre berhasil dihapus.';
            feedback.className = 'text-[11px] mt-1 text-emerald-600';
            feedback.classList.remove('hidden');
        } catch (err) {
            feedback.textContent = 'Terjadi kesalahan saat menghapus genre.';
            feedback.className = 'text-[11px] mt-1 text-rose-600';
            feedback.classList.remove('hidden');
        } finally {
            deleteBtn.disabled = false;
        }
    }

    document.addEventListener('click', function (e) {
        const container = document.getElementById('genre-dropdown-container');
        const panel = document.getElementById('genre-dropdown-panel');
        if (container && panel && !container.contains(e.target)) {
            panel.classList.add('hidden');
        }
    });

    // --- Condition Select (Native + In-Place Add/Delete) ---
    function handleEditableSelect(key, value) {
        const select = document.getElementById(`${key}-select`);
        const customWrapper = document.getElementById(`${key}-custom-wrapper`);
        const customInput = document.getElementById(`${key}-custom-input`);
        const deleteWrapper = document.getElementById(`${key}-delete-wrapper`);
        const deleteSelect = document.getElementById(`${key}-delete-select`);
        const deleteBtn = document.getElementById(`${key}-delete-btn`);
        const feedback = document.getElementById(`${key}-feedback`);
        const cfg = editableSelectConfigs[key];

        if (feedback) {
            feedback.classList.add('hidden');
            feedback.textContent = '';
        }

        if (value === '__custom__') {
            select.classList.add('hidden');
            select.disabled = true;
            select.removeAttribute('name');

            deleteWrapper.classList.add('hidden');
            customWrapper.classList.remove('hidden');
            customInput.name = cfg.fieldName;
            customInput.disabled = false;
            customInput.required = true;
            customInput.focus();
            return;
        }

        if (value === '__delete__') {
            const deletable = Array.from(select.options).filter(
                opt => opt.value && opt.value !== '__custom__' && opt.value !== '__delete__' && !cfg.protectedValues.includes(opt.value)
            );

            deleteSelect.innerHTML = '';
            if (deletable.length === 0) {
                deleteSelect.add(new Option('Tidak ada pilihan yang dapat dihapus', ''));
                deleteSelect.disabled = true;
                deleteBtn.disabled = true;
                deleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                deletable.forEach(opt => deleteSelect.add(new Option(opt.text, opt.value)));
                deleteSelect.disabled = false;
                deleteBtn.disabled = false;
                deleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }

            select.classList.add('hidden');
            customWrapper.classList.add('hidden');
            deleteWrapper.classList.remove('hidden');
        }
    }

    function resetEditableSelect(key) {
        const select = document.getElementById(`${key}-select`);
        const customWrapper = document.getElementById(`${key}-custom-wrapper`);
        const customInput = document.getElementById(`${key}-custom-input`);
        const deleteWrapper = document.getElementById(`${key}-delete-wrapper`);
        const cfg = editableSelectConfigs[key];

        customWrapper.classList.add('hidden');
        customInput.removeAttribute('name');
        customInput.disabled = true;
        customInput.required = false;
        customInput.value = '';

        deleteWrapper.classList.add('hidden');

        select.name = cfg.fieldName;
        select.disabled = false;
        select.classList.remove('hidden');
        if (select.options.length > 0) {
            select.selectedIndex = 0;
        }
    }

    async function confirmDeleteOption(key) {
        const select = document.getElementById(`${key}-select`);
        const deleteSelect = document.getElementById(`${key}-delete-select`);
        const deleteBtn = document.getElementById(`${key}-delete-btn`);
        const feedback = document.getElementById(`${key}-feedback`);
        const cfg = editableSelectConfigs[key];
        const targetValue = deleteSelect.value;

        if (!targetValue) return;

        deleteBtn.disabled = true;
        try {
            const response = await fetch(cfg.deleteUrl, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ name: targetValue }),
            });

            const data = await response.json();

            if (!response.ok) {
                feedback.textContent = data.message || 'Gagal menghapus pilihan.';
                feedback.className = 'text-[11px] mt-1 text-rose-600';
                feedback.classList.remove('hidden');
                return;
            }

            Array.from(select.options).forEach(opt => {
                if (opt.value === targetValue) opt.remove();
            });

            const remainingDeletable = Array.from(select.options).some(
                opt => opt.value && opt.value !== '__custom__' && opt.value !== '__delete__' && !cfg.protectedValues.includes(opt.value)
            );
            if (!remainingDeletable) {
                Array.from(select.options).forEach(opt => {
                    if (opt.value === '__delete__') opt.remove();
                });
            }

            resetEditableSelect(key);
            feedback.textContent = data.message || 'Berhasil dihapus.';
            feedback.className = 'text-[11px] mt-1 text-emerald-600';
            feedback.classList.remove('hidden');
        } catch (err) {
            feedback.textContent = 'Terjadi kesalahan saat menghapus.';
            feedback.className = 'text-[11px] mt-1 text-rose-600';
            feedback.classList.remove('hidden');
        } finally {
            deleteBtn.disabled = false;
        }
    }
</script>
