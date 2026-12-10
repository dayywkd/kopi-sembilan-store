// ***********************************************************
// Support file global untuk suite Cypress E2E Toko Kopi Sembilan.
// Dijalankan otomatis sebelum setiap spec file di cypress/e2e/.
// ***********************************************************

Cypress.Commands.add('setLocalCartItem', (item) => {
  cy.window().then((win) => {
    const cart = [item];
    win.localStorage.setItem('cart', JSON.stringify(cart));
  });
});
