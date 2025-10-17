<?
require_once("../shared/shared_files.php");
extract($_POST);
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
if(!empty($_SESSION['CgId']))
{
    $sel_college=$_SESSION['CgId'];
}

$CgCode=get_val("Select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$sel_course' limit 1","branch_name");

if($_REQUEST['spcl_value']=='faculty')
{
    $ArrFlush=array('sel_faculty','sel_level','sel_college','sel_course','sel_branch','EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script> $('#<? echo $Flush;?>').val('');</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#LvlDiv","",".body_overlay","CourseLevl");',$label,$name,$value,'1');
}
elseif($_REQUEST['spcl_value']=='CourseLevl')
{
    $ArrFlush=array('sel_level','sel_college','sel_course','sel_branch','EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script>$('#<? echo $Flush;?>').val('');</script><?
    }
    if(!empty($_SESSION['froleid']) or !empty($scrut_login) or !empty($hod_login) or $_SESSION['UsrRoleId']=='R99')
    {
        $CoLvlSpclValue="College";
        $CoLvlSpclId="#ClgDiv";
    }
    else 
    {
        $CoLvlSpclValue="Course";
        $CoLvlSpclId="#CourseDiv";
    }
    select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list","'.$CoLvlSpclId.'","",".body_overlay","'.$CoLvlSpclValue.'")','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql);
    
}
elseif($_REQUEST['spcl_value']=='College')
{
    $ArrFlush=array('sel_college','sel_course','sel_branch','EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script>$('#<? echo $Flush;?>').val('');</script><?
    }
    select_college("1","1","","form-control input-sm","","where CfFcId='$sel_faculty' and  CgId IN (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId='$sel_level' and EntryStat='1')",$label,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#CourseDiv","",".body_overlay","Course");','1',$AllId,$AllLabel,$IncludeCgCode,$name,$IsLabel,$NonAff_CgId);
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrFlush=array('sel_course','sel_branch','EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script>$('#<? echo $Flush;?>').val('');</script><?
    }
    select_course(" and CfCoId IN (select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$sel_level' and EntryStat='1')","1","1","","form-control input-sm","",'ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#BranchDiv","",".body_overlay","Branch");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox);
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrFlush=array('sel_branch','EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script>$('#<? echo $Flush;?>').val('');</script><?
    }
    select_branch("1","1","","form-control input-sm",$disabled,'','ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#ExamDiv","",".body_overlay","Exam");',$label,'1');
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    $ArrFlush=array('EmId');
    foreach($ArrFlush as $Flush)
    {
        ?><script>$('#<? echo $Flush;?>').val('');</script><?
    }
    select_exam("1","","","form-control input-sm",$disabled,' and EmSrNo="1"','ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#EnrollList","",".body_overlay","ShowEnrollList");',$label,$value,$IsLabel,'1'); 

}
elseif($_REQUEST['spcl_value']=='ShowEnrollList')
{
    if(!empty($fact_login) or !empty($scrut_login) or !empty($hod_login) or $_SESSION['UsrRoleId']=='R99')
    {	
        $CgId=$sel_college;
        $sqlCollege="select CfCgType,CgCode from Colleges where CgId='$CgId' limit 1";
        $ResCollege=fexecute($sqlCollege);
        while($Datacollege=farray_fetch($ResCollege))
        {	
            $CfCgType=$Datacollege['CfCgType'];$CgCode=$Datacollege['CgCode'];   
        }
    }
    else
    {
        $CgId=$_SESSION['CgId'];
        $CgCode=$_SESSION['CgCode'];
        $CfCgType=get_val("select CfCgType from Colleges where CgCode='$CgCode' limit 1","CfCgType");
        $sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");//27-06-2019
    }
    if($sel_session!="" and $sel_course!="" and $sel_branch!='' and $EmId!='')
	{
        $CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course' and CTypeId='0' and CfCgId='0' and LevelId='$sel_level'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");

		$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

        //college type level cut off date
        $ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$sel_level'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
        if($ClgTypCutOffDate!='')
        {
            $CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
        }

        //college level cut off date
        $ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$sel_level'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
        if($ClgCutOffDate!='')
        {
            $CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
        }

        ?><script> $('#CutOffDate').val('<? echo $CutOffDate;?>');</script><?
        
        $branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$sel_course' limit 1","branch_name");
        
        $sql_stud="select stage4,FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState,CfAdmiDate, Mobile, EMail, password from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$sel_course' and BatchNo='$sel_session' and EmId='$EmId' order by CfLastName asc";
        $result_stud=fexecute($sql_stud);
        $count_stud=fnum_rows($result_stud);
        date_default_timezone_set('Asia/Kolkata');
        $end_time=date('d-m-Y');
        
		$GetIntkCap=ChkIntakeLevel($CgCode,$sel_session,$sel_course,$sel_branch);//anuja
      
		$seats=$GetIntkCap-$count_stud;
        if(strtotime($end_time)>strtotime($CutOffDate) and $CutOffDate!="" and $CutOffDate!="01-01-1970")
        {
            echo "<font color='red'>Cutoff Date is ". $CutOffDate .". Form Filling Cutoff Date Is Closed...!</font>";
            $href="#"; $btn_name="Cuttoff Date Closed"; $class="btn btn-danger btn-sm";
            $delete="#";
            ?> 
            <script>
                $('#BtnSave').css("display","block");
                $('#BtnSave').css("disabled",false);
                $('#BtnSave').val('<? echo $btn_name; ?>');
                $("#BtnSave").addClass('<? echo $class; ?>');
                $('#BtnSave').attr('onclick',"return save('<? echo $href;?>')");
           
            </script>
            <?
        }
        elseif($CutOffDate!="01-01-1970")
        {
            if($seats<1)
            {
                if(empty($GetIntkCap))
                {
                    echo "<font color='red'>Assign Intake Capacity For This Course...!</font>";
                }else{
                    echo "<font color='red'>Intake Capacity Full For This Course...!</font>";
                }
                
            }
            else
            {
                echo "<font color='green'>Only ".$seats." Seats Avaliable For This Course & Cutoff Date is ". $CutOffDate ."</font>";
            }
            $href="stud_reg_form.php?mode=add";
            $btn_name="Enroll New Student";
            $class="btn btn-primary btn-sm";
            if($seats<1){$href="#"; $btn_name="Intake Full"; $class="btn btn-danger btn-sm";}
            ?> 
            <script>
                $('#BtnSave').css("display","");
                $('#BtnSave').css("disabled",false);
                $('#BtnSave').val('<? echo $btn_name; ?>');
                $("#BtnSave").addClass('<? echo $class; ?>');
                $('#BtnSave').attr('onclick',"return save('<? echo $href;?>')");
           
            </script>
            <?
        }
        elseif($CutOffDate=="01-01-1970")
        {
            echo "<font color='red'> Cutoff Date is not Assigned...! </font>";
        }
	}?>
        <table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="text-align:center">No.</th>
				<th style="padding-left:4px;">Name of the Student</th>
				<th style="text-align:left">Gender</th>
				<th style="text-align:center">Birth Date</th>
				<th style="text-align:center">Admission Date</th>
				<? if($LevelId!='8'){?>
					<th width="07%" style="padding-left:4px;">Quota</th>
				<? }?>
				<th style="padding-left:4px;">Domicile State</th>
				<th style="padding-left:4px;">Student Category</th>
				<th style="padding-left:4px;">Admitted Category</th>
				<? if($LevelId!='8'){?>
				<th style="padding-left:4px;">CET Type</th>
				<th style="padding-left:4px;">CET Marks</th>
				<? }?>
				<th style="text-align:center">Action</th>
				<th style="text-align:center">Message</th>
				<th style="text-align:center">Student Status</th>
			</tr>
            <?php
            $QueryCat="select CatCode,CatId from ". TABLE_CATEMASTER ." ";
            $ResQueryCat=fexecute($QueryCat);
            while($CatData=farray_fetch($ResQueryCat))
            {
                extract($CatData);
                $ArrCat[$CatId]=$CatCode;
            }
            $SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId')";
            $ResSqlState=fexecute($SqlState);
            unset($ArrStateName);
            while($DataResSqlState=farray_fetch($ResSqlState))
            {
                extract($DataResSqlState);
                $ArrStateName[$StateId]=$StateName;
            }
            $SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
            $ResSqlQuota=fexecute($SqlQuota);
            unset($ArrQuotaName);
            while($DataResSqlQuota=farray_fetch($ResSqlQuota))
            {
                extract($DataResSqlQuota);
                $ArrQuotaName[$QuotaId]=$QuotaName;
            }

            $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId')";
            $ResSqlEnt=fexecute($SqlEnt);
            unset($ArrEntName);unset($ArrEntId);
            while($DataResSqlEnt=farray_fetch($ResSqlEnt))
            {
                extract($DataResSqlEnt);
                $ArrEntName[$EntId]=$EntName;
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
            $i=1;
            $sql_stud="select stage4,FormNo,$NameColumns as StudentName,Sex as gender,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState,CfAdmiDate, Mobile, EMail, password from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId' order by CfLastName asc";
			$result_stud=fexecute($sql_stud);
			$count_stud=fnum_rows($result_stud);
			while($fetch=farray_fetch($result_stud))
			{
                extract($fetch);
				$stu_dob1=$fetch['BirthDate'];
				$stu_dob=substr($stu_dob1,0,10);
				$admi_date1=$fetch['CfAdmiDate'];
				$admi_date = date("d-m-Y", strtotime($admi_date1));
				$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
				$QuotaId=$fetch['CfQuotaId'];
				$state_id=$fetch['CfState'];
				$SendMessageVar=base64_encode($Mobile."|".$EMail."|".$password);
				$StuCatName=$ArrCat[$Caste];
				$AdmiCatName=$ArrCat[$CfAdmiCate];
				$domicile=$ArrStateName[$state_id];?>
				<tr>
					<td style="text-align:center"><?php echo $i++;?></td>
					<td style="padding-left:4px;"><?php echo $StudentName; ?></td>
					<td style="text-align:left"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
					<td style="text-align:center"><?php echo $stu_dob1; ?></td>
                    <td style="text-align:center"><?php echo $admi_date; ?></td><? 
                    if($LevelId!='8')
                    {
                        $QuotaName=$ArrQuotaName[$QuotaId];?>
                        <td style="padding-left:4px;"><?php echo $QuotaName; ?></td><? 
                    }?>
					<td style="padding-left:4px;"><?php echo $domicile; ?></td>
					<td style="padding-left:4px;"><?php echo $StuCatName; ?></td>
					<td style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
                    <? if($LevelId!='8')
                    {
                        $EntShName=$ArrEntName[$CfCetType];
                        ?>
                        <td style="padding-left:4px;"><?php echo $EntShName; ?></td>
                        <td style="padding-left:4px;"><?php echo $CfCetMk; ?></td><? 
                    }?>
					<td style="text-align:center">

						<a href="stud_reg_form.php?page=enroll&mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>&sel_branch=<? echo $sel_branch;?>"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:15px;"></i></a><? echo " | "; ?>
						
                        <a href="stu_enrollement_pdf.php?FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>&sel_lvl=<? echo $sel_level;?>" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:black;font-size:15px;"></i></a></a><? echo " | "; ?>
					
						<a href="#" onclick='del_conf_stud("<? echo $FormNo;?>")'  data-toggle="tooltip" title="Delete Record">
						<i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a><? echo " | "; ?>
                        
						<?if(!empty($fact_login) or !empty($scrut_login))
						{
							$href="EditForm.php?page=enroll&mode=FacEdit&FormNo=$FormNo&UniqId=$uniq_id";
						}
						else
						{
							$href="EditForm.php?page=enroll&mode=edit&FormNo=$FormNo&UniqId=$uniq_id";	
						}
						$ArrFacu=array('2','3','13','12','6','5','4','11','9','10','7','8','23');
						$ArrLvl=array('2','4','3','1','10');
						if($sel_faculty=='1' or (in_array($sel_faculty,$ArrFacu) and in_array($sel_level,$ArrLvl)))
						{?>
							<a  target="_BLANK" href="<? echo $href;?>"><i class="fa fa-pencil" aria-hidden="true" style="color:black;font-size:15px;"></i></a> 
						<?}
						?>	
					</td>
					<td style="text-align:center;"><input type="checkbox" name="SendMeg[]" id="SendMeg_<? echo $Mobile; ?>" value="<? echo $SendMessageVar; ?>"></td>

					<td style="text-align:center;"> <? if($stage4=='yes'){ echo "Yes";}else{ echo "No";}?></td>
				</tr>
				<? } ?>
        </table><br></br><?
}