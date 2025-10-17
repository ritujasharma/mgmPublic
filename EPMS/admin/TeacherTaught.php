<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$style="padding-top: 23px;";
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="TaughtSub" id="TaughtSub" autocomplete="off" action="TeacherTaughtExl.php" >
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Teacher Taught List Report </b><span style="float: right;">
                	
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                    	<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#FacId","",".body_overlay","Session");'); ?>
                   		</div>
                    	<? if (!$_SESSION['CgId']) { ?>
                        <div class="form-group col-md-4" id="FacId">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#courselevel","",".body_overlay","FacChange")','','AcadSelFaculty'); ?>
                        </div>
                        <? } ?>
                        <div class="form-group col-md-2" id="courselevel">
					        <?php
					        select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#td_course","",".body_overlay","DeptList");',"","","","","1");
					        ?>
				        </div>
                        <div class="form-group col-md-4" id="td_course">
                            <div id="TdCourse">
                                 <?select_course("where CfFcId='$AcadSelFaculty' and  IsAcadDept='1' and CoStat='1'","1",$required,$size," form-control input-sm chosen",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Sel_College","",".body_overlay","cts_course")',$label,'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);?>
                            </div>
                        </div>
                        <? if (!$_SESSION['CgId']) { ?>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 	unset($CfCgId);
							$sql_cg="select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level'";
							$res_sql=fexecute($sql_cg);
							while ($row=farray_fetch($res_sql)) {
								
								$CfCgId[]=$row['CfCgId'];
							}
						  select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Dept","",".body_overlay","college")'); ?>
							</div>
						<? }?>
                        <div class="form-group col-md-2" id="Dept">
                        <? 
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#sub","",".body_overlay","exp_dept")');
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#teacherlist","",".body_overlay","tlist")',"Academic Subject","sel_subject","sel_subject","");
                            //$condition="";
                        ?>
                        </div>
                        
                             
                    </div>
                </div>
            </div>
        </div>
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Exam Subject Details</b></div>
		<div class="panel-body" style="background-color:#EEEEEE;padding-top: 6px !important;padding-bottom: 6px !important;">
		<div class="row">
		                       
		    <div class="col-md-2" id="">
		        <? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#DivExmCourse","",".body_overlay","ExmFac")','','ExmSelFaculty'); 

		        ?>
		    </div>
		    <div class="col-md-3" id="DivExmCourse">
		        <div >
		        <? select_course("where  CfFcId='$ExmSelFaculty' and CoStat='1'","1",$required,$size,"form-control input-sm chosen",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#DivExmSelBranch","",".body_overlay","ExmCourse")',"",'ExmSelCourse',$value,$compl,'',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
		        ?>
		        </div>
		    </div>
		    <div class="form-group col-md-2" id="DivExmSelBranch">
		        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#DivExmExam","",".body_overlay","Exmbranch")','','',''); ?>
		    </div>
		    <div class="form-group col-md-2" id="DivExmExam">
		        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#TdSubject","",".body_overlay","Exam")'); ?>
		    </div>
		    <div class="form-group col-md-3" id="TdSubject">
                <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#TdPart","",".body_overlay","Subject")'); ?>
            </div>

            <div class="form-group col-md-2" >
                <label>Paper</label>
                <div id="Paper">
				<?
				$EsId_Part=get_val("select EsId from ". TABLE_EXAMSUB ." where EsType='E' and EsParent='$sel_subject' and EsThPr='EX' and EsEmId='$EmId'","EsId");
				$EsId_Th=get_val("select EsId from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsParent='$EsId_Part' and EsThPr='TH' and EsType='H'","EsId");
				$sql_paper="select * from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th'";
				$PaperCount=get_val("select count(*) as PCount from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th'","PCount");
				sel_property("sel_paper",$sql_paper,"EsId","EsName",$sel_paper,"0","0","","form-control input-sm",$disabled);	
				?>
				</div>
            </div>
	     	<div class="col-md-1"  style="margin-top: 22px;">
                <input type="submit" name="print" id="btn_print"  value="Export To Excel" class="btn btn-primary btn-sm" disabled="" >
        	</div>
		</div>
		</div>
		</div>
        
        <div id="DivMessage">
            
        </div>
        
            <div id="TeacherList" class="table-responsive abc">
        	
            </div>
        
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>