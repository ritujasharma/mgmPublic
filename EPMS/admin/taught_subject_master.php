<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$value ="Save";
$mode = $_REQUEST['mode'];
$EsId = $_REQUEST['EsId'];
$sel_subject_mast = $_REQUEST['sel_subject_mast'];
$sel_entry = $_REQUEST['sel_entry'];
$EsThPr = $_REQUEST['EsThPr'];

$disabled="";
if($mode =='edit'){
	$disabled = "disabled";
	$sql_fetch = "select * from CtTaughtSub where EsId ='$EsId'";
	$res_fetch = fexecute($sql_fetch);
	while ($data_fetch = farray_fetch($res_fetch))
	{ 
		$EmId = $data_fetch['EsEmId'];
		$sel_branch = $data_fetch['EsStrId'];
		$sub_code = $data_fetch['EsCode'];
		$sub_name = $data_fetch['EsName'];
		$no_of_paper = $data_fetch['CfNoChld'];
		//$sel_subject_mast = $EsId;
		$EmName = get_val("select EmName from Exams where EmId ='$EmId'","EmName");
		$sel_course_name = get_val("select EmCoCode from Exams where EmId ='$EmId'","EmCoCode");
		$m_sel_course = get_val("select CfCoId from Courses where CoCode ='$sel_course_name'","CfCoId");
		$sel_faculty_name = get_val("select CoFcCode from Courses where CfCoId ='$m_sel_course'","CoFcCode");
		$sel_faculty = get_val("select CfFacId from Faculty where FcCode ='$sel_faculty_name'","CfFacId");

	}
	$disabled="disabled";
}

if($mode =='editP'){
	$disabled = "disabled";
	$sql_fetch1 = "select * from CtTaughtSub where EsId ='$EsId' and  EsType='$sel_entry'";
	$res_fetch1 = fexecute($sql_fetch1);
	while ($data_fetch1 = farray_fetch($res_fetch1))
	{ 
		$EmId = $data_fetch1['EsEmId'];
		$sel_branch = $data_fetch1['EsStrId'];
		$sub_code = $data_fetch1['EsCode'];
		$sel_subject_mast = $data_fetch1['EsParent'];
		$ppr_name = $data_fetch1['EsName'];
		$sel_ppr= $data_fetch1['EsThPr'];
	
		$EmName = get_val("select EmName from Exams where EmId ='$EmId'","EmName");
		$sel_course_name = get_val("select EmCoCode from Exams where EmId ='$EmId'","EmCoCode");
		$m_sel_course = get_val("select CfCoId from Courses where CoCode ='$sel_course_name'","CfCoId");
		$sel_faculty_name = get_val("select CoFcCode from Courses where CfCoId ='$m_sel_course'","CoFcCode");
		$sel_faculty = get_val("select CfFacId from Faculty where FcCode ='$sel_faculty_name'","CfFacId");

	}
}

function taught_subject_master($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onclick)
	{ 	
		global $sel_subject_mast; global $EmId;
		$ArrEsId=array('N');
		$ArrEsName=array('Add New Subject');
		$sql="select EsId, EsName from CtTaughtSub where EsEmId='$EmId' and EsType='S'";
		$res=fexecute($sql);
		while($data=farray_fetch($res))
		{
			$ArrEsId[]=$data['EsId'];
			$ArrEsName[]=$data['EsName'];
		}
	
?>
	<label>Subject</label>
	<select name="sel_subject_mast" id="sel_subject_mast" class="form-control input-sm" <? if($refresh=='1'){?> onchange="form.submit();" <?}?> <?echo $disabled;?>>
		<option value="">Select</option>
		<?
		foreach($ArrEsId as $index => $SubId)
		{
		?>
		<option value="<? echo $SubId;?>" <? if($sel_subject_mast==$SubId) {?> Selected <?}?> ><? echo $ArrEsName[$index];?></option>
		<?	
		}
		?>
	</select>

<?

	}
?>
<?
function select_taught_sub_paper($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition){ 
global $sel_ppr, $sel_subject, $sel_subject_mast, $EmId, $sel_branch;
$CfNoPpr=get_val("select CfNoChld from CtTaughtSub where EsId ='$sel_subject_mast' limit 1","CfNoChld");
//echo "select CfNoChld from CtTaughtSub where EsId ='$sel_subject_mast' limit 1";

if($CfNoPpr=='0'){ $paper_name=array('Not Applicable'); $paper_code=array('NA');}
else {
	for($i=1;$i<=$CfNoPpr;$i++)
	{
		$paper_code[]="P".$i; 
		$paper_name[]="Paper - ".$i;
	}
}
?>
<label>Paper</label>
<select name="sel_ppr" id="sel_ppr" class="form-control input-sm" <? if($refresh=='1') {?> onchange="form.submit();" <? } ?> <?if($required=="1"){echo "required";}?><? echo $disabled; ?>>
	<option value="">Select</option>
	<? foreach($paper_code as $index => $pcode){?>
	<option value="<? echo $pcode;?>" <? if($sel_ppr==$pcode) {?> Selected <?}?> ><?  echo $paper_name[$index];?></option>
	<? } ?>
</select>
<?
}
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://code.jquery.com/jquery-1.7.2.min.js" integrity="sha256-R7aNzoy2gFrVs+pNJ6+SokH04ppcEqJ0yFLkNGoFALQ="
crossorigin="anonymous"></script>
<style type="text/css">
.table>thead>tr>th{vertical-align: middle!important;}
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #eee;
    width: 10%;
}
.mytable2>tbody>tr>td, .mytable2>tbody>tr>th, .mytable2>thead>tr>td, .mytable2>thead>tr>th {
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #000;
}
.mytable2 thead >tr{
    background: #d8d6d4;
    color: #000;
    height: 30px;
    border-top: 1px solid #000;
}
input[type=submit],.custom-btn{padding: 5px 10px;
    background: darkgoldenrod;
    border: none;}
