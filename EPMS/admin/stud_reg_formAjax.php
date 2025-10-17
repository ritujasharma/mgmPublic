<?php
require_once("../shared/config.php");
require_once("../shared/ParamConfig.php");
if(COLLEGE_MASTER_MODE=="TECHNICAL" and PARAM_CONFIG_MODE!="MUHS")
{
	include 'stud_reg_formAjaxTechnical.php';
}
if(COLLEGE_MASTER_MODE=="HELATH_SCIENCE" and PARAM_CONFIG_MODE=="MUHS")
{
	include 'stud_reg_formAjaxHealthScience.php';
}