<?php
class ErrorController extends Controller
{
    public function galat(string $pesan): void
    {
        $this->render('error/galat', ['pesan' => $pesan, 'title' => 'Terjadi kendala']);
    }
}
