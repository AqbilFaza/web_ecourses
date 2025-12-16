/// <reference types="cypress" />
import 'cypress-file-upload';

describe('Tambah Data - Skenario Validasi', () => {
  beforeEach(() => {
    cy.login('jackson@gmail.com', 'abc12345');
  });

  // =====================================================
  // 1. Semua input valid → insert berhasil
  // =====================================================
  it('Semua input valid', () => {
    cy.visit('http://localhost/project_pkpl/create.php');

    cy.get('#nama').clear().type('Budi Santoso');
    cy.get('#sekolah').clear().type('SMAN 1 Bandung');
    cy.get('#jurusan').select('IPA');
    cy.get('#no_hp').clear().type('081234567890');
    cy.get('#alamat').clear().type('Jl. Merdeka No.10');

    cy.get('#foto').attachFile('foto.png');

    cy.get('form#formPendaftaran').submit();

    cy.location('pathname', { timeout: 8000 }).should('include', 'index.php');

    cy.contains('Budi Santoso').should('be.visible');
  });

  // =====================================================
  // 2. No HP < 10 digit → error
  // =====================================================
  it('No HP kurang dari 10 digit → muncul error "Minimal 10 digit"', () => {
    cy.visit('/create.php');

    cy.get('#nama').clear().type('Sinta');
    cy.get('#sekolah').clear().type('SMK Test');
    cy.get('#jurusan').select('IPA');
    cy.get('#no_hp').clear().type('08123'); // kurang
    cy.get('#alamat').clear().type('Alamat contoh');

    cy.get('#foto').attachFile('foto.png');

    cy.get('form#formPendaftaran').submit();

    cy.get('#err_no_hp').should('be.visible').and('contain.text', 'Minimal 10 digit');

    cy.location('pathname').should('include', 'create.php');
  });

  // =====================================================
  // 3. Jurusan kosong → error validasi
  // =====================================================
  it('Jurusan kosong → muncul error "Jurusan wajib diisi"', () => {
    cy.visit('/create.php');

    cy.get('#nama').clear().type('Dewi');
    cy.get('#sekolah').clear().type('SMK Contoh');
    // tidak memilih jurusan: pilih option kosong
    cy.get('#jurusan').select(''); 
    cy.get('#no_hp').clear().type('081234567890');
    cy.get('#alamat').clear().type('Alamat contoh');

    cy.get('#foto').attachFile('foto.png');

    cy.get('form#formPendaftaran').submit();

    cy.get('#err_jurusan').should('be.visible').and('contain.text', 'Jurusan wajib diisi');
    cy.location('pathname').should('include', 'create.php');
  });

  // =====================================================
  // 4. Foto tidak diupload → error
  // =====================================================
  it('Foto tidak diupload → muncul error "Foto wajib diupload"', () => {
    cy.visit('/create.php');

    cy.get('#nama').clear().type('Rian');
    cy.get('#sekolah').clear().type('SMAN 2');
    cy.get('#jurusan').select('IPS');
    cy.get('#no_hp').clear().type('081234567890');
    cy.get('#alamat').clear().type('Alamat contoh');

    // TIDAK upload foto

    cy.get('form#formPendaftaran').submit();

    cy.get('#err_foto').should('be.visible').and('contain.text', 'Foto wajib diupload');
    cy.location('pathname').should('include', 'create.php');
  });

});
