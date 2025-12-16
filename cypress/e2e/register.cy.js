/// <reference types="cypress" />
import 'cypress-file-upload';

describe('Register Flow', () => {

  const uniqueEmail = `user${Date.now()}@example.com`;
  const existingEmail = 'jackson@gmail.com'; // HARUS ada di DB
  const name = 'User';

  beforeEach(() => {
    cy.visit('http://localhost/project_pkpl/login.php');
    cy.contains('Registrasi').click();
  });

  // =====================================================
  // 1. Email Baru → HARUS SUKSES
  // =====================================================
  it('Register dengan email baru harus berhasil', () => {

    cy.get('#nama').type(name);
    cy.get('#email').type(uniqueEmail);
    cy.get('#password').type('Test1234');

    cy.get('#registerForm').submit();

    cy.contains('Pendaftaran Berhasil').should('be.visible');

    cy.wait(3500);
    cy.url().should('include', 'login.php');
  });

  // =====================================================
  // 2. Email sudah terdaftar → ALERT
  // =====================================================
  it('Email sudah terdaftar dan memunculkan alert error', () => {

    cy.get('#nama').type(name);
    cy.get('#email').type(existingEmail);
    cy.get('#password').type('abc12345');

    cy.on('window:alert', (msg) => {
      expect(msg).to.include('Email sudah terdaftar');
    });

    cy.get('#registerForm').submit();

    cy.url().should('include', 'login.php'); // kembali ke register tab halaman login
    cy.contains('Registrasi').click();
  });

  // =====================================================
  // 3. Format email salah → ALERT
  // =====================================================
  it('Format email salah dan memunculkan alert error', () => {

    cy.get('#nama').type(name);
    cy.get('#email').type('emailsalah@');
    cy.get('#password').type('Test1234');

    cy.on('window:alert', (msg) => {
      expect(msg).to.include('Format email tidak valid');
    });

    cy.get('#registerForm').submit();
  });

  // =====================================================
  // 4. Password < 8 karakter → ALERT
  // =====================================================
  it('Password kurang dari 8 karakter dan memunculkan alert error', () => {

    cy.get('#nama').type(name);
    cy.get('#email').type(uniqueEmail);
    cy.get('#password').type('Tst1');

    cy.on('window:alert', (msg) => {
      expect(msg).to.include('Password minimal 8 karakter');
    });

    cy.get('#registerForm').submit();
  });

  // =====================================================
  // 5. Password tidak mengandung huruf/angka → ALERT
  // =====================================================
  it('Password tanpa huruf atau angka dan memunculkan alert error', () => {

    // ---- Case 1: huruf saja ----
    cy.get('#nama').type(name);
    cy.get('#email').type(uniqueEmail);
    cy.get('#password').type('Password');

    cy.on('window:alert', (msg) => {
      expect(msg).to.include('Password harus mengandung huruf dan angka');
    });

    cy.get('#registerForm').submit();

    // muat ulang form
    // cy.contains('Registrasi').click();

    // ---- Case 2: angka saja ----
    // cy.get('#nama').type(name);
    // cy.get('#email').type(uniqueEmail + '3');
    // cy.get('#password').type('12345678');

    // cy.on('window:alert', (msg) => {
    //   expect(msg).to.include('Password harus mengandung huruf dan angka');
    // });

    // cy.get('#registerForm').submit();
  });

});
