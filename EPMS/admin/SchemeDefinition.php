<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['froleid'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
$scheme_id=base64_decode($_GET['SchemeId']);
?>
<html>
<head>
</head>
<body>
<form name="SchemeDefine" id="SchemeDefine" method="post" autocomplete="off">
		<div class="container-fluid col-md-12">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px"><strong>Define Scheme:</strong>
                <a href="print_scheme.php?schm_id=<?php echo base64_encode($scheme_id);?>" target="_blank" class="btn btn-primary" style="float:right; margin:0px 35px 0px 0px; padding:0px 5px 0px 5px;" >Print Scheme</a>	
            </div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="col-md-6">
                    <div class="form-group col-md-4">
                        <label>Question Level:<font style="color:red;"> *</font></label>
                        <? 
                            $sql="select code, name from namespace where type='SCHM'";
						    sel_property("que_level",$sql,"code","name",$que_level,"1","0","","form-control input-sm","",'ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#OrQue","",".body_overlay","OrQuestion");');?>
                    </div>
                    <div class="form-group col-md-4" id="ParentQue">
                        <label>Parent Question</label>
                        <?
                            $sql1="select concat(que_display,' - ',description) as question, id from scheme_definition where scheme_id='$scheme_id' and que_level='1' and or_with='0'";
						    sel_property("parent_id",$sql1,"id","question",$parent_id,"0","0","","form-control input-sm");?>
                    </div>
                    <div class="form-group col-md-4" id="OrQue">
                        <label>Question Or With</label>
                        <?
                            $sql1="select concat(que_display,' - ',description) as question, id from scheme_definition where scheme_id='$scheme_id' and que_level='1' and or_with='0'";
						    sel_property("or_with",$sql1,"id","question",$or_with,"0","0","","form-control input-sm");?>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Question No.</label>
                        <input type="text" name="que_display" id="que_display" value="<? echo $que_display;?>" class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-8">
                        <label>Question Description</label>
                        <input type="text" name="description" id="description" value="<? echo $description;?>" class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-4" id="QMarks">
                        <label>Question Marks</label>
                        <input type="text" name="marks" id="marks" value="<? echo $marks;?>" class="form-control input-sm" onkeypress="javascript:return isNumber(event)">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Attempt Minimum</label>
                        <input type="text" name="attempt_que" id="attempt_que" value="<? echo $attempt_que;?>" class="form-control input-sm" onkeypress="javascript:return isNumber(event)">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Total Question</label>
                        <input type="text" name="total_que" id="total_que" value="<? echo $total_que;?>" class="form-control input-sm" onkeypress="javascript:return isNumber(event)">
                    </div>
                    <div class="form-group col-md-2">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("SchemeDefinitionSave.php","#SchemeDefine","#ShowScheme","",".body_overlay","SaveScheme");' />
                    </div>
                    <div class="form-group col-md-2">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                    <div class="form-group col-md-2">
                    <input class="btn btn-danger btn-sm" type="button" name="btn_reset" id="btn_reset" value="Reset" onclick="form.reset();" style="margin-top:22px; width:100%;" onclick='' />
                    </div>
                </div>
            <div class="col-md-6" width="100%" id="ShowScheme">
                <?include("SchemeDefinitionTbl.php");?>
            </div>
        </div>
    </div>
    </div>
        <input type="hidden" name="scheme_id" id="scheme_id" value="<? echo $scheme_id;?>">
	</form>
</body>
</html>