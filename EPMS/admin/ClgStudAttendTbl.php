<?php
session_start();
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");

extract($_POST);
$CgId=$_SESSION['CgId'];
if($_SESSION['CgId']==""){ $CgId=$sel_college; }

$CurrentPg='ClgStudAttendSave.php';
if(in_array($CurrentPg,$CondPhpArrr))
{
    $ExmSrNo=GetExmSrNo($ExmId);
    $Key=array_search($CurrentPg,$CondPhpArrr);
    $CondId=$CondIdsArrr[$Key];
    $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
}

if(SESSION_CALENDAR=="True")
{
    DataEntryStat($ExmId, $EmId, "8", $CurrentDate, $ExtraParam, "0", "Attendance Entry Date Is Closed...!");
}

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);

$CritLevel=get_val("select CritLevel from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' order by AtndId desc limit 1","CritLevel");

if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
{
    $SubAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='SUB' order by ExmSrNo desc limit 1","AssesVal");
    $ColSpan="4";
}
elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
{
    $ThAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='TH' order by ExmSrNo desc limit 1","AssesVal");
    $PrAssesVal=get_val("select AssesVal from CtAttendMaster where SnSrNo<='$SnSrNo' and ExmSrNo<='$ExmSrNo' and EsId='$sel_subject' and AssesCrit='PR' order by ExmSrNo desc limit 1","AssesVal");
    $ColSpan="5";
}
else
{
    $ColSpan="3";
}