</style>
<script type="text/javascript">
	/*function AvoidSpace(event) {
    var k = event ? event.which : window.event.keyCode;
    if (k == 32) return false;
	}*/
	function  AvoidSpace(e) {
	  
	    console.log(this.value);
	    if (e.which === 32 &&  e.target.selectionStart === 0) {
	      return false;
	    }  
	  };
	
	function Save(){
		var element1 = document.getElementById('sel_subject_mast').value;
		if(element1 == "N")
		{
		   	var html_elements = ["sel_faculty" ,"sel_course","sel_branch","EmId","sel_subject_mast","sub_code","sub_name","no_of_paper"];
			var html_captions = ["Select Faculty" ,"Select Course","Select Branch","Select Exam","Select Subject","Enter Subject Code","Enter Subject Name","Enter Total No of Papers"];
		
		}
		else{
			var element2 = document.getElementById('sel_ppr').value;
			if(element2 == "NA"){
				var html_elements = ["sel_faculty" ,"sel_course","sel_branch","EmId","sel_subject_mast","sel_entry","sel_ppr"];
				var html_captions = ["Select Faculty" ,"Select Course","Select Branch","Select Exam","Select Subject","Select Entry Type","Select Paper"];
			}else{
				var html_elements = ["sel_faculty" ,"sel_course","sel_branch","EmId","sel_subject_mast","sel_entry","sel_ppr","ppr_name"];
				var html_captions = ["Select Faculty" ,"Select Course","Select Branch","Select Exam","Select Subject","Select Entry Type","Select Paper","Enter Paper Name"];
			}
		}


		for (var i = 0, len = html_elements.length; i < len; i++) {
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				alert("Please " + spj + "...!");
				document.getElementsByName(html)[0].focus();
				return false;
			}	
		}
		document.taught_sub_master.action ="taught_sub_master_save.php";
		return true;
		}
	function Update(){
		var html_elements = ["sub_code","sub_name"];
		var html_captions = ["Enter Subject Code" ,"Enter Subject Name"];
		for (var i = 0, len = html_elements.length; i < len; i++) {
			var html= html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
		//	var avg = avg.value.replace(/\s/g, "");
			if(avg=='')
			{
				alert("Please " + spj + "...!");
				document.getElementsByName(html)[0].focus();
				return false;
			}	
		}
		document.taught_sub_master.action ="taught_sub_master_save.php?mode=edit";
		return true;
	}
	function UpdatePaper(){
		var html_elements = ["ppr_name"];
		var html_captions = ["Enter Paper Name"];
		for (var i = 0, len = html_elements.length; i < len; i++) {
			var html=html_elements[i];
			var spj=html_captions[i];
			var avg=document.getElementsByName(html)[0].value;
			if(avg=='')
			{
				alert("Please " + spj + "...!");
				document.getElementsByName(html)[0].focus();
				return false;
			}	
		}
		document.taught_sub_master.action ="taught_sub_master_save.php?mode=editP";
		return true;
	}
