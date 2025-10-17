<!-- QPaperSchmAssignSave.php -->
<?php
$ShowPagination=1;
date_default_timezone_set('Asia/Kolkata');
$RealProcessTime=date('Y-m-d h:i:sa');

require_once("../shared/shared_files.php");
extract($_POST);
$SpecialVal = $_REQUEST['spcl_value'];
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
//$ShowStudListFunc='ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdCollege","",".body_overlay","Course1")';
// if($_SESSION['CgId']!="")
// {
//     $ShowStudListFunc='ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdBranch","",".body_overlay","Course2")';
// }

if($SpecialVal=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
   
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdFaculty","",".body_overlay","ExamName")','','1');
    exit();
}
elseif($SpecialVal=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($SpecialVal=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ShowStudListFunc = 'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdBranch","",".body_overlay","Course2")';
    // select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($SpecialVal=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdBranch","",".body_overlay","Course2")','1');
}
elseif($SpecialVal=='Course2')
{
    $ArrBlank=["sel_branch","EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($SpecialVal=='Branch')
{
    $ArrBlank=["EmId","AnsChildEsId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    //select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdSubject","",".body_overlay","Exam")','','','','1');
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","Exam")','','','','1');
}
elseif($SpecialVal=='Exam')
{
    ?>
    <script>
        $("#SubjectList").show();
    </script>
    <?php
    ?>
    <script>
    ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","showTable")</script>
    <?php
}
elseif($SpecialVal=="save_scheme")
{
    // table = OeAsgnSchm
	$HtmlEleArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
	foreach($HtmlEleArray as $HtmlElement)
	{
		if($$HtmlElement=='' and $SaveData!='False')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select All Fields...!', 'Red', 'close');
			exit;
		}
	}
	// echo "<pre>"; 
    // print_r($_POST); 
    // print_r($_FILES); 
    // exit;
    $SelectedScheme = array_filter($sel_scheme);
    $CheckSelectedScheme = sizeof($SelectedScheme);
    if($CheckSelectedScheme=='')
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Scheme To Assign...!', 'Red', 'close');
        ?>
        <script>
        ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","showTable")</script>
        <?php
    }
    
    $QPPath="../uploads/OAE_SCAN_COPY/";
    if(!file_exists($QPPath))
    {
        mkdir($QPPath, 0777);
    }

    foreach ($SelectedScheme as $IndexSchm => $SchemeId) 
    {
        $SubjectPipe = $ArrFLSub[$IndexSchm];
        $SubjectPipe = explode('_',$SubjectPipe);
        $ParentEsId = $SubjectPipe[0];
        $EndEsId = $SubjectPipe[1];

        // File Upload
        // Question paper
        $ElementNameQp = "uploadQp_".$ParentEsId."_".$EndEsId;
        echo "<br>QP -> ".$FileNameQp = $_FILES[$ElementNameQp]['name'];
        $TempFileNameQp=$_FILES[$ElementNameQp]['tmp_name'];
        // Solution paper
        $ElementNameSp = "uploadSp_".$ParentEsId."_".$EndEsId;
        echo "<br>sP -> ".$FileNameSp = $_FILES[$ElementNameSp]['name'];
        $TempFileNameSp=$_FILES[$ElementNameSp]['tmp_name'];
        
        $ChkDup=get_val("SELECT Id from " . TABLE_ASSIGN_SCHEME . " where SnNo='$sel_session' and ExmId = '$ExmId' and EmId='$EmId' and EsId='$ParentEsId' and EndEsId = '$EndEsId' and EntryStat = 1 limit 1","Id");
        
        if($ChkDup=='')
        {
            $SqlScheme="INSERT INTO " . TABLE_ASSIGN_SCHEME . " (`SnNo`, `ExmId`, `EmId`, `EsId`, `SchemeId`, `EndEsId`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$ExmId', '$EmId', '$ParentEsId', '$SchemeId', '$EndEsId', 1, '$login_id', '$RealProcessTime')";
            $ResScheme=fexecute($SqlScheme);
            $LasterInsertedId = $conn->insert_id;

            // File Upload
            if ($ResScheme)
            {
                $SpFileName = ""; $QpFileName = "";
                if (!empty($FileNameSp))
                {
                    $SpExt = pathinfo($FileNameSp, PATHINFO_EXTENSION);
                    $SpFileName = "S_" . $LasterInsertedId . ".".$SpExt;
                }
                if (!empty($FileNameQp))
                {
                    $QpExt = pathinfo($FileNameQp, PATHINFO_EXTENSION);
                    $QpFileName = "Q_" . $LasterInsertedId . ".".$QpExt;
                }
                $SqlUpdate="UPDATE ". TABLE_ASSIGN_SCHEME ." set QpScan='$QpFileName', SolScan = '$SpFileName' where Id='$LasterInsertedId'";
                $ResUpdate=fexecute($SqlUpdate);
                if($ResUpdate)
                {
                    if (!empty($TempFileNameQp)) 
                    {
                        move_uploaded_file($TempFileNameQp, $QPPath.$QpFileName);
                    }
                    if (!empty($TempFileNameSp)) 
                    {
                        move_uploaded_file($TempFileNameSp, $QPPath.$SpFileName);
                    }
                }
            }
            // File upload end
        }
        else 
        {
            // File Upload
            $UpdateSp = ""; $UpdateQp = "";
            if (!empty($FileNameSp))
            {
                $SpExt = pathinfo($FileNameSp, PATHINFO_EXTENSION);
                $SpFileName = "S_" . $ChkDup . ".".$SpExt;
                $UpdateSp = " , SolScan = '$SpFileName'";	
            }
            if (!empty($FileNameQp))
            {
                $QpExt = pathinfo($FileNameQp, PATHINFO_EXTENSION);
                $QpFileName = "Q_" . $ChkDup . ".".$QpExt;
                $UpdateQp = " , QpScan='$QpFileName'";
            }
            // File upload end
            
            $UpdateScheme = "UPDATE " . TABLE_ASSIGN_SCHEME . " SET SchemeId = '$SchemeId' $UpdateSp $UpdateQp where Id='$ChkDup' LIMIT 1";
            $ResUpdateScheme=fexecute($UpdateScheme);
            if ($ResUpdateScheme) 
            {
                if (!empty($TempFileNameQp))
                {
                    move_uploaded_file($TempFileNameQp, $QPPath.$QpFileName);
                }
                if (!empty($TempFileNameSp))
                {
                    move_uploaded_file($TempFileNameSp, $QPPath.$SpFileName);
                }
            }
        }
    }
    
    if ($ResScheme OR $ResUpdateScheme) 
    {
        new_alert('fa fa-check', 'SUCCESS',"Question Paper Schema Assigned Successfully...!", 'Green', 'close');
        ?>
        <script>
        ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","showTable")</script>
        <?php
    }
}
elseif($SpecialVal=="DeleteAssignedQp")
{
    $DeleteId = $_REQUEST['del_id'];
    $DelAssignedQp = "UPDATE ". TABLE_ASSIGN_SCHEME ." set EntryStat=0 where Id='$DeleteId'";
    $ResDelAssignedQp=fexecute($DelAssignedQp);
    if ($ResDelAssignedQp) 
    {
        new_alert('fa fa-check', 'SUCCESS',"Question Paper Schema Deleted Successfully...!", 'red', 'close');
    }
    else 
    {
        new_alert('fa fa-warning', 'Warning', "Unable To Delete Question Paper Schema...!", 'Red', 'close');
    }
    ?>
    <script>
    ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#SubjectList","",".body_overlay","showTable")</script>
    <?php
}
elseif($SpecialVal=="showTable")
{
    include("QPaperSchmAssignTbl.php");
    exit;
}
elseif ($SpecialVal == 'ChkFile')
{
    // print_r($_FILES);
    $ArrAllowedFile = array('pdf');
    $ArrFileExtForMsg = ['PDF'];
    $SubjectPipe = $_REQUEST['file'];
    $FileUploadValue = $_REQUEST['fileType']; // Qpaper or Solution paper
    if ($FileUploadValue == 'uploadQp') 
    {
        $Class = ".Qp_".$SubjectPipe;
        $UnsetVal = "uploadQp_".$SubjectPipe;
        $AlertMsg = "Question Paper";
    }
    if ($FileUploadValue == 'uploadSp') 
    {
        $Class = ".Sp_".$SubjectPipe;
        $UnsetVal = "uploadSp_".$SubjectPipe;
        $AlertMsg = "Solution Set";
    }
    $ElementName = $FileUploadValue."_".$SubjectPipe;
    $FileName = $_FILES[$ElementName]['name'];
    $TempFileName=$_FILES[$ElementName]['tmp_name'];
    $MimeType = ChkFileExt($TempFileName,$ArrAllowedFile);
    
    if (!empty($FileName) and $MimeType != '1')
    {
        $ErrMsg = "Please Upload Valid ".$AlertMsg.",<br>Only <b>".implode(',',$ArrFileExtForMsg)."</b> Files Are Allowed...!";
        new_alert('fa fa-check', 'SUCCESS',$ErrMsg, 'red', 'close');
        ?>
        <script>
        $("<?php echo $Class; ?>").css("background", "red");
        $('input[name="<?echo $UnsetVal; ?>"]').val("");
        </script>
        <?php
        exit;	
    }
    else 
    {
        ?>
        <script>
            $("<?echo $Class; ?>").css('background','#2aabd2');
        </script>
        <?php
        exit;
    }
}
?>