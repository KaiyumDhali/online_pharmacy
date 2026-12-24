{{-- Invoice discount + VAT. Net payable = subtotal - discount + VAT; the server recalculates on save. --}}
@php $row = $row ?? null; @endphp
<div class="row g-2 mt-1">
    <div class="col-6"><label>Invoice Discount (Tk)</label>
        <input type="number" min="0" step="0.01" class="form-control form-control-sm" id="invDiscount" name="invDiscount" value="{{ old('invDiscount', $row->inv_discount ?? 0) }}"></div>
    <div class="col-6"><label>VAT (%)</label>
        <input type="number" min="0" max="100" step="0.01" class="form-control form-control-sm" id="saleVatRate" name="vatRate" value="{{ old('vatRate', $row->vat_rate ?? 0) }}"></div>
    <div class="col-6"><label>VAT Amount</label>
        <input type="text" class="form-control form-control-sm form-control-solid" id="saleVatAmount" readonly></div>
    <div class="col-6"><label class="fw-bold">Net Payable</label>
        <input type="text" class="form-control form-control-sm form-control-solid fw-bold fs-4" id="netPayable" readonly></div>
</div>
<script>
    (function () {
        var num = function (id) { return parseFloat((document.getElementById(id) || {}).value) || 0; };
        // the product table scripts set the subtotal without firing events, so poll it
        setInterval(function () {
            var sub = num('netTotalAmount');
            var after = sub - Math.min(Math.max(num('invDiscount'), 0), sub);
            var vat = Math.round(after * Math.max(num('saleVatRate'), 0)) / 100;
            document.getElementById('saleVatAmount').value = vat.toFixed(2);
            document.getElementById('netPayable').value = (after + vat).toFixed(2);
        }, 250);
    })();
</script>
