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
$value="Save";
$func="return save();";
?>
<html>
<head>
<script src="../js/jquery.min.js"></script>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 1280px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 380px;
    overflow-y: auto;
}
.block
{
	display: block;
}
</style>
<script>
function save()
{
	document.subject.action="create_subject_new_save.php";
	return true;
}
</script>
</head>
<body>
<form method="post" name="subject" id="subject" autocomplete="off" class="form-group">
<div class="container-fluid">
	<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Add Subject</b></div>
		<div class="panel-body" style="background-color:#EEEEEE; padding-right:0px;">
			<?php $width=96/13; $style="style='padding:0px 3px 0px 3px; border:0px;'" ?>
			<div class="table-responsive">
				<table class="table table-responsive" width="100%" style="margin-bottom:0px;">
					<tr>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_faculty("","1","0","","form-control input-sm",$disabled,""); ?></td>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_course("","1","0","","form-control input-sm",$disabled,""); ?></td>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_branch("1","0","","form-control input-sm",$disabled,""); ?></td>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_exam("1","0","","form-control input-sm",$disabled,""); ?></td>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php subject_master("1","0","","form-control input-sm",$disabled,"","");?></td>
						
						<? if($sel_subject_mast=='N'){ ?>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>Subject Code</label>
								<input type="text" name="sub_code" id="sub_code" class="form-control input-sm" value="<? $sub_code; ?>">
							</td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>Subject Name</label>
								<input type="text" name="sub_name" id="sub_name" class="form-control input-sm" value="<? $sub_name; ?>">
							</td>
						<? } ?>
						
						<? if($sel_subject_mast!='N' and $sel_subject_mast!=''){?>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_entry_typ("1","0","","form-control input-sm",$disabled,""); ?></td>
						<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_part_type("1","0","","form-control input-sm",$disabled,""); ?></td>
						<? } ?>
						
						<? 
						if($sel_entry=='H'){ ?>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_head("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>No. of Papers</label>
								<input type="number" name="no_ppr" id="no_ppr" class="form-control input-sm">
							</td>
						<? } ?>
						
						<? if($sel_entry=='P'){?>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_head("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_paper("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>No. Of Sections</label>
								<input type="number" name="no_ppr" id="no_ppr" class="form-control input-sm">
							</td>
						<? } ?>
						<? if($sel_entry=='Sx'){ ?>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_head("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_paper("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_section("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>>
								<label>Sub Sections</label>
								<input type="number" name="no_ppr" id="no_ppr" class="form-control input-sm">
							</td>
						<? } ?>
						
						<? if($sel_entry=='Sbx'){ ?>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_head("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_paper("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_section("1","0","","form-control input-sm",$disabled,""); ?></td>
							<td width="<? echo $width; ?>%" <?echo $style;?>><?php select_sub_sect("1","0","","form-control input-sm",$disabled,""); ?></td>
						<? } ?>
						
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Passing Marks</label>
							<input type="number" name="pass_marks" id="pass_marks" class="form-control input-sm" value="<? $pass_marks; ?>">
						</td>
						<td width="<? echo $width; ?>%" <?echo $style;?>>
							<label>Total Marks</label>
							<input type="number" name="tot_marks" id="tot_marks" class="form-control input-sm" value="<? $tot_marks; ?>">
						</td>
						
						<td width="4%" <?echo $style;?>>
							<div style="margin-top:26px;">
								<input type="submit" name="btn_save" id="btn_save" onclick="<? echo $func;?>" class="btn btn-primary btn-xs" value="<? echo $value;?>">									
							</div>
						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>
	
	<div class="wrap" style="margin-top:10px;">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4;">
				<th width="05%" style="padding-left:05px;">No.</th>
				<th width="15%" style="padding-left:05px;">Subject Name</th>
				<th width="70%" style="padding-left:05px;">
					<span style="padding-left:10px;">Part</span>
					<span style="padding-left:175px;">Head</span>
					<span style="padding-left:133px;">Paper</span>
					<span style="padding-left:155px;">Section</span>
					<span style="padding-left:120px;">Sub Section</span>
				</th>
				<th width="10%" style="padding-left:05px;">Delete
				</th>
			</tr>
		</table>
		<? 
		if($sel_subject_mast!='N'){ ?>
		<div class="inner_table">
			<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
			<?
			$roman_array_name=array("I","II","III","IV","V","VI","VII","VIII","IX","X");
			$roman_array_code=array("1","2","3","4","5","6","7","8","9","10");
			$sql="select * from ExamSub where  EsType='S' and EsThPr='S' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$sel_subject_mast' ORDER BY EsId desc";
			$res=fexecute($sql);
			$i=0;
			while($data=farray_fetch($res))
			{
				$EsName=$data['EsName'];
				$EsCode=$data['EsCode'];
				$EsMaxMarks=$data['EsMaxMarks'];
				$EsPassMarks=$data['EsPassMarks'];
			?>
			<tr>
				<td width="05%" style="padding-left:05px;vertical-align:middle;"><? echo ++$i;?></td>
				<td width="15%" style="padding-left:05px;vertical-align:middle;"><? echo $EsName;?><span style="margin-left:20px; color:red;"><?echo $EsPassMarks." / ".$EsMaxMarks;?></span></td>
				<td width="80%" style="padding-left:05px;padding-top:0px;">
			<?	
				$EsId=$data['EsId'];
				
				$sql1="select * from ExamSub where EsType='E' and EsParent='$EsId'";
				$res1=fexecute($sql1);
				$ecnt=0;
				while($data1=farray_fetch($res1))
				{
					$Ebordertop="";
					if($ecnt>0){$Ebordertop="border-top:1px solid #c5bfbf;";} $ecnt++;
					$EEsThPr=$data1['EsThPr']; 
					$EEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1","CdDesc");
					$EEsId=$data1['EsId'];
					$EEsMaxMarks=$data1['EsMaxMarks'];
					$EEsPassMarks=$data1['EsPassMarks'];
					?><span class="block" style="<?echo $Ebordertop;?>"><span class="block" style="width:12%;margin:0px; padding:3px 0px 3px 10px;"><?echo $EEsThPr;?><span style="float:right; color:red;"><?echo $EEsPassMarks." / ".$EEsMaxMarks;?></span></span></span><?
					
					$sql2="select * from ExamSub where EsType='H' and EsParent='$EEsId'";
					$res2=fexecute($sql2);
					$hcnt=0;
					while($data2=farray_fetch($res2))
					{
						$Hbordertop="";
						if($hcnt>0){$Hbordertop="border-top:1px solid #c5bfbf;";} $hcnt++;
						$HEsThPr=$data2['EsThPr'];
						$HEsThPr=get_val("select CdDesc from ". TABLE_CODES ." where CdType='EHIH' and CdCode='$HEsThPr' limit 1","CdDesc");
						$HEsId=$data2['EsId'];
						$HEsMaxMarks=$data2['EsMaxMarks'];
						$HEsPassMarks=$data2['EsPassMarks'];
					?><span class="block" style="<?echo $Hbordertop;?> margin:0px 0px 0px 170px;"><span class="block" style="width:18%; padding:3px 0px 3px 0px;"><? echo $HEsThPr;?><span style="float:right; color:red;"><?echo $HEsPassMarks." / ".$HEsMaxMarks;?></span></span></span><?
					
						$sql3="select * from ExamSub where EsType='P' and EsParent='$HEsId'";
						$res3=fexecute($sql3);
						$pcnt=0;
						while($data3=farray_fetch($res3))
						{
							$Pbordertop="";
							if($pcnt>0){$Pbordertop="border-top:1px solid #c5bfbf;";} $pcnt++;
							$PEsThPr=$data3['EsThPr'];
							$PEsThPr=str_replace("P","Paper - ",$PEsThPr);
							$PEsThPr=str_replace("NA","Not Applicable",$PEsThPr);
							
							$PEsId=$data3['EsId'];
							$PEsMaxMarks=$data3['EsMaxMarks'];
							$PEsPassMarks=$data3['EsPassMarks'];
						?><span class="block" style="<?echo $Pbordertop;?> margin:0px 0px 0px 380px;"><span class="block" style="width:21%; padding:3px 0px 3px 0px;"><? echo $PEsThPr;?><span style="float:right; color:red;"><?echo $PEsPassMarks." / ".$PEsMaxMarks;?></span></span></span><?
						
							$sql4="select * from ExamSub where EsType='Sx' and EsParent='$PEsId'";
							$res4=fexecute($sql4);
							$scnt=0;
							while($data4=farray_fetch($res4))
							{
								$Sbordertop="";
								if($scnt>0){$Sbordertop="border-top:1px solid #c5bfbf;";} $scnt++;
								$SEsThPr=$data4['EsThPr']; 
								if($SEsThPr=="NA")
								{
									$SEsThPr=str_replace("NA","Not Applicable",$SEsThPr);
								}
								else
								{
									$SEsThPr="Section - ".$SEsThPr;
								}
								$SEsId=$data4['EsId'];
								$SEsMaxMarks=$data4['EsMaxMarks'];
								$SEsPassMarks=$data4['EsPassMarks'];
							?><span class="block" style="<?echo $Sbordertop;?> margin:0px 0px 0px 570px;"><span class="block" style="width:27%; padding:3px 0px 3px 0px;"><? echo $SEsThPr;?><span style="float:right; color:red;"><?echo $SEsPassMarks." / ".$SEsMaxMarks;?></span></span></span><?
									
								$sql5="select * from ExamSub where EsType='Sbx' and EsParent='$SEsId'";
								$res5=fexecute($sql5);
								$sbcnt=0;
								while($data5=farray_fetch($res5))
								{
									$Sbbordertop="";
									if($sbcnt>0){$Sbbordertop="border-top:1px solid #c5bfbf;";} $sbcnt++;
								$SbEsThPr=$data5['EsThPr'];
								if($SbEsThPr=="NA")
								{
									$SbEsThPr=str_replace("NA","Not Applicable",$SbEsThPr);
								}else
								{
									$position=array_search($SbEsThPr,$roman_array_code);
									$SbEsThPr="Sub Section - ".$roman_array_name[$position];
								}
								$SbEsId=$data5['EsId'];
								$SbEsMaxMarks=$data5['EsMaxMarks'];
								$SbEsPassMarks=$data5['EsPassMarks'];
								?><span class="block" style="<?echo $Sbbordertop;?> margin:0px 0px 0px 740px;"><span class="block" style="width:52%; padding:3px 0px 3px 0px;"><? echo $SbEsThPr;?><span style="float:right; color:red;"><?echo $SbEsPassMarks." / ".$SbEsMaxMarks;?></span></span></span><?
								}
							}
						}
					}
				}
				?>
				</td>
				<td width="10%" style="padding-left:05px;"><a href="delete_subject.php?EsCode=<? echo $EsCode; ?>&EmId=<? echo $EmId;?>">Delete</a> 
				</td>
				<?
				
			}
			?>
				
				</tr>
			</table>
		</div>
		<? } ?>
	</div>
</div>
<?
if($sel_entry=='S')
{
	//$marks_valid=get_val("select EsMaxMarks from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsId='$sel_subject' limit 1","EsMaxMarks");
	//$marks_entered=get_val("select SUM(EsMaxMarks) as Esum from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='E' and EsParent='$sel_subject'","Esum");
	//$marks_validation=$marks_valid-$marks_entered;
}
if($sel_entry=='E')
{
	//$EsParent=get_val("select EsId from ExamSub from EsEmId='' and EsStrId='' and EsType='E'","EsId");
	//$marks_validation=get_val("select SUM(EsMaxMarks) as Esum from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$EsParent'","Esum");
}
?>

<input type="hidden" name="marks_validation" id="marks_validation" value="<? echo $marks_validation;?>">
</form>
<? include "../shared/footer.php";?>
</body>
</html>