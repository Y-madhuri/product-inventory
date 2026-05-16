{{--
    Partial: products/table.blade.php
    Rendered standalone for AJAX reloads (GET /products/table)
    or embedded inside index.blade.php on first load.
--}}

@php
    $grandTotal = collect($products)->sum(fn($p) => $p['quantity'] * $p['price']);
    $totalQty   = collect($products)->sum('quantity');
@endphp

@if(empty($products))
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <p class="fw-semibold">No products yet.</p>
        <p class="small">Fill in the form on the left to add your first product.</p>
    </div>
@else
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><i class="bi bi-tag me-1"></i>Product Name</th>
                    <th><i class="bi bi-boxes me-1"></i>Qty in Stock</th>
                    <th><i class="bi bi-currency-dollar me-1"></i>Price / Item</th>
                    <th><i class="bi bi-clock-history me-1"></i>Datetime Submitted</th>
                    <th><i class="bi bi-cash-stack me-1"></i>Total Value</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    @php $rowTotal = $product['quantity'] * $product['price']; @endphp
                    <tr data-id="{{ $product['id'] }}">

                        <td data-field="product_name">{{ $product['product_name'] }}</td>

                        <td data-field="quantity">{{ $product['quantity'] }}</td>

                        <td data-field="price">{{ number_format($product['price'], 2) }}</td>

                        <td>
                            <span class="datetime-badge">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ \Carbon\Carbon::parse($product['created_at'])->format('d M Y, H:i:s') }}
                            </span>
                        </td>

                        <td class="total-value">${{ number_format($rowTotal, 2) }}</td>

                        <td style="white-space:nowrap;">
                            <button class="action-btn btn-edit"   title="Edit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button class="action-btn btn-delete" title="Delete">
                                <i class="bi bi-trash3"></i> Del
                            </button>
                            <button class="action-btn btn-save"   title="Save"   style="display:none;">
                                <i class="bi bi-check-lg"></i> Save
                            </button>
                            <button class="action-btn btn-cancel" title="Cancel" style="display:none;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="tfoot-total">
                    <td colspan="4" class="text-end pe-3">
                        <i class="bi bi-sigma me-1"></i>
                        <strong>Grand Total — {{ count($products) }} product(s), {{ number_format($totalQty) }} units</strong>
                    </td>
                    <td colspan="2">
                        <strong>${{ number_format($grandTotal, 2) }}</strong>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
@endif

{{-- Update stat widgets in parent page when loaded as AJAX partial --}}
<script>
    (function () {
        const byId = id => document.getElementById(id);
        if (byId('product-count')) byId('product-count').textContent = '{{ count($products) }} records';
        if (byId('stat-products')) byId('stat-products').textContent = '{{ count($products) }}';
        if (byId('stat-units'))    byId('stat-units').textContent    = '{{ number_format($totalQty) }}';
        if (byId('stat-value'))    byId('stat-value').textContent    = '${{ number_format($grandTotal, 2) }}';
    })();
</script>
