/// <reference types="cypress" />

describe('Login Flow (E2E)', () => {
  const testEmail = 'jackson@gmail.com';
  const testPass = 'abc12345';

  before(() => {
  });

  it('Login sukses', () => {
    cy.visit('http://localhost/project_pkpl/login.php');
    cy.get('#login_email').type(testEmail);
    cy.get('#login_password').type(testPass);
    cy.get('#loginForm').submit();

    cy.url({ timeout: 5000 }).should('include', 'index.php');

    cy.contains('Keluar').should('be.visible');
  });

  it('Login gagal: password salah', () => {
    cy.visit('http://localhost/project_pkpl/login.php');
    cy.get('#login_email').type(testEmail);
    cy.get('#login_password').type('WrongPass!');
    cy.get('#loginForm').submit();

    cy.get('#error_login_password').should('contain.text', 'Password salah');
  });
});