if ($IsExcel == 'yes') 
{
    $TableStyle = " border='1'";
    $SnName=GetSnName($sel_session);
    $SnSrNo=GetSnSrNo($sel_session);
    $ExmSrNo=GetExmSrNo($ExmId);
    $ExmName=GetExmName($ExmId);
    $EmName=GetEmName($EmId);
    $FacName=GetMasterName('Faculty',$sel_faculty);
    $CoName=GetMasterName("Courses",$sel_course);
    $BrName=GetMasterName("branch",$sel_branch);
    $CgName=GetMasterName("Colleges",$sel_college);
    if($sel_subject!="")
    {
        $SubjectName=GetMasterName("ExamSub",$sel_subject);
    }
    $HeaderColspan=9;
    ?>
    <table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87); width:100%;">
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $SnName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Subject : <? echo $SubjectName; ?></th></tr>
        <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
    </table>
    <?php
    // For Roll number
    $SqlBarcodeSheet="SELECT b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b where  a.ExmId='$ExmId' and b.ExmId='$ExmId' and b.EfCgId='$CgId' and a.WrkFlwId='$WrkFlwId' and b.EfAprEsId like '%|$sel_subject|%' and a.ElgStat = 1 and a.AfId=b.AfId";
    $ResBarcodeSheet=fexecute($SqlBarcodeSheet);
    while($DataBarcodeSheet=farray_fetch($ResBarcodeSheet))
    {
        $RgNo = $DataBarcodeSheet['EfRgId'];
        $RollNo = $DataBarcodeSheet['EfRollNo'];
        $FormNo = $DataBarcodeSheet['EfFormNo'];
        $ArrRollNo[$RgNo] = $RollNo;
        // $ArrFormNo[$RgNo] = $FormNo;
    }
}
else
{
    $TableStyle = " id='myTable' class='table table-hover'";
}
?>
<table <?php echo $TableStyle; ?>>
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">PR No.</th>
            <th>Student Name</th>
            <?php
            if($IsExcel == 'yes')
            {
                ?>
                <th style="text-align:center">Roll No</th>
                <th style="text-align:center">Unique Key</th>
                <th style="text-align:center">Unique Key 1</th>
                <?php
            }
            if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
            {
                if($IsExcel == 'yes')
                {
                    ?>
                    <th style="text-align:center">Subject Attendance</th>
                    <th>Student Attendance  ( <span style="color:red;"><?echo "Min. ".$SubAssesVal;?>%</span> )</th>
                    <?php
                }
                else
                {
                    ?>
                    <th style="text-align:center">
                        Subject Attendance ( <span style="color:red;"><?echo "Min. ".$SubAssesVal;?>%</span> )<br>
                    </th>
                    <?php
                }
            }
            elseif($CritLevel=="3" or $CritLevel=="4"  or $CritLevel=="7")
            {
                if($IsExcel == 'yes')
                {
                    ?>
                    <th>Theory Attendance Criteria</th>
                    <th>Student Theory Attendance ( <span style="color:red;"><?echo "Min. ".$ThAssesVal;?>%</span> )</th>
                    <?php
                }
                else 
                {
                    ?>
                    <th style="text-align:center">
                        Theory Attendance ( <span style="color:red;"><?echo "Min. ".$ThAssesVal;?>%</span> )<br>
                    </th>
                    <?php
                }
                if($IsExcel == 'yes')
                {
                    ?>
                    <th> Practical Attendance Criteria</th>
                    <th> Student Practical Attendance ( <span style="color:red;"><?echo "Min. ".$PrAssesVal;?>%</span> )</th>
                    <?php
                }
                else 
                {
                    ?>
                    <th style="text-align:center">
                        Practical Attendance ( <span style="color:red;"><?echo "Min. ".$PrAssesVal;?>%</span> )<br>
                    </th>
                    <?php
                }
            }
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if($_SESSION['CgId']=="")
            {
                $CgId=$sel_college;
            }
            
            $sql="select AfId, RgNo, SnNo AS WrkFlwSn from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId!=0 and Extra1 like '%|$sel_subject|%' and ElgStat = 1 order by RgNo";
            
            if ($IsExcel != 'yes') 
            {
                $perPage = new PerPage("50");
                $paginationlink = "ClgStudAttendTbl.php?page=";
                $formid='#StudAttend';
                $responseid='#StudentAttendList';
                $loaderclass='.body_overlay';
                $page = 1;
                if(!empty($_REQUEST["page"])) {
                $page = $_REQUEST["page"];
                }
                $start = ($page-1)*$perPage->perpage;
                if($start < 0) { $start = 0; }
                else{ $count = $count+$start; }
                $Query =  $sql . " limit " . $start . "," . $perPage->perpage;
                $Result  = mysqli_query($conn,$sql);
                $rowcount=mysqli_num_rows($Result);
            }

            if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
                $NameColumns="FullName";
            }
			elseif(PARAM_CONFIG_MODE=='MGM')
			{
				$NameColumns="Name";
			}
			else
			{
				$NameColumns="concat(Name,' ',Father,' ',CfLastName)";
			}

           $Queryicrregnforms="select $NameColumns as FullName, CfIsProv, RgNo, FormNo from icrregnforms where RgNo IN (select RgNo from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$CgId' and AfId!=0 and Extra1 like '%|$sel_subject|%' and ElgStat = 1) and CfCoId='$sel_course'";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            while($DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms))
            {
				$AtndRgNo=$DataQueryicrregnforms['RgNo'];
                $ArrRgNo[]=$DataQueryicrregnforms['RgNo'];
                $ArrStudName[$AtndRgNo]=$DataQueryicrregnforms['FullName'];
                $ArrIsProv[]=$DataQueryicrregnforms['CfIsProv'];
                $ArrFormNo[$AtndRgNo] = $DataQueryicrregnforms['FormNo'];
            }
            if ($IsExcel != 'yes') 
            {
                ?><script> $("#rowcount").val('<? echo $rowcount; ?>'); </script><?php
                $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
                $res=fexecute($Query);
            }
            else 
            {
                $res=fexecute($sql);
            }
            
            // $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
                if($IsExcel == 'yes')
                {
                    // Roll Number & form number
                    $EfRollNo = $ArrRollNo[$RgNo];
                    $EfFormNo = $ArrFormNo[$RgNo];

                    $SessionNo = $WrkFlwSn;
                    $AdmformId = $AfId;
                    //Unique key 1
                    $Key=encode('0', $WrkFlwId, $EfFormNo, $ExmId).'|'.encode('0', $EmId, $SessionNo, $AdmformId);
                }

                $ArrAttendPatchRgNo[]=$RgNo;
                $ArrAttendPatchAfId[]=$AfId;

                $PROV_PRN_IDENTIFIER='';
                $IndexOfRgNo=array_search($RgNo,$ArrRgNo);
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $ArrIsProv[$IndexOfRgNo]=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }
                ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td style="text-align:center"><?echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
                    <!-- <td><? //echo $ArrStudName[$RgNo];//?></td> change the code with below for Student name are not showing 29-01-2025 -->
                    <td><? echo $ArrStudName[trim($RgNo)];?></td>
                    <?
                    if($IsExcel == 'yes')
                    {
                        ?>
                            <td style="text-align:center"><?echo $EfRollNo;?></td>
                            <td style="text-align:center"><?echo $sel_subject;?></td>
                            <td style="text-align:center;mso-number-format:'@';"><?echo $Key;?></td>
                        <?php
                    }
                    if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
                    {
                        if ($IsExcel != 'yes') 
                        {
                            ?>
                            <td style="text-align:center">
                                <input class="CheckT AllSubT" type="textbox" size="10" name="SUB_<? echo $AfId;?>" id="SUB_<?echo $AfId;?>" value="<? echo $SubAttend; ?>" <?echo $SubRead;?> /> <input onclick="return OnCheck(this.id,'SUB_<?echo $AfId;?>')" class="Check AllSub" type="checkbox" name="CbSUB_<?echo $AfId;?>" id="CbSUB_<?echo $AfId;?>" value="1" <?echo $SubCheck;?> hidden />
                            </td>
                            <input type="hidden" name="OldSUB_<? echo $AfId;?>" id="OldSUB_<? echo $AfId;?>" value="<? echo $SubAttend;?>">
                            <?php
                        }
                        else 
                        {
                            ?>
                            <td style="text-align:center"><?php echo $SubAssesVal; ?></td>
                            <td></td>
                            <?php 
                        }
                    }
                    elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
                    {
                        if($IsExcel != 'yes')
                        {
                            ?>
                            <td style="text-align:center">
                                <input class="CheckT AllThT" type="textbox" size="10" name="TH_<? echo $AfId;?>" id="TH_<?echo $AfId;?>" value="<? echo $ThAttend; ?>" <?echo $ThRead;?> /> <input onclick="return OnCheck(this.id,'TH_<?echo $AfId;?>')" class="Check AllTh" type="checkbox" name="CbTH_<?echo $AfId;?>" id="CbTH_<?echo $AfId;?>" value="1" <?echo $ThCheck;?> hidden />
                            </td>
                            <td style="text-align:center">
                                <input class="CheckT AllPrT" type="textbox" size="10" name="PR_<? echo $AfId;?>" id="PR_<? echo $AfId;?>" value="<? echo $PrAttend; ?>" <?echo $PrRead;?> /> <input onclick="return OnCheck(this.id,'PR_<?echo $AfId;?>')" class="Check AllPr" type="checkbox" name="CbPR_<?echo $AfId;?>" id="CbPR_<?echo $AfId;?>" value="1"  <?echo $PrCheck;?> hidden />
                            </td>
                            <input type="hidden" name="OldTH_<? echo $AfId;?>" id="OldTH_<? echo $AfId;?>" value="<? echo $ThAttend;?>">
                            <input type="hidden" name="OldPR_<? echo $AfId;?>" id="OldPR_<? echo $AfId;?>" value="<? echo $PrAttend;?>">
                            <?
                        }
                        else 
                        {
                            ?>
                            <td style="text-align:center"><?php echo $ThAssesVal; ?></td>
                            <td><?php echo $ThAttend;?></td>
                            <td style="text-align:center"><?php echo $PrAssesVal; ?></td>
                            <td><?php echo $PrAttend;?></td>
                            <?php
                        }
                    }
                    if($IsExcel != 'yes')
                    {
                        ?>
                        <input type="hidden" name="HidAfId[]" id="HidAfId[]" value="<? echo $AfId;?>">
                        <input type="hidden" name="HidRgNo[]" id="HidRgNo[]" value="<? echo $RgNo;?>">
                        <?php
                    }
                    ?>
                </tr>
                <?php
            }
            if($IsExcel != 'yes')
            {
                if($count==0)
                {
                    ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="<?echo $ColSpan;?>">No Records Found...!</td>
                    </tr>
                    <script>$("#btn_print").prop("disabled",true);$("#btn_xl").prop("disabled",true);$("#btn_save").prop("disabled",true);</script>
                    <?
                }
                else
                {
                    ?>
                    <script>$("#btn_print").prop("disabled",false);$("#btn_xl").prop("disabled",false);$("#btn_save").prop("disabled",false);</script>
                    <?
                }
            }
        ?>
    </tbody>
