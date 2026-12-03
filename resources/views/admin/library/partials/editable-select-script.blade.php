<script>
    const HIDDEN_CONDITIONS_KEY = 'lib_hidden_conditions_v1';

    const editableSelectConfigs = {
        genre: {
            fieldName: 'genre_name',
            deleteUrl: '{{ route('admin.library.genres.destroy') }}',
            label: 'genre',
        },
        condition: {
            fieldName: 'condition',
            deleteUrl: '{{ route('admin.library.conditions.destroy') }}',
            label: 'kondisi',
        },
    };

    function readHiddenConditions() {
        try {
            const raw = localStorage.getItem(HIDDEN_CONDITIONS_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function writeHiddenConditions(items) {
        try {
            localStorage.setItem(HIDDEN_CONDITIONS_KEY, JSON.stringify(items));
        } catch (e) {}
    }

    function refreshEditableDeleteTrigger(key) {
        const select = document.getElementById(`${key}-select`);
        if (!select) return;
        const itemCount = Array.from(select.options).filter(opt => opt.dataset.optionItem === '1').length;
        const deleteOpt = select.querySelector('option[value="__delete__"]');
        if (deleteOpt) {
            deleteOpt.hidden = itemCount === 0;
        }
    }

    function handleEditableSelect(key, value) {
        const select = document.getElementById(`${key}-select`);
        const customWrapper = document.getElementById(`${key}-custom-wrapper`);
        const customInput = document.getElementById(`${key}-custom-input`);
        const deleteWrapper = document.getElementById(`${key}-delete-wrapper`);
        const deleteSelect = document.getElementById(`${key}-delete-select`);
        const deleteBtn = document.getElementById(`${key}-delete-btn`);
        const feedback = document.getElementById(`${key}-feedback`);
        const cfg = editableSelectConfigs[key];
        if (!select || !cfg) return;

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
                opt => opt.dataset.optionItem === '1' && opt.value
            );

            deleteSelect.innerHTML = '';
            if (deletable.length === 0) {
                deleteSelect.add(new Option(`Tidak ada ${cfg.label} yang dapat dihapus`, ''));
                deleteSelect.disabled = true;
                deleteBtn.disabled = true;
            } else {
                deletable.forEach(opt => deleteSelect.add(new Option(opt.text, opt.value)));
                deleteSelect.disabled = false;
                deleteBtn.disabled = false;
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
        if (!select || !cfg) return;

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
            const firstItem = Array.from(select.options).find(opt => opt.dataset.optionItem === '1');
            select.value = firstItem ? firstItem.value : '';
        }
        refreshEditableDeleteTrigger(key);
    }

    async function confirmDeleteOption(key) {
        const select = document.getElementById(`${key}-select`);
        const deleteSelect = document.getElementById(`${key}-delete-select`);
        const deleteBtn = document.getElementById(`${key}-delete-btn`);
        const feedback = document.getElementById(`${key}-feedback`);
        const cfg = editableSelectConfigs[key];
        const targetValue = deleteSelect ? deleteSelect.value : '';

        if (!targetValue || !cfg) return;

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

            let data = {};
            try { data = await response.json(); } catch (e) {}

            if (response.ok) {
                Array.from(select.options).forEach(opt => {
                    if (opt.value === targetValue) opt.remove();
                });
                resetEditableSelect(key);
                if (feedback) {
                    feedback.textContent = data.message || `${cfg.label} berhasil dihapus.`;
                    feedback.className = 'text-[11px] mt-1 text-emerald-600';
                    feedback.classList.remove('hidden');
                }
                return;
            }

            // Fallback for built-in condition options when backend protects defaults: hide on frontend via localStorage
            if (key === 'condition') {
                const hidden = readHiddenConditions();
                if (!hidden.some(item => item.toLowerCase() === targetValue.toLowerCase())) {
                    hidden.push(targetValue);
                    writeHiddenConditions(hidden);
                }
                Array.from(select.options).forEach(opt => {
                    if (opt.value === targetValue) opt.remove();
                });
                resetEditableSelect(key);
                if (feedback) {
                    feedback.textContent = 'Kondisi fisik berhasil dihapus dari daftar pilihan.';
                    feedback.className = 'text-[11px] mt-1 text-emerald-600';
                    feedback.classList.remove('hidden');
                }
                return;
            }

            if (feedback) {
                feedback.textContent = data.message || `Gagal menghapus ${cfg.label}.`;
                feedback.className = 'text-[11px] mt-1 text-rose-600';
                feedback.classList.remove('hidden');
            }
        } catch (err) {
            if (feedback) {
                feedback.textContent = `Terjadi kesalahan saat menghapus ${cfg.label}.`;
                feedback.className = 'text-[11px] mt-1 text-rose-600';
                feedback.classList.remove('hidden');
            }
        } finally {
            deleteBtn.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const condSelect = document.getElementById('condition-select');
        if (condSelect) {
            const hiddenConds = readHiddenConditions().map(item => item.toLowerCase());
            const activeCond = condSelect.value;
            Array.from(condSelect.options).forEach(opt => {
                if (opt.dataset.optionItem === '1' && hiddenConds.includes(opt.value.toLowerCase()) && opt.value !== activeCond) {
                    opt.remove();
                }
            });
        }
        refreshEditableDeleteTrigger('genre');
        refreshEditableDeleteTrigger('condition');
    });
</script>
