<?php

class timeout{
    private $twig;
    private $route;
    private $time_out;
    private $dss_users;
    private $departments;
    private $privileges_users;
    private $machinery;
    private $history;



    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->route                    = 'views/TimeOut/';
        $this->dss_users                = new UsersModel();
        $this->departments              = new DepartmentsModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->time_out                 = new TimeOutModel();
        $this->machinery                = new MachineryModel();
        $this->history                  = new HistoryModel();


    }

    public function time_out() {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'time_out.html');
        }
    }
    public function reporter_machin() {
        $from   = $_POST['from'] ?? false; // $from = isset($_POST['from']) ? $_POST['from'] : false ;
        $until  = $_POST['until'] ?? false;
        $machinery_id  = $_POST['machinery_id'] ?? false;
        $machinery = $this->machinery->get_rows();
        echo $this->twig->render($this->route . 'reporter.html',compact('machinery','from','until','machinery_id'));
    }
    public function addRegisterModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $machinery = $this->machinery->get_rows();
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/addRegisterModal.html',compact('machinery', 'users'));
        }
    }

    public function EditRegisterModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $register = $this->time_out->get_time_out($_POST['id']);
            $machinery = $this->machinery->get_rows();
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/EditRegisterModal.html',compact('machinery', 'users', 'register'));
        }
    }
    public function add_register(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $this->time_out->machinery_id   = $_POST['machinery_id'];
            $this->time_out->date           = $_POST['date'];
            $this->time_out->start          = $_POST['date'].' '.$_POST['start'];
            $this->time_out->finish         = $_POST['date'].' '.$_POST['finish'];
            $this->time_out->responsable_id = $_POST['responsable_id'];
            $this->time_out->description    = $_POST['description'];
            $this->time_out->add_user_id    = $_POST['add_user_id'];
            $start_time = strtotime($this->time_out->start);
            $finish_time = strtotime($this->time_out->finish);
            if ($start_time > $finish_time) {
                $this->time_out->finish = date('Y-m-d H:i:s', strtotime($this->time_out->finish) + 86400); // Añadir 86400 segundos (1 día)
            }
            if($this->time_out->add_time_out()){
                $response = 0;
            }
            echo json_encode($response);
        }
    }
    public function edit_register(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $old_register =$this->time_out->get_row($_POST['id']);
            $this->compare_and_save_changes('dss_time_out', $old_register, $_POST, $_SESSION['dss_user'][0]['id'],'modificacion de registro');
            $this->time_out->machinery_id   = $_POST['machinery_id'];
            $this->time_out->date           = $_POST['date'];
            $this->time_out->start          = $_POST['date'].' '.$_POST['start'];
            $this->time_out->finish         = $_POST['date'].' '.$_POST['finish'];
            $this->time_out->responsable_id = $_POST['responsable_id'];
            $this->time_out->description    = $_POST['description'];
            $this->time_out->add_user_id    = $_POST['add_user_id'];
            $this->time_out->id             = $_POST['id'];
            $start_time = strtotime($this->time_out->start);
            $finish_time = strtotime($this->time_out->finish);
            if ($start_time > $finish_time) {
                $this->time_out->finish = date('Y-m-d H:i:s', strtotime($this->time_out->finish) + 86400); // Añadir 86400 segundos (1 día)
            }
            if($this->time_out->update_time_out()){
                $response=0;
            }
            echo json_encode($response);
        }
    }
    function DeleteRegister(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $response = 1;
            $old_register =$this->time_out->get_row($_POST['id']);
            $this->compare_and_save_changes('dss_time_out', $old_register, $_POST, $_SESSION['dss_user'][0]['id'],'Desactivacion de registro');
            $this->time_out->id = $_POST['id'];
            if ($this->time_out->delete_time_out($_POST['id'])) {
                $response = 0;
            }
            echo json_encode($response);
        }
    }
    public function timeout_table(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            if ($timeouts = $this->time_out->get_all_time_outs()) {
                foreach ($timeouts as $timeout) {
                    $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if (in_array(70, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" onClick="EditRegisterModal(\''. $timeout['id'] .'\' )" ><i class=" far fa-edit"></i> Editar</a>';
                        }
                        if (in_array(71, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" onClick="DeleteRegister(\''. $timeout['id'] .'\' )"><i class=" text-danger far fa-times-circle"></i> Eliminar Registro</a>';
                        }
                        $options.='
                        </div>
                    </div>';

                    $data[] = array(
                        'id'                    => $timeout['id'],
                        'machinery_id'          => $timeout['machinery_id'],
                        'machinery_description' => $timeout['machinery_description'],
                        'date'                  => $timeout['date'],
                        'start'                 => $timeout['start_time'] ,
                        'finish'                => $timeout['finish_time'],
                        'responsable_id'        => $timeout['responsable_id'],
                        'responsable'           => $timeout['responsable'],
                        'description'           => ucfirst($timeout['description']),
                        'date_added'            => $timeout['date_added'],
                        'add_user_id'           => $timeout['add_user_id'],
                        'register'              => $timeout['register'],
                        'time_out'              => $timeout['time_out'],
                        'actions'               => $options
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function reporter_time(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [];
            if ($timeouts = $this->time_out->reporter_machin($_POST['from'],$_POST['until'],$_POST['machinery_id'])) {
                foreach ($timeouts as $timeout) {
                    $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if (in_array(70, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" onClick="EditRegisterModal(\''. $timeout['id'] .'\' )" ><i class=" far fa-edit"></i> Editar</a>';
                        }
                        if (in_array(71, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" onClick="DeleteRegister(\''. $timeout['id'] .'\' )"><i class=" text-danger far fa-times-circle"></i> Eliminar Registro</a>';
                        }
                        $options.='
                        </div>
                    </div>';

                    $data[] = array(
                        'id'                    => $timeout['id'],
                        'machinery_id'          => $timeout['machinery_id'],
                        'machinery_description' => $timeout['machinery_description'],
                        'date'                  => $timeout['date'],
                        'start'                 => $timeout['start_time'] ,
                        'finish'                => $timeout['finish_time'],
                        'responsable_id'        => $timeout['responsable_id'],
                        'responsable'           => $timeout['responsable'],
                        'description'           => ucfirst($timeout['description']),
                        'date_added'            => $timeout['date_added'],
                        'add_user_id'           => $timeout['add_user_id'],
                        'register'              => $timeout['register'],
                        'time_out'              => $timeout['time_out'],
                        'actions'               => $options
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    private function compare_and_save_changes($table_name, $old_register, $new_register, $user_id, $comment) {
        $changes = [];
        foreach ($old_register as $field => $old_value) {
            if (isset($new_register[$field])) {
                $new_value = $new_register[$field];
                // Convertir a formato común si es necesario (e.g., formato de hora)
                if ($field == 'start' || $field == 'finish') {
                    $old_value = substr($old_value, 11, 5); // Extraer solo la hora
                }
                if ($old_value != $new_value) {
                    $changes[] = [
                        'table_name'    => $table_name,
                        'row'           => $old_register['id'],
                        'field'         => $field,
                        'old'           => $old_value,
                        'new'           => $new_value,
                        'staff_user_id' => $user_id,
                        'comment'       => $comment,
                    ];
                }
            }
        }
        foreach ($changes as $change) {
            $this->history->add_history($change);
        }
    }



}
?>

