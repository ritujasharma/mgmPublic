<?
ini_set('max_execution_time', '30000'); //300 seconds = 5 minutes
ini_set('display_errors', 1);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','LEGAL-L','','',5,5,60,25,10,10);
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

extract($_POST);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
</tbody>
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
<html>
<head>
<style type="text/css">
table thead tr th {
    padding:08px !important;
}
table tbody td {
    font-size: 12px;
    padding:08px !important;
}
</style>
</head>
<body>
<table border='1' style="border-collapse: collapse;width:100%;">
<?
$SqlStudFMarks="select * from examforms where ExmId='$ExmId' and EfResult='F'";
    $ResStudFMarks=fexecute($SqlStudFMarks);
    while($GetStudFMarks=farray_fetch($ResStudFMarks))
    {
        extract($GetStudFMarks);
        $ArrRgNo[]=$EfRgId;
        $ArrSeatNo[]=$EfRollNo;
        $ArrAprSub[]=$EfAprEsId;
        $ArrPassSub[]=$EfPasEsId;
        $ArrEmId[]=$EfEmId;
        $ArrBrId[]=$EfStrId;
        $ArrexmClgId[]=$EfCgId;

        unset($ArrOfFailSub);
        unset($ArrOfAprEsId);
        unset($ArrOfPasEsId);
        $ArrOfAprEsId=array_filter(explode("|",$EfAprEsId));
        $ArrOfPasEsId=array_filter(explode("|",$EfPasEsId));

        foreach($ArrOfAprEsId as $SingleAprEsId)
        {
            if(!in_array($SingleAprEsId,$ArrOfPasEsId))
            {
                $ArrOfFailSub[]=$SingleAprEsId;
                if(!in_array($SingleAprEsId, $ArrOfFailSubForAllStud))
                {
                    $ArrOfFailSubForAllStud[]=$SingleAprEsId;
                }
            }
        }
        
        $PipeArrOfFailSub[]="|".implode("|",$ArrOfFailSub)."|";
    }

    foreach($ArrOfFailSubForAllStud as $SingleFailedSubAllStud)
    {
        $SqlExamSubPart="select EsId as EsPartId, EsName as EsPartName, EsThPr as EsPartThPr from ExamSub where EsParent='$SingleFailedSubAllStud' and EsType='E' and EntryStat='1'";
        $ResExamSubPart=fexecute($SqlExamSubPart);
        while($GetExamSubPart=farray_fetch($ResExamSubPart))
        {
            extract($GetExamSubPart);
            $SqlExamSubHead="select EsId as EsHeadId, EsName as EsHeadName, EsThPr as EsHeadThPr from ExamSub where EsParent='$EsPartId' and EsType='H' and EntryStat='1'";
            $ResExamSubHead=fexecute($SqlExamSubHead);
            while($GetExamSubHead=farray_fetch($ResExamSubHead))
            {
                extract($GetExamSubHead);
                $ChildEsId=GetChildEsId($EsHeadId);
                $ArrOfFEsId[]=$SingleFailedSubAllStud;
                $ArrOfFEsPartId[]=$EsPartId;
                $ArrOfFEsPartName[]=$EsPartName;
                $ArrOfFEsPartThPr[]=$EsPartThPr;
                $ArrOfFEsHeadId[]=$EsHeadId;
                $ArrOfFEsHeadName[]=$EsHeadName;
                $ArrOfFEsHeadThPr[]=$EsHeadThPr;
                $ArrOfFEsChildEsId[]=$ChildEsId;
            }
        }
    }
    ?>
    <table class="table">
        <thead>
            <th>Sr No</th>
            <th>Academic Year</th>
            <th>Name Of Examination</th>
            <th>College</th>
            <th>Faculty</th>
            <th>Course</th>
            <th>Branch</th>
            <th>Exam</th>
            <th>Subject</th>
            <th>Head</th>
            <th>Candidate Name </th>
            <th>PRN No.</th>
            <th>Seat No.</th>
            <th>Obt. Marks </th>
            <th>Total Marks</th>
        </thead>
        <tbody>

    <?
    foreach ($ArrRgNo as $key1 => $DataRg) 
    {
        //echo "<br>".$DataRg."--->".$PipeArrOfFailSub[$key1];
        unset($FinalChildEsIdForQuery);
        $ArrOfFSubjects=array_filter(explode("|",$PipeArrOfFailSub[$key1]));
        foreach($ArrOfFSubjects as $SingleFFailSubjects)
        {
            foreach($ArrOfFEsChildEsId as $IndexChildEsId => $SingleChildEsId)
            {
                if($ArrOfFEsId[$IndexChildEsId]==$SingleFFailSubjects)
                {
                    $FinalChildEsIdForQuery[]=$SingleChildEsId;
                }
            }
        } 
        $SqlStuMarksMaster="select ObtMarks, PassMarks, MaxMarks, PassFailStat, Grace, SGrace, EsId, ChildEsId from CtStuMarksMaster where ExmId='$ExmId' and ChildEsId IN ( '" . implode($FinalChildEsIdForQuery, "', '") . "' ) and RgNo='$DataRg'";
        $ResStuMarksMaster=fexecute($SqlStuMarksMaster);
        while($GetStuMarksMaster=farray_fetch($ResStuMarksMaster))
        {
            extract($GetStuMarksMaster);
            if($PassFailStat=='0')
            {
                //echo "<br>".$ChildEsId."--->".$PassFailStat;
                //echo "--->".$ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)];
                $AcdYearName=get_val("select SnYear from sessions where SnNo='$sel_session'","SnYear");
                $ExaminationName=get_val("select ExmFullName from ctdefexam where ExmId='$ExmId'","ExmFullName");
                $ClgName=get_val("select CgName from colleges where CgId='$ArrexmClgId[$key1]'","CgName");
                $BrName=get_val("select branch_name from branch where CfBrId='$ArrBrId[$key1]'","branch_name");
                $CoId=get_val("select CfCoId from branch where CfBrId='$ArrBrId[$key1]'","CfCoId");
                $CoName=get_val("select CoName from courses where CfCoId='$CoId'","CoName");
                $ExmName=get_val("select EmName from exams where EmId='$ArrEmId[$key1]'","EmName");
                $SubName=get_val("select EsName from examsub where EsId='$EsId'","EsName");

                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv, CfFcId from icrregnforms where RgNo='$DataRg' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $CfFcId=$DataQueryicrregnforms['CfFcId'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                $FacName=get_val("select FcDesc from faculty where CfFacId='$CfFcId'","FcDesc");
                $SubName=get_val("select EsName from examsub where EsId='$EsId'","EsName");
                $RollNo=get_val("select EfRollNo from examforms where EfRgId='$DataRg'","EfRollNo");

                if($ObtMarks=="-11.11")
                {
                    $ObtMarks="AB";
                }

                if(SHOW_MARKS_MODE=='INTEGER' and $ObtMarks!='AB')
                {
                    $ObtMarks=intval($ObtMarks);
                }

                if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'TH') {
                    $chlidSub = 'Theory';
                }
                else if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'PR') {
                    $chlidSub = 'Practical';
                }
                else if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'AS') {
                    $chlidSub = 'Assessment';
                }

            ?>
                <tr>
                    <td><?= ++$count; ?></td>
                    <td><?= $AcdYearName; ?></td>
                    <td><?= $ExaminationName; ?></td>
                    <td><?= $ClgName; ?></td>
                    <td><?= $FacName; ?></td>
                    <td><?= $CoName ?></td>
                    <td><?= $BrName; ?></td>
                    <td><?= $ExmName; ?></td>
                    <td><?= $SubName; ?></td>
                    <td><?= $chlidSub; ?></td>
                    <td><?= $StudName; ?></td>
                    <td><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
                    <td><?= $RollNo; ?></td>
                    <td><?= $ObtMarks; ?></td>
                    <td><?= $MaxMarks; ?></td>
                </tr>

            <?

            }
        }
    }
    ?>
</tbody>
</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>