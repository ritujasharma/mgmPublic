<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgCode=$_SESSION['CgCode'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_session = $_REQUEST['sel_session'];


$CgId=$_SESSION['CgId'];
$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
$CfCgType=get_val("select CfCgType from Colleges where CgCode='$CgCode' limit 1","CfCgType");
$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");
$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
$SqlCourse="select CfCoId from cocolleges where CCgCode='$CgCode' and EntryStat='1'";
$ResCourse=fexecute($SqlCourse);
while($DataCourse=farray_fetch($ResCourse))
{
	$CfCoIdArr[]=$DataCourse['CfCoId'];
}
$cond="and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' )";
?>
<head>
	<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
	<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
	<script type="text/javascript">

	function save(link)
	{
		document.app_list.action=link;
		return true;
	}
	function del_conf_stud(FormNo)
	{
	    $.confirm({
	        icon: 'fa fa-trash',
	        title: 'Delete',
	        content: 'Are You Sure?',
	        type: 'red',
	        typeAnimated: true,
	        buttons: {
	            yes: function () {
	              ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","GenrOTP",FormNo);
	               
	            },
	            cancel: function () {
	                
	            }
	        }
	    }); 
	}
function savepdf()
{
	document.app_list.action="Admitted_List_Pdf.php";
	return true;
}


	</script>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 440px;
    overflow-y: auto;
}.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}

