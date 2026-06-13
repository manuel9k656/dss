<?php
class Clickup{
    private $twig;
    private $route;
    private $dss_users;
    private $departments;
    private $privileges_users;
    private $new_part;
    private $new_part_master;
    private $new_part_relation;
    private $new_part_activities;
    private $new_part_history;
    private $parts_description;
    private $new_part_master_desing;
    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->route                    = 'views/clickup/';
        $this->dss_users                = new UsersModel();
        $this->departments              = new DepartmentsModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->new_part                 = new NewPartModel();
        $this->new_part_master          = new NewPartMasterModel();
        $this->new_part_relation        = new NewPartRelationsModel();
        $this->new_part_activities      = new NewPartActivitiesModel();
        $this->new_part_history         = new NewPartHistoryModel();
        $this->parts_description        = new PartDescriptionsModel();
        $this->new_part_master_desing   = new NewPartMasterDesingnModel();

    }
    public function follow_up($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'follow_up.html', compact('result'));
        }
    }
    public function graph($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'graph.html', compact('result'));
        }
    }
    public function new_part($result=false) {
        //echo $this->twig->render($this->route . 'new_part.html', compact('result'));

        if ($_SESSION['dss_user'][0]['id']==13) {
            echo $this->twig->render($this->route . 'new_part2.html', compact('result'));
        }else{
            echo $this->twig->render($this->route . 'new_part.html', compact('result'));
        }
    }
    public function add_form_element($result=false) {
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            if ($_POST['selectedValue']== 0) {
                echo $this->twig->render($this->route . 'modals/AddPartForm.html');
            }
            if ($_POST['selectedValue']== 1) {
                echo $this->twig->render($this->route . 'modals/AddComodityForm.html');
            }
            if ($_POST['selectedValue']== 2) {
                echo $this->twig->render($this->route . 'modals/AddSetForm.html');
            }
        }
    }
    public function addPartSet() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route . 'modals/addPartSet.html');
        }
    }
    public function addComoditySet() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route . 'modals/addComoditySet.html');
        }
    }
    public function task_pending($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'task_pending.html', compact('result'));
        }
    }
    public function calendar($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'calendar.html', compact('result'));
        }
    }
    public function AssigntasksModal() {
        $id=$_POST['id'];
        $tasks= $this->new_part_activities->get_rows_part($_POST['id']);
        $exist = $tasks != null ? 1 : 0;
        echo $this->twig->render($this->route . 'modals/AssigntasksModal.html', compact('id','exist'));
    }
    public function EditPartModal() {
        $id=$_POST['id'];
        $part=$this->new_part->get_row($id);
        $resistances = [0,26,29,32,40,42,44,48,51,55,61,71,125,150,175,200,250,275,350,400,450,500];
        echo $this->twig->render($this->route . 'modals/EditPartModal.html', compact('part','resistances'));
    }

    public function UploadMasterModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/UploadMasterModal.html', compact('id'));
    }
    public function UploadMasterActivityModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/UploadMasterActivityModal.html', compact('id'));
    }
    public function DeleteMasterModal() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $masters=$this->new_part_master->get_rows($_POST["id"]);
            echo $this->twig->render($this->route . 'modals/DeleteMasterModal.html', compact('masters'));
        }
    }
    public function CancelPartModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/CancelPartModal.html', compact('id'));
    }

    public function reopenmodal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/reopenmodal.html', compact('id'));
    }
    public function cancel_part(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_part->cancel_part($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'follow_up/cancel_task');
            exit();
        }
    }

    public function reopen_part(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_part->reopen_part($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'follow_up/cancel_task');
            exit();
        }
    }

    public function OnHoldPartModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/HoldPartModal.html', compact('id'));
    }

    public function on_hold_part(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_part->on_hold_part($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'follow_up/on_hold_order');
            exit();
        }
    }

    public function OpenPartModal() {
        $id=$_POST['id'];
        echo $this->twig->render($this->route . 'modals/OpenPartModal.html', compact('id'));
    }
    public function open_part(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_part->open_part($_POST['id']);
            header('Location:'. APP_NAME . CONTROLLER .'follow_up');
            exit();
        }
    }
    public function showMasterModal() {
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $masters=$this->new_part_master->get_rows($_POST["id"]);
            echo $this->twig->render($this->route . 'modals/show_master_modal.html', compact('masters'));
        }
    }
    public function showActivityMasterModal() {
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $masters=$this->new_part_master_desing->get_rows($_POST["id"]);
            echo $this->twig->render($this->route . 'modals/showActivityMasterModal.html', compact('id','masters'));
        }
    }
    public function CancelTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_part_activities->get_row($_POST['id']);
            $pass='cancel';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
        }
    }
    public function add_task(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $counter = (isset($_REQUEST['counter'])) ? $_REQUEST['counter'] : 0 ;
            $users = $this->dss_users->get_rows();
            $departments=$this->departments->get_rows();
            echo $this->twig->render($this->route . 'modals/add_task.html',compact('counter','users','departments'));
        }
    }
    public function CheckTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_part_activities->get_row($_POST['id']);
            $pass='pass';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
        }
    }
    public function CommentTaskModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_part_activities->get_row($_POST['id']);
            $pass='comment';
            echo $this->twig->render($this->route . 'modals/CheckTaskModal.html', compact('activity','pass'));
            }
    }
    public function JointNumberModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $activity = $this->new_part_activities->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/JointNumberModal.html', compact('activity'));
            }
    }
    public function save_task(){
        if ($_POST['exist'] == 1) {
            $this->new_part_activities->delete_all($_POST['number_part_id']);
        }
        $counter=1;
        $date_start= date('Y/m/d H:i:S');
        foreach ($_POST['description'] as $key => $secuence) {

            $this->new_part_activities->new_part_id          = $_POST['number_part_id'];
            $this->new_part_activities->secuence             = $counter;
            $this->new_part_activities->description          = strtolower($_POST['description'][$key]);
            $this->new_part_activities->department_asignament= $_POST['department_asignament'][$key];
            $this->new_part_activities->asignament_users     = $_POST['asignament_users'][$key];
            if ($counter ==1) {
                $this->new_part_activities->data_start     = $date_start;
            }else{
                $this->new_part_activities->data_start     = null;
            }
            $this->new_part_activities->add();
            $counter++;
        }
        header('Location:'. APP_NAME . CONTROLLER .'follow_up');
        die();
    }
    public function save_task2(){
        $response = 0;
        $date_start= date('Y/m/d H:i:S');
        $old_tasks = $this->new_part_activities->get_rows_part($_POST['number_part_id']);
        if ($old_tasks  != null) {
            $tasks  = $_POST['tasks'];
            $old_tasks_map = [];
            foreach ($old_tasks as $old_task) {
                $old_tasks_map[$old_task['id']] = $old_task;
            }
            // Convertimos tasks en un array asociativo por 'task_id'
            $tasks_map = [];
            foreach ($tasks as $task) {
                $tasks_map[$task['task_id']] = $task;
            }
            // 1. **Eliminar tareas que ya no existen en tasks**
            foreach ($old_tasks_map as $old_id => $old_task) {
                if (!isset($tasks_map[$old_id])) { // Si el task_id no está en las nuevas tareas
                    $this->new_part_activities->delete_task($old_id); // Eliminar tarea de la BD
                }
            }
             // 2. **Actualizar tareas existentes**
            foreach ($tasks as $task) {
                $task_id = $task['task_id'];
                if (isset($old_tasks_map[$task_id])) { // Si la tarea ya existía en old_tasks
                    $old_task = $old_tasks_map[$task_id];
                    if (
                        $old_task['description'] != $task['description'] ||
                        $old_task['department_asignament'] != $task['department'] ||
                        $old_task['asignament_users'] != $task['user'] ||
                        $old_task['secuence'] != $task['secuence']
                    ) {
                        $this->new_part_activities->update_task($task_id, $task);
                    }
                } else {
                    // 3. **Agregar nuevas tareas**
                    $this->new_part_activities->new_part_id          = $_POST['number_part_id'];
                    $this->new_part_activities->secuence             = $task['secuence'];
                    $this->new_part_activities->description          = strtolower($task['description']);
                    $this->new_part_activities->department_asignament= $task['department'];
                    $this->new_part_activities->asignament_users     = $task['user'];
                    $this->new_part_activities->data_start = ($task['secuence'] == 1) ? $date_start : null;
                    $this->new_part_activities->add();
                }
            }
            $response = 1; // Indicar éxito
        }else{
            foreach ($_POST['description'] as $key => $activity) {
                $this->new_part_activities->new_part_id          = $_POST['number_part_id'];
                $this->new_part_activities->secuence             = $_POST['secuence'][$key];
                $this->new_part_activities->description          = strtolower($_POST['description'][$key]);
                $this->new_part_activities->department_asignament= $_POST['department_asignament'][$key];
                $this->new_part_activities->asignament_users     = $_POST['asignament_users'][$key];
                $this->new_part_activities->data_start = ($_POST['secuence'][$key] == 1) ? $date_start : null;
                $this->new_part_activities->add();
            }
            $response = 1;
        }
        echo json_encode($response);
        // header('Location:'. APP_NAME . CONTROLLER .'follow_up');
        // die();
    }
    public function edit_part(){
        $part=$this->new_part->get_row($_POST['id']);
        foreach ($_POST as $key => $name) {
            $part_compare =  $part[$key];
            $key_compare=[ 'is_fsc', 'cost_mp', 'Internal_measures_width','resistance', 'Internal_measures_length', 'Internal_measures_high', 'print', 'resistance', 'volume','std_pack', 'pallet_height','tied_up', 'protection_bell', 'movie_plastic', 'belt', 'tooling','speed_first', 'person_first', 'speed_second', 'person_second'];
            if (in_array($key, $key_compare)) {
                $name =floatval($name);
                $part_compare =floatval($part_compare);
            }
            if ($name !=$part_compare) {
                var_dump('diferentes');
                $this->new_part->update($_POST['id'],$key,$name);
                $this->new_part_history->add($_POST['id'],$key,$part_compare,$name,$_SESSION['dss_user'][0]['id'],'coment');
            }
        }
        header('Location:'. APP_NAME . CONTROLLER .'follow_up');
        exit();
    }

    public function upload_master_part() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            $extension   = pathinfo($_FILES['myfiles']['name'], PATHINFO_EXTENSION);
            $id_master   = $this->new_part_master->add($_POST['id']);
            $name        = $id_master.'.'.$extension;
            $target_path = '/var/www/html/new_parts/';
            $target_file = $target_path . basename($name);
            if( move_uploaded_file($_FILES['myfiles']['tmp_name'], $target_file)) {
                $this->new_part_master->update_name($name,$id_master);
                $this->new_part->upload_master($_POST['id']);
                header('Location:'. APP_NAME . CONTROLLER .'follow_up/upload-success');
                exit();
             }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
             }
        }
    }
    public function upload_master_part_desing(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            $extension   = pathinfo($_FILES['myfiles']['name'], PATHINFO_EXTENSION);
            $id_master   = $this->new_part_master_desing->add($_POST['id'],$_SESSION['dss_user'][0]['id']);
            $name        = 'n'.$id_master.'.'.$extension;
            $target_path = '/var/www/html/new_parts_design/';
            $target_file = $target_path . basename($name);
            if( move_uploaded_file($_FILES['myfiles']['tmp_name'], $target_file)) {
                $this->new_part_master_desing->update_name($name,$id_master);
                $this->new_part_activities->upload_master($_POST['id']);
                header('Location:'. APP_NAME . CONTROLLER .'follow_up/upload-success');
                exit();
             }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
             }
        }
    }
    function delete_master(){
        $id=$_POST['id'];
        if ( $this->new_part_master->change_status($id)) {
            echo 0;
        }else{
            echo 1;
        }
    }

    public function PartDetailsModal() {
        $id=$_POST['id'];
        $part=$this->new_part->get_row($id);
        $changes =$this->new_part_history->get_row_number_part($id);
        $elements = "";
        if ($part['type']==2) {
           $elements= $this->new_part_relation->get_elements($id);
        }
        echo $this->twig->render($this->route . 'modals/PartDetailsModal.html', compact('part','changes','elements'));
    }
    public function table_gant(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $items= $this->new_part ->get_rows_active_activities();
            echo json_encode($items);
        }
    }
    public function follow_up_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_part ->get_rows_active();
            $data = [];
            foreach ($items as $key => $item) {
                $original_date = "<p></p>";
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$item['porcent'].'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$item['porcent'].'%"> '.$item['porcent'].' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                if (in_array(46, $_SESSION['privileges_dss'])) {
                    $options .= '
                    <a class="dropdown-item" data-toggle="modal" data-target="#AssigntasksModal" data-id="'.$item['id'].'"><i class=" text-success fas fa-list-ol"></i> Tareas</a>';
                }
                if (in_array(44, $_SESSION['privileges_dss'])) {
                    $options .= '
                    <a class="dropdown-item" data-toggle="modal" data-target="#EditPartModal" data-id="'.$item['id'].'"><i class="  fas fa-edit"></i> Editar Parte</a>';
                }
                if (in_array(45, $_SESSION['privileges_dss'])) {
                    $options .= '
                    <a class="dropdown-item" data-toggle="modal" data-target="#UploadMasterModal" data-id="'.$item['id'].'" ><i class=" text-dark fas fa-upload"></i> Subir Master</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#DeleteMasterModal" data-id="'.$item['id'].'"><i class=" text-danger fas fa-chevron-down"></i> Eliminar Master</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#CancelPartModal" data-id="'.$item['id'].'"><i class=" text-danger fas fa-ban"></i> Cancelar parte</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#OnHoldPartModal" data-id="'.$item['id'].'"><i class=" text-warning fas fa-pause-circle"></i> Parte en espera</a>';
                }
                $options.='
                        </div>
                    </div>';
                $fsc = ($item['is_fsc'] == 1) ? '<p><span class="badge badge-success"> FSC' : '<p><span class="badge badge-secondary"> STD';
                $type = ($item['type'] == 0) ? '' : ($item['type'] == 1 ? '</span> <span class="badge badge-warning"> Comodity' : '</span> <span class="badge badge-primary"> Set');

                $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp ' . ($item['master'] == 0 ? '<span class="text-danger"><i class="fas fa-file-upload"></i></span>'  : '<span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\')"></i></span>' ) . ' <p><span >'.$fsc.$type;
                $promiss_date = self::date_format_words($item['date_promise']);
                if ($item['days_to_promise'] <= 5 and $item['days_to_promise'] > 0) {
                    $date_promise = '<span class="fas fa-exclamation ball fa-2x text-warning"> </span>'.$promiss_date.' <br>'.$item['days_to_promise'] .' dias';
                }elseif ($item['days_to_promise'] <= 0) {
                    $date_promise = '<span class="fas fa-times ball fa-2x text-warning"> </span>'.$promiss_date.' <br>'.$item['days_to_promise'].' dias';
                }else{
                    $date_promise = $promiss_date.' <br>'.$item['days_to_promise'].' dias';
                }
                if ($item['changes'] != null ) {
                $date_promise_original = $this->new_part_history->get_row_date_promise($item['id']);
                    if ($date_promise_original != null) {
                        foreach ($date_promise_original as $key => $original) {
                        $original_date .='<p>'. $original['old'] .' </p>';
                        }
                    }
                }
                //$date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date_added = self::date_format_words($item['date_added']);
                $client = $item['client'] .'<p> $ '.$item['sale_possible'];
                $data[]=array(
                    'id'                => $item['id'],
                    'number_part_id'    => $item['id'],
                    'number_part'       => $number_part,
                    'client'            => $client,
                    'date_added'        => $date_added,
                    'date_promise'      => $date_promise  . $original_date,
                    'item_date_promise' => $item['date_promise'],
                    'today'             => $today,
                    'progress'          => $progress,
                    'changes'           => $item['changes'],
                    'options'           => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
   
    public function follow_up_deliver_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_part ->get_rows_deliver();
            $data = [];
            foreach ($items as $key => $item) {
                $sale_possible= $item['cost_mp'] * $item['volume'];
                $sale_possible=number_format($sale_possible, 0, '.', ',');
                $date1 = $item['date_promise'];
                $diff = (strtotime($date1) - strtotime($today));
                $days = floor($diff/(60*60*24) );

                if ($item['activities'] == 0) {
                    $porcent=  0;
                }else{
                    $porcent=  ($item['complete']*100)/ ($item['activities']-$item['cancel']);
                    $porcent = round($porcent, 2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                            if (in_array(44, $_SESSION['privileges_dss'])) {
                                $options .= '
                                <a class="dropdown-item" data-toggle="modal" data-target="#EditPartModal" data-id="'.$item['id'].'"><i class="  fas fa-edit"></i> Editar Parte</a>';
                            }
                $options.='
                        </div>
                    </div>';
                $id =$item['id'];

                if ($item['is_fsc']==1) {
                    $fsc="<p><span class=\"badge badge-success\" > FSC";
                }else{
                    $fsc="<p><span class=\"badge badge-secondary\" > STD";
                }
                if ($item['master'] == 0) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span> <p><span >'.$fsc. '';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span> <p><span >'.$fsc. '';
                }
                $date_promise = $item['date_promise'];
                $get_last= $this->new_part_activities->get_date_last($item['id']);
                $date_last = date('Y-m-d', strtotime($get_last['date_last']));
                $data[]=array(
                    'id'                => $id,
                    'number_part_id'    => $item['id'],
                    'number_part'       => $number_part,
                    'client'            => $item['client'],
                    'price'             => $sale_possible,
                    'date_added'        => $item['date_added'],
                    'date_promise'      => $date_promise,
                    'item_date_promise' => $item['date_promise'],
                    'today'             => $today,
                    'progress'          => $progress,
                    'get_last'          => $date_last,
                    'changes'           => $item['changes'],
                    'options'           => $options,
                    'days'              => $days,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function canceled_order_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_part ->get_rows_canceled();
            $data = [];
            foreach ($items as $key => $item) {
                $date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date_canceled = date('Y-m-d', strtotime($item['date_canceled'])) ;

                if ($item['activities'] == 0) {
                    $porcent=  0;

                }else{
                    $porcent=  ($item['complete']*100)/ $item['activities'];
                    $porcent = round($porcent, 2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item" style="cursor:pointer" data-toggle="modal" data-target="#reopenmodal" data-id="'.$item['id'].'"><i class=" text-success fas fa-lock-open"> </i> Reabrir Parte</a>
                            ';
                            if (in_array(44, $_SESSION['privileges_dss'])) {
                                $options .= '
                                <a class="dropdown-item" data-toggle="modal" data-target="#EditPartModal" data-id="'.$item['id'].'"><i class="  fas fa-edit"></i> Editar Parte</a>';
                            }
                $options.='
                        </div>
                    </div>';
                $id =$item['id'];


                if ($item['master'] == 0) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span>';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span>';
                }
                $data[]=array(
                    'id'             => $id,
                    'number_part_id' => $item['id'],
                    'number_part'    => $number_part,
                    'client'         => $item['client'],
                    'date_added'     => $date_added,
                    'date_canceled'   => $date_canceled,
                    'date_promise'   => $item['date_promise'],
                    'today'          => $today,
                    'progress'       => $progress,
                    'options'        => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function on_hold_order_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $today = date('Y-m-d');
            $items= $this->new_part ->get_rows_on_hold();
            $data = [];
            foreach ($items as $key => $item) {
                $date_added = date('Y-m-d', strtotime($item['date_added'])) .'<p>'. date('H:i', strtotime($item['date_added']));
                $date_canceled = date('Y-m-d', strtotime($item['date_canceled'])) ;

                if ($item['activities'] == 0) {
                    $porcent=  0;

                }else{
                    $porcent=  ($item['complete']*100)/ $item['activities'];
                    $porcent = round($porcent, 2);
                }
                $progress = '<div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                            </div>';

                $options='<div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                            if (in_array(45, $_SESSION['privileges_dss'])) {
                                $options .= '
                                <a class="dropdown-item" data-toggle="modal" data-target="#CancelPartModal" data-id="'.$item['id'].'"><i class=" text-danger fas fa-ban"></i> Cancelar parte</a>
                                <a class="dropdown-item" data-toggle="modal" data-target="#OpenPartModal" data-id="'.$item['id'].'"><i class=" text-info fa fa-reply"></i> Mandar a Abiertas</a>';
                            }
                            if (in_array(44, $_SESSION['privileges_dss'])) {
                                $options .= '
                                <a class="dropdown-item" data-toggle="modal" data-target="#EditPartModal" data-id="'.$item['id'].'"><i class="  fas fa-edit"></i> Editar Parte</a>';
                            }
                $options.='
                        </div>
                    </div>';
                $id =$item['id'];


                if ($item['master'] == 0) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span>';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['id'] .'\',0)"></i></span>';
                }
                $data[]=array(
                    'id'             => $id,
                    'number_part_id' => $item['id'],
                    'number_part'    => $number_part,
                    'client'         => $item['client'],
                    'date_added'     => $date_added,
                    'date_canceled'   => $date_canceled,
                    'date_promise'   => $item['date_promise'],
                    'today'          => $today,
                    'progress'       => $progress,
                    'options'        => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function task_pending_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $status=" t1.`status`=0";
            $active=" t5.`active`=1";
            $today = date('Y-m-d');
            $department=$_SESSION['dss_user'][0]['department_id'];
            switch ($_SESSION['dss_user'][0]['id']) {
                case 13:
                    $department = '1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                case 30:
                    $department = '1,3,5,8,13';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                case 59:
                    $department = '2,4,7,10';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                default:
                $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
            }
            // if ($_SESSION['dss_user'][0]['id']=='13') {
            //     $items= $this->new_part_activities ->get_rows_tasks($department,$status);
            // }else{

            //     $items= $this->new_part_activities ->get_rows_tasks($department,$status);
            // }
            $data = [];
            foreach ($items as $key => $item) {
                if ($item['master'] == 0) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['new_part_id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span>';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['new_part_id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['new_part_id'] .'\',0)"></i></span>';
                }
              ////finalizar tarea direentes opciones
            if ($item['description']=='creacion de master') {
                if ($item['master_desing'] == 1) {
                    $end_task='<a class="dropdown-item" onclick="check_task('.$item['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                }else {
                    $end_task='<a class="dropdown-item" onclick="no_privileges()" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                }
            }elseif ($item['description']=='creacion de parte en dos') {
                if (isset($item['np_dos'])) {
                    $end_task='<a class="dropdown-item" onclick="check_task('.$item['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                }else {
                    $end_task='';
                }
            }elseif ($item['description']=='liberacion de numero de parte en sistema' OR $item['description']=='compra de material' OR $item['description']=='material en planta' OR $item['description']=='planeado produccion' OR $item['description']=='enviado a cliente') {
                $end_task='';
            }else{
                $end_task='<a class="dropdown-item" onclick="check_task('.$item['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
            }

            $options='<div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-list"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
            if ($item['status']== 0) { /////si esta incompleta
                if ($item['department_asignament'] == $_SESSION['dss_user']['0']['department_id'] or $_SESSION['dss_user']['0']['id']==13 ) {//////si es del mismo departamento
                    //////comentar una actividad
                    $options .= '<a class="dropdown-item"  data-toggle="modal" data-target="#CommentTaskModal" data-id="'.$item['id'].'"><i class="far fa-comment "></i> Comentar</a>';
                    ///////////////finalizar actividad
                    $options .= $end_task;
                    ////////si la actividad es creacion de master
                    if ($item['description']=='creacion de master') {
                        if ($item['master_desing'] == 0) {
                            $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#UploadMasterModal" data-id="'.$item['id'].'" data-manager="1"><i class=" text-dark fas fa-upload"></i> Subir Master</a>';
                        }
                    }
                    ////////si la actividad es Creacion de parte en DOS
                    if ($item['description']=='creacion de parte en dos') {
                        $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#JointNumberModal" data-id="'.$item['id'].'" data-manager="1"><i class=" text-dark fas fa-box-open"></i> Ligar NP</a>';
                    }
                }

            }
            if (in_array(46, $_SESSION['privileges_dss'])) {//////cancelar actividad
                $options .= '
                <a class="dropdown-item" data-toggle="modal" data-target="#CancelTaskModal" data-id="'.$item['id'].'"> <i class="fas fa-ban text-danger" ></i> Cancelar</a>';
            }
            $options.='
                    </div>
                </div>';
                $data[]=array(
                    'id'             => $item['id'],
                    'description'    => $item['description'],
                    'number_part'    => $number_part,
                    'department_name'=> $item['department_name'],
                    'asignament_user'=> $item['asignament_user'],
                    'data_start'     => $item['data_start'],
                    'date_pass'      => $item['date_pass'],
                    'user_pass_name' => $item['user_pass_name'],
                    'comment'        => $item['comment'],
                    'status'         => $item['status'],
                    'options'        => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function task_finish_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $status="`status` IN (1,2)";
            $active=" t5.`active`=1";
            $today = date('Y-m-d');
            $department=$_SESSION['dss_user'][0]['department_id'];
            switch ($_SESSION['dss_user'][0]['id']) {
                case 13:
                    $department = '1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                case 30:
                    $department = '1,3,5,8,13';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                case 30:
                    $department = '2,4,7,10';
                    $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
                default:
                $items= $this->new_part_activities ->get_rows_tasks($department,$status,$active);
                    break;
            }
            $data = [];
            foreach ($items as $key => $item) {
                if ($item['master'] == 0) {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['new_part_id'].'">'. strtoupper($item['number_part']) . ' </span> &nbsp <span class="text-danger"><i class="fas fa-file-upload"></i></span>';
                }else {
                    $number_part = '<span class="text-dark" data-toggle="modal" data-target="#PartDetailsModal" data-id="'.$item['new_part_id'].'">'. strtoupper($item['number_part']) . '</span>  &nbsp <span class="text-success"><i class="fas fa-file-upload"   onClick="showMasterModal(\''. $item['new_part_id'] .'\',0)"></i></span>';
                }
               $options ='0';
                $data[]=array(
                    'id'             => $item['id'],
                    'description'    => $item['description'],
                    'number_part'    => $number_part,
                    'department_name'=> $item['department_name'],
                    'asignament_user'=> $item['asignament_user'],
                    'data_start'     => $item['data_start'],
                    'date_pass'      => $item['date_pass'],
                    'user_pass_name' => $item['user_pass_name'],
                    'comment'        => $item['comment'],
                    'status'         => $item['status'],
                    'options'        => $options,
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function save_new_part2(){
        $response = 0;
        if ($_POST['type'] == 2) {
            $arreglos = json_decode($_POST['arreglosAgrupados']);
            unset($_POST['arreglosAgrupados']);
            $father = self::save_new_part_type2();
            if ($father) {
                if (!empty($arreglos)) {
                    foreach ($arreglos as $arreglo) {
                        self::save_new_part_type3($arreglo, $father);
                    }
                }
            } else {
                $response = 1;
            }
        } else {
            if (!self::save_new_part_type0()) {
                $response = 1;
            }
        }
        echo json_encode($response);
    }

    public function save_new_part_type3($arreglo,$father){
        $this->new_part->number_part              = $arreglo->{'part[]'}      ?? NULL;
        $this->new_part->client                   = $_POST['client']          ?? NULL ;
        $this->new_part->client_type              = $_POST['client_type']     ?? NULL ;
        $this->new_part->is_fsc                   = $arreglo->{'is_fsc[]'}    ?? 0 ; //Por defecto STD
        $this->new_part->Internal_measures_width  = $arreglo->{'Internal_measures_width[]'}     ?? NULL ;
        $this->new_part->Internal_measures_length = $arreglo->{'Internal_measures_length[]'}    ?? NULL ;
        $this->new_part->Internal_measures_high   = $arreglo->{'Internal_measures_high[]'}      ?? NULL ;
        $this->new_part->assemble                 = $arreglo->{'assemble[]'}         ?? NULL ;
        $this->new_part->print                    = $arreglo->{'print[]'}            ?? NULL ;
        $this->new_part->ink                      = $arreglo->{'ink[]'}              ?? NULL ;
        $this->new_part->cavity                   = $arreglo->{'cavity[]'}           ?? 1 ; //Por defecto 1
        $this->new_part->resistance               = $arreglo->{'resistance[]'}       ?? NULL ;
        $this->new_part->flute                    = $arreglo->{'flute[]'}            ?? NULL ;
        $this->new_part->special                  = $arreglo->{'special[]'}          ?? NULL ;
        $this->new_part->route                    = $arreglo->{'route[]'}            ?? NULL ;
        $this->new_part->tooling                  = $arreglo->{'tooling[]'}          ?? NULL ;
        $this->new_part->style                    = $arreglo->{'styles[]'}           ?? NULL ;
        $this->new_part->comments                 = $arreglo->{'comments[]'}         ?? NULL ;
        $this->new_part->description              = $arreglo->{'description[]'}      ?? NULL ;
        $this->new_part->type                     = $arreglo->{'type_son'}           ?? NULL ;
        $son = $this->new_part->save_design3();
        $this->new_part_relation->add($father,$son);
    }
    public function save_new_part_type2(){
        $properties = ['number_part', 'client', 'client_type', 'cost_mp', 'volume','volumen_mounth', 'style', 'std_pack', 'comment', 'date_promise', 'type'];
        foreach ($properties as $property) {
            $this->new_part->$property = $_POST[$property] ?? null;
        }
        return $this->new_part->save_design2();
    }

    public function save_new_part_type0(){
        $properties = ['number_part', 'client', 'client_type', 'is_fsc', 'cost_mp','Internal_measures_width', 'Internal_measures_length', 'Internal_measures_high','assemble', 'print', 'ink', 'cavity', 'resistance', 'flute',
             'special','volume', 'volumen_mounth', 'route', 'std_pack', 'pallet_height', 'pallet_size','pallet_type', 'pallet_columns', 'tied_up', 'protection_bell', 'movie_plastic','belt', 'tooling', 'style', 
             'comments', 'description', 'date_promise', 'type'];
        foreach ($properties as $property) {
            $this->new_part->$property = $_POST[$property] ?? null;
        }
        return $this->new_part->save_design0();
    }

    public function save_new_part() {
        $this->new_part->number_part              = $_POST['number_part'] ?? NULL;
        $this->new_part->client                   = $_POST['client']      ?? NULL ;
        $this->new_part->client_type              = $_POST['client_type'] ?? NULL ;
        $this->new_part->is_fsc                   = $_POST['is_fsc']      ?? 0 ; //Por defecto STD
        $this->new_part->cost_mp                  = $_POST['cost_mp']     ?? NULL ;
        $this->new_part->Internal_measures_width  = $_POST['Internal_measures_width']     ?? NULL ;
        $this->new_part->Internal_measures_length = $_POST['Internal_measures_length']     ?? NULL ;
        $this->new_part->Internal_measures_high   = $_POST['Internal_measures_high']     ?? NULL ;
        $this->new_part->assemble                 = $_POST['assemble']     ?? NULL ;
        $this->new_part->print                    = $_POST['print']     ?? NULL ;
        $this->new_part->ink                      = $_POST['ink']     ?? NULL ;
        $this->new_part->cavity                   = $_POST['cavity']          ?? 1 ; //Por defecto 1
        $this->new_part->resistance               = $_POST['resistance']      ?? NULL ;
        $this->new_part->flute                    = $_POST['flute']           ?? NULL ;
        $this->new_part->special                  = $_POST['special']         ?? NULL ;
        $this->new_part->volume                   = $_POST['volume']          ?? NULL ;
        $this->new_part->volumen_mounth           = $_POST['volumen_mounth']  ?? NULL ;
        $this->new_part->route                    = $_POST['route']           ?? NULL ;
        $this->new_part->std_pack                 = $_POST['std_pack']        ?? NULL ;
        $this->new_part->pallet_height            = $_POST['pallet_height']   ?? NULL ;
        $this->new_part->pallet_size              = $_POST['pallet_size']     ?? NULL ;
        $this->new_part->pallet_type              = $_POST['pallet_type']     ?? NULL ;
        $this->new_part->pallet_columns           = $_POST['pallet_columns']  ?? NULL ;
        $this->new_part->tied_up                  = $_POST['tied_up']         ?? NULL ;
        $this->new_part->protection_bell          = $_POST['protection_bell'] ?? NULL ;
        $this->new_part->movie_plastic            = $_POST['movie_plastic']   ?? NULL ;
        $this->new_part->belt                     = $_POST['belt']            ?? NULL ;
        $this->new_part->tooling                  = $_POST['tooling']         ?? NULL ;
        $this->new_part->style                    = $_POST['style']           ?? NULL ;
        $this->new_part->speed_first              = $_POST['speed_first']     ?? NULL ;
        $this->new_part->person_first             = $_POST['person_first']    ?? NULL ;
        $this->new_part->speed_second             = $_POST['speed_second']    ?? NULL ;
        $this->new_part->person_second            = $_POST['person_second']   ?? NULL ;
        $this->new_part->comments                 = $_POST['comments']        ?? NULL ;
        $this->new_part->description              = $_POST['description']     ?? NULL ;
        $this->new_part->date_promise             = $_POST['date_promise']    ?? NULL ;
        $this->new_part->type                     = $_POST['type']            ?? NULL ;
        if ($new_part = $this->new_part->save_design()) {
            if ($_FILES['myfiles']['name'][0] != null) {
                foreach ($_FILES['myfiles']['tmp_name'] as $key => $tmp_name) {
                    $extension   = pathinfo($_FILES['myfiles']['name'][$key], PATHINFO_EXTENSION);
                    $id_master   = $this->new_part_master->add($new_part);
                    $name        = $id_master.'.'.$extension;
                    $target_path = '/var/www/html/new_parts/';
                    $target_file = $target_path . basename($name);
                    move_uploaded_file($_FILES['myfiles']['tmp_name'][$key], $target_file);
                    $this->new_part_master->update_name($name,$id_master);
                    $this->new_part->upload_master($new_part);
                }
            }
            header('Location:'. APP_NAME . CONTROLLER .'follow_up');
            die();
        }else{
            echo '<pre>';
            var_dump('NO se grabo');
            header('Location:'. APP_NAME . CONTROLLER .'new_part/no-save');
            die();
        }
    }
    public function get_events() {
        $data = [];
        $items= $this->new_part ->get_rows();
            foreach ($items as $key => $item) {
                    $today = date('Y-m-d');
                    $date1 = $item['date_promise'];
                    $diff = (strtotime($date1) - strtotime($today));
                    $days = floor($diff/(60*60*24) );
                    if ($item['activities'] == 0) {
                        $porcent=  0;
                    }else{
                        $porcent=  ($item['complete']*100)/ $item['activities'];
                        $porcent = round($porcent, 2);
                    }
                    $progress = '<div class="progress">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$item['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>
                                </div>';
                    $title =  $item['number_part'];
                    $bg_ground ='rgb(255,255,255)';
                    if ($porcent == 100) {
                        $classNames = ["bg-success", "text-center"];
                    }else{
                        if ($item['date_promise'] < date('Y-m-d')) {
                            $classNames = ["bg-danger","text-center"];
                        }else{
                            if ($days <= 5 ) {
                                $classNames = ["bg-warning","text-center"];

                            }else{

                                $classNames = ["bg-secondary","text-center"];
                            }
                        }
                    }
                    //($item['date_promise'] == date('Y-m-d')) ? ["bg-warning", "text-center"] : (($item['date_promise'] < date('Y-m-d')) ? ["bg-danger", "text-center"] : ["bg-success", "text-center"])
                    $data[] = array(
                        "id"             => $item['id'], // String. A unique identifier of an event. Useful for getEventById.
                        "groupId"        => "", // String. Events that share a groupId will be dragged and resized together automatically.
                        "allDay"         => true, // Boolean (true or false). Determines if the event is shown in the “all-day” section of relevant views. In addition, if true the time text is not displayed with the event.
                        "start"          => $item['date_promise'], // Date object that obeys the current timeZone. When an event begins.
                        "end"            => $item['date_promise'], // Date object that obeys the current timeZone. When an event ends. It could be null if an end wasn’t specified.
                        "title"          => $title , // String. The text that will appear on an event.
                        "textColor"      => "rgb(255,255,255)", // The eventTextColor override for this specific event.
                        "borderColor"    => "rgb(255,255,255)", // The eventBorderColor override for this specific event.
                        //"backgroundColor"=> $bg_ground , // The eventBackgroundColor override for this specific event.
                        "classNames"     => $classNames, // An array of strings like [ 'myclass1', myclass2' ]. Determines which HTML classNames will be attached to the rendered event.
                        // "url"         => "", // String. A URL that will be visited when this event is clicked by the user. For more information on controlling this behavior, see the eventClick callback.
                        "number_part"     => $item['number_part'],

                    );
            }
        echo json_encode($data);
    }
    public function add_tasks_defautl(){
        ///////funcion recorre todas las tareas 
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $counter = (isset($_POST['counter'])) ? $_POST['counter'] : 0 ;
            $users = $this->dss_users->get_rows();
            $departments=$this->departments->get_rows();
            $id=$_POST['id'];
            $tasks= $this->new_part_activities->get_rows_part($_POST['id']);
            if ($tasks== null ) {
                //$exist=0;
                $tasks = [
                    [
                        'description'=>'Creacion de master',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                        'secuence'=>1
                    ],
                    [
                        'description'=>'Aprobacion de cliente',
                        'department_asignament'=>'13',
                        'asignament_users'=>'70',
                        'secuence'=>2
                    ],
                    [
                        'description'=>'Compra de herramental',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                        'secuence'=>3
                    ],
                    [
                        'description'=>'Creacion de parte en DOS',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                        'secuence'=>4
                    ],
                    [
                        'description'=>'Liberacion de numero de parte en sistema',
                        'department_asignament'=>'13',
                        'asignament_users'=>'547',
                        'secuence'=>5
                    ],
                    [
                        'description'=>'Liberacion de numero de parte en sistema',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                        'secuence'=>6
                    ],
                    [
                        'description'=>'Liberacion de numero de parte en sistema',
                        'department_asignament'=>'2',
                        'asignament_users'=>'149',
                        'secuence'=>7
                    ],
                    [
                        'description'=>'Liberacion de numero de parte en sistema',
                        'department_asignament'=>'18',
                        'asignament_users'=>'70',
                        'secuence'=>8
                    ],
                    [
                        'description'=>'Compra de material',
                        'department_asignament'=>'2',
                        'asignament_users'=>'149',
                        'secuence'=>9
                    ],
                    [
                        'description'=>'Herramental en planta y Listo para produccion',
                        'department_asignament'=>'3',
                        'asignament_users'=>'85',
                        'secuence'=>10
                    ],
                    [
                        'description'=>'Material en planta',
                        'department_asignament'=>'4',
                        'asignament_users'=>'60',
                        'secuence'=>11
                    ],
                    [
                        'description'=>'Planeado produccion',
                        'department_asignament'=>'7',
                        'asignament_users'=>'56',
                        'secuence'=>12
                    ],
                    [
                        'description'=>'Primera Corrida',
                        'department_asignament'=>'13',
                        'asignament_users'=>'31',
                        'secuence'=>13
                    ],
                    [
                        'description'=>'Enviado a cliente',
                        'department_asignament'=>'4',
                        'asignament_users'=>'60',
                        'secuence'=>14
                    ],
                ];
            }
            foreach ($tasks as $key => $task) {
                $task_id              =$task['id'];
                $description          =$task['description'];
                $asignament_users     =$task['asignament_users'];
                $department_asignament=$task['department_asignament'];
                $secuence              =$task['secuence'];
                echo $this->twig->render($this->route . 'modals/add_task.html',compact('task_id','secuence','users','description','asignament_users','department_asignament','departments','task'));
            }
        }
    }
    public function finish_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data_start = date('Y-m-d H:i:s');
            $id=$_POST['id'];
            $secuence=($_POST['secuence']+1);
            $count_activities = 1;
            $next_activity =  $this->new_part_activities->next_activity($secuence, $_POST['new_part_id']);
            if ($next_activity['description']=='liberacion de numero de parte en sistema') {
                $next_activity=  $this->new_part_activities->open_in_sistem($_POST['new_part_id']);
                $count_activities = count($next_activity);
            }
            $this->new_part_activities->comment = $_POST['comment'];
            $this->new_part_activities->user_pass = $_SESSION['dss_user'][0]['id'];
            $this->new_part_activities->id = $id;
            if ($this->new_part_activities->finish_task()){
                if ($count_activities == 1) {
                    if ($this->new_part_activities->start_new($next_activity['id'])) {
                        header('Location:'. APP_NAME . CONTROLLER .'follow_up/finish_task');
                        exit();
                    }else{
                        echo '<pre>';
                        var_dump('error siguiente actividad');
                        die();
                    }
                }elseif($count_activities > 1 ){
                       foreach ($next_activity as $key => $next) {
                        $this->new_part_activities->start_new($next['id']);
                       }
                       header('Location:'. APP_NAME . CONTROLLER .'follow_up/finish_task');
                        exit();
                }
            }else{
                echo '<pre>';
                var_dump('Error');
                die();
            }
        }
    }
    public function cancel_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            if ($_POST['comment'] != null) {
                $this->new_part_activities->comment = $_POST['comment'].' || ' .$_POST['comment_new'] ;
            }else{
                $this->new_part_activities->comment = $_POST['comment_new'] ;
            }
            $this->new_part_activities->id = $id;
            if ($this->new_part_activities->cancel_task()){
                $secuence=($_POST['secuence']+1);
                $data_start =null;
                $this->new_part_activities->secuence = $secuence;
                $this->new_part_activities->new_part_id = $_POST['new_part_id'];
                $this->new_part_activities->data_start = $data_start;
                if ($this->new_part_activities->start_new($id)) {
                    header('Location:'. APP_NAME . CONTROLLER .'follow_up/cancel_task');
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


    public function comment_task(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            if ($_POST['comment'] != null) {
                $this->new_part_activities->comment = $_POST['comment'].' || ' .$_POST['comment_new'] ;
            }else{
                $this->new_part_activities->comment = $_POST['comment_new'] ;
            }
            $this->new_part_activities->id = $id;
            if ($this->new_part_activities->comment_task()){
                header('Location:'. APP_NAME . CONTROLLER .'follow_up/cancel_task');
                exit();
            }else{
                echo '<pre>';
                var_dump('Error');
                die();
            }
        }
    }
    public function joint_number(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->new_part->np_dos = $_POST['np_dos'];
            $this->new_part->id     = $_POST['new_part_id'];
            if ($this->new_part->joint_number()) {
                header('Location:'. APP_NAME . CONTROLLER .'follow_up/joint_number');
                    exit();
            }else {
                header('Location:'. APP_NAME . CONTROLLER .'follow_up/eror');
                exit();
            }
        }
    }


    public function get_list_new_part() {
        $activities = $this->new_part_activities->get_rows_part($_POST['id']);
        $counter=0;
        foreach ($activities as $key => $activity) {
            $timeout='Espera';
            $master =($activity['master_desing'] == 1 ? '<span class="text-success"><i class="fas fa-file-upload" onClick="showActivityMasterModal(\''. $activity['id'] .'\')"></i></span>' : null );
            if ($activity['description'] =='creacion de parte en dos' and isset($activity['np_dos'])) {
                $master ='<span class="text-success" ><i class="far fa-check-circle"   onClick="shownumberpart(\''. $activity['np_dos'] .'\',1)"></i></span>';
            }
            ///////////////////
            if ($activity['data_start']!=null) {
                $date1 = new DateTime($activity['data_start']);
                $date2 = new DateTime("now");
                if ($activity['date_pass']!=null) {
                    $date2 = new DateTime($activity['date_pass']);
                }
                $diff = $date1->diff($date2);
                $timeout =$diff->d." "."dias"."<br> ".$diff->h." "."horas"."<br> ".$diff->i." ". "min".'';
            }
            ////finalizar tarea direentes opciones
            if ($activity['description']=='creacion de parte en dos') {
                if (isset($activity['np_dos'])) {
                    $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar!</a>';
                }else {
                    $end_task='';
                }
            }elseif ($activity['description']=='liberacion de numero de parte en sistema' OR $activity['description']=='compra de material' OR $activity['description']=='material en planta' OR $activity['description']=='planeado produccion' OR $activity['description']=='enviado a cliente') {
                // if ($activity['client']=='BRAKE PARTS' and $activity['description']=='compra de material') {
                //     $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                // }elseif ($activity['client']=='BRAKE PARTS' and $activity['description']=='enviado a cliente') {
                //     $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                // }else{
                //     $end_task='';
                // }
                $end_task='';
            }else{
                $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
            }
            $options='<div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-list"></i>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
            if ($activity['status']== 0) { /////si esta incompleta
                if ($activity['department_asignament'] == $_SESSION['dss_user']['0']['department_id'] or $_SESSION['dss_user']['0']['id']==70 or $_SESSION['dss_user']['0']['id']==13 or $_SESSION['dss_user']['0']['id']==24) {//////si es del mismo departamento
                    //////comentar una actividad
                    $options .= '<a class="dropdown-item"  data-toggle="modal" data-target="#CommentTaskModal" data-id="'.$activity['id'].'"><i class="far fa-comment "></i> Comentar</a>';
                    ///////////////finalizar actividad
                    $options .= $end_task;

                    ////////si la actividad es Creacion de parte en DOS
                    if ($activity['description']=='creacion de parte en dos') {
                        $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#JointNumberModal" data-id="'.$activity['id'].'" data-manager="1"><i class=" text-dark fas fa-box-open"></i> Ligar NP</a>';
                    }
                }
                ////////si la actividad es aprobacion de cliente
                if ($activity['description']=='aprobacion de cliente') {
                    $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#UploadMasterActivityModal" data-id="'.$activity['id'].'" data-manager="1"><i class=" text-dark fas fa-upload"></i> Subir Master</a>';
                }
                if (in_array(47, $_SESSION['privileges_dss']) or $activity['description'] =='aprobacion de cliente') {/////
                    $end_task='<a class="dropdown-item" onclick="check_task('.$activity['id'].')" ><i class="fas fa-check-circle text-success"></i> Finalizar</a>';
                    $options .= $end_task;
                }

            }
            if ($activity['status']== 1 and $activity['description']=='aprobacion de cliente') {
                $options .= '<a class="dropdown-item" data-toggle="modal" data-target="#UploadMasterActivityModal" data-id="'.$activity['id'].'" data-manager="1"><i class=" text-dark fas fa-upload"></i> Subir Master</a>';

            }
            if (in_array(46, $_SESSION['privileges_dss'])) {//////cancelar actividad
                $options .= '
                <a class="dropdown-item" data-toggle="modal" data-target="#CancelTaskModal" data-id="'.$activity['id'].'"> <i class="fas fa-ban text-danger" ></i> Cancelar</a>';
            }
            $options.='
                    </div>
                </div>';

            echo $this->twig->render($this->route . 'modals/get_list_new_part.html', compact('activity','counter','timeout','master','options'));
            $counter++;
        }
    }
    public function date_format_words($date_recive){
        $meses = array(1=>'Enero',2=>'Febrero',3 =>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre');
        $fecha = strtotime($date_recive);
        $dia = date('d', $fecha);
        $mes = $meses[date('n', $fecha)];
        $ano = date('Y', $fecha);
        $date = $dia." de ".$mes." ".$ano;
        return $date;
    }

    public function has_privileges_php($permission_id) {
        $this->privileges_users->permission_id = $permission_id;
        $this->privileges_users->staff_user_id = $_SESSION['dss_user'][0]['id'];
        if ($this->privileges_users->check_privileges()) {
            return true;
        } else {
            return false;
        }
    }



}
?>

