<?php
class Purchase{
    public function __construct($twig,$mail) {
        $this->twig              = $twig;
        $this->mail              = $mail;
        $this->route             = 'views/purchase/';
        $this->providers         = new ProvidersModel();
        $this->items             = new ItemsModel();
        $this->items_change_price= new ItemChangePriceModel();
        $this->purchases         = new PurchaseMroModel();
        $this->purchaseItems     = new PurchaseItemMroModel();
        $this->inventory         = new InventoryModel();
        $this->inventory_history = new InventoryHistoryModel();
        $this->machinery          = new MachineryModel();

    }

    public function new_order(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'new_order.html');
        }
    }
    public function providers(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'providers.html');
        }
    }

    public function items(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'items.html');
        }
    }

    public function inventory(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'inventory.html');
        }
    }

    public function authorize($id){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $purchaseitems=$this->purchaseItems->get_row($id);
            $authorize = "R";
            echo $this->twig->render($this->route . 'authorize.html', compact('purchaseitems','authorize'));
        }
    }
    public function authorize_management($id){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $purchaseitems=$this->purchaseItems->get_row($id);
            $authorize = "G";
            echo $this->twig->render($this->route . 'authorize.html', compact('purchaseitems','authorize'));
        }
    }
    public function quote($id){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            $purchaseitems=$this->purchaseItems->get_row($id);
            $authorize = "quote";
            echo $this->twig->render($this->route . 'authorize.html', compact('purchaseitems','authorize'));
        }
    }

    public function orders_inactives_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            echo '<pre>';
            var_dump($_POST);
            die();
        }
    }
    ////ordenes nuevas

    public function orders_new_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($purchases=$this->purchases->get_rows()) {
                # code...
                foreach ($purchases as $key => $purchase) {
                    if ($purchase['status'] == 1 ) {
                        if ($purchase['priority']==0) {
                            $priority="Normal";
                        }else{
                            $priority="Urgente";
                        }

                        $options='
                            <div class="dropdown">
                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if ($purchase['requester_id'] == $_SESSION['dss_user'][0]['id'] ) {//Agregar Cotizacion
                            $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'quote/'. $purchase['id'] .'"><i class="fas fa-edit text-dark"> </i> Editar</a>';
                        }
                        if ($purchase['requester_id'] == $_SESSION['dss_user'][0]['id'] ) {//siguiente punto
                            $options.='<a class="dropdown-item" href="javascript:void(0);" onclick="next_approve('.$purchase['id'].')" ><i class="fas fa-check text-success"> </i>  Terminado</a>';
                        }
                        $options.='    </div>
                                    </div>
                                    ';
                        $date = date_create($purchase['due_date']);
                        $due_date = date_format($date, 'Y-m-d');
                        $today = date('Y-m-d');
    
                        $requerter_name=ucwords($purchase['requester']);
                        $requester='<a> <i>  </i>  '.$requerter_name.'</a>';
                        $year = date("Y");
                        $purchase_id=str_pad($purchase['id'], 3, "0", STR_PAD_LEFT);
                        $id=' <a id ="'.$purchase['id'].'">'.$year.".".$purchase_id.'<a>';
                        $data[]=array(
                            "id"             =>$purchase['id'],
                            "folio"          =>$id,
                            "requester"      =>$requester,
                            "department_name"=>$purchase['department_name'],
                            "priority"       =>$priority,
                            "due_date"       =>$due_date,
                            "date_added"     =>$purchase['date_added'],
                            "options"        =>$options,
                            "today"          =>$today
                        );
                    }
                }
                echo json_encode(array("data" => $data));
            }
        }
    }

    public function orders_pending_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($purchases=$this->purchases->get_rows()) {
                foreach ($purchases as $key => $purchase) {
                    if ($purchase['status'] == 2 ) {
                        if ($purchase['priority']==0) {
                            $priority="Normal";
                        }else{
                            $priority="Urgente";
                        }
                        /////////////////opciones en status
                        $status = "";
                        $pass = false;
                        if($purchase['apro_r'] != NULL OR $purchase['refuse_r'] != NULL){
                            if ($purchase['apro_r'] != NULL) {
                                if ($purchase['apro_ger'] == NULL AND  $purchase['refuse_ger'] == NULL) {
                                    $status="Espera de revisión Gerencia";
                                }
                                if ($purchase['apro_ger'] != NULL ) {
                                    $status="Aprobado";
                                    $pass= true;
                                }
                                if ($purchase['refuse_ger'] != NULL) {
                                    $status="Rechazado";
                                }
                            }
                            if ($purchase['refuse_r'] != NULL) {
                                $status="Rechazado";
                            }
                        }elseif ($purchase['apro_r'] == NULL OR $purchase['refuse_r'] == NULL) {
                            if ($purchase['apro_ger'] == NULL OR $purchase['refuse_ger'] == NULL) {
                                $status="Espera de revisión";
                            }
                            if ($purchase['apro_ger'] != NULL OR $purchase['refuse_ger'] != NULL) {
                                $status="Espera de revisión Presidencia";
                            }
                        }
    
                       /////////////////////////////////
                        $options='
                            <div class="dropdown">
                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                        if (in_array(36, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                            $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'authorize/'. $purchase['id'] .'"><i class="fas fa-angle-double-up text-success"> </i> Autorizar</a>';
                        }
                        if (in_array(37, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                            $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'authorize_management/'. $purchase['id'] .'"><i class="fas fa-angle-up text-success"> </i> Autorizar</a>';
                        }
                        $options.='    </div>
                                    </div>
                                    ';
                        $date = date_create($purchase['due_date']);
                        $due_date = date_format($date, 'Y-m-d');
                        $today = date('Y-m-d');

                        $requerter_name=ucwords($purchase['requester']);
                        $requester='<a> <i>  </i>  '.$requerter_name.'</a>';
                        $year = date("Y");
                        $purchase_id=str_pad($purchase['id'], 3, "0", STR_PAD_LEFT);
                        $id=' <a id ="'.$purchase['id'].'">'.$year.".".$purchase_id.'<a>';
                        $data[]=array(
                            "id"             =>$purchase['id'],
                            "folio"          =>$id,
                            "requester"      =>$requester,
                            "department_name"=>$purchase['department_name'],
                            "priority"       =>$priority,
                            "status"         =>$status,
                            "due_date"       =>$due_date,
                            "date_added"     =>$purchase['date_added'],
                            "options"        =>$options,
                            "today"          =>$today,
                            "pass"           =>$pass,
                        );
                    }
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    function addPurchaseOrder(){
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'addPurchaseOrder.html');
        }else{
           if ($_POST["input_total"] > 3000 ) {
               $this->purchases->requester_id  = $_POST['requester_id'];
               $this->purchases->department_id = $_POST['department_id'];
               $this->purchases->priority      = $_POST['priority'];
               $this->purchases->status        = '1';
               $this->purchases->due_date      = $_POST['due_date'];
               if ($purchase_order_id = $this->purchases->add()) {
                   // Aqui vas a guardar tu PO principal, luego vas a guardar tus lineas
                   foreach ($_POST['supplier'] as $key => $supplier) {
                       $this->purchaseItems->purchase_order_id = $purchase_order_id;
                       $this->purchaseItems->supplier          = $_POST['supplier'][$key];
                       $this->purchaseItems->description       = $_POST['description'][$key];
                       $this->purchaseItems->part_number       = $_POST['part_number'][$key];
                       $this->purchaseItems->qty               = $_POST['qty'][$key];
                       $this->purchaseItems->unit_price        = $_POST['unit_price'][$key];
                       $this->purchaseItems->udm               = $_POST['udm'][$key];
                       $this->purchaseItems->comments          = $_POST['comments'][$key];
                       $this->purchaseItems->total             = $_POST['total'][$key];
                       $this->purchaseItems->add();
                   }
                   $email=$_POST['email'];
                   $this->send_email($_POST['due_date'],$email);
                   header('Location: ' . APP_NAME . CONTROLLER . 'new_order');
                   die();
               }else{
                   echo '<pre>';
                   var_dump('no se pudo');
                   die();
               }
           }else {
                $this->purchases->requester_id  = $_POST['requester_id'];
                $this->purchases->department_id = $_POST['department_id'];
                $this->purchases->priority      = $_POST['priority'];
                $this->purchases->status        = '1';
                $this->purchases->due_date      = $_POST['due_date'];
                if ($purchase_order_id = $this->purchases->add()) {
                    // Aqui vas a guardar tu PO principal, luego vas a guardar tus lineas
                    foreach ($_POST['supplier'] as $key => $supplier) {
                        $this->purchaseItems->purchase_order_id = $purchase_order_id;
                        $this->purchaseItems->supplier          = $_POST['supplier'][$key];
                        $this->purchaseItems->description       = $_POST['description'][$key];
                        $this->purchaseItems->part_number       = $_POST['part_number'][$key];
                        $this->purchaseItems->qty               = $_POST['qty'][$key];
                        $this->purchaseItems->unit_price        = $_POST['unit_price'][$key];
                        $this->purchaseItems->udm               = $_POST['udm'][$key];
                        $this->purchaseItems->comments          = $_POST['comments'][$key];
                        $this->purchaseItems->total             = $_POST['total'][$key];
                        $this->purchaseItems->add_aprove();
                    }
                    $email=$_POST['email'];
                    $this->send_email($_POST['due_date'],$email);
                    header('Location: ' . APP_NAME . CONTROLLER . 'pendings');
                    die();
                }else{
                    echo '<pre>';
                    var_dump('no se pudo');
                    die();
                }
           }

        }
    }

    public function add_purchase_item(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $counter = (isset($_REQUEST['counter'])) ? $_REQUEST['counter'] : 0 ;
            echo $this->twig->render($this->route . 'modals/add_purchase_item.html',compact('counter'));
        }
    }

    public function get_purchase_item_new(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $purchaseitems=$this->purchaseItems->get_row($_POST['id']);
            $page = "new";
            echo $this->twig->render($this->route . 'modals/purchaseMroItems2.html', compact('purchaseitems','page'));
        }
    }


    public function get_purchase_item_approve(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $purchaseitems=$this->purchaseItems->get_row($_POST['id']);
            $page= "approve";
            echo $this->twig->render($this->route . 'modals/purchaseMroItems2.html', compact('purchaseitems','page'));
        }
    }


    public function approve_g_item(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $approval_user_id=$_SESSION['dss_user'][0]['id'];
            $this->purchaseItems->id               = $id;
            $this->purchaseItems->approval_user_id = $approval_user_id;
            if ($this->purchaseItems->approve_g_item()) {
                echo 1;
            }else{
                echo '<pre>';
                var_dump('no se aprovo');
                die();
            }
        }
    }



    public function refuse_g_item(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $approval_user_id=$_SESSION['dss_user'][0]['id'];
            $this->purchaseItems->id               = $id;
            $this->purchaseItems->approval_user_id = $approval_user_id;
            if ($this->purchaseItems->refuse_g_item()) {
                echo 1;
            }else{
                echo '<pre>';
                var_dump('no se aprovo');
                die();
            }
        }
    }


    function approve_r1_item(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $approval_r1_user_id=$_SESSION['dss_user'][0]['id'];
            $this->purchaseItems->id               = $id;
            $this->purchaseItems->approval_r1_user_id = $approval_r1_user_id;
            if ($this->purchaseItems->aprovee_r()) {
                echo 1;
            }else{
                echo '<pre>';
                var_dump('no se aprovo');
                die();
            }
        }
    }


    function refuse_r1_item(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id=$_POST['id'];
            $approval_r1_user_id=$_SESSION['dss_user'][0]['id'];
            $this->purchaseItems->id               = $id;
            $this->purchaseItems->approval_r1_user_id = $approval_r1_user_id;
            if ($this->purchaseItems->refuse_r()) {
                echo 1;
            }else{
                echo '<pre>';
                var_dump('no se aprovo');
                die();
            }
        }
    }


    public function uploadQuotationModal() {
        $quotation = $_POST['id'];
        echo $this->twig->render($this->route . 'modals/uploadQuotationModal.html',compact('quotation'));
    }

    public function uploadImageModal() {
        $image = $_POST['id'];
        echo $this->twig->render($this->route . 'modals/uploadImageModal.html',compact('image'));
    }

    public function EditItemModal() {
        $id = $_POST['id'];
        $item= $this->purchaseItems->get_item($id);
        echo $this->twig->render($this->route . 'modals/EditItemModal.html',compact('item'));
    }


    public function itemEditModal() {
        $id = $_POST['id'];
        $item= $this->items->get_row($id);
        $providers = $this->providers->get_rows_active();
        echo $this->twig->render($this->route . 'modals/itemEditModal.html',compact('item','providers'));
    }
    public function HistoryPriceModal() {
        $id = $_POST['id'];
        $item= $this->items->get_row($id);
        $prices=$this->items_change_price->get_price($id);
        echo $this->twig->render($this->route . 'modals/HistoryPriceModal.html',compact('item','prices'));
    }


    public function AddItemModal() {
        $providers = $this->providers->get_rows_active();
        echo $this->twig->render($this->route . 'modals/AddItemModal.html', compact('providers'));
    }

    public function upload_quotation() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($_FILES['image']['name'] == '') {
                die('No se cargo la imagen');
            } else {
                if ($image = $this->UploadQuotation()) {
                    header('Location: '. APP_NAME . CONTROLLER .'new_order');
                    exit();
                } else {
                    die('Error al cargar imagen');
                }
            }
        }
    }

    public function UploadQuotation() {
        if ($_FILES['image']['type'] != 'application/pdf') {
            return false;
        } else {
            $name = $_POST['id_quotation'] . ".pdf";
            $target_dir = "/var/www/html/cotizaciones/pdf/";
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


    //////subir imagen
    public function upload_image() {
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($_FILES['image']['name'] == '') {
                die('No se cargo la imagen');
            } else {
                if ($image = $this->UploadImage()) {
                    header('Location: '. APP_NAME . CONTROLLER .'new_order');
                    exit();
                } else {
                    die('Error al cargar imagen');
                }
            }
        }
    }

    public function UploadImage() {
        if ($_FILES['image']['type'] != 'image/jpeg') {
            return false;
        } else {
            $name = $_POST['id_image'] . ".jpg";
            $target_dir = "/var/www/html/cotizaciones/imagenes/";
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

    public function view_quotationModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $quotation = $_POST['id'];
            $microtime = microtime();
            $file_exist = file_exists('/var/www/html/cotizaciones/pdf/' .$quotation .'.pdf');
            echo $this->twig->render($this->route . 'modals/view_quotationModal.html',compact('quotation','microtime','file_exist'));
        }
    }

    public function view_pictureModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $image = $_POST['id'];
            $microtime = microtime();
            $file_exist = file_exists('/var/www/html/cotizaciones/imagenes/' .$image .'.jpg');
            echo $this->twig->render($this->route . 'modals/view_pictureModal.html',compact('image','microtime','file_exist'));
        }
    }





    //tabla ordenes cerradas
    public function orders_close_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $purchases=$this->purchases->get_rows();
            $data = [];
            foreach ($purchases as $key => $purchase) {
                if ($purchase['status'] == 0 ) {
                    if ($purchase['priority']==0) {
                        $priority="Normal";
                    }else{
                        $priority="Urgente";
                    }
                    /////////////////opciones en status
                    $status = "";
                    $pass = false;
                    if($purchase['apro_r'] != NULL OR $purchase['refuse_r'] != NULL){
                        if ($purchase['apro_r'] != NULL) {
                            if ($purchase['apro_ger'] == NULL AND  $purchase['refuse_ger'] == NULL) {
                                $status="Espera de revisión Gerencia";
                            }
                            if ($purchase['apro_ger'] != NULL ) {
                                $status="Aprobado";
                                $pass= true;
                            }
                            if ($purchase['refuse_ger'] != NULL) {
                                $status="Rechazado";
                            }
                        }
                        if ($purchase['refuse_r'] != NULL) {
                            $status="Rechazado";
                        }
                    }elseif ($purchase['apro_r'] == NULL OR $purchase['refuse_r'] == NULL) {
                        if ($purchase['apro_ger'] == NULL OR $purchase['refuse_ger'] == NULL) {
                            $status="Espera de revisión";
                        }
                        if ($purchase['apro_ger'] != NULL OR $purchase['refuse_ger'] != NULL) {
                            $status="Espera de revisión Presidencia";
                        }
                    }
    
                   /////////////////////////////////
                    $options='
                        <div class="dropdown">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">';
                    if (in_array(36, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                        $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'authorize/'. $purchase['id'] .'"><i class="fas fa-angle-double-up text-success"> </i> Autorizar</a>';
                    }
                    if (in_array(37, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                        $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'authorize_management/'. $purchase['id'] .'"><i class="fas fa-angle-up text-success"> </i> Autorizar</a>';
                    }
                    if ($purchase['requester_id'] == $_SESSION['dss_user'][0]['id'] ) {//Agregar Cotizacion
                        $options.='<a class="dropdown-item" href="'. APP_NAME . CONTROLLER .'quote/'. $purchase['id'] .'"><i class="fas fa-archive text-dark"> </i> Cotización</a>';
                    }
                    $options.='    </div>
                                </div>
                                ';
                    $date = date_create($purchase['due_date']);
                    $due_date = date_format($date, 'Y-m-d');
                    $today = date('Y-m-d');
    
                    $requerter_name=ucwords($purchase['requester']);
                    $requester='<a> <i>  </i>  '.$requerter_name.'</a>';
                    $year = date("Y");
                    $purchase_id=str_pad($purchase['id'], 3, "0", STR_PAD_LEFT);
                    $id=' <a id ="'.$purchase['id'].'">'.$year.".".$purchase_id.'<a>';
                    $data[]=array(
                        "id"             =>$purchase['id'],
                        "folio"          =>$id,
                        "requester"      =>$requester,
                        "department_name"=>$purchase['department_name'],
                        "priority"       =>$priority,
                        "status"         =>$status,
                        "due_date"       =>$due_date,
                        "date_added"     =>$purchase['date_added'],
                        "options"        =>$options,
                        "today"          =>$today,
                        "pass"           =>$pass,
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function next_approve(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            if ($this->purchases->next_approve($_POST['id'])) {
               echo 1;
            }else{
                echo 2 ;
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


    public function active_providers_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($providers = $this->providers->get_rows()){
                foreach($providers as $key => $provider){
                    if ($provider['active'] == 1){
                        $action='
                            <div class="dropdown">
                                <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                </button>
                                <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">';
                        if (in_array(42, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                        $action.='   <a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#editProviderModal" data-id="'.$provider['provider_id'].'"><i class="fas fa-pencil-alt"></i> Editar proveedor</a>
                                    <a class="dropdown-item hover-success" href="javascript:void(0);" onClick="disableProvider(\''. $provider['provider_id'] .'\')"><i class="fas fa-bell"></i> Deshabilitar proveedor</a>';
                            }else{
                        $action.='
                                <a class="dropdown-item hover-success" href="javascript:void(0);" onClick="no_privileges()"><i class="fas fa-bell"></i> Deshabilitar proveedor</a>';
                            }
                        $action.='</div>
                        </div>';

                        $data[] = array(
                            'id'            => $provider['provider_id'],
                            'name'          => $provider['name'],
                            'phone'         => $provider['phone'],
                            'phone_2'       => $provider['phone_2'],
                            'contact'       => $provider['contact'],
                            'contact_2'     => $provider['contact_2'],
                            'email'         => $provider['email'],
                            'email_2'       => $provider['email_2'],
                            'razon_social'  => $provider['razon_social'],
                            'address'       => $provider['address'],
                            'zip_code'      => $provider['zip_code'],
                            'city'          => $provider['city'],
                            'state'         => $provider['state'],
                            'actions'       => $action
                        );
                    }
                }
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function inactive_providers_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($providers = $this->providers->get_rows()){
                foreach($providers as $key => $provider){
                    if ($provider['active'] == 0){
                        $action='
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item hover-success" href="javascript:void(0);" onClick="enableProvider(\''. $provider['provider_id'] .'\')"><i class="fas fa-bell"></i> Reactivar proveedor</a>
                            </div>
                        </div>';

                        $data[] = array(
                            'id'            => $provider['provider_id'],
                            'name'          => $provider['name'],
                            'phone'         => $provider['phone'],
                            'phone_2'       => $provider['phone_2'],
                            'contact'       => $provider['contact'],
                            'contact_2'     => $provider['contact_2'],
                            'email'         => $provider['email'],
                            'email_2'       => $provider['email_2'],
                            'razon_social'  => $provider['razon_social'],
                            'address'       => $provider['address'],
                            'zip_code'      => $provider['zip_code'],
                            'city'          => $provider['city'],
                            'state'         => $provider['state'],
                            'actions'       => $action
                        );
                    }
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function addProviderModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'modals/addProviderModal.html');
        }
    }
    public function add_provider(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->providers->name          =$_POST['name'];
            $this->providers->razon_social  =$_POST['razon_social']??null;
            $this->providers->phone         =$_POST['phone']??null;
            $this->providers->phone_2       =$_POST['phone_2']??null;
            $this->providers->contact       =$_POST['contact']??null;
            $this->providers->contact_2     =$_POST['contact_2']??null;
            $this->providers->email         =$_POST['email']??null;
            $this->providers->email_2       =$_POST['email_2']??null;
            $this->providers->address       =$_POST['address']??null;
            $this->providers->zip_code      =$_POST['zip_code']??null;
            $this->providers->city          =$_POST['city']??null;
            $this->providers->state         =$_POST['state']??null;
            if ($this->providers->add()) {
                header("location: /dss/purchase/providers");
                exit();
            } else {
               echo '<pre>';
               var_dump('no se pud');
               die();
            }
        }
    }


    public function editProvider(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->providers->name          =$_POST['name'];
            $this->providers->razon_social  =$_POST['razon_social']??null;
            $this->providers->phone         =$_POST['phone']??null;
            $this->providers->phone_2       =$_POST['phone_2']??null;
            $this->providers->contact       =$_POST['contact']??null;
            $this->providers->contact_2     =$_POST['contact_2']??null;
            $this->providers->email         =$_POST['email']??null;
            $this->providers->email_2       =$_POST['email_2']??null;
            $this->providers->address       =$_POST['address']??null;
            $this->providers->zip_code      =$_POST['zip_code']??null;
            $this->providers->city          =$_POST['city']??null;
            $this->providers->state         =$_POST['state']??null;
            $this->providers->provider_id   =$_POST['provider_id']??null;
            if ($this->providers->update()) {
                header("location: /dss/purchase/providers");
                exit();
            } else {
               echo '<pre>';
               var_dump('no se pud');
               die();
            }
        }
    }

    public function editProviderModal(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $provider = $this->providers->get_row($_POST['id']); // Obtenemos los datos del proveedor que vamos a editar y lo spasamos a la vista del modal
            echo $this->twig->render($this->route . 'modals/editProviderModal.html', compact('provider'));
        }
    }

    public function disableProvider(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($this->providers->disable($_POST['id'])) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function enableProvider(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($this->providers->enable($_POST['id'])) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }
    public function active_item(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($this->items->active_item($_POST['id'])) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }
    public function inactive_item(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            if ($this->items->inactive_item($_POST['id'])) {
                echo 1;
            } else {
                echo 0;
            }
        }
    }

    public function items_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($items = $this->items->get_rows_active()){
                foreach($items as $key => $item){
                    $action='
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">';
                    if (in_array(42, $_SESSION['privileges_dss'])) {
                    $action.='  <a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#itemEditModal" data-id="'.$item['id'].'"><i class="fas fa-pencil-alt"></i> Editar item</a>
                                <a class="dropdown-item hover-success" href="javascript:void(0);" onclick="inactive_item(\''. $item['id'] .'\')"><i class="text-center text-danger  fas fa-times" style="min-width: 20px"></i> Inactivar </a>';
                        }
                    $action.='</div>
                    </div>';
                        switch ($item['type']) {
                            case 1:
                                $type = "Consumible";
                                break;
                            case 2:
                                $type = "Herramienta";
                                break;
                            case 3:
                                $type = "Refaccion";
                                break;
                            }
                    $cost = $item['cost'];
                    if ($item['id_item'] != null) {
                        $cost = '<a href="javascript:void(0);" data-toggle="modal" data-target="#HistoryPriceModal" data-id="'.$item['id'].'">'.$item['cost'].'</a>';
                    }
                    $data[]            = array(
                        'id'              => $item['id'],
                        'np'              => $item['np'],
                        'description'     => $item['description'],
                        'marca'           => $item['marca'],
                        'udm'             => $item['udm'],
                        'min'             => $item['min'],
                        'max'             => $item['max'],
                        'type'            => $type,
                        'provider_name_1' => $item['provider_name_1'],
                        'provider_name_2' => $item['provider_name_2'],
                        'cost'            => $cost,
                        'devilery_time'   => $item['devilery_time'],
                        'comments'        => $item['comments'],
                        'actions'         => $action
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function items_inactive_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($items = $this->items->get_rows_inactive()){
                foreach($items as $key => $item){
                    $action='
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">';
                    if (in_array(42, $_SESSION['privileges_dss'])) {
                    $action.='<a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#itemEditModal" data-id="'.$item['id'].'"><i class="fas fa-pencil-alt"></i> Editar item</a>
                            <a class="dropdown-item hover-success" href="javascript:void(0);" onclick="active_item(\''. $item['id'] .'\')"><i class="text-center text-success  fas fa-check" style="min-width: 20px"></i> Activar </a>';
                        }
                    $action.='</div>
                    </div>';
                        switch ($item['type']) {
                            case 1:
                                $type = "Consumible";
                                break;
                            case 2:
                                $type = "Herramienta";
                                break;
                            case 3:
                                $type = "Refaccion";
                                break;
                            }
                    $cost = $item['cost'];
                    if ($item['id_item'] != null) {
                        $cost = '<a href="javascript:void(0);" data-toggle="modal" data-target="#HistoryPriceModal" data-id="'.$item['id'].'">'.$item['cost'].'</a>';
                    }
                    $data[]            = array(
                        'id'              => $item['id'],
                        'np'              => $item['np'],
                        'description'     => $item['description'],
                        'marca'           => $item['marca'],
                        'udm'             => $item['udm'],
                        'min'             => $item['min'],
                        'max'             => $item['max'],
                        'type'            => $type,
                        'provider_name_1' => $item['provider_name_1'],
                        'provider_name_2' => $item['provider_name_2'],
                        'cost'            => $cost,
                        'devilery_time'   => $item['devilery_time'],
                        'comments'        => $item['comments'],
                        'actions'         => $action
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }


    public function item_edit_save(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $item= $this->items->get_row($_POST['id']);
            $this->items->id           =$_POST['id'];
            $this->items->np           =$_POST['np'];
            $this->items->description  =$_POST['description'];
            $this->items->marca        =$_POST['marca']??null;
            $this->items->udm          =$_POST['udm']??null;
            $this->items->type         =$_POST['type']??null;
            $this->items->min          =$_POST['min']??null;
            $this->items->max          =$_POST['max']??null;
            $this->items->cost         =$_POST['cost']??null;
            $this->items->provider_id_1 =$_POST['provider_id_1']??null;
            $this->items->provider_id_2 =$_POST['provider_id_2']??null;
            $this->items->devilery_time =$_POST['devilery_time']??null;
            $this->items->comments    =$_POST['comments']??null;
            if ($this->items->edit()) {
                if ($item['cost'] != $_POST['cost']) {
                    $rs=$this->items_change_price->add($_POST['id'],$item['cost'],$_POST['cost'],$_SESSION['dss_user'][0]['id']);
                    header("location: /dss/purchase/items");
                    exit();
                }else{

                    header("location: /dss/purchase/items");
                    exit();
                }
            } else {
               echo '<pre>';
               var_dump('no se pudo');
               die();
            }
        }
    }

    public function item_new_save(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $this->items->np            =$_POST['np'];
            $this->items->description   =$_POST['description'];
            $this->items->marca         =$_POST['marca']??null;
            $this->items->udm           =$_POST['udm']??null;
            $this->items->type          =$_POST['type']??null;
            $this->items->min           =$_POST['min']??null;
            $this->items->max           =$_POST['max']??null;
            $this->items->cost          =$_POST['cost']??null;
            $this->items->provider_id_1 =$_POST['provider_id_1']??null;
            $this->items->provider_id_2 =$_POST['provider_id_2']??null;
            $this->items->devilery_time =$_POST['devilery_time']??null;
            $this->items->comments      =$_POST['comments']??null;
            if ($this->items->add()) {
                header("location: /dss/purchase/items");
                exit();
            } else {
               echo '<pre>';
               var_dump('no se pudo');
               die();
            }
        }
    }



    public function inventory_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data = [];
            // if ($inventory = $this->inventory->get_rows_consumable()) {
            if ($inventory = $this->items->get_rows_inventory()) {
                foreach ($inventory as $key => $item) {
                    $action = '
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">';
                            if ($item['qty'] != 0) {
                                # code...
                                if (in_array(42, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                                    if ($item['type']==1 OR $item['type']==3) {
                                        $action .= '<a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#DeliverConsumableModal" data-id="'.$item['inventory_id'].'"><i class="fas fa-fill-drip "></i> Entregar Material  </a>';
                                    }
                                    if ($item['type']==2) {
                                        # code...
                                        $action .= '<a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#DeleteToolModal" data-id="' . $item['inventory_id'] . '"><i class="fas fa-ban text-danger"></i> Eliminar herramienta</a>
                                                    <a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#LendToolModal" data-id="' . $item['inventory_id'] . '"><i class="fas fa-toolbox"></i> Prestar herramienta</a>';
                                    }
                                }
                            }
                    $action .= '</div>
                    </div>';
                    $item_name='<span  data-toggle="tooltip" title=" '.$item['description'].'">'.$item['np'] .'</span>';
                    $data[] = array(
                        'id'          => $item['id'],
                        'inventory_id'=> $item['inventory_id'],
                        'description' => $item['description'],
                        'item_name'   => $item_name,
                        'qty'         => $item['qty'],
                        'min'         => $item['min'],
                        'max'         => $item['max'],
                        'type'        => $item['type_name'],
                        'item_udm'    => $item['udm'],
                        'actions'     => $action
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function history_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {

            //$where = sprintf('t1.`date_added` BETWEEN \'%s\' AND \'%s\' ', $_POST['from'] . ' 00:00:00', $_POST['until'] . ' 23:59:59');

            $data = [];
            if ($inventory_history = $this->inventory_history->get_rows()) {
                foreach ($inventory_history as $key => $item) {
                    switch ( $item['type']) {
                        case 1:
                            $type='Se agrego '.$item['qty'].'  '.$item['item_udm'].' ';
                            break;
                        case 2:
                            $type='Se Elimino '.$item['qty'].'  '.$item['item_udm'].' quedando ' . $item['qty_new'];
                            break;
                        case 3:
                            $type='Se agrego '.$item['qty'].'  '.$item['item_udm'].' dejando un total de '.$item['qty_new'].' '.$item['item_udm'];
                            break;
                        case 4:
                            $type='Se Entrego '.$item['qty'].'  '.$item['item_udm'].' dejando un total de '.$item['qty_new'].' '.$item['item_udm'];
                            break;
                        default:
                            # code...
                            break;
                    }
                    switch ( $item['payment_type']) {
                        case 1:
                            $payment_type='Efectivo';
                            break;
                        case 2:
                            $payment_type='Cheque';
                            break;
                        case 3:
                            $payment_type='Transferencia';
                            break;
                        default:
                            $payment_type='';
                            break;
                    }

                    $porcent_iva= $item['porcent_iva']. '%';
                    if ($item['porcent_iva'] != null) {
                        $porcent_iva= $item['porcent_iva']. '%';
                    }else{
                        $porcent_iva='';
                    }
                    $item_name='<span  data-toggle="tooltip" title=" '.$item['item_description'].'">'.$item['item_name'] .'</span>';
                    $data[] = array(
                        'id'              => $item['id'],
                        'item_id'         => $item['item_id'],
                        'item_name'       => $item_name,
                        'qty'             => $item['qty'],
                        'type'            => $type,
                        'staff_name'      => $item['staff_name'],
                        'date_added'      => $item['date_added'],
                        'provider_name'   => $item['provider_name'],
                        'cost_unitary'    => $item['cost_unitary'],
                        'subtotal'        => $item['subtotal'],
                        'cost'            => $item['cost'],
                        'invoice'         => $item['invoice'],
                        'payment_type'    => $payment_type,
                        'porcent_iva'     => $porcent_iva,
                        'deliver_name'    => $item['deliver_name'],
                        'deliver_area'    => $item['deliver_area'],
                        'machinery'       => $item['machinery'],
                        'deliver_proyect' => $item['deliver_proyect'],
                        'comments'        => $item['comments'],
                        'type_item'       => $item['type'],
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }


    public function tool_table(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data = [];
            if ($inventory = $this->inventory->get_rows_tool()) {
                foreach ($inventory as $key => $item) {
                    $action = '
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">';
                    // if (in_array(42, $_SESSION['privileges_dss'])) {//autorizacion de gerencia
                    //     if ($item['item_type']==1 OR $item['item_type']==3) {
                    //         $action .= '<a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#DeliverConsumableModal" data-id="'.$item['id'].'"><i class="fas fa-fill-drip "></i> Entregar Material  </a>';
                    //     }
                    //     if ($item['item_type']==2) {
                    //         # code...
                    //         $action .= '<a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#DeleteToolModal" data-id="' . $item['id'] . '"><i class="fas fa-ban text-danger"></i> Eliminar herramienta</a>
                    //                     <a class="dropdown-item hover-success" href="javascript:void(0);" data-toggle="modal" data-target="#LendToolModal" data-id="' . $item['id'] . '"><i class="fas fa-toolbox"></i> Prestar herramienta</a>';
                    //     }
                    // }
                    $action .= '</div>
                    </div>';
                    $name_inventory= str_pad($item['name_inventory'], 3, "0", STR_PAD_LEFT);
                    $item_name='<span  data-toggle="tooltip" title=" '.$item['description'].'">'.$item['item_name'] .'</span>';
                    if ($item['status']==0) {
                        $status='MRO';
                    }else{
                        $status='Prestamo';
                    }
                    $data[] = array(
                        'id'             => $item['id'],
                        'item_id'        => $item['item_id'],
                        'description'    => $item['description'],
                        'item_name'      => $item_name,
                        'name_inventory' => $name_inventory,
                        'status'         => $status,
                        'user_asigned'   => '1',
                        'qty'            => $item['qty'],
                        'item_udm'       => $item['item_udm'],
                        'actions'        => $action
                    );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function AddInventoryModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $items= $this->items->get_rows_active_consumable();
            $providers= $this->providers->get_rows_active();
            echo $this->twig->render($this->route . 'modals/AddInventoryModal.html', compact('items','providers'));
        }
    }
    public function item_get_udm(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $item_id = $_POST['item_id'];
            $udm = $this->items->item_get_udm($item_id);
            echo $udm;
        }
    }


    public function inventory_new_save(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $item=$this->items->get_row($_POST['item_id']);//traemos la informacion del item
               $inventory= $this->inventory->get_row_by_item_id($_POST['item_id']);//verificacmos si hayinformacion en inventario
               if ($inventory !=null) {//si  hay informacion en inventario se actualiza el inventario
                    $inventory_qty = $inventory['qty'] + $_POST['qty'];
                    $this->inventory->qty = $inventory_qty;
                    $this->inventory->id  = $inventory['id'];
                    if ($this->inventory->update_qty()) {////guardamos el inventario
                        $this->inventory_history->item_id       = $_POST['item_id'];
                        $this->inventory_history->qty           = $_POST['qty'];
                        $this->inventory_history->qty_old       = $inventory['qty'];
                        $this->inventory_history->qty_new       = $inventory_qty;
                        $this->inventory_history->provider_id   = $_POST['provider_id'];
                        $this->inventory_history->cost_unitary  = $_POST['cost_unitary'];
                        $this->inventory_history->porcent_iva   = $_POST['porcent_iva'];
                        $this->inventory_history->subtotal      = $_POST['subtotal'];
                        $this->inventory_history->cost          = $_POST['cost'];
                        $this->inventory_history->invoice       = $_POST['invoice']??null;
                        $this->inventory_history->payment_type  = $_POST['payment_type'];
                        $this->inventory_history->porcent_iva   = $_POST['porcent_iva']??null;
                        $this->inventory_history->type          = 3;
                        $this->inventory_history->comments      = $_POST['comments'];
                        $this->inventory_history->staff_user_id = $_SESSION['dss_user'][0]['id'];
                        if ($this->inventory_history->add()) {/////guardamos el historial
                            header("location: /dss/purchase/inventory");
                            exit();
                        }else {
                            echo '<pre>';
                            var_dump('no se pudo historial');
                            die();
                        }
                    }else{
                        echo '<pre>';
                        var_dump('no se pudo');
                        die();
                    }
                }else{////si no hay informacion en inventario
                    $this->inventory->item_id = $_POST['item_id'];
                    $this->inventory->qty     = $_POST['qty'];
                    if ($this->inventory->add()) {
                        $this->inventory_history->item_id      = $_POST['item_id'];
                        $this->inventory_history->qty          = $_POST['qty'];
                        $this->inventory_history->qty_old      = 0;
                        $this->inventory_history->qty_new      = $_POST['qty'];
                        $this->inventory_history->provider_id  = $_POST['provider_id'];
                        $this->inventory_history->cost_unitary  = $_POST['cost_unitary'];
                        $this->inventory_history->porcent_iva   = $_POST['porcent_iva'];
                        $this->inventory_history->subtotal      = $_POST['subtotal'];
                        $this->inventory_history->cost         = $_POST['cost'];
                        $this->inventory_history->invoice       = $_POST['invoice']??null;
                        $this->inventory_history->payment_type = $_POST['payment_type'];
                        $this->inventory_history->porcent_iva  = $_POST['porcent_iva']??null;
                        $this->inventory_history->type         = 1;
                        $this->inventory_history->comments     = $_POST['comments'];
                        $this->inventory_history->staff_user_id = $_SESSION['dss_user'][0]['id'];
                        if ($this->inventory_history->add()) {
                            header("location: /dss/purchase/inventory");
                            exit();
                        }else {
                            echo '<pre>';
                            var_dump('no se pudo historial');
                            die();
                        }
                    }else{
                        echo '<pre>';
                        var_dump('no se pudo agregar');
                        die();
                    }
                }
        }
    }

    public function DeliverConsumableModal() {
        $id = $_POST['id'];
        $item= $this->inventory->get_row($id);
        $machinerys = $this->machinery->get_rows();
        echo $this->twig->render($this->route . 'modals/DeliverConsumableModal.html',compact('item','machinerys'));
    }
    public function deliver_consumable(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {

            $id = $_POST['id'];
            $item= $this->inventory->get_row($id);
            $qty = $item['qty'] - $_POST['qty'];
            if ($qty > 0 ){
                $this->inventory->id  = $id;
                $this->inventory->qty = $qty;
                if ($this->inventory->update_qty()) {
                    $this->inventory_history->item_id         = $_POST['item_id'];
                    $this->inventory_history->qty             = $_POST['qty'];
                    $this->inventory_history->qty_old         = $item['qty'];
                    $this->inventory_history->qty_new         = $qty;
                    $this->inventory_history->deliver_name    = $_POST['deliver_name']??null;
                    $this->inventory_history->deliver_area    = $_POST['deliver_area']??null;
                    $this->inventory_history->deliver_machine = $_POST['machinery_id']??null;
                    $this->inventory_history->deliver_proyect = $_POST['deliver_proyect']??null;
                    $this->inventory_history->provider_id     = null;
                    $this->inventory_history->cost            = null;
                    $this->inventory_history->payment_type    = null;
                    $this->inventory_history->porcent_iva     = null;
                    $this->inventory_history->type            = 4;
                    $this->inventory_history->comments        = $_POST['comments'];
                    $this->inventory_history->staff_user_id   = $_SESSION['dss_user'][0]['id'];
                    if ($this->inventory_history->add()) {
                        header("location: /dss/purchase/inventory");
                        exit();
                    }else {
                        echo '<pre>';
                        var_dump('no se pudo historial');
                        die();
                    }
                }else{
                    echo '<pre>';
                    var_dump('no actualizo inventario');
                    die();
                }
            }else{
                $this->inventory->id = $id;
                if ($this->inventory->delete()) {
                    $this->inventory_history->item_id         = $_POST['item_id'];
                    $this->inventory_history->qty             = $_POST['qty'];
                    $this->inventory_history->qty_old         = $item['qty'];
                    $this->inventory_history->qty_new         = $qty;
                    $this->inventory_history->deliver_name    = $_POST['deliver_name']??null;
                    $this->inventory_history->deliver_area    = $_POST['deliver_area']??null;
                    $this->inventory_history->deliver_machine = $_POST['machinery_id']??null;
                    $this->inventory_history->deliver_proyect = $_POST['deliver_proyect']??null;
                    $this->inventory_history->provider_id     = null;
                    $this->inventory_history->cost            = null;
                    $this->inventory_history->payment_type    = null;
                    $this->inventory_history->porcent_iva     = null;
                    $this->inventory_history->type            = 2;
                    $this->inventory_history->comments        = $_POST['comments'];
                    $this->inventory_history->staff_user_id   = $_SESSION['dss_user'][0]['id'];
                    if ($this->inventory_history->add()) {
                        header("location: /dss/purchase/inventory");
                        exit();
                    }else {
                        echo '<pre>';
                        var_dump('no se pudo historial');
                        die();
                    }
                }else{
                    echo '<pre>';
                    var_dump('no actualizo elimino inventario');
                    die();
                }
            }
        }
    }
    public function LendToolModal() {
        $id = $_POST['id'];
        $item= $this->inventory->get_row($id);
        echo $this->twig->render($this->route . 'modals/LendToolModal.html',compact('item'));
    }
    public function DeleteToolModal() {
        $id = $_POST['id'];
        $item= $this->inventory->get_row($id);
        echo $this->twig->render($this->route . 'modals/DeleteToolModal.html',compact('item'));
    }



    public function delete_tool(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $id = $_POST['id'];
            $this->inventory->id = $id;
            $item= $this->inventory->get_row($id);
            if ($this->inventory->delete()) {
                $this->inventory_history->item_id      = $_POST['item_id'];
                $this->inventory_history->qty          = $item['qty'];
                $this->inventory_history->qty_old      = $item['qty'];
                $this->inventory_history->qty_new      = 0;
                $this->inventory_history->provider_id  = null;
                $this->inventory_history->cost         = null;
                $this->inventory_history->payment_type = null;
                $this->inventory_history->porcent_iva  = null;
                $this->inventory_history->type         = 2;
                $this->inventory_history->comments     = $_POST['comments'];
                $this->inventory_history->staff_user_id = $_SESSION['dss_user'][0]['id'];
                if ($this->inventory_history->add()) {
                    header("location: /dss/purchase/inventory");
                    exit();
                }else {
                    echo '<pre>';
                    var_dump('no se pudo historial');
                    die();
                }
            }else{
                echo '<pre>';
                var_dump('no actualizo elimino inventario');
                die();
            }
        }
    }



    public function send_email($entrega,$email){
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
            $this->mail->setFrom(''.$email.'', 'Compras');
            $this->mail->addAddress('manuelmtz9k@gmail.com', 'Manuel Martinez');     // Add a recipient

            // Content
            $this->mail->isHTML(true);                                  // Set email format to HTML
            $this->mail->Subject = 'Reporte cotizaciones ';
            $this->mail->Body    = '<p>Tu cotizaación ha sido dada de alta<p>
                                    <p>Correo de prueba! desde el send '.$entrega.'<p></b>';
            $this->mail->AltBody = 'Veamos si funciona';

            $this->mail->send();
            echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$this->mail->ErrorInfo}";
        }
    }









}
?>