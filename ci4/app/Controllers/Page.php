<?php
namespace App\Controllers;

class Page extends BaseController
{
    protected function renderPage(string $title, string $text)
    {
        return view('page/template', [
            'title'   => $title,
            'content' => $text,
        ]);
    }

    public function about()
    {
        return $this->renderPage('About', 'Ini halaman About. Di sini kamu bisa menampilkan informasi tentang situs.');
    }

    public function contact()
    {
        return $this->renderPage('Contact', 'Ini halaman Contact. Bisa diisi dengan alamat, telepon, atau form kontak.');
    }

    public function faqs()
    {
        return $this->renderPage('FAQ', 'Ini halaman FAQ. Cantumkan pertanyaan umum di sini.');
    }

    public function artikel()
    {
        return $this->renderPage('Artikel', 'Ini halaman Artikel. Menampilkan daftar artikel atau ringkasan.');
    }
}
