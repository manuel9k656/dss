<?php
class Truck{
    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->mail                     = $mail;
        $this->route                    = 'views/truck/';
        $this->dss_users                = new UsersModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->trucks                   = new TrucksModel();
        $this->orderstk                 = new TruckOrdesModel();
        $this->maintenancetypes         = new MaintenanceTypeModel();
        $this->repair_truck_description = new RepairTruckDescriptionModel();
        $this->repair_types             = new RepairTypeModel();



    }

    public function inventory_truck($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $trucks=$this->trucks->get_rows_card();
            echo $this->twig->render($this->route . 'inventory_truck.html', compact('result','trucks'));
        }
    }
    public function order_trucks($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'order_trucks.html', compact('result'));
        }
    }

    public function order_trucks_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {

            $data=[];
            if ($orders=$this->orderstk->get_rows()) {
                foreach ($orders as $key => $order) {
                    if ($order['status'] != 4) {
                        # code...
                        $truck=$order['id_local'].'-'.$order['truck_type'].'--'.$order['machin_desc'];
                        $options = '<div class="dropdown">
                                    <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">
                                    ';

                        if (in_array(32, $_SESSION['privileges_dss'])) {
                            $options .= '
                            <a class="dropdown-item-text" href="javascript:void(0);" onclick="AtendTruckModal(\''. $order['id'] .'\')">
                            <i class="text-center fas fa-tools" style="min-width: 20px"></i>
                            Atender
                            </a>
                            <a class="dropdown-item-text" href="javascript:void(0);" onclick="CommentRep(\''. $order['id'] .'\')">
                            <i class="text-center fas fa-comments" style="min-width: 20px"></i>Comentario Rep</a>
                            ';
                        }
                        if (in_array(33, $_SESSION['privileges_dss'])) {
                            $options .= '

                            <a class="dropdown-item hover-success " href="javascript:void(0);" onclick="AssingTruckOrderModal(\''. $order['id'] .'\')">
                            <i class="text-center fas fa-hands-helping" style="min-width: 20px"></i>
                            Asignar orden
                            </a>
                            <a class="dropdown-item hover-success " href="javascript:void(0);" onclick="processTruckOrderModal(\''. $order['id'] .'\')">
                            <i class="text-center fas fa-check-circle" style="min-width: 20px"></i>
                            Finalizar orden
                            </a>';
                        }

                            $options .= '
                                </div>
                            </div>';


                        if ($order['maintenance_type'] == "Correctivo" and $order["time_out"] == NULL ){
                        $date1 = new DateTime($order['date_added']);
                        $date2 = new DateTime("now");
                        $diff = $date1->diff($date2);
                        $timeout ='<a class="text-danger">'.$diff->d." "."dias"." ".$diff->h." "."horas"." ".$diff->i." ". "min".'<a>';
                        }
                        if ($order['maintenance_type']== "Correctivo" and $order["time_out"] != NULL){
                        $time_out = $order["time_out"];
                        list($day,$hour,$min) = explode("-",$time_out);
                        $timeout ='<a class = "text-danger">'.$day." "."dias"." ". $hour." "."horas"." ".$min." "."minutos"." "."Cerrado".'</a>';
                        }
                        if ($order['maintenance_type'] == "Correctivo" and $order["time_out"] != NULL and $order['status_name'] == "rechazada" ){
                            $date1 = new DateTime($order['date_added']);
                            $date2 = new DateTime("now");
                            $diff = $date1->diff($date2);
                            $timeout ='<a class="text-danger">'.$diff->d." "."dias"."<p> ".$diff->h." "."horas"."<p> ".$diff->i." ". "min".'<a>';
                            }
                        if ($order['maintenance_type'] != "Correctivo"){
                        $timeout =("N/A");
                        }
                        $data[] = array(
                            "id"                   =>$order['id'],
                            "requester"            =>$order['requester'],
                            "type"                 =>$order['maintenance_type'],
                            "truck_id"             =>$truck,
                            "description"          =>$order['description'],
                            "status"               =>$order['status_name'],
                            "responsable"          =>$order['responsable'],
                            "corrective_actions"   =>$order['corrective_actions'],
                            "comments_rep"         =>$order['comments_rep'],
                            "date_added"           =>$order['date_added'],
                            "date_attention"       =>$order['date_attention'],
                            "time_out"             =>$timeout,
                            "date_rejection"       =>$order['date_rejection'],
                            "date_finish"          =>$order['date_finish'],
                            "coments"              =>$order['coments'],
                            "active_truck"         =>$order['active_truck'],
                            "options"              =>$options,
                        );
                    }
                }
                echo json_encode(array("data" => $data));
            }
        }
    }




    public function truck_finish_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data=[];
            if ($orders=$this->orderstk->get_rows_finish()) {
                foreach ($orders as $key => $order) {
                        # code...
                        $truck=$order['id_local'].'-'.$order['truck_type'];
                        $options = '<div class="dropdown">
                                    <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Opciones
                                    </button>
                                    <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">
                                    ';

                            $options .= '
                                </div>
                            </div>';


                        if ($order['maintenance_type'] == "Correctivo" and $order["time_out"] == NULL ){
                        $date1 = new DateTime($order['date_added']);
                        $date2 = new DateTime("now");
                        $diff = $date1->diff($date2);
                        $timeout ='<a class="text-danger">'.$diff->d." "."dias"." ".$diff->h." "."horas"." ".$diff->i." ". "min".'<a>';
                        }
                        if ($order['maintenance_type']== "Correctivo" and $order["time_out"] != NULL){
                        $time_out = $order["time_out"];
                        list($day,$hour,$min) = explode("-",$time_out);
                        $timeout ='<a class = "text-danger">'.$day." "."dias"." ". $hour." "."horas"." ".$min." "."minutos"." "."Cerrado".'</a>';
                        }
                        if ($order['maintenance_type'] == "Correctivo" and $order["time_out"] != NULL and $order['status_name'] == "rechazada" ){
                            $date1 = new DateTime($order['date_added']);
                            $date2 = new DateTime("now");
                            $diff = $date1->diff($date2);
                            $timeout ='<a class="text-danger">'.$diff->d." "."dias"."<p> ".$diff->h." "."horas"."<p> ".$diff->i." ". "min".'<a>';
                            }
                        if ($order['maintenance_type'] != "Correctivo"){
                            $timeout =("N/A");
                        }


                        $data[] = array(
                            "id"                      =>$order['id'],
                            "requester"               =>$order['requester'],
                            "type"                    =>$order['maintenance_type'],
                            "truck_id"                =>$truck,
                            "description"             =>$order['description'],
                            "status"                  =>$order['status_name'],
                            "responsable"             =>$order['responsable'],
                            "repair_type_name"             =>$order['repair_type_name'],
                            "repair_type_description" =>$order['repair_type_description'],
                            "corrective_actions"      =>$order['corrective_actions'],
                            "comments_rep"            =>$order['comments_rep'],
                            "date_added"              =>$order['date_added'],
                            "date_attention"          =>$order['date_attention'],
                            "time_out"                =>$timeout,
                            "date_rejection"          =>$order['date_rejection'],
                            "date_finish"             =>$order['date_finish'],
                            "coments"                 =>$order['coments'],
                            "options"                 =>$options,
                        );
                }
                echo json_encode(array("data" => $data));
            }
        }
    }




    public function truck_inv_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data=[];
            if ($trucks=$this->trucks->get_rows()) {

                foreach($trucks as $truck){
                    $file_exist = file_exists('/var/www/html/dss/_assets/images/truck/' . $truck['id'] .'.jpg');
                    if ($truck['status']==1) {
                        $status='Activo';
                    }
                    if ($truck['status']==2) {
                        $status='Falla';
                    }
                    $actions = '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                    if (in_array(34, $_SESSION['privileges_dss'])) {
                        if ($file_exist) {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#updateImageModal"><i class="fas fa-camera"></i> Actualizar fotografia</a>';
                        } else {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#uploadImageModal"><i class="fas fa-camera"></i> Agregar fotografia</a>';
                        }
                    }
                    if (in_array(28, $_SESSION['privileges_dss'])) {
                        $actions .= '
                        <a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#EditTruckModal"><i class="far fa-edit"></i> Editar </a>
                        <a class="dropdown-item" href="javascript:void(0);" onClick="delete_truck(\''. $truck['id'] .'\')"  data-id="'.$truck['id'].'" data-target="#DeleteTruck"><i class="far fa-trash-alt"></i> Eliminar </a>
                       ';
                    }
                       $actions .= '
                        </div>
                    </div>
                    ';

                    //$id = str_pad($truck['id_local'], 3, "0", STR_PAD_LEFT);
                    $data[] = array(
                        'id'            => $truck['id_local'],
                        'description'   => $truck['description'],
                        'type'          => '<a href                ="javascript:void(0);" onClick="show_image_truck(\''. $truck['id'] .'\' , \''. $truck['truck_type'] .'\')">'. ucfirst($truck['truck_type']) .'</a>',
                        'model'         => $truck['model'],
                        'trademark'     => $truck['trademark'],
                        'serial_number' => $truck['serial_number'],
                        'status'        => $status,
                        'responsable'   => $truck['responsable'],
                        'enrollment'    => $truck['enrollment'],
                        'comments'      => $truck['comments'],
                        'date_added'    => $truck['date_added'],
                        'actions'       => $actions
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function truck_inactive_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data=[];
            if ($trucks=$this->trucks->get_rows_inactive()) {

                foreach($trucks as $truck){
                    $file_exist = file_exists('/var/www/html/dss/_assets/images/truck/' . $truck['id'] .'.jpg');
                    if ($truck['status']==1) {
                        $status='Activo';
                    }
                    if ($truck['status']==2) {
                        $status='Falla';
                    }
                    $actions = '
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                    if (in_array(34, $_SESSION['privileges_dss'])) {
                        if ($file_exist) {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#updateImageModal"><i class="fas fa-camera"></i> Actualizar fotografia</a>';
                        } else {
                            $actions .= '<a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#uploadImageModal"><i class="fas fa-camera"></i> Agregar fotografia</a>';
                        }
                    }
                    if (in_array(28, $_SESSION['privileges_dss'])) {
                        $actions .= '
                        <a class="dropdown-item" data-toggle="modal" data-id="'.$truck['id'].'" data-target="#EditTruckModal"><i class="far fa-edit"></i> Editar </a>
                        <a class="dropdown-item" href="javascript:void(0);" onClick="delete_truck(\''. $truck['id'] .'\')"  data-id="'.$truck['id'].'" data-target="#DeleteTruck"><i class="far fa-trash-alt"></i> Eliminar </a>
                       ';
                    }
                       $actions .= '
                        </div>
                    </div>
                    ';

                    //$id = str_pad($truck['id_local'], 3, "0", STR_PAD_LEFT);
                    $data[] = array(
                        'id'            => $truck['id_local'],
                        'description'   => $truck['description'],
                        'type'          => '<a href                ="javascript:void(0);" onClick="show_image_truck(\''. $truck['id'] .'\' , \''. $truck['truck_type'] .'\')">'. ucfirst($truck['truck_type']) .'</a>',
                        'model'         => $truck['model'],
                        'trademark'     => $truck['trademark'],
                        'serial_number' => $truck['serial_number'],
                        'status'        => $status,
                        'responsable'   => $truck['responsable'],
                        'enrollment'    => $truck['enrollment'],
                        'comments'      => $truck['comments'],
                        'date_added'    => $truck['date_added'],
                        'actions'       => $actions
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }


    public function addTruckModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/addTruckModalContent.html', compact('users'));
        }
    }
    public function AssingTruckOrderModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $order=$this->orderstk->get_row($id);
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/AssingTruckOrderModal.html', compact('users','order'));
        }
    }

    public function addNewOrdermodal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $trucks=$this->trucks->get_rows();
            $maintenancetypes = $this->maintenancetypes->get_rows();
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/addNewOrdermodal.html', compact('trucks','maintenancetypes','users'));
        }
    }


    public function addNewtruck(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->trucks->id_local              = $_POST['id_local'] ?? null;
            $this->trucks->description           = $_POST['description'] ?? null;
            $this->trucks->type                  = $_POST['type'] ?? null;
            $this->trucks->model                 = $_POST['model'] ?? null;
            $this->trucks->trademark             = $_POST['trademark'] ?? null;
            $this->trucks->serial_number         = $_POST['serial_number'] ?? null;
            $this->trucks->enrollment            = $_POST['enrollment'] ?? null;
            $this->trucks->comments              = $_POST['comments'];
            $this->trucks->responsable_id        = $_POST['responsable_id'] ?? null;
            if ($this->trucks->add()) {
                header('Location: ' . APP_NAME . CONTROLLER . 'inventory_truck');
            }else{
                echo '<pre>';
                var_dump('no se pudo');
                die();
            }
        }
    }


    public function Edithtruck(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->trucks->id                    = $_POST['id'];
            $this->trucks->id_local              = $_POST['id_local'] ?? null;
            $this->trucks->description           = $_POST['description'] ?? null;
            $this->trucks->type                  = $_POST['type'] ?? null;
            $this->trucks->model                 = $_POST['model'] ?? null;
            $this->trucks->trademark             = $_POST['trademark'] ?? null;
            $this->trucks->serial_number         = $_POST['serial_number'] ?? null;
            $this->trucks->enrollment            = $_POST['enrollment'] ?? null;
            $this->trucks->comments              = $_POST['comments'] ?? null;
            $this->trucks->responsable_id        = $_POST['responsable_id'] ?? null;
            if ($this->trucks->updatetruck()) {
                header('Location: ' . APP_NAME . CONTROLLER . 'inventory_truck');
            }else{
                echo '<pre>';
                var_dump('no se pudo');
                die();
            }
        }
    }


    public function EditTruckModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $truck = $this->trucks->get_row($_POST['id']);
            $users = $this->dss_users->get_rows();
            echo $this->twig->render($this->route . 'modals/EditTruckModal.html', compact('truck','users'));
        }
    }

    public function delete_order(){
        $id = $_POST['id'] ?? false;
        $active = "0";
        if ($this->trucks->delete_order($id,$active)){
            echo 1 ;
        }else{
            echo "no se pudo";
        }
    }

    public function add_order_truck(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->orderstk->requester_id   = $_POST['requester_id'];
            $this->orderstk->type           = $_POST['type'];
            $this->orderstk->truck_id       = $_POST['truck_id'];
            $this->orderstk->description    = $_POST['description'];
            $this->orderstk->status         = '1';
            $this->orderstk->coments        = $_POST['coments'];
            $this->orderstk->responsable_id = $_POST['responsable_id'];
            if ($this->orderstk->add()) {
                if ( $_POST['type']==1) {
                    $maintenancetype = $this->maintenancetypes->get_row($_POST['type']);
                    $maintenancetype=$maintenancetype['maintenance_type'];
                    $truck = $this->trucks->get_row($_POST['truck_id']);
                    $truck= $truck['id_local'].'--'.$truck['truck_type'].'--'.$truck['description'];
                    $DateAndTime = date('Y-m-d h:i:s a', time());
                    if ($_POST['responsable_id'] == 40) {
                        # code...
                        $email= 'manuelmtz9k@gmail.com';
                    }
                    if ($_POST['responsable_id'] == 54) {
                        # code...
                        $email= 'jherrera@daylightcorr.com';
                    }

                    $this->send_email($_POST['description'],$email,$maintenancetype,$truck,$DateAndTime);
                    $this->trucks->id =$_POST['truck_id'];
                    $this->trucks->status_rep();
                }
                if ($_POST['type']==4) {
                    $this->trucks->id =$_POST['truck_id'];
                    $this->trucks->status_rep_betterment();
                }
                header('Location: ' . APP_NAME . CONTROLLER . 'order_trucks');
                exit();
            }else {
                echo '<pre>';
                var_dump('no se pudo');
                die();
            }
        }
    }

    //enviar emal
    public function send_email($descripcion,$email,$maintenancetype,$truck,$DateAndTime){
        try {
            //Server settings
            $this->mail->SMTPDebug = 0;                      // Enable verbose debug output
            $this->mail->isSMTP();                                            // Send using SMTP
            $this->mail->Host       = 'mail.daylightcorr.com.mx';                    // Set the SMTP server to send through
            $this->mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $this->mail->Username   = 'mmartinez@daylightcorr.com';                     // SMTP username
            $this->mail->Password   = 'b([+U&DsjaTh';                               // SMTP password
            $this->mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            //Recipients
            $this->mail->setFrom('mmartinez@daylightcorr.com', 'Almacen');
            $this->mail->addAddress(''.$email.'', 'Manuel Martinez');     // Add a recipient

            // Content
            $this->mail->isHTML(true);                                  // Set email format to HTML
            $this->mail->Subject = 'Nueva Orden de Trabajo ';
            $this->mail->Body    = '<p>Se genero orden de tipo '.$maintenancetype.' <p>
                                    <p>Vehiculo '.$truck.'<p></b>
                                    <p>Descripcion: '.$descripcion.'<p></b>
                                    <p>Con la fecha: '.$DateAndTime.'<p></b>';
            $this->mail->AltBody = '';

            $this->mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$this->mail->ErrorInfo}";
        }
    }

    public function assign_truck_order(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->orderstk->id             = $_POST['id'];
            $this->orderstk->responsable_id = $_POST['responsable_id'];
            if ($this->orderstk->assign_truck_order()) {
                $maintenancetype = $this->maintenancetypes->get_row($_POST['type']);
                $maintenancetype=$maintenancetype['maintenance_type'];
                $descripcion = $_POST['description'];
                $DateAndTime = date('Y-m-d h:i:s a', time());
                $truck = $this->trucks->get_row($_POST['truck_id']);
                $truck= $truck['id_local'].'--'.$truck['truck_type'].'--'.$truck['description'];
                if ($_POST['responsable_id'] == 40) {
                    # code...
                    $email= 'manuelmtz9k@gmail.com';
                }
                if ($_POST['responsable_id'] == 54) {
                    # code...
                    $email= 'jherrera@daylightcorr.com';
                }
                $this->send_email($descripcion,$email,$maintenancetype,$truck,$DateAndTime);
                header('Location: '. APP_NAME . CONTROLLER .'order_trucks');
                exit();
            }else {
                # code...
                echo '<pre>';
                var_dump("no se pudo");
                die();
            }
        }
    }

    public function AtendTruckModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $order=$this->orderstk->get_row($id);
            $repair_types =$this->repair_types->get_rows();
            echo $this->twig->render( $this->route . 'modals/AtendTruckModal.html', compact('order','repair_types'));

        }
    }

    public function CommentRepModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $order=$this->orderstk->get_row($id);
            echo $this->twig->render( $this->route . 'modals/CommentRepModal.html', compact('order'));

        }
    }

    public function attendTruck_order(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $date1 = new DateTime($_POST['date_added']);
            $date2 = new DateTime("now");
            $diff = $date1->diff($date2);
            $timeout = (($diff->d)."-". ($diff->h)."-".($diff->i));
            $this->orderstk->id                 = $_POST['id'];
            $this->orderstk->status             = $_POST['status'];
            $this->orderstk->corrective_actions = $_POST['corrective_actions'];
            $this->orderstk->comments_rep       = $_POST['comments_rep'];
            $this->orderstk->repair_type        = $_POST['repair_type_desc'];
            $this->orderstk->timeout            = $timeout;
            if ($this->orderstk->attendTruck_order()) {
                header('Location: '. APP_NAME . CONTROLLER .'order_trucks');
                exit();
            }else {
                # code...
                echo '<pre>';
                var_dump("no se pudo");
                die();
            }
        }
    }

    public function comment_rep(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $this->orderstk->id                 = $_POST['id'];
            $this->orderstk->comments_rep       = $_POST['comments_rep'];
            if ($this->orderstk->comment_rep()) {
                header('Location: '. APP_NAME . CONTROLLER .'order_trucks');
                exit();
            }else {
                # code...
                echo '<pre>';
                var_dump("no se pudo");
                die();
            }
        }
    }


    public function processTruckOrderModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $order=$this->orderstk->get_row($_POST['id']);
            $id = $_POST['id'];
            echo $this->twig->render( $this->route . 'modals/processTruckOrderModalContent.html', compact('order','id'));
        }
    }


    public function end_truck_order(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){

            $this->orderstk->id = $_POST['id'];
            if ($this->orderstk->end_order()){
                $this->trucks->id =$_POST['truck_id'];
                if ($this->trucks->status_finish()) {
                    # code...
                    header('Location: '. APP_NAME . CONTROLLER .'order_trucks');
                    exit();
                }else {
                    echo '<pre>';
                    var_dump('no se efectuo');
                    die();
                }
            }else{
                echo "no se pudo";
            }
        }
    }


    public function refuseTruckOrder(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->orderstk->id = $_POST['id'];
            if ($this->orderstk->refuseTruckOrder()){
                echo 1 ;
            }else{
                echo "no se pudo";
            }
        }
    }


    public function get_descriptions(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $types = $this->repair_truck_description->get_descriptions($_POST['type']);
            echo json_encode($types);
        }
    }


    public function show_image_truck(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $id=$_POST['id'];
            $microtime = microtime();
            echo $this->twig->render($this->route . 'modals/show_image_truck.html', compact('id','microtime'));
        }
    }

    public function uploadImageModal() {
        $id = $_POST['id'];
        echo $this->twig->render($this->route . 'modals/uploadImageModal.html',compact('id'));
    }
    public function updateImageModal() {
        $id = $_POST['id'];
        echo $this->twig->render($this->route . 'modals/updateimageModal.html',compact('id'));
    }



    public function upload_image() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($_FILES['image']['name'] == '') {
                die('No se cargo la imagen');
            } else {
                if ($image = $this->uploadImage()) {
                    header('Location: '. APP_NAME . CONTROLLER .'inventory_truck');
                    exit();
                } else {
                    die('Error al cargar imagen');
                }
            }
        }
    }
   // dar permisos a la carpeta de linux con chmod 777
    public function uploadImage() {
        if ($_FILES['image']['type'] != 'image/jpeg') {
            return false;
        } else {
            $name = $_POST['id_image'] . ".jpg";
            $target_dir = "/var/www/html/dss/_assets/images/truck/";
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
                    header('Location: '. APP_NAME . CONTROLLER .'inventory_truck');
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
            $target_dir = "/var/www/html/dss/_assets/images/truck/";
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

