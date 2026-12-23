@php
    $prefix = $prefix ?? 'add';
@endphp
<div class="mt-3 pt-2 border-top">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <div>
            <label class="form-label small fw-bold text-dark mb-0">Sidebar Tab Permissions (View / Add / Edit)</label>
            <div class="text-muted" style="font-size: 11.5px;">Only checked <strong>View</strong> tabs will appear in this user's sidebar.</div>
        </div>
        <div class="d-flex gap-1">
            <button type="button" class="btn btn-outline-primary btn-xs py-1 px-2" style="font-size:11px;" onclick="applyRolePreset('{{ $prefix }}')">Role Preset</button>
            <button type="button" class="btn btn-outline-secondary btn-xs py-1 px-2" style="font-size:11px;" onclick="toggleAllPerms('{{ $prefix }}', true)">Select All</button>
            <button type="button" class="btn btn-outline-secondary btn-xs py-1 px-2" style="font-size:11px;" onclick="toggleAllPerms('{{ $prefix }}', false)">Clear</button>
        </div>
    </div>

    <div class="table-responsive border rounded-3" style="max-height: 290px; overflow-y: auto;">
        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12.5px;">
            <thead class="table-light" style="position: sticky; top: 0; z-index: 2;">
                <tr>
                    <th class="ps-3">Sidebar Tab</th>
                    <th class="text-center" style="width: 70px;">View</th>
                    <th class="text-center" style="width: 70px;">Add</th>
                    <th class="text-center" style="width: 70px;">Edit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tabs as $tabKey => $tabMeta)
                    <tr>
                        <td class="ps-3 fw-medium text-dark">{{ $tabMeta['label'] }}</td>
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input perm-cb perm-{{ $prefix }}-view"
                                   data-prefix="{{ $prefix }}"
                                   data-tab="{{ $tabKey }}"
                                   data-action="view"
                                   name="permissions[{{ $tabKey }}][view]"
                                   value="1"
                                   id="{{ $prefix }}_perm_{{ $tabKey }}_view">
                        </td>
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input perm-cb perm-{{ $prefix }}-add"
                                   data-prefix="{{ $prefix }}"
                                   data-tab="{{ $tabKey }}"
                                   data-action="add"
                                   name="permissions[{{ $tabKey }}][add]"
                                   value="1"
                                   id="{{ $prefix }}_perm_{{ $tabKey }}_add">
                        </td>
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input perm-cb perm-{{ $prefix }}-edit"
                                   data-prefix="{{ $prefix }}"
                                   data-tab="{{ $tabKey }}"
                                   data-action="edit"
                                   name="permissions[{{ $tabKey }}][edit]"
                                   value="1"
                                   id="{{ $prefix }}_perm_{{ $tabKey }}_edit">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