</table>
<?php
if($IsExcel != 'yes')
{
    ?>
    <input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
    <?php
    if(!empty($perpageresult))
    {
        ?> 
        <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Attendance Before Moving To Next Page.</font>
        <br>
        <br>
        <div id="pagination"><? echo $perpageresult; ?></div> <?
    }

    if($CritLevel=="2" or $CritLevel=="5" or $CritLevel=="6")
    {
        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='SUB' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $ArrayRgNoFoundSub[]=$RgNo;
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#SUB_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldSUB_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }
        
        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmSrNo<'$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='SUB' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) and RgNo NOT IN ( '" . implode($ArrayRgNoFoundSub, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#SUB_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldSUB_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }
    }
    elseif($CritLevel=="3" or $CritLevel=="4" or $CritLevel=="7")
    {
        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='TH' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $ArrayRgNoFoundTh[]=$RgNo;
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#TH_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldTH_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }

        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmSrNo<'$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='TH' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) and RgNo NOT IN ( '" . implode($ArrayRgNoFoundTh, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#TH_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldTH_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }
        
        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='PR' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $ArrayRgNoFoundPr[]=$RgNo;
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#PR_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldPR_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }

        $SqlFetchCurrentAttend="select AtndPrcnt, RgNo from CtStuAtendMaster where SnNo='$sel_session' and ExmSrNo<'$ExmSrNo' and EmId='$EmId' and EsId='$sel_subject' and EsThPr='PR' and RgNo IN ( '" . implode($ArrAttendPatchRgNo, "', '") . "' ) and RgNo NOT IN ( '" . implode($ArrayRgNoFoundPr, "', '") . "' ) order by AtndId";
        $ResFetchCurrentAttend=fexecute($SqlFetchCurrentAttend);
        while($GetCurrentAttend=farray_fetch($ResFetchCurrentAttend))
        {
            extract($GetCurrentAttend);
            $SetAfId=$ArrAttendPatchAfId[array_search($RgNo,$ArrAttendPatchRgNo)];
            ?><script>$("#PR_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
            ?><script>$("#OldPR_<? echo $SetAfId; ?>").val("<?php echo $AtndPrcnt; ?>");</script><?php
        }
    } 

    ?>
    <input type="hidden" name="CritLevel" id="CritLevel" value="<?echo $CritLevel;?>" />
    <?php
}