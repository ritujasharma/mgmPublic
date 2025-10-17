<script type="text/javascript">
	$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
$ShowPagination='1';
extract($_POST);
$CgId_sess=$_SESSION['CgId'];
$_SESSION['fac_id'];
$loginId=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$SpclTId=$_REQUEST['del_id'];
if ($CgId_sess) {
	$sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId_sess' limit 1","CfFcId");
}
if ($_GET['spcl_value']=='Session') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true); $("#Excel").prop("disabled",true); </script><?
	$ValidArray=['AcadSelFaculty','sel_level','AcadCourse','sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#courselevel","",".body_overlay","FacChange")','','AcadSelFaculty');
}
if($_GET['spcl_value']=='FacChange')
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_level','AcadCourse','sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    ?>  <label>Course Level</label> <?
	sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#td_course","",".body_overlay","DeptList")');
}

if($_GET['spcl_value']=='DeptList')
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
    $ValidArray=['sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 

    select_course("where CfFcId='$AcadSelFaculty' and  IsAcadDept='1' and CoStat='1' and CfLevelId='$sel_level'","1",$required,$size," form-control input-sm chosen",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Sel_College","",".body_overlay","cts_course")',$label,'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
    ?>
    	<script type="text/javascript">
        	ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Dept","",".body_overlay","college");
        </script>
    	 <?
}
if ($_GET['spcl_value']=='cts_course') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		$("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

	</script>

	<?
	$ValidArray=['sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	unset($CfCgId);
	$sql_cg="select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level'";
	$res_sql=fexecute($sql_cg);
	while ($row=farray_fetch($res_sql)) 
	{
		
		$CfCgId[]=$row['CfCgId'];
	}
 	select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$AcadSelFaculty' and CfCgAffStat='CA'","",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Dept","",".body_overlay","college")');

}

if ($_GET['spcl_value']=='college') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    $condition="where DeptFac='$AcadSelFaculty' and DeptUgPg='$sel_level'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#sub","",".body_overlay","exp_dept")');
    $condition="";
    if ($sel_college=='All') 
	{
		$sql_cg="select CgId from Colleges where CfCgAffTo='1' and CfCgAffStat='CA' and CfFcId='$AcadSelFaculty' and CgId in ( select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level' ) order by CgCode";
		$res_sql=fexecute($sql_cg);
		while ($row=farray_fetch($res_sql)) 
		{
			$Arrsel_college[]=$row['CgId'];
		}
		foreach ($Arrsel_college as $key => $value) 
		{
			?> <input type="hidden" name="CgId_arr[]" value="<? echo $value;  ?>"> <?
		}
	}
	else
	{
		?> <input type="hidden" name="CgId_arr[]" value="<? echo $sel_college;  ?>"> <?
	}
}

if ($_GET['spcl_value']=='exp_dept') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$condition=" where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptLvl='$sel_level' and DeptId='$sel_dept' and IsActive='1' and EntryStat='1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#ExmSub","",".body_overlay","ExamSub")',"Academic Subject","sel_subject","sel_subject","");
}
if ($_GET['spcl_value']=='ExamSub') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?	
}

