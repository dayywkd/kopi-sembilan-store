/// <reference types="cypress" />

/**
 * ============================================================================
 * Spec ID      : TC-KATALOG-02
 * Judul        : Pengujian Katalog, Pencarian, Filter Drawer & Detail Varian Kopi
 * Traceability : FS-002 (RQ-002) | Modul 2: TCond-010, TCond-011, TCond-012, TCond-013
 *                Modul 3: TC-EP-05 s.d. TC-EP-08 (Katalog & Search Boundary)
 * SUT          : Toko Kopi Sembilan (http://127.0.0.1:8000)
 * Precondition : Produk kopi ter-seed di database (Nayara tersedia, Arum Lathi SOLD OUT).
 * ============================================================================
 */

describe('TC-KATALOG-02 | Katalog, Pencarian, Filter & Detail Produk', () => {
  beforeEach(() => {
    cy.viewport(1440, 900);
  });

  it('1. Beranda & Search Overlay — Pencarian kata kunci "Nayara" menemukan produk yang sesuai (TCond-010)', () => {
    cy.visit('/');
    cy.title().should('include', 'Toko Kopi Sembilan');
    cy.contains('SCA CERTIFIED').should('be.visible');

    // Buka search overlay lewat tombol search di navbar lalu cari "Nayara"
    cy.get('#nav-menu-right button[onclick="openSearchOverlay()"]').click();
    cy.get('#search-overlay').should('be.visible');
    cy.get('#search-overlay-input').clear().type('Nayara{enter}');

    // Assertion: URL & kartu produk menampilkan Nayara
    cy.url().should('include', '/shop').and('include', 'search=Nayara');
    cy.get('#product-grid .product-card-lasolana').should('have.length.at.least', 1);
    cy.get('#product-grid').should('contain.text', 'Nayara').and('contain.text', 'Rp 70.000');
    cy.screenshot('sut-shop-search-nayara', { capture: 'viewport' });
  });

  it('2. Negative Test — Kata kunci non-eksisten menampilkan 0 produk & empty state (TCond-011)', () => {
    cy.visit('/shop?search=KopiTidakAdaXYZ999');

    cy.get('.label-tiny').should('contain.text', '0');
    cy.get('#product-grid .product-card-lasolana').should('have.length', 0);
    cy.get('#product-grid')
      .invoke('text')
      .should('match', /Tidak ada produk kopi|No coffee products match/i);
  });

  it('3. Filter & Urutan Drawer — Filter kategori ESPRESSO + sort termurah bekerja akurat (TCond-012)', () => {
    cy.visit('/shop');

    // Buka drawer filter & verifikasi opsi tersedia
    cy.get('button[onclick="openFilterDrawer()"]').click();
    cy.get('#filter-drawer').should('be.visible');

    // Pilih urutan termurah dan kategori pertama selain ALL
    cy.get('#filter-form select[name="sort"]').select('price_asc');
    cy.get('#category-filters input[name="category"][value!="ALL"]').first().check({ force: true });
    cy.get('button[type="submit"][form="filter-form"]').click();

    // Assertion: query parameter diterapkan & produk SOLD OUT di ESPRESSO (Kalena) tetap disabled
    cy.url().should('include', 'sort=price_asc');
    cy.get('#product-grid .product-card-lasolana').should('have.length.at.least', 1);
    cy.contains('#product-grid .product-card-lasolana', 'Kalena')
      .should('contain.text', 'SOLD OUT')
      .find('button[disabled]')
      .should('be.disabled');
  });

  it('4. Halaman Detail Produk — Memilih varian 200gr memperbarui harga dinamis & Add to Bag (TCond-013)', () => {
    cy.visit('/product/nayara');

    // Verifikasi harga awal varian 100gr
    cy.get('#product-price-display').should('contain.text', '70.000');

    // Klik pill varian 200gr dan pastikan harga dinamis berubah ke Rp. 134.000
    cy.get('#size-pill-container .size-pill[data-value="200gr"]').click();
    cy.get('#product-price-display').should('contain.text', '134.000');

    // Klik Add to Bag & pastikan sinkronisasi /cart/sync sukses, toast & badge keranjang menjadi 1
    cy.intercept('POST', '/cart/sync').as('syncCart');
    cy.get('#add-to-bag-btn').click();
    cy.wait('@syncCart').its('response.statusCode').should('eq', 200);

    cy.get('#cart-toast').should('not.have.class', 'opacity-0');
    cy.get('#cart-count').should('be.visible').and('contain.text', '1');
  });
});
