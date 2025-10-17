<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
?>
<!DOCTYPE html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style type="text/css">
.table>thead>tr>th{vertical-align: middle!important;}
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #eee;
}
.mytable>tbody>tr>td{
    border-right: 0px;
}
.mytable{
    width: 100%;
    table-layout: fixed;
}

.mytable tbody{
  display:block;
  width: 100%;
  overflow: auto;
  height: 300px;
   border: 1px solid #ccc;
}
.mytable tbody tr{
    display: inline-table;
    width: 100%;
}
.mytable thead tr {
   display: inline-table;
   width: 100%;
}
.top-table tr td {
    border-top: none!important;
	font-size:12px!important;
}
.top-table tr th {
    border: 1px solid #d8d6d4;} 
.panel-default>.panel-heading{
    padding: 10px!important;
    text-align: center!important;
    font-size: 14px!important;
    text-transform: uppercase!important;
}
.custom-btn{padding: 5px 30px;
background-color: #be923e;
color: #fff;
font-size: 11.5px;
text-transform: capitalize;
letter-spacing: 1;}
.btn-check{background-color: #be923e;
color: #fff;
font-size: 11px;
text-transform: capitalize;}
</style>
<script type="text/javascript">
    function check()
{
    var html_elements = ['sel_sup_fact','sel_faculty'];
    var html_captions = ['Select Super Faculty','Select Faculty'];
    for (var i = 0, len = html_elements.length; i < len; i++)
    {
        var html=html_elements[i];
        var spj=html_captions[i];
        var avg=document.getElementsByName(html)[0].value;
        if(avg=='')
        {
            alert("Please " + spj + "...!");
            document.getElementById(html).focus();
            return false;
        }   
    }
    document.assign_desig.action="assign_desig_save.php";
    return true;
}

    function do_this(){
    var checkboxes = document.getElementsByName('assign[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }
    else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}
</script>
</head>
<body>
<?
$btn_val='Save';
?>
<div class="container-fluid">
<form method="post" name="assign_desig" autocomplete="off">
    <div class="panel panel-default">
        <div class="panel-heading"><strong>Assign Designation</strong></div>
        <div class="panel-body" style="background-color:#eeeeee;">
            
            <div class="table-responsive col-md-8 col-md-offset-2">
                <table class="table table-responsive top-table" border="0" width="100%" style="margin-bottom:0px;">
                    <tr>
                        <td width="30%">
                            <?  select_Sfaculty("1","1","","form-control input-sm",$disabled);?>
                        </td>
                        <td width="30%">
                            <? select_faculty("","1","","","form-control input-sm",""); ?>
                        </td>
                        <td width="20%">
                            <div style="margin-top:22px;">
                            <input type="submit" name="btn_save" id="btn_save" onclick="return check()" class="btn custom-btn" value="<? echo $btn_val; ?>">
                            <a href="assign_desig.php"><input class="btn custom-btn" type="button" name="btn_back" value="Back" /></a>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <?if($sel_sup_fact!="" and $sel_faculty!=""){?>
    <?
        $check_query ="select * from ".TABLE_ASSIGN_DESIGNATION." where SFacId = '$sel_sup_fact' and CfFacId = '$sel_faculty'";
        $check_result = fexecute($check_query);
        //$check_rows = farray_fetch($check_result);
        while($check_rows = farray_fetch($check_result))
        {
            $already_assign_id[] = $check_rows['DesId'];
        }
    ?>
    <div class="col-md-8 col-md-offset-2">
        <?php
            $query = "select * from " . TABLE_DESIGMASTER ." where DesStat ='1'";
            $result = fexecute($query);
            $m_count = 0;
        ?>
        <table class="mytable table table-responsive">
            <thead>
            <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
            <th width="5%">Sr. No.</th>
            <th width="40%">Designation Name</th>
            <th width="5%" style="text-align: center;">Assign 
            <input type="button" id="toggle" class="btn btn-check" value="Select All" onClick="do_this()" /></th>
            </tr>
            </thead>
            <tbody>
            <?
            while($rows = farray_fetch($result))
            {   
                $Designation_Id = $rows['DesId'];
                $Designation_Name = $rows['DesName'];
               // $Designation_Type = $rows['DesType'];
                $m_count ++;
            ?>
            <tr>
                <td width="5%"><? echo $m_count; ?></td>
                <td width="40%"><? echo $Designation_Name; ?></td>
                <td width="6%"  style="text-align: center;"><input type="checkbox" name="assign[]" value="<? echo $Designation_Id ;?>" <?php if (in_array ($Designation_Id,$already_assign_id)){ echo "checked"; }?>></td>
            </tr>
           <?}?>
            </tbody>
        </table>
        
    </div>
    <?}?>
</form>
</div>
<? require_once("../shared/footer.php");?>
</body>
</html>