<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Check if session file exists
    if (!file_exists('includes/session.php')) {
        throw new Exception('Session file not found');
    }
    
    include 'includes/session.php';
    
    // Check database connection
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not available');
    }
    
    function generateRow($conn){
        $contents = '';
        
        $sql = "SELECT * FROM positions ORDER BY priority ASC";
        $query = $conn->query($sql);
        
        if (!$query) {
            throw new Exception('Position query failed: ' . $conn->error);
        }
        
        while($row = $query->fetch_assoc()){
            $id = $row['id'];
            $contents .= '
                <tr>
                    <td colspan="2" align="center" style="font-size:15px;"><b>'.htmlspecialchars($row['description']).'</b></td>
                </tr>
                <tr>
                    <td width="80%"><b>Candidate/s</b></td>
                    <td width="20%"><b>Votes</b></td>
                </tr>
            ';

            // prepared statement to prevent SQL injection
            $stmt = $conn->prepare("SELECT * FROM candidates WHERE position_id = ? ORDER BY firstname ASC");
            if (!$stmt) {
                throw new Exception('Prepare candidate query failed: ' . $conn->error);
            }
            
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $cresult = $stmt->get_result();
            
            while($crow = $cresult->fetch_assoc()){
                $vstmt = $conn->prepare("SELECT COUNT(*) as vote_count FROM votes WHERE candidate_id = ?");
                if (!$vstmt) {
                    throw new Exception('Prepare vote query failed: ' . $conn->error);
                }
                
                $vstmt->bind_param("i", $crow['id']);
                $vstmt->execute();
                $vresult = $vstmt->get_result();
                $vrow = $vresult->fetch_assoc();
                $votes = $vrow ? $vrow['vote_count'] : 0;

                $contents .= '
                    <tr>
                        <td>'.htmlspecialchars($crow['firstname']." ".$crow['lastname']).'</td>
                        <td>'.$votes.'</td>
                    </tr>
                ';
            }
        }

        return $contents;
    }
    
    // Check config file
    if (!file_exists('config.ini')) {
        throw new Exception('Config file not found');
    }
    
    $parse = parse_ini_file('config.ini', FALSE, INI_SCANNER_RAW);
    if (!$parse) {
        throw new Exception('Failed to parse config file');
    }
    
    $title = isset($parse['election_title']) ? $parse['election_title'] : 'Election Results';

    // Check TCPDF
    if (!file_exists('../tcpdf/tcpdf.php')) {
        throw new Exception('TCPDF library not found at ../tcpdf/tcpdf.php');
    }
    
    require_once('../tcpdf/tcpdf.php');
    
    $pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Result: '.$title);
    $pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    $pdf->SetDefaultMonospacedFont('helvetica');
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    $pdf->SetMargins(PDF_MARGIN_LEFT, '10', PDF_MARGIN_RIGHT);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetAutoPageBreak(TRUE, 10);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->AddPage();
    
    $content = '';
    $content .= '
        <h2 align="center">'.htmlspecialchars($title).'</h2>
        <h4 align="center">Tally Result</h4>
        <table border="1" cellspacing="0" cellpadding="3">
    ';
    $content .= generateRow($conn);
    $content .= '</table>';
    
    $pdf->writeHTML($content);
    $pdf->Output('election_result.pdf', 'I');
    
} catch (Exception $e) {
    // Log the error and show user-friendly message
    error_log('Print.php error: ' . $e->getMessage());
    die('Error generating PDF: ' . $e->getMessage());
}
?>