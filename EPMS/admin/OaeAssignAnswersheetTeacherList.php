<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center;">No.</th>
            <th style="text-align:left;">Examiner Name</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
<?php
$SrNo=0;

$SearchCond="";
if($_GET['spcl_value']=='ShowTeachers'){
    if($SearchFor==''){
        new_alert('fa fa-warning', 'WARNING', 'Kindly enter examiner name to search...!', 'Red', 'close','','','','SearchFor');
        exit();
    }
    else{
        $SearchFor=trim($SearchFor);
        $SearchCond=" and (Fname like '%$SearchFor%' or Mname like '%$SearchFor%' or Lname like '%$SearchFor%')";
    }
}

$SqlExaminerInfo="select Id, Fname, Mname, Lname from CtUserInfo where UsrRole IN ('OAE1','R1') and IsActive=1 $SearchCond";
$ResExaminerInfo=fexecute($SqlExaminerInfo);
while($GetExaminerInfo=farray_fetch($ResExaminerInfo)){
    extract($GetExaminerInfo);
    ?>
        <tr>
            <td style="text-align:center;"><?php echo ++$SrNo;?></td>
            <td style="text-align:left;"><?php echo $Fname." ".$Fname." ".$Lname;?></td>
            <td style="text-align:center;"><input type='checkbox' name="ArrOfExaminers[]" id="ArrOfExaminers[]" value="<?php echo $Id; ?>"></td>
    <?php
}
?>
    </tbody>
</table>