/// <reference types="cypress" />

/**
 * ============================================================================
 * Spec ID      : TC-DEFECT-04
 * Judul        : Regression & Guard Check Produk SOLD OUT / Stok Tidak Cukup di /checkout
 * Traceability : Modul 3 Incident Log (INC-TKS-MOD3-01 & INC-TKS-MOD3-02)
 *                app/Http/Controllers/OrderController.php lines 47-51
 * SUT          : Toko Kopi Sembilan (http://127.0.0.1:8000)
 * Purpose      : Memverifikasi bahwa saat keranjang server menyimpan item berstatus
 *                SOLD OUT (Arum Lathi, stock=0), rute /checkout menangani guard stok
 *                dengan redirect aman kembali ke /cart (bukan HTTP 500 error).
 * ============================================================================
 */

describe('TC-DEFECT-04 | Guard Check Item SOLD OUT di /checkout (INC-TKS-MOD3-02)', () => {
  beforeEach(() => {
    cy.viewport(1440, 900);
  });

  it('1. Mengakses /checkout dengan produk SOLD OUT di keranjang harus redirect aman ke /cart (bukan HTTP 500)', () => {
    // Seed session cart di server dengan produk #5 (Arum Lathi: stock=0, status='SOLD OUT')
    // lewat halaman /cart agar memiliki CSRF token valid & session cookie browser Cypress.
    cy.visit('/cart');

    cy.window().then((win) => {
      const csrf = win.document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      return cy.request({
        method: 'POST',
        url: '/cart/sync',
        headers: {
          'X-CSRF-TOKEN': csrf,
          Accept: 'application/json',
        },
        body: {
          cart: [
            {
              id: 5,
              grind_size: '100gr',
              quantity: 1,
            },
          ],
        },
      });
    }).its('status').should('eq', 200);

    // Akses /checkout: menurut spesifikasi seharusnya redirect aman (302) kembali ke /cart
    // beserta notifikasi error stok, TIDAK boleh menghasilkan HTTP 500 Internal Server Error.
    cy.visit('/checkout');
    cy.url().should('include', '/cart');
  });
});
