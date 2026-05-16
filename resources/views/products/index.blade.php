<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Product Inventory Manager</title>

    {{-- Bootstrap 5 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        /* ── Header ── */
        .page-header {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #fff;
            padding: 2.5rem 0 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,.2);
        }
        .page-header h1 { font-weight: 700; font-size: 2rem; letter-spacing: .5px; }
        .page-header p  { color: rgba(255,255,255,.7); margin-bottom: 0; }

        /* ── Cards ── */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,.08);
        }
        .card-header {
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            font-size: 1rem;
            padding: 1rem 1.5rem;
        }

        /* ── Form ── */
        .form-label  { font-weight: 500; font-size: .875rem; color: #555; margin-bottom: 4px; }
        .form-control {
            border-radius: 8px;
            border: 1.5px solid #e0e0e0;
            padding: .6rem .9rem;
            font-size: .95rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: #0f3460;
            box-shadow: 0 0 0 3px rgba(15,52,96,.12);
        }
        .form-control.is-invalid { border-color: #dc3545; }
        .invalid-feedback        { font-size: .8rem; }

        .btn-submit {
            background: linear-gradient(135deg, #0f3460, #533483);
            border: none;
            border-radius: 8px;
            color: #fff;
            padding: .65rem 2rem;
            font-weight: 600;
            letter-spacing: .3px;
            transition: opacity .2s, transform .1s;
        }
        .btn-submit:hover    { opacity: .9; transform: translateY(-1px); color: #fff; }
        .btn-submit:disabled { opacity: .6; transform: none; }

        /* ── Alerts ── */
        #alert-container .alert { border-radius: 8px; border: none; }

        /* ── Table ── */
        .table thead th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: .82rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #555;
            border-bottom: 2px solid #e9ecef;
            padding: .85rem 1rem;
            white-space: nowrap;
        }
        .table tbody td {
            padding: .85rem 1rem;
            vertical-align: middle;
            color: #333;
            font-size: .93rem;
        }
        .table tbody tr:hover { background-color: #f8f9fa; }

        .total-value { font-weight: 600; color: #0f3460; }

        .datetime-badge {
            background: #e8f4fd;
            color: #0f3460;
            padding: .25rem .6rem;
            border-radius: 20px;
            font-size: .8rem;
            white-space: nowrap;
        }

        .tfoot-total {
            background: linear-gradient(135deg, #0f3460, #533483);
            color: #fff;
        }
        .tfoot-total td { padding: 1rem; font-size: 1rem; border: none; }

        /* ── Action buttons ── */
        .action-btn {
            border: none;
            border-radius: 6px;
            padding: .3rem .65rem;
            font-size: .78rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            margin-right: 4px;
        }
        .action-btn:hover  { opacity: .85; transform: translateY(-1px); }
        .btn-edit   { background: #e3f2fd; color: #1565c0; }
        .btn-delete { background: #fce4ec; color: #c62828; }
        .btn-save   { background: #e8f5e9; color: #2e7d32; }
        .btn-cancel { background: #f5f5f5; color: #555; }

        /* ── Inline edit inputs ── */
        .edit-input {
            border: 1.5px solid #0f3460;
            border-radius: 6px;
            padding: .25rem .5rem;
            font-size: .88rem;
            width: 100%;
            min-width: 80px;
        }

        /* ── Empty state ── */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #aaa;
        }
        .empty-state i  { font-size: 3rem; display: block; margin-bottom: .75rem; }
        .empty-state p  { margin-bottom: .25rem; }

        /* ── Stats bar ── */
        .stat-card {
            background: #fff;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
        }
        .stat-label { font-size: .75rem; color: #888; text-transform: uppercase; letter-spacing: .4px; }
        .stat-value { font-size: 1.25rem; font-weight: 700; color: #1a1a2e; }

        /* ── Spinner ── */
        .spinner-border-sm { width: 1rem; height: 1rem; border-width: .15em; }
    </style>
</head>
<body>

{{-- ═══════════════════════════════════════════════════════
     Page Header
══════════════════════════════════════════════════════════ --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1><i class="bi bi-boxes me-2"></i>Product Inventory Manager</h1>
                <p>Track your product stock, pricing, and total value in real time.</p>
            </div>
            <span class="badge bg-white text-dark fs-6 px-3 py-2" id="product-count">
                {{ count($products) }} records
            </span>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- ── Alert container ── --}}
    <div id="alert-container" class="mb-3"></div>

    {{-- ── Stats row ── --}}
    @php
        $grandTotal  = collect($products)->sum(fn($p) => $p['quantity'] * $p['price']);
        $totalQty    = collect($products)->sum('quantity');
        $avgPrice    = count($products) ? collect($products)->avg('price') : 0;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-collection"></i></div>
                <div>
                    <div class="stat-label">Products</div>
                    <div class="stat-value" id="stat-products">{{ count($products) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-boxes"></i></div>
                <div>
                    <div class="stat-label">Total Units</div>
                    <div class="stat-value" id="stat-units">{{ number_format($totalQty) }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-label">Portfolio Value</div>
                    <div class="stat-value" id="stat-value">${{ number_format($grandTotal, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- ══════════════════════════════════
             LEFT — Add Product Form
        ═══════════════════════════════════ --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-plus-circle me-2"></i>Add New Product
                </div>
                <div class="card-body p-4">
                    <form id="product-form" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" id="product_name" name="product_name"
                                   class="form-control" placeholder="e.g. Wireless Mouse"
                                   autocomplete="off" required minlength="2" maxlength="150">
                            <div class="invalid-feedback" id="err-product_name"></div>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity in Stock</label>
                            <input type="number" id="quantity" name="quantity"
                                   class="form-control" placeholder="0" min="0" required>
                            <div class="invalid-feedback" id="err-quantity"></div>
                        </div>

                        <div class="mb-4">
                            <label for="price" class="form-label">Price per Item ($)</label>
                            <input type="number" id="price" name="price"
                                   class="form-control" placeholder="0.00"
                                   min="0" step="0.01" required>
                            <div class="invalid-feedback" id="err-price"></div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn-submit btn" id="submit-btn">
                                <span id="btn-text"><i class="bi bi-floppy me-1"></i>Save Product</span>
                                <span id="btn-spinner" class="d-none">
                                    <span class="spinner-border spinner-border-sm me-1"></span>Saving…
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════
             RIGHT — Products Table
        ═══════════════════════════════════ --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-dark text-white d-flex align-items-center justify-content-between">
                    <span><i class="bi bi-table me-2"></i>Inventory List</span>
                    <button class="btn btn-sm btn-outline-light" id="refresh-btn" title="Refresh">
                        <i class="bi bi-arrow-clockwise"></i>
                    </button>
                </div>
                <div class="card-body p-0" id="table-container">
                    @include('products.table', ['products' => $products])
                </div>
            </div>
        </div>

    </div>{{-- /row --}}
</div>{{-- /container --}}

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* ════════════════════════════════════════════════════════════════════
   Configuration
═══════════════════════════════════════════════════════════════════════ */
const CSRF   = document.querySelector('meta[name="csrf-token"]').content;
const ROUTES = {
    store:   '/products',
    table:   '/products/table',
    update:  (id) => `/products/${id}`,
    destroy: (id) => `/products/${id}`,
};

/* ════════════════════════════════════════════════════════════════════
   Helpers
═══════════════════════════════════════════════════════════════════════ */
function showAlert(msg, type = 'success') {
    const div = document.getElementById('alert-container');
    div.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${msg}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`;
    if (type === 'success') setTimeout(() => div.innerHTML = '', 4000);
}

function clearErrors() {
    document.querySelectorAll('#product-form .form-control').forEach(el => {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('#product-form .invalid-feedback').forEach(el => el.textContent = '');
}

function showErrors(errors) {
    Object.entries(errors).forEach(([field, msgs]) => {
        const input = document.getElementById(field);
        const err   = document.getElementById('err-' + field);
        if (input) input.classList.add('is-invalid');
        if (err)   err.textContent = msgs[0];
    });
}

function setSubmitting(loading) {
    const btn     = document.getElementById('submit-btn');
    const text    = document.getElementById('btn-text');
    const spinner = document.getElementById('btn-spinner');
    btn.disabled  = loading;
    text.classList.toggle('d-none', loading);
    spinner.classList.toggle('d-none', !loading);
}

/* ════════════════════════════════════════════════════════════════════
   Reload table partial via AJAX
═══════════════════════════════════════════════════════════════════════ */
async function reloadTable() {
    try {
        const res  = await fetch(ROUTES.table, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
        const html = await res.text();
        document.getElementById('table-container').innerHTML = html;
        bindTableEvents();
    } catch (e) {
        showAlert('Could not refresh the table.', 'danger');
    }
}

/* ════════════════════════════════════════════════════════════════════
   FORM — Add product (POST)
═══════════════════════════════════════════════════════════════════════ */
document.getElementById('product-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    clearErrors();
    setSubmitting(true);

    const data = {
        product_name: document.getElementById('product_name').value.trim(),
        quantity:     document.getElementById('quantity').value,
        price:        document.getElementById('price').value,
    };

    try {
        const res  = await fetch(ROUTES.store, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body:    JSON.stringify(data),
        });
        const json = await res.json();

        if (res.ok && json.success) {
            showAlert(`<strong>${data.product_name}</strong> added successfully!`);
            this.reset();
            await reloadTable();
        } else if (res.status === 422 && json.errors) {
            showErrors(json.errors);
        } else {
            showAlert(json.message || 'An error occurred.', 'danger');
        }
    } catch (err) {
        showAlert('Network error. Please try again.', 'danger');
    } finally {
        setSubmitting(false);
    }
});

/* ════════════════════════════════════════════════════════════════════
   TABLE — Edit / Save / Cancel / Delete (event delegation)
═══════════════════════════════════════════════════════════════════════ */
function bindTableEvents() {
    const container = document.getElementById('table-container');

    // Edit button
    container.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', function () {
            const row = this.closest('tr');
            enterEditMode(row);
        });
    });

    // Save button
    container.querySelectorAll('.btn-save').forEach(btn => {
        btn.addEventListener('click', async function () {
            const row = this.closest('tr');
            await saveRow(row);
        });
    });

    // Cancel button
    container.querySelectorAll('.btn-cancel').forEach(btn => {
        btn.addEventListener('click', async function () {
            await reloadTable();
        });
    });

    // Delete button
    container.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', async function () {
            const row  = this.closest('tr');
            const name = row.querySelector('[data-field="product_name"]').textContent.trim();
            if (!confirm(`Delete "${name}"? This cannot be undone.`)) return;
            await deleteRow(row);
        });
    });
}

function enterEditMode(row) {
    const fields = ['product_name', 'quantity', 'price'];

    fields.forEach(field => {
        const td  = row.querySelector(`[data-field="${field}"]`);
        const val = td.textContent.trim();
        const type = field === 'product_name' ? 'text' : 'number';
        const step = field === 'price' ? '0.01' : '1';
        td.innerHTML = `<input class="edit-input" type="${type}" step="${step}" min="0" value="${val}" data-field="${field}">`;
    });

    row.querySelector('.btn-edit').style.display   = 'none';
    row.querySelector('.btn-delete').style.display = 'none';
    row.querySelector('.btn-save').style.display   = 'inline-flex';
    row.querySelector('.btn-cancel').style.display = 'inline-flex';
    row.querySelector('.edit-input').focus();
}

async function saveRow(row) {
    const id   = row.dataset.id;
    const data = {
        product_name: row.querySelector('input[data-field="product_name"]').value.trim(),
        quantity:     row.querySelector('input[data-field="quantity"]').value,
        price:        row.querySelector('input[data-field="price"]').value,
    };

    try {
        const res  = await fetch(ROUTES.update(id), {
            method:  'PUT',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            body:    JSON.stringify(data),
        });
        const json = await res.json();

        if (res.ok && json.success) {
            showAlert(`<strong>${data.product_name}</strong> updated successfully!`);
            await reloadTable();
        } else {
            showAlert(json.message || 'Update failed.', 'danger');
        }
    } catch (err) {
        showAlert('Network error. Please try again.', 'danger');
    }
}

async function deleteRow(row) {
    const id   = row.dataset.id;
    const name = row.querySelector('[data-field="product_name"]').textContent.trim();

    try {
        const res  = await fetch(ROUTES.destroy(id), {
            method:  'DELETE',
            headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        });
        const json = await res.json();

        if (res.ok && json.success) {
            showAlert(`<strong>${name}</strong> deleted.`, 'warning');
            await reloadTable();
        } else {
            showAlert(json.message || 'Delete failed.', 'danger');
        }
    } catch (err) {
        showAlert('Network error. Please try again.', 'danger');
    }
}

/* ════════════════════════════════════════════════════════════════════
   Refresh button
═══════════════════════════════════════════════════════════════════════ */
document.getElementById('refresh-btn').addEventListener('click', reloadTable);

/* ════════════════════════════════════════════════════════════════════
   Init
═══════════════════════════════════════════════════════════════════════ */
bindTableEvents();
</script>
</body>
</html>
