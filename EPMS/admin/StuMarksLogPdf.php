<style>
		table thead tr {
			background-color:#d8d6d4;
		}
		table thead th {
			font-size:16px;
			padding:3px !important;
			padding-left:05px !important;
		}
		table tbody td {
			font-size:14px;
			padding:2px !important;
			padding-left:05px !important;
		}
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
		.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	</style>
	<link rel="stylesheet" href="../css/styles.css">

<?
ob_start();
require_once("../shared/shared_files.php");
include('../MPDF/mpdf.php');

$mpdf=new mPDF('win-1252','A4-L','','',15,1,25,15,5,6);
include "StuMarksLogTbl.php";

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>