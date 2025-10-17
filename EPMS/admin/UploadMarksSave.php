<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
extract($_POST);
extract($_FILES);

$ShowStudListFunc='ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    
    $SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdSubject","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_subject","SelPart"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
    foreach($ArrHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdPart","",".body_overlay","Subject")');
}

if($_REQUEST['spcl_value']=='Subject')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$sel_subject' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $sel_subject=="")
    {
        ?><script>
            $(".abc").hide();
            $("#TdPart").hide();
            <?if($CfEndOfSub=='Y' and $sel_subject!=""){?>
                $("#EndOfSeq").val("<?echo $sel_subject;?>");
                ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdPart","TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>$(".abc").hide(); $("#TdPart").show();</script><?
        SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdHead","",".body_overlay","Part")');
    }
}

if($_REQUEST['spcl_value']=='Part')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPart' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPart=="")
    {
        ?><script>
            $(".abc").hide();
            <?if($CfEndOfSub=='Y' and $SelPart!=""){?>
                $("#EndOfSeq").val("<?echo $SelPart;?>");
                ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdHead","TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>$(".abc").hide(); $("#TdHead").show();</script><?
        SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdPaper","",".body_overlay","Head")');
    }
}

if($_REQUEST['spcl_value']=='Head')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelHead' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelHead=="")
    {
        ?><script>
            $(".abc").hide();
            <?if($CfEndOfSub=='Y' and $SelHead!=""){?>
                $("#EndOfSeq").val("<?echo $SelHead;?>");
                ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdPaper","TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>$(".abc").hide(); $("#TdPaper").show();</script><?
        SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdSection","",".body_overlay","Paper")');
    }
}

if($_REQUEST['spcl_value']=='Paper')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelPaper' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelPaper=="")
    {
        ?><script>
            $(".abc").hide();
            <?if($CfEndOfSub=='Y' and $SelPaper!=""){?>
                $("#EndOfSeq").val("<?echo $SelPaper;?>");
                ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdSection","TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        $ArrHide=["TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
        ?><script>$(".abc").hide(); $("#TdSection").show();</script><?
        SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#TdSubSection","",".body_overlay","Section")');
    }
}

if($_REQUEST['spcl_value']=='Section')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelSection' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelSection=="")
    {
        ?><script>
            $(".abc").hide();
            
            <?if($CfEndOfSub=='Y' and $SelSection!=""){?>
                $("#EndOfSeq").val("<?echo $SelSection;?>");
                ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList");
            <?}?>
        </script><?
        $ArrHide=["TdSubSection"];
        foreach($ArrHide as $Element)
        {
            ?><script>$("#<?echo $Element;?>").hide();</script><?
        }
    }
    else
    {
        ?><script>$(".abc").hide(); $("#TdSubSection").show();</script><?
        SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("UploadMarksSave.php","#UploadMarks","#StudentMarksList","",".body_overlay","ShowStudList")');
    }
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    $CfEndOfSub=get_val("select CfEndOfSub from ExamSub where EsId='$SelSection' limit 1","CfEndOfSub");
    if($CfEndOfSub=='Y' || $SelSubSection!="")
    {
        ?><script>
            $("#EndOfSeq").val("<?echo $SelSubSection;?>");
        </script><?
    }
    ?><script>$(".abc").hide();</script><?
    if($sel_subject!=""){
        ?><script>$(".abc").show();</script><?
    }

    require("UploadMarksTbl.php");
}

