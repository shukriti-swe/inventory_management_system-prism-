<?php

	require_once( '../Controllers/addmenu_controller.php' );
	// $token=$_POST["token"];
  	$menu_cntrl = new menu_controller();
  	if(isset($_POST["token"]))
  		$token = mysqli_real_escape_string($menu_cntrl->db->connect() , $_POST["token"]);
  	// echo $token;


  	if($token == "insert"){
  		$title=$_POST["title"];
  		$url=$_POST["url"];
	
	  	$title = mysqli_real_escape_string($menu_cntrl->db->connect() , $title);
	  	$url = mysqli_real_escape_string($menu_cntrl->db->connect() , $url);

  		if($menu_cntrl->insertMenu($title, $url)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$id=$_POST["id"];
  		$title=$_POST["title"];
  		$url=$_POST["url"];
	
	  	$title = mysqli_real_escape_string($menu_cntrl->db->connect() , $title);
	  	$url = mysqli_real_escape_string($menu_cntrl->db->connect() , $url);


  		if($menu_cntrl->updateMenu($id, $title, $url)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($menu_cntrl->db->connect() , $id);

  		$delete_data = $menu_cntrl->deleteMenu($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "view") {


  		$menu_data = $menu_cntrl->MenuInfo();
  	
  		$table = "";
  		if($menu_data != false){
  			if(mysqli_num_rows($menu_data)>0)
  			{
  				while($fetch_menu = mysqli_fetch_array($menu_data,MYSQLI_ASSOC)){
  				$table .= "<tr style='text-align: center;'>";
  				$table .= "<td>";
  				$table .= $fetch_menu['id'];
  				$table .= "</td>";
  				$table .= "<td><b>";
  				$table .= $fetch_menu['title'];
  				$table .= "</b></td>";
		        $table .= "<td>";
		        $table .= $fetch_menu['url'];
		        $table .= "</td><td  style='text-align: right;'>";
  				$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'>mode_edit</i></button>
  						    <button type='button' class='delete' id='deleteee' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";

  				}
  			}
  		}
	
		echo $table;
  	}
    
  	else{
  		return false;
  	}
?>

