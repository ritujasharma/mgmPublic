<?php
session_start();
$LoginId=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>$("#BtnPrint").hide();</script>
<script>$("#BtnUpload").hide();</script>
<?php
if($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#SaveMsg","",".body_overlay","ExamName")','','1');
}
elseif($_GET['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty", "sel_level", "sel_course", "sel_branch", "EmId", "AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId", "AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_course("and CfFcId='$sel_faculty'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdBranch","",".body_overlay","Course")','','','','1');
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId", "AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element){ ?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId", "AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element){?><script>$("#<?php echo $Element;?>").val("");</script><?php }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdSubDetails","",".body_overlay","Exam")','','','','1'); 
}
elseif($_GET['spcl_value']=='Exam')
{
    $SqlExmSubExt="select EsId as ExtEsId from ExamSub where EsEmId=$EmId and EsThPr='EX' and EsType='E' and EntryStat=1";
    $ResExmSubExt=fexecute($SqlExmSubExt);
    while($GetExmSubExt=farray_fetch($ResExmSubExt))
    {
        extract($GetExmSubExt);
        $SqlExmSubTh="select EsId as ThEsId from ExamSub where EsEmId=$EmId and EsThPr='TH' and EsParent=$ExtEsId and EntryStat=1";
        $ResExmSubTh=fexecute($SqlExmSubTh);
        while($GetExmSubTh=farray_fetch($ResExmSubTh))
        {
            extract($GetExmSubTh);
            $ArrOfThEsId[]=$ThEsId;
        }
    }

    $ArrBlank=["AnsChildEsId","Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php } ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#CapMarks","",".body_overlay","FlushExaminer");' style="margin-top:5px;">
        <option value="">Select</option>
        <?php
        echo $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns=1 and EntryStat='1'";
        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
        {
            extract($GetExamSubIsAns);
            $SingleChildEsId=GetChildEsId($EsId);
            foreach($ArrOfThEsId as $SingleThEsId)
            {
                if(strpos($SingleChildEsId,"|".$SingleThEsId."|")!==false)
                {
                    $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                    ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
                }
            }
        } 
        ?>
    </select>
    <?php
}
elseif($_GET['spcl_value']=='FlushExaminer')
{
    $ArrBlank=["Exminr"];
    foreach($ArrBlank as $Element) {?><script>$("#<?php echo $Element;?>").val("");</script><?php }
}
elseif($_GET['spcl_value']=='SubjectDetails' and $Exminr!='')
{
    ?>
        <script>$("#BtnPrint").show();</script>
        <script>$("#BtnUpload").show();</script>
    <?php
}
elseif($_GET['spcl_value']=='UploadMarks' and $Exminr!='')
{
    ?>
        <script>$("#BtnPrint").show();</script>
        <script>$("#BtnUpload").show();</script>
    <?php
    //subject master
    $ChildEsId=$AnsChildEsId;
    $ExplodeAnsChildEsId=array_filter(explode("|",$AnsChildEsId));
    $EsId=$EsPSubId=$ExplodeAnsChildEsId[1];
    $EndOfSeq=$ExplodeAnsChildEsId[sizeof($ExplodeAnsChildEsId)];
    $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($AnsChildEsId,'','1'));

    $SqlExamMaster="select EmVal, EmValDev from Exams where EmId=$EmId and EntryStat=1 limit 1";
    $ResExamMaster=fexecute($SqlExamMaster);
    $GetExamMaster=farray_fetch($ResExamMaster);
    extract($GetExamMaster);

    $SqlEndOfSeq="select EsPassMarks, EsMaxMarks from ExamSub where EsId=$EndOfSeq and EntryStat=1 limit 1";
    $ResEndOfSeq=fexecute($SqlEndOfSeq);
    $GetEmdOfSeq=farray_fetch($ResEndOfSeq);
    extract($GetEmdOfSeq);

    $SnNo=$sel_session;
    $IpsAddress=$_SESSION['IpsAddress'];
    $MacAddress=$_SESSION['MacAddress'];
    $ExmSrNo=GetExmSrNo($ExmId);
    $SnSrNo=GetSnSrNo($SnNo);
    $GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
    $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
    $UploadEvalType="E".$Exminr;
    $path="../"."DataUpload"."/".$upload_date;
    $name = $_FILES['stud_data_csv']['name'];
    $ext = strtolower(end(explode('.', $_FILES['stud_data_csv']['name'])));
    $type = $_FILES['stud_data_csv']['type'];
    $tmpName = $_FILES['stud_data_csv']['tmp_name'];

    if($ext==='csv')
    {
        $row=1;
        $file_data = fopen($tmpName, 'r'); 
        while($column = fgetcsv($file_data))  
        {
            $ChkVarPrNo[]=$column[1];
            $Examiner=$column[3];
            if($Examiner!=$UploadEvalType)
            {
                echo "<font color='red'>Examiner Mismatch Found...!</font>";
                die();
            }
        }

        if(sizeof($ChkVarPrNo)>30000)
        {
            echo "<font color='red'>Only 30000 Student Marks Can Be Uploaded At A Time</font>";
            die();
        }

        $SqlStudDetails="select EfCgId, AfId, EfId, EfRollNo, EfRgId from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfRgId IN ( '" . implode($ChkVarPrNo, "', '") . "' )";
        $ResStudDetails=fexecute($SqlStudDetails);
        while($DataStudDetails=farray_fetch($ResStudDetails))
        {
            extract($DataStudDetails);
            $ArrOfEfCgId[$EfRgId]=$EfCgId;
            $ArrOfAfId[$EfRgId]=$AfId;
            $ArrOfEfId[$EfRgId]=$EfId;
            $ArrOfEfRollNo[$EfRgId]=$EfRollNo;
        }

        $MarksId=get_val("select MarksId from CtStuMarkMaster where ExmId=$ExmId and EmId=$EmId and ChildEsId='$ChildEsId' and MaxMarks=$EsMaxMarks","MarksId");
        
        $file_data = fopen($tmpName, 'r'); 
        while($column = fgetcsv($file_data))  
        {   
            $VarSrNo=$column[0];
            $EfRgId=$VarPrNo=$column[1];
            $VarRoll=$column[2];
            $Examiner=$column[3];
            $VarMark=$column[4];
            
            if($VarMark=='AB'){ $VarMark='-11.11'; $InsideLoop='True';}
            elseif($VarMark=='NA'){ $VarMark='-12'; $InsideLoop='True'; }
            elseif($VarMark=='UF'){ $VarMark='-13'; $InsideLoop='True'; }

            if($VarPrNo!='' and $VarRoll!='' and $VarMark!='')
            {
                $EfCgId=$ArrOfEfCgId[$VarPrNo];
                $AfId=$ArrOfAfId[$VarPrNo];
                $EfId=$ArrOfEfId[$VarPrNo];
                $EfRollNo=$ArrOfEfRollNo[$VarPrNo];

                if($EfRollNo!=$VarRoll)
                {
                    echo "<br>Pr No : ".$EfRgId."--->"."Invalid Seat No.";
                }
                elseif($EsMaxMarks<$VarMark and $VarMark>=0)
                {
                    echo "<br>Pr No : ".$EfRgId."--->"."Marks_Obtained_Should_Be_Less_Than_".$EsMaxMarks;
                }
                elseif($Marks<0 and $InsideLoop!='True')
                {
                    echo "<br>Pr No : ".$EfRgId."--->"."Marks_Obtained_Should_Be_Greater_Than_Zero";
                }
                else
                {
                    if($EsPassMarks>0 and PARAM_CONFIG_MODE=='MUHS'){ $Marks=round($VarMark); }
                    if($EsPassMarks>$VarMark) { $PassFailStat='0'; }
                    else { $PassFailStat='1'; }
                    
                    $MarksObt=$VarMark;
                    if($EsPassMarks>$MarksObt) { $PassFailStat='0'; }
                    else { $PassFailStat='1'; }

                    $SqlCtStuMarkEntry="update `CtStuMarkEntry` set Marks=$MarksObt, PassFailStat=$PassFailStat, EntryTime='$CurrentTime', EntryUser=$LoginId, EntryFlag='E' where MarksId=$MarksId and RgNo='$EfRgId' and EfId='$EfId' and AfId='$AfId' and EvalType='$UploadEvalType' limit 1";
                    $ResSqlCtStuMarkEntry=fexecute($SqlCtStuMarkEntry);
    
                    $FinalMarks=RunEvaluationCriteria($EmVal,$EmValDev,$EsPassMarks,$EsMaxMarks,$MarksId,$AfId,$EfId);
                    if($FinalMarks!='NAN')
                    {
                        //Function To Insert Student Marks...
                        $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, 'BULK', $EfCgId, $EfRgId, $AfId, $EfId, $FinalMarks, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $LoginId, $CurrentTime,'','','Y','N',$IpsAddress,$MacAddress);
                        MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,$LoginId,$GroupMasters,'I',$ArrayOfSubIntExtId);
                        echo "<br>Pr No : ".$EfRgId."--->"."Marks_Uploaded_Successfully";
                    }
                }
            }
        }
    }
    elseif($ext!='csv')
    {
        new_alert('fa fa-warning', 'Warning', "Please Upload CSV File Only...!", 'Red', 'close','','','','');
        exit();
    }
}
?>