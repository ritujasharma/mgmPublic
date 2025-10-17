<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mode= $_REQUEST['mode'];
$StuSnNo=get_val("select StuSnNo from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuSnNo");
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
                <br>
                <h2>Merit List</h2>
            </td>
        </tr>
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
$mpdf->SetHTMLFooter($footer);
unset($ArrBrId);
unset($ArrCoId);
unset($ArrCgId);
$Sql="select distinct(CfCoId) from CtMeritPrefMaster where SnNo='$StuSnNo' and StuUniqId='$StuUniqId' and MeritNo>0 and PrefStat='1'";
$Res=fexecute($Sql);
while($Row=farray_fetch($Res))
{
    $CfCoId=$Row['CfCoId'];
    $Sql1="select distinct(CfBrId) from CtMeritPrefMaster where SnNo='$StuSnNo' and StuUniqId='$StuUniqId' and CfCoId='$CfCoId' and MeritNo>0 and PrefStat='1'";
    $Res1=fexecute($Sql1);
    while($Row1=farray_fetch($Res1))
    {
        $CfBrId=$Row1['CfBrId'];
        $Sql2="select distinct(CgId) from CtMeritPrefMaster where SnNo='$StuSnNo' and StuUniqId='$StuUniqId' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and MeritNo>0 and PrefStat='1'";
        $Res2=fexecute($Sql2);
        while($Row2=farray_fetch($Res2))
        {
            $CgId=$Row2['CgId'];
            $ArrCoId[]=$CfCoId;
            $ArrBrId[]=$CfBrId;
            $ArrCgId[]=$CgId;
        }
    }
}
?>
<html>
<head>
<style type="text/css">
    table thead tr {
        
    }
    table thead td {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
    foreach($ArrCgId as $Key => $SingleCgId)
    {
        $SingleBrId=$ArrBrId[$Key];
        $SingleCoId=$ArrCoId[$Key];
        $CgName=get_val("select CgName from Colleges where CgId='$SingleCgId' limit 1","CgName");
        $BrName=get_val("select branch_name from branch where CfBrId='$SingleBrId' limit 1","branch_name");
        $CoName=get_val("select CoName from Courses where CfCoId='$SingleCoId' limit 1","CoName");
?>
    <br>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <td width="26%">
                    <b>Course: </b><? echo $CoName; ?>
                </td>
                <td width="20%">
                    <b>Branch: </b><? echo $BrName; ?>
                </td>
                <td width="54%">
                    <b>College: </b><? echo $CgName; ?>
                </td>
            </tr>
        </thead>
    </table>

    <table border="1" width="100%" style="border-collapse: collapse;">
       <thead>
            <tr>
               <td width="6%" style="text-align:center"><b>No</b></td>
                <td width="20%"><b>Student Name</b></td>
                <td width="10%" style="text-align:center"><b>Gender</b></td>
                <td width="10%"><b>Category</b></td>
                <td width="13%"><b>Specially Abled</b></td>
                <td width="10%" style="text-align:center"><b>Date of Birth</b></td>
                <td width="7%" style="text-align:center"><b>Tie 1</b></td>
                <td width="7%" style="text-align:center"><b>Tie 2</b></td>
                <td width="7%" style="text-align:center"><b>Tie 3</b></td>
                <td width="10%" style="text-align:center"><b>Merit No.</b></td>
            </tr>
        </thead>
        <tbody>
        	<?
                $SqlStudentList="select a.StuId, a.StuUniqId, b.StuFirstNameEng, b.StuMidNameEng, b.StuLastNameEng, b.StuGender, b.StuBirthDate, a.MeritNo, a.Tie1, a.Tie2, a.Tie3 from CtMeritPrefMaster as a inner join TabStuPersonal as b where a.SnNo='$StuSnNo' and a.CfCoId='$SingleCoId' and a.CfBrId='$SingleBrId' and a.CgId='$SingleCgId' and a.StuId=b.StuId and a.SnNo=b.StuSnNo and a.PrefStat='1' and b.StuStat='1' order by a.MeritNo";
                $ResStudentList=fexecute($SqlStudentList);
                $Count=0;
                while($GetStudentList=farray_fetch($ResStudentList))
                {
                    extract($GetStudentList);
                    $StudentName=$StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                    $StuCaste=get_val("select CatCode from CtCatMaster where CatId=(select StuConstiCate from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","CatCode");
                    $StuPhyHand=get_val("select PhyHandName from PhyHandMaster where PhyHandId=(select StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' limit 1) limit 1","PhyHandName");
                    if( $StuPhyHand==''){$StuPhyHand="NA";}
            ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$Count; ?></td>
                        <td style="text-align:left"><? echo $StudentName; ?></td>
                        <td style="text-align:center"><? echo $StuGender; ?></td>
                        <td><?echo $StuCaste;?></td>
                        <td><?echo $StuPhyHand;?></td>
                        <td style="text-align:center"><? echo date("d-m-Y", strtotime($StuBirthDate)); ?></td>
                        <td style="text-align:center"><? echo $Tie1; ?></td>
                        <td style="text-align:center"><? echo $Tie2; ?></td>
                        <td style="text-align:center"><? echo $Tie3; ?></td>
                        <td style="text-align:center"><? echo $MeritNo; ?></td>
                        
                    </tr>
            <?
                }
                if($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="10">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
<?
    }
?>
    
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>