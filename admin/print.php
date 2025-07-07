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

    function generateRow($conn){
        $contents = '';

        $sql = "SELECT * FROM positions ORDER BY priority ASC";
        $query = $conn->query($sql);

        if (!$query) {
            throw new Exception('Position query failed: ' . $conn->error);
        }

        while($row = $query->fetch_assoc()){
            $position_id = $row['id'];
            $contents .= '
                <tr>
                    <td colspan="3" align="center" style="font-size:15px;"><b>'.htmlspecialchars($row['description']).'</b></td>
                </tr>
            ';

            // Get candidates for this position
            $stmt = $conn->prepare("SELECT * FROM candidates WHERE position_id = ? ORDER BY firstname ASC");
            if (!$stmt) {
                throw new Exception('Prepare candidate query failed: ' . $conn->error);
            }

            $stmt->bind_param("i", $position_id);
            $stmt->execute();
            $cresult = $stmt->get_result();

            while($crow = $cresult->fetch_assoc()){
                $candidate_id = $crow['id'];
                $candidate_name = htmlspecialchars($crow['firstname']." ".$crow['lastname']);

                $contents .= '
                    <tr>
                        <td colspan="3" style="font-size:14px;"><b>'.$candidate_name.'</b></td>
                    </tr>
                ';

                // Get votes by grade level for this candidate
                $grade_sql = "SELECT 
                    COALESCE(vr.gradelevel, 'Unknown') as grade_level,
                    COUNT(*) as vote_count 
                FROM votes v 
                LEFT JOIN voters vr ON v.voters_id = vr.id 
                WHERE v.candidate_id = ? 
                GROUP BY COALESCE(vr.gradelevel, 'Unknown')
                ORDER BY 
                    CASE 
                        WHEN vr.gradelevel REGEXP '^[0-9]+$' 
                        THEN CAST(vr.gradelevel AS UNSIGNED) 
                        ELSE 999 
                    END ASC";

                $grade_stmt = $conn->prepare($grade_sql);
                if (!$grade_stmt) {
                    throw new Exception('Prepare grade query failed: ' . $conn->error);
                }

                $grade_stmt->bind_param("i", $candidate_id);
                $grade_stmt->execute();
                $grade_result = $grade_stmt->get_result();

                $total_votes = 0;
                $grade_votes = array();

                while($grade_row = $grade_result->fetch_assoc()){
                    $grade_level = $grade_row['grade_level'];
                    $vote_count = $grade_row['vote_count'];
                    $grade_votes[$grade_level] = $vote_count;
                    $total_votes += $vote_count;
                }

                // Display grade level breakdown
                if (!empty($grade_votes)) {
                    foreach($grade_votes as $grade => $votes) {
                        $grade_display = ($grade == 'Unknown') ? 'Unknown Grade' : 'Grade ' . $grade;
                        $contents .= '
                            <tr>
                                <td width="20%"></td>
                                <td width="60%">'.$grade_display.':</td>
                                <td width="20%">'.$votes.'</td>
                            </tr>
                        ';
                    }
                } else {
                    $contents .= '
                        <tr>
                            <td width="20%"></td>
                            <td width="60%">No votes recorded</td>
                            <td width="20%">0</td>
                        </tr>
                    ';
                }

                // Display total
                $contents .= '
                    <tr>
                        <td width="20%"></td>
                        <td width="60%"><b>Total:</b></td>
                        <td width="20%"><b>'.$total_votes.'</b></td>
                    </tr>
                    <tr>
                        <td colspan="3" style="height:10px;"></td>
                    </tr>
                ';
            }

            // Add spacing between positions
            $contents .= '
                <tr>
                    <td colspan="3" style="height:15px;"></td>
                </tr>
            ';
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
        <h4 align="center">Tally Result by Grade Level</h4>
        <p align="center"><i>Generated on: '.date('F d, Y h:i A').'</i></p>
        <table border="1" cellspacing="0" cellpadding="3">
    ';
    $content .= generateRow($conn);
    $content .= '</table>';

    $pdf->writeHTML($content);
    $pdf->Output('election_result_by_grade.pdf', 'I');

} catch (Exception $e) {
    // Log the error and show user-friendly message
    error_log('Print.php error: ' . $e->getMessage());
    die('Error generating PDF: ' . $e->getMessage());
}
?>
