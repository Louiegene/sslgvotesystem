<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Asia/Manila');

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
    
    function generateVotersList($conn){
        $contents = '';
        
        // Get all sections with grade levels ordered alphabetically
        $sql = "SELECT DISTINCT section, gradelevel FROM voters WHERE section IS NOT NULL AND section != '' ORDER BY section ASC, gradelevel ASC";
        $query = $conn->query($sql);
        
        if (!$query) {
            throw new Exception('Section query failed: ' . $conn->error);
        }
        
        while($section_row = $query->fetch_assoc()){
            $section = $section_row['section'];
            $gradelevel = $section_row['gradelevel'];
            
            // Add section header with grade level
            $section_title = htmlspecialchars($gradelevel);
            if (!empty($gradelevel)) {
                $section_title .= ' - ' . htmlspecialchars($section);
            }
            
            $contents .= '
                <tr>
                    <td colspan="3" align="center" style="font-size:16px; background-color:#f0f0f0; padding:8px;"><b>Section: '.$section_title.'</b></td>
                </tr>
                <tr style="background-color:#e0e0e0;">
                    <td width="40%"><b>Last Name</b></td>
                    <td width="40%"><b>First Name</b></td>
                    <td width="20%" align="center"><b>Voter ID</b></td>
                </tr>
            ';

            // Get voters for this section and grade level ordered alphabetically by lastname, then firstname
            $stmt = $conn->prepare("SELECT id, voters_id, lastname, firstname FROM voters WHERE section = ? AND gradelevel = ? ORDER BY lastname ASC, firstname ASC");
            if (!$stmt) {
                throw new Exception('Prepare voters query failed: ' . $conn->error);
            }
            
            $stmt->bind_param("ss", $section, $gradelevel);
            $stmt->execute();
            $voters_result = $stmt->get_result();
            
            $voter_count = 0;
            while($voter = $voters_result->fetch_assoc()){
                $voter_count++;
                $contents .= '
                    <tr>
                        <td>'.htmlspecialchars($voter['lastname']).'</td>
                        <td>'.htmlspecialchars($voter['firstname']).'</td>
                        <td align="center">'.htmlspecialchars($voter['voters_id']).'</td>
                    </tr>
                ';
            }
            
            // Add section summary
            $contents .= '
                <tr>
                    <td colspan="3" align="right" style="font-style:italic; padding:5px;"><b>Total voters in '.$section_title.': '.$voter_count.'</b></td>
                </tr>
                <tr>
                    <td colspan="3" style="height:10px;"></td>
                </tr>
            ';
            
            $stmt->close();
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
    
    $title = isset($parse['election_title']) ? $parse['election_title'] : 'Voter List';

    // Check TCPDF
    if (!file_exists('../tcpdf/tcpdf.php')) {
        throw new Exception('TCPDF library not found at ../tcpdf/tcpdf.php');
    }
    
    require_once('../tcpdf/tcpdf.php');
    
    // Create PDF instance
    $pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetTitle('Voters List: '.$title);
    $pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    $pdf->SetDefaultMonospacedFont('helvetica');
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    $pdf->SetMargins(PDF_MARGIN_LEFT, '10', PDF_MARGIN_RIGHT);
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetAutoPageBreak(TRUE, 10);
    $pdf->SetFont('helvetica', '', 10);
    $pdf->AddPage();
    
    // Get total voter count
    $total_query = $conn->query("SELECT COUNT(*) as total FROM voters");
    $total_row = $total_query->fetch_assoc();
    $total_voters = $total_row['total'];
    
    // Build PDF content
    $content = '';
    $content .= '
        <h2 align="center">'.htmlspecialchars($title).'</h2>
        <h4 align="center">Registered Voters List</h4>
        <p align="center"><i>Total Registered Voters: '.$total_voters.'</i></p>
        <p align="center"><i>Generated on: '.date('F d, Y h:i A').'</i></p>
        <br>
        <table border="1" cellspacing="0" cellpadding="5" style="border-collapse: collapse;">
    ';
    
    $content .= generateVotersList($conn);
    $content .= '</table>';
    
    // Add footer note
    $content .= '
        <br><br>
        <p align="center" style="font-size:8px; color:#666;">
            This document contains confidential voter information. Handle with care.
        </p>
    ';
    
    $pdf->writeHTML($content, true, false, true, false, '');
    $pdf->Output('voters_list.pdf', 'I');
    
} catch (Exception $e) {
    // Log the error and show user-friendly message
    error_log('print_voters.php error: ' . $e->getMessage());
    die('Error generating PDF: ' . $e->getMessage() . '<br><br><a href="javascript:history.back()">Go Back</a>');
}
?>