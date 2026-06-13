<?php
class Home{
    public function __construct($twig,$mail) {
        $this->twig = $twig;
        $this->route = 'views/home/';
       // $this->traffic           = new SystemTrafficModel(); para medir trafico de pagina, del dls
    }

    public function index() {
        echo $this->twig->render($this->route . 'index.html');
    }

    public function ShowNumberPartModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
        echo '<pre>';
        var_dump($_POST);
        die();
        } else {
        echo '<pre>';
        var_dump($_GET);
        die();
        }
    }
}
?>