<?php

class Dices{
    private $twig;
    private $route;
    private $dss_users;
    private $departments;
    private $privileges_users;
    private $dices;
    private $dices_acquisition;
    private $dices_relation;
    private $dices_maintenance;
    private $dices_fail;
    private $new_part;
    private $new_part_master;
    private $new_part_activities;
    private $new_part_history;
    private $parts_description;



    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->route                    = 'views/dices/';
        $this->dss_users                = new UsersModel();
        $this->departments              = new DepartmentsModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->dices                    = new DicesModel();
        $this->dices_acquisition        = new DicesAcquisitionModel();
        $this->dices_relation           = new DicesRelationModel();
        $this->dices_maintenance        = new DicesMaintenanceModel();
        $this->dices_fail               = new DicesFailModel();
        $this->new_part                 = new NewPartModel();
        $this->new_part_master          = new NewPartMasterModel();
        $this->new_part_activities      = new NewPartActivitiesModel();
        $this->new_part_history         = new NewPartHistoryModel();
        $this->parts_description        = new PartDescriptionsModel();

    }

    public function work_orders($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'work_orders.html', compact('result'));
        }
    }
    public function inventory($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'inventory.html', compact('result'));
        }
    }
    public function NumberPartIdModal($result=false) {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id = $_POST['id'];
            $dice_relations=$this->dices_relation->get_row($id);
            echo $this->twig->render($this->route . 'modals/NumberPartIdModal.html', compact('id','dice_relations'));
        }
    }

    public function Inventory_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $dices = $this->dices->get_rows('(1,2,3,5,6,7,8)');
            $data = [];
            $status_exist = ['','Reparación','Mejora','Activo (Almacenado)','Obsoleto','Validación','Cliente','Fabricación', 'En Produccion'];
            $type_exist = ['','Dado','Lona','Lona parcial','Plasta suelta','Master','Emboss'];
            $hits_by_id = [];
            foreach ($dices as $key => $dice) {
                $id = $dice['id'];
                $hits = 0;
                $date_acquisition = !empty($dice['date_acquisition'])  ?  date('Y-m-d', strtotime($dice['date_acquisition'])) : 'N/A' ;
                $type = $type_exist[$dice['type']]??'N/A';
                $status = $status_exist[$dice['status']]??'N/A';
                $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                if (in_array(18, $_SESSION['privileges_dss'])) {
                    $options .= '
                    <a class="dropdown-item" data-toggle="modal" data-target="#EditDicesModal" data-id="'.$dice['id'].'"><i class="fas fa-edit"></i> Editar</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#EditStatusModal" data-id="'.$dice['id'].'"><i class="fas fa-unlock"></i> Estatus</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#arrivalTimeModal" data-id="'.$dice['id'].'"><i class="fas fa-calendar"></i> Fecha llegada</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#NumberPartIdModal" data-id="'.$dice['id'].'"><i class="far fa-hand-point-right"></i> Np DOS</a>';
                }
                if (in_array(68, $_SESSION['privileges_dss'])) {
                    $options.='  <a class="dropdown-item" href="javascript:void(0);" onclick="delete_dice(\''. $dice['id'] .'\')"><i class="far fa-trash-alt"></i> Eliminar</a>';

                }
                $options.='</div>
                            </div>';
                if (!empty($dice['hits'])  && !in_array($dice['type'], [3, 4, 5])) {
                    if (!empty($dice['cavity']) && $dice['cavity'] !== 0) {
                        $hits = $dice['hits'] / $dice['cavity'];
                    } else {
                        $hits = $dice['hits'];
                    }
                }
                if (isset($hits_by_id[$id])) {
                    $hits_by_id[$id] += $hits;
                } else {
                    $data[]=array(
                        "id"               => $dice['id'],
                        "number_part"      => $dice['number_part'],
                        "revision"         => $dice['revision'],
                        "type"             => $type,
                        "client"           => $dice['client'],
                        "location"         => $dice['location'],
                        "date_acquisition" => $date_acquisition,
                        "owner"            => $dice['owner'],
                        "status"           => $status,
                        "comments"         => $dice['comments'],
                        "number_part_dos"  => $dice['number_part_dos'],
                        "number_part_id"   => $dice['number_part_id'],
                        "hits"             => $hits,
                        "option"           => $options
                    );
                    $hits_by_id[$id] = $hits;
                }
            }

            foreach ($data as &$item) {
                $id = $item["id"];
                $item["hits"] = number_format($hits_by_id[$id]);
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function obsolet_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $status = '(4)';
            $dices= $this->dices->get_rows($status);
            $data = [];
            $status_exist = ['','Reparación','Mejora','Activo','Obsoleto','Validación','Cliente'];
            $type_exist = ['','Dado','Lona','Lona parcial','Plasta suelta','Master'];
            $hits_by_id = [];
            foreach ($dices as $key => $dice) {
                $id = $dice['id'];
                $hits = 0;
                $date_acquisition = !empty($dice['date_acquisition'])  ?  date('Y-m-d', strtotime($dice['date_acquisition'])) : 'N/A' ;
                $type = $type_exist[$dice['type']]??'N/A';
                $status = $status_exist[$dice['status']]??'N/A';
                $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                if (in_array(18, $_SESSION['privileges_dss'])) {
                    $options .= '
                    <a class="dropdown-item" data-toggle="modal" data-target="#EditDicesModal" data-id="'.$dice['id'].'"><i class="fas fa-edit"></i> Editar</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#EditStatusModal" data-id="'.$dice['id'].'"><i class="fas fa-unlock"></i> Estatus</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#arrivalTimeModal" data-id="'.$dice['id'].'"><i class="fas fa-calendar"></i> Fecha llegada</a>
                    <a class="dropdown-item" data-toggle="modal" data-target="#NumberPartIdModal" data-id="'.$dice['id'].'"><i class="far fa-hand-point-right"></i> Np DOS</a>
                ';
                }
                if (in_array(68, $_SESSION['privileges_dss'])) {
                    $options.='  <a class="dropdown-item" href="javascript:void(0);" onclick="delete_dice(\''. $dice['id'] .'\')"><i class="far fa-trash-alt"></i> Eliminar</a>';

                }
                $options.='</div>
                            </div>';
                if (!empty($dice['hits'])  && !in_array($dice['type'], [3, 4, 5])) {
                    if (!empty($dice['cavity']) && $dice['cavity'] !== 0) {
                        $hits = $dice['hits'] / $dice['cavity'];
                    } else {
                        $hits = $dice['hits'];
                    }
                }
                if (isset($hits_by_id[$id])) {
                    $hits_by_id[$id] += $hits;
                } else {
                    $data[]=array(
                        "id"               => $dice['id'],
                        "number_part"      => $dice['number_part'],
                        "revision"         => $dice['revision'],
                        "type"             => $type,
                        "client"           => $dice['client'],
                        "location"         => $dice['location'],
                        "date_acquisition" => $date_acquisition,
                        "owner"            => $dice['owner'],
                        "status"           => $status,
                        "comments"         => $dice['comments'],
                        "number_part_dos"  => $dice['number_part_dos'],
                        "number_part_id"   => $dice['number_part_id'],
                        "hits"             => $hits,
                        "option"           => $options
                    );
                    $hits_by_id[$id] = $hits;
                }
            }

            foreach ($data as &$item) {
                $id = $item["id"];
                $item["hits"] = number_format($hits_by_id[$id]);
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function addInventoryModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $parts = new PartsModel;
            $number_parts = $parts->get_parts();
            $number_parts =array_reverse ($number_parts);
            echo $this->twig->render($this->route . 'modals/addInventoryModal.html', compact('number_parts'));
        }
    }

    public function add_inventory(){
       if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){

        $this->dices->number_part      =$_POST['number_part'];
        $this->dices->revision         =$_POST['revision'];
        $this->dices->type             =$_POST['type'];
        $this->dices->client           =$_POST['client'];
        $this->dices->location         =$_POST['location'];
        $this->dices->owner            =$_POST['owner'];
        $this->dices->status           =$_POST['status'];
        $this->dices->comments         =$_POST['comments'];
        if ($dices=$this->dices->add()) {
                $this->dices_acquisition->add($dices,$_POST['date_acquisition']);
            if ($_POST['np_dos'] != null and  $_POST['np_dos'] != '' ) {
                $this->dices_relation->add($dices,$_POST['np_dos']);
            }
            header('Location: ' . APP_NAME . CONTROLLER . 'inventory/addsussefull');
        }else{
            header('Location: ' . APP_NAME . CONTROLLER . 'inventory/addError');
        }
       }
    }
    public function update_npdos(){
        $id = $_POST['id'];
        $this->dices_relation->delete($id);
        if($_POST['number_part_id'] ){
            foreach ($_POST['number_part_id'] as $key => $value) {
                $this->dices_relation->add($id,$value);
            }
        }
        header('Location: ' . APP_NAME . CONTROLLER . 'inventory');
    }

    public function EditDicesModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $dice=$this->dices->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/EditDicesModal.html', compact('dice'));
        }
    }

    public function edit_date(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id = $_POST['id'];
            $this->dices_acquisition->delete($id);
            foreach ($_POST['date_acquisition'] as $key => $value) {
                $this->dices_acquisition->add($id,$value);
            }
            header('Location: ' . APP_NAME . CONTROLLER . 'inventory');
        }
    }

    public function update_inventory(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->dices->number_part    = $_POST['number_part'];
            $this->dices->revision       = $_POST['revision'];
            $this->dices->type           = $_POST['type'];
            $this->dices->client         = $_POST['client'];
            $this->dices->location       = $_POST['location'];
            $this->dices->owner          = $_POST['owner'];
            $this->dices->comments       = $_POST['comments'];
            $this->dices->id             = $_POST['id'];
            if ($this->dices->update()) {
                header('Location: ' . APP_NAME . CONTROLLER . 'inventory/update_success');
            }else{
                echo '<pre>';
                var_dump("no se pudo");
                die();

            }
        }
    }

    public function EditStatusModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $dice=$this->dices->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/EditStatusModal.html', compact('dice'));
        }
    }

    public function arrivalTimeModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id = $_POST['id'];
            $dices_acquisition= $this->dices_acquisition->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/arrivalTimeModal.html', compact('id','dices_acquisition'));
        }
    }

    public function update_status_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->dices->status = $_POST['status'];
            $this->dices->id     = $_POST['id'];
            if ($this->dices->update_status_dice()) {
                header('Location: ' . APP_NAME . CONTROLLER . 'inventory/update_success');
            }
        }
    }


    public function delete_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
                $response = 0;
            $this->dices->id     = $_POST['id'];
            if ($this->dices->delete_dice()) {
                $response = 1;
            }
            echo json_encode($response);
        }
    }

    public function maintenance_dices_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
        $maintenances=$this->dices_maintenance->get_rows();
        $data = [];
            foreach ($maintenances as $key => $maintenance) {
                switch ($maintenance['type_dice']) {
                    case 1:
                        $type_dice = "Dado";
                        break;
                    case 2:
                        $type_dice = "Lona";
                        break;
                    case 4:
                        $type_dice = "Plasta";
                        break;
                    case 5:
                        $type_dice = "Master";
                        break;
                }
                if ($maintenance['active']=='1') {

                    if ($maintenance["time_out"] == NULL ){
                        $date1 = new DateTime($maintenance['date_added']);
                        $date2 = new DateTime("now");
                        $diff = $date1->diff($date2);
                        $timeout ='<a class="text-danger">'.$diff->d." "."dias"." ".$diff->h." "."horas"." ".$diff->i." ". "min".'<a>';
                    }
                    if ( $maintenance["time_out"] != NULL){
                        $time_out = $maintenance["time_out"];
                        list($day,$hour,$min) = explode("-",$time_out);
                        $timeout ='<a class = "text-danger">'.$day." "."dias"." ". $hour." "."horas"." ".$min." "."minutos"." "."Cerrado".'</a>';
                    }
                    $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if (in_array(20, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" data-toggle="modal" data-target="#RepairActionModal" data-id="'.$maintenance['id'].'"><i class="fas fa-tools"></i> Reparacion</a>
                        ';
                        }
                        if (in_array(22, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item" href="javascript:void(0);" onclick="finish_order_dice(\''. $maintenance['id'] .'\')"><i class="fas fa-check text-success"></i> Cerrar Orden</a>
                        ';
                        }
                        if (in_array(21, $_SESSION['privileges_dss'])) {
                            $options.='  <a class="dropdown-item" href="javascript:void(0);" onclick="delete_order_dice(\''. $maintenance['id'] .'\')"><i class="far fa-trash-alt text-danger"></i> Eliminar</a>';
                        }
                        $options.='
                        </div>
                    </div>';
                    $data[]=array(
                        "id"                 => '<a>'.$maintenance['id'].'</a>'. '<a>  </a>'. '<a href="javascript:void(0);" onclick="RepairReportdiceModal(\''. $maintenance['id'] .'\')"> <i class="fas fa-book"></i></a>',
                        "requester"          => $maintenance['requester'],
                        "number_part"        => $maintenance['number_part'],
                        "fail_id"            => $maintenance['fail_desc'],
                        "description"        => $maintenance['description'],
                        "corrective_actions" => $maintenance['corrective_actions'],
                        "date_added"         => $maintenance['date_added'],
                        "time_out"           => $timeout,
                        "type_dice"           => $type_dice,
                        "coments"            => $maintenance['coments'],
                        "option"             => $options
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function finish_dices_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
        $maintenances=$this->dices_maintenance->get_rows();
        $data = [];
       
            foreach ($maintenances as $key => $maintenance) {
                if ($maintenance['active']=='2') {

                    if ($maintenance["time_out"] == NULL ){
                        $date1 = new DateTime($maintenance['date_added']);
                        $date2 = new DateTime("now");
                        $diff = $date1->diff($date2);
                        $timeout ='<a class="text-danger">'.$diff->d." "."dias"." ".$diff->h." "."horas"." ".$diff->i." ". "min".'<a>';
                    }
                    if ( $maintenance["time_out"] != NULL){
                        $time_out = $maintenance["time_out"];
                        list($day,$hour,$min) = explode("-",$time_out);
                        $timeout ='<a class = "text-danger">'.$day." "."dias"." ". $hour." "."horas"." ".$min." "."minutos"." "."Cerrado".'</a>';
                    }
                    $options='<div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if (in_array(20, $_SESSION['privileges_dss'])) {
                            $options .= '
                        ';
                        }
                        if (in_array(21, $_SESSION['privileges_dss'])) {
                            $options.='  <a class="dropdown-item" href="javascript:void(0);" onclick="delete_order_dice(\''. $maintenance['id'] .'\')"><i class="far fa-trash-alt"></i> Eliminar</a>';
                        }
                        $options.='
                        </div>
                    </div>';
                    $data[]=array(
                        "id"                 => $maintenance['id'],
                        "requester"          => $maintenance['requester'],
                        "number_part"        => $maintenance['number_part'],
                        "fail_id"            => $maintenance['fail_desc'],
                        "description"        => $maintenance['description'],
                        "corrective_actions" => $maintenance['corrective_actions'],
                        "date_added"         => $maintenance['date_added'],
                        "time_out"           => $timeout,
                        "date_finish"        => $maintenance['date_finish'],
                        "coments"            => $maintenance['coments'],
                        "option"             => $options
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function NewWorkOrderModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'modals/NewWorkOrderModal.html');
        }
    }

    public function add_New_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id= $_POST['dice_id'];
            if ($dice=$this->dices->get_row($id)) {

                    $this->dices_maintenance->requester_id = $_POST['requester_id'];
                    $this->dices_maintenance->dice_id      = $_POST['dice_id'];
                    $this->dices_maintenance->fail_id      = $_POST['fail_id'];
                    $this->dices_maintenance->description  = $_POST['description'];
                    $this->dices_maintenance->coments      = $_POST['coments'];
                    if ($this->dices_maintenance->add()){
                        $this->dices->id      = $_POST['dice_id'];
                        if ($this->dices->status_rep()) {
                            header('Location: ' . APP_NAME . CONTROLLER . 'work_orders');
                            exit();
                        }else {
                            echo '<pre>';
                            var_dump('no se logro');
                            die();
                        }
                    }
                    else{
                       echo 'no se pudo';

                    }
            }
        }
    }


    public function RepairActionModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $dice= $this->dices_maintenance->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/RepairActionModal.html', compact('dice'));
        }
    }

    public function add_repair_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->dices_maintenance->corrective_actions = $_POST['corrective_actions'];
            $this->dices_maintenance->coments            = $_POST['coments'];
            $this->dices_maintenance->responsable_id     = $_POST['responsable_id'];
            $this->dices_maintenance->id                 = $_POST['id'];
            if ($this->dices_maintenance->add_repair_dice()) {
                $this->dices->id      = $_POST['dice_id'];
                header('Location: ' . APP_NAME . CONTROLLER . 'work_orders');

            }else{
                echo '<pre>';
                var_dump('no se pudo');
                die();
            }
        }
    }


    public function delete_order_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->dices_maintenance->id                 = $_POST['id'];
            if ($this->dices_maintenance->delete_order_dice()) {
                return true;
            } else {
                return false;
            }
        }
    }
    public function finish_order_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $dice_maintenance= $this->dices_maintenance->get_row($_POST['id']);
            $date1 = new DateTime($dice_maintenance['date_added']);
            $date2 = new DateTime("now");
            $diff = $date1->diff($date2);
            $timeout = (($diff->d)."-". ($diff->h)."-".($diff->i));
            $this->dices_maintenance->time_out           = $timeout;
            $this->dices_maintenance->id                 = $_POST['id'];
            if ($this->dices_maintenance->finish_order_dice()) {
                $this->dices->id      = $dice_maintenance['dice_id'];
                if ($this->dices->status_finish()) {
                    return true;
                }
                else{
                    echo '<pre>';
                    var_dump('no se logro');
                    die();
                }
            } else {
                return false;
            }
        }
    }


    public function get_fail(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
        $fails=$this->dices_fail->get_descriptions($_POST['type']);
        echo json_encode($fails);
        }
    }


    public function get_dice(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
        $dices=$this->dices->get_descriptions($_POST['type']);
        echo json_encode($dices);
        }
    }


    public function RepairReportdiceModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $dice= $this->dices_maintenance->get_row($_POST['id']);

            echo $this->twig->render($this->route . 'modals/repairStatusdicesModalContent.html', compact('dice'));
        }
    }

///////////////////actividades tabla principal y opciones de finalizado//////////////////
    

    public function modal_event(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $part = $this->new_part->get_row($_POST['id']);
            if ($part['activities'] == 0) {
                $porcent=  0;
            }else{
                $porcent = ($part['complete']*100)/ $part['activities'];
                $porcent = round($porcent, 2);
            }
            $progress = '<div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuenow="'.$porcent.'" aria-valuemin="0" aria-valuemax="'.$part['activities'].'" style="width: '.$porcent.'%"> '.$porcent.' %</div>';
            echo $this->twig->render($this->route . 'modals/modal_event.html', compact('part','progress'));
        }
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

