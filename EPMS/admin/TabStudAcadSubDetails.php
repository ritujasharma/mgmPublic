<?php
if(BYPASS_AFFILIATION_SUB!='True')
{
    if($_SESSION['CgId']!='')
    {
        $StuAcadCgId=$_SESSION['CgId'];
    }
    $ArrOfClgEsId=GetClgWiseAcadSub($sel_session, $StuAcadCoId, $StuAcadBrId, $StuAcadCgId);
    $AffiCond=" and EsId IN  ( '" . implode($ArrOfClgEsId, "', '") . "' )";
}

$StuAcadEsIdStuAcadOpCode=$_REQUEST['del_id'];
if($StuAcadEsIdStuAcadOpCode!='')
{
    $ArrStuAcadEsIdStuAcadOpCode=explode("*",$StuAcadEsIdStuAcadOpCode);
    $StuAcadEsId=$ArrStuAcadEsIdStuAcadOpCode[0];
    $StuAcadOpCode=$ArrStuAcadEsIdStuAcadOpCode[1];
}
else
{
    $ArrStuAcademicFields=['StuAcadEsId', 'StuAcadOpCode'];
    $SqlTabStuAcademic="SELECT `" . implode($ArrStuAcademicFields, "`, `") . "` FROM `TabStuAcademic` WHERE `StuUniqId`='$StuUniqId' AND StuStat='1' LIMIT 1";
    $ResSqlTabStuAcademic=fexecute($SqlTabStuAcademic);
    $RowSqlTabStuAcademic=farray_fetch($ResSqlTabStuAcademic);
    extract($RowSqlTabStuAcademic);
}

$ArrElgEsId=explode("|",$StuAcadEsId);
$ArrElgOpCode=explode("|",$StuAcadOpCode);

foreach($ArrElgEsId as $MyIndex => $MySingleEsId)
{
    if($ArrElgOpCode[$MyIndex]!='-11')
    {
        $ArrMyEsIdOpCode[]=$MySingleEsId."#".$ArrElgOpCode[$MyIndex];
    }
    else
    {
        $ArrMyEsIdOpCode[]='';
    }
    
}

$ArrMyEsIdOpCode=array_filter($ArrMyEsIdOpCode);
$ArrElgEsId=array_filter($ArrElgEsId);
$ArrElgOpCode=array_filter($ArrElgOpCode);