.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="row">
	<div class="col-md-6 col-md-offset-6">
	<?	
		
		    $course=get_val("select CoName from " . TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CoName");
			$sql_stud="select * from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session'  ";
			$result_stud=fexecute($sql_stud);
			$count_stud=fnum_rows($result_stud);
			
			$GetIntkCap[]=ChkIntakeLevel($CgCode,$m_sel_session,$m_sel_course,$sel_branch);//anuja
			//$GetIntkCap=get_val("select Intake from cocolleges where SnNo='$sel_session' and CCgCode='$CgCode' and CfCoId='$m_sel_course' order by id desc limit 1","Intake");
			$SumIntake=array_sum($GetIntkCap);
            $seats=$SumIntake-$count_stud;
			
	?>
	</div>
</div>

<div class="row" style="padding-bottom:10px;">
	<div class="col-md-2">
	<?php select_session('1','1',$size,'form-control input-sm','0','',''); ?>
	</div>
	
	<div class="col-md-2 form-group sel_lvl">
        <? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level");?>
    </div>

	<div class="col-md-2">
	<?select_course(" ","1","1","","form-control input-sm","",$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,'1','1',"Courses");?>
	</div>

	<div class="col-md-2" style="padding-top: 22px;">
		<input type="submit" name="print" id="btn_print" value="Pdf" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return savepdf();">
		
	</div>
	<input type="hidden" name="CutOffDate" value="<? echo $CutOffDate;?>">
	


	<div class="col-md-9" style="padding-top: 25px;float: right"> 
	
		<? if($m_sel_course=="All"){
		}
		else{
		echo "<center><font color='green' >
		Course=".$course." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Seats=". $SumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats= ". $count_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacaunt Seats= ".$seats."</font></center>";
		}?>
	</div>	
</div>
<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<?$DocCondi=GetAsignDocCondi($sel_session,$m_sel_course,$LevelId);
			unset($DocName);
	$sql_doc="select distinct l.DocId, l.DocName from CtListDoc as l join CtAsignDoc as a on l.DocId=a.IsReport where $DocCondi   order by a.DocOrder";
	$res_doc=fexecute($sql_doc);
			
			while($fetch=farray_fetch($res_doc))
				{
					//$DocId[]=$fetch['DocId'];
					$DocName[]=$fetch['DocName'];
					
				}
               ?> <th  style="text-align:center">Sr No.</th>
				<th  style="padding-left:4px;">Name of the Student as per<br> Last Qualifying Degree</th>
				<th  style="text-align:center">Mobile</th><?				
				foreach($DocName as $key => $value){
				?> <th  style="text-align:center"><? echo $value; ?></th> <?	
				}?>	
				
					
				
				
			</tr>
		</table>
		<div class="inner_table">
			<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
				<?php
				$i=1;
				while($fetch=farray_fetch($result_stud))
				{
					$FormNo=$fetch['FormNo'];
					$uniq_id=$fetch['uniq_id'];
					$Name=$fetch['Name'];
					$Father=$fetch['Father'];
					$CfLastName=$fetch['CfLastName'];
					$gender=$fetch['Sex'];
					$uniq_id=$fetch['uniq_id'];
					$Caste=$fetch['Caste'];
					$CfAdmiCate=$fetch['CfAdmiCate'];
					$CfCetType=$fetch['CfCetType'];
					$CfCetMk=$fetch['CfCetMk'];
					$stu_dob1=$fetch['BirthDate'];
					$Mobile=$fetch['Mobile'];
					$CfDomicile=$fetch['CfDomicile'];
					$CfCastCert=$fetch['CfCastCert'];
					$CfCastVal=$fetch['CfCastVal'];
					$CfCrmLayr=$fetch['CfCrmLayr'];
					$stu_dob=substr($stu_dob1,0,10);
					 $admi_date1=$fetch['CfAdmiDate'];
					 $CfCetPer=$fetch['CfCetPer'];
					$IsMuhsStud=$fetch['IsMuhsStud'];
					$CfOrgDonate=$fetch['CfOrgDonate'];
					$CfOthRes=$fetch['CfOthRes'];
					//echo $admi_date=substr($admi_date1,0,10);
					$admi_date = date("d-m-Y", strtotime($admi_date1));
					$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
					$QuotaId=$fetch['CfQuotaId'];
					$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
					$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
					$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName");
					$state_id=$fetch['CfState'];
					$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id' limit 1","state_name");
					
					$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");

					if($delete!='#')
					{
						 $delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
					}
					
					if($CfCastCert=='1')	
					{
						$CfCastCert='Y';
					}		
					elseif($CfCastCert=='0')	
					{
						$CfCastCert='N';
					}
					elseif($CfCastCert==''){
						$CfCastCert='NA';
					}
					
					if($CfCastVal=='1')	
					{
						$CfCastVal='Y';
					}		
					elseif($CfCastVal=='0')	
					{
						$CfCastVal='N';
					}
					elseif($CfCastVal==''){
						$CfCastVal='NA';
					}
					if($CfCrmLayr=='1')	
					{
						$CfCrmLayr='Y';
					}		
					elseif($CfCrmLayr=='0')	
					{
						$CfCrmLayr='N';
					}
					elseif($CfCrmLayr==''){
						$CfCrmLayr='NA';
					}
					?>
					<tr>
						<td  style="text-align:center"><?php echo $i++;?></td>
						<td  style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
						
						<td  style="padding-left:4px;"><?php echo $Mobile; ?></td>
						<td  style="text-align:center"><?php echo $IsMuhsStud; ?></td>
						<td  style="text-align:center"><?php echo $CfOrgDonate; ?></td>
						<? if($LevelId!='8'){?>
						<td  style="padding-left:4px;"><?php echo $QuotaName; ?></td>
						<? }?>
						<td  style="padding-left:4px;"><?php echo $admi_date1; ?></td>
						<td  style="padding-left:4px;"><?php echo $StuCatName; ?></td>
						<td  style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCetPer; ?></td>
						<? if($LevelId!='8'){?>
						<td  style="padding-left:4px;"><?php echo $domicile; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCrmLayr; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCrmLayr; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCrmLayr; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCrmLayr; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfOthRes; ?></td>
						<td  style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<? }?>
						
					</tr>
				<? } ?>
			</table>
		</div>
	</div>
</div>
</form>
</div>
</body>
<?php require_once ("../shared/footer.php"); ?>