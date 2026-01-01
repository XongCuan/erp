<div class="col-md-6 col-12">
    <div class="mb-3">
        <label class="form-label">@lang('Phương thức thanh toán') <span class="text-danger">*</span></label>
        <input type="text" name="payment_method[name]" class="form-control"
               value="{{ old('payment_method.name', $paymentMethod->name) }}" required>
    </div>
</div>