</script>
</head>
<body>
	<form name="taught_sub_master" method="post" autocomplete="off"> 
    <div class="container-fluid">
    <div></div>
        <div class="panel panel-default">
			<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;text-align: center;text-transform: uppercase;letter-spacing: 0.2;"><b>Taught Subject Master</b>
			</div>
			<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
				<div class="col-md-12">
                <table class="mytable table table-responsive" border="0" width="100%" style="margin-bottom:0px;">
                    <tr>
					<td>
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_course("","1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_branch("1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? select_exam("1","","","form-control input-sm",$disabled); ?>
					</td>
					<td>
						<? taught_subject_master("1","0","","form-control input-sm",$disabled,"","");?>
					</td>
					<? if($sel_subject_mast=='N'){ ?>
							<td>
								<label>Subject Code</label>
								<input type="text" name="sub_code" id="sub_code" class="form-control input-sm" value="<? echo $sub_code; ?>" onkeypress="return AvoidSpace(event)">
							</td>
							<td>
								<label>Subject Name</label>
								<input type="text" name="sub_name" id="sub_name" class="form-control input-sm" value="<? echo $sub_name; ?>" onkeypress="return AvoidSpace(event)">
							</td>
							<td>
								<label>No. Of Paper</label>
								<input type="text" name="no_of_paper" id="no_of_paper" class="form-control input-sm" value="<?echo $no_of_paper; ?>" <?echo $disabled;?>  onkeypress="return AvoidSpace(event)">
							</td>
					<? } ?>
					<? if($sel_subject_mast!='N' and $sel_subject_mast!=''){?>
							<td><? select_entry_typ("1","0","","form-control input-sm",$disabled," and CdCode ='P'");?></td>
					<? 
					if($sel_entry=='P'){?>
							<td><? select_taught_sub_paper("1","0","","form-control input-sm",$disabled,""); ?></td>
							<!-- <td>
								<label>Paper Code</label>
								<input type="text" name="ppr_code" id="ppr_code" class="form-control input-sm" value="<? $ppr_code; ?>">
							</td> -->
					<? if($sel_ppr != 'NA'){?>
							<td>
								<label>Paper Name</label>
								<input type="text" name="ppr_name" id="ppr_name" class="form-control input-sm" value="<? echo $ppr_name; ?>" onkeypress="return AvoidSpace(event)">
							</td>
					<? } }
					} ?>
					<td>
						<? if($mode =="edit"){
							$value ="Update";?>
						<div style="margin-top:22px;">
							<input type="submit" name="btn_update" id="btn_update" onclick="return Update()" class="btn btn-primary btn-xs" value="<? echo $value;?>">									
						</div>
						<? }elseif($mode =="editP"){
							$value ="Update";?>
						<div style="margin-top:22px;">
							<input type="submit" name="btn_update" id="btn_update" onclick="return UpdatePaper()" class="btn btn-primary btn-xs" value="<? echo $value;?>">									
						</div>
						<?}else{?>
						<div style="margin-top:22px;">
							<input type="submit" name="btn_save" id="btn_save" onclick="return Save()" class="btn btn-primary btn-xs" value="<? echo $value;?>">									
						</div>
						<?}?>
					</td>
					</tr>
				</table>
				<input type="hidden" name="hid_esid" value="<?echo $EsId;?>">
				<input type="hidden" name="EsThPr" value="<?echo $EsThPr;?>">	
				</div>
			</div>
        </div>
    </div>
    <div class="col-md-8 col-md-offset-2">
    
    	<input type="hidden" name="faculty" value="<?echo $sel_faculty;?>">
    	<input type="hidden" name="course" value="<?echo $m_sel_course;?>">
    	<input type="hidden" name="branch" value="<?echo $sel_branch;?>">
    	<input type="hidden" name="exam" value="<?echo $EmId;?>">
    	<input type="hidden" name="entry_type" value="<?echo $sel_entry;?>">

    	<?if($sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!=""){?>
    	<?
    	if($sel_subject_mast=='')
    	{
    		$condition=" and EsType='S'";
    		$href="taught_subject_master.php?mode=edit&sel_subject_mast=N";
    	}
    	elseif($sel_subject_mast!='' and $sel_entry!='')
    	{
    		$condition=" and EsType='P'";
    		$href="taught_subject_master.php?mode=editP&sel_entry=P";
    	}
    	else
    	{
    		die();
    	}
		
		$sql = "select * from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$sel_subject_mast' $condition";
    	?>
    	
    	<table class="mytable2 table table-responsive">
    		<thead>
    		<tr>
    			<th>Sr. No.</th>
    			<th>Subject Code</th>
    			<th>Subject Name</th>
    			<?
	    		//if($_POST['sel_entry'] == 'P'){
    			if($sel_entry == 'P'){
	    		?>
			    <th>Paper</th>
			    <?
	    		}
    			?>
    			
    			<th>Action</th>
    		</tr>
    		</thead>
    		<tbody>
    		<?
    			$res=fexecute($sql);
				$i=0;
				while($data=farray_fetch($res))
				{	
					$EsId=$data['EsId'];
					$EsCode=$data['EsCode'];
					$EsName=$data['EsName'];
					$EsThPr=$data['EsThPr'];
					$EsType=$data['EsType'];
					if($EsType=='P')
					{
						$SubjectName=get_val("select EsName from CtTaughtSub where EsId='$sel_subject_mast' limit 1","EsName");
					}
					else
					{
						$SubjectName=$EsName;
					}
					
					?>
					<tr>
						<td><? echo ++$i;?></td>
						<td><? echo $EsCode; ?></td>
						<td><? echo $SubjectName;?></td>
						<?
			    		//if($_POST['sel_entry'] == 'P'){
						if($sel_entry == 'P'){
			    		?>
						<td><? echo $EsName;?></td>
						<?
			    		}
		    			?>
						<td>
							<a href="<? echo $href; ?>&EsId=<?echo $EsId;?>"><i class="fa fa-pencil" style="color:#000;"></i></a> |  
							<a href="taught_sub_master_save.php?mode=delete&EsId=<?echo $EsId;?>"><i class="fa fa-trash-o" style="color:red;"></i></a>
						</td>
					</tr>
				<?}?>
				<input type="hidden" name="subject" value="<? echo $sel_subject_mast;?>">
    		</tbody>
    	</table>
    	<? } ?>
    </div>
</body>
</html>
<? require_once("../shared/footer.php");?>