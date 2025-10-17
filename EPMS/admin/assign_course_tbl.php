<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th nowrap width="5%" style="text-align:center">Sr No.</th>
            <th nowrap width="15%" style="text-align:center">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="assn_prg_do_this()" />
            </th>
             <th nowrap width="40%">Course Name</th>
             <th nowrap width="15%" style="text-align:center">Recongnized Intake</th>
            <th nowrap style="text-align:center" width="15%">Permitted Intake</th>
            <th nowrap style="text-align:center" width="15%">Intake Capacity</th>
            <th nowrap style="text-align:center">Establishment Year</th>
        </tr>
    </thead>
    <tbody>
    <?
        if($QuataAssiTy=='1')
        {
            $sqlcocolleges="select Intake,PermIntake,RecIntake,YearOfEst,CfCoId from " . TABLE_COCOLLEGES . " where SnNo='$sel_session' and CfCgId='$sel_college'  and CfIntkLvl='$QuataAssiTy' and CfBrId='0' and CfLevelId='$sel_level'  and EntryStat='1'";//and CfCoId='$co_id'
            $rescocollege=fexecute($sqlcocolleges);
            $ArrCCgIntake=array(); $ArrRecIntake=array();$ArrPermIntake=array();$ArrYearOfEst=array(); unset($old_co);
            while($datacoclg=farray_fetch($rescocollege))
            {
                extract($datacoclg);
                $ArrCCgIntake[$CfCoId]=$Intake;
                $ArrRecIntake[$CfCoId]=$RecIntake;
                $ArrPermIntake[$CfCoId]=$PermIntake;
                $ArrYearOfEst[$CfCoId]=$YearOfEst;
                $old_co[]=$CfCoId;
            }
            
            $sql_intake="Select CfCoId as co_id,CoName as co_name,CoCode,CfCoId as KeyCoBrId,CfLevelId from " . TABLE_COURSES . " where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and CfCoId not in (select CfCoId from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl!='$QuataAssiTy' and CfLevelId='$sel_level'  and EntryStat='1' ) and EntryStat='1' ";
        }
        elseif($QuataAssiTy=='2')
        {
            $sqlcocolleges="select Intake,PermIntake,RecIntake,YearOfEst,CfBrId,CfCoId from " . TABLE_COCOLLEGES . " where SnNo='$sel_session' and CfCgId='$sel_college' and CfIntkLvl='$QuataAssiTy'  and CfLevelId='$sel_level'  and EntryStat='1'";
            $rescocollege=fexecute($sqlcocolleges);
            $ArrCCgIntake=array(); $ArrRecIntake=array();$ArrPermIntake=array();$ArrYearOfEst=array(); unset($old_co); unset($old_CfBrId);
            while($datacoclg=farray_fetch($rescocollege))
            {
                extract($datacoclg);
                $KeyCoBrId=$CfBrId;
                $ArrCCgIntake[$KeyCoBrId]=$Intake;
                $ArrRecIntake[$KeyCoBrId]=$RecIntake;
                $ArrPermIntake[$KeyCoBrId]=$PermIntake;
                $ArrYearOfEst[$KeyCoBrId]=$YearOfEst;
                $old_co[]=$CfBrId;
                //$old_CfBrId[]=$CfBrId;
            }
            
            $sql_intake="Select CfBrId, concat(CoName,' ( Branch : ',branch_name,' - Pattern : ',pattern_name,')') as co_name, branch_code,c.CfCoId as co_id,CoCode, CfBrId as KeyCoBrId from Courses as c join branch as b on c.CfCoId=b.CfCoId and c.EntryStat=b.EntryStat where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and c.CfCoId not in (select CfCoId from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl!='$QuataAssiTy' and CfLevelId='$sel_level'  and EntryStat='1' ) and c.EntryStat='1' and c.CfCoId!=''";
           
        }
         
        $res_intake=fexecute($sql_intake);
        $m_cnt=0;
        while($rows=farray_fetch($res_intake))
        {
            extract($rows);
            $CCgIntake=$ArrCCgIntake[$KeyCoBrId];
            $RecIntake=$ArrRecIntake[$KeyCoBrId];
            $PermIntake=$ArrPermIntake[$KeyCoBrId];
            $YearOfEst=$ArrYearOfEst[$KeyCoBrId];
           ?>
                <input type="hidden" name="ArrCourse[]" value="<? echo $co_id;?>">
                <tr>
                    <td style="text-align:center"><? echo ++$m_cnt;?></td>
                    
                    <td style="text-align:center">
                        <input type="checkbox" name="approve[]" id="<?echo "111".$KeyCoBrId;?>" value="<?php echo $KeyCoBrId;?>" <? if(in_array($KeyCoBrId,$old_co)){ echo $Flag; ?> checked <?}?> onclick="return checkthis(<?echo '111'.$KeyCoBrId;?>, <?echo $KeyCoBrId;?>,<?echo '222'.$KeyCoBrId;?>,<?echo '333'.$KeyCoBrId;?>,<? echo '444'.$KeyCoBrId; ?>);">
                        <input type="hidden" name="HidBrId[]" value="<?php echo $CfBrId;?>"> 

                    </td>

                    <td><? echo $co_name;?></td>
                    <td style="text-align:center">
                        <input type="text" style="width:50%;height:50%;" name="Recongintake[]" id="<?echo "222".$KeyCoBrId;?>" <? if($CCgIntake!=""){ echo $Flag; ?> value="<?echo $RecIntake;?>"<?}elseif($CCgIntake==""){?> disabled <?}?> onkeypress="javascript:return isNumber(event)" onfocusout="ChkIntake(<?echo $KeyCoBrId;?>)"/>
                    </td>
                    <td style="text-align:center">
                        <input type="text" style="width:50%;height:50%;" name="Permitintake[]" id="<?echo "333".$KeyCoBrId;?>" <? if($CCgIntake!=""){ echo $Flag; ?> value="<?echo $PermIntake;?>"<?}elseif($CCgIntake==""){?> disabled <?}?> onkeypress="javascript:return isNumber(event)" onfocusout="ChkIntake(<?echo $KeyCoBrId;?>)"/>
                    </td>

                    <td style="text-align:center">
                        <input type="text" style="width:50%;height:50%;" name="intake[]" id="<?echo $KeyCoBrId;?>" <? if($CCgIntake!=""){ echo $Flag; ?>   value="<?echo $CCgIntake;?>"<?}elseif($CCgIntake==""){?> disabled <?}?> onkeypress="javascript:return isNumber(event)"/>
                    </td>
                    <td style="text-align:center">
                        <input type="date" name=<? echo "YearOfEst[]"; ?> id=<? echo "444".$KeyCoBrId; ?>  <? if($YearOfEst!=""){ echo $Flag; ?>value="<?echo $YearOfEst;?>"<?}elseif($YearOfEst==""){?> disabled <?}?> class='b'>
                    </td>

                </tr><?
        }

     ?>
    </tbody>
</table>