<?php
require_once("../shared/shared_files.php");
require_once('../MPDF/mpdf.php');
extract($_POST);
$ExaminationName=GetExmName($ExmId);
$AcademicYear = GetSnName($sel_session);
// echo $AcademicYear;die();
$CourseName=GetMasterName("Courses",$sel_course);
$BranchName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);
$facultyName = GetMasterName("Faculty",$sel_faculty);
$Attendance_Level = get_val("select CdDesc from codes where CdId='$AtndLevel' and CdType='AtndType' limit 1","CdDesc");
$mpdf=new mPDF('win-1252','A4','','',3,3,31,5,5,5);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Attendance / IA Master</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
    <td  align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
    <td  align="center" style="font-size:11px !important; border:0px !important;">'.COPYRIGHT.'</td>
    <td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>
</tr>
</table>';
$mpdf->SetHTMLFooter($footer);
?>

<html>
    <head>
    <style type="text/css">
    table thead tr {

    }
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
    </head>
    <body>
	<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
		<thead>
		<tr>
		    <th>Attendance Level</th> 
			<th>Academic Year</th>
			<th>Name of examination</th>
			<th>Faculty</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
		</tr>
		</thead>
        <tbody>
        <tr>
            <td style="text-align:center"><?echo $Attendance_Level;?></td>
            <td style="text-align:left"><?echo $AcademicYear;?></td>
            <td style="text-align:center"><?echo $ExaminationName;?></td>
            <td style="text-align:left"><?echo $facultyName;?></td>
            <td style="text-align:center"><?echo $CourseName?></td>
            <td style="text-align:center"><?echo $BranchName;?></td>
            <td style="text-align:center"><?echo $EmName;?></td>
        </tr>
        </tbody>
        </table>
    <table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" id="myTable" class="table table-hover abc">
            <thead>
        <?php $count=0;?>

                <tr>
                    <th width="05%" style="text-align:center">No.</th>
                    <th width="35%" >Subject Name</th>
                    <?
                    if($AtndLevel=='2'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='3')
                    {?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='4')
                    {?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                    <?}
                    elseif($AtndLevel=='5'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                    <?}
                    elseif($AtndLevel=='6'){?>
                        <th  style="text-align:center">Subject Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    elseif($AtndLevel=='7'){?>
                        <th  style="text-align:center">Theory Attendance (%)</th>
                        <th  style="text-align:center">Practical Attendance (%)</th>
                        <th  style="text-align:center">Theory IA (%)</th>
                        <th  style="text-align:center">Practical IA (%)</th>
                        <th  style="text-align:center">IA Aggregate (%)</th>
                    <?}
                    ?>
                </tr>
            </thead>
            <tbody>
            <?
                $SqlHeads="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'"; // and CfCoreSub='N'
                $ResHeads=fexecute($SqlHeads);
                while($DataHeads=farray_fetch($ResHeads))
                {
                    extract($DataHeads);
                    if($AtndLevel=='2'){
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='3')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    if($AtndLevel=='4')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='5')
                    {
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    elseif($AtndLevel=='6')
                    {
                        $SubAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='SUB' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    if($AtndLevel=='7')
                    {
                        $ThAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $PrAttend=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesTh=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-TH' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAssesPr=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA-PR' and CritLevel='$AtndLevel' limit 1","AssesVal");
                        $IntAsses=get_val("select AssesVal from CtAttendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and AssesCrit='IA' and CritLevel='$AtndLevel' limit 1","AssesVal");
                    }
                    ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$count;?></td>
                        <td><? echo $EsName;?></td>
                        <? if($AtndLevel=='2')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <? }
                        elseif($AtndLevel=='3')
                        { ?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <? }
                        elseif($AtndLevel=='4')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>    
                        <?}
                        elseif($AtndLevel=='5')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <?}
                        elseif($AtndLevel=='6')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="SUB_<? echo $EsId;?>" id="SUB_<? echo $EsId;?>" value="<? echo $SubAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <?}
                        elseif($AtndLevel=='7')
                        {?>
                        <td style="text-align:center"><input type="number" size="10" name="TH_<? echo $EsId;?>" id="TH_<? echo $EsId;?>" value="<? echo $ThAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="PR_<? echo $EsId;?>" id="PR_<? echo $EsId;?>" value="<? echo $PrAttend; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_TH_<? echo $EsId;?>" id="IA_TH_<? echo $EsId;?>" value="<? echo $IntAssesTh; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_PR_<? echo $EsId;?>" id="IA_PR_<? echo $EsId;?>" value="<? echo $IntAssesPr; ?>" ></td>
                        <td style="text-align:center"><input type="number" size="10" name="IA_<? echo $EsId;?>" id="IA_<? echo $EsId;?>" value="<? echo $IntAsses; ?>" ></td>
                        <?}?>
                        <input type="hidden" name="HidEsId[]" id="HidEsId[]" value="<? echo $EsId;?>">
                    </tr>
                    <?
                }
            ?>
            </tbody>
        </table>
</body>

</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>