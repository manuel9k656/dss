<?php
class Administration{
  private $twig;
  private $route;
  private $dss_users;
  private $departments;
  private $privileges;
  private $privileges_users;
    public function __construct($twig,$mail) {
        $this->twig             = $twig;
        $this->route            = 'views/administration/';
        $this->dss_users        = new UsersModel();
        $this->departments      = new DepartmentsModel();
        $this->privileges       = new PrivilegesModel();
        $this->privileges_users = new PrivilegesUsersModel();
       // $this->traffic           = new SystemTrafficModel(); para medir trafico de pagina, del dls
    }

  public function actives(){
    if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
      echo $this->twig->render($this->route . 'actives.html');
    }else{
      $this->dss_users->name          = $_POST['name'];
      $this->dss_users->last_name     = $_POST['last_name'];
      $this->dss_users->last_name2    = $_POST['last_name2'];
      $this->dss_users->email         = $_POST['email'];
      $this->dss_users->department_id = $_POST['department_id'];
      $this->dss_users->clock         = $_POST['clock'];
      $this->dss_users->active        = $_POST['active'];
      $this->dss_users->id            = $_POST['user_id'];
      if ($this->dss_users->edit()) {
        echo $this->twig->render($this->route . 'actives.html');
      } else {
        echo '<pre>';
        var_dump('No fue posible editar información');
        die();
      }
    }
  }

  public function active_users_table(){
    $dss_user = $this->dss_users->get_rows();
    $data = [];
    foreach($dss_user as $key => $user ){
      $options = '<div class="dropdown">
      <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        Opciones
      </button>
      <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
        <a class="dropdown-item" data-toggle="modal" data-target="#editUserModal" data-id="' . $user['id'] . '"><i class="fas fa-pencil-alt"></i> Editar usuario</a>
        <a class="dropdown-item" href="'.APP_NAME.CONTROLLER.'edit_privileges/'.$user['id'].'" ><i class="fas fa-unlock"></i> Editar permisos</a>
        <a class="dropdown-item" data-toggle="modal" data-target="#restore_passwordModal" data-id="' . $user['id'] . '"><i class="fas fa-key"></i> Restablecer contraseña</a>
      </div>
      </div>';
      $data[] = array(
        "id"            => $user['id'],
        "name"          => $user['name'],
        "last_name"     => $user['last_name'],
        "last_name2"    => $user['last_name2'],
        "email"         => $user['email'],
        "department_id" => $user['department_name'],
        "clock"         => $user['clock'],
        "date_added"    => $user['date_added'],
        "options"       => $options
      );
    }
    echo json_encode(array("data" => $data));
  }
  public function addNewUserModal() {
    $departments=$this->departments->get_rows();
    echo $this->twig->render($this->route . 'modals/addNewUserModal.html' ,compact('departments'));
  }

  public function add_user(){
    if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
      if ($_POST['password']==$_POST['password2']){
        $this->dss_users->name          = $_POST['name'];
        $this->dss_users->last_name     = $_POST['last_name'];
        $this->dss_users->last_name2    = $_POST['last_name2'];
        $this->dss_users->email         = $_POST['email'];
        $this->dss_users->password      = md5($_POST['password']);
        $this->dss_users->department_id = $_POST['department_id'];
        $this->dss_users->clock         = $_POST['clock'];
        if ($this->dss_users->add()) {
          header('Location: ' . APP_NAME . CONTROLLER . 'actives');
        }
      }
      else{
        echo '<pre>';
        var_dump("Password no concuerda");
        die();
      }
    }
  }

  public function edit_user(){
    if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
      $user = $this->dss_users->get_row($_POST['id']);
      $departments = $this->departments->get_rows();
      echo $this->twig->render($this->route . 'modals/edit_user.html',compact('user','departments'));
    }
  }



  public function privileges(){
    if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
      $departments = $this->departments->get_rows();
      echo $this->twig->render($this->route . 'privileges.html', compact('departments'));
    }else{ // Para editar privilegio
      $this->privileges->description = trim(strtolower($_POST['description']));
      $this->privileges->department_id = $_POST['department_id'];
      $this->privileges->status = $_POST['status'];
      $this->privileges->id = $_POST['permission_id'];
      if ($this->privileges->update()) {
          header('Location: '. APP_NAME . CONTROLLER .'privileges/edit');
          die();
      } else {
          die('Error al editar permiso');
      }
    }
  }

  public function privileges_table(){
    if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
      $privileges=$this->privileges->get_rows();
      $data=[];
      foreach ($privileges as $key =>$privilege){
        $options = '
        <div class="btn-group">
          <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Opciones</button>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="javascript:void(0);" data-toggle="modal" data-target="#editPrivilegeModal" data-id="'. $privilege['id'] .'"><i class="fas fa-pencil-alt"></i> Editar permiso</a>
          </div>
        </div>
        ';
        $data[]=array(
          "id"              => $privilege['id'],
          "description"     => ucwords($privilege['description']),
          "department_name" => $privilege['department_name'],
          "status"          => $privilege['status'],
          "date_added"      => $privilege['date_added'],
          "options"         => $options
        );
      }
      echo json_encode(array("data" => $data));
    }
  }


  public function edit_privileges($user_id=false){
    if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])){
      $dss_user=$this->dss_users->get_row($user_id);
      $dss_use =ucfirst($dss_user['name']." ". $dss_user['last_name']);
      $privileges=$this->privileges->getPermissionsUsers($user_id);
      echo $this->twig->render($this->route . 'edit_privileges.html', compact('privileges','user_id','dss_use'));
    }else{
      if ($this->insertPermissions($_POST['userEditId'])) {
        header('Location: '. APP_NAME . CONTROLLER .'edit_privileges/' . $_POST['userEditId']);
        die();
      } else {
          throw new Exception("Error Processing Error 7748596", 1);
      }
    }
  }

  public function insertPermissions($userEditId) {
    $this->privileges_users->staff_user_id = $userEditId;
    if ($_POST['permissions']) {
        if ($this->privileges_users->delete_user_permissions()) {
            foreach ($_POST['permissions'] as $key => $rs) {
                $this->privileges_users->permission_id = $rs;
                $this->privileges_users->add();
            }
            return true;
        } else {
            die('No eliminó el permiso.');
        }
    } else {
        echo '<pre>';
        var_dump('Seleccione al menos 1 permiso');
        die();
    }
  }

  public function new_permission() {
    if (preg_match('/GET/i',$_SERVER['REQUEST_METHOD'])) {
        $departments = $this->departments->get_rows();
        echo $this->twig->render($this->route . 'new_permission.html',compact('departments'));
    } else {
        if ($this->insertPermission()) {
            header('Location: '. APP_NAME . CONTROLLER .'privileges/create');
            die();
        } else {
            die('No guardo información');
        }
    }
  }

  public function insertPermission() {
    $this->privileges->description   = trim(strtolower($_POST['description']));
    $this->privileges->department_id = $_POST['department_id'];
    $this->privileges->status        = $_POST['status'];
    if ($this->privileges->add()) {
        return true;
    } else {
        return false;
    }
  }

  public function editPrivilegeModal(){
    $permission = $this->privileges->get_row($_POST['id']);
    $departments = $this->departments->get_rows();
    echo $this->twig->render($this->route . 'modals/editPrivilegeModal.html' ,compact('permission','departments'));
  }

  public function restore_passwordModal(){
   $id=$_POST['id'];
    echo $this->twig->render($this->route . 'modals/restore_passwordModal.html', compact('id'));
  }

  public function editPassword() {
    if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])) {
        if ($_POST['new_pass'] == $_POST['confirm_new_pass']) {
          $this->dss_users->password = md5($_POST['new_pass']);
          $this->dss_users->id       =$_POST['editId'];
            if ($this->dss_users->update_password()) {
              echo $this->twig->render($this->route . 'actives.html');
            } else {
                die('Error al actualizar');
            }
        } else {
            die('Las contraseñas no coinciden.');
        }
    } else {
        die();
    }
  }

}


?>