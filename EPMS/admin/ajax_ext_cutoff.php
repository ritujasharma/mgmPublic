<?
//ini_set('max_execution_time', 0);
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');

$CurrDate=date('Y-m-d');
extract($_POST);
if($_GET['spcl_value']=='colleges')
{
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CfCgType='$sel_cgtype'";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CfCgType like '%|$sel_cgtype|%'";
    }
    select_college("1","","","form-control input-sm","",$condition,"",'ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","",".body_overlay","course")');
    exit();
}

if($_GET['spcl_value']=='show_course')
{
	if($ctof_lvl=='')
	{
		new_alert('fa fa-check', 'WARNING', 'Please Select Cutoff Level...!', 'Red', 'close');
		exit();
	}
	if($ctof_lvl!='')
	{
		if($sel_session=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select Session...!', 'Red', 'close');
			exit();
		}

		if($sel_faculty=='' and $ctof_lvl!='COT')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select Faculty...!', 'Red', 'close');
			exit();
		}
	}
	if($ctof_lvl=='CT' or $ctof_lvl=='CL')
	{
		if($sel_cgtype=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select College Type...!', 'Red', 'close');
			exit();
		}

		if($sel_college=='' and $ctof_lvl=='CL')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select College...!', 'Red', 'close');
			exit();
		}
	}
	
	if($ctof_lvl=='CT' or $ctof_lvl=='CL')
	{
		foreach($ArrCfCoId As $CourseId)
		{
			$var='ext_date_'.$CourseId;
			$EXtCtDate=$_POST[$var];
			$ChkDbCutoff=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$CourseId' and CTypeId='$sel_cgtype' and CfCgId='$sel_college' and CutOffDateType='$CutOffDateType' and LevelId='$sel_level' ORDER BY `Id`  DESC limit 1","CutoffDate");
			if(($ChkDbCutoff != $EXtCtDate and $EXtCtDate!="") or ($ChkDbCutoff != $EXtCtDate and $ChkDbCutoff!="0000-00-00"))
			{
				$sql_insert="insert into CtCutoffDate (`Id`, `SnNo`, `FacId`, `CoId`, `CTypeId`, `CfCgId`, `CutoffDate`, `CutOffDateType`, `LevelId`,`EntryUser`,`EntryTime`) values('','$sel_session','$sel_faculty','$CourseId','$sel_cgtype','$sel_college','$EXtCtDate','$CutOffDateType','$sel_level','$login_id','$date')";
				$res_insert=fexecute($sql_insert);
				
			}
		}
	}
	elseif($ctof_lvl=='CO')///course level
	{
		$sql_cutoff="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and 	IsExamDept='1'";
		$res_cutoff=fexecute($sql_cutoff);
		while($data=farray_fetch($res_cutoff))
		{
			$CfCoId=$data['CfCoId'];
			$CoName=$data['CoName'];
			$CoCode=$data['CoCode'];
			$var='ext_date_'.$CfCoId;
			$CutoffDate=$_POST[$var];
			
			
			$ChkRegStat=get_val("select Counter from counter where CSnNo='$sel_session' and CoCode='$CoCode' and Counter>0 limit 1","Counter");
			if($CutoffDate=='' and $ChkRegStat!='')
			{
				$error=1;
			}

			$ChkDbCutoff=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$CfCoId' and CutOffDateType='$CutOffDateType' and CTypeId='0' and CfCgId='0' and LevelId='$sel_level' ORDER BY `Id`  DESC limit 1","CutoffDate");
			if(($ChkDbCutoff != $CutoffDate and $CutoffDate!="") or ($ChkDbCutoff != $CutoffDate and $ChkDbCutoff!="0000-00-00"))
			{
				
				$sql_insert="INSERT INTO `CtCutoffDate` (`Id`, `SnNo`, `FacId`, `CoId`, `CTypeId`, `CfCgId`, `CutoffDate`,`CutOffDateType`,`LevelId`,`EntryUser`,`EntryTime`) VALUES ('','$sel_session','$sel_faculty','$CfCoId','','','$CutoffDate','$CutOffDateType','$sel_level','$login_id','$date')";
				$res_insert=fexecute($sql_insert);
			}
			else
			{
				$res_insert='1';
			}
			
			unset($Arr_CCgCode);
			$CollegesList="select CCgCode from cocolleges where CfCoId='$CfCoId'";
			$Res_CollegesList=fexecute($CollegesList);
			while($data_CollegesList=farray_fetch($Res_CollegesList))
			{
				$Arr_CCgCode[]=$data_CollegesList['CCgCode'];
			}
			foreach($Arr_CCgCode as $Value)
			{
				$chk_dup=get_val("select CId from counter where CgCode='$Value' and CoCode='$CoCode' and CounterFor='CAP' and CSnNo='$m_sel_session' limit 1","CId");
				if($chk_dup=="")
				{
					$ins_counter="insert into counter (`CSnNo`,`CgCode`, `CoCode`, `CounterFor`, `Counter`, `CounterLock`) values ('$m_sel_session','$Value','$CoCode','CAP','0','0')";
					$res_counter=fexecute($ins_counter);
				}
			}
		}
	}
	elseif($ctof_lvl=='COT')
	{
		
		$sql_cutoff="select LevelDesc,LevelId from CtCourseLevel ";
		$res_cutoff=fexecute($sql_cutoff);
		while($data=farray_fetch($res_cutoff))
		{
			$CfCoId=$data['LevelId'];
			$CoName=$data['LevelDesc'];
			$var='ext_date_'.$CfCoId;
			$CutoffDate=$_POST[$var];
			$ChkDbCutoff=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and FacId='0' and CoId='0' and CTypeId='0' and CfCgId='0' and LevelId='$CfCoId' and CutOffDateType='$CutOffDateType' ORDER BY `Id`  DESC limit 1","CutoffDate");
			if(($ChkDbCutoff != $CutoffDate and $CutoffDate!="") or ($ChkDbCutoff != $CutoffDate and $ChkDbCutoff!="0000-00-00"))

			$sql_insert="insert into CtCutOffDate (`Id`, `SnNo`, `FacId`, `CoId`, `CTypeId`, `CfCgId`, `CutoffDate`,`CutOffDateType`,`LevelId`,`EntryUser`,`EntryTime`) values('','$sel_session','$sel_faculty','$CourseId','$sel_cgtype','$sel_college','$CutoffDate','$CutOffDateType','$CfCoId','$login_id','$date')";
			$res_insert=fexecute($sql_insert);
		}	
	}
	
	if($res_insert)
	{
		if($error!='1')
		{
			new_alert('fa fa-check', 'SUCCESS', 'Cut Off Date Assigned / Extended Successfully...!', 'Green', 'close');
		}
		else
		{
			new_alert('fa fa-check', 'SUCCESS', 'Cut Off Date Assigned / Extended Successfully. Please Do Not Erase Cut Off Date of Such Courses Whose Registration Is Started Already...!', 'Green', 'close');
		}
		
	}
}
?>
<div class="col-md-8 col-md-offset-2 abc" style="margin-top:10px">
    <div class="wrap">
        <table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
            <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
                <th width="05%" style="text-align:center;">No.</th>
                <th width="60%" style="text-align:left;"> <?if($ctof_lvl=='COT')
                { echo "Course Level";}else{ echo "Course Name"; }?></th>
                <th width="20%" style="text-align:center;">Cutoff Date</th>
            </tr>
            <?
            if($ctof_lvl=='CO')
            {
              
               $ChkData=get_val("select count(Id) as num from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and  CTypeId='' and CfCgId='' and CutoffDate!=''  and CutOffDateType='$CutOffDateType' and LevelId='$sel_level' limit 1","num");
               $sql_courses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and 	IsExamDept='1'";
            }
            elseif($ctof_lvl=='CT')
            {
               $sql_courses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and 	IsExamDept='1'";
            }
            elseif($ctof_lvl=='COT')
            {
               $sql_courses="select LevelDesc,LevelId from CtCourseLevel ";
            }
            elseif($ctof_lvl=='CL')
            {
                $SqlCourse="select CfCoId from cocolleges where CfCgId='$sel_college'";
                $ResCourse=fexecute($SqlCourse);
                while($DataCourse=farray_fetch($ResCourse))
                {
                    $CfCoIdArr[]=$DataCourse['CfCoId'];
                }
               $sql_courses="select CfCoId, CoCode, CoName from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' ) and 	IsExamDept='1' ";
			}
            $res_courses=fexecute($sql_courses);
            while($data_courses=farray_fetch($res_courses))
            {
                if($ctof_lvl!='COT')
                {
                	$CfCoId=$data_courses['CfCoId'];
	                $CoCode=$data_courses['CoCode'];
	                $CoName=$data_courses['CoName'];
	                $CutOffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$CfCoId'  and CutOffDateType='$CutOffDateType' and CTypeId='$sel_cgtype' and CfCgId='$sel_college' and LevelId='$sel_level' ORDER BY `CtCutoffDate`.`Id`  DESC limit 1","CutoffDate");
                }
                if($ctof_lvl=='COT')
                {
                	$CfCoId=$data_courses['LevelId'];
	                $LevelDesc=$data_courses['LevelDesc'];
	                $CutOffDate=get_val("select CutoffDate from CtCutoffDate where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='' and CutOffDateType='$CutOffDateType' and CTypeId='$sel_cgtype' and CfCgId='$sel_college' and LevelId='$CfCoId' ORDER BY `CtCutoffDate`.`Id`  DESC limit 1","CutoffDate");
                }
				
				$DisableDateBox='';
				if($CutOffDate!='')
				{
					$DisableDateBox="readonly";
				}

            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$k;?></td>
                <?if($ctof_lvl!='COT')
                {?>
                	<td style="text-align:left;"><? echo $CoCode." - ".$CoName;?></td>
                	
                <?}
                else
                {?>
                	<td style="text-align:left;"><? echo $LevelDesc;?></td>
                	
                <? }?>
                <td style="text-align:center;"><input <? echo $DisableDateBox; ?> type="date" name=<? echo "ext_date_".$CfCoId; ?> id=<? echo "ext_date_".$CfCoId; ?> value="<? echo $CutOffDate; ?>" min="<? echo $CurrDate;?>" <?if($ctof_lvl=='CO'){?>onchange="date1(this.value,'<? echo $ChkData;?>');" <? }?> class="a"></td>
                <input type="hidden" name="ArrCfCoId[]" id="ArrCfCoId[]" value="<? echo $CfCoId; ?>" >
            </tr>
            <?
            }
            ?>
        </table>
		<br><br>
</div>
</div>
</div>