<?php
session_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/table_config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("form_post.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
extract($_POST);
$FcDesc=get_val("select FcDesc from " . TABLE_FACULTY . " where CfFacId='$sel_faculty' limit 1","FcDesc");
$header = '
<h2 align="center">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h2>
<h3 align="center">Faculty Of '.$FcDesc.' (List Of Colleges With College Type)</h3>';

$footer = '
<table style="font-size:10px !important;" width="100%" border="0" style="border:0px;">
    <tr>
        <td style="font-size:10px !important;" align="left"><b>Page {PAGENO} of {nb}</b></td>
        <td style="font-size:10px !important;" align="right"><b>Print Date & Time: </b>'.$date.'</td>
    </tr>
</table>';
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:10px!important;
}
.wrap table {
}
.mytable tr td {
    border-collapse:collapse !important;
    border: 1px solid #c5bfbf !important; 
	font-size:11px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
}
.block
{
	display: block;
}
</style>
</head>
<body>
	<div class="container-fluid">
    <table border="1" class="table mytable table-hover" width="100%" style="font-size:12px;">
        <thead>
            <tr>
                <td style="text-align:center;"><b>Sr No.</b></td>
                <td style="padding-left:15px;"><b>College Name</b></td>
                <td style="padding-left:15px;"><b>College Type</b></td>
            </tr>
        </thead>
        <tbody>
        <?
            $condition="and CfCgType!=''";
            if($sel_cgtype!="")
            {
                $condition="and CfCgType='$sel_cgtype'";
            }
            $Sql="select CgCode, CgName, CfCgType from Colleges where CfFcId='$sel_faculty' and  CfDsId='$sel_district' $condition order by CfCgType, CgCode";
            $Res=fexecute($Sql);
            $Count=0;
            while($Data=farray_fetch($Res))
            {
                extract($Data);
                $CoType=get_val("select CoType from CtCoType where CTypeId='$CfCgType' limit 1","CoType");
        ?>
                <tr>
                    <td style="text-align:center;"><?echo ++$Count;?></td>
                    <td style="padding-left:15px;"><?echo $CgCode." - ".$CgName;?></td>
                    <td style="padding-left:15px;"><?echo $CoType;?></td>
                </tr>
        <?
            }    
        ?>    
        </tbody>
    </table>
    </div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?> 