if ($_GET['spcl_value']=='TCourse') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	
	select_course("where  CfFcId='$TaughtFaculty' and IsAcadDept='1' and CoStat='1'","1",$required,$size,"chosen form-control input-sm",$disabled,'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#taughtbranch","",".body_overlay","TBranch")',"Course",'TaughtCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
}
if ($_GET['spcl_value']=='TBranch') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_branch("1",$required,$size,"form-control input-sm",$disabled," and CfCoId='$TaughtCourse' ",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#taughtExam","",".body_overlay","TExam")',$label,$compl,$IsLabel,$name);
}
if ($_GET['spcl_value']=='TExam') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1",$required,$size,"form-control input-sm","","",'ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist")',$label,$value,$IsLabel,$compl,$multicheckbox);
}
if ($_GET['spcl_value']=='SaveTeacher') 
{
	$ArrOfHtmlEle=['sel_session','AcadSelFaculty','sel_level','AcadCourse','sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtFaculty','sel_branch','EmId'];
	foreach($ArrOfHtmlEle as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if (sizeof($TeacherIdCkhArr)==0) 
    {
    	new_alert('fa fa-warning', 'WARNING', 'Please Select At Least One Teacher...!', 'Red', 'close','','','',$Element);
        exit();	
    }
	foreach ($CgId_arr as $key => $CgId) 
	{  
		foreach ($HidTchId as $key => $TId) 
		{
			if (in_array($TId, $TeacherIdCkhArr)) 
			{
				foreach ($ArrEsId as $key => $EsId) 
			    {
			    	if(in_array($EsId, $SubCkhArr))
			        {
			        	$CheckDulicate=get_val("select count(TauEsId) as EsCount from TeacherTaughtExp where TauEsId='$EsId' and TeacherId='$TId' and EntryStat='1' and AcadEsId='$sel_subject' limit 1","EsCount");
			        	if ($CheckDulicate==0) 
			        	{
			        		$sql="INSERT INTO `TeacherTaughtExp`(`TeacherId`, `AcadFcId`, `AcadCoId`, `AcadEsId`, `TauFcId`, `TauCoId`, `TauStrId`, `TauEmId`, `TauEsId`, `TauChildEsId`, `AssignLevel`, `CfDsId`, `CgId`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$TId','$AcadSelFaculty','$AcadCourse','$sel_subject','$TaughtFaculty','$TaughtCourse','$sel_branch','$EmId','$EsId','$EsId','','','$CgId','1','$loginId','$TimeStamp')";
			        		$res=fexecute($sql);
			        	}
			        	else
			        	{
			        		$res=1;
			        	}
			        }
			        else
			        {
			        	$SqlUpd="update TeacherTaughtExp set EntryStat='0' where AcadEsId='$sel_subject' and TauEsId='$EsId' and EntryStat='1' and TeacherId='$TId'"; //
			    		$Updres=fexecute($SqlUpd);
			        }
			    }
			}
			/*else
			{
				$SqlUpd="update TeacherTaughtExp set EntryStat='0',EntryBy='$loginId',EntryTime='$TimeStamp' where AcadEsId='$sel_subject' and TauEmId='$EmId' and EntryStat='1' and TeacherId='$TId'"; 
			    $Allresupd=fexecute($SqlUpd);
			}*/
		}
		
	}
    if($res)
    {
        new_alert('fa fa-check', 'SUCCESS',"Taught Subject Assigned Successfully...!!", 'Green', 'close');
        ?><script type="text/javascript">ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist");</script><?
        exit();  
    }
    elseif($Updres and !$res)
    {
    	new_alert('fa fa-check', 'SUCCESS',"Taught Subject Removed Successfully...!!", 'Green', 'close');
    	?><script type="text/javascript">ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist");</script><?
    	exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'OOPS Something Went Wrong...!', 'Red', 'close');
        ?><script type="text/javascript">ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist");</script><? 
        exit();
    }
	
}
if ($_GET['spcl_value']=='tlist') 
{
	?><script>ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Sublist","",".body_overlay","Sublist");</script><?
	if ($sel_session!='' and $AcadSelFaculty!='' and $sel_level!='' and $AcadCourse!='' and $sel_college!='' and $sel_dept!='' and $TaughtFaculty!='' and $TaughtCourse!='' and $sel_branch!='' and $EmId!='' and $sel_subject!='') 
	{
		?><script>$(".abc").show();$("#Sublist").show();</script><?
		include("TaughtSubAssTbl.php");
	}
	else
	{
		?><script>$(".abc").hide();$("#Sublist").hide();</script><?
	}	
}
if ($_GET['spcl_value']=='Sublist') 
{
	if ($EmId!='' and $sel_subject!='') 
	{
		?><script>$("#Sublist").show();</script><?
	}
	else
	{
		?><script>$("#Sublist").hide();</script><?	
	}
	?>
	<div class="table-responsive" style="border:0px;">
    <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="" style="text-align:center">Sr No.</th>
                    <th width="">Subject Name</th>   
                    <th width="" style="text-align:center"> 
                        <input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="ExmSub();" style="padding-top:0px;padding-bottom:0px;"/>
                    </th>                   
                </tr>
            </thead>
            <tbody>
            <script type="text/javascript">
            	if($("#CkhArr_<? echo $SpclTId;?>").prop("checked")==true) 
            	{
            		$("#Check1").val("1");	
            	}
            	else{$("#Check1").val("0"); }	
            </script>
            <input type="hidden" name="Check1" id="Check1" value="">

            <?

			if( empty($_POST["TeacherIdCkhArr"]) ) 
				{ 
					$ArrAssignTeacherId[]="";
				}
			else 
			{ 
				$SqlTeacherTaughtExp="select TeacherId,TauEsId from TeacherTaughtExp  where AcadEsId='$sel_subject' and TeacherId='$SpclTId' and TauEmId='$EmId' and  EntryStat='1'";
	            $resTeacherTaughtExp=fexecute($SqlTeacherTaughtExp); unset($ArrTassEsId);unset($ArrAssignTeacherId);
	            while($Asgndata=farray_fetch($resTeacherTaughtExp))
	            {
	                $ArrTassEsId[]=$Asgndata['TauEsId'];
	                $ArrAssignTeacherId[]=$Asgndata['TeacherId'];
	            } 
			}
                $AcadExmSubAsgnSql="SELECT ExmSubId FROM `AcadExmSubAsgn` WHERE AcadSubStat='1' and AcdSubId='$sel_subject'";
                $ResAcadExmSubAsgnSql=fexecute($AcadExmSubAsgnSql);unset($ArrOfExmSubId);
                while ($AcadData=farray_fetch($ResAcadExmSubAsgnSql)) 
                {
                    extract($AcadData);
                    $ArrOfExmSubId[]=$ExmSubId;
                }
                $sql="SELECT * FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId in ( '" . implode($ArrOfExmSubId, "', '") . "' ) order by EsId asc ";
                $res=fexecute($sql);
                $count=0;
                while($data=farray_fetch($res))
                {
                    $EsId=$data['EsId'];
                    $EsName=$data['EsName'];
                    $EsParent=$data['EsParent'];
                    $EsPSubId=$data['EsPSubId'];
                    $SubName=get_val("select EsName from ExamSub where EsId='$EsPSubId' and EsType='S' limit 1","EsName");
                  /*  $ExternalParId=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId' and EsType='E' and EsName='External' limit 1","EsId");

                    $ExTheoryParId=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$ExternalParId' and EsType='H' and EsName='Theory' limit 1","EsId");
                    $EsCount=get_val("SELECT count(EsId) as EsSubCount FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$ExTheoryParId' order by EsId asc limit 1","EsSubCount");
                    
                    if ($EsCount==0) 
                    {
                        $displaynone="";
                        $CountNo=++$count;
                        ?><input type="hidden" name="ArrEsId[]" id="ArrEsId" class="ArrEsId" value="<? echo $EsId; ?>"><?
                    }else{$displaynone="display:none;";}*/
                    ?><!--for Saving Purpose added below Array of EsId-->
                    <input type="hidden" name="ArrEsId[]" id="ArrEsId" class="ArrEsId" value="<? echo $EsId; ?>">
                    <tr style="<? echo $displaynone; ?>">
                        <td width="" style="text-align:center"><?echo ++$count;?></td>
                        <td><?echo $SubName." ".$EsName;?></td> 
                        <td align="center"><input type="checkbox" value="<? echo $EsId; ?>" name="SubCkhArr[]" <? if(in_array($EsId, $ArrTassEsId)){?> checked  <? }?> id="SubCkhArr"></td>                     
                    </tr>
                    
                    <?
                    /*$sqlPaper="SELECT * FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$ExTheoryParId' order by EsId asc ";
                    $resPaper=fexecute($sqlPaper);
                    
                    while($datapaper=farray_fetch($resPaper))
                    {
                        $EsIdPaper=$datapaper['EsId'];
                        $EsNamePaper=$datapaper['EsName']; ?>
                        <tr>
                            <td style="text-align:center"><?echo ++$CountNo;?></td>
                             <td><?echo $EsName. " ". $EsNamePaper;?></td>
                            <td align="center"><input type="checkbox" value="<? echo $EsIdPaper; ?>" name="SubCkhArr[]" <? if(in_array($EsIdPaper, $ArrTassEsId)){?> checked  <? }?>></td>
                                                                 
                        </tr>
                        <input type="hidden" name="ArrEsId[]" id="ArrEsId" class="ArrEsId" value="<? echo $EsIdPaper; ?>">
                        <?
                    }*/

                }
                if($count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="3">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
            </tbody>
        </table>
    </div>
    <script type="text/javascript">

    	function validation(Id)    
		{
			$('.example').on('change', function() 
			{
				$('.example').not(this).prop('checked', false);  
			});
			
			ajax_combo3("TaughtSubAssSave.php","#TaughtSub","#Sublist","",".body_overlay","Sublist",Id);
		}
    </script>
	<?
}
?>
