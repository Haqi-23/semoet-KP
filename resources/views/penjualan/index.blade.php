@extends('layouts.app')

@push('head')
<style>
    .pos-page {height: calc(100vh - 60px); overflow: hidden;}
    .pos-panel {display: flex; gap: 1rem; height: 100%; overflow: hidden;}
    .pos-cart-panel {width: 360px; min-width: 300px; display: flex; flex-direction: column; gap: 1rem; overflow: hidden;}
    .pos-products-panel {flex: 1; display: flex; flex-direction: column; gap: 1rem; overflow: hidden;}
    .pos-section {background: #fff; border-radius: 18px; box-shadow: 0 18px 40px rgba(15,23,42,.06); padding: 1rem;}
    .pos-section h5 {font-size: 1rem; margin-bottom: .35rem;}
    .pos-panel-top {display: flex; justify-content: space-between; align-items: center; gap: 1rem;}
    .pos-panel-top .badge {font-size: .75rem; padding: .5rem .75rem;}
    .cart-items {display: grid; gap: .4rem; overflow: auto; min-height: 0; padding-right: 6px; padding-bottom: 220px;}
    .cart-item {display: grid; grid-template-columns: 1fr auto; gap: .4rem; align-items: center; background: #f8fafc; border-radius: 12px; padding: .45rem .6rem;}
    .cart-item-name {font-weight: 600; margin-bottom: .12rem; font-size: .95rem;}
    .cart-item-meta {font-size: .72rem; color: #6b7280;}
    .cart-item-actions {display: flex; align-items: center; gap: .35rem;}
    .cart-item-actions button {min-width: 30px; height: 30px; padding: 0;}
    .cart-summary {background: #f8fafc; border-radius: 12px; padding: 0.75rem; max-height: none; overflow: visible; position: sticky; bottom: 0; z-index: 12; box-shadow: 0 -6px 12px rgba(15,23,42,0.04);} 
    .cart-summary.small {font-size: 0.82rem; padding: 0.5rem;}
    .cart-summary-row {display: flex; justify-content: space-between; align-items: center; margin-bottom: .35rem;}
    .cart-summary-total {font-size: 0.88rem; font-weight: 700;}
    .cart-summary .cart-summary-row span {font-size: 0.82rem;}
    .cart-summary .cart-summary-row strong {font-size: 0.82rem;}
    .product-search {display: flex; gap: .75rem; align-items: center;}
    .product-search input {flex: 1;}
    .product-grid {display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: .9rem; overflow: auto; min-height: 0; padding-right: 6px;}
    .product-card {background: #f8fafc; border-radius: 18px; min-height: 170px; display: flex; flex-direction: column; justify-content: space-between; padding: 1rem;}
    .product-card h6 {font-size: .95rem; margin-bottom: .35rem;}
    .product-card .price {font-weight: 700; margin-bottom: .4rem;}
    .product-card .category {font-size: .78rem; color: #6b7280; margin-bottom: .55rem;}
    .product-card .btn-add {width: 100%;}
    .category-filter {display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: .6rem;}
    .category-filter button {border-radius: 999px; padding: .55rem .75rem; font-size: .82rem;}
    .no-results {padding: 1rem; color: #6b7280; text-align: center;}
    .product-list-header {display: flex; justify-content: space-between; align-items: center; gap: 1rem;}
    .checkout-actions {display: grid; gap: .75rem;}
    .payment-overlay {position: fixed; inset: 0; background: rgba(15,23,42,.72); z-index: 1200; display: flex; align-items: center; justify-content: center; padding: 1rem;}
    .payment-dialog {background: #fff; border-radius: 20px; box-shadow: 0 24px 65px rgba(15,23,42,.18); width: min(540px, 100%); padding: 1.25rem 1.4rem;}
    .payment-dialog.preview-dialog {max-width: 500px;}
    .btn-group-grid {display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .8rem;}
    .preview-order {background: #fff; border-radius: 20px; padding: 1rem; max-height: 320px; overflow: auto; border: 1px solid rgba(15,23,42,.12); box-shadow: inset 0 0 0 1px rgba(0,0,0,.03);}
    .receipt-paper {width: 320px; margin: 0 auto; font-family: 'Courier New', Courier, monospace; color: #2b2b2b;}
    .receipt-header, .receipt-footer {text-align: center; line-height: 1.4;}
    .receipt-header h6 {margin: .4rem 0 .15rem; font-size: 1rem; letter-spacing: .05em;}
    .receipt-header p {margin: 0; font-size: .78rem; color: #6b7280;}
    .receipt-divider {border-top: 1px dashed rgba(0,0,0,.25); margin: .8rem 0;}
    .preview-item {display: flex; justify-content: space-between; gap: .75rem; padding: .45rem 0; font-size: .88rem; border-bottom: 1px dashed rgba(0,0,0,.16);}
    .preview-item:last-child {border-bottom: none;}
    /* centered modal for empty cart */
    .center-modal {position: fixed; inset: 0; display: flex; align-items: center; justify-content: center; z-index: 1300;}
    .center-modal .modal-card {background: #fff; padding: 1.25rem 1.5rem; border-radius: 12px; box-shadow: 0 24px 65px rgba(15,23,42,.18); min-width: 320px; text-align: center;}
    .receipt-summary {padding-top: .8rem;}
    .receipt-line {display: flex; justify-content: space-between; font-size: .92rem; margin-bottom: .35rem;}
    .receipt-total {display: flex; justify-content: space-between; font-weight: 700; margin-top: .8rem;}
    .receipt-footer p {margin: .15rem 0; font-size: .78rem;}
    @media print {
        @page { size: 58mm auto; margin: 0; }
        html, body {width: 58mm; height: auto; margin: 0; padding: 0;}
        body * {visibility: hidden;}
        #previewOverlay, #previewOverlay * {visibility: visible;}
        #previewOverlay {position: static; background: transparent;}
        .payment-overlay {background: transparent;}
        .payment-dialog {box-shadow: none; width: 58mm; margin: 0; padding: 0;}
        .preview-order {border: none; box-shadow: none; padding: 0;}
        .receipt-paper {width: 58mm; margin: 0 auto;}
        .receipt-header h6 {font-size: 0.95rem;}
        .receipt-header p, .receipt-line, .receipt-total, .receipt-footer p {font-size: 0.75rem;}
    }
</style>
@endpush

@section('content')
<div class="pos-page">
    @if(session('success'))
        <div class="alert alert-success mb-3">{{ session('success') }}</div>
    @endif

    @php
        $categories = $menus->pluck('kategori.nama_kategori')->filter()->unique()->values();
        $menuData = $menus->map(function ($menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->nama_menu,
                'price' => $menu->harga_jual,
                'category' => $menu->kategori?->nama_kategori ?? 'Umum',
                'stock' => $menu->stok,
                'unit' => $menu->satuan,
            ];
        })->toArray();
    @endphp

    <div class="pos-panel">
        <div class="pos-cart-panel">
            <div class="pos-section" style="flex: 1 1 auto; display: flex; flex-direction: column; overflow: hidden;">
                <div class="cart-items" id="cartItems">
                    <div class="no-results">Keranjang kosong. Tambahkan produk di kanan.</div>
                </div>
                <div class="cart-summary mt-auto">
                        <!-- apply smaller font class -->
                        <div class="cart-summary small">
                    <div class="cart-summary-row">
                        <span>Subtotal</span>
                        <strong id="cartSubtotal">Rp 0</strong>
                    </div>
                    <div class="cart-summary-row">
                        <span>Diskon</span>
                        <strong id="cartDiscount">Rp 0</strong>
                    </div>
                    <!-- Pajak dihapus; default tidak ditampilkan -->
                    <div class="cart-summary-row">
                        <span>Service</span>
                        <strong id="cartService">5%</strong>
                    </div>
                    <div class="cart-summary-row">
                        <span>PB 1</span>
                        <strong id="cartPb1">10%</strong>
                    </div>
                    <div class="cart-summary-row" style="margin-top: .4rem;">
                        <span class="text-muted">Total</span>
                        <strong id="cartTotal" class="cart-summary-total">Rp 0</strong>
                    </div>
                        </div>
                </div>
            </div>

            <div class="pos-section" style="flex: 0 0 auto;">
                <div class="checkout-actions">
                    <button id="checkoutButton" class="btn btn-primary btn-lg">Bayar</button>
                    <button id="clearCartButton" class="btn btn-outline-secondary">Batal</button>
                </div>
            </div>
        </div>

        <div class="pos-products-panel">
            <div class="pos-section product-list-header">
                <div>
                    <h5>Menu</h5>
                    <p class="text-muted small mb-0">Cari atau pilih kategori untuk menampilkan produk.</p>
                </div>
                <span class="badge bg-info text-dark">{{ $menus->count() }} Produk</span>
            </div>
            <div class="pos-section product-search">
                <input id="productSearch" type="text" class="form-control form-control-sm" placeholder="Cari menu...">
                <button id="clearSearch" class="btn btn-outline-secondary btn-sm" type="button">Reset</button>
            </div>
            <div class="pos-section" style="flex: 1 1 auto; overflow: hidden;">
                <div class="product-grid" id="productGrid"></div>
            </div>
            <!-- <div class="pos-section" style="flex: 0 0 auto;">
                <div class="category-filter" id="categoryFilter">
                    <button class="btn btn-outline-secondary btn-sm active" type="button" data-category="Semua">Semua Kategori</button>
                    @foreach($categories as $category)
                        <button class="btn btn-outline-secondary btn-sm" type="button" data-category="{{ $category }}">{{ $category }}</button>
                    @endforeach
                </div>
            </div> -->
        </div>
    </div>

    <form id="checkoutForm" action="{{ route('penjualan.store') }}" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="metode_pembayaran" value="Tunai">
        <div id="checkoutFields"></div>
    </form>

    <!-- Empty cart centered modal -->
    <div id="emptyCartModal" class="center-modal" hidden>
        <div class="modal-card">
            <h5>belum ada barang yang dipilih!</h5>
            <div class="mt-3">
                <button type="button" class="btn btn-primary" onclick="closeEmptyCartModal()">OK</button>
            </div>
        </div>
    </div>

    <div id="paymentOverlay" class="payment-overlay" hidden>
        <div class="payment-dialog">
            <h5>Rincian & Metode Pembayaran</h5>
            
            <div class="mt-3">
                <label for="discountInput" class="form-label">Diskon (Rp)</label>
                <input type="number" min="0" step="1000" id="discountInput" class="form-control" placeholder="Masukkan nominal diskon" value="0">
            </div>


            <div class="mt-3">
                <label for="serviceInput" class="form-label">Service (%)</label>
                <input type="number" min="0" max="100" step="0.1" id="serviceInput" class="form-control" placeholder="Masukkan persentase service" value="5">
            </div>

            <div class="mt-3">
                <label for="pb1Input" class="form-label">PB 1 (%)</label>
                <input type="number" min="0" max="100" step="0.1" id="pb1Input" class="form-control" placeholder="Masukkan persentase PB 1" value="10">
            </div>

            <h5 class="mt-4">Pilih Metode Pembayaran</h5>
            <div class="btn-group-grid mt-3">
                <button type="button" class="btn btn-outline-primary" data-method="Tunai">Cash</button>
                <button type="button" class="btn btn-outline-primary" data-method="Transfer">Transfer</button>
            </div>
            <div id="cashPaymentFields" class="mt-3" hidden>
                <label for="cashGiven" class="form-label">Tunai Diterima</label>
                <input type="number" min="0" step="100" id="cashGiven" class="form-control" placeholder="Masukkan nominal pembayaran">
                <div class="form-text">Isi jumlah uang yang diberikan pelanggan untuk menghitung kembalian.</div>
            </div>
            <div id="transferFields" class="mt-3" hidden>
                <label class="form-label">Transfer</label>
                <button type="button" id="chooseAccountBtn" class="btn btn-outline-primary">Pilih Nomor Rekening</button>
                <input type="hidden" name="rekening" id="rekeningInput" value="">
                <div id="selectedAccountDisplay" class="form-text mt-2">Belum ada rekening terpilih.</div>
                <div id="accountSelection" class="mt-3" hidden>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-secondary" onclick="selectAccount('BCA - 1234567890')">BCA - 1234567890</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="selectAccount('Mandiri - 0987654321')">Mandiri - 0987654321</button>
                        <button type="button" class="btn btn-outline-secondary" onclick="selectAccount('BRI - 1122334455')">BRI - 1122334455</button>
                    </div>
                </div>
            </div>
            <div class="d-grid gap-2 mt-3">
                <button id="confirmPaymentButton" type="button" class="btn btn-primary" disabled>Bayar</button>
                <button type="button" class="btn btn-link text-secondary" onclick="closePaymentOverlay()">Batal</button>
            </div>
        </div>
    </div>

    <div id="previewOverlay" class="payment-overlay" hidden>
        <div class="payment-dialog preview-dialog">
            <h5>Preview Nota</h5>
            <div id="previewContent" class="preview-order mt-3"></div>
            <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary" onclick="printReceipt()">Cetak</button>
                <button type="button" class="btn btn-outline-secondary" onclick="closePreview()">Keluar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const menus = {!! json_encode($menuData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

    let cart = [];
    let currentCategory = 'Semua';
    const productGrid = document.getElementById('productGrid');
    const cartItems = document.getElementById('cartItems');
    const cartSubtotal = document.getElementById('cartSubtotal');
    const cartTotal = document.getElementById('cartTotal');
    const cartDiscount = document.getElementById('cartDiscount');
    const cartService = document.getElementById('cartService');
    const cartPb1 = document.getElementById('cartPb1');
    const productSearch = document.getElementById('productSearch');
    const clearSearch = document.getElementById('clearSearch');
    const checkoutForm = document.getElementById('checkoutForm');
    const checkoutFields = document.getElementById('checkoutFields');
    const paymentOverlay = document.getElementById('paymentOverlay');
    const previewOverlay = document.getElementById('previewOverlay');
    const previewContent = document.getElementById('previewContent');
    const cashPaymentFields = document.getElementById('cashPaymentFields');
    const cashGivenInput = document.getElementById('cashGiven');
    const confirmPaymentButton = document.getElementById('confirmPaymentButton');
    const discountInput = document.getElementById('discountInput');
    const serviceInput = document.getElementById('serviceInput');
    const pb1Input = document.getElementById('pb1Input');
    const paymentMethodButtons = document.querySelectorAll('#paymentOverlay button[data-method]');
    const transferFields = document.getElementById('transferFields');
    const chooseAccountBtn = document.getElementById('chooseAccountBtn');
    const accountSelection = document.getElementById('accountSelection');
    const rekeningInput = document.getElementById('rekeningInput');
    const selectedAccountDisplay = document.getElementById('selectedAccountDisplay');

    let selectedMethod = null;
    let selectedAccount = null;

    function formatRp(value) {
        return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function renderProducts() {
        const query = productSearch.value.trim().toLowerCase();
        const filtered = menus.filter(item => {
            const matchCategory = currentCategory === 'Semua' || item.category === currentCategory;
            const matchSearch = item.name.toLowerCase().includes(query) || item.category.toLowerCase().includes(query);
            return matchCategory && matchSearch;
        });

        if (!filtered.length) {
            productGrid.innerHTML = '<div class="no-results">Tidak ada menu yang cocok.</div>';
            return;
        }

        productGrid.innerHTML = filtered.map(item => `
            <div class="product-card">
                <div>
                    <h6>${item.name}</h6>
                    <div class="category">${item.category}</div>
                    <div class="price">${formatRp(item.price)}</div>
                </div>
                <button class="btn btn-sm btn-primary btn-add" type="button" onclick="addToCart(${item.id})">Tambah</button>
            </div>
        `).join('');
    }

    function renderCart() {
        if (!cart.length) {
            cartItems.innerHTML = '<div class="no-results">Keranjang kosong. Tambahkan produk di kanan.</div>';
        } else {
            cartItems.innerHTML = cart.map(item => `
                <div class="cart-item">
                    <div>
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-meta">${item.qty} x ${formatRp(item.price)}</div>
                        <div class="mt-2">
                            <input type="text" class="form-control form-control-sm" placeholder="Catatan (mis. tidak pedas)" value="${item.catatan ? escapeHtml(item.catatan) : ''}" onchange="updateNote(${item.id}, this.value)">
                        </div>
                    </div>
                    <div class="cart-item-actions">
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="updateQty(${item.id}, -1)">-</button>
                        <span>${item.qty}</span>
                        <button class="btn btn-sm btn-outline-secondary" type="button" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                </div>
            `).join('');
        }

        const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        const discount = Number(discountInput.value) || 0;
        const afterDiscount = subtotal - discount;
        const servicePercent = Number(serviceInput.value) || 0;
        const pb1Percent = Number(pb1Input.value) || 0;

        const serviceAmount = Math.round(afterDiscount * (servicePercent / 100));
        const pb1Amount = Math.round(afterDiscount * (pb1Percent / 100));

        const total = afterDiscount + serviceAmount + pb1Amount;
        
        cartSubtotal.textContent = formatRp(subtotal);
        cartDiscount.textContent = formatRp(discount);
        cartService.textContent = `${servicePercent}%`;
        cartPb1.textContent = `${pb1Percent}%`;
        cartTotal.textContent = formatRp(total);
    }

    function addToCart(id) {
        const menu = menus.find(item => item.id === id);
        if (!menu) return;
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({...menu, qty: 1, catatan: ''});
        }
        renderCart();
    }

    function updateNote(id, value) {
        cart = cart.map(item => item.id === id ? {...item, catatan: value} : item);
    }

    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function updateQty(id, delta) {
        cart = cart.map(item => {
            if (item.id === id) {
                return {...item, qty: Math.max(1, item.qty + delta)};
            }
            return item;
        }).filter(item => item.qty > 0);
        renderCart();
    }

    function filterCategory(category) {
        currentCategory = category;
        document.querySelectorAll('#categoryFilter button').forEach(btn => {
            btn.classList.toggle('btn-primary', btn.dataset.category === category);
            btn.classList.toggle('btn-outline-secondary', btn.dataset.category !== category);
        });
        renderProducts();
    }

    clearSearch.addEventListener('click', () => {
        productSearch.value = '';
        renderProducts();
    });

    productSearch.addEventListener('input', renderProducts);

    document.getElementById('checkoutButton').addEventListener('click', () => {
        if (!cart.length) {
            document.getElementById('emptyCartModal').hidden = false;
            return;
        }
        showPaymentOverlay();
    });

    function closeEmptyCartModal() {
        document.getElementById('emptyCartModal').hidden = true;
    }

    function resetPaymentDialog() {
        selectedMethod = null;
        selectedAccount = null;
        cashGivenInput.value = '';
        cashPaymentFields.hidden = true;
        transferFields.hidden = true;
        accountSelection.hidden = true;
        rekeningInput.value = '';
        selectedAccountDisplay.textContent = 'Belum ada rekening terpilih.';
        confirmPaymentButton.disabled = true;
        paymentMethodButtons.forEach(button => {
            button.classList.remove('btn-primary');
            button.classList.add('btn-outline-primary');
        });
        confirmPaymentButton.textContent = 'Bayar';
        discountInput.value = 0;
        serviceInput.value = 5;
        pb1Input.value = 10;
        renderCart();
    }

    function showPaymentOverlay() {
        resetPaymentDialog();
        paymentOverlay.hidden = false;
    }

    function closePaymentOverlay() {
        paymentOverlay.hidden = true;
    }

    function updateConfirmButtonState() {
        if (!selectedMethod) {
            confirmPaymentButton.disabled = true;
            return;
        }

        if (selectedMethod === 'Tunai') {
            confirmPaymentButton.disabled = Number(cashGivenInput.value) <= 0;
            return;
        }

        if (selectedMethod === 'Transfer') {
            confirmPaymentButton.disabled = !selectedAccount;
            return;
        }

        confirmPaymentButton.disabled = false;
    }

    function setPaymentMethod(method) {
        selectedMethod = method;
        paymentMethodButtons.forEach(button => {
            const isSelected = button.dataset.method === method;
            button.classList.toggle('btn-primary', isSelected);
            button.classList.toggle('btn-outline-primary', !isSelected);
        });

        if (method === 'Tunai') {
            cashPaymentFields.hidden = false;
            transferFields.hidden = true;
            accountSelection.hidden = true;
            confirmPaymentButton.textContent = 'Bayar';
        } else if (method === 'Transfer') {
            cashPaymentFields.hidden = true;
            transferFields.hidden = false;
            confirmPaymentButton.textContent = 'Bayar';
        } else {
            cashPaymentFields.hidden = true;
            transferFields.hidden = true;
            accountSelection.hidden = true;
            confirmPaymentButton.textContent = 'Bayar';
        }

        updateConfirmButtonState();
    }

    function openAccountSelection() {
        accountSelection.hidden = false;
    }

    function selectAccount(account) {
        selectedAccount = account;
        rekeningInput.value = account;
        selectedAccountDisplay.textContent = `Rekening terpilih: ${account}`;
        accountSelection.hidden = true;
        updateConfirmButtonState();
    }

    function prepareCheckoutFields(paidAmount = null) {
        checkoutForm.elements.metode_pembayaran.value = selectedMethod;
        checkoutFields.innerHTML = cart.map((item, index) => `
            <input type="hidden" name="items[${index}][menu_id]" value="${item.id}">
            <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
            <input type="hidden" name="items[${index}][catatan]" value="${item.catatan ? item.catatan.replace(/\"/g, '&quot;') : ''}">
        `).join('');

        if (selectedMethod === 'Tunai' && paidAmount !== null) {
            checkoutFields.innerHTML += `<input type="hidden" name="amount_received" value="${paidAmount}">`;
        }

        if (selectedMethod === 'Transfer' && selectedAccount) {
            checkoutFields.innerHTML += `<input type="hidden" name="rekening" value="${selectedAccount}">`;
        }
    }

    function showPreview(method, receivedAmount = null) {
        prepareCheckoutFields(receivedAmount);

        const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        const discount = Number(discountInput.value) || 0;
        const afterDiscount = subtotal - discount;
        const servicePercent = Number(serviceInput.value) || 0;
        const pb1Percent = Number(pb1Input.value) || 0;

        const serviceAmount = Math.round(afterDiscount * (servicePercent / 100));
        const pb1Amount = Math.round(afterDiscount * (pb1Percent / 100));

        const total = afterDiscount + serviceAmount + pb1Amount;

        const previewLines = cart.map(item => `
            <div class="preview-item">
                <div style="flex:1">
                    <div>${item.name} x ${item.qty}</div>
                    ${item.catatan ? `<div style=\"font-size:0.8rem;color:#6b7280;\">Catatan: ${escapeHtml(item.catatan)}</div>` : ''}
                </div>
                <strong style="white-space:nowrap">${formatRp(item.price * item.qty)}</strong>
            </div>
        `).join('');

        const discountLine = discount > 0 ? `<div class="receipt-line"><span>Diskon</span><strong>- ${formatRp(discount)}</strong></div>` : '';
        const serviceLine = servicePercent > 0 ? `<div class="receipt-line"><span>Service</span><strong>${servicePercent}%</strong></div>` : '';
        const pb1Line = pb1Percent > 0 ? `<div class="receipt-line"><span>PB 1</span><strong>${pb1Percent}%</strong></div>` : '';
        const accountLine = method === 'Transfer' && selectedAccount
            ? `<div class="receipt-line"><span>Rekening</span><strong>${selectedAccount}</strong></div>`
            : '';

        const changeLine = method === 'Tunai' && receivedAmount !== null
            ? `<div class="receipt-line"><span>Kembalian</span><strong>${formatRp(receivedAmount - total)}</strong></div>`
            : '';

        const receivedLine = method === 'Tunai' && receivedAmount !== null
            ? `<div class="receipt-line"><span>Diterima</span><strong>${formatRp(receivedAmount)}</strong></div>`
            : '';

        previewContent.innerHTML = `
            <div class="receipt-paper">
                <div class="receipt-header">
                    <h6>Semoet Cafe</h6>
                    <p>Jl. Kafe Harmoni No. 11, Depok</p>
                    <p>Nota Pembelian</p>
                </div>
                <div class="receipt-divider"></div>
                ${previewLines}
                <div class="receipt-divider"></div>
                <div class="receipt-summary">
                    ${discountLine}
                    ${serviceLine}
                    ${pb1Line}
                    <div class="receipt-line"><span>Metode</span><strong>${method}</strong></div>
                    ${accountLine}
                    ${receivedLine}
                    ${changeLine}
                    <div class="receipt-total"><span>Total</span><strong>${formatRp(total)}</strong></div>
                </div>
                <div class="receipt-divider"></div>
                <div class="receipt-footer">
                    <p>Terima kasih atas kunjungan Anda!</p>
                    <p>Semoga hari Anda menyenangkan.</p>
                </div>
            </div>
        `;

        paymentOverlay.hidden = true;
        previewOverlay.hidden = false;
    }

    function closePreview() {
        previewOverlay.hidden = true;
    }

    function printReceipt() {
        const content = previewContent.innerHTML;
        const printWindow = window.open('', '_blank', 'toolbar=0,location=0,menubar=0');
        const html = `
            <html>
            <head>
                <title>Nota</title>
                <meta charset="utf-8" />
                <style>
                    @page { size: 90mm auto; margin: 4mm; }
                    html, body { width: 90mm; margin: 0; padding: 0; }
                    body { font-family: 'Courier New', Courier, monospace; color: #000; }
                    .receipt-paper { width: 90mm; padding: 4mm; box-sizing: border-box; }
                    .receipt-header { text-align: center; }
                    .receipt-header h6, .receipt-header p { margin: 0; }
                    .receipt-divider { border-top: 1px dashed rgba(0,0,0,.25); margin: .6rem 0; }
                    .preview-item { display:flex; justify-content:space-between; align-items:center; gap:8px; padding:4px 0; }
                    .preview-item > div { flex: 1 1 auto; }
                    .preview-item strong { flex: 0 0 80px; text-align: right; white-space: nowrap; }
                    .receipt-line { display:flex; justify-content:space-between; font-size:12px; margin-bottom:6px; }
                    .receipt-total { display:flex; justify-content:space-between; font-weight:700; margin-top:8px; }
                </style>
            </head>
            <body>
                <div class="receipt-paper">
                    ${content}
                </div>
                <script>
                    function doPrint(){ window.focus(); window.print(); setTimeout(()=>window.close(), 500); }
                    window.onload = doPrint;
                <\/script>
            </body>
            </html>
        `;

        printWindow.document.open();
        printWindow.document.write(html);
        printWindow.document.close();
        // hide preview overlay
        previewOverlay.hidden = true;
    }

    function sendTransaction(method) {
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        const discount = Number(discountInput.value) || 0;
        const afterDiscount = subtotal - discount;
        const servicePercent = Number(serviceInput.value) || 0;
        const pb1Percent = Number(pb1Input.value) || 0;

        const serviceAmount = Math.round(afterDiscount * (servicePercent / 100));
        const pb1Amount = Math.round(afterDiscount * (pb1Percent / 100));

        const total = afterDiscount + serviceAmount + pb1Amount;

        let receivedAmount = null;

        if (method === 'Tunai') {
            receivedAmount = Number(cashGivenInput.value);
            if (receivedAmount < total) {
                showPopup('Nominal tunai harus lebih besar atau sama dengan total.', 'warning');
                return;
            }
        }

        setPaymentMethod(method);
        showPreview(method, receivedAmount);

        const formData = new FormData(checkoutForm);
        fetch(checkoutForm.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cart = [];
                discountInput.value = 0;
                serviceInput.value = 5;
                pb1Input.value = 10;
                renderCart();
            } else {
                showPopup('Gagal menyimpan transaksi.', 'error');
            }
        })
        .catch(() => {
            showPopup('Gagal menyimpan transaksi.', 'error');
        });
    }


    function sendWa() {
        const subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        const lines = cart.map(item => `${item.name} x ${item.qty} = ${formatRp(item.price * item.qty)}`).join('%0A');
        const text = encodeURIComponent(`Pesanan:%0A${lines}%0ATotal: ${formatRp(subtotal)}%0AMetode: ${selectedMethod}`);
        window.open(`https://wa.me/?text=${text}`, '_blank');
    }

    document.querySelectorAll('#paymentOverlay button[data-method]').forEach(button => {
        button.addEventListener('click', () => setPaymentMethod(button.dataset.method));
    });

    chooseAccountBtn.addEventListener('click', openAccountSelection);

    confirmPaymentButton.addEventListener('click', () => {
        if (!selectedMethod) {
            showPopup('Pilih metode pembayaran terlebih dahulu.', 'warning');
            return;
        }
        if (selectedMethod === 'Transfer' && !selectedAccount) {
            showPopup('Pilih nomor rekening untuk pembayaran transfer terlebih dahulu.', 'warning');
            return;
        }
        sendTransaction(selectedMethod);
    });

    cashGivenInput.addEventListener('input', updateConfirmButtonState);

    discountInput.addEventListener('input', renderCart);
    serviceInput.addEventListener('input', renderCart);
    pb1Input.addEventListener('input', renderCart);

    document.getElementById('clearCartButton').addEventListener('click', () => {
        cart = [];
        renderCart();
        closePaymentOverlay();
        closePreview();
    });

    renderProducts();
    renderCart();

    window.filterCategory = filterCategory;
    window.addToCart = addToCart;
    window.updateQty = updateQty;
</script>
@endsection
