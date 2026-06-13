<?php
class Maintenance{

private $twig;
private $route;
private $machinery;
private $maintenances;
private $maintenance_tecnical;
private $dss_users;
private $maintenancetypes;
private $repair_types;
private $privileges_users;
private $repair_description;
private $picture_before;
private $picture_after;
private $picture_old;
    public function __construct($twig,$mail) {
        $this->twig                  = $twig;
        $this->route                 = 'views/maintenance/';
        $this->machinery             = new MachineryModel();
        $this->maintenances          = new MaintenanceModel();
        $this->maintenance_tecnical  = new MaintenanceTecnicalModel();
        $this->dss_users             = new UsersModel();
        $this->maintenancetypes      = new MaintenanceTypeModel();
        $this->repair_types          = new RepairTypeModel();
        $this->privileges_users      = new PrivilegesUsersModel();
        $this->repair_description    = new RepairDescriptionModel();
        $this->picture_before        = new MaintenancePictureBeforeModel();
        $this->picture_after         = new MaintenancePictureAfterModel();
        $this->picture_old        = new MaintenancePictureOldModel();
    }

    public function correctives($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'correctives.html', compact('result'));
        }
    }
    public function continuous_improvement($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'continuous_improvement.html', compact('result'));
        }
    }

    //tabla de mantenimientos
    public function maintenance_corrective_table(){
        $maintenances = $this->maintenances->get_rows();
        $data = [];
        foreach($maintenances as $key => $maintenance ){
            if($maintenance['active']!=0 and $maintenance['status_name'] != 'finalizada'){
                $options = '<div class="dropdown">
                    <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">';
                    if (in_array(9, $_SESSION['privileges_dss']) && $maintenance['status_name'] != 'finalizada') {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" onclick="addResponsableModal(\''. $maintenance['id'] .'\')"> <i class="text-center fas fa-briefcase" style="min-width: 20px"></i>Asignar</a>';
                    }
                    if (in_array(10, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" onclick="attendModal(\''. $maintenance['id'] .'\')"> <i class="text-center fas fa-tools" style="min-width: 20px"></i>Atender</a>';
                    }
                    if (in_array(8, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item hover-success " href="javascript:void(0);" onclick="delete_order(\''. $maintenance['id'] .'\')"><i class="text-center fas fa-times" style="min-width: 20px"></i>Eliminar orden</a>';
                    }
                    if (in_array(31, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item hover-success " href="javascript:void(0);" onclick="dimiss_alert(\''. $maintenance['id'] .'\')"><i class="text-center far fa-bell" style="min-width: 20px"></i>Desactivar alarma</a>';
                    }
                    if (in_array(35, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item hover-success" href="javascript:void(0);" onclick="change_typeModal(\''. $maintenance['id'] .'\')"><i class="text-center fas fa-exchange-alt" style="min-width: 20px"></i>Tipo Mantenimiento</a>';
                        $options .= '<a class="dropdown-item hover-success" href="javascript:void(0);" onclick="PictureRepold(\''. $maintenance['id'] .'\')"><i class="text-center fas fa-camera" style="min-width: 20px"></i>Foto Desc</a>
                        ';
                    }
                        $options .= '<a class="dropdown-item hover-success " href="javascript:void(0);" onclick="processOrderModal(\''. $maintenance['id'] .'\')"><i class="text-center fas fa-check-circle" style="min-width: 20px"></i>Finalizar orden</a>
                    </div>
                </div>';
                if ($maintenance['maintenance_type'] == "Correctivo" and $maintenance["time_out"] == NULL ){
                    $timeout = self::time_lapset($maintenance['date_added']);
                }
                if ($maintenance['maintenance_type'] == "Correctivo" and $maintenance["time_out"] != NULL and $maintenance['status_name'] == "rechazada" ){
                    $timeout = self::time_lapset($maintenance['date_added']);
                    }
                if ($maintenance['maintenance_type'] == "Correctivo" and $maintenance["time_out"] != NULL and $maintenance['status_name'] == "asignada" ){
                    $timeout = self::time_lapset($maintenance['date_added']);
                    }
                if ($maintenance['maintenance_type']== "Correctivo" and $maintenance["time_out"] != NULL and $maintenance['status_name'] == "atendida"){
                    $time_out = $maintenance["time_out"];
                    list($day,$hour,$min) = explode("-",$time_out);
                    $timeout ='<a class = "text-danger">'.$day." "."dias"."<p> ". $hour." "."horas"."<p> ".$min." "."minutos"." "."Cerrado".'</a>';
                }
                if ($maintenance['maintenance_type'] != "Correctivo"){
                  $timeout =("N/A");
                }

                // if (is_null($maintenance['upload_img_before']) && is_null($maintenance['upload_img_old'])) {
                //     $html_before = '';
                // }else{
                //     $html_before = ' <a  style="color:green;" href="javascript:void(0);" onclick="ShowImgRepBefore('.$maintenance['order_tecnical'].' )"><i class="text-center fas fa-file-image"></i></a>';
                // }
                // if (is_null($maintenance['upload_img_after'])) {
                //     $html_after = '';
                // }else{
                //     $html_after = ' <a  style="color:green;" href="javascript:void(0);" onclick="ShowImgRepAfter('.$maintenance['order_tecnical'].' )"><i class="text-center fas fa-file-image"></i></a>';
                // }
                if ( is_null($maintenance['upload_img_old'])) {
                    $html_before = '';
                }else{
                    $html_before = ' <a  style="color:green;" href="javascript:void(0);" onclick="ShowImgRepOld('.$maintenance['id'].' )"><i class="text-center fas fa-file-image"></i></a>';
                }
                $data[] = array(
                    "id"                    => '<a>'.$maintenance['id'].'</a>'. '<a>  </a>'. '<a href="javascript:void(0);" onclick="RepairReportModal(\''. $maintenance['id'] .'\')"> <i class="fas fa-book"></i></a>',
                    "requester"             => ucwords($maintenance['requester']),
                    "maintenance_type"      => $maintenance['maintenance_type'],
                    "machinery_description" => ( $maintenance['machinery_description'] == '' ? 'N/A' : $maintenance['machinery_description'] ) ,
                    "description"           => ucwords($maintenance['description']) . " ".$html_before,
                    "status_name"           => ucwords($maintenance['status_name']),
                    "responsable"           => ( $maintenance['responsable'] == '' ? 'Sin asignar' : ucwords($maintenance['responsable']) ),
                    "corrective_actions"    => $maintenance['corrective_actions'] ,
                    // "corrective_actions"    => $maintenance['corrective_actions'] ." ". $html_after,
                    "date_added"            => $maintenance['date_added'],
                    "date_assignment"       => $maintenance['date_assignment'],
                    "date_attention"        => $maintenance['date_attention'],
                    "time_out"              => $timeout,
                    "date_rejection"        => $maintenance['date_rejection'],
                    "date_finish"           => $maintenance['date_finish'],
                    "coments"               => ucwords($maintenance['coments']),
                    "options"               => $options,
                );
            }
        }
        echo json_encode(array("data" => $data));
    }

    public function time_lapset($dateAdded){
        $date1 = new DateTime($dateAdded);
        $date2 = new DateTime("now");
        $diff = $date1->diff($date2);
        $timeout ='<a class="text-danger">'.$diff->d." "."dias"."<p> ".$diff->h." "."horas"."<p> ".$diff->i." ". "min".'<a>';
        return $timeout;

    }
    //talbla ordenes finalizadas
    public function maintenance_finish(){
        $maintenances = $this->maintenances->get_rows();
        $data = [];

        foreach($maintenances as $key => $maintenance ){
            if($maintenance['active']!=0 and $maintenance['status_name'] == 'finalizada'){
            $options = '<div class="dropdown">
                <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Opciones
                </button>
                <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">
                    ';
                    //condicion para no asignar a orden finalizada
                    if ($maintenance['status_name'] == 'finalizada') {
                        $options .= '
                        <a class="dropdown-item-text" href="javascript:void(0);" onclick="no_privileges()">
                        <i class="text-center fas fa-briefcase" style="min-width: 20px"></i>
                        Asignar
                         </a>';
                    } else {
                        $options .= '
                        <a class="dropdown-item-text" href="javascript:void(0);" onclick="addResponsableModal(\''. $maintenance['id'] .'\')">
                        <i class="text-center fas fa-briefcase" style="min-width: 20px"></i>
                        Asignar
                         </a>';
                    }

                    $options .= '
                     <a class="dropdown-item-text" href="javascript:void(0);" onclick="attendModal(\''. $maintenance['id'] .'\')">
                    <i class="text-center fas fa-tools" style="min-width: 20px"></i>
                    Atender
                     </a>
                    <a class="dropdown-item hover-success " href="javascript:void(0);" onclick="processOrderModal(\''. $maintenance['id'] .'\')">
                    <i class="text-center fas fa-check-circle" style="min-width: 20px"></i>
                    Finalizar orden
                    </a>
                </div>
            </div>';
            if ($maintenance['maintenance_type'] == "Correctivo" and $maintenance["time_out"] == NULL ){
            $date1 = new DateTime($maintenance['date_added']);
            $date2 = new DateTime("now");
            $diff = $date1->diff($date2);
            $timeout ='<a class="text-danger">'.$diff->d." "."dias"." ".$diff->h." "."horas"." ".$diff->i." ". "min".'<a>';
            }
            if ($maintenance['maintenance_type']== "Correctivo" and $maintenance["time_out"] != NULL){
            $time_out = $maintenance["time_out"];
            list($day,$hour,$min) = explode("-",$time_out);
            $timeout ='<a class = "text-danger">'.$day." "."dias"." ". $hour." "."horas"." ".$min." "."minutos"." "."Cerrado".'</a>';
            }
            if ($maintenance['maintenance_type'] != "Correctivo"){
            $timeout =("N/A");
            }
            $data[] = array(
              "id"                    => '<a>'.$maintenance['id'].'</a>'. '<a>  </a>'. '<a href="javascript:void(0);" onclick="RepairReportModal(\''. $maintenance['id'] .'\')"> <i class="fas fa-book"></i></a>',
              "requester"             => ucwords($maintenance['requester']),
              "maintenance_type"      => $maintenance['maintenance_type'],
              "machinery_description" => ( $maintenance['machinery_description'] == '' ? 'N/A' : $maintenance['machinery_description'] ),
              "description"           => ucwords($maintenance['description']),
              "status_name"           => ucwords($maintenance['status_name']),
              "responsable"           => ( $maintenance['responsable'] == '' ? 'Sin asignar' : ucwords($maintenance['responsable']) ),
              "corrective_actions"    => $maintenance['corrective_actions'],
              "date_added"            => $maintenance['date_added'],
              "date_assignment"       => $maintenance['date_assignment'],
              "date_attention"        => $maintenance['date_attention'],
              "time_out"              => $timeout,
              "date_rejection"        => $maintenance['date_rejection'],
              "date_finish"           => $maintenance['date_finish'],
              "coments"               => ucwords($maintenance['coments']),
              "options"               => $options,
            );
        }


        }
        echo json_encode(array("data" => $data));
    }

    public function addResponsableModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $users = $this->dss_users->get_rows();
            $maintenances=$this->maintenances->get_row($_POST['id']);
            $id = $_POST['id'];
            echo $this->twig->render( $this->route . 'modals/addResponsableModalContent.html', compact('users','id','maintenances'));
        }
    }

    public function addNewOrdermodal() {
        $maintenances = $this->maintenances->get_rows();
        $maintenancetypes = $this->maintenancetypes->get_rows();
        $machinery = $this->machinery->get_rows();
        echo $this->twig->render($this->route . 'modals/addNewOrdermodal.html', compact('maintenances','maintenancetypes', 'machinery') );
    }

    public function add_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){

            $this->maintenances->requester_id = $_POST['requester_id'];
            $this->maintenances->type         = $_POST['type'];
            $this->maintenances->machinery_id = $_POST['machinery_id'] ?? null;
            $this->maintenances->description  = $_POST['description'];
            $this->maintenances->status       = '1';
            $this->maintenances->coments      = $_POST['coments'];
            if ($this->maintenances->add()){
                if ($_POST['type']==1) {
                    $id=$_POST['machinery_id'];
                    $this->machinery->status_maquinery($id);
                    header('Location: ' . APP_NAME . CONTROLLER . 'correctives');
                    exit();
                }else{
                    header('Location: ' . APP_NAME . CONTROLLER . 'correctives');
                    exit();
                }
            }
            else{
               echo 'no se pudo';

            }
        }
    }

    public function assign_responsable(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->maintenances->responsable_id = $_POST['responsable'];
            $this->maintenances->id             = $_POST['id'];
            $this->maintenances->status         = $_POST['status'];
            if ($this->maintenances->assign_responsable()) {
                header('Location: '. APP_NAME . CONTROLLER .'correctives');
                exit();
            } else {
                echo '<pre>';
                var_dump('Nel pastel');
                die();
            }
        }
    }

    public function machinery(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'machinery.html');
        }
    }

    public function machinery_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($machinery = $this->machinery->get_rows()) {
                foreach($machinery as $machine){
                    $file_exist = file_exists('/var/www/html/dss/_assets/images/machinery/' . $machine['id'] .'.jpg');
                    $actions = '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                    if (in_array(12, $_SESSION['privileges_dss'])) {
                        if ($file_exist) {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$machine['id'].'" data-target="#updateImageModal"><i class="fas fa-camera"></i> Actualizar fotografia</a>';
                        } else {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$machine['id'].'" data-target="#uploadImageModal"><i class="fas fa-camera"></i> Agregar fotografia</a>';
                        }
                    }
                    if (in_array(13, $_SESSION['privileges_dss'])) {
                        $actions .= '
                        <a class="dropdown-item" data-toggle="modal" data-id="'.$machine['id'].'" data-target="#EditMachineryModal"><i class="far fa-edit"></i> Editar maquinaria</a>';
                    }
                       $actions .= '</div>
                                </div>
                                ';

                    $id = str_pad($machine['id_local'], 3, "0", STR_PAD_LEFT);
                    $data[] = array(
                        'id'                    => $id,
                        'machinery_description' => '<a href="javascript:void(0);" onClick="show_image(\''. $machine['id'] .'\' , \''. $machine['machinery_description'] .'\')">'. ucfirst($machine['machinery_description']) .'</a>',
                        'brand'                 => ucfirst($machine['brand']),
                        'type'                  => $machine['type'],
                        'model'                 => $machine['model'],
                        'serial_number'         => $machine['serial_number'],
                        'voltage'               => $machine['voltage'],
                        'stream'                => $machine['stream'],
                        'air_consumption'       => $machine['air_consumption'],
                        'lubricant'             => $machine['lubricant'],
                        'power'                 => $machine['power'],
                        'torque'                => $machine['torque'],
                        'comments'              => $machine['comments'],
                        'commissioning_date'    => $machine['commissioning_date'],
                        'status'                => $machine['status'],
                        'actions'               => $actions
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function addMachineryModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'modals/addMachineryModal.html');
        }
    }

    public function addMachinery(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->machinery->machinery_description = $_POST['machinery_description'];
            $this->machinery->brand                 = $_POST['brand'];
            $this->machinery->type                  = $_POST['type'] ?? null;
            $this->machinery->model                 = $_POST['model'] ?? null;
            $this->machinery->serial_number         = $_POST['serial_number'] ?? null;
            $this->machinery->voltage               = $_POST['voltage'];
            $this->machinery->stream                = $_POST['stream'];
            $this->machinery->air_consumption       = $_POST['air_consumption'];
            $this->machinery->lubricant             = $_POST['lubricant'] ?? null;
            $this->machinery->power                 = $_POST['power'] ?? null;
            $this->machinery->torque                = $_POST['torque'] ?? null;
            $this->machinery->comments              = $_POST['comments'] ?? null;
            $this->machinery->commissioning_date    = $_POST['commissioning_date'] ?? null;
            if ($this->machinery->add()) {
                header('Location: ' . APP_NAME . CONTROLLER . 'machinery');
              }
              else{

              }
        }
    }

    public function show_image(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $machine = $this->machinery->get_row($_POST['id']);
            $microtime = microtime();
            echo $this->twig->render($this->route . 'modals/show_image.html', compact('machine','microtime'));
        }
    }
    public function delete_order(){
        $id = $_POST['id'] ?? false;
        $active = "0";
        if ($this->maintenances->delete_order($id,$active)){
            echo 1 ;
        }else{
            echo "no se pudo";
        }
    }
    public function attendModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $users = $this->dss_users->get_rows();
            $maintenances=$this->maintenances->get_row($_POST['id']);
            $id = $_POST['id'];
            $repair_types =$this->repair_types->get_rows();
            $repair_description =$this->repair_description->get_rows();
            echo $this->twig->render( $this->route . 'modals/attendModalContent.html', compact('users','id','maintenances','repair_types','repair_description'));
        }
    }
    public function attend_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $date1 = new DateTime($_POST['date_added']);
            $date2 = new DateTime("now");
            $diff = $date1->diff($date2);
            $timeout = (($diff->d)."-". ($diff->h)."-".($diff->i));
            $this->maintenances->id                 = $_POST['id'];
            $this->maintenances->status             = $_POST['status'];
            $this->maintenances->corrective_actions = $_POST['corrective_actions'];
            $this->maintenances->repair_type        = $_POST['repair_type_desc'];
            $this->maintenances->timeout            = $timeout;
            $this->maintenances->responsable_id     = $_POST["responsable_attend"];
            if ($this->maintenances->attend_order()) {
                // echo 1;
                header('Location: '. APP_NAME . CONTROLLER .'correctives');
                exit();
            } else {
                // echo 0;
                echo '<pre>';
                var_dump('Nel pastel');
                die();
            }
        }
    }
    public function end_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->maintenances->id = $_POST['id'];
            if ($this->maintenances->end_order()){
                if ($this->machinery->status_pass($_POST['machinery_id'])) {
                    header('Location: '. APP_NAME . CONTROLLER .'correctives');
                    exit();
                }else {
                    header('Location: '. APP_NAME . CONTROLLER .'correctives');
                    exit();
                }
            }else{
                echo "no se pudo";
            }
        }
    }

    public function clinicalfile(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $maintenances = $this->maintenances->get_rows();
            $machinerys = $this->machinery->get_rows();
            $cont= count($maintenances);
            echo $this->twig->render($this->route . 'clinicalfile.html',compact('maintenances','cont','machinerys'));
        }
    }

    public function processOrderModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id           = $_POST['id'];
            $users        = $this->dss_users->get_rows();
            $maintenances = $this->maintenances->get_row($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/processOrderModal.html', compact('users','id','maintenances'));
        }
    }

    public function change_typeModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $maintenance=$this->maintenances->get_row($_POST['id']);
            $id = $_POST['id'];
            $maintenancetypes = $this->maintenancetypes->get_rows();
            echo $this->twig->render( $this->route . 'modals/change_typeModal.html', compact('maintenancetypes','id','maintenance'));
        }
    }

    public function change_type(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->maintenances->type = $_POST['type'];
            $this->maintenances->id = $_POST['id'];
            if ($this->maintenances->change_type()){
                header('Location: '. APP_NAME . CONTROLLER .'correctives');
                    exit();
            }else{
                echo '<pre>';
                var_dump("no se pudo");
                die();
            }
        }
    }

    public function refuse_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->maintenances->id = $_POST['id'];
            if ($this->maintenances->refuse_order()){
                echo 1 ;
            }else{
                echo "no se pudo";
            }
        }
    }


    public function RepairReportModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $maintenances=$this->maintenances->get_row($_POST['id']);
            $time_out = $maintenances["time_out"];
            list($day,$hour,$min) = explode("-",$time_out);
            $date1 = new DateTime($maintenances['date_added']);
            $date2 = new DateTime("now");
            $diff = $date1->diff($date2);
            // echo '<pre>';
            // var_dump($maintenances);
            // die();

            // $ago = $this->datetimeDiffDays($maintenances['date_added']);//calcular diferencia de fechas
            echo $this->twig->render($this->route . 'modals/repairStatusModalContent.html', compact('maintenances','diff','day','hour','min'));
        }
    }

    public function uploadImageModal() {
        $machinery = $this->machinery->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/uploadImageModal.html',compact('machinery'));
    }
    public function updateImageModal() {
        $machinery = $this->machinery->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/updateImageModal.html',compact('machinery'));
    }

    public function upload_image() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($_FILES['image']['name'] == '') {
                die('No se cargo la imagen');
            } else {
                if ($image = $this->uploadImage()) {
                    header('Location: '. APP_NAME . CONTROLLER .'machinery');
                    exit();
                } else {
                    die('Error al cargar imagen');
                }
            }
        }
    }

    public function uploadImage() {
        if ($_FILES['image']['type'] != 'image/jpeg') {
            return false;
        } else {
            $name = $_POST['id_image'] . ".jpg";
            $target_dir = "/var/www/html/dss/_assets/images/machinery/";
            $target_file = $target_dir . basename($name);
            if (!file_exists($target_file)) {
                if( move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                    return $name;
                }else{
                    return false;
                }
            } else {
                die('Ya existe una imagen con este nombre. Cambie el nombre de la imagen y vuelva a intentar.');
            }
        }
    }

    public function update_image(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($_FILES['image']['name'] == '') {
                die('No se cargo la imagen');
            } else {
                if ($image = $this->updateimage()) {
                    header('Location: '. APP_NAME . CONTROLLER .'machinery');
                    exit();
                } else {
                    die('Error al cargar anuncio');
                }
            }
        }
    }
    public function updateimage(){
        if($_FILES['image']['type'] != 'image/jpeg'){
            return false;
        } else {
            $target_dir = "/var/www/html/dss/_assets/images/machinery/";
            $name = $_POST['id_image'].".jpg";
            if(unlink($target_dir.$name)){
                $target_file = $target_dir . basename($name);
                if( move_uploaded_file($_FILES['image']['tmp_name'], $target_file) ){
                    return $name;
                    exit();
                }else{
                    echo '<pre>';
                    var_dump('no se pudo');
                    die();
                }

            }
        }
    }

    public function EditMachineryModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $machinery = $this->machinery->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/EditMachineryModal.html', compact('machinery'));
        }
    }

    public function edit_machinery(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id_locals = $this->machinery->id_local_get_rows($_POST['id_local']);
            if ( $id_locals == false) {
                $this->machinery->id_local              = $_POST['id_local'] ?? null;
                $this->machinery->machinery_description = $_POST['machinery_description'];
                $this->machinery->brand                 = $_POST['brand'];
                $this->machinery->type                  = $_POST['type'] ?? null;
                $this->machinery->model                 = $_POST['model'] ?? null;
                $this->machinery->serial_number         = $_POST['serial_number'] ?? null;
                $this->machinery->voltage               = $_POST['voltage'];
                $this->machinery->stream                = $_POST['stream'];
                $this->machinery->air_consumption       = $_POST['air_consumption'];
                $this->machinery->lubricant             = $_POST['lubricant'] ?? null;
                $this->machinery->power                 = $_POST['power'] ?? null;
                $this->machinery->torque                = $_POST['torque'] ?? null;
                $this->machinery->comments              = $_POST['comments'] ?? null;
                $this->machinery->commissioning_date    = $_POST['commissioning_date'] ?? null;
                $this->machinery->id                    = $_POST['id'];
                if ($this->machinery->update_machinery()){
                    header('Location: ' . APP_NAME . CONTROLLER . 'machinery');
                }else{
                    echo '<pre>';
                    var_dump('no se pudo');
                    die();
                }
            }else {
                if ($id_locals['id'] == $_POST['id']) {
                    $this->machinery->id_local              = $_POST['id_local'] ?? null;
                    $this->machinery->machinery_description = $_POST['machinery_description'];
                    $this->machinery->brand                 = $_POST['brand'];
                    $this->machinery->type                  = $_POST['type'] ?? null;
                    $this->machinery->model                 = $_POST['model'] ?? null;
                    $this->machinery->serial_number         = $_POST['serial_number'] ?? null;
                    $this->machinery->voltage               = $_POST['voltage'];
                    $this->machinery->stream                = $_POST['stream'];
                    $this->machinery->air_consumption       = $_POST['air_consumption'];
                    $this->machinery->lubricant             = $_POST['lubricant'] ?? null;
                    $this->machinery->power                 = $_POST['power'] ?? null;
                    $this->machinery->torque                = $_POST['torque'] ?? null;
                    $this->machinery->comments              = $_POST['comments'] ?? null;
                    $this->machinery->commissioning_date    = $_POST['commissioning_date'] ?? null;
                    $this->machinery->id                    = $_POST['id'];
                    if ($this->machinery->update_machinery()){
                        header('Location: ' . APP_NAME . CONTROLLER . 'machinery');
                    }else{
                        echo '<pre>';
                        var_dump('no se pudo');
                        die();
                    }
                }else{
                    echo '<pre>';
                    var_dump('ya existe una maquinaria con este ID local');
                    die();
                }
            }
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

    public function search_machinery_table(){
       if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
        $maintenances = $this->maintenances->search_machinery($_POST['machinery_id']);
        $data = [];
        foreach($maintenances as $key => $maintenance ){
            $responsable =ucfirst($maintenance["responsable"]);
            $status_name=ucfirst($maintenance["status_name"]);
            $data[]=array(
                "id"                =>$maintenance["id"],
                "type"              =>$maintenance["maintenance_type"],
                "description"       =>$maintenance["description"],
                "status"            =>$status_name,
                "responsable_id"    =>$responsable,
                "corrective_actions"=>$maintenance["corrective_actions"]
            );

        }
        echo json_encode(array("data" => $data));
       }

    }

    // public function seach_fail_time_table(){
    //     if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
    //         $where = sprintf('t1.`date_added` BETWEEN \'%s\' AND \'%s\'', $_POST['from'] . ' 00:00:00', $_POST['until'] . ' 23:59:59');
    //         $maintenances= $this->maintenances->where_time($where,0);
    //         echo '<pre>';
    //         var_dump($maintenances);
    //         die();
    //     }
    // }

    public function get_descriptions(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $types = $this->repair_description->get_descriptions($_POST['type']);
            echo json_encode($types);
        }
    }

    public function user_now(){
        $usernow= $_SESSION['dss_user'];
        $dep = $usernow[0]['department_id'];
        echo $dep;
    }

    public function new_alert(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $maintenances = $this->maintenances->new_alert();
            if ($maintenances == true) {
                $maintenances = 1;
            }else{
                $maintenances = 2;
            }

            echo $maintenances;
        }
    }

    public function dimiss_alert(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->maintenances->id = $_POST['id'];
            if ($this->maintenances->dimiss_alert()) {
                echo 1 ;
            }else{
                return false;
            }
        }
    }

    public function total_tecnicals(){
        $tecnicals = $this->maintenance_tecnical->get_tecnicals_open();
        echo json_encode($tecnicals);
    }
    public function total_tecnicals_finish(){
        $tecnicals = $this->maintenance_tecnical->get_tecnicals_finish();
        echo json_encode($tecnicals);
    }
    public function table_tecnical(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $orders = $this->maintenance_tecnical->get_orders($_POST['id']);
            $name = $_POST['name'] . ' ' . $_POST['last_name'];
            $id_tecnical = $_POST['id'];
            echo $this->twig->render($this->route.'modals/table_tecnical.html', compact('orders','name','id_tecnical'));
        }
    }
    public function table_tecnical_finish(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $orders = $this->maintenance_tecnical->get_orders_finish($_POST['id']);
            $name = $_POST['name'] . ' ' . $_POST['last_name'];
           // echo json_encode($orders);
            echo $this->twig->render($this->route.'modals/table_tecnical_finish.html', compact('orders','name'));
        }
    }
    public function orders_tecnical(){
        $orders = $this->maintenance_tecnical->get_orders($_POST['id']);
       echo json_encode($orders);
    }

    public function priorityModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $tecnicals = $this->maintenance_tecnical->get_tecnicals_open();
            echo $this->twig->render($this->route.'modals/PriorityModal.html', compact('tecnicals'));
        }
    }
    public function NewOrderModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            echo $this->twig->render($this->route.'modals/NewOrderModal.html');
        }
    }
    public function new_order_format_type_1(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            //$tecnicals = $this->maintenance_tecnical->get_tecnicals();
            $tecnicals = $this->dss_users->get_tecnicals();
            echo $this->twig->render($this->route.'modals/new_order_format_type_1.html', compact('tecnicals'));
        }
    }
    public function new_order_format_type_2(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $tecnicals = $this->dss_users->get_tecnicals();
            $maintenances = $this->maintenances->get_rows_order_ternical();
            echo $this->twig->render($this->route.'modals/new_order_format_type_2.html', compact('tecnicals','maintenances'));
        }
    }
    public function AttendOrderModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/AttendOrderModal.html', compact('order'));
        }
    }

    public function CommentRepModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/CommentRepModal.html', compact('order'));
        }
    }
    public function PictureRepBefore(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);

            echo $this->twig->render( $this->route . 'modals/PictureRepBefore.html', compact('order'));
        }
    }
    public function PictureRepold(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $maintenances=$this->maintenances->get_row($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/PictureRepold.html', compact('maintenances'));
        }
    }
    public function PictureRepAfter(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/PictureRepAfter.html', compact('order'));
        }
    }

    public function ShowImgRepBeforeModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);
            $pictures = $this->picture_before->get_pictures($_POST['id']);
            $pictures_old = $this->picture_old->get_pictures($order['order_id']);
            echo $this->twig->render( $this->route . 'modals/ShowImgRepBeforeModal.html', compact('order','pictures','pictures_old'));
        }
    }
    public function ShowImgRepAfterModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order=$this->maintenance_tecnical->get_row($_POST['id']);
            $pictures = $this->picture_after->get_pictures($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/ShowImgRepAfterModal.html', compact('order','pictures'));
        }
    }
    public function ShowImgRepOldModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            //$order=$this->maintenance_tecnical->get_row($_POST['id']);
            $pictures = $this->picture_old->get_pictures($_POST['id']);
            echo $this->twig->render( $this->route . 'modals/ShowImgRepOldModal.html', compact('pictures'));
        }
    }
    public function form_comment(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 0;
            $this->maintenance_tecnical->comment = $_POST['comment'];
            $this->maintenance_tecnical->id      = $_POST['id'];
            if ($this->maintenance_tecnical->add_comment()) {
                $response = 1;
            }
            echo json_encode($response);
        }
    }
    public function upload_picture_after(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            $id = $this->picture_after->add($_POST['id'],$_SESSION['dss_user'][0]['id']);
            $extension     = pathinfo($_FILES['myfiles']['name'], PATHINFO_EXTENSION);
            $name          = $id.'.'.$extension;
            $target_path   = '/var/www/html/picture_repair_after/';
            $target_file   = $target_path . basename($name);
            if (file_exists($target_file)) {
                unlink($target_file); // Delete the existing file with the same name
            }
            if( move_uploaded_file($_FILES['myfiles']['tmp_name'], $target_file)) {
                $this->picture_after->update_name($name,$id);
                //$this->new_part->upload_master($_POST['id']);
                header('Location:'. APP_NAME . CONTROLLER .'continuous_improvement');
                exit();
             }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
             }
        }
    }

    public function upload_picture_before(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            $id = $this->picture_before->add($_POST['id'],$_SESSION['dss_user'][0]['id']);
            $extension     = pathinfo($_FILES['myfiles']['name'], PATHINFO_EXTENSION);
            $name          = $id.'.'.$extension;
            $target_path   = '/var/www/html/picture_repair/';
            $target_file   = $target_path . basename($name);
            if (file_exists($target_file)) {
                unlink($target_file); // Delete the existing file with the same name
            }
            if( move_uploaded_file($_FILES['myfiles']['tmp_name'], $target_file)) {
                $this->picture_before->update_name($name,$id);
                header('Location:'. APP_NAME . CONTROLLER .'continuous_improvement');
                exit();
             }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
             }
        }
    }
    public function upload_picture_old(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
            $id = $this->picture_old->add($_POST['id'],$_SESSION['dss_user'][0]['id']);
            $extension     = pathinfo($_FILES['myfiles']['name'], PATHINFO_EXTENSION);
            $name          = $id.'.'.$extension;
            $target_path   = '/var/www/html/picture_repair_old/';
            $target_file   = $target_path . basename($name);
            if (file_exists($target_file)) {
                unlink($target_file); // Delete the existing file with the same name
            }
            if( move_uploaded_file($_FILES['myfiles']['tmp_name'], $target_file)) {
                $this->picture_old->update_name($name,$id);
                header('Location:'. APP_NAME . CONTROLLER .'correctives');
                exit();
             }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
             }
        }
    }

    public function form_attend(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 0;
            $order =$this->maintenance_tecnical->get_row($_POST['id']);

            $this->maintenance_tecnical->corrective_actions = $_POST['corrective_actions'];
            $this->maintenance_tecnical->time_out           = $order['time_lapset'];
            $this->maintenance_tecnical->id                 = $_POST['id'];
            if ($this->maintenance_tecnical->add_attend()) {
                $response = 1;
                if ($order['order_id'] != null) {
                    $this->maintenances->corrective_actions = $_POST['corrective_actions'];
                    $this->maintenances->time_out           = $order['time_lapset'];
                    $this->maintenances->responsable_id     = $_SESSION['dss_user'][0]['id'];
                    $this->maintenances->id                 = $order['order_id'];
                    $this->maintenances->attend_order_tecnical();
                }
            }

            echo json_encode($response);
        }
    }
    public function CloseOrderTecnical(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 0;
            $order =$this->maintenance_tecnical->get_row($_POST['id']);
            if ($order['order_id'] != null) {
                $OrderReport=$this->maintenances->get_row($order['order_id']);
                if ($OrderReport['status'] != 4) {
                    $this->maintenances->id = $order['order_id'];
                    $this->maintenances->end_order_tecnical();
                }
                if ($this->maintenance_tecnical->CloseOrderTecnical($_POST['id'])) {
                    $response = 1;
                }
            }else{
                if ($this->maintenance_tecnical->CloseOrderTecnical($_POST['id'])) {
                    $response = 1;
                }
            }
            echo json_encode($response);
        }
    }

    public function RefuseOrderTecnical(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 0;
            $order =$this->maintenance_tecnical->get_row($_POST['id']);
            if ($order['order_id'] != null) {
                $OrderReport=$this->maintenances->get_row($order['order_id']);
                // if ($OrderReport['status'] != 4) {
                //     $this->maintenances->id = $order['order_id'];
                //     $this->maintenances->end_order_tecnical();
                // }
                if ($this->maintenance_tecnical->RefuseOrderTecnical($_POST['id'])) {
                    $response = 1;
                }
            }else{
                if ($this->maintenance_tecnical->RefuseOrderTecnical($_POST['id'])) {
                    $response = 1;
                }
            }
            echo json_encode($response);
        }
    }

    public function form_priority_tecnitian(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            foreach ($_POST['id'] as $key => $id) {
                $this->maintenance_tecnical->priority = $_POST['priority'][$key];
                $this->maintenance_tecnical->id       = $id;
                $this->maintenance_tecnical->tecnical_priority();
               // $this->maintenance_tecnical_history->add($id,'priority',$_POST['priority_old'][$key],$_POST['priority'][$key],$_SESSION['dss_user'][0]['id'],'coment');
            }
            echo 1;
        }
    }

    public function form_tecnicals_orders(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 0;
            if ($_POST['type'] == 1) {
                $this->maintenance_tecnical->asigned_id  = $_POST['asigned_id'];
                $this->maintenance_tecnical->description = $_POST['description'];
                if ($this->maintenance_tecnical->add_new_order()) {
                    $response = 1;
                }
            }else{
                $maintenance=$this->maintenances->get_row($_POST['selected_maintenance_id']);
                $this->maintenance_tecnical->asigned_id  = $_POST['asigned_id'];
                $this->maintenance_tecnical->description = $maintenance['description'];
                $this->maintenance_tecnical->order_id    = $_POST['selected_maintenance_id'];
                if ($this->maintenance_tecnical->add_new_order_2()) {+

                    $this->maintenances->responsable_id = $_POST['asigned_id'];
                    $this->maintenances->id             = $_POST['selected_maintenance_id'];
                    $this->maintenances->status         = 2;
                    $this->maintenances->assign_responsable();
                    $response = 1;
                }
            }
            echo json_encode($response);
        }
    }


}
?>

