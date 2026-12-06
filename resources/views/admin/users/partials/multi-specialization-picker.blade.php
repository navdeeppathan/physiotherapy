@php
    $selectedIds = old('specializations');
    if ($selectedIds === null) {
        $raw = (string) ($selectedSpecValue ?? '');
        $selectedIds = array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
    $selectedIds = array_map('strval', (array) $selectedIds);
@endphp

<style>
    .ms-spec-wrap { position: relative; }
    .ms-spec-trigger {
        min-height: 42px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        padding: 6px 34px 6px 10px;
        cursor: pointer;
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        align-items: center;
        position: relative;
        font-size: 13.5px;
        color: #0f172a;
    }
    .ms-spec-trigger:after {
        content: '▾';
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 13px;
    }
    .ms-spec-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
        border-radius: 20px;
        padding: 2px 9px;
        font-size: 12px;
        font-weight: 600;
    }
    .ms-spec-pill span { cursor: pointer; font-weight: 700; }
    .ms-spec-placeholder { color: #94a3b8; font-size: 13.5px; }
    .ms-spec-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
        z-index: 1200;
        padding: 8px;
    }
    .ms-spec-dropdown.open { display: block; }
    .ms-spec-search {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12.5px;
        margin-bottom: 6px;
        outline: none;
    }
    .ms-spec-list { max-height: 210px; overflow-y: auto; }
    .ms-spec-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 8px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        color: #1e293b;
        margin: 0;
    }
    .ms-spec-item:hover { background: #F1F5F9; }
</style>

<div class="ms-spec-wrap" id="msSpecWrap">
    <div class="ms-spec-trigger" id="msSpecTrigger">
        <span class="ms-spec-placeholder" id="msSpecPlaceholder">Select Specializations...</span>
    </div>

    <div class="ms-spec-dropdown" id="msSpecDropdown">
        <input type="text" class="ms-spec-search" id="msSpecSearch" placeholder="Search specialization...">
        <div class="ms-spec-list" id="msSpecList">
            @foreach($specializations as $spec)
                <label class="ms-spec-item">
                    <input type="checkbox"
                           name="specializations[]"
                           value="{{ $spec->id }}"
                           data-label="{{ $spec->name }}"
                           class="ms-spec-cb"
                           {{ in_array((string)$spec->id, $selectedIds, true) ? 'checked' : '' }}>
                    <span>{{ $spec->name }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>

<script>
(function () {
    const wrap = document.getElementById('msSpecWrap');
    const trigger = document.getElementById('msSpecTrigger');
    const dropdown = document.getElementById('msSpecDropdown');
    const search = document.getElementById('msSpecSearch');
    if (!wrap || !trigger || !dropdown) return;

    function renderPills() {
        trigger.querySelectorAll('.ms-spec-pill').forEach(p => p.remove());
        const placeholder = document.getElementById('msSpecPlaceholder');
        const checked = Array.from(wrap.querySelectorAll('.ms-spec-cb:checked'));
        if (placeholder) placeholder.style.display = checked.length ? 'none' : 'inline';

        checked.forEach(cb => {
            const pill = document.createElement('span');
            pill.className = 'ms-spec-pill';
            pill.innerHTML = `${cb.dataset.label} <span data-val="${cb.value}">&times;</span>`;
            pill.querySelector('span').addEventListener('click', function (e) {
                e.stopPropagation();
                cb.checked = false;
                renderPills();
            });
            trigger.appendChild(pill);
        });
    }

    trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdown.classList.toggle('open');
        if (dropdown.classList.contains('open') && search) search.focus();
    });

    dropdown.addEventListener('click', function (e) { e.stopPropagation(); });
    document.addEventListener('click', function () { dropdown.classList.remove('open'); });

    wrap.querySelectorAll('.ms-spec-cb').forEach(cb => cb.addEventListener('change', renderPills));

    if (search) {
        search.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            wrap.querySelectorAll('.ms-spec-item').forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(q) ? 'flex' : 'none';
            });
        });
    }

    renderPills();
})();
</script>
