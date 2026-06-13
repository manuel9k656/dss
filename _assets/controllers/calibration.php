<?php


    // use Endroid\QrCode\Encoding\Encoding;
    // use Endroid\QrCode\Builder\Builder;
    // use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
    // use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
    // use Endroid\QrCode\Label\Font\NotoSans;
    // use Endroid\QrCode\QrCode;
    // use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
    // use Endroid\QrCode\Writer\PngWriter;


class calibration{
private $twig;
private $route;
private $dss_users;
private $departments;
private $device;
private $device_history;
private $device_type;
private $device_params;
private $device_calibration;
private $device_calibration_values;
    public function __construct($twig,$mail) {
        $this->twig                      = $twig;
        $this->route                     = 'views/calibration/';
        $this->dss_users                 = new UsersModel();
        $this->departments               = new DepartmentsModel();
        $this->device                    = new DeviceModel();
        $this->device_history            = new DeviceHistoryModel();
        $this->device_type               = new DeviceTypeModel();
        $this->device_params             = new DeviceParamsModel();
        $this->device_calibration        = new DeviceCalibrationModel();
        $this->device_calibration_values = new DeviceCalibrationValuesModel();
    }

    public function tools(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'tools.html');
        }
    }
    public function code_generator(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'code_generator.html');
        }
    }
    // public function generate_code(){
    //     if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
    //         $date = date('Y-m-d');
    //         $qr = 'CLIENTE:'.$_POST['client']."\n".'NUMERO DE PARTE:'.$_POST['number_part']."\n".'NUMERO DE LOTE:'.$_POST['batch']."\n".'ORDEN:OT:'. $_POST['purchase_order_id'] . ' / PO:' . $_POST['po']."\n".'CANTIDAD:'.$_POST['qty_total']." Piezas". "\n".'REVISION:'.$_POST['revision']."\n".'FLAUTA:'.$_POST['flute']."\n".'COLOR:'.$_POST['color']."\n".'RESISTENCIA:'.$_POST['resistance']. " ECT"."\n"."FECHA: ".$date;
    //         $result = Builder::create()
    //                 ->writer(new PngWriter())
    //                 ->writerOptions([])
    //                 ->data($qr)
    //                 ->encoding(new Encoding('UTF-8'))
    //                 ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
    //                 ->size(400)
    //                 ->margin(10)
    //                 ->roundBlockSizeMode(new RoundBlockSizeModeMargin())
    //                 ->logoPath('http://192.168.100.190/dss/_assets/images/q1.png')
    //                 ->logoResizeToWidth(120)
    //                 ->logoResizeToHeight(100)
    //                 ->labelText('')
    //                 ->labelFont(new NotoSans(20))
    //                 ->labelAlignment(new LabelAlignmentCenter())
    //                 ->validateResult(false)
    //                 ->build();
    //          // Generar el contenido base64 de la imagen
    //          header('Content-Type: '.$result->getMimeType());
    //          echo $result->getString();
    //     }
    // }
    public function EditParamsModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $params=$this->device_params->get_row($_POST['id']);
            $id=$_POST['id'];
            echo $this->twig->render($this->route . 'modals/EditParamsModal.html',compact('params','id'));
        }
    }
    public function edit_params(){
        $this->device_params->delete_params($_POST['id']);
        if (isset($_POST['value'])) {
            foreach ($_POST['value'] as $key => $value) {
                $this->device_params->add($_POST['id'],$value,$_POST['udm'][$key],$_POST['tolerance'][$key]);
            }
        }
        $response=0;
        echo json_encode($response);
    }


    public function MakeCalibrationModal(){
        $params=$this->device_params->get_row($_POST['id']);
        $id=$_POST['id'];
        $device=$this->device->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/MakeCalibrationModal.html',compact('params','id','device'));
    }
    public function EditDeviceModal(){
        $device=$this->device->get_row($_POST['id']);
        $types=$this->device_type->get_rows();
        $users=$this->dss_users->get_rows();
        echo $this->twig->render($this->route . 'modals/EditDeviceModal.html',compact('device','types','users'));
    }

    public function ResultsModal(){
        $calibrations=$this->device_calibration->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/ResultsModal.html',compact('calibrations'));
    }
    public function get_results(){
        $results=$this->device_calibration_values->get_row($_POST['id']);

        echo json_encode($results);
    }
    public function uploadImageModal() {
        $device=$this->device->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/UploadImageModal.html',compact('device'));
    }
    public function upload_image() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['image']['name'])) {
            $device=null;
            $image = $this->uploadImage($device);
            if ($image !== false) {
                header('Location: '. APP_NAME . CONTROLLER .'tools');
                exit();
            } else {
                die('Error al cargar imagen');
            }
        } else {
            die('No se cargó la imagen');
        }
    }

    public function uploadImage($device) {
        if ($_FILES['image']['type'] !== 'image/jpeg') {
            return false;
        }
        $name = ($device != null ? $device . ".jpg" : $_POST['id_image'] . ".jpg" );
        //$name = $_POST['id_image'] . ".jpg";
        $target_dir = "/var/www/html/dss_devices/";
        $target_file = $target_dir . basename($name);
        $file_exist = file_exists('/var/www/html/dss_devices/' . $_POST['id_image'] .'.jpg');
        if ($file_exist == true) {
            unlink($target_dir.$name);
        }
        if (file_exists($target_file)) {
            die('Ya existe una imagen con este nombre. Cambie el nombre de la imagen y vuelva a intentar.');
        }
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            return $name;
        }
        return false;
    }
    public function ShowImageModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $device=$this->device->get_row($_POST['id']);
            $microtime = microtime();
            echo $this->twig->render($this->route . 'modals/ShowImageModal.html', compact('device','microtime'));
        }
    }
    public function InactiveDeviceModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $device=$this->device->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/InactiveDeviceModal.html', compact('device'));
        }
    }
    public function UnsuscribeDeviceModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $device=$this->device->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/unsubscribe_deviceModal.html', compact('device'));
        }
    }
    public function inactive_device(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->device->comment_desac=$_POST['comments'];
            $this->device->id           =$_POST['id'];
            if ($this->device->inactive_device()) {
                header('Location: '. APP_NAME . CONTROLLER .'tools');
                exit();
            }
        }
    }
    public function unsubscribe_device(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->device->comment_desac=$_POST['comments'];
            $this->device->id           =$_POST['id'];
            if ($this->device->unsubscribe_device()) {
                header('Location: '. APP_NAME . CONTROLLER .'tools');
                exit();
            }
        }
    }
    public function active_device(){
        $this->device->id=$_POST['id'];
        if($this->device->active_device()){
            echo 1;
        }else{
            echo 0 ;
        }
    }
    public function make_calibration() {
        $response = 1;
        $status = ($_POST['status'] != null ? $_POST['status'] : 1);
        $this->device_calibration->device_id         = $_POST['id'];
        $this->device_calibration->status            = $status;
        $this->device_calibration->date_calibration  = $_POST['date_calibration'];
        $this->device_calibration->staff_user_id     = $_SESSION['dss_user'][0]['id'];
        $this->device_calibration->type_verification_calibration = $_POST['type_verification'];
        $device_calibration_id = $this->device_calibration->add();
        if ($_POST['type_verification'] == 1 or $_POST['type_verification'] == 3) {
            if ($this->save_calibration_ext($device_calibration_id)) {
                $response = 0;
            }
            echo json_encode($response);
        } else {
            if ($this->save_device_calibration_values($device_calibration_id)) {
                $response = 0;
            }
            echo json_encode($response);
        }
    }

    private function save_device_calibration_values($device_calibration_id) {
        foreach ($_POST['value'] as $key => $value) {
            $min = $value - $_POST['tolerance'][$key];
            $max = $value + $_POST['tolerance'][$key];
            $value_calibration = $_POST['value_calibration'][$key];
            $status_param = 1;
            if ($value_calibration >= $min && $value_calibration <= $max) {
                $status_param = 1;
            } else {
                $status_param = 0;
                $this->device_calibration->status_calibration($device_calibration_id);
            }
            $this->device_calibration_values->add($device_calibration_id, $_POST['udm'][$key], $value, $value_calibration, $_POST['tolerance'][$key], $status_param);
        }
        return true;
    }

    function save_calibration_ext($device_calibration_id){
        $file_type     = $_FILES['image']['type'];
        if ($file_type != 'application/pdf') {

            header('Location:'. APP_NAME . CONTROLLER .'tools');
            exit();
        } else {
            $name = $device_calibration_id . '.pdf';
            $target_path = '/var/www/html/dss_calibrate_ext/';
            $target_file = $target_path . basename($name);
            if( move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
               return true;
            }else{
                echo '<pre>';
                var_dump(error_get_last());
                die();
            }
        }
    }


    public function device_table(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        $data = [];
        foreach ($this->device->get_rows_active() as $device) {
            $file_exist = file_exists('/var/www/html/dss_devices/' . $device['id'] .'.jpg');
            $id = str_pad($device['id'], 4, "0", STR_PAD_LEFT);
            $number_control = "CAL-".$id;
            $number_control = ($file_exist == true ? '<a class="text-primary" data-toggle="modal" data-id="'.$device['id'].'" data-target="#ShowImageModal">'.$number_control.'</a>' : $number_control);
            $actions = '
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                        '.(in_array(49, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#uploadImageModal"><i class="fas fa-camera"></i> Subir foto</a>' : '').'
                        '.(in_array(48, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#EditParamsModal"><i class="far fa-edit"></i> Editar Parametros</a>' : '').'
                        '.(in_array(48, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#EditDeviceModal"><i class="fas fa-ruler-vertical"></i> Editar Dispositivo</a>' : '').'
                        '.(in_array(51, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#InactiveDeviceModal"><i class="text-danger far fa-times-circle"></i> Desactivar Dispositivo</a>' : '').'
                        '.(in_array(50, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#MakeCalibrationModal"><i class="fas fa-pencil-ruler"></i> Realizar Calibracion</a>' : '').'
                        '.($device['date_calibration'] != 0 ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#ResultsModal"><i class="fas fa-chart-bar"></i> Ver resultados</a>' : '').'
                    </div>
                </div>
            ';

            $calibration_frequencies = ['Diario', 'Semanal', 'Mensual', 'Semestral', 'Anual'];
            $calibration_frequency = $calibration_frequencies[$device['calibration_frequency']] ?? 'N/A';

            $date_calibration = $device['date_calibration'] != 0 ? date('Y-m-d', strtotime($device['date_calibration'])) : 'N/A';
            $date_pass = $device['date_pass'] != 0 ? date('Y-m-d', strtotime($device['date_pass'])) : 'N/A';

            $calibration_frequencies_days = [' +1 days', ' +7 days', ' +30 days', ' +180 days', ' +360 days'];
            $calibration_frequencies_days = $calibration_frequencies_days[$device['calibration_frequency']] ?? 'N/A';

            $date_next_calibration=$date_pass != 'N/A'? date('Y-m-d', strtotime($date_pass . $calibration_frequencies_days )):'N/A';
            $diasFaltantes = null;
            if ($date_next_calibration != 'N/A') {
                $fechaObjetivo = $date_next_calibration;
                $fechaActual = date('Y-m-d');
                $diferenciaSegundos = strtotime($fechaObjetivo) - strtotime($fechaActual);
                $diasFaltantes = round($diferenciaSegundos / 86400); // redondeamos al día entero más cercano
                $date_next_calibration = $date_next_calibration .'<p>'.$diasFaltantes.' dias';
            }
            $data[] = [
                'id'                    => $device['id'],
                'number_control'        => $number_control,
                'type'                  => $device['type_name'],
                'description'           => $device['description'],
                'brand'                 => ucfirst($device['brand']),
                'model'                 => $device['model'],
                'serial_number'         => $device['serial_number'],
                'UDM'                   => $device['UDM'],
                'assigned'              => $device['assigned'],
                'location'              => $device['location'],
                'calibration_frequency' => $calibration_frequency,
                'date_calibration'      => $date_calibration,
                'date_next_calibration' => $date_next_calibration,
                'remaining_days'        => $diasFaltantes,
                'days_alert'            => $device['days_alert'],
                'comment'               => $device['comment'],
                'comment_desac'         => $device['comment_desac'],
                'actions'               => $actions,
            ];
        }

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
    }

    public function device_inactive_table(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        $data = [];
        foreach ($this->device->get_rows_inactive() as $device) {
            $file_exist = file_exists('/var/www/html/dss_devices/' . $device['id'] .'.jpg');
            $id = str_pad($device['id'], 4, "0", STR_PAD_LEFT);
            $number_control = "CAL-".$id;
            $number_control = ($file_exist == true ? '<a class="text-primary" data-toggle="modal" data-id="'.$device['id'].'" data-target="#ShowImageModal">'.$number_control.'</a>' : $number_control);
            $actions = '
                <div class="dropdown">
                    <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    '.(in_array(51, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" href="javascript:void(0);" onclick="active_device(\''. $device['id'] .'\')"><i class="text-success fas fa-check"></i> Activar</a>' : '').'
                    '.(in_array(52, $_SESSION['privileges_dss']) ? '<a class="dropdown-item" data-toggle="modal" data-id="'.$device['id'].'" data-target="#UnsuscribeDeviceModal"><i class="fas fa-pencil-ruler"></i> Baja Dispositivo</a>' : '').'
                    </div>
                </div>
            ';

            $calibration_frequencies = ['Diario', 'Semanal', 'Mensual', 'Semestral', 'Anual'];
            $calibration_frequency = $calibration_frequencies[$device['calibration_frequency']] ?? 'N/A';

            $date_calibration = $device['date_calibration'] != 0 ? date('Y-m-d', strtotime($device['date_calibration'])) : 'N/A';
            $date_pass = $device['date_pass'] != 0 ? date('Y-m-d', strtotime($device['date_pass'])) : 'N/A';

            $calibration_frequencies_days = [' +1 days', ' +7 days', ' +30 days', ' +180 days', ' +360 days'];
            $calibration_frequencies_days = $calibration_frequencies_days[$device['calibration_frequency']] ?? 'N/A';

            $date_next_calibration=$date_pass != 'N/A'? date('Y-m-d', strtotime($date_pass . $calibration_frequencies_days )):'N/A';
            $diasFaltantes = null;
            if ($date_next_calibration != 'N/A') {
                $fechaObjetivo = $date_next_calibration;
                $fechaActual = date('Y-m-d');
                $diferenciaSegundos = strtotime($fechaObjetivo) - strtotime($fechaActual);
                $diasFaltantes = round($diferenciaSegundos / 86400); // redondeamos al día entero más cercano
                $date_next_calibration = $date_next_calibration .'<p>'.$diasFaltantes.' dias';
            }
            $actions = $device['status']==0 ? $actions : "";

            $data[] = [
                'id'                    => $device['id'],
                'number_control'        =>  $number_control,
                'type'                  => $device['type_name'],
                'description'           => $device['description'],
                'brand'                 => ucfirst($device['brand']),
                'model'                 => $device['model'],
                'serial_number'         => $device['serial_number'],
                'UDM'                   => $device['UDM'],
                'assigned'              => $device['assigned'],
                'location'              => $device['location'],
                'calibration_frequency' => $calibration_frequency,
                'date_calibration'      => $date_calibration,
                'date_next_calibration' => $date_next_calibration,
                'remaining_days'        => $diasFaltantes,
                'days_alert'            => $device['days_alert'],
                'comment'               => $device['comment'],
                'status'                => $device['status'],
                'comment_desac'         => $device['comment_desac'],
                'actions'               => $actions,
            ];
        }

        header('Content-Type: application/json');
        echo json_encode(['data' => $data]);
    }
    public function new_device(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $types=$this->device_type->get_rows();
            $users=$this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'new_device.html',compact('types','users'));
        }else {
            $this->device->name                  = $_POST['name'] ?? null;
            $this->device->type                  = $_POST['type'] ?? null;
            $this->device->description           = $_POST['description'] ?? null;
            $this->device->brand                 = $_POST['brand'] ?? null;
            $this->device->model                 = $_POST['model'] ?? null;
            $this->device->serial_number         = $_POST['serial_number'] ?? null;
            $this->device->UDM                   = $_POST['UDM'] ?? null;
            $this->device->assigned              = $_POST['assigned'] ?? null;
            $this->device->location              = $_POST['location']??null;
            $this->device->comment               = $_POST['comment']??null;
            $this->device->calibration_frequency = $_POST['calibration_frequency'] ?? null;
            $this->device->type_verification     = $_POST['type_verification'] ?? null;
            $this->device->days_alert            = $_POST['days_alert'] ?? null;
            if ($device=$this->device->add()) {
                self::uploadImage($device);
                if (isset($_POST['value'])) {
                    foreach ($_POST['value'] as $key => $value) {
                        $this->device_params->add($device,$value,$_POST['udm'][$key],$_POST['tolerance'][$key]);
                    }
                }
                $response=0;
                echo json_encode($response);
            }else{
                $response=1;
                echo json_encode($response);
            }
        }
      }

      public function edit_device(){
        $device = $this->device->get_row($_POST['id']);
        self::save_history($device);
        $this->device->type                  = $_POST['type'] ?? null;
        $this->device->description           = $_POST['description'] ?? null;
        $this->device->brand                 = $_POST['brand'] ?? null;
        $this->device->model                 = $_POST['model'] ?? null;
        $this->device->serial_number         = $_POST['serial_number'] ?? null;
        $this->device->UDM                   = $_POST['UDM'] ?? null;
        $this->device->assigned              = $_POST['assigned'] ?? null;
        $this->device->location              = $_POST['location'];
        $this->device->calibration_frequency = $_POST['calibration_frequency'] ?? null;
        $this->device->type_verification     = $_POST['type_verification'] ?? null;
        $this->device->days_alert            = $_POST['days_alert'] ?? null;
        $this->device->id                    = $_POST['id'] ?? null;
        if ($device=$this->device->edit()) {
            $response=0;
            echo json_encode($response);
        }else{
            $response=1;
            echo json_encode($response);
        }
      }
      public function save_history($device){
        foreach ($_POST as $key => $name) {
            $device_compare =  $device[$key];
            $key_compare=['type',"calibration_frequency","type_verification","days_alert"];
            if (in_array($key, $key_compare)) {
                $name =floatval($name);
                $device_compare =floatval($device_compare);
            }

            if ($name !=$device_compare) {
                $this->device_history->add($_POST['id'],$key,$device_compare,$name,$_SESSION['dss_user'][0]['id'],"comentario");
            }
        }
    }

      public function add_group_param(){
        $devices =  $this->device_params-> device_param_groups();
        $options = array();
        foreach ($devices as $device) {
            $option = array(
                "device_id" => $device["device_id"],
                "brand" => $device["brand"],
                "description" => $device["description"]
            );
            array_push($options, $option);
        }
        echo json_encode($options);
      }
      public function add_group_param_id(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $params=$this->device_params->get_row($_POST['id']);
            echo json_encode($params);
        }
      }



}
?>