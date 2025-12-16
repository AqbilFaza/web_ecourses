// ***********************************************
// This example commands.js shows you how to
// create various custom commands and overwrite
// existing commands.
//
// For more comprehensive examples of custom
// commands please read more here:
// https://on.cypress.io/custom-commands
// ***********************************************
//
//
// -- This is a parent command --
// Cypress.Commands.add('login', (email, password) => { ... })
//
//
// -- This is a child command --
// Cypress.Commands.add('drag', { prevSubject: 'element'}, (subject, options) => { ... })
//
//
// -- This is a dual command --
// Cypress.Commands.add('dismiss', { prevSubject: 'optional'}, (subject, options) => { ... })
//
//
// -- This will overwrite an existing command --
// Cypress.Commands.overwrite('visit', (originalFn, url, options) => { ... })

// cypress/support/commands.js

Cypress.Commands.add('login', (email = 'jackson@gmail.com', password = 'abc12345') => {
  // buka halaman login
  cy.visit('http://localhost/project_pkpl/login.php');

  // intercept AJAX login request untuk menunggu response
  cy.intercept('POST', 'http://localhost/project_pkpl/cek_login.php').as('cekLogin');

  // isi form login
  cy.get('#login_email').clear().type(email);
  cy.get('#login_password').clear().type(password);

  // submit form
  cy.get('#loginForm').submit();

  // tunggu respons AJAX dan pastikan status success
  cy.wait('@cekLogin').its('response.body.status').should('equal', 'success');

  // setelah sukses, aplikasi meng-redirect ke index.php — pastikan redirect terjadi
  cy.location('pathname', { timeout: 8000 }).should('include', 'index.php');
});
