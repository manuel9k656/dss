<?php

class Sales {
    private $twig;
    private $route;   
    private $dss_users;
    private $privileges_users;
    private $flute;
    private $quotes;
    private $quotes_history;
    private $quotes_items;
    private $quotes_relation;
    private $quotes_relation_set;
    private $dos_clients;
    private $new_clients;
    private $contacts_new;
    public function __construct( $twig, $mail ) {
        $this->twig                = $twig;
        $this->route               = 'views/sales/';
        $this->dss_users           = new UsersModel();
        $this->privileges_users    = new PrivilegesUsersModel();
        $this->flute               = new FluteThicknessModel();
        $this->quotes              = new QuotesModel();
        $this->quotes_history      = new QuotesHistoryModel();
        $this->quotes_items        = new QuotesItemsModel();
        $this->quotes_relation     = new QuotesRelationModel();
        $this->quotes_relation_set = new QuotesRelationSetModel();
        // $this->dos_clients         = new ClientsModel();
        $this->new_clients         = new NewClientsModel();
        $this->contacts_new        = new ContactsModel();

    }

    public function quoter() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'quoter.html' );
        }
    }

    public function quotation() {
        header('Location: /dss/sales/quotation_filtered');
        exit();
    }

    public function quotation_filtered() {
        $from   = $_POST['from']   ?? false;
        $until  = $_POST['until']  ?? false;
        $status = $_POST['status'] ?? false;
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'quotation_filtered.html' );
        }else{

            echo $this->twig->render($this->route . 'quotation_filtered.html', compact('from', 'until', 'status'));
        }
        exit();
    }

    public function quotes_table_filtered() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {

            $data = [];
            $status = $_POST['status'];

            $where = sprintf('t1.date_created BETWEEN \'%s 00:00:00\' AND \'%s 23:59:59\'', $_POST['from'], $_POST['until']);


            if ( $quotes = $this->quotes->get_rows_filtered( $status, $where) ) {
                foreach ( $quotes as $key => $quote ) {
                    $tooling = ( isset( $quote[ 'tooling' ] ) ? 'SI' : 'NO' );
                    $part_name = '';
                    if ( $quote[ 'number_parts' ] !== null ) {
                        $parts = explode( ',', $quote[ 'number_parts' ] );
                        $type_item = explode( ',', $quote[ 'type_item' ] );
                        $class_type = array( 0=>'part', 1=>'comodity', 2=>'set', 3=>'tooling' );
                        foreach ( $parts as $key => $part ) {
                            $item  = $type_item[ $key ];
                            $class = $class_type[ $item ];
                            $part_name .= '<p class="mb-0"><span class="badge  w-100 '. $class .' ">' . $part . '</span></p>';
                        }
                    }

                    if ( in_array( 59, $_SESSION[ 'privileges_dss' ] ) ) {
                        $options = '<div class="dropdown text-right">
                                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item"  data-toggle="modal" data-id="'.$quote[ 'id' ].'" data-target="#EditQuoteModal"><i class="far fa-edit"></i> Editar</a>
                                    <a class="dropdown-item"  data-toggle="modal" data-id="'.$quote[ 'id' ].'" data-target="#StatusModal"><i class="text-success fas fa-circle-notch"></i> Estatus</a>
                                    <a class="dropdown-item hover-success" href="javascript:void(0);" onclick="mostrarOpcionesPDF('.$quote[ 'id' ].')"><i class="fas fa-print"></i> Imprimir Cotización</a>
                                    <a class="dropdown-item"  href="javascript:void(0);" onclick="delete_quote('.$quote[ 'id' ].')"><i class="text-danger far fa-trash-alt"></i> Eliminar</a>
                                    </div>
                                </div>';
                    }
                    $client = ( $quote[ 'client' ] != null ? $quote[ 'client' ] : $quote[ 'client_dos' ] );
                    $staff_user = '<a class="text-primary" data-toggle="modal" data-target="#QuoteDetailsModal" data-id="'.$quote[ 'id' ].'">'. strtoupper( $quote[ 'name' ] ) . ' </a>';
                    $data[] = array(
                        'id'                =>$quote[ 'id' ],
                        'staff_user'        =>$staff_user,
                        'customer'          =>$client,
                        'requisitioner'     =>ucfirst( $quote[ 'requisitioner' ] ),
                        'part_name'         =>$part_name,
                        'tooling'            =>$tooling,
                        'value'             =>$quote[ 'total_quote' ],
                        'status'            =>$quote[ 'status' ],
                        'status_name'       =>$quote[ 'status_name' ],
                        'date_created'      =>$quote[ 'date_created' ],
                        'date_validity'     =>$quote[ 'date_validity' ],
                        'comments'          =>$quote[ 'comment' ],
                        'internal_note'     =>$quote[ 'internal_note' ],
                        'date_authorization'=>$quote[ 'date_authorization' ],
                        'actions'           =>$options
                    );
                }
            }

            echo json_encode( array( 'data' => $data ) );
        }
    }


    public function elements_quote() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'elements_quote.html' );
        }
    }
    public function dos_clients() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'dos_clients.html' );
        }
    }
    public function new_clients() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {

            echo $this->twig->render( $this->route . 'new_clients.html' );
        }
    }

    public function add_form() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $flutes = $this->flute->get_rows();
            echo $this->twig->render( $this->route . 'add_form.html', compact( 'flutes' ) );
        }
    }

    public function add_quote() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $client = new ClientsModel;
            $clients = $client->get_rows();
            echo $this->twig->render( $this->route . 'add_quote.html', compact( 'clients' ) );
        }
    }

    public function AddItemModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'modals/AddItemModal.html' );
        }
    }

    public function QuoteDetailsModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $quote = $this->quotes->get_row( $_POST[ 'id' ] );
            $elements = $this->quotes_relation->get_elements( $_POST[ 'id' ] );
            echo $this->twig->render( $this->route . 'modals/QuoteDetailsModal.html', compact( 'quote', 'elements' ) );
        }
    }


    public function PrintPdfQuoteModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {

            $client = new ClientsModel;
            $customer =$client->get_row($_POST['client_id']);
            $contacts =$client->get_rows_by_client($_POST['client_id']);
            $quoteId=$_POST['id'];

            echo $this->twig->render( $this->route . 'modals/PrintPdfQuoteModal.html', compact( 'customer', 'contacts','quoteId' ) );
        }
    }

    public function element_set() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $elements = $this->quotes_relation_set->get_elements( $_POST[ 'id' ] );
            echo $this->twig->render( $this->route . 'modals/elemens_set.html', compact( 'elements' ) );
        }

    }

    public function ItemDetailsModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            $elements = ( $item[ 'type' ] == '2' ? $this->quotes_relation_set->get_elements( $_POST[ 'id' ] ): null );
            echo $this->twig->render( $this->route . 'modals/ItemDetailsModal.html', compact( 'item', 'elements' ) );
        }
    }

    public function ItemDetailQuote() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $price = $_POST[ 'price' ];
            $qty = $_POST[ 'qty' ];
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            $elements = ( $item[ 'type' ] == '2' ? $this->quotes_relation_set->get_elements( $_POST[ 'id' ] ): null );
            echo $this->twig->render( $this->route . 'modals/ItemDetailQuote.html', compact( 'item', 'elements', 'price', 'qty' ) );
        }
    }

    public function SetSonDetail() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            $elements = ( $item[ 'type' ] == '2' ? $this->quotes_relation_set->get_elements( $_POST[ 'id' ] ): null );
            echo $this->twig->render( $this->route . 'modals/SetSonDetail.html', compact( 'item', 'elements' ) );
        }
    }

    public function StatusModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $quote = $this->quotes->get_row( $_POST[ 'id' ] );
            echo $this->twig->render( $this->route . 'modals/StatusModal.html', compact( 'quote' ) );
        }
    }

    public function StatusItemModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            echo $this->twig->render( $this->route . 'modals/StatusItemModal.html', compact( 'item' ) );
        }
    }

    public function EditQuoteModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $quote = $this->quotes->get_row( $_POST[ 'id' ] );
            $elements = $this->quotes_relation->get_elements( $_POST[ 'id' ] );
            //$client = new ClientsModel;
            //$clients = $client->get_rows();
            echo $this->twig->render( $this->route . 'modals/EditQuoteModal.html', compact( 'quote', 'elements' ) );
        }
    }

    public function EditItemQuoteModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            $elements = ( $item[ 'type' ] == '2' ? $this->quotes_relation_set->get_elements( $_POST[ 'id' ] ): null );
            echo $this->twig->render( $this->route . 'modals/EditItemQuoteModal.html', compact( 'item', 'elements' ) );
        }
    }

    public function add_component_modal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $parts = $this->quotes_items->get_rows_form_set();
            echo $this->twig->render( $this->route . 'modals/add_component_modal.html', compact( 'parts' ) );
        }
    }

    public function new_quote() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $secuence = $this->quotes->secuense_daily();
            $secuence = $secuence[ 'secuence' ] + 1;
            $date_created = $_POST[ 'date_created' ] ?? null;
            $valides_timestamp = strtotime( $date_created . ' +30 days' );
            $date_validity = date( 'Y-m-d', $valides_timestamp );
            $this->quotes->staff_user_id = $_SESSION[ 'dss_user' ][ 0 ][ 'id' ];
            $this->quotes->client        = ( $_POST[ 'client' ] == '' ? null : $_POST[ 'client' ] );
            $this->quotes->address       = ( $_POST[ 'address' ] == '' ? null : $_POST[ 'address' ] );
            $this->quotes->city          = ( $_POST[ 'city' ] == '' ? null : $_POST[ 'city' ] );
            $this->quotes->zip_code      = ( $_POST[ 'zip_code' ] == '' ? null : $_POST[ 'zip_code' ] );
            $this->quotes->email         = ( $_POST[ 'email' ] == '' ? null : $_POST[ 'email' ] );
            $this->quotes->tel           = ( $_POST[ 'tel' ] == '' ? null : $_POST[ 'tel' ] );
            $this->quotes->contac        = ( $_POST[ 'contac' ] == '' ? null : $_POST[ 'contac' ] );
            $this->quotes->business_name = ( $_POST[ 'business_name' ] == '' ? null : $_POST[ 'business_name' ] );
            $this->quotes->client_id     = ( $_POST[ 'client_id' ] == '' ? null : $_POST[ 'client_id' ] );
            $this->quotes->requisitioner = $_POST[ 'requisitioner' ]??null;
            $this->quotes->project_name  = $_POST[ 'project_name' ]??null;
            $this->quotes->comment       = $_POST[ 'comment' ]??null;
            $this->quotes->internal_note = $_POST[ 'internal_note' ]??null;
            $this->quotes->date_created  = $_POST[ 'date_created' ]??null;
            $this->quotes->date_validity  = $date_validity??null;
            $this->quotes->secuence       = $secuence??null;
            $quote = $this->quotes->add();
            if ( isset( $_POST[ 'npi_required' ] ) ) {
                foreach ( $_POST[ 'npi_required' ] as $key => $number_part_required ) {
                    $this->quotes_relation->quote_id      = $quote;
                    $this->quotes_relation->quote_item_id = $number_part_required;
                    $this->quotes_relation->qty           = $_POST[ 'qty_per_quote' ][ $key ];
                    $this->quotes_relation->price         = $_POST[ 'price' ][ $key ];
                    $this->quotes_relation->add();
                }
            }
            $response = 0;
            echo json_encode( $response );
        }
    }

    public function quotes_table() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $data = [];
            $status = $_POST[ 'status' ];
            if ( $quotes = $this->quotes->get_rows( $status ) ) {
                foreach ( $quotes as $key => $quote ) {
                    $tooling = ( isset( $quote[ 'tooling' ] ) ? 'SI' : 'NO' );
                    $part_name = '';
                    if ( $quote[ 'number_parts' ] !== null ) {
                        $parts = explode( ',', $quote[ 'number_parts' ] );
                        $type_item = explode( ',', $quote[ 'type_item' ] );
                        $class_type = array( 0=>'part', 1=>'comodity', 2=>'set', 3=>'tooling' );
                        foreach ( $parts as $key => $part ) {
                            $item  = $type_item[ $key ];
                            $class = $class_type[ $item ];
                            $part_name .= '<p class="mb-0"><span class="badge  w-100 '. $class .' ">' . $part . '</span></p>';
                        }
                    }
                    $meses = array( 1=>'Enero', 2=>'Febrero', 3 =>'Marzo', 4=>'Abril', 5=>'Mayo', 6=>'Junio', 7=>'Julio', 8=>'Agosto', 9=>'Septiembre', 10=>'Octubre', 11=>'Noviembre', 12=>'Diciembre' );
                    $fecha = strtotime( $quote[ 'date_created' ] );
                    $dia = date( 'd', $fecha );
                    $mes = $meses[ date( 'n', $fecha ) ];
                    $ano = date( 'Y', $fecha );
                    $date = $dia.' de '.$mes.' '.$ano;
                    if ( in_array( 59, $_SESSION[ 'privileges_dss' ] ) ) {
                        $options = '<div class="dropdown text-right">
                                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item"  data-toggle="modal" data-id="'.$quote[ 'id' ].'" data-target="#EditQuoteModal"><i class="far fa-edit"></i> Editar</a>
                                    <a class="dropdown-item"  data-toggle="modal" data-id="'.$quote[ 'id' ].'" data-target="#StatusModal"><i class="text-success fas fa-circle-notch"></i> Estatus</a>
                                    <a class="dropdown-item hover-success" style="cursor:pointer" href="javascript:void(0);" onclick="mostrarOpcionesPDF('.$quote[ 'id' ].')"><i class="fas fa-print"></i> Imprimir Cotización</a>
                                    <a class="dropdown-item hover-success" style="cursor:pointer" data-toggle="modal" data-client_id="'.$quote[ 'client_id' ].'" data-id="'.$quote[ 'id' ].'" data-target="#PrintPdfQuoteModal"><i class="fas fa-print"></i> Imprimir Cotización V2</a>
                                    <a class="dropdown-item"  href="javascript:void(0);" onclick="delete_quote('.$quote[ 'id' ].')"><i class="text-danger far fa-trash-alt"></i> Eliminar</a>
                                    </div>
                                </div>';
                    }
                    $client = ( $quote[ 'client' ] != null ? $quote[ 'client' ] : $quote[ 'client_dos' ] );
                    $staff_user = '<a class="text-primary" data-toggle="modal" data-target="#QuoteDetailsModal" data-id="'.$quote[ 'id' ].'">'. strtoupper( $quote[ 'name' ] ) . ' </a>';
                    $data[] = array(
                        'id'                =>$quote[ 'id' ],
                        'staff_user'        =>$staff_user,
                        'customer'          =>$client,
                        'requisitioner'     =>ucfirst( $quote[ 'requisitioner' ] ),
                        'part_name'         =>$part_name,
                        'tooling'            =>$tooling,
                        'value'             =>$quote[ 'total_quote' ],
                        'status'            =>$quote[ 'status' ],
                        'status_name'       =>$quote[ 'status_name' ],
                        'date_created'      =>$date,
                        'date_validity'     =>$quote[ 'date_validity' ],
                        'comments'          =>$quote[ 'comment' ],
                        'internal_note'     =>$quote[ 'internal_note' ],
                        'date_authorization'=>$quote[ 'date_authorization' ],
                        'actions'           =>$options
                    );
                }
            }
            echo json_encode( array( 'data' => $data ) );
        }
    }
    public function item_quotes_table() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $items = $this->quotes_items->get_rows();
            $data = [];
            foreach ( $items as $key => $item ) {
                if ( in_array( 59, $_SESSION[ 'privileges_dss' ] ) ) {
                    $options = '<div class="dropdown text-right">
                                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"  data-toggle="modal" data-id="'.$item[ 'id' ].'" data-target="#EditItemQuoteModal"><i class="far fa-edit"></i> Editar</a>
                                <a class="dropdown-item"  data-toggle="modal" data-id="'.$item[ 'id' ].'" data-target="#StatusItemModal"><i class="text-success fas fa-circle-notch"></i> Estatus</a>
                                <a class="dropdown-item"  href="javascript:void(0);" onclick="delete_item('.$item[ 'id' ].')"><i class="text-danger far fa-trash-alt"></i> Eliminar</a>
                                </div>
                            </div>';
                }
                $number_part = '<a class="text-primary" data-toggle="modal" data-target="#ItemDetailsModal" data-id="'.$item[ 'id' ].'">'. strtoupper( $item[ 'number_part' ] ) . ' </a>';
                $data[] = array(
                    'id'          =>$item[ 'id' ],
                    'number_part' =>$number_part,
                    'client'       =>$item[ 'client' ],
                    'style'       =>$item[ 'style' ],
                    'resistance'  =>$item[ 'resistance' ],
                    'flute'       =>$item[ 'flute' ],
                    'dice'        =>$item[ 'dice' ],
                    'trap'        =>$item[ 'trap' ],
                    'price'       =>$item[ 'price' ],
                    'description' =>$item[ 'description' ],
                    'special'     =>$item[ 'special' ],
                    'comments'    =>$item[ 'comments' ],
                    'type'        =>$item[ 'type' ],
                    'type_name'    =>$item[ 'type_name' ],
                    'date_added'  =>$item[ 'date_added' ],
                    'actions'     =>$options
                );
            }
            echo json_encode( array( 'data' => $data ) );
        }
    }

    public function item_quotes_table_inactive() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $data = [];
            if ( $items = $this->quotes_items->get_rows_inactives() ) {
                # code...
                foreach ( $items as $key => $item ) {
                    if ( in_array( 59, $_SESSION[ 'privileges_dss' ] ) ) {
                        $options = '<div class="dropdown text-right">
                                    <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opciones
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <a class="dropdown-item"  href="javascript:void(0);" OnClick="EnableElement('.$item[ 'id' ].')"><i class="text-success fas fa-circle-notch"></i> Estatus</a>
                                    <a class="dropdown-item"  href="javascript:void(0);" onclick="delete_item('.$item[ 'id' ].')"><i class="text-danger far fa-trash-alt"></i> Eliminar</a>

                                    </div>
                                </div>';
                    }
                    $number_part = '<a class="text-primary" data-toggle="modal" data-target="#ItemDetailsModal" data-id="'.$item[ 'id' ].'">'. strtoupper( $item[ 'number_part' ] ) . ' </a>';
                    $data[] = array(
                        'id'          =>$item[ 'id' ],
                        'number_part' =>$number_part,
                        'style'       =>$item[ 'style' ],
                        'resistance'  =>$item[ 'resistance' ],
                        'flute'       =>$item[ 'flute' ],
                        'dice'        =>$item[ 'dice' ],
                        'trap'        =>$item[ 'trap' ],
                        'price'       =>$item[ 'price' ],
                        'description' =>$item[ 'description' ],
                        'special'     =>$item[ 'special' ],
                        'comments'    =>$item[ 'comments' ],
                        'type'        =>$item[ 'type' ],
                        'date_added'  =>$item[ 'date_added' ],
                        'actions'     =>$options
                    );
                }
            }
            echo json_encode( array( 'data' => $data ) );
        }
    }

    public function EnableElement() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $this->quotes_items->active       = '1';
            $this->quotes_items->id           = $_POST[ 'id' ];
            $this->quotes_items->update_status();
            $response = 0;
            echo json_encode( $response );
        }
    }

    public function DeleteQuote() {
        try {
            if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
                $response = 0;
                $this->quotes_relation->delete_relation_quote( $_POST[ 'id' ] );
                $this->quotes->status       = 5;
                $this->quotes->id           = $_POST[ 'id' ];
                $this->quotes->update_status();
                echo json_encode( $response );
            }
        } catch ( Exception $e ) {
            echo json_encode( 1 );
        }
    }

    public function DeleteElement() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $response = 0;
            $item     = $this->quotes_items->get_row( $_POST[ 'id' ] );
            $existquote = $this->quotes_relation ->exist_in_quote( $_POST[ 'id' ] );
            $existSet = $this->quotes_relation_set ->exist_in_set( $_POST[ 'id' ] );
            if ( $existquote != null ) {
                $response = 2;
                echo json_encode( $response );
                exit();
            }
            if ( $existSet != null ) {
                $response = 3;
                echo json_encode( $response );
                exit();
            }
            if ( $item[ 'type' ] == 2 ) {
                $this->quotes_relation_set->inactive_relation_delete_set( $_POST[ 'id' ] );
            }
            $this->quotes_items->active       = '2';
            $this->quotes_items->id           = $_POST[ 'id' ];
            $this->quotes_items->update_status();

            echo json_encode( $response );
        }
    }

    public function thickness() {
        if ( preg_match( '/GET/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'thickness.html' );
        }
    }

    public function flute_thickness() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $flutes = $this->flute->get_rows();
            $data = [];
            foreach ( $flutes as $key => $flute ) {
                $options = '<div class="dropdown text-right">
                            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Opciones
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                            <a class="dropdown-item"  href="javascript:void(0);" onclick="delete_order(\''. $flute['id'] .'\')"><i class="fas fa-trash"></i> Eliminar</a>
                            <a class="dropdown-item"  data-toggle="modal" data-id="'.$flute[ 'id' ].'" data-target="#EditFluteModal"><i class="far fa-edit"></i> Editar</a>
                            </div>
                        </div>';

                $data[] = array(
                    'id'       =>$flute[ 'id' ],
                    'flute'    =>$flute[ 'flute' ],
                    'thickness'=>$flute[ 'thickness' ],
                    'options'  =>$options
                );
            }
            echo json_encode( array( 'data' => $data ) );
        }
    }

    public function NewFluteModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            echo $this->twig->render( $this->route . 'modals/NewFluteModal.html' );
        }
    }

    public function new_flute() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $this->flute->flute     = $_POST[ 'flute' ];
            $this->flute->thickness = $_POST[ 'thickness' ];
            if ( $this->flute->add() ) {
                header( 'Location: ' . APP_NAME . CONTROLLER . 'thickness' );
                exit();
            } else {
                echo '<pre>';
                var_dump( 'no se pudo' );
                die();
            }
        }
    }

    public function delete_flute() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $id = $_POST[ 'id' ] ?? false;
            if ( $this->flute->delete( $id ) ) {
                echo 1 ;
            } else {
                echo 'no se pudo';
            }
        }
    }

    public function EditFluteModal() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $id = $_POST[ 'id' ];
            $flute = $this->flute->get_row( $id );
            echo $this->twig->render( $this->route . 'modals/EditFluteModal.html', compact( 'flute' ) );

        }
    }

    public function edit_flute() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $this->flute->flute     = $_POST[ 'flute' ];
            $this->flute->thickness = $_POST[ 'thickness' ];
            $this->flute->id        = $_POST[ 'id' ];
            if ( $this->flute->update() ) {
                header( 'Location: ' . APP_NAME . CONTROLLER . 'thickness' );
                exit();
            } else {
                echo '<pre>';
                var_dump( 'no se pudo' );
                die();
            }

        }
    }

    public function add_element() {
        $flutes = $this->flute->get_rows();
        echo $this->twig->render( $this->route . 'add_element.html', compact( 'flutes' ) );
    }

    public function add_element_exist() {
        $items = $this->quotes_items->get_rows();
        echo $this->twig->render( $this->route . 'modals/add_element_exist.html', compact( 'items' ) );
    }

    public function add_element_exist_edit() {
        $items = $this->quotes_items->get_rows();
        echo $this->twig->render( $this->route . 'modals/add_element_exist_edit.html', compact( 'items' ) );
    }

    public function submit_quote() {
        $element_new = [];
        foreach ( $_POST as $key => $value ) {
            if ( !in_array( $key, [ 'requisitioner', 'address', 'contac', 'tel', 'business_name', 'date_created', 'comment', 'quote_id' ] ) ) {
                $element_new[ $key ] = $value;
            }
        }
        $quote = $this->quotes->get_row( $_POST[ 'quote_id' ] );
        /////cotizacion madre
        unset( $_POST[ 'qty' ], $_POST[ 'price' ], $_POST[ 'active' ], $_POST[ 'id' ], $_POST[ 'price_total' ] );
        //////quotamos elementos de POST
        $this->quotes->requisitioner = $_POST[ 'requisitioner' ];
        $this->quotes->address       = $_POST[ 'address' ];
        $this->quotes->contac        = $_POST[ 'contac' ];
        $this->quotes->tel           = $_POST[ 'tel' ];
        $this->quotes->business_name = $_POST[ 'business_name' ];
        $this->quotes->project_name = $_POST[ 'project_name' ];
        $this->quotes->date_created  = $_POST[ 'date_created' ];
        $this->quotes->comment       = $_POST[ 'comment' ];
        $this->quotes->internal_note = $_POST[ 'internal_note' ] ?? null;
        $this->quotes->id            = $_POST[ 'quote_id' ];
        $this->quotes->update();
        foreach ( $_POST as $key => $name ) {
            ////se recoorre elementos de la cotizacion donde key es el nombre del campo
            if ( $key != 'quote_id' ) {
                $part_compare =  $quote[ $key ];
                if ( $name != $part_compare ) {
                    ///se realiza la compraracion y si es direrente se guarda en el historial
                    $this->quotes_history->quote_id     = $quote[ 'id' ];
                    $this->quotes_history->field        = $key;
                    $this->quotes_history->old          = $part_compare;
                    $this->quotes_history->new          = $name;
                    $this->quotes_history->staff_user_id = $_SESSION[ 'dss_user' ][ 0 ][ 'id' ];
                    $this->quotes_history->add();
                }
            }
        }
        self::element_edit( $element_new );
        $response = 0;
        echo json_encode( $response );
    }

    public function add_item_quote() {
        $this->quotes_items->number_part = $_POST[ 'number_part' ] ??null;
        $this->quotes_items->style       = $_POST[ 'style' ]       ??null;
        $this->quotes_items->resistance  = $_POST[ 'resistance' ]  ??null;
        $this->quotes_items->flute       = $_POST[ 'flute' ]       ??null;
        $this->quotes_items->dice        = $_POST[ 'dice' ]        ??null;
        $this->quotes_items->trap        = $_POST[ 'trap' ]        ??null;
        $this->quotes_items->price       = $_POST[ 'price' ]       ??null;
        $this->quotes_items->comments    = $_POST[ 'comments' ]    ??null;
        $this->quotes_items->description = $_POST[ 'description' ] ??null;
        $this->quotes_items->special     = $_POST[ 'special' ]     ??null;
        $this->quotes_items->type        = $_POST[ 'type' ]        ??null;
        $this->quotes_items->client        = $_POST[ 'client' ]    ??null;
        if ( $new_item = $this->quotes_items->add() ) {
            if ( $_POST[ 'type' ] == 2 ) {
                if ( isset( $_POST[ 'npi_required' ] ) ) {
                    foreach ( $_POST[ 'npi_required' ] as $key => $number_part_required ) {
                        $this->quotes_relation_set->quote_item_father = $new_item;
                        $this->quotes_relation_set->quote_item_son = $number_part_required;
                        $this->quotes_relation_set->qty = $_POST[ 'qty_per_set' ][ $key ];
                        $this->quotes_relation_set->add();
                    }
                }
            }
            $response = 0;
            echo json_encode( $response );
        } else {
            $response = 1;
            echo json_encode( $response );
        }
    }

    public function edit_item_quote() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $element = $this->quotes_items->get_row_compare( $_POST[ 'id' ] );
            $this->quotes_items->number_part = $_POST[ 'number_part' ] ??null;
            $this->quotes_items->style       = $_POST[ 'style' ]       ??null;
            $this->quotes_items->resistance  = $_POST[ 'resistance' ]  ??null;
            $this->quotes_items->flute       = $_POST[ 'flute' ]       ??null;
            $this->quotes_items->dice        = $_POST[ 'dice' ]        ??null;
            $this->quotes_items->trap        = $_POST[ 'trap' ]        ??null;
            $this->quotes_items->price       = $_POST[ 'price' ]       ??null;
            $this->quotes_items->comments    = $_POST[ 'comments' ]    ??null;
            $this->quotes_items->description = $_POST[ 'description' ] ??null;
            $this->quotes_items->special     = $_POST[ 'special' ]     ??null;
            $this->quotes_items->type        = $_POST[ 'type' ]        ??null;
            $this->quotes_items->client      = $_POST[ 'client' ]      ??null;
            $this->quotes_items->id          = $_POST[ 'id' ];
            if ( $this->quotes_items->update() ) {
                $this->history_add( $element );
                if ( $_POST[ 'type' ] == 2 ) {
                    self::edit_item_set_quote();
                }
                $response = 0;
                echo json_encode( $response );
            } else {
                $response = 1;
                echo json_encode( $response );
            }
        }
    }

    function edit_item_set_quote() {
        foreach ( $_POST[ 'npi_required' ] as $key => $npi_required ) {
            if ( $_POST[ 'active' ][ $key ] == '0' ) {
                ///////elementos eliminados
                $this->quotes_relation_set->inactive_relation( $_POST[ 'element_relation_id' ][ $key ] );
            }
            if ( $_POST[ 'active' ][ $key ] != '0' and $_POST[ 'active' ][ $key ] != '1' ) {
                ///////elemantos modificados
                $this->quotes_relation_set->update_qty( $_POST[ 'element_relation_id' ][ $key ], $_POST[ 'qty_per_set' ][ $key ] );
            }
            if ( $_POST[ 'active' ][ $key ] == '1' ) {
                ///////elementos nuevos
                $this->quotes_relation_set->quote_item_father = $_POST[ 'id' ];
                $this->quotes_relation_set->quote_item_son = $npi_required;
                $this->quotes_relation_set->qty = $_POST[ 'qty_per_set' ][ $key ];
                $this->quotes_relation_set->add();
            }
        }
        return true;
    }

    function history_add( $element ) {
        $excludedKeys = [ 'npi_required', 'qty_per_set', 'active', 'element_id', 'element_relation_id' ];
        foreach ( $_POST as $key => $name ) {
            if ( in_array( $key, $excludedKeys ) ) {
                continue;
                // Saltar la iteración si la clave está excluida
            }
            $element_compare = $element[ $key ];
            if ( $name != $element_compare ) {
                $this->quotes_history->quote_item_id    = $_POST[ 'id' ];
                $this->quotes_history->field            = $key;
                $this->quotes_history->old              = $element_compare;
                $this->quotes_history->new              = $name;
                $this->quotes_history->staff_user_id    = $_SESSION[ 'dss_user' ][ 0 ][ 'id' ];
                $this->quotes_history->add_element();
            }
        }

    }

    public function add_form_part() {
        $modals = [
            '0' => 'Item_form_part.html',
            '1' => 'item_form_comodity.html',
            '2' => 'item_form_set.html',
            '3' => 'item_form_tooling.html',
        ];
        echo $this->twig->render( $this->route . 'modals/' . $modals[ $_POST[ 'selectedValue' ] ] );
    }

    public function element_edit( $element_new ) {
        try {
            foreach ( $element_new[ 'qty' ] as $key => $qty ) {
                if ( $element_new[ 'active' ][ $key ] == 'n/a' ) {
                    $this->quotes_relation->quote_id      = $_POST[ 'quote_id' ]??null;
                    $this->quotes_relation->quote_item_id = $element_new[ 'id' ][ $key ]??null;
                    $this->quotes_relation->qty           = $element_new[ 'qty' ][ $key ]??null;
                    $this->quotes_relation->price         = $element_new[ 'price' ][ $key ]??null;
                    $this->quotes_relation->add();
                } else {
                    $element = $this->quotes_relation->get_row( $element_new[ 'id' ][ $key ] );
                    $this->quotes_relation->qty         = $qty??null;
                    $this->quotes_relation->price       = $element_new[ 'price' ][ $key ]??null;
                    $this->quotes_relation->status      = $element_new[ 'active' ][ $key ]??null;
                    $this->quotes_relation->id          = $element_new[ 'id' ][ $key ]??null;
                    $this->quotes_relation->update();
                    // foreach ( $new as $key => $name ) {
                    //     $element_compare = $element[ $key ];
                    //     if ( $name != $element_compare ) {
                    //         $this->quotes_history->quote_item_id = $new[ 'id' ];
                    //         $this->quotes_history->field            = $key;
                    //         $this->quotes_history->old              = $element_compare;
                    //         $this->quotes_history->new              = $name;
                    //         $this->quotes_history->staff_user_id    = $_SESSION[ 'dss_user' ][ 0 ][ 'id' ];
                    //         $this->quotes_history->add_element();
                    //     }
                    // }
                }
            }
            return true;
        } catch ( Exception $e ) {
            echo( 'error en element' );
        }
    }

    public function status_item_edit() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $this->quotes_items->active       = $_POST[ 'active' ];
            $this->quotes_items->id           = $_POST[ 'id' ];
            $this->quotes_items->update_status();
            $response = 0;
            echo json_encode( $response );
        }
    }

    public function status_edit() {
        if ( preg_match( '/POST/i', $_SERVER[ 'REQUEST_METHOD' ] ) ) {
            $this->quotes->status       = $_POST[ 'status' ];
            $this->quotes->id           = $_POST[ 'id' ];
            $this->quotes->update_status();
            $response = 0;
            echo json_encode( $response );
        }
    }

    public function has_privileges_php( $permission_id ) {
        $this->privileges_users->permission_id = $permission_id;
        $this->privileges_users->staff_user_id = $_SESSION[ 'dss_user' ][ 0 ][ 'id' ];
        if ( $this->privileges_users->check_privileges() ) {
            return true;
        } else {
            return false;
        }
    }

    public function name_number_part() {
        $name_number_part = '%' . $_POST[ 'name_number_part' ] . '%';
        $nameExist = $this->quotes_items->name_number_part( $name_number_part );

        echo json_encode( $nameExist );
        exit();
    }

    public function editCustomerModal() {
        $customer = $this->new_clients->get_row($_POST['client_id']);
        $contacts = $this->contacts_new->get_rows_by_client($_POST['client_id']);
        echo $this->twig->render($this->route . 'modals/EditCustomerForm.html', compact('customer','contacts'));
    }
    public function contact_template() {
        $contactFieldId = $_POST['contactFieldId'] ;
        echo $this->twig->render($this->route . 'partial/contact_template.html', compact('contactFieldId'));
    }
    public function addCustomerModal() {
        echo $this->twig->render($this->route . 'modals/addCustomerModal.html');
    }


    public function ShowCustomerModal() {

        $customer = $this->new_clients->get_row($_POST['customer_id']);
        $contacts = $this->contacts_new->get_rows_by_client($_POST['customer_id']);

        echo $this->twig->render($this->route . 'modals/ShowCustomerModal.html', compact('customer','contacts'));
    }
    public function addCustomer() {
        $this->new_clients->name               = $_POST['name'];
        $this->new_clients->razon_social       = $_POST['razon_social'];
        $this->new_clients->telephone          = $_POST['telephone'];
        $this->new_clients->address            = $_POST['address'];
        $this->new_clients->address2            = $_POST['address2'];
        $this->new_clients->city               = $_POST['city'];
        $this->new_clients->state              = $_POST['state'];
        $this->new_clients->zip_code           = $_POST['zip_code'];
        $this->new_clients->email              = $_POST['email'];
        if ($this->new_clients->add()) {
            header('Location: '. APP_NAME . CONTROLLER .'new_clients');
            exit();
        } else {
            die('No fue posible crear un nuevo cliente');
        }
    }

    public function updateCustomer() {

        $this->new_clients->name               = $_POST['name'];
        $this->new_clients->razon_social       = $_POST['razon_social'];
        $this->new_clients->telephone          = $_POST['telephone'];
        $this->new_clients->address            = $_POST['address'];
        $this->new_clients->address2           = $_POST['address2'];
        $this->new_clients->city               = $_POST['city'];
        $this->new_clients->state              = $_POST['state'];
        $this->new_clients->zip_code           = $_POST['zip_code'];
        $this->new_clients->email              = $_POST['email'];
        $this->new_clients->client_id          = $_POST['client_id'];
        if ($this->new_clients->update()) {
            if (isset($_POST['contacts']) && $_POST['contacts'] != '[]') {
                $contacts = json_decode($_POST['contacts'], true);
                foreach ($contacts as $contact) {

                    $contactData = [
                        'contact_id' => $contact['contact_id'] ?? 0, // Default to 0 if not set
                        'first_name' => $contact['first_name'],
                        'last_name'  => $contact['last_name'],
                        'email'      => $contact['email'],
                        'phone'      => $contact['phone'],
                        'position'   => $contact['position'],
                        'notes'      => $contact['notes'],
                        'dss_client_id'  => $_POST['client_id']
                    ];

                    if ($contactData['contact_id'] == 0) {

                        $this->contacts_new->addContact($contactData); 
                    } else {

                        $update = $this->contacts_new->updatecontact($contactData); 
                        if ($update === false) {
                            // Handle the error accordingly
                            $response = ['status' => 'error', 'message' => 'Error updating contact'];
                            echo json_encode($response);
                            return;
                        }
                    }
                }
            }else{

                $response =3;
                echo json_encode($response);
                return;
            }
            $response=0;
            echo json_encode($response);
        } else {
            $response=1;
            echo json_encode($response);
        }
    }



    public function delete_contact(){
        $contact_id = $_POST['contact_id'];

        if($this->contacts_new->deleteContact($contact_id)){
            $response=1;
            echo json_encode($response);
        }else{
            $response=0;
            echo json_encode($response);
        }
    }




    public function new_clients_table(){
        if (preg_match('/POST/i',$_SERVER['REQUEST_METHOD'])){
            $data = [];
            if ($clients = $this->new_clients->get_rows()){
                foreach($clients as $key => $client){
                        $action='
                        <div class="dropdown">
                            <button class="btn bg-gradient-info btn-sm text-white dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Opciones
                            </button>
                            <div class="dropdown-menu border-dark dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                             <a class="dropdown-item hover-success" href="javascript:void(0);"
                                                    data-toggle="modal" data-target="#editCustomerModal" data-id="'.$client[ 'client_id' ].'" data-name="'.$client[ 'name' ].'">
                                                    <i class="text-center fas fa-user-edit" style="min-width: 20px"></i>
                                                    Editar cliente
                                                </a>
                            </div>
                        </div>';
                        $name_client = $client['name'] . '  <span class="text-success" style="cursor: pointer;" href="javascript:void(0);" data-toggle="modal" data-target="#ShowCustomerModal" data-id=" '.$client[ 'client_id' ].' " data-name="'.$client[ 'name' ].'">
                                             <i class="text-center far fa-eye" style="min-width: 30px"></i>
                                        </span>';
                        $data[] = array(
                            'id'           => $client['client_id'],
                            'name'         =>$name_client,
                            'phone'        => $client['phone'],
                            'address'      => $client['address'],
                            'address2'      => $client['address2'],
                            'city'         => $client['city'],
                            'state'        => $client['state'],
                            'zip_code'     => $client['zip_code'],
                            'contact'      => $client['contact'],
                            'email'        => $client['email'],
                            'actions'      => $action
                        );
                }
            }
            echo json_encode(array("data" => $data));
        }
    }


}
?>