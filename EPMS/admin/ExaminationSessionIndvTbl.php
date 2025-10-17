<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
</style>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>PRNo.</th>
                    <th>Roll No.</th>
                    <th>Name</th>
                    <th style="text-align:center"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                </tr>
            </thead>
            <tbody>
                <?
				$CgCond="";
				if($sel_college!='')
				{
					$CgCond=" and EfCgId='$sel_college'";
				}
				$CateCond="";
				if($ExamType!='')
				{
					if($ExamType=='1'){ $Cate='R'; }elseif($ExamType=='2'){ $Cate='X'; }
					$CateCond=" and EfCate='$Cate'";
				}
                $SqlExmFrm="select EfRollNo, EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfEmId='$EmId' $CgCond $CateCond";
                $ResExmFrm=fexecute($SqlExmFrm);
                while($DataExmFrm=farray_fetch($ResExmFrm))
                {
                    extract($DataExmFrm);
                    $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
                    $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                    $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                    $StudName=$DataQueryicrregnforms['FullName'];
                    $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                    $PROV_PRN_IDENTIFIER='';
                    
                    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                    {
                        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                    }
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$Count; ?></td>
					<td><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
                    <td><? echo $EfRollNo; ?></td>
					<td><? echo $StudName; ?></td>
					<td style="text-align:center">
						<input type="checkbox" name="ChkRgNo[]" id="ChkRgNo[]" value="<? echo $EfRgId; ?>">
					</td>
                </tr>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>