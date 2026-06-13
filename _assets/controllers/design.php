<?php
class Design{
    public function __construct($twig,$mail) {
        $this->twig                     = $twig;
        $this->mail               = $mail;
        $this->route                    = 'views/Design/';
        $this->dss_users                = new UsersModel();
        $this->departments              = new DepartmentsModel();
        $this->privileges_users         = new PrivilegesUsersModel();
        $this->design_activities        = new DesignActivitiesModel();


    }
    public function activities($result=false) {
        if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
            echo $this->twig->render($this->route . 'activities.html', compact('result'));
        }
    }

    public function design_activities_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $activities=$this->design_activities->get_rows();
            $data = [];
            foreach ($activities as $key => $activity) {
                $options = '<div class="dropdown">
                    <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">';
                    if (in_array(65, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#EditActivitiDesignModal" data-id="'.$activity['id'].'"><i class="text-center far fa-edit" style="min-width: 20px"></i>Editar</a>';
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#StatusDesignModal" data-id="'.$activity['id'].'"><i class="text-center fas fa-thumbs-up" style="min-width: 20px"></i>Estatus</a>';
                    }
                    if (in_array(66, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#EditPriorityDesignModal" data-id="'.$activity['id'].'"><i class="text-center fas fa-sort-numeric-down" style="min-width: 20px"></i>Prioridad</a>';

                    }
                    if (in_array(67, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#finishActivitiModal" data-id="'.$activity['id'].'"><i class="text-center fas fa-check-circle" style="min-width: 20px"></i>Finalizar</a>';
                    }

                    $options .= '
                        </div>
                    </div>';
                $data[]=array(
                    "id"              => $activity['id'],
                    "date_added"      => $activity['date_added'],
                    "date_commitment" => $activity['date_commitment'],
                    "date_finish"     => $activity['date_finish'],
                    "project"         => $activity['project'],
                    "estimated_time"  => $activity['estimated_time'],
                    "real_time"       => $activity['real_time'],
                    "priority"        => $activity['priority'],
                    "activity"        => $activity['activity'],
                    "asigned"         => $activity['responsable'],
                    "requirementer"   => $activity['requirementer'],
                    "comments"        => $activity['comments'],
                    "state"           => $activity['state'],
                    "option"          => $options
                );
            }
            echo json_encode(array("data" => $data));
        }
    }

    public function design_activities_inactive_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $activities=$this->design_activities->get_rows_inactive();
            $data = [];
            foreach ($activities as $key => $activity) {
                $options = '<div class="dropdown">
                    <button class="btn bg-gradient-info dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Opciones
                    </button>
                    <div class="dropdown-menu border-dark" aria-labelledby="dropdownMenuButton">';
                    if (in_array(65, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#EditActivitiDesignModal" data-id="'.$activity['id'].'"><i class="text-center far fa-edit" style="min-width: 20px"></i>Editar</a>';
                    }
                    if (in_array(66, $_SESSION['privileges_dss'])) {
                        $options .= '<a class="dropdown-item-text" href="javascript:void(0);" data-toggle="modal" data-target="#EditPriorityDesignModal" data-id="'.$activity['id'].'"><i class="text-center fas fa-sort-numeric-down" style="min-width: 20px"></i>Prioridad</a>';
                    }

                    $options .= '
                        </div>
                    </div>';
                $data[]=array(
                    "id"              => $activity['id'],
                    "date_added"      => $activity['date_added'],
                    "date_commitment" => $activity['date_commitment'],
                    "date_finish"     => $activity['date_finish'],
                    "project"         => $activity['project'],
                    "estimated_time"  => $activity['estimated_time'],
                    "real_time"       => $activity['real_time'],
                    "priority"        => $activity['priority'],
                    "activity"        => $activity['activity'],
                    "asigned"         => $activity['responsable'],
                    "requirementer"   => $activity['requirementer'],
                    "comments"        => $activity['comments'],
                    "state"           => $activity['state'],
                    "option"          => $options
                );
            }
            echo json_encode(array("data" => $data));
        }
    }
    public function addActivityModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $tecnicals = $this->dss_users->get_tecnicals_design();
            echo $this->twig->render($this->route . 'modals/addActivityModal.html',compact('tecnicals'));

        }
    }
    public function EditActivitiDesignModal(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $tecnicals = $this->dss_users->get_tecnicals_design();
            $order = $this->design_activities->get_row($_POST['id']);
            echo $this->twig->render($this->route . 'modals/EditActivityModal.html',compact('tecnicals','order'));
        }
    }
    public function EditPriorityDesignModal(){
        $order = $this->design_activities->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/EditPriorityDesignModal.html',compact('order'));
    }
    public function StatusDesignModal(){
        $order = $this->design_activities->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/StatusDesignModal.html',compact('order'));
    }
    public function finishActivitiModal(){
        $order = $this->design_activities->get_row($_POST['id']);
        echo $this->twig->render($this->route . 'modals/finishActivitiModal.html',compact('order'));
    }
    public function new_activity(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $this->design_activities->date_commitment = $_POST['date_commitment'] ??null;
            $this->design_activities->project         = $_POST['project'] ??null;
            $this->design_activities->estimated_time  = $_POST['estimated_time'] ??null;
            $this->design_activities->priority        = $_POST['priority'] ??null;
            $this->design_activities->activity        = $_POST['activity'] ??null;
            $this->design_activities->asigned         = $_POST['asigned'] ??null;
            $this->design_activities->requirementer   = $_POST['requirementer'] ??null;
            $this->design_activities->comments        = $_POST['comments'] ??null;
            $this->design_activities->user_create     = $_SESSION['dss_user'][0]['id'];
            if($this->design_activities->add()){
                $response = 0;
            }
            echo json_encode($response);

        }
    }
    public function edit_activity(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $this->design_activities->date_commitment = $_POST['date_commitment'] ??null;
            $this->design_activities->project         = $_POST['project'] ??null;
            $this->design_activities->estimated_time  = $_POST['estimated_time'] ??null;
            $this->design_activities->activity        = $_POST['activity'] ??null;
            $this->design_activities->asigned         = $_POST['asigned'] ??null;
            $this->design_activities->requirementer   = $_POST['requirementer'] ??null;
            $this->design_activities->comments        = $_POST['comments'] ??null;
            $this->design_activities->id              = $_POST['id'];
            if($this->design_activities->update_activity()){
                $response = 0;
            }
            echo json_encode($response);
        }
    }
    public function edit_activity_priority(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $order = $this->design_activities->get_row($_POST['id']);
            $response = 1;
            $this->design_activities->priority        = $_POST['priority'] ??null;
            $this->design_activities->id              = $_POST['id'];
            if($this->design_activities->update_priority()){
                $response = 0;
                self::send_email($order,$_POST['priority']);
            }
            echo json_encode($response);
        }
    }
    public function finish_activity(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $this->design_activities->real_time       = $_POST['real_time'] ??null;
            $this->design_activities->user_finish     = $_SESSION['dss_user'][0]['id'];
            $this->design_activities->id              = $_POST['id'];
            if($this->design_activities->finish_activity()){
                $response = 0;
            }
            echo json_encode($response);
        }
    }
    public function status_activity(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $response = 1;
            $this->design_activities->state       = $_POST['state'] ??null;
            $this->design_activities->id              = $_POST['id'];
            if($this->design_activities->status_activity()){
                $response = 0;
            }
            echo json_encode($response);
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

    public function send_email($order,$priority){
        $email = 'mmartinez@daylightcorr.com';
        $DateAndTime = date('Y-m-d h:i:s a');
        try {
            //Server settings
            $this->mail->SMTPDebug = 0;                                        // Enable verbose debug output
            $this->mail->isSMTP();                                            // Send using SMTP
            $this->mail->Host       = 'mail.daylightcorr.com.mx';                    // Set the SMTP server to send through
            $this->mail->SMTPAuth   = true;                                   // Enable SMTP authentication
            $this->mail->Username   = 'daylightsystem@daylightcorr.com';                     // SMTP username
            $this->mail->Password   = 'NqbW!oC#DH~a';                               // SMTP password
            $this->mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            //Recipients
            $this->mail->setFrom('daylightsystem@daylightcorr.com', 'Sistema');
            $this->mail->addAddress(''.$email.'', 'Manuel Martinez');     // Add a recipient
            $this->mail->addAddress('jsalas@daylightcorr.com', 'Ephrain Morales');     // Add a recipient
            $this->mail->addAddress('earredondo@daylightcorr.com', 'Cesar Villegas');     // Add a recipient
            $this->mail->addAddress('amoreno@daylightcorr.com', 'Ivon Chairez');     // Add a recipient
            $this->mail->addAddress('jarias@daylightcorr.com', 'Jesus Aportela');     // Add a recipient 

            // Content
            $this->mail->isHTML(true);                                  // Set email format to HTML
            $this->mail->Subject = 'Cambio de Prioridad';
            $this->mail->Body    = '<h2><p>Se cambio la prioridad de la actividad .</h2> <p>
                                    <p>id : '.$order['id'].'<p></b>
                                    <p>Proyecto : '.$order['project'].'<p></b>
                                    <p>Prioridad : '.$order['priority'].'<p></b>
                                    <p>Prioridad Nueva: '.$priority.'<p></b>';
            $this->mail->AltBody = '';

            $this->mail->send();
            return true;
            //echo 'Message has been sent';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$this->mail->ErrorInfo}";
        }
    }



}
?>

