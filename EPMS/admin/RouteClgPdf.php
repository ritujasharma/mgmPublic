<?
ob_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
require_once("../shared/shared_files.php");
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,5,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");
extract($_POST);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$DivName=get_val("select DivName from CfDivision where DivId='$sel_division'","DivName");
$DisName=get_val("select DsName from Districts where CfDsId='$sel_district'","DsName");
$TnName=get_val("select TnName from Towns where CfTnId='$sel_town'","TnName");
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
    li{
        font-size: 11px;
    }
</style>
</head>
<body>
<?if($sel_division!="" and $sel_district!="" and $sel_town!="")
{?>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="<?echo UNIVERSITY_LOGO;?>" height="08%" width="08%" /></td>
            <td align="center" colspan="5"><h3><?echo UNIVERSITY_NAME_HALLTICKET;?></h3><br><h4>Assigned Route To Colleges List </h4></td>
        </tr>
        <tr>
            <td>Division :</td>
            <td><?echo $DivName;?></td>
            <td>District :</td>
            <td><?echo $DisName;?></td>
            <td>Taluka :</td>
            <td><?echo $TnName; ?></td>
        </tr>
        <?if($sel_faculty!=""){?>
        <tr>
            <td>Faculty</td>
            <td colspan="5"><?echo $faculty_name;?></td>
        </tr>
        <? } ?>
    </tbody>
</table>
<br>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th>Sr No.</th>
            <th align="left">College Name</th>
        </tr>
    </thead>
    <tbody>
<?
    $RouteCgId=get_val("select RouteCgId from RouteMaster where RouteId='$RouteIdd' limit 1","RouteCgId");
    $ArrRouteCgId=array_filter(explode("|",$RouteCgId));
    $StrCgId="(".implode(",",$ArrRouteCgId).")";
    $Cond="";
    if($sel_faculty!="")
    {
        $Cond=$ConditioCondn . " and CfFcId  LIKE '%$sel_faculty%'"; 
    }
    $SqlClg="select CgName from Colleges where CgId in $StrCgId and CfDivision='$sel_division' and CfDsId='$sel_district' and CfTnId='$sel_town' $Cond";
    $ResFetch=fexecute($SqlClg);
    $count=0;
    while($GetRes=farray_fetch($ResFetch))
    {
        extract($GetRes);
        ?><tr>
            <td align="center"><?echo ++$count;?></td>
            <td><?echo $CgName;?></td>
        </tr><?
    }
    if($count==0)
    {
?>
        <tr>
            <td colspan="2" style="text-align:center; color:red;">No Records Found...!</td>
        </tr>
<?
    } 
?>
    </tbody>
</table>
<? } ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>