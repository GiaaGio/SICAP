<?php

if(!isset($_GET["action"])){
//	Bootload::load("default");
	Module::loadLayout();
}else{
	Action::load($_GET["action"]);
}
?>