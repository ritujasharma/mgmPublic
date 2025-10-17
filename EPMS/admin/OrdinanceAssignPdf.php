<?
ob_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,60,25,10,10);
$mpdf->SetDisplayMode('fullpage');
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
$MasterId='';
if($ActionTyp=='1')  {        $MasterId="|".$sel_faculty."|-11|-11|-11|-11|";}
elseif($ActionTyp=='2')  {    $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|-11|-11|";}
elseif($ActionTyp=='3')  {     $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|".$sel_branch."|-11|";}
elseif($ActionTyp=='4')  {     $MasterId="|".$sel_faculty."|".$sel_level."|".$sel_course."|".$sel_branch."|".$EmId."|";}
elseif($ActionTyp=='5')  {     $MasterId="|".$sel_faculty."|".$sel_level."|-11|-11|-11|";}
$SnSrNO= GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);

$Sql="select group_concat(OrAsOrdId) as GroupOfOrAsOrdId,group_concat(OrAsSymbol) as GroupOfOrAsSymbol,group_concat(OrAsSeq) as GroupOfOrAsSeq,group_concat(OrAsSubCount) as GroupOfOrAsSubCount,group_concat(OrAsHeadCount) as GroupOFOrAsHeadCount,group_concat(OrdinanceName) as GroupOFOrdinanceName,group_concat(OrdinanceShortDesc) as GroupOFOrdinanceShortDesc,group_concat(concat(OrdinanceDesc,'|')) as GroupOFOrdinanceDesc from OrdinanceAssign as a join OrdinanceMaster as m on a.OrAsOrdId=m.OrdinanceId where SnNo='$sel_session' and SnSrNo='$SnSrNO' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and MasterId='$MasterId' and OrAsStat='1' group by MasterId order by OrAsOrdId asc";
$Res=fexecute($Sql);
$NumRows=mysqli_num_rows($Res);
while($Data=farray_fetch($Res))
{
    extract($Data);
    $ArrOfOrAsOrdId=explode(',',$GroupOfOrAsOrdId);
    $ArrOfOrAsSymbol=explode(',',$GroupOfOrAsSymbol);
    $ArrOfOrAsSeq=explode(',',$GroupOfOrAsSeq);
    $ArrOfOrAsSubCount=explode(',',$GroupOfOrAsSubCount);
    $ArrOfOrAsHeadCount=explode(',',$GroupOFOrAsHeadCount);
    $ArrOfOrAsOrdinanceName=explode(',',$GroupOFOrdinanceName);
    $ArrOfOrAsOrdinanceSDesc=explode(',',$GroupOFOrdinanceShortDesc);
}

$ImplodeOrAsId="'".implode("','",$ArrOfOrAsOrdId)."'";
$Sql="select OrAsOrdId,OrdinanceDesc from OrdinanceAssign as a join OrdinanceMaster as m on a.OrAsOrdId=m.OrdinanceId where SnNo='$sel_session' and SnSrNo='$SnSrNO' and ExmId='$ExmId' and ExmSrNo='$ExmSrNo' and MasterId='$MasterId' and OrAsStat='1' and OrAsOrdId in ($ImplodeOrAsId)   order by OrAsOrdId asc";
$Res=fexecute($Sql);
$NumRows=mysqli_num_rows($Res);
while($Data=farray_fetch($Res))
{
    extract($Data);
    $ArrOfOrAsOrdinanceDesc[]=$OrdinanceDesc;
    $ArrOfOrDIdForDesc[]=$OrAsOrdId;
}
$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
    <tr>
        <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
        <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Ordinance Configuration</h4></td>
    </tr>
    </thead>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;margin-top:10px;font-size:14px;">
    <thead>
        <tr><td width="20%" colspan="2"><b>Academic Year: </b>'.$AcadSesName.'</td></tr>
        <tr><td width="20%" colspan="2"><b>Examination: </b>'.$ExmName.'</td></tr>
        <tr><td width="20%" ><b>Faculty: </b>'.$FacName.'</td><td width="30%" ><b>Course: </b>'.$CoName.'</td> </tr>
        <tr><td width="20%" ><b>Branch : </b>'.$BrName.'</td><td width="30%" ><b>Exam: </b>'.$EmName.'</td></tr>
    </thead>
    </table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

?>
<style type="text/css">
    
	table thead th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>

<table class="table" width="100%" border="1" style="border-collapse: collapse;">
    <thead>
        <tr><th style='text-align:center' colspan="9"> Ordinance</th></tr>
        <tr>
            <th style='text-align:center' width="5%">Sr No.</th>
            <th style='text-align:center' width="10%">Code</th>
            <th  style='text-align:left'>Name</th>
            <th style='text-align:left'>Description</th>
            <th style='text-align:center'>Symbol</th>
            <th style='text-align:center'> Sequence</th>
        </tr>
    </thead>
    <tbody>
        <?$A=1;
        $ArrOfOrAsOrdId=explode(',',$GroupOfOrAsOrdId);
        foreach($ArrOfOrAsOrdId as $OrdIdKey => $OrdId)
        { 
            $Symbol=$ArrOfOrAsSymbol[$Index];
            $Seq=$ArrOfOrAsSeq[$Index];
            $SubCou=$ArrOfOrAsSubCount[$Index];
            $HeadCou=$ArrOfOrAsHeadCount[$Index];
            if(in_array($OrdId,$ArrOfOrDIdForDesc))
            {
                $KeyDesc=array_search($OrdId,$ArrOfOrDIdForDesc);
            }?>
            <tr >
                <td align="center"><?echo $A++;?></td>
                <td style='text-align:center'><? echo $ArrOfOrAsOrdinanceName[$OrdIdKey];?></td>
                <td><? echo $ArrOfOrAsOrdinanceSDesc[$OrdIdKey];?></td>
                <td ><? echo $ArrOfOrAsOrdinanceDesc[$KeyDesc];?></td>
                <td align="center"><? echo $ArrOfOrAsSymbol[$OrdIdKey];?></td>
                <td align="center"><? echo $ArrOfOrAsSeq[$OrdIdKey];?></td>
            </tr>
            <?
        }
        ?>
    </tbody>
</table>
</div>
</div>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>