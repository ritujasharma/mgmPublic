<?
ob_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,60,25,10,10);
$mpdf->SetDisplayMode('fullpage');
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

$SnSrNO= GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);

$StageName=get_val("select CdDesc from codes where CdType='EE' and CdCode Not In (6) and CdCode='$sel_workflow_type' limit 1","CdDesc");


$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
    <tr>
        <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
        <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Rollback Report ('. $StageName . ') </h4></td>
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
        
        <tr>
            <th style='text-align:center' >Sr No.</th>
            <th style='text-align:center' > PR No. </th>
            <th  style='text-align:center'>Seat No.</th>
            <th style='text-align:left'>Candidiate Name</th>
            <th style='text-align:left'>Entry User</th>
            <th style='text-align:left'>Entry Time</th>
        </tr>
    </thead>
    <tbody>
        <?$A=1;
        
        $Sql="select RgNo,EntryUser,EntryTime from CtChngMarkTrack where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='$sel_workflow_type' and CondId='-11' AND WrkFlwModule='ROLLBCK'";
        $Res=fexecute($Sql);
        $NumRows=mysqli_num_rows($Res);
        while($Data=farray_fetch($Res))
        {
            extract($Data);
            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            $EfRollNo=get_val("select EfRollNo from ExamForms where SnNo='$m_sel_session' and ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfRollNo");
            $uname=get_val("select uname from CtLogin where login_id='$EntryUser' limit 1","uname");
            $EntryTime = date("d-m-Y h:i:s", strtotime($EntryTime));
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            } ?>
            <tr >
                <td style="text-align:center"><?echo ++$Count;?></td>
                <td style="text-align:center"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                <td style="text-align:center"><? echo $EfRollNo; ?></td>
                <td><? echo $StudName; ?></td>
                <td><? echo $uname; ?></td>
                <td><? echo $EntryTime; ?></td>
            </tr><?
        } ?>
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