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
<html>
<head>
<style>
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
</head>
<body>
<form name="sub_list" method="post" autocomplete="off"> 
    <div class="container-fluid">
        <div class="panel panel-default">
			<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
				<div class="col-md-11" style="margin-left:0px; padding-top:1px;"><b>List of Taught Subject</b></div>
				<div class="form-group col-md-1" style="text-align:right; margin-bottom:0px;">
					<!-- <a href='<?//echo $href;?>' class="btn btn-info btn-xs" <?//echo $disabled;?> target="<?//echo $target;?>">Print</a> -->
					<a href='create_taughtsubject_new.php' class="btn btn-info btn-xs">Add</a>
				</div>
			</div>
			<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
				<div class="col-md-12" style="margin-top:10px">
					<div class="col-md-2">
						<? select_faculty("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_course("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_branch("1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_exam("1","","","form-control input-sm",""); ?>
					</div>
				</div>
			</div>
		</div>
		<?if($sel_faculty!="" and $m_sel_course!="" and $sel_branch!="" and $EmId!=""){
            $sql_CtTaughtSub="select * from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' order by EsCode";
            $ressql_CtTaughtSub=fexecute($sql_CtTaughtSub);
        ?>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="text-align:center">Sr No.</th>
                        <th>Subject</th>
                        <th>Paper</th>
                        <th>Part</th>
                    </tr>
                </thead>
                <tbody>
        <?
                $count=0;
                while($data_table=farray_fetch($ressql_CtTaughtSub))
                {
                    $Arr_EsId[]=$EsId=$data_table['EsId'];
                    $Arr_EsCode[]=$EsCode=$data_table['EsCode'];
                    $Arr_EsName[]=$EsName=$data_table['EsName'];
                    $CfNoChld=$data_table['CfNoChld'];
                    $IsPprRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId' limit 1","EsId");
                    if($CfNoChld=="0" or $IsPprRec=="")
                    {
                        $Arr_EsId_Paper[]="NA";
                        $Arr_PaperName[]="NA";
                        $Arr_EsId_Part[]="NA";
                        $Arr_EsName_Part[]="NA";
                    }
                    elseif($CfNoChld!="0" and $IsPprRec!="")
                    {
                        unset($Arr_EsId);
                        unset($Arr_EsCode);
                        unset($Arr_EsName);
                        
                        unset($Arr_PaperName);

                        $SqlPpr="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId' and EsType='P' order by EsThPr";
                        $ResPpr=fexecute($SqlPpr);
                      
                        while($DataPpr=farray_fetch($ResPpr))
                        {
                            $EsId_Paper=$DataPpr['EsId'];
                            $EsThPr_Paper=$DataPpr['EsThPr'];
                            $EsName_Paper=$DataPpr['EsName'];
                            $CfNoChld_Paper=$DataPpr['CfNoChld'];
                            $IsPartRec=get_val("select EsId from CtTaughtSub where EsParent='$EsId_Paper' limit 1","EsId");
                           
                            if($CfNoChld_Paper=="0" or $IsPartRec=="")
                            {
                                $Arr_EsId[]=$EsId;
                                $Arr_EsCode[]=$EsCode;
                                $Arr_EsName[]=$EsName;

                                $Arr_EsId_Paper[]=$EsId_Paper=$DataPpr['EsId'];
                                
                                $Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

                                $Arr_EsId_Part[]="NA";
                                $Arr_EsName_Part[]="NA";
                            }
                            elseif($CfNoChld_Paper!="0" and $IsPartRec!="")
                            {
                                $SqlPart="select EsId, EsName, EsThPr from CtTaughtSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$EsId_Paper' and EsType='E' order by EsThPr";
                                $ResPart=fexecute($SqlPart);
                                while($DataPart=farray_fetch($ResPart))
                                {
                                    $Arr_EsId_Part[]=$DataPart['EsId'];
                                    $EsThPr_Part=$DataPart['EsThPr'];
                                    $EsName_Part=$DataPart['EsName'];
                                    $Arr_EsName_Part[]=$EsThPr_Part." - ".$EsName_Part;
                                    
                                    $Arr_EsId_Paper[]=$EsId_Paper;
                                    $Arr_PaperName[]=$EsThPr_Paper." - ".$EsName_Paper;

                                    $Arr_EsId[]=$EsId;
                                    $Arr_EsCode[]=$EsCode;
                                    $Arr_EsName[]=$EsName;
                                }
                            }
                        }
                    }
                    
                    foreach($Arr_EsId as $key => $value)
                    {
                    ?>
                        <tr>
                            <td style="text-align:center"><?echo ++$count;?></td>
                            <td><?echo $Arr_EsCode[$key]." - ".$Arr_EsName[$key];?></td>
                            <td><?echo $Arr_PaperName[$key];?></td>
                            <td><?echo $Arr_EsName_Part[$key];?></td>
                        </tr>
                    <?
                    }
                    
                    unset($Arr_EsId);
                    unset($Arr_EsCode);
                    unset($Arr_EsName);
                    
                    unset($Arr_EsId_Paper);
                    unset($Arr_PaperName);
                   
                    unset($Arr_EsId_Part);
                    unset($Arr_EsName_Part);
                }
        ?>
                </tbody>
            </table>
        <?}?>
    </div>
</form>
<?php include ("../shared/footer.php");?>
</body>
</html>