<table class="table table-bordered" style="font-size: 13px;" id="TblQuali1">
    <tr><td colspan="8" style="font-weight: bold;font-size: 14px;">Qualification Details:</td></tr>
    <tr style="font-weight: bold;">
        <td  width="8%" class="tdclass">Examination Passed</td>
        <td width="12%" class="tdclass">Subject/Course</td>
        <?if($LevelId!='2')
        {?>
            <td colspan="2" class="tdclass" width="11%">Internship Completed On</td> <? 
        }
        if($LevelId!='8')
        {?>
            <td id="QualiTdRgNo" class="tdclass" width="10%"> Registration No</td><? 
        }?>
        <td class="tdclass" width="12%">Board/University Name</td>
        <td class="tdclass" width="15%">Passing Month & Year</td>
        <? if($LevelId=='2')
        {?>
            <td class="tdclass">Grand Total</td>
            <td class="tdclass">Percentage</td><?
        }?>
        <td class="tdclass" width="4%">Action</td>
    </tr>
    <tr><?
        $GetElgId=get_val("SELECT ElgId FROM CtElgCourseParent where SnNo='$sel_session' and FcId='$CfFcId' and CoId='$sel_course' and Level='2' and SnSrNo='$GetSnSrNo' limit 1","ElgId");
        if(empty($GetElgId))
        {
            $GetElgId=get_val("SELECT ElgId FROM CtElgCourseParent where SnNo='$sel_session' and FcId='$CfFcId' and CoId='$sel_course' and Level='1' and SnSrNo='$GetSnSrNo' limit 1","ElgId");
            if(empty($GetElgId))
            {
                $GetElgId=get_val("SELECT ElgId FROM CtElgCourseParent where SnSrNo < '$GetSnSrNo' and FcId='$CfFcId' and CoId='$sel_course' and Level='2' order by ElgId desc limit 1","ElgId");
                if(empty($GetElgId))
                {
                    $GetElgId=get_val("SELECT ElgId FROM CtElgCourseParent where SnSrNo < '$GetSnSrNo' and FcId='$CfFcId' and CoId='$sel_course' and Level='2'  order by ElgId desc limit 1","ElgId");
                    if(empty($GetElgId) and $LevelId!='2')
                    {
                        alert_fail($hrefClg, "Please Assign Course Eligibility ...!");
                    }
                }
            }
        } ?>
        <input type="hidden" name="GetElgId" value="<?echo $GetElgId;?>"><?///}?>
                
        <td class="tdclass"><?
            
            $SqlQ="SELECT distinct c.FcId,f.FcDesc FROM CtElgCourseChild as c join Faculty as f on c.FcId=f.CfFacId where c.ElgId='$GetElgId' ";
            sel_property("QualiExam",$SqlQ,'FcId','FcDesc',$QualiExam,'1','0','','form-control input-sm ','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivSel_CoId","",".body_overlay","QualiExam");');?>
        
        </td>
        <td id="DivSel_CoId" class="tdclass">
            <?
            sel_property("Sel_CoId","SELECT distinct c.CoId,f.CoName FROM CtElgCourseChild as c join Courses as f on c.CoId=f.CfCoId where c.ElgId='$GetElgId' and c.FcId='$QualiExam'",'CoId','CoName',$Sel_CoId,'1','0','300','form-control input-sm ','','ajax_combo3("stud_reg_formAjax.php","#stu_app","#DivSel_CoId","",".body_overlay","QualiInternDt");'); ?>
        </td>
        <?if($LevelId!='2')
        {?>
            <td id="DivQualiInternCompDt" colspan="2" class="tdclass">
                <input type="date" name="QualiInternCompDt" class="form-control input-sm" id="QualiInternCompDt" value="<?echo $QualiInternCompDt;?>" <? if($QualiExam=='1'){ ?> disabled<?}?> onfocusout="return IsDateValid('QualiInternCompDt');">
            </td> <?
        }

        if($LevelId!='8')
        {?>
            <td id="DivQualiRgNo" class="tdclass">
                <input type="text" name="QualiRgNo" class="form-control input-sm" id="QualiRgNo" placeholder="Enter Registration No" class="placeholderrgno" value="<?echo $QualiRgNo;?>">
            </td> <? 
        }?>

        <td id="DivUniv" class="tdclass">
            <input type="text" name="UnivName" class="form-control input-sm" id="UnivName" placeholder="Enter University Name" value="<?echo $UnivName;?>">
        </td>
        <td id="DivPassMnthYr" width="10%" class="tdclass">
            <input type="month" name="PassingDt" class="form-control input-sm" id="PassingDt" value="<?echo $PassingDt;?>">
        </td>
        <? if($LevelId=='2')
        {?>
            <td width="7%" class="tdclass">
                 <input type="text" name="PassMks" class="form-control input-sm" id="PassMks" value="<?echo $QualiMarks;?>" maxlength="3" onkeypress="return isNumber(event)">
            </td>
            <td width="5%" class="tdclass">
                 <input type="text" name="PassPerc" class="form-control input-sm" id="PassPerc" value="<?echo $QualiPerc;?>" maxlength="5" onkeypress="return isNumber(event)">
            </td><?
        }?>
        <td class="tdclass">
            <input type="button" name="AddQuali" id="AddQuali" value="Add" class="btn btn-primary btn-sm" onclick='ajax_combo3("stud_reg_formAjax.php","#stu_app","#store","",".body_overlay","AddQuali");'>
        </td>
    
    </tr>
</table>