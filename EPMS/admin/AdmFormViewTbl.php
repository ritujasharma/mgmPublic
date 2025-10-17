<?php
if(BYPASS_AFFILIATION_SUB!='True')
{
    $ArrOfClgEsId=GetClgWiseAcadSub($SnNo, $CfCoId, $CfBrId, $CgId);
    $AffiCond=" and EsId IN  ( '" . implode($ArrOfClgEsId, "', '") . "' )";
}

$ArrElgEsId=explode("|",$AdmEsId);
$ArrElgOpCode=explode("|",$AdmEsOpCode);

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
?>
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
    $SqlExamMaster="select CfOptGrpCnt, CfCmpGrpCnt, EmGrpClg from Exams where EmId='$EmId' and EntryStat=1 limit 1";
    $ResExamMaster=fexecute($SqlExamMaster);
    $GetExamMaster=farray_fetch($ResExamMaster);
    extract($GetExamMaster);

    //code to fetch only such groups which are assigned to that colleges
    $Cond1="";
    if($EmGrpClg==1){
        $SqlEsColleges="select AcadEsId from EsColleges where Mode=2 and SnNo=$SnNo and EmId=$EmId and CgId=$CgId and EntryStat=1 limit 1";
        $ResEsColleges=fexecute($SqlEsColleges);
        $GetEsColleges=farray_fetch($ResEsColleges);
        extract($GetEsColleges);
        $AcadEsId=json_decode($AcadEsId);
        $Cond1=" and OpCode IN ( '" . implode($AcadEsId, "', '") . "' )";

        if(sizeof($AcadEsId)==0){
            ?><span style="color:red;">Note : Elective group assignment pending at college level. Please contact to college. Do not fill admission form.</span><?php
            die();
        }
    }

    if($CfOptGrpCnt>0)
    {
        unset($ArrOpCode);
        unset($ArrOpMin);
        unset($ArrOpMax);
        unset($ArrOpGrpCode);
        unset($ArrOpGrpName);
        $SqlEsOptions="select OpCode, OpGrpCode, OpMin, OpMax, OpSpFlag, OpGrpName from EsOptions where OpEmId='$EmId' and OpStrId='$CfBrId' $Cond1";
        $ResEsOptions=fexecute($SqlEsOptions);
        while($DataEsOptions=farray_fetch($ResEsOptions))
        {
            extract($DataEsOptions);
            $ArrOpCode[]=$OpCode;
            $ArrOpMin[]=$OpMin;
            $ArrOpMax[]=$OpMax;
            $ArrOpGrpCode[]=$OpGrpCode;
            $ArrOpGrpName[]=$OpGrpName;
            if($OpSpFlag=='NA' or $OpSpFlag=='')
			{
				$ArrOpSpecial[]="Specialization : Not Applicable";
			}
			elseif($OpSpFlag!='NA' and $OpSpFlag!='')
			{
				$ArrOpSpecial[]="Specialization : ".get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$CfBrId' and SpecId='$OpSpFlag' limit 1","SpecName"); 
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
            <div class="col-md-12" style="height:350px; overflow-y:scroll; margin-bottom:20px;font-size:15px">
                <b><?php echo $ArrOpSpecial[$Key]; ?> | Elective Group Code - <? echo $ArrOpGrpCode[$Key]." |<font color='red'> Elective Group Name - ".$ArrOpGrpName[$Key]."</font> | Choose ".$ArrOpMin[$Key]." subjects out of ".$ArrOpMax[$Key];?></b>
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