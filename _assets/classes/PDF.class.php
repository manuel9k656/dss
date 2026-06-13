<?php
session_start();

// Esta función sirve para hacer un REQUIRE a todos los archivos que se encuentren en la carpeta _assets/classes y no tener que cargarlos uno por uno
spl_autoload_register(function($class) {
    // Si un modelo es instanciado y el archivo existe
    if (file_exists('../models/'.$class.'.php')) {
        require('../models/'.$class.'.php');
    }
});



use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\ErrorCorrectionLevel\ErrorCorrectionLevelHigh;
use Endroid\QrCode\Label\Alignment\LabelAlignmentCenter;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\RoundBlockSizeMode\RoundBlockSizeModeMargin;
use Endroid\QrCode\Writer\PngWriter;


require('FPDF.class.php');
require('header.class.php');
/////agregado el rotate ya

class PDF extends FPDF{
    private $totalPages; // Variable para almacenar el total de páginas
    public $cost_total; // Variable para almacenar el total de páginas
    
    // Función para establecer el total de páginas
    public function setTotalPages($totalPages) {
        $this->totalPages = $totalPages;
    }
    public function setcost_total($cost_total) {
        $this->cost_total = $cost_total;
    }
    // Page header
    function Header(){
        if($_GET['type']=='print_quote'){
            $quotes= new QuotesModel();
            $quote =$quotes->get_row($_GET['id']);
            $pdf = new PDF();
            $number_quote = str_pad($quote['id'], 3, "0", STR_PAD_LEFT);
            $meses = array(1=>'Enero',2=>'Febrero',3 =>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre');
            $fecha = strtotime($quote['date_created']);
            $dia = date('d', $fecha);
            $mes_n = date('n', $fecha);
            $mes_n = str_pad($mes_n, 2, "0", STR_PAD_LEFT);
            $mes = $meses[date('n', $fecha)];
            $ano_n = date('y', $fecha);
            $ano = date('Y', $fecha);
            $date = $dia." de ".$mes." ".$ano;
            $secuence = str_pad($quote['secuence'], 2, "0", STR_PAD_LEFT);
            $client = null;
            if ($quote['client_id'] != null) {
                $clients  = new ClientsModel;
                $client= $clients->get_row($quote['client_id']);
                $client_name = $client['customer'];
                $client_address = $client['address'];
                $client_city = $client['city'];
                $client_zip_code = $client['zip_code'];
                $client_contact = $client['contact']??null;
                $client_email = $client['email'];
                $client_telephone = $client['telephone'];
            }else{
                $client_name = $quote['client'];
                $client_address = $quote['address'];
                $client_city = $quote['city'];
                $client_zip_code = $quote['zip_code'];
                $client_contact = $quote['contac'];
                $client_email = $quote['email'];
                $client_telephone = $quote['tel'];
            }
            $client_type = $_GET['client_type'];

            $this->SetFont('times','',11);
            switch ($client_type) {
                case 'Diproin':
                    $this->Image('../images/logo_diproin.JPG',12,11, 45, 25, 'JPG', '');
                    break;
                case 'Daylight':
                    $this->Image('../images/logovent.png',10,7, 45, 33, 'png', '');
                    break;
                case 'daylightInc':
                    $this->Image('../images/daylightInc_logo.png',12,11, 55, 25, 'png', '');
                    break;
                default:
                    # code...
                    break;
            }
            switch ($client_type) {
                case 'Diproin':
                    $this->Image('../images/logo_diproin.JPG',12,11, 45, 25, 'JPG', '');
                    $this->Text (70, 15, "Alfonso Villegas Belmar");
                    $this->Text (70, 20, "C. Ohm 8550, Parque Ind. Antonio J. Bermu");
                    $this->Text (70, 25,utf8_decode("Cd. Juárez, Chih, México C.P. 32470") );
                    $this->Text (70, 30, "Tel. +52 (656)208-7991, +52 (656)208-7373");
                    $this->Text (70, 35, "Fax 208-7992");
                    $this->Text (70, 40, "R.F.C. DCM-120216-5M8");
                    break;
                case 'Daylight':
                    $this->Image('../images/logovent.png',10,7, 45, 33, 'png', '');
                    $this->Text (70, 15, "Daylight Corrugated S. de R.L. de C.V");
                    $this->Text (70, 20, "C. Ohm 8550, Parque Ind. Antonio J. Bermu");
                    $this->Text (70, 25,utf8_decode("Cd. Juárez, Chih, México C.P. 32470") );
                    $this->Text (70, 30, "Tel. +52 (656)208-7991, +52 (656)208-7373");
                    $this->Text (70, 35, "Fax 208-7992");
                    $this->Text (70, 40, "R.F.C. DCM-120216-5M8");
                    break;
                case 'daylightInc':
                    $this->Image('../images/daylightInc_logo.png',12,11, 55, 25, 'png', '');
                    $this->SetFont('times','',12);
                    $this->Text (80, 20, "Daylight Corrugated Inc");
                    $this->Text (80, 25, "300 Revere St.");
                    $this->Text (80, 30,utf8_decode("El Paso TX. 49905") );
                    $this->Text (80, 35, "USA");
                    break;
                default:
                    # code...
                    break;
            }
           
            $this->SetFont('times','',8);

            $this->SetFont( 'Times', 'B', 14 );
            $this->Text (171, 10, " QUOTE");
            $this->Ln(2);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 135, 5, '', 0, 0, 'C' );
            $this->Cell( 25, 5, 'Date:', 0, 0, 'L' );
            $this->Cell( 25, 5, ''.$date, 0, 1, 'R' );
            $this->Cell( 135, 5, '', 0, 0, 'C' );
            $this->Cell( 25, 5, 'Quote #:', 0, 0, 'L' );
            $this->Cell( 25, 5, 'DL-'.$dia.$mes_n.'-'.$ano_n.'-'.$secuence.$quote['name'][0], 0, 1, 'R' );
            $this->Cell( 135, 5, '', 0, 0, 'C' );
            $this->Cell( 25, 5, 'Customer ID :', 0, 0, 'L' );
            $this->Cell( 25, 5, '', 0, 1, 'R' );
            $this->Ln(16);
            switch ($client_type) {
                case 'Diproin':
                    $this->SetFillColor( 0, 88, 159 );
                    $this->SetDrawColor( 0, 88, 159 );
                    break;
                case 'Daylight':
                    $this->SetFillColor( 110, 169, 45 );
                    $this->SetDrawColor( 110, 169, 45 );
                    break;
                case 'daylightInc':
                    $this->SetFillColor( 110, 169, 45 );
                    $this->SetDrawColor( 110, 169, 45 );
                    break;
                default:
                    # code...
                    break;
            }
            $this->SetTextColor( 255, 255, 255 );
            $this->SetFont( 'Arial', 'B', 10 );
            $this->Cell( 122, 5, 'Customer', 1,0, 'L', True);
            $this->Cell( 70, 5, 'Project Name:  '.$quote['project_name'], 1, 1, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->SetFillColor( 255, 255, 255 );
            $this->SetTextColor( 0, 0, 0 );
            $this->SetDrawColor( 0, 0, 0 );
            $this->Cell( 122, 6,ucwords($client_name), 0,0, 'L', True);
            $this->Cell( 40, 6,'Pagina '.$this->PageNo().'/{nb}', 0,1, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 15, 6,"Address: ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 107, 6,ucwords($client_address), 0,0, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 20, 6,"Salesman: ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 50, 6,ucwords(utf8_decode($quote['name'])), 0,1, 'L', True);
            // $this->Cell( 50, 6,ucwords($quote['name']), 0,1, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 15, 6,"City: ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 30, 6,ucwords($client_city), 0,0, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 15, 6,"C.P. ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 30, 6,ucwords($client_zip_code), 0,0, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 32, 6,ucwords(""), 0,0, 'L', True);
            $this->Cell( 30, 6,ucwords("Comments:"), 0,1, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 15, 6,"Contact:  ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 40, 6,ucwords($client_contact), 0,0, 'L', True);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 26, 6,"Phone Number:  ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 45, 6,ucwords($client_telephone), 0,0, 'L', True);
            //$this->Cell( 60, 6,"", "B",1, 'L', True);
            $x = $this->GetX();
            $y = $this->getY();
            $this->MultiCell(60,6,$quote['comment'], 0,"L");
            $this->SetX($x);
            $this->SetY($y+6);
            //$this->Ln(.3);
            $this->SetFont( 'Times', 'B', 10 );
            $this->Cell( 15, 6,"Email:  ", 0,0, 'L', True);
            $this->SetFont( 'Times', '', 10 );
            $this->Cell( 50, 6,ucwords($client_email), 0,1, 'L', True);
            $this->Ln(6);


            $this->SetFont( 'Arial', 'B', 10 );
            switch ($client_type) {
                case 'Diproin':
                    $this->SetFillColor( 0, 88, 159 );
                    $this->SetDrawColor( 0, 88, 159 );
                    break;
                case 'Daylight':
                    $this->SetFillColor( 110, 169, 45 );
                    $this->SetDrawColor( 110, 169, 45 );
                    break;
                case 'daylightInc':
                    $this->SetFillColor( 110, 169, 45 );
                    $this->SetDrawColor( 110, 169, 45 );
                    break;
                default:
                    # code...
                    break;
            }
            $this->SetTextColor( 255, 255, 255 );
            $this->Cell( 35, 5, 'Customer P/N', 1,0, 'C', True);
            $this->Cell( 100, 5, 'Item Description', 1,0, 'C', True);
            $this->Cell( 31, 5, 'Monthly Quantity', 1,0, 'C', True);
            $this->Cell( 26, 5, 'Unit Price' , 1, 1, 'C', True);

            $this->SetFont( 'Times', '', 9 );
            $this->SetFillColor( 255, 255, 255 );
            $this->SetTextColor( 0, 0, 0 );
            $this->SetDrawColor( 0, 0, 0 );
            $this->Cell(45, 5," ", "LR", 0, 'L');
            $this->Cell(90, 5," ", "LR", 0, 'L');
            $this->Cell(31, 5," ", "LR", 0, 'L');
            $this->Cell(26, 5," ", "LR", 1, 'L');
        }
    }

    // Page footer
    function Footer(){
        if($_GET['type']=='print_quote'){

            $quotes= new QuotesModel();
            $quote =$quotes->get_row($_GET['id']);
            $client = null;
            if ($quote['client_id'] != null) {
                $clients  = new ClientsModel;
                $client= $clients->get_row($quote['client_id']);
                $client_name = $client['customer'];
                $client_address = $client['address'];
                $client_city = $client['city'];
                $client_zip_code = $client['zip_code'];
                $client_contac = $client['contac']??null;
                $client_email = $client['email'];
                $client_telephone = $client['telephone'];
            }else{
                $client_name = $quote['client'];
                $client_address = $quote['address'];
                $client_city = $quote['city'];
                $client_zip_code = $quote['zip_code'];
                $client_contac = $quote['contac'];
                $client_email = $quote['email'];
                $client_telephone = $quote['tel'];
            }
            $client_type = $_GET['client_type'];
            $this->SetY(200);
            // Arial italic 8
            $this->SetFont('Arial','I',8);
            // Page number
            $currentPage = $this->PageNo();

         // Verificar si es la última página
            if ($currentPage == $this->totalPages) {
                // Mostrar contenido específico del pie de página para la última página

                $this->SetFont( 'Times', 'B', 10 );
                switch ($client_type) {
                    case 'Diproin':
                        $this->SetFillColor( 0, 88, 159 );
                        $this->SetDrawColor( 0, 88, 159 );
                        break;
                    case 'Daylight':
                        $this->SetFillColor( 110, 169, 45 );
                        $this->SetDrawColor( 110, 169, 45 );
                        break;
                    case 'daylightInc':
                        $this->SetFillColor( 110, 169, 45 );
                        $this->SetDrawColor( 110, 169, 45 );
                        break;
                    default:
                        # code...
                        break;
                }
                $this->SetTextColor( 255, 255, 255 );
                $this->Cell( 192, 5, 'Terms and Conditions', 1, 1, 'L', True);
                $this->SetFont( 'Times', 'B',9 );
                $this->SetFillColor( 255, 255, 255 );
                $this->SetTextColor( 0, 0, 0 );
                $this->SetDrawColor( 0, 0, 0 );
                $this->Cell( 192, 5, '1.- Payment Terms 30 Days', 0, 1, 'L', True);
                $this->Cell( 192, 5, '2.- Please confirm of acceptance of this quote', 0, 1, 'L', True);
                $this->Cell( 192, 5, '3.- Delivery time are 10 workable days after received PO and approval of the specs', 0, 1, 'L', True);
                $this->Cell( 192, 5, '4.- Prices in USD', 0, 1, 'L', True);
                $this->Cell( 192, 5, '5.- Prices given on this quote are subject to change according to Paper Industry pricing', 0, 1, 'L', True);
                $this->Cell( 192, 5, '6.- Toolings cost Do Not included on the Unit Price given and it will be invoiced by separated', 0, 1, 'L', True);
                $this->Cell( 192, 5, '7.- The prices provided Do Not Include TAX or IVA', 0, 1, 'L', True);
                $this->Cell( 192, 5, '8.- Quantities may vary, plus or minus, 10% of total ordered', 0, 1, 'L', True);
                $this->Cell( 192, 5, '9.- Prices valid for 30 days from effective date', 0, 1, 'L', True);
                $this->Cell( 192, 5, '10.- All the information on this quotation is confidential and cannot be shared with third parties', 0, 1, 'L', True);
                $this->Cell( 50, 5, '', 0, 1 );
                $this->SetFont( 'Times', 'B', 10 );
                $this->SetFillColor( 255, 255, 255 );
                ( $client_type == 'Diproin' ) ? $this->SetTextColor( 0, 88, 159 ) : $this->SetTextColor( 110, 169, 45 );
                $this->SetDrawColor( 110, 169, 45 );
                $this->Cell( 192, 7,'Thank You For Your Business!!', 0, 1, 'C', True);
                $this->SetFont( 'Times', '', 9 );
                $this->SetFillColor( 255, 255, 255 );
                $this->SetTextColor( 0, 0, 0 );
                $this->SetDrawColor( 0, 0, 0 );
                $this->Cell( 192, 5, 'Don\'t hesitate and feel free to contact us if you have any question about this quotation', 0, 1, 'C', True );
                $this->Cell( 192, 5, ' customercaree@daylightcorr.com (customer service) Tel.-208-79-92 y 208-73-73', 0, 1, 'C', True );
                $this->Cell( 192, 5, '', 0, 1, 'C', True );
                $this->Cell( 0, 15, 'VEN-FOR-001 Rev 1', 0, 0, 'R');

            } else {
                // Mostrar contenido general del pie de página

            }
        }
        // Position at 1.5 cm from bottom
    }

}


if (isset($_GET['type'])) {
    switch ($_GET['type']) {
        case 'certificate_conformity':
            $jsonData = $_GET['data'];
            $formData = json_decode($jsonData, true);
            //$remissions = new RemissionsModel();
            //$remission = $remissions->get_row($_GET['id']);
            $meses = array(1=>'Enero',2=>'Febrero',3 =>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre');
            $fecha = strtotime($formData['date']);
            $dia = date('d', $fecha);
            $mes = $meses[date('n', $fecha)];
            $ano = date('Y', $fecha);
            $date = $dia." de ".$mes." ".$ano;
            $qr = 'CLIENTE:'.$formData['client']."\n".'NUMERO DE PARTE:'.$formData['number_part']."\n".'NUMERO DE LOTE:'.$formData['batch']."\n".'ORDEN:OT:'. $formData['purchase_order_id'] . ' / PO:' . $formData['po']."\n".'CANTIDAD:'.$formData['qty_total']." Piezas". "\n".'REVISION:'.$formData['revision']."\n".'FLAUTA:'.$formData['flute']."\n".'COLOR:'.$formData['color']."\n".'RESISTENCIA:'.$formData['resistance']. " ECT"."\n"."FECHA: ".$date;
            $result = Builder::create()
                    ->writer(new PngWriter())
                    ->writerOptions([])
                    ->data($qr)
                    ->encoding(new Encoding('UTF-8'))
                    ->errorCorrectionLevel(new ErrorCorrectionLevelHigh())
                    ->size(600)
                    ->margin(10)
                    ->roundBlockSizeMode(new RoundBlockSizeModeMargin())
                    ->logoPath('../images/q1.png')
                    ->logoResizeToWidth(180)
                    ->logoResizeToHeight(140)
                    ->labelText('')
                    ->labelFont(new NotoSans(20))
                    ->labelAlignment(new LabelAlignmentCenter())
                    ->validateResult(false)
                    ->build();
            $pdf = new PDF();
            $pdf->AddPage();
            $pdf->Image($result->getDataUri(), 80 ,215, 50 , 50, 'PNG', '');
            if ($formData['razon_social']=="0") {
                $name="Daylight";
                $pdf->Image('../images/daylightcorr_logo.png', 65 ,16, 75 , 35, 'PNG', '');
            }
            if ($formData['razon_social']=="1") {
                $name="Diproin";
                $pdf->Image('../images/logo_diproin.JPG', 65 ,16, 75 , 35, 'JPG', '');
            }
            $pdf->SetFont('Arial','',8);
            $pdf->Text (170, 15,utf8_decode("CAL-FOR-041 REV.0") );
            $pdf->SetFont('Arial','B',15);
            $pdf->Text (55, 60,utf8_decode("CERTIFICADO DE CONFORMIDAD") );
            $pdf->SetFont('Arial','',10);
            $pdf->Text(25, 75, 'Fecha: '. $date);
            $pdf->SetFont('Arial','B',14);
            $pdf->Text(25, 85, $name.' certifica que el producto abajo mencionado fue ');
            $pdf->Text(25, 93, 'elaborado conforme a los requerimientos de calidad del cliente.');

            $pdf->SetFont('Arial','B',11);
            $pdf->Text(25, 110, 'CLIENTE: ');
            $pdf->Text(25, 120, 'NUMERO DE PARTE: ');
            $pdf->Text(25, 130, 'NUMERO DE LOTE: ');
            $pdf->Text(25, 140, 'ORDEN:');
            $pdf->Text(25, 150, 'CANTIDAD: ');
            $pdf->Text(25, 160, 'REVISION: ');
            $pdf->Text(25, 170, 'FLAUTA: ');
            $pdf->Text(25, 180, 'COLOR: ');
            $pdf->Text(25, 190, 'RESISTENCIA: ');

            $pdf->SetFont('Arial','',11);
            $pdf->Text(46, 110,strtoupper($formData['client']) );
            $pdf->Text(68, 120,strtoupper($formData['number_part']) );
            $pdf->Text(68, 130, strtoupper($formData['batch']) );
            $pdf->Text(44, 140,'OT:'. $formData['purchase_order_id'] . ' / PO:' .strtoupper($formData['po']));
            $pdf->Text(48, 150, $formData['qty_total'] .' PIEZAS');
            $pdf->Text(47, 160,strtoupper($formData['revision']) );
            $pdf->Text(44, 170,strtoupper($formData['flute'])) ;
            $pdf->Text(43, 180, strtoupper($formData['color']));
            $pdf->Text(53, 190, $formData['resistance'] . ' ECT');

            $pdf->SetFont('Arial','B',13);
            $pdf->Text(25, 210, 'Cualquier informacion adicional estamos en la mejor disposicion.');

            $pdf->Output();
            break;
        case 'print_certify':
            $pdf                       = new PDF();
            $calibrations              = new DeviceCalibrationModel();
            $device_calibration_values = new DeviceCalibrationValuesModel();
            $calibration = $calibrations->get_row_calibration($_GET['id']);
            $results=$device_calibration_values->get_row($calibration['id']);

            $calibration_frequencies = ['Diario', 'Semanal', 'Mensual', 'Semestral', 'Anual'];
            $calibration_frequency = $calibration_frequencies[$calibration['calibration_frequency']] ?? 'N/A';
            $date_calibration = $calibration['date_calibration'] != 0 ? date('Y-m-d', strtotime($calibration['date_calibration'])) : 'N/A';

            $calibration_frequencies_days = [' +1 days', ' +7 days', ' +30 days', ' +180 days', ' +360 days'];
            $calibration_frequencies_days = $calibration_frequencies_days[$calibration['calibration_frequency']] ?? 'N/A';

            $date_next_calibration=$date_calibration != 'N/A'? date('Y-m-d', strtotime($date_calibration . $calibration_frequencies_days )):'N/A';

            $pdf->AddPage('p');
            $pdf->SetFont('Arial','B',80);
            if ($calibration['status']==1) {
                $pdf->SetTextColor(192,231,192);
                $pdf->RotatedText(35,190,'APROBADO',45);
            }else{
                $pdf->SetTextColor(255,192,203);
                $pdf->RotatedText(35,190,'RECHAZADO',45);
            }
            $pdf->SetTextColor(0,0,0);

            ////////////////////////////////////
            $pdf->SetFont('Helvetica', 'B', 10);
            $image_path = '/var/www/html/dss_devices/' . $calibration['device_id'] . '.jpg';
            if (file_exists($image_path)) {
                $pdf->Image('http://192.168.100.190/dss_devices/'.$calibration['device_id'].'.jpg', 160, 5, 40, 40, 'JPG', '');
            }
            $pdf->Image('../images/logo.png',  5,10, 45, 20, 'png', '');
            $pdf->Text (60, 14, utf8_decode("Daylight Corrugated de México S. de R.L. de C.V."));
            $pdf->Text (60, 20, "C. Ohm 8560, Parque Industrial Antonio J. Bermudez");
            $pdf->Text (60, 26,utf8_decode("Cd. Juárez, Chih, México C.P. 32470") );
            $pdf->Text (60, 32, "Tel. 208-7991, 208-7373 y 625-1448");
            $pdf->Text (60, 38, "R.F.C. DCM-120216-5M8");
            $pdf->SetFont('times','',8);
            $pdf->Text (10, 36,utf8_decode( "Daylight Corrugated de México "));
            $pdf->Text (15, 40, " S. de R.L. de C.V.");
            $pdf->SetFont('times','B',22);
            $pdf->Text (60, 60, utf8_decode("Certificado de verificación"));
            $pdf->SetFont('Times', 'B', 14);
            $pdf->Text(10, 80, "Detalles del dispositivo:");
            $pdf->SetFont('Times', 'B', 10);
            $pdf->Text(10, 85, "ID del dispositivo: " );
            $pdf->Text(10, 90, "Tipo de dispositivo: ");
            $pdf->Text(10, 95, "Descripcion: " );
            $pdf->Text(10, 100, "Marca del dispositivo: " );
            $pdf->Text(10, 105, "Modelo del dispositivo: ");
            $pdf->Text(10, 110,utf8_decode("Frecuencia de calibración: ") );
            $pdf->SetFont('Times', '', 10);
            $id= str_pad($calibration['device_id'], 4, '0', STR_PAD_LEFT);
            $pdf->Text(60, 85,"CAL-" .$id);
            $pdf->Text(60, 90,$calibration['type_name']);
            $pdf->Text(60, 95,$calibration['description']);
            $pdf->Text(60, 100,$calibration['brand']);
            $pdf->Text(60, 105,$calibration['model']);
            $pdf->Text(60, 110,$calibration_frequency );



            $pdf->SetFont('Times', 'B', 14);
            $pdf->Text(120, 80, "Inspector:");
            $pdf->SetFont('Times', 'B', 10);
            $pdf->Text(120, 85, "Nombre: ");
            $pdf->Text(120, 90,utf8_decode("Fecha de calibración: " ) );
            $pdf->Text(120, 95,utf8_decode("Fecha de Venciminto: " ) );
            $pdf->SetFont('Times', '', 10);
            $pdf->Text(155, 85, $calibration['responsable']);
            $pdf->Text(155, 90,utf8_decode( $calibration['date_calibration']) );
            $pdf->Text(155, 95,utf8_decode($date_next_calibration) );

            $pdf->SetFont('Times', 'B', 12);
            $pdf->Text(10, 140, utf8_decode("Resultados de la Verificación:"));
            $pdf->SetFont('Times', '', 10);
            $pdf->SetXY(10, 150);
           // $pdf->Cell(60, 10, "");
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->Cell(40, 10, 'Valor', 1);
            $pdf->Cell(40, 10, 'Unidad de medida', 1);
            $pdf->Cell(40, 10, 'Tolerancia', 1);
            $pdf->Cell(40, 10, 'Estatus', 1);
            $pdf->Ln(); // Salto de línea
            $pdf->SetFont('Arial', '', 10);

            foreach ($results as $key => $result) {
                $status_param = $result['status_param']== 1 ? 'Aprobado':'Rechazado' ;
                $pdf->Cell(40, 10, $result['value_calibration'], 1);
                $pdf->Cell(40, 10, $result['udm'],1 );
                $pdf->Cell(40, 10, '+/-'.$result['tolerance'], 1);
                $pdf->Cell(40, 10, $status_param,1 );
                $pdf->Ln();
            }

            $pdf->Output();

            break;
        case 'print_label':
            $pdf                       = new PDF();
            $calibrations              = new DeviceCalibrationModel();
            $device_calibration_values = new DeviceCalibrationValuesModel();
            $calibration = $calibrations->get_row_calibration($_GET['id']);
            $results=$device_calibration_values->get_row($calibration['id']);
            $date_calibration = $calibration['date_calibration'] != 0 ? date('Y-m-d', strtotime($calibration['date_calibration'])) : 'N/A';
            $calibration_frequencies_days = [' +1 days', ' +7 days', ' +30 days', ' +180 days', ' +360 days'];
            $calibration_frequencies_days = $calibration_frequencies_days[$calibration['calibration_frequency']] ?? 'N/A';
            $date_next_calibration=$date_calibration != 'N/A'? date('Y-m-d', strtotime($date_calibration . $calibration_frequencies_days )):'N/A';
            $device_id = str_pad($calibration['device_id'], 4, "0", STR_PAD_LEFT);
            $device_id = "CAL-".$device_id;
            $pdf->AddPage('p');
            $pdf->SetFont('Arial','B',6);
            $pdf->Image('../images/logo.png',11,11,11,6, 'png', '');
            $pdf->SetLineWidth('0.5');
            $pdf->Cell( 42, 14, '', 1, 'L', false);
            $pdf->Text (25,12.3, utf8_decode("ETIQUETA CALIBRACION"));
            $pdf->SetFont('Arial','B',5);
            $pdf->Text (25,16, utf8_decode("No. equipo:"));
            $pdf->Text (25,18, utf8_decode("Verificado por:"));
            $pdf->Text (25,20, utf8_decode("Fecha Verificacion:"));
            $pdf->Text (25,22, utf8_decode("Fecha Vencimiento:"));
            $pdf->Text (11,22, utf8_decode("CAL-FOR-029"));
            $pdf->SetFont('Arial','',5);
            $pdf->Text (35,16, utf8_decode($device_id));
            $pdf->Text (38,18, utf8_decode($calibration['responsable']));
            $pdf->Text (42,20, utf8_decode($date_calibration));
            $pdf->Text (42,22, utf8_decode($date_next_calibration));
            $pdf->Output();
            break;

        case 'print_quote':
            $quotes_relation= new QuotesRelationModel();
            $quote_parts =$quotes_relation->get_elements($_GET['id']);
            $client_type = $_GET['client_type'];
            $pdf = new PDF();
            $pdf->AliasNbPages();
            $pdf->AddPage('p');
            $pdf->SetFont('times','',11);

            processQuoteParts($quote_parts, $pdf);
            $pdf->Cell(45, 5," ", "LRB", 0, 'L');
            $pdf->Cell(90, 5," ", "LRB", 0, 'L');
            $pdf->Cell(31, 5," ", "LRB", 0, 'L');
            $pdf->Cell(26, 5," ", "LRB", 1, 'L');
            $cost_total = $pdf->cost_total;
            $pdf->Cell(135, 5,"", 0, 0, 'L');
            $pdf->Cell(31, 5,"Extended:", 0, 0, 'L');
            $pdf->Cell(26, 5,"$ ".number_format($cost_total,2), 0, 1, 'R');
            $pdf->Ln(5);
            //$pdf->Cell( 100, 30, '', 0, 1 );

            	// For page numbering
            $totalPages = $pdf->PageNo();
            $pdf->setTotalPages($totalPages);
            $pdf->Output();

        default:
            echo 'default';
            break;
    }
}
if (isset($_POST['action'])) {
    switch ($_POST['action']) {

        default:
            die('Final');
            break;
    }
}

function processQuoteParts($quote_parts, $pdf , $level = 0) {
    $quotes_relation_set= new QuotesRelationSetModel();
    $cost_total = 0;
    foreach ($quote_parts as $item) {
        if ($level == 0) {
            # code...
            $cost = $item['qty']*$item['price'];
            $cost_total = $cost_total + $cost;
            $pdf->setcost_total($cost_total);
        }
       // var_dump($item);
        $cordenatey = $pdf->getY();
        if ($cordenatey > 230 and $level == 0) {
            $pdf->Cell(45, 5," ", "LRB", 0, 'L');
            $pdf->Cell(90, 5," ", "LRB", 0, 'L');
            $pdf->Cell(31, 5," ", "LRB", 0, 'L');
            $pdf->Cell(26, 5," ", "LRB", 1, 'L');
            $pdf->AddPage();
        }
        $qty =($level != "0") ? ' ('.$item['qty'].'X)' : '';
        // if ($item['type'] == "0"  ) {
        //     $description = $item['style'] . "  " . $item['resistance'] . "   " . $item['flute'] .$qty;
        // } else {
        //     $description = $item['description'] . "  " . $item['special'] . $qty;
        // }
        if ($item['type'] == "0"  ) {
            $description = $item['description'] . "  "  .$qty;
        } else {
            $description = $item['description'] . "  " . $item['special'] . $qty;
        }
        $indentation = str_repeat(" ", $level * 8); // Espaciado según el nivel
        $symbol = getSymbolForLevel($level); // Símbolo según el nivel

        $pdf->SetFillColor($level == 0 ? 215 : 255, $level == 0 ? 215 : 255, $level == 0 ? 215 : 255);
        $pdf->Cell(45, 5, $indentation . $symbol . " " . $item['number_part'], "LR", 0, 'L', true);
        $pdf->Cell(90, 5, $description, 'LR', 0, 'L', true);
        $pdf->Cell(31, 5, ($level == 0) ? number_format($item['qty']) : '', 'LR', 0, 'C', true);
        $pdf->Cell(26, 5, ($level == 0) ? "$ ".$item['price'] : '', 'LR', 1, 'R', true);
        if ($item['type'] == "2") {
            $set_parts = $quotes_relation_set->get_elements_pdf($item['quote_item_id']);
            processQuoteParts($set_parts, $pdf,$level + 1); // Llamada recursiva para procesar los conjuntos anidados
        }
    }
}

function getSymbolForLevel($level) {
    $symbols = [' ', '*', '+', '#']; // Ejemplo de símbolos para cada nivel, puedes personalizarlo según tus necesidades
    $symbolIndex = $level % count($symbols); // Obtener el índice del símbolo según el nivel actual
    return $symbols[$symbolIndex]; // Devolver el símbolo correspondiente al nivel
}

?>