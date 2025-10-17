<?
    if($sel_faculty!="" and $teaching_part!="" and $teaching_paper!="" and $teaching_subject!="" and $sel_district!="")
    {
        if($teaching_part!="NA"){
            $TauEsId=$teaching_part;
            $AssignLevel="E";
        }elseif($teaching_paper!="NA"){
            $TauEsId=$teaching_paper;
            $AssignLevel="P";
        }elseif($teaching_part=="NA" and $teaching_paper=="NA"){
            $TauEsId=$teaching_subject;
            $AssignLevel="S";
        }

        $m_query="select CgId from TeacherTaughtExp where TeacherId='$TeacherId' and AcadFcId='$sel_faculty_appt' and AcadCoId='$sel_course_appt' and AcadEsId='$sel_acadsub' and TauFcId='$sel_faculty' and TauCoId='$sel_course' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$TauEsId' and AssignLevel='$AssignLevel' and CfDsId='$sel_district'";
        $res = fexecute($m_query);
        while($info=farray_fetch($res))
        {
            $old_CgId[]=$info['CgId'];
            ?><input type="hidden" name="old_CgId[]" id="old_CgId[]" value="<?echo $CgId;?>" /><?
        } 
?>
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>College</th>
                    <th style="text-align:center;">Experience</th>
                    <th style="text-align:center;">
                        <input style="width:100px;" type="button" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="do_this()" />
                    </th>
                </tr>
            </thead>
            <tbody>	
            <?
                $sql_Colleges="select * from Colleges where CfFcId='$sel_faculty' and CfDsId='$sel_district'";
                $res_Colleges=fexecute($sql_Colleges);
                $count=0;
                while($data_Colleges=farray_fetch($res_Colleges))
                {
                    $CgId=$data_Colleges['CgId'];
                    $CgCode=$data_Colleges['CgCode'];
                    $CgName=$data_Colleges['CgName'];
                    
                    $ExpYr=get_val("select ExpYr from TeacherTaughtExp where TeacherId='$TeacherId' and AcadFcId='$sel_faculty_appt' and AcadCoId='$sel_course_appt' and AcadEsId='$sel_acadsub' and TauFcId='$sel_faculty' and TauCoId='$sel_course' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$TauEsId' and AssignLevel='$AssignLevel' and CfDsId='$sel_district' and CgId='$CgId' limit 1","ExpYr");

                    $ExpMn=get_val("select ExpMnth from TeacherTaughtExp where TeacherId='$TeacherId' and AcadFcId='$sel_faculty_appt' and AcadCoId='$sel_course_appt' and AcadEsId='$sel_acadsub' and TauFcId='$sel_faculty' and TauCoId='$sel_course' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$TauEsId' and AssignLevel='$AssignLevel' and CfDsId='$sel_district' and CgId='$CgId' limit 1","ExpMnth");
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $CgCode." - ".$CgName;?></td>
                        <td style="text-align:center;">
                            <input onkeypress="return isNumber(event);" style="width:40px; height:18px;" type="text" name="ExpYr<?echo $CgId;?>" id="ExpYr<?echo $CgId;?>" <?php if (!in_array ($CgId,$old_CgId)){ echo "disabled"; }?> value="<?echo $ExpYr;?>" required /> Years, 
                            <input onkeypress="return isNumber(event);" style="width:40px; height:18px;" type="text" name="ExpMn<?echo $CgId;?>" id="ExpMn<?echo $CgId;?>" <?php if (!in_array ($CgId,$old_CgId)){ echo "disabled"; }?> value="<?echo $ExpMn;?>" required /> Months
                        </td>
                        <td style="text-align:center">
                            <input onclick="return EnableExp(<?echo $CgId;?>)" type="checkbox" name="assign[]" id="<?echo $CgId;?>" value="<?php echo $CgId;?>" <?php if (in_array ($CgId,$old_CgId)){ echo "checked"; }?>/>
                        </td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
<?}?>