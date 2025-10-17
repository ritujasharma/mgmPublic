<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$PackageType = get_val("select CdDesc from codes where CdType='PACK_TYP' and CdId='$QpAnsMType'","CdDesc");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$colg_name=get_val("select CgName from Colleges where CgId='$sel_center' limit 1", "CgName");
$co_name=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1", "CoName");
$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$BundleSize="select * from codes where CdType='BundleSize' order by CdSeq";
$ResBunsize=fexecute($BundleSize);
unset($ArrCdId); unset($ArrCdDesc);
while($GetSize=farray_fetch($ResBunsize))
{
    extract($GetSize);
    $ArrCdId[]=$CdId;
    $ArrCdDesc[]=$CdDesc;
}
$GetRoute="select * from RouteMaster where RouteCgId LIKE '%|".$sel_center."|%' and RouteStat='1' limit 1";
$ResGetRoute=fexecute($GetRoute);
$RowGetRoute=farray_fetch($ResGetRoute);
extract($RowGetRoute);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="5">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
                <br>
                <h4>'.$colg_name.'</h4>
                <br>
                <h4>'.$PackageType.' Packing List</h4>
            </td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;" colspan="2"><b>Name Of Examination :</b> '.$ExmName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Route:</b> '.$RouteName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Incharge Name :</b> '.$RouteIncName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Vehical No :</b> '.$RouteVehNo.'</td>
        </tr>
        <!--<tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Faculty :</b> '.$faculty_name.'</td>
            <td style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$co_name.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$br_name.'</td>
           
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Print Date :</b> '.$TimeStamp.'</td>
        </tr>-->
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->setFooter("||Print Date: $TimeStamp");
define("Bunddle1", 30); define("Bunddle2", 15);
?>
<html>
<head>
    <style type="text/css">
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    input[type=text]
    { 
        width: 50px!important;
        height: 20px!important;
        border:0px;
    }
    </style>
</head>
<body>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th width="3%" style="text-align: center"><b>Sr No</b></th>
            <th style="text-align: center"><b>Date</b></th>
            <th style="text-align: center"><b>Time</b></th>
            <th style="text-align: center"><b>Session</b></th>
            <th><b>Subject Name</b></th>
            <th style="text-align: center"><b>Paper Name</b></th>
            <th width="7%" style="text-align: center"><b>Student Count</b></th>
            <th width="7%" style="text-align: center"><b>#</b></th>
            <?
                foreach($ArrCdId as $Key=>$SingleVal)
                {
                    $Size=$ArrCdDesc[$Key];
            ?>
                    <th style="text-align: center"><?echo $Size;?></th>
            <?
                }
            ?>
            <th style="text-align: center">From SrNo</th>
            <th style="text-align: center">To SrNo</th>
        </tr>
    </thead>
    <tbody>
        <?
        if (EXM_TIME_TBL_MODE=='Traditional') 
        {
            include("PackingListTraditionalPdf.php"); 
        }
        else
        {
            include("PackingListSrNoPdf.php"); 
        }
        ?>
    </tbody>
</table>
<br>
<!-- <div style="width:20%; float: right;">
<table border="1" style="border-collapse: collapse;">
    <thead>
    <tr>
        <td rowspan="2"><b>Packet Summary</b></td>
        <?foreach($ArrCdId as $Key=>$SingleVal)
            {
             $Size=$ArrCdDesc[$Key];
             ?>
             <td style="text-align: center"><b><?echo $Size;?></b></td>
             <?
            }?>
        <td style="text-align: center"><b>Total</b></td>
    </tr>
    </thead>
    <tbody>
    <tr>
        
        <td style="text-align: center"><?echo $Bun30=array_sum($ArrTotNoOf30);?></td>
        <td style="text-align: center"><?echo $Bun15=array_sum($ArrTotNoOf15);?></td>
        <td style="text-align: center"><?echo $Total=$Bun30+$Bun15;?></td>
    </tr>
    </tbody>
</table>
</div> -->
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>