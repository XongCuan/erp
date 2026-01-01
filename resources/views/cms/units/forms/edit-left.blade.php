<div class="col-md-6 col-12">
    <div class="mb-3">
        <label class="form-label">@lang('Đơn vị') <span class="text-danger">*</span></label>
        <input type="text" name="unit[name]" class="form-control"
               value="{{ old('unit.name', $unit->name) }}" required>
    </div>
</div>