$EmId=$StuAcadEmId;
$CfBrId=$StuAcadBrId;
?>
<style type="text/css">
    .table1 thead tr {
        background-color:#d8d6d4;
    }
    .table1 thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    .table1 tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center">No.</th>
            <th width="65%">Subject Code & Name</th>
            <th width="10%" style="text-align:center">Marks</th>
            <th width="20%" style="text-align:center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
            $sql="select EsId, concat(EsCode,' - ',EsName) as EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode='' $AffiCond and EntryStat='1'";
            $res=fexecute($sql);
            $count=0;
            while($data=farray_fetch($res))
            {
                extract($data);
        ?>
                <tr>
                    <td style="text-align:center"><?echo ++$count;?></td>
                    <td><?echo $EsName;?></td>
                    <td style="text-align:center"><?echo $EsMaxMarks;?></td>
                    <td style="text-align:center"><?echo "<font color='green'>Compulsory</font>";?></td>
                    <input type="hidden" name="ArrElgEsId[]" id="ArrElgEsId[]" value="<?echo $EsId;?>" />
                    <input type="hidden" name="ArrElgEsIdOp[]" id="ArrElgEsIdOp[]" value="<? echo "-11";?>" />
                </tr>
        <?
            }
            if($count==0)
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
</table>
<div class="row">
<?
    $CfOptGrpCnt=get_val("select CfOptGrpCnt from Exams where EmId='$EmId' limit 1","CfOptGrpCnt");
    $CfCmpGrpCnt=get_val("select CfCmpGrpCnt from Exams where EmId='$EmId' limit 1","CfCmpGrpCnt");
    if($CfOptGrpCnt>0)
    {
        unset($ArrOpCode);
        unset($ArrOpMin);
        unset($ArrOpMax);
        unset($ArrOpGrpCode);
        $SqlEsOptions="select OpCode, OpGrpCode, OpMin, OpMax, OpSpFlag from EsOptions where OpEmId='$EmId' and OpStrId='$CfBrId'";
        $ResEsOptions=fexecute($SqlEsOptions);
        while($DataEsOptions=farray_fetch($ResEsOptions))
        {
            extract($DataEsOptions);
            $ArrOpCode[]=$OpCode;
            $ArrOpMin[]=$OpMin;
            $ArrOpMax[]=$OpMax;
            $ArrOpGrpCode[]=$OpGrpCode;
            if($OpSpFlag=='NA' or $OpSpFlag=='')
			{
				$ArrOpSpecial[]="Specialization : Not Applicable";
			}
			elseif($OpSpFlag!='NA' and $OpSpFlag!='')
			{
				$ArrOpSpecial[]="Specialization : ".get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName"); 
			}
        }
        ?>
        <div style='padding-bottom:20px;'>
        <span style="color:red;">Note : In Column Action <font color='green'><u>Value Compulsory</u></font> indicates that subject is compulsory if candidate select respective Specialization & Group for study.</span>
        </div>
        <?php
        foreach($ArrOpCode as $Key => $OpCode)
        {
        ?>
            <div class="col-md-6" style="height:250px; overflow-y:scroll; margin-bottom:20px;">
                <b><?php echo $ArrOpSpecial[$Key]; ?> & Elective Group - <? echo $ArrOpGrpCode[$Key]." | Choose ".$ArrOpMin[$Key]." subjects out of ".$ArrOpMax[$Key];?></b>
                <table id="myTableOp" class="table table-hover">
                    <thead>
                        <tr>
                            <th width="05%" style="text-align:center">No.</th>
                            <th width="65%">Subject Code & Name</th>
                            <th width="10%" style="text-align:center">Marks</th>
                            <th width="20%" style="text-align:center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?
                        if(OP_SUB_CODE=="SINGLE")
						{
							$sql="select EsId, concat(EsCode,' - ',EsName) as EsName, EsMaxMarks, EsCsSelType from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode='$OpCode' $AffiCond and EntryStat='1'";
						}
						elseif(OP_SUB_CODE=="MULTI")
						{
                            $sql="select EsId, concat(EsCode,' - ',EsName) as EsName, EsMaxMarks, EsCsSelType from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' and EsOpCode like '%|$OpCode|%' $AffiCond and EntryStat='1'";
                        }
                        $res=fexecute($sql);
                        $count=0;
                        while($data=farray_fetch($res))
                        {
                            extract($data);
                            $Avg=$EsId."#".$OpCode;
                            $SubjectType="Optional";
                            if($EsCsSelType=='1')
                            {
                                $SubjectType="<font color='green'>Compulsory</font>";
                                ?>
                                <input type="hidden" name="CompGroupCode[]" id="CompGroupCode[]" value="<?php echo $OpCode;?>" />
                                <input type="hidden" name="CompGroupEsId[]" id="CompGroupEsId[]" value="<?php echo $EsId;?>" />
                                <?php
                            }
                            ?>
                            <input type="hidden" name="SubMasterEsId[]" id="SubMasterEsId[]" value="<?php echo $EsId;?>" />
                            <input type="hidden" name="SubMasterEsNm[]" id="SubMasterEsNm[]" value="<?php echo $EsName;?>" />
                            <tr>
                                <td style="text-align:center"><?echo ++$count;?></td>
                                <td><?php echo $EsName; ?></td>
                                <td style="text-align:center"><? echo $EsMaxMarks; ?></td>
                                <td style="text-align:center">
                                <?php if($EsCsSelType!='1'){ ?>
                                <input type="checkbox" name="CB_<?echo $OpCode."_".$EsId;?>" id="CB_<?echo $OpCode."_".$EsId;?>" value="Y" <?php if(in_array($EsId,$ArrElgEsId) and in_array($Avg,$ArrMyEsIdOpCode)){ echo "checked"; } ?> />
                                <?php } elseif($EsCsSelType=='1'){ echo $SubjectType; } ?>
                                </td>
                                <input type="hidden" name="Arr<?echo $OpCode;?>EsId[]" id="Arr<?echo $OpCode;?>EsId[]" value="<?echo $EsId;?>" />
                            </tr>
                    <?
                        }
                        if($count==0)
                        {
                    ?>
                            <tr>
                                <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                            </tr>
                    <?
                        }
                    ?>
                    </tbody>
                </table>
            </div>
            <input type="hidden" name="ArrOpGrpCode[]" id="ArrOpGrpCode[]" value="<?echo $ArrOpGrpCode[$Key];?>" />
            <input type="hidden" name="ArrOpCode[]" id="ArrOpCode[]" value="<?echo $OpCode;?>" />
            <input type="hidden" name="ArrOpMin[]" id="ArrOpMin[]" value="<?echo $ArrOpMin[$Key];?>" />
            <input type="hidden" name="ArrOpMax[]" id="ArrOpMax[]" value="<?echo $ArrOpMax[$Key];?>" />
        <?
        }
    }
?>
</div>
<input type="hidden" name="CfCmpGrpCnt" id="CfCmpGrpCnt" value="<?echo $CfCmpGrpCnt;?>" />
<?
if($ApprovMode!='Approval')
{
    ?>
    <script>$("#BtnAcadDetsSave").attr("disabled",false);</script>
    <script>$("#BtnAcadDetsSaveC").attr("disabled",false);</script>
    <?
}
?>