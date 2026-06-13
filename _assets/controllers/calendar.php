<?php
class Calendar{
    public function __construct($twig,$mail) {
        $this->twig         = $twig;
        $this->mail         = $mail;
        $this->route        = 'views/calendar/';
        $this->dss_users    = new UsersModel();
        $this->calendar     = new CalendarModel();
    }




    

    public function meeting_room(){
        echo $this->twig->render($this->route . 'meeting_room.html');
    }

    public function training_room(){
        echo $this->twig->render($this->route . 'training_room.html');
    }


    public function new_event(){
        echo '<pre>';
        var_dump($_POST);
        die();
    }


    public function get_events(){
        if (preg_match('/POST/i', $_SERVER['REQUEST_METHOD'])) {
            $data=[];
            if ($events=$this->calendar->get_rows()) {
                foreach ($events as $key => $event) {
                    $data[] = array(
                        "id"          =>$event['id'],
                        "title"       =>$event['comments'],
                        "start"       =>$event['start'],
                        "end"         =>$event['end'],
                        "borderColor" =>($event['start'] < date('Y-m-d') ? "rgb(220,20,60)" : "rgb(30,144,255)" ) ,
                    );
                }
            }

            echo json_encode($data) ;

        }
    }



    public function led(){
        $id = $_POST['p'] ?? false;
        echo '<pre>';
        var_dump($id);
        die();
    }

    // public function coneccion(){
    //     deviceSet("/dev/ttyACM0");
    //     echo '<pre>';
    //     var_dump('');
    //     die();

    //     // Set baud rate
    //     $serial->confBaudRate(9600);
    //     $serial->confParity("none");
    //     $serial->confCharacterLength(8);
    //     $serial->confStopBits(1);
    //     $serial->confFlowControl("none");

    //     // Open the device
    //     $serial->deviceOpen();

    //     // Write to the device
    //     $serial->sendMessage("1");

    //     // Close the port
    //     $serial->deviceClose();
    // }








}


?>