<?
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$ZoneId=$_SESSION['ZoneId'];
$login_id=$_SESSION['login_id'];
extract($_POST);
$ChildEsId=GetChildEsId($EndOfSeq);

if($_REQUEST['spcl_value']=='FetchMarksData')
{
    if($EfRollNo!='' and $MarksObt!='' and $MarksObt>=0)
    {
        $SqlRollNoInfo="select EfId, EfRgId, EfCgId, AfId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRollNo='$EfRollNo' and EfAprEsId like '%|$EsId|%' limit 1";
        $ResRollNoInfo=fexecute($SqlRollNoInfo);
        $GetRollNoInfo=farray_fetch($ResRollNoInfo);
        extract($GetRollNoInfo);
        if($EfId!='')
        {
            $GetCenterId=get_val("select a.CgId from Colleges as a inner join Colleges as b on a.CfCgOtherCode=b.CfBhiseCode and a.EntryStat=b.EntryStat where b.CgId='$EfCgId' and a.EntryStat='1' limit 1","CgId");
        
            if($GetCenterId==$CenterId)
            {
                $GetAbsPreStat=get_val("select status from stu_exam_attendance where exm_id='$ExmId' and em_id='$EmId' and rg_no='$EfRgId' and es_id='$EsId' and child_es_id='$ChildEsId' and is_active='1' limit 1","status");
                
                if($MarksObt>=0 and $GetAbsPreStat=='1')
                {
                    $SqlChildEsIdInfo="select EsMaxMarks, EsPassMarks from ExamSub where EsId='$EndOfSeq' limit 1";
                    $ResChildEsIdInfo=fexecute($SqlChildEsIdInfo);
                    $GetChildEsIdInfo=farray_fetch($ResChildEsIdInfo);
                    extract($GetChildEsIdInfo);
                    if($MarksObt<=$EsMaxMarks)
                    {
                        $SnSrNo=GetSnSrNo($SnNo);
                        $ExmSrNo=GetExmSrNo($ExmId);
                        $CgId=$EfCgId;
                        
                        if($Marks=="AB")
                        {
                            $Marks="-11.11";
                        }

                        if($Marks=="NA")
                        {
                            $Marks="-12";
                        }

                        if($Marks=="UF")
                        {
                            $Marks="-13";
                        }
                        
                        $PassFailStat="0";
                        if($MarksObt>=$EsPassMarks)
                        {
                            $PassFailStat="1";
                        }
                        $IpsAddress=$_SESSION['IpsAddress'];
                        $ResInsCtStuMarkEntry=InsertMarks($SnNo, $SnSrNo, $ExmId, $ExmSrNo, $EmId, $EsId, $ChildEsId, $ChildSeq, $EfCgId, $EfRgId, $AfId, $EfId, $MarksObt, $EsPassMarks, $EsMaxMarks, $Grace, $PassFailStat, $login_id, $TimeStamp, $ThfMarks, $IsReval, 'Y', 'N', $IpsAddress, $MacAddress);
                        //$GroupMasters=GroupDetails($SnNo,$ExmId,$ExmSrNo,$EmId);
                        $ArrayOfSubIntExtId=SubjectIntExtId($EmId,'E');
                        MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$EsId,$EndOfSeq,$ChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$TimeStamp,'',$GroupMasters,'I',$ArrayOfSubIntExtId);

                        ?>
                        <script>
                            $("#MarksObt").val("");
                            $("#EfRollNo").val("");
                            ajax_combo3("ZoneMarksEntrySave.php","#ZoneLvlMarksEntry","#ShowMarksData","",".body_overlay","ShowMarksDataList")
                        </script>
                        <?php
                        if($ResInsCtStuMarkEntry)
                        {
                            new_alert('fa fa-check', 'SUCCESS', 'Marks Details Saved Successfully...!', 'Green', 'close');
                            exit();
                        }
                        else {
                            new_alert('fa fa-warning', 'WARNING', 'Failed To Save Mark Details...!', 'Red', 'close');
                            exit();
                        }
                    }
                    else
                    {
                        echo "<font style='color:red;'><h5><center>Obtained Marks Should Be Less Than Total Marks...!</center></h5></font>";
                    }
                }
                elseif($GetAbsPreStat!='1' and $GetAbsPreStat!='')
                {
                    echo "<font style='color:red;'><h5><center>Roll No. Marked As Absent / Expelled From Examination...!</center></h5></font>";
                }
                else
                {
                    echo "<font style='color:red;'><h5><center>Roll No. Is Not Marked As Present From Center Login...!</center></h5></font>";
                }
            }
            else
            {
                echo "<font style='color:red;'><h5><center>Roll No. Enterred Does Not Belongs To This Center...!</center></h5></font>";
            }
        }
        else 
        {
            echo "<font style='color:red;'><h5><center>Invalid Roll No Entered...!</center></h5></font>";
        }
    }
    elseif($MarksObt<0)
    {
        echo "<font style='color:red;'><h5><center>Marks Obtained Should Be Positive...!</center></h5></font>";
    }
    else 
    {
        echo "<font style='color:red;'><h5><center>Candidate Roll No / Marks Obtained Should Not Be Blank...!</center></h5></font>";
    }
}
elseif($_REQUEST['spcl_value']=='ShowMarksDataList')
{
    include("ZoneMarksEntryTbl.php");
}
?>