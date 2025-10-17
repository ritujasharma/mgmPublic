<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 840px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>

</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="assign_center" id="assign_center" method="POST" autocomplete="off">
	
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong> Block Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-2">
				<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#Exam","",".body_overlay","Exam")'); ?>
				</div>
				<div class="col-md-2" id="Exam">
				<?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
				'ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#Faculty","",".body_overlay","Faculty")');?>
				</div>
                <?
                    if ($_SESSION['CgId']!='')
                    {
                        $CgId=$_SESSION['CgId'];
                        $CentCond="and CenterId='$CgId'";
                    }
                ?>
                <div class="form-group col-md-4" id="Faculty">
                <?
                    select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond)",'ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#ShowList","",".body_overlay","ShowList")');
                ?>
                </div>
				<div class="col-md-1">
						<input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#ShowMesg","",".body_overlay","Btn_save")'>
                </div>
                <div class="col-md-1">  
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
				
			</div>	
		</div>
	</div>
</div>
<div id="ShowList">
</div>
<div id="ShowMesg">

</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
<script type="text/javascript">
	function isNumber(evt) {
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9){
      alert("Please enter numbers only");
            return false;
      }

        return true;
    }

function addFields(block,capacity,CgId,Intakecap){
    var number = document.getElementById(block).value;
    if (+number > +Intakecap) 
    {//alert(capno);
    	//alert('You Can Not Enter No Of Block Greater Than Intake Capacity...!');
        var container = document.getElementById(capacity);
        while (container.hasChildNodes()) {

            container.removeChild(container.lastChild);
        }
    	return false;
    }

    var container = document.getElementById(capacity);
    while (container.hasChildNodes()) {

        container.removeChild(container.lastChild);
    }
    for (i=1;i<=number;i++){ 
       // container.appendChild(document.createTextNode(a + (i+1)));
        var input = document.createElement("input");
        var capno = 'BlockCapacity'+CgId;
        input.type = "text";
        input.placeholder = "Enter No Only";
        input.name = capno.concat(i);
        input.id = capno.concat(i);
        var blockid= capno.concat(i);
        container.appendChild(input);
        container.appendChild(document.createElement("br"));
        $("#"+blockid).attr('maxlength',4);
    }
}
</script>
</body>
</html>