/// <reference types="cypress" />

/**
 * ============================================================================
 * Spec ID      : TC-AUTH-01
 * Judul        : Pengujian Alur Autentikasi Pelanggan (Registrasi & Login)
 * Traceability : FS-001 (RQ-001) | Modul 2: TCond-001, TCond-002, TCond-005, TCond-007
 *                Modul 3: TC-EP-01 s.d. TC-EP-04 & TC-BVA-01 (Password Minimal)
 * SUT          : Toko Kopi Sembilan (http://127.0.0.1:8000)
 * Precondition : Database bersih ter-seed; akun pelanggan valid 'budi@gmail.com'
 *                tersedia dari Customer/UserSeeder.
 * ============================================================================
 */

describe('TC-AUTH-01 | Alur Autentikasi Pelanggan (Register & Login)', () => {
  beforeEach(() => {
    cy.viewport(1440, 900);
  });

  it('1. Negative Test — Registrasi ditolak jika password kurang dari 8 karakter (TCond-002)', () => {
    cy.visit('/register');

    cy.get('#register-form').should('be.visible');
    cy.get('#first_name').clear().type('Test');
    cy.get('#last_name').clear().type('Pendek');
    cy.get('#email').clear().type(`invalid.pwd.${Date.now()}@example.com`);
    cy.get('#password').clear().type('1234567');

    cy.get('#register-form button[type="submit"]').click();

    // Assertion: tetap berada di halaman register & muncul kotak error validasi
    cy.url().should('include', '/register');
    cy.get('.bg-red-50').should('be.visible').and('contain.text', '8');
  });

  it('2. Positive Test — Registrasi pelanggan baru valid dan redirect ke Customer Dashboard (TCond-001)', () => {
    const uniqueEmail = `cypress.cust.${Date.now()}@example.com`;

    cy.visit('/register');

    cy.get('#first_name').clear().type('Dewi');
    cy.get('#last_name').clear().type('Lestari');
    cy.get('#email').clear().type(uniqueEmail);
    cy.get('#password').clear().type('KopiSembilan99!');

    cy.get('#register-form button[type="submit"]').click();

    // Assertion: berhasil masuk ke dashboard pelanggan + banner selamat datang + tombol LOGOUT
    cy.url().should('include', '/customer/dashboard');
    cy.contains('h1', 'Your Dashboard').should('be.visible');
    cy.contains('Dewi Lestari').should('be.visible');
    cy.contains('button', /LOGOUT/i).should('be.visible');
  });

  it('3. Negative Test — Login ditolak untuk password salah (TCond-007)', () => {
    cy.visit('/login');

    cy.get('#email').clear().type('budi@gmail.com');
    cy.get('#password').clear().type('PasswordSalah999!');
    cy.get('#submit-btn').click();

    // Assertion: tetap di halaman login dan pesan error kredensial muncul
    cy.url().should('include', '/login');
    cy.get('.bg-red-50')
      .should('be.visible')
      .invoke('text')
      .should('match', /salah|incorrect/i);
  });

  it('4. Positive Test — Login pelanggan valid membuka dashboard & dapat logout bersih (TCond-005)', () => {
    cy.visit('/login');

    cy.get('#email').clear().type('budi@gmail.com');
    cy.get('#password').clear().type('password123');
    cy.get('#submit-btn').click();

    // Assertion: berhasil masuk dashboard sebagai Budi Customer
    cy.url().should('include', '/customer/dashboard');
    cy.contains('h1', 'Your Dashboard').should('be.visible');
    cy.contains('Budi Customer').should('be.visible');

    // Akhiri dengan logout terverifikasi
    cy.contains('button', /LOGOUT/i).click();
    cy.url().should('eq', `${Cypress.config('baseUrl')}/`);
  });
});
