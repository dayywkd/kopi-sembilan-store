/// <reference types="cypress" />

/**
 * ============================================================================
 * Spec ID      : TC-CHECKOUT-03
 * Judul        : Pengujian E2E Keranjang, Validasi Form, Kupon & Pelacakan Order
 * Traceability : FS-003, FS-004, FS-005 (RQ-003, RQ-004, RQ-005)
 *                Modul 2: TCond-014 s.d. TCond-023 | Modul 3: TC-BVA-02, TC-EP-09..14
 * SUT          : Toko Kopi Sembilan (http://127.0.0.1:8000)
 * Precondition : Produk 'Nayara' tersedia (stok 100), kupon 'KOPI9HEMAT' aktif
 *                (diskon 10%, min subtotal Rp 100.000). Menggunakan BITESHIP_MOCK=true.
 * ============================================================================
 */

describe('TC-CHECKOUT-03 | Alur E2E Keranjang, Checkout & Tracking Order', () => {
  beforeEach(() => {
    cy.viewport(1440, 900);
  });

  function addNayara200grToCart() {
    cy.intercept('POST', '/cart/sync').as('syncCartApi');
    cy.visit('/product/nayara');
    cy.get('#size-pill-container .size-pill[data-value="200gr"]').click();
    cy.get('#product-price-display').should('contain.text', '134.000');
    cy.get('#add-to-bag-btn').click();
    cy.wait('@syncCartApi').its('response.statusCode').should('eq', 200);
  }

  it('1. Keranjang Belanja — Boundary Qty < 1 ditolak & tambah qty (+) menghitung ulang subtotal (TC-BVA-02)', () => {
    addNayara200grToCart();

    cy.visit('/cart');
    cy.get('#cart-items-container').should('contain.text', 'Nayara').and('contain.text', '200gr');
    cy.get('#cart-subtotal').should('contain.text', '134.000');

    // Negative boundary: input manual '0' dikoreksi kembali menjadi '1' & muncul error
    cy.get('input[aria-label="Kuantitas produk"]').first().clear().type('0').blur();
    cy.get('input[aria-label="Kuantitas produk"]').first().should('have.value', '1');
    cy.get('[id^="qty-err-"]').first().should('be.visible').and('contain.text', 'minimal pembelian adalah 1');

    // Positive increment (+) menjadi qty = 2 -> subtotal menjadi Rp. 268.000
    cy.intercept('POST', '/cart/sync').as('syncCart');
    cy.get('button[id^="btn-plus-"]').first().click();
    cy.wait('@syncCart');
    cy.get('input[aria-label="Kuantitas produk"]').first().should('have.value', '2');
    cy.get('#cart-subtotal').should('contain.text', '268.000');
  });

  it('2. Checkout Negatif — Nomor HP dummy ditolak validasi klien & opsi QRIS nonaktif (TCond-019)', () => {
    addNayara200grToCart();

    cy.visit('/cart');
    cy.get('#checkout-btn').click();
    cy.url().should('include', '/checkout');

    // Verifikasi opsi QRIS ter-disable sesuai konfigurasi bisnis saat ini
    cy.get('input[name="payment"][value="QRIS"]').should('be.disabled');

    // Isi data dengan nomor HP dummy terlarang (081234567890) dan pilih pickup
    cy.get('#first-name').clear().type('Budi');
    cy.get('#last-name').clear().type('Santoso');
    cy.get('#email').clear().type('budi.cypress@example.com');
    cy.get('input[name="delivery_method"][value="pickup"]').closest('label').click();
    cy.get('#phone').clear().type('081234567890').blur();

    cy.get('#pay-button').click();

    // Assertion: validasi nomor HP menahan submit modal & menampilkan pesan error #phone-error-msg
    cy.get('#phone-error-msg').should('not.have.class', 'hidden');
    cy.get('#checkout-summary-modal').should('have.class', 'pointer-events-none');
  });

  it('3. Checkout E2E Positif — Kupon KOPI9HEMAT + Local Pickup -> Halaman Pembayaran -> Lacak Order (#KS9-*)', () => {
    // Login pelanggan agar bucket rate-limit checkout terisolasi per user ID (bukan shared IP guest)
    cy.visit('/login');
    cy.get('#email').clear().type('budi@gmail.com');
    cy.get('#password').clear().type('password123');
    cy.get('#submit-btn').click();
    cy.url().should('include', '/customer/dashboard');

    addNayara200grToCart();

    cy.visit('/cart');
    cy.get('#checkout-btn').click();
    cy.url().should('include', '/checkout');

    // Saat login, nama & email terisi otomatis via hidden input; pelanggan mengisi #phone
    cy.get('#first-name').should('have.value', 'Budi');
    cy.get('#email').should('have.value', 'budi@gmail.com');
    cy.get('#phone').should('be.visible').clear().type('081355667788');

    // Pilih Ambil di Toko (Local Pickup -> ongkir Rp 0)
    cy.get('input[name="delivery_method"][value="pickup"]').closest('label').click();

    // Terapkan kupon KOPI9HEMAT (diskon 10% dari Rp 134.000 = Rp 13.400) dengan 1 trigger change
    cy.intercept('POST', '/api/validate-coupon').as('validateCoupon');
    cy.get('#coupon-code').clear().invoke('val', 'KOPI9HEMAT').trigger('change');
    cy.wait('@validateCoupon').its('response.statusCode').should('eq', 200);
    cy.get('#coupon-feedback')
      .should('contain.text', 'Kupon berhasil diterapkan')
      .and('contain.text', '13.400');

    // Klik Buat Pesanan & Bayar -> verifikasi modal ringkasan -> konfirmasi submit order
    cy.get('#pay-button').click();
    cy.get('#checkout-summary-modal')
      .should('not.have.class', 'pointer-events-none')
      .and('contain.text', 'Local Pickup')
      .and('contain.text', '13.400');

    cy.get('#checkout-summary-modal button[onclick="confirmSummaryAndSubmit()"]').click();

    // Assertion: redirect ke halaman pembayaran (/order/payment/{uuid}) dengan ID transaksi #KS9-...
    cy.url().should('include', '/order/payment/');
    cy.contains('13.400').should('be.visible');
    cy.screenshot('sut-payment-page-ks9', { capture: 'viewport' });

    // Ekstrak Transaction ID KS9-... lalu verifikasi pada halaman Tracking Order
    cy.get('body')
      .invoke('text')
      .then((bodyText) => {
        const match = bodyText.match(/KS9-[A-Z0-9-]+/i);
        expect(match, 'Order Transaction ID KS9-* harus tampil di halaman pembayaran').to.not.be.null;
        const trxId = match[0].trim();

        cy.visit('/order/tracking');
        cy.get('#transaction_id').clear().type(trxId);
        cy.get('#email_or_phone').clear().type('budi@gmail.com');
        cy.get('main form button[type="submit"]').click();

        cy.url().should('include', '/order/tracking/');
        cy.contains(trxId).should('be.visible');
        cy.contains(/Awaiting Payment|Menunggu Pembayaran/i).should('be.visible');
      });
  });
});
