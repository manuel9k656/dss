<?php
class Prototype{
    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->route                    = 'views/prototype/';
        $this->dss_users                = new UsersModel();
        $this->departments              = new DepartmentsModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->new_prototype            = new NewPrototypeModel();
        $this->new_prototype_activities = new NewPrototypeActivitiesModel();
        $this->new_prototype_master     = new NewPrototypeMasterModel();
        $this->new_prototype_history    = new NewPrototypeHistoryModel();
    }
    public function prototypes($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'prototypes.html', compact('result'));
        }
    }
    public function new_prototype($result=false) {
        if (preg_match('/GET/i', $_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route . 'new_prototype.html', compact('result'));
        }else{
            $items= $this->new_prototype ->get_rows_active();
            $priority = Count($items)+1;
            $this->new_prototype->number_part              = $_POST['number_part'] ?? NULL;
            $this->new_prototype->client                   = $_POST['client']      ?? NULL ;
            $this->new_prototype->priority                 = $priority   ?? NULL ;
            $this->new_prototype->Internal_measures_width  = $_POST['Internal_measures_width']     ?? NULL ;
            $this->new_prototype->Internal_measures_length = $_POST['Internal_measures_length']     ?? NULL ;
            $this->new_prototype->Internal_measures_high   = $_POST['Internal_measures_high']     ?? NULL ;
            $this->new_prototype->assemble                 = $_POST['assemble']     ?? NULL ;
            $this->new_prototype->resistance               = $_POST['resistance']  ?? NULL ;
            $this->new_prototype->flute                    = $_POST['flute']       ?? NULL ;
            $this->new_prototype->special                  = $_POST['special']     ?? NULL ;
            $this->new_prototype->volume                   = $_POST['volume']     ?? NULL ;
            $this->new_prototype->comments                 = $_POST['comments']    ?? NULL ;
            $this->new_prototype->date_promise             = $_POST['date_promise']?? NULL ;
            if($prototype=$this->new_prototype->add()){
                if($_FILES['image']['name'] != ''){
                    if (self::save_master($prototype)) {    
                        echo 0;
                    }else{
                        echo '<pre>';
                        var_dump(error_get_last());
                        die();
                    }
                }else{
                    echo 0;
                }
            }else{
                error_log('Este es un mensaje de error.', 0, 'errores.log');
            }
        }
    }
    public function save_master($prototype=false){
        $prototype_master=$this->new_prototype_master ->add($prototype);
        $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $name=$prototype_master.'.'.$extension;

        $target_path = '/var/www/html/dss_new_prototype/';
        $target_file = $target_path . basename($name);
        if( move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $this->new_prototype_master->update_name($name,$prototype_master);
            return true;
         }else{
            echo '<pre>';
            var_dump(error_get_last());
            die();
         }
    }
    public function prototype_table (){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_prototype ->get_rows_active();
            $data = [];
            foreach ($items as $key => $item) {
                $date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date1 = $item['date_promise'];
                $diff = (strtotime($date1) - strtotime($today));
                $days = floor($diff/(60*60*24) );
                $countdown = "   $days días "  ;
                $porcent=  0;
                if ($item['activities'] != 0) {
                    $porcent= round(($item['complete']*100)/ ($item['activities']-$item['cancel']),2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                if (in_array(54, $_SESSION['privileges_dss'])) {
                    $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#AssigntasksModal" data-id="'.$item['id'].'"><i class=" text-success fas fa-list-ol"></i> Tareas</a>';
                }
                if (in_array(55, $_SESSION['privileges_dss'])) {
                    $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#EditPartModal" data-id="'.$item['id'].'"><i class="  fas fa-edit"></i> Editar Parte</a>';
                }
                if (in_array(56, $_SESSION['privileges_dss'])) {
                    $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#UploadMasterModal" data-id="'.$item['id'].'" data-manager="0"><i class=" text-dark fas fa-upload"></i> Subir Master</a>
                                <a class="dropdown-item" data-toggle="modal" data-target="#DeleteMasterModal" data-id="'.$item['id'].'"><i class=" text-danger fas fa-chevron-down"></i> Eliminar Master</a>
                                <a class="dropdown-item" data-toggle="modal" data-target="#CancelPartModal" data-id="'.$item['id'].'"><i class=" text-danger fas fa-ban"></i> Cancelar Muestra</a>';
                }
                $options.='</div>
                    </div>';

                if ($countdown <= 5 and $countdown > 0) {
                    $date_promise = '<span class="fas fa-exclamation ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;
                }elseif ($countdown <= 0) {
                    $date_promise = '<span class="fas fa-times ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;

                }else{
                    $date_promise = $item['date_promise'].' <br>'.$countdown;
                }
                if ($item['master_exist'] == null) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span> <p><span >';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span> <p><span >';
                }

                $data[]=array(
                    'id'                => $item['id'],
                    'number_part_id'    => $item['id'],
                    'number_part'       => $number_part,
                    'client'            => $item['client'],
                    'priority'          => $item['priority'],
                    'date_added'        => $date_added,
                    'date_promise'      => $date_promise,
                    'item_date_promise' => $item['date_promise'],
                    'today'             => $today,
                    'progress'          => $progress,
                    'changes'         => $item['changes'],
                    'options'           => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function prototype_finish_table (){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_prototype ->get_rows_finish();
            $data = [];
            foreach ($items as $key => $item){
                $date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date1 = $item['date_promise'];
                $diff = (strtotime($date1) - strtotime($today));
                $days = floor($diff/(60*60*24));
                $countdown = "   $days días "  ;
                $porcent=  0;
                if ($item['activities'] != 0) {
                    $porcent= round(($item['complete']*100)/ ($item['activities']-$item['cancel']),2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';

                $options.='</div>
                    </div>';

                if ($countdown <= 5 and $countdown > 0) {
                    $date_promise = '<span class="fas fa-exclamation ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;
                }elseif ($countdown <= 0) {
                    $date_promise = '<span class="fas fa-times ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;

                }else{
                    $date_promise = $item['date_promise'].' <br>'.$countdown;
                }
                if ($item['master_exist'] == null) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span> <p><span >';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span> <p><span >';
                }

                $data[]=array(
                    'id'                => $item['id'],
                    'number_part_id'    => $item['id'],
                    'number_part'       => $number_part,
                    'client'            => $item['client'],
                    'priority'          => $item['priority'],
                    'date_added'        => $date_added,
                    'date_promise'      => $date_promise,
                    'item_date_promise' => $item['date_promise'],
                    'today'             => $today,
                    'progress'          => $progress,
                    'changes'           => $item['changes'],
                    'date_last'           => $item['date_last'],
                    'options'           => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function prototype_cancel_table (){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_prototype ->get_rows_canceled();
            $data = [];
            foreach ($items as $key => $item) {
                $date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date1 = $item['date_promise'];
                $diff = (strtotime($date1) - strtotime($today));
                $days = floor($diff/(60*60*24) );
                $countdown = "   $days días "  ;
                $porcent=  0;
                if ($item['activities'] != 0) {
                    $porcent= round(($item['complete']*100)/ ($item['activities']-$item['cancel']),2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                $options.='</div>
                    </div>';

                if ($countdown <= 5 and $countdown > 0) {
                    $date_promise = '<span class="fas fa-exclamation ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;
                }elseif ($countdown <= 0) {
                    $date_promise = '<span class="fas fa-times ball fa-2x text-warning"> </span>'.$item['date_promise'].' <br>'.$countdown;

                }else{
                    $date_promise = $item['date_promise'].' <br>'.$countdown;
                }
                if ($item['master_exist'] == null) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span> <p><span >';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span> <p><span >';
                }

                $data[]=array(
                    'id'                => $item['id'],
                    'number_part_id'    => $item['id'],
                    'number_part'       => $number_part,
                    'client'            => $item['client'],
                    'priority'          => $item['priority'],
                    'date_added'        => $date_added,
                    'date_promise'      => $date_promise,
                    'item_date_promise' => $item['date_promise'],
                    'today'             => $today,
                    'progress'          => $progress,
                    'changes'         => $item['changes'],
                    'options'           => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function get_list_new_prototype(){
        $activities = $this->new_prototype_activities->get_rows_part($_POST['id']);
        $counter=0;
        $master =null;
        $timeout='Espera';
        $master ='';
        $options ='opciones ';
        foreach ($activities as $key => $activity) {
            if ($activity['data_start']!=null) {
                $date1 = new DateTime($activity['data_start']);
                $date2 = new DateTime("now");
                if ($activity['date_pass']!=null) {
                    $date2 = new DateTime($activity['date_pass']);
                }
                $diff = $date1->diff($date2);
                $timeout =$diff->d." "."dias"."<br> ".$diff->h." "."horas"."<br> ".$diff->i." ". "min".'';
            }
            $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
            $options='<div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-list"></i>
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
            if ($activity['status']== 0) { /////si esta incompleta
                if ($activity['department_asignament'] == $_SESSION['dss_user']['0']['department_id'] or  $_SESSION['dss_user']['0']['id']==13 or $_SESSION['dss_user']['0']['id']==70 or $_SESSION['dss_user']['0']['id']==24) {//////si es del mismo departamento
                    //////comentar una actividad
                    $options .= '<a class="dropdown-item"  data-toggle="modal" data-target="#CommentTaskModal" data-id="'.$activity['id'].'"><i class="far fa-comment "></i> Comentar</a>';
                    ///////////////finalizar actividad
                    $options .= $end_task;
                }

            }
            if (in_array(46, $_SESSION['privileges_dss'])) {//////cancelar actividad
                $options .= '
                <a class="dropdown-item" data-toggle="modal" data-target="#CancelTaskModal" data-id="'.$activity['id'].'"> <i class="fas fa-ban text-danger" ></i> Cancelar</a>';
            }
            $options.='
                    </div>
                </div>';
            echo $this->twig->render($this->route . 'modals/get_list_new_prototype.html', compact('activity','counter','timeout','master','options'));
            $counter++;
        }
    }


    public function showMasterModal() {
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $manager=$_POST["manager"];
            $masters=$_POST["id"];
            if ($_POST["manager"]==0) {
                $masters=$this->new_prototype_master->get_rows($_POST["id"]);
            }
            echo $this->twig->render($this->route . 'modals/show_master_modal.html', compact('masters','manager'));
        }
    }

    public function UploadMasterModal() {
        $id=$_POST['id'];
        $manager=$_POST['manager'];
        echo $this->twig->render($this->route . 'modals/UploadMasterModal.html', compact('id','manager'));
    }
    public function upload_master() {
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            self::save_master($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'prototypes/upload-success');
            exit();
        }
    }
    public function DeleteMasterModal() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $masters=$this->new_prototype_master->get_rows($_POST["id"]);
            echo $this->twig->render($this->route . 'modals/DeleteMasterModal.html', compact('masters'));
        }
    }
    function delete_master(){
        $id=$_POST['id'];
        if ( $this->new_prototype_master->change_status($id)) {
            echo 0;
        }else{
            echo 1;
        }
    }
    public function EditPartModal() {
        $id=$_POST['id'];
        $part=$this->new_prototype->get_row($id);
        $resistances = [0,26,29,32,40,42,44,48,51,61,71,125,150,175,200,250,275,350,400,450,500];
        echo $this->twig->render($this->route . 'modals/EditPartModal.html', compact('part','resistances'));
    }

    public function edit_part(){
        $part=$this->new_prototype->get_row($_POST['id']);
        foreach ($_POST as $key => $name) {
            $part_compare =  $part[$key];
            $key_compare=['Internal_measures_width','resistance', 'Internal_measures_length', 'Internal_measures_high', 'resistance', 'volume'];
            if (in_array($key, $key_compare)) {
                $name =floatval($name);
                $part_compare =floatval($part_compare);
            }
            if ($name !=$part_compare) {
                var_dump('diferentes');
                $this->new_prototype->update($_POST['id'],$key,$name);
                $this->new_prototype_history->add($_POST['id'],$key,$part_compare,$name,$_SESSION['dss_user'][0]['id'],'coment');

            }
        }
        header('Location:'. APP_NAME . CONTROLLER .'prototypes');
        exit();
    }
    public function PartDetailsModal() {
        $part=$this->new_prototype->get_row($_POST['id']);
        $changes =$this->new_prototype_history->get_row_number_part($_POST['id']);
        echo $this->twig->render($this->route . 'modals/PartDetailsModal.html', compact('part','changes'));
    }

    public function AssigntasksModal() {
        $id=$_POST['id'];
        $tasks= $this->new_prototype_activities->get_rows_part($_POST['id']);
        $exist = $tasks != null ? 1 : 0;
        echo $this->twig->render($this->route . 'modals/AssigntasksModal.html', compact('id','exist'));
    }
    public function add_task(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $counter = (isset($_REQUEST['counter'])) ? $_REQUEST['counter'] : 0 ;
            $users = $this->dss_users->get_rows();
            $departments=$this->departments->get_rows();
            echo $this->twig->render($this->route . 'modals/add_task.html',compact('counter','users','departments'));
        }
    }

    public function add_tasks_defautl(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $counter = (isset($_POST['counter'])) ? $_POST['counter'] : 0 ;
            $users = $this->dss_users->get_rows();
            $departments=$this->departments->get_rows();
            $tasks= $this->new_prototype_activities->get_rows_part($_POST['id']);

            if ($tasks== null ) {
                $tasks = [
                    [
                        'description'=>'Creacion de Muestra',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                    ],
                    [
                        'description'=>'Entrega de Muestra',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                    ],
                ];
            }
            foreach ($tasks as $key => $task) {
                $description          =$task['description'];
                $asignament_users     =$task['asignament_users'];
                $department_asignament=$task['department_asignament'];
                echo $this->twig->render($this->route . 'modals/add_task.html',compact('counter','users','description','asignament_users','department_asignament','departments','task'));
            }

        }
    }

    public function save_task(){
        if ($_POST['exist'] == 1) {
            $this->new_prototype_activities->delete_all($_POST['number_part_id']);
        }
        $counter=1;
        $date_start= date('Y/m/d H:i:S');
        foreach ($_POST['description'] as $key => $secuence) {
            $this->new_prototype_activities->new_part_id          = $_POST['new_part_id'];
            $this->new_prototype_activities->secuence             = $counter;
            $this->new_prototype_activities->description          = strtolower($_POST['description'][$key]);
            $this->new_prototype_activities->department_asignament= $_POST['department_asignament'][$key];
            $this->new_prototype_activities->asignament_users     = $_POST['asignament_users'][$key];
            if ($counter ==1) {
                $this->new_prototype_activities->data_start     = $date_start;
            }else{
                $this->new_prototype_activities->data_start     = null;
            }
            $this->new_prototype_activities->add();
            $counter++;
        }
        header('Location:'. APP_NAME . CONTROLLER .'prototypes');
        die();
    }

    public function CheckTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_prototype_activities->get_row($_POST['id']);;
            $pass='pass';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
        }
    }

    public function finish_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data_start = date('Y-m-d H:i:s');
            $secuence=($_POST['secuence']+1);
            $next_activity =  $this->new_prototype_activities->next_activity($secuence, $_POST['new_part_id']);
            $this->new_prototype_activities->comment   = $_POST['comment'];
            $this->new_prototype_activities->user_pass = $_SESSION['dss_user'][0]['id'];
            $this->new_prototype_activities->id        = $_POST['id'];
            if ($this->new_prototype_activities->finish_task()){
                if ($this->new_prototype_activities->start_new($next_activity['id'])) {
                    header('Location:'. APP_NAME . CONTROLLER .'prototypes/finish_task');
                    exit();
                }else{
                    echo '<pre>';
                    var_dump('error siguiente actividad');
                    die();
                }
            }else{
                echo '<pre>';
                var_dump('Error');
                die();
            }
        }
    }
    public function CancelTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_prototype_activities->get_row($_POST['id']);
            $pass='cancel';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
        }
    }
    public function CommentTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_prototype_activities->get_row($_POST['id']);
            $pass='comment';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
            }
    }

    public function cancel_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            if ($_POST['comment'] != null) {
                $this->new_prototype_activities->comment = $_POST['comment'].' || ' .$_POST['comment_new'] ;
            }else{
                $this->new_prototype_activities->comment = $_POST['comment_new'] ;
            }
            $this->new_prototype_activities->id = $id;
            if ($this->new_prototype_activities->cancel_task()){
                header('Location:'. APP_NAME . CONTROLLER .'prototypes/cancel_task');
                    exit();
            }else{
                echo '<pre>';
                var_dump('Error');
                die();
            }
        }
    }
    public function comment_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            if ($_POST['comment'] != null) {
                $this->new_prototype_activities->comment = $_POST['comment'].' || ' .$_POST['comment_new'] ;
            }else{
                $this->new_prototype_activities->comment = $_POST['comment_new'] ;
            }
            $this->new_prototype_activities->id = $id;
            if ($this->new_prototype_activities->comment_task()){
                header('Location:'. APP_NAME . CONTROLLER .'prototypes/cancel_task');
                exit();
            }else{
                echo '<pre>';
                var_dump('Error');
                die();
            }
        }
    }
    public function CancelPartModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/CancelPartModal.html', compact('id'));
    }
    public function cancel_part(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_prototype->cancel_part($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'prototypes/cancel_task');
            exit();
        }
    }
    public function priorityModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $items= $this->new_prototype ->get_rows_active();
            usort($items, function($a, $b) {
                return $a['priority'] <=> $b['priority'];
            });
            echo $this->twig->render($this->route.'modals/PriorityModal.html', compact('items'));
        }
    }
    public function form_priority(){
        foreach ($_POST['id'] as $key => $id) {
            $this->new_prototype->priority = $_POST['priority'][$key];
            $this->new_prototype->id       = $id;
            $this->new_prototype->form_priority();
            $this->new_prototype_history->add($id,'priority',$_POST['priority_old'][$key],$_POST['priority'][$key],$_SESSION['dss_user'][0]['id'],'coment');
        }
        echo 0;
    }



    public function prototype_history_table (){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $items= $this->new_prototype_history->get_rows();
            $data = [];
            foreach ($items as $key => $item) {
                $data[]=array(
                    'id'          => $item['id'],
                    'number_part' => $item['number_part'],
                    'field'       => $item['field'],
                    'old'         => $item['old'],
                    'new'         => $item['new'],
                    'staff_user'  => $item['staff_user'],
                    'date_added'  => $item['date_added'],
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

}