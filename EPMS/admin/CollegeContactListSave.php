<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
extract($_POST);
if($_GET['spcl_value']=='ccl_faculty')
{
?>
    <script>
        $(document).ready(function()
        {
            $('.abc').hide();
        });
    </script>    
<?
    $condition=" where CfFcId='$sel_faculty'";
    select_college("1","","","form-control input-sm","",$condition,"",'ajax_combo3("CollegeContactListSave.php","#ColgContactList","#show_contacts","",".body_overlay","ccl_college")');
    $condition="";
}
if($_GET['spcl_value']=='ccl_college')
{
    ?><script>$('.abc').hide();</script><?
    if($sel_college!=""){
        ?><script>$('.abc').show();</script><?
    }
    $cond=" and UsrRole in ('CCR','CCE','CCA','CCEX')";
    if($user_type!=""){
        $cond=" and UsrRole='$user_type'";
    }
    $sql1="select concat(Fname,' ',Mname,' ',Lname) as Name, Gender, MobNo, EmailId, UsrRole from CtUserInfo where FcId='$sel_faculty' and CgId='$sel_college' $cond";
    $res1=fexecute($sql1);
?>
    <div class="col-md-10 col-md-offset-1 table-responsive abc" style="padding:0px;">
        <table id="myTable" class="table table-hover table-striped">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                    <th>Mobile No.</th>
                    <th>Email Id</th>
                    <th>Contact Type</th>
                </tr>
            </thead>
            <tbody>
            <?
                $m_cnt=0;
                while($data_role=farray_fetch($res1)){
                    $Id=$data_role['Id'];
                    $Name=$data_role['Name'];
                    $Gender=$data_role['Gender'];
                    $Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Gender' limit 1","CdDesc");
                    $MobNo=$data_role['MobNo'];
                    $EmailId=$data_role['EmailId'];
                    $UsrRole=$data_role['UsrRole'];
                    if($UsrRole=="CCR"){$UsrRole="Result";}
                    elseif($UsrRole=="CCE"){$UsrRole="Eligibility";}
                    elseif($UsrRole=="CCA"){$UsrRole="Academic";}
                    elseif($UsrRole=="CCEX"){$UsrRole="Exam";}
            ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$m_cnt; ?></td>
                        <td><? echo $Name; ?></td>
                        <td><? echo $Gender; ?></td>
                        <td><? echo $MobNo; ?></td>
                        <td><? echo $EmailId; ?></td>
                        <td><? echo $UsrRole; ?></td>
                    </tr>
            <?
                }
                if($m_cnt==0){
            ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:red;">No Records Found...!</td>
                    </tr>
            <?
                }
            ?> 
            </tbody>
        </table>
    </div>
<?
}
?>