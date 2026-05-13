<?php

class HomeController extends Controller {
    public function index() {
        $data['judul'] = 'Halaman Utama';
        $this->view('home/index', $data);
    }
}