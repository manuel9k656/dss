<?php
class Errors{
    public function __construct() {
        $loader = new \Twig\Loader\FilesystemLoader(VIEWS);
        $twig = new \Twig\Environment($loader, ['debug' => true,]);
        $twig->addExtension(new \Twig\Extension\DebugExtension());
        $this->twig = $twig;
    }
    public function fail() {
        echo 'Error';
    }

    public function get404() {
        echo $this->twig->render('layouts/404.html');
    }
}


?>