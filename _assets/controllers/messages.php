<?php
class Messages{
    public function __construct($twig,$mail) {
        $this->twig             = $twig;
        $this->route            = 'views/messages/';
        $this->machinery_models    = new MachineModelsModel();
        $this->machinery_oee       = new MachineOeeModel();

    }
    public function form_save(){
        if (preg_match('/GET/i', $_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route . 'form_save.html');
        }
    }

    public function screensaver(){
        if (preg_match('/GET/i', $_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route . 'screensaver.html');
        }
    }

    public function table_models(){
        $events =  $this->machinery_models->get_row_machinery($_POST['id']);
       echo json_encode($events);
    }
    public function draw_oee(){
        $event =  $this->machinery_oee->get_row_machinery($_POST['id']);
        echo json_encode($event);
    }
    public function delete_model(){

        if ($this->machinery_models->inactive_model($_POST['id'])) {
            echo true;
        }else{
            echo false;
        }
    }
    public function save_oee(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->machinery_oee->machinery_id     = $_POST['machinery_id'];
            $this->machinery_oee->oee              = $_POST['oee'];
            $this->machinery_oee->mix              = $_POST['mix'];
            $this->machinery_oee->adherence        = $_POST['adherence'];
            $this->machinery_oee->measurement_time = $_POST['time_add'];
            $this->machinery_oee->staff_user_id    = $_SESSION['dss_user'][0]['id'];
            if($this->machinery_oee->save_oee()){
                echo true;
            }else{
                echo false;
            }
        }
    }

    public function save_model(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->machinery_models->machinery_id  = $_POST['machinery_id'];
            $this->machinery_models->number_change = $_POST['number_change'];
            $this->machinery_models->time          = $_POST['time'];
            $this->machinery_models->model         = $_POST['model'];
            $this->machinery_models->staff_user_id =  $_SESSION['dss_user'][0]['id'];
            if($this->machinery_models->add_model()){
                echo true;
            }else{
                echo false;
            }
        }
    }

}


?>