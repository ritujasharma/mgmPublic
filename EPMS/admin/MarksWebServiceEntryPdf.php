<?

ob_start();
ini_set('display_errors', '0');
ini_set("memory_limit", "-1");
ini_set('max_execution_time', '0');
ini_set("pcre.backtrack_limit", "1000000000");
require_once("../shared/shared_files.php");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf = new mPDF('win-1252', 'A4-L', '', '', 15, 15, 45, 10, 10, 10);
$mpdf->SetDisplayMode('fullpage');

$header = '
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="' . UNIVERSITY_LOGO . '" height="08%" width="08%" /></td>
            <td align="center"><h3>' . UNIVERSITY_NAME_HALLTICKET . '</h3><br><h3>Web Service Marks Entry Report</h3></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

?>
<style type="text/css">
    table thead tr {
        background-color: #d8d6d4;
    }

    table thead th {
        font-size: 12px;
        padding: 3px !important;
        padding-left: 05px !important;
    }

    table tbody td {
        font-size: 12px;
        padding: 2px !important;
        padding-left: 05px !important;
    }

    table {
        padding-top: 1px;
    }

    td {
        padding: 15px;
        text-align: center;
        border-left: 1px #575757 solid;
        border-right: 1px #575757 solid;
    }
</style>

<div class="container-fluid" id="abc">
    <div class="row">
        <div id="MarksUploadedList" class="table_responsive abc">
            <h4>&emsp;<b>Uploaded Barcode </b></h4>
            <? $count = 0; ?>
            <table id="myTable" class="table table-striped" style="LINE-HEIGHT:20px; margin: 10px;width:95%;">
                <thead>
                    <tr>
                        <th style="text-align:center;" class="nowrap">Sr No.</th>
                        <th style="text-align:left;">Type</th>
                        <th style="text-align:left;">Barcode</th>
                        <th style="text-align:center;">Marks</th>
                        <th style="text-align:center;">EvalType</th>
                        <th style="text-align:center;">Entry Time</th>
                        <th style="text-align:center;">Barcode Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                    $SqlGetEntry = "select log_type, barcode, marks, eval_type, entry_time, status from ManualMarksEntryLog order by id desc";
                    $ResSqlGetEntry = fexecute($SqlGetEntry);
                    $Counter = 1;
                    while ($GetEntry = farray_fetch($ResSqlGetEntry)) {
                        extract($GetEntry);
                    ?>
                        <input type="hidden" name="chunk_data" />
                        <tr>
                            <td style="text-align:center;"><? echo ++$Counters; ?></td>
                            <td style="text-align:left;"><? echo $log_type; ?></td>
                            <td style="text-align:left;"><? echo $barcode; ?></td>
                            <td style="text-align:center;"><? echo $marks; ?></td>
                            <td style="text-align:center;"><? echo $eval_type; ?></td>
                            <td style="text-align:center;"><? echo $entry_time; ?></td>
                            <td style="text-align:center;"><? echo $status == 'Pass' ? 'Valid' : 'Invalid'; ?></td>
                        </tr>
                    <?
                        $count++;
                    }
                    if ($count == 0) {
                    ?>
                        <tr>
                            <td style="text-align:center;color:red" colspan="7">No Manual Entry Records Found...!</td>
                        </tr>
                    <?
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<?
$html = ob_get_contents();
ob_end_clean();
$chunk = explode("chunk_data", $html);
foreach ($chunk as $key => $val) {
    $mpdf->WriteHTML($val);
}
$mpdf->Output();
exit;
?>