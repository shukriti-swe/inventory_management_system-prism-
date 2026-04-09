<?php

	require_once( '../Controllers/prblentry_controller.php' );
	// $token=$_POST["token"];
  	$prblm_cntrl = new prb_controller();
  	if(isset($_REQUEST["token"]))
  		$token = mysqli_real_escape_string($prblm_cntrl->db->connect() , $_REQUEST["token"]);
  	// echo $token;

  	if($token == "insert"){

  		$type=$_POST["type"];
  		$topic=$_POST["topic"];
  		$problem=$_POST["problem"];
  		$mCost=$_POST["mCost"];
  		$cCost=$_POST["cCost"];
  		$cPp=$_POST["cPp"];
  		$srvcWght=$_POST["srvcWght"];
  		$wPp=$_POST["wPp"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];

		$type = mysqli_real_escape_string($prblm_cntrl->db->connect() , $type);
	  	$topic = mysqli_real_escape_string($prblm_cntrl->db->connect() , $topic);
	  	$problem = mysqli_real_escape_string($prblm_cntrl->db->connect() , $problem);
	  	$mCost = mysqli_real_escape_string($prblm_cntrl->db->connect() , $mCost);
	  	$cCost = mysqli_real_escape_string($prblm_cntrl->db->connect() , $cCost);
	  	$cPp = mysqli_real_escape_string($prblm_cntrl->db->connect() , $cPp);
	  	$srvcWght = mysqli_real_escape_string($prblm_cntrl->db->connect() , $srvcWght);
	  	$wPp = mysqli_real_escape_string($prblm_cntrl->db->connect() , $wPp);
	  	$status = mysqli_real_escape_string($prblm_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($prblm_cntrl->db->connect() , $user);

  		if($prblm_cntrl->insertPrb($topic, $type, $problem, $mCost, $cCost, $cPp, $srvcWght, $wPp, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "update") {
  		$id=$_POST["id"];
  		$type=$_POST["type"];
  		$topic=$_POST["topic"];
  		$problem=$_POST["problem"];
  		$mCost=$_POST["mCost"];
  		$cCost=$_POST["cCost"];
  		$cPp=$_POST["cPp"];
  		$srvcWght=$_POST["srvcWght"];
  		$wPp=$_POST["wPp"];
  		$status=$_POST["status"];
  		$user=$_POST["user"];
  		
      	$id = mysqli_real_escape_string($prblm_cntrl->db->connect() , $id);
		$type = mysqli_real_escape_string($prblm_cntrl->db->connect() , $type);
	  	$topic = mysqli_real_escape_string($prblm_cntrl->db->connect() , $topic);
	  	$problem = mysqli_real_escape_string($prblm_cntrl->db->connect() , $problem);
	  	$mCost = mysqli_real_escape_string($prblm_cntrl->db->connect() , $mCost);
	  	$cCost = mysqli_real_escape_string($prblm_cntrl->db->connect() , $cCost);
	  	$cPp = mysqli_real_escape_string($prblm_cntrl->db->connect() , $cPp);
	  	$srvcWght = mysqli_real_escape_string($prblm_cntrl->db->connect() , $srvcWght);
	  	$wPp = mysqli_real_escape_string($prblm_cntrl->db->connect() , $wPp);
	  	$status = mysqli_real_escape_string($prblm_cntrl->db->connect() , $status);
	  	$user = mysqli_real_escape_string($prblm_cntrl->db->connect() , $user);

  		if($prblm_cntrl->updatePrb($id, $topic, $type, $problem, $mCost, $cCost, $cPp, $srvcWght, $wPp, $status, $user)){
  			echo "true";
  		}else{
  			echo "false";
  		}
  	}

  	elseif ($token == "delete") {
  		$id=$_POST["id"];
	  	$id = mysqli_real_escape_string($prblm_cntrl->db->connect() , $id);

  		$delete_data = $prblm_cntrl->deletePrb($id);
  		if ($delete_data) {
  			echo "true";
  		}
  		else{
  			echo "false";
  		}

  	}

  	elseif ($token == "countrow") {

  		$user = $_POST["user"];

      	$user = mysqli_real_escape_string($prblm_cntrl->db->connect() , $user);

  		$countrow = $prblm_cntrl->countPrb($user);
  		
		echo $countrow;
  	}

  	elseif ($token == "view") {

  		$user = $_REQUEST["user"];

      	$user = mysqli_real_escape_string($prblm_cntrl->db->connect() , $user);
      	
      	$limit = 15;
	    if (isset($_GET["page"])) { $page  = $_GET["page"]; } else { $page=1; };  
	    $start_from = ($page-1) * $limit;  


  		$prb_data = $prblm_cntrl->prblInfo($user,$start_from,$limit);
  		// $table = "<table class='table table-striped table-hover table-bordered' id='bootstrap-table' data-page-length='5'> <thead class='text-primary'><tr><th>ID</th><th>Name</th><th>Action</th></tr></thead><tbody>";
  		$table = "";
  		if($prb_data != false){
  			if(mysqli_num_rows($prb_data)>0)
			{
				while($fetch_data = mysqli_fetch_array($prb_data,MYSQLI_ASSOC)){
					$table .= "<tr style='text-align: center;'>";
					$table .= "<td>";
					$table .= $fetch_data['id'];
					$table .= "</td>";
					$table .= "<td><b>";
					$table .= $fetch_data['dept']."#".$fetch_data['prblmtype']."<br>-".$fetch_data['topic']."#".$fetch_data['prb_topic'];
					$table .= "</b></td>";
					$table .= "<td>";
					$table .= $fetch_data['porblem'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['mrktsrvc_cost'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['intersrvc_cost'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['costPpoint'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['srvc_weight'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['weighPtpoint'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
					$table .= "</td>";
			        $table .= "<td>";
			        $table .= $fetch_data['added_by'];
			        $table .= "</td>";
			        $table .= "<td>";
			        $table .= $fetch_data['status'];
			        $table .= "</td>";
					$table .= "<td  style='text-align: right;'>";
					$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
  						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
				}
			}
  		}

		echo $table;
  	}
  	elseif ($token == "srcview") {

  		$user = $_REQUEST["user"];
  		$srcvalue = $_REQUEST["srcvalue"];

      	$user = mysqli_real_escape_string($prblm_cntrl->db->connect() , $user);
      	$srcvalue = mysqli_real_escape_string($prblm_cntrl->db->connect() , $srcvalue);

  		$prb_data = $prblm_cntrl->srcPrb($user,$srcvalue);

  		$table = "";
  		if($prb_data != false){
  			if(mysqli_num_rows($prb_data)>0)
			{
				while($fetch_data = mysqli_fetch_array($prb_data,MYSQLI_ASSOC)){
				$table .= "<tr style='text-align: center;'>";
					$table .= "<td>";
					$table .= $fetch_data['id'];
					$table .= "</td>";
					$table .= "<td><b>";
					$table .= $fetch_data['dept']."#".$fetch_data['prblmtype']."<br>-".$fetch_data['topic']."#".$fetch_data['prb_topic'];
					$table .= "</b></td>";
					$table .= "<td>";
					$table .= $fetch_data['porblem'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['mrktsrvc_cost'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['intersrvc_cost'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['costPpoint'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['srvc_weight'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= $fetch_data['weighPtpoint'];
					$table .= "</td>";
					$table .= "<td>";
					$table .= ($fetch_data['updated_at'] == "" ? $fetch_data['created_at'] : $fetch_data['updated_at']);
					$table .= "</td>";
			        $table .= "<td>";
			        $table .= $fetch_data['added_by'];
			        $table .= "</td>";
			        $table .= "<td>";
			        $table .= $fetch_data['status'];
			        $table .= "</td>";
					$table .= "<td  style='text-align: right;'>";
					$table .= "<button type='button' class='edit' title='Edit' style='margin-left:5px; width: 35px; height: 25px;' ><i class='fa fa-edit' style='color:#000; font-size: 20px'></i></button>
  						    <button type='button' class='delete' title='Delete' style='margin-left:5px; width: 35px; height: 25px;'><i class='fa fa-trash' style='color:red; font-size: 20px'></i></button></td></tr>";
				}
			}
  		}

		echo $table;
  	}
  	elseif($token == "showPrbTopic"){

      $topic_data = $prblm_cntrl->allTopic();
      $option = "";
      if($topic_data != false){
        if(mysqli_num_rows($topic_data)>0)
        {
          $option .= "<option value='null'>Select Problem Topic</option>";
          while($fetch_data = mysqli_fetch_array($topic_data,MYSQLI_ASSOC)){
            $option .= "<option value='";
            $option .= $fetch_data['id'];
            $option .= "'>";
            $option .= $fetch_data['topic'];
            $option .= "</option>";
          
          }
        }
      }
      echo $option;
    }
    elseif($token == "getTopicInfo"){

    	$topicid = $_REQUEST["topicid"];
	    $topicdata = $prblm_cntrl->getTopicInfo($topicid);
	    $data = "";
	    if($topicdata != false){
	        if(mysqli_num_rows($topicdata)>0)
	        {
	          	
	          	if($fetch_data = mysqli_fetch_array($topicdata,MYSQLI_ASSOC)){
					$data .= $fetch_data['prblmtype']."#".$fetch_data['dept'];
					
	          
	          	}
	        }
	    }
	    echo $data;
    }
  	else{
  		return false;
  	}
?>

