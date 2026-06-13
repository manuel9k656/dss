<?php
class process{
    public function __construct($twig,$mail) {
        $this->twig               = $twig;
        $this->route              = 'views/process/';
        $this->machinery          = new MachineryModel();
        $this->module             = new ProcessLetterModuleModel();
        $this->indicator          = new ProcessLetterIndicatorModel();
        $this->letter_number_part = new ProcessLetterNumberPartModel();
        $this->letter             = new ProcessLetterModel();
        $this->letter_history     = new ProcessLetterHistoryModel();

    }
    public function number_part(){
        if (preg_match('/GET/i', $_SERVER['REQUEST_METHOD'])) {
            $number_parts =$this->letter_number_part->get_parts();
            $number_parts =array_reverse ($number_parts);
            echo $this->twig->render($this->route . 'number_part.html', compact('number_parts'));
        }
    }

    public function new_process(){
        if (preg_match('/GET/i', $_SERVER['REQUEST_METHOD'])) {
            $machinerys = $this->machinery->get_rows_process();
            $parts = new PartsModel;
            $number_parts = $parts->get_parts();
            $number_parts =array_reverse ($number_parts);
            echo $this->twig->render($this->route . 'new_process.html', compact('number_parts','machinerys'));
        }
    }
    public function get_modules(){
        $modules=$this->module->get_modules($_POST['id']);
        echo json_encode($modules);
    }
    public function get_np(){
        $parts = new PartsModel;
        $number_parts = $parts->get_parts($_POST['id']);
        echo '<pre>';
        var_dump($number_parts);
        die();
        echo $this->twig->render($this->route . 'modals/get_indicator.html', compact('number_parts'));
    }
    public function get_indicator(){
        $exist= $this->letter_number_part->exis_np($_POST['number_part_id'],$_POST['machinery_id']);
        if ($exist == false) {
            $indicators=$this->indicator->get_indicator($_POST['id']);
            $name= ucfirst($_POST['name']);
            echo $this->twig->render($this->route . 'modals/get_indicator.html', compact('indicators','name'));
        }else{
            $indicators=$this->letter_number_part->get_indicator_np($_POST['number_part_id'],$_POST['machinery_id'],$_POST['id']);
            $name= ucfirst($_POST['name']);
            echo $this->twig->render($this->route . 'modals/get_indicator_np_edit.html', compact('indicators','name'));
        }
    }
    public function exist_letter(){
        $letter=$this->letter->exist_letter($_POST['number_part_id'],$_POST['machinery_id']);
        echo json_encode($letter);
    }
    public function get_machinery_np(){
        $machinerys=$this->letter_number_part->get_machinery_np($_POST['id']);
        $response = json_encode($machinerys);
        echo $response;
    }
    public function get_modules_np(){
        $modules=$this->letter_number_part->get_modules_np($_POST['id'],$_POST['number_part']);
        $response = json_encode($modules);
        echo $response;
    }
    public function get_indicator_np(){
        $indicators=$this->letter_number_part->get_indicator_np($_POST['number_part_id'],$_POST['machinery_id'],$_POST['id']);

        $name= ucfirst($_POST['name']);
        echo $this->twig->render($this->route . 'modals/get_indicator_np.html', compact('indicators','name'));
    }
    public function formProcess(){
        try {
            $response = 0;
            $number_part_id =$_POST['number_part'];
            $machinery =$_POST['machinery'];
            $comment =$_POST['comment'];
            unset($_POST['number_part']);
            unset($_POST['machinery']);
            unset($_POST['comment']);
            $letter = $this->letter->add($number_part_id,$machinery,$comment);
            foreach ($_POST as $key => $indicator) {
                $this->letter_number_part->letter_id      = $letter;
                $this->letter_number_part->number_part_id = $number_part_id;
                $this->letter_number_part->indicator_id   = $key;
                $this->letter_number_part->value          = $indicator;
                $this->letter_number_part->insert_process_letter();
                ////////////historial de primera guardado
                $this->letter_history->letter_id      = $letter;
                $this->letter_history->number_part_id = $number_part_id;
                $this->letter_history->indicator_id   = $key;
                $this->letter_history->value          = $indicator;
                $this->letter_history->staff_user_id  = $_SESSION['dss_user'][0]['id'];
                $this->letter_history->comment        = "primera";
                $this->letter_history->number_history = 1;
                $this->letter_history->add();
            }
            echo json_encode($response);
        }catch (\Throwable $th) {
            $response = 1;
            echo json_encode($response);

        }
    }
    public function formProcessEdit(){

        try {
            $response = 0;
            $number_part_id =$_POST['number_part'];
            $machinery =$_POST['machinery'];
            $comment   =$_POST['comment'];
            $letter = $this->letter->get_row($number_part_id,$machinery);
            $this->letter->update($number_part_id,$machinery,$comment);
            $Oldletter = [];
            foreach ($letter as $item) {
                    $Oldletter[$item['indicator_id']] = $item['value'];
            }

            unset($_POST['number_part']);
            unset($_POST['machinery']);
            unset($_POST['comment']);
            $last_key = $this->letter_history->last_key($letter[0]['id']);
            $last_key = $last_key['last_key']+1;
            foreach ($_POST as $key => $indicator) {

                $compare = $Oldletter[$key];
                if ($compare !=$indicator ) {
                    // var_dump($compare);
                    // var_dump( $key);
                    // var_dump($indicator);
                    $this->letter_number_part->value          = $indicator;
                    $this->letter_number_part->number_part_id = $number_part_id;
                    $this->letter_number_part->indicator_id   = $key;
                    $this->letter_number_part->update_letter_number_part();
                }
                // $this->letter_number_part->letter_id      = $letter;
                // $this->letter_number_part->number_part_id = $number_part_id;
                // $this->letter_number_part->indicator_id   = $key;
                // $this->letter_number_part->value          = $indicator;
                //$this->letter_number_part->insert_process_letter();
                // ////////////historial de primera guardado
                $this->letter_history->letter_id      = $letter[0]['id'];
                $this->letter_history->number_part_id = $number_part_id;
                $this->letter_history->indicator_id   = $key;
                $this->letter_history->value          = $indicator;
                $this->letter_history->staff_user_id  = $_SESSION['dss_user'][0]['id'];
                $this->letter_history->comment        = "comment";
                $this->letter_history->number_history = $last_key;
                $this->letter_history->add();
            }
            echo json_encode($response);
        } catch (\Throwable $th) {
            $response = 1;
            echo json_encode($response);
        }
        

    }



}


?>