if($_REQUEST['spcl_value']=='SaveMarks')
{
    ?><script>$(".abc").show();</script><?
    $name = $_FILES['stud_data_csv']['name'];
	$ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
	$type = $_FILES['stud_data_csv']['type'];
	$tmpName = $_FILES['stud_data_csv']['tmp_name'];
	if($ext === 'csv')
	{
        $file_data = fopen($tmpName, 'r');  
        while($row = fgetcsv($file_data))  
        {  
            $num = count($row);
            $i=0;
            unset($data_array); 
            for ($c=0; $c < $num; $c++) 
            {
                $data_array[]=$row[$c];
            }
            $Bracode=$data_array[0];
            $Marks=$data_array[1];
            
            $ArrayOfStudInfo=decode($Bracode); //function from BarcodeFunctions.php

            $Lisence=$ArrayOfStudInfo[0]; //license key for CheckApp use only
            $ExmInfo=$ArrayOfStudInfo[1]; //Examination Info Short Key from CtStuMarkMaster Table
            $FormNo=$ArrayOfStudInfo[2]; //Student Form No from icrregnforms table
            $PlTmplt=$ArrayOfStudInfo[3]; //PL Template Id for CheckApp use only

            $SqlCheckMarkMaster="select SnNo, SnSrNo, ExmId, ExmSrNo, EmId, EsId, ChildEsId from CtStuMarkMaster where MarksId='$ExmInfo' limit 1";
            $ResCheckMarkMaster=fexecute($SqlCheckMarkMaster);
            $DataCheckMarkMaster=farray_fetch($ResCheckMarkMaster);
            extract($DataCheckMarkMaster);

            $ArrayChildEsId=array_filter(explode('|',$ChildEsId));
            $Index=sizeof($ArrayChildEsId);
            $EndOfSeq=$ArrayChildEsId[$Index];

            $SqlStudDetails="select EfCgId, AfId, EfId, EfRollNo, EfRgId from ExamForms where EfFormNo='$FormNo' and SnNo='$SnNo' and ExmId='$ExmId' limit 1";
            $ResStudDetails=fexecute($SqlStudDetails);
            $DataStudDetails=farray_fetch($ResStudDetails);
            extract($DataStudDetails);
            
            //optimize to single query
            $SqlExamMaster="select EsPassMarks, EsMaxMarks, EsConfig from ExamSub where EsId='$EndOfSeq' limit 1";
            $ResExamMaster=fexecute($SqlExamMaster);
            $DataExamMaster=farray_fetch($ResExamMaster);
            extract($DataExamMaster);
            $DecodedEsConfig=json_decode($EsConfig);
            $DontMarkFailIfAbsent=$DecodedEsConfig[0]->DontMarkFailIfAbsent;

            if($DontMarkFailIfAbsent==1 and $Marks=='AB'){ $Marks="0"; }
            
            if($Marks=="AB")
			{
				$Marks="-11.11";
            }

            if($Marks=="NA")
			{
				$Marks="-12";
            }
            
            if(PARAM_CONFIG_MODE=='MUHS' and $EsPassMarks>0)
            {
                $Marks=round($Marks);
            }
            
            if($EsMaxMarks<$Marks)
            {
                $InvalidEntry='True';
            }
            else
            {
                if($EsPassMarks>$Marks) { $PassFailStat='0'; }
                else { $PassFailStat='1'; }
                $SqlInsertMarks="insert into `CtStuMarkEntry` (`MarksId`, `CgId`, `AfId`, `EfId`, `Marks`, `PassFailStat`, `EvalType`, `EntryFlag`, `EntryUser`, `EntryTime`) 
                VALUES ('$ExmInfo', '$EfCgId', '$AfId', '$EfId', '$Marks', '$PassFailStat', '$EvalType', 'E', '-2', '$CurrentTime')";
                $ResInsertMarks=fexecute($SqlInsertMarks);

				//Function To Insert Student Marks...
				$ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $Marks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, '-2', $TimeStamp, $ThfMarks, $IsReval, 'Y', 'N');
				
                /* $InsCtStuMarksMaster="insert into `CtStuMarksMaster`(`SnNo`, `SnSrNo`, `ExmId`, `ExmSrNo`, `EmId`, `EsId`, `ChildEsId`, `ChildSeq`, `CgId`, `AfId`, `EfId`, `ObtMarks`, `PassMarks`, `MaxMarks`, `Grace`, `PassFailStat`, `EntryFlag`, `EntryUser`, `EntryTime`) VALUES 
                ('$SnNo','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$EsId','$ChildEsId','$ChildSeq','$EfCgId', '$AfId','$EfId','$Marks','$EsPassMarks','$EsMaxMarks','$Grace','$PassFailStat','E', '-2', '$TimeStamp')";
                $ResInsCtStuMarkEntry=fexecute($InsCtStuMarksMaster); */

                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime);
            }
        }
    }

    echo "<font color='green'>Marks Data Uploaded Successfully...!</font>";
}
?>