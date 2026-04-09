<?php  

//connect to the database 
// $connect = mysql_connect("localhost","username","password"); 
// mysql_select_db("mydatabase",$connect); //select the table 
// 

// $jsonarray = array();


$item1 = array();

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASSWORD", "");
define("DB_DATABASE", "db_inventory_mngt");
$connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');

if (@$_FILES[csv][size] > 0) { 

    //get the csv file 
    $file = @$_FILES[csv][tmp_name]; 
    $handle = fopen($file,"r"); 
    $c = 2;

$file = fopen($file,"r");
	while(! feof($file))
	{
   /// Staff API & Info
    
    // $data = (fgetcsv($file));
    // // echo "http://172.17.4.235:90/hrisapi.svc/Staff/".$data[0]."<br>";
    // $json = file_get_contents("http://172.17.4.235:90/hrisapi.svc/Staff/".$data[0]);
    // $data1 = json_decode($json, true);
    // // echo "<br>";
    // echo "<pre>";
    // print_r($data1);

/// format [{"item":"HDD","value":"500 GB"},{"item":"RAM","value":"1 GB"}]

    $data = (fgetcsv($file));
    // echo $data[1];

    $con =  mysqli_query($connect, "INSERT INTO  `db_inventory_mngt`.`inv_ls_location`(`location`,`country`,`address`,`status`,`added_by`)
             VALUES('$data[1]','1','$data[2]','1','36948') ON DUPLICATE KEY UPDATE `location` = '$data[1]', `country` = '1', `address` = '$data[2]',`status`='1',`added_by`='36948' ");
    echo "Affected rows: $c" . mysqli_affected_rows($connect);
// 1st way....

    // $item ['Processor'] = $data[0];
    // $item ['RAM'] = $data[1];
    // $item ['HDD'] = $data[2];
    // $item ['Display'] = $data[3];
    // $item ['Battery'] = $data[4];

// 2nd way
    // $jsonarray = array();
    // $item ['item'] = "Processor";
    // $item ['value'] = $data[0];
    // array_push($jsonarray, $item);
    // $item ['item'] = "RAM";
    // $item ['value'] = $data[1];
    // array_push($jsonarray, $item);
    // $item ['item'] = "HDD";
    // $item ['value'] = $data[2];
    // array_push($jsonarray, $item);
    // $item ['item'] = "Motherboard";
    // $item ['value'] = $data[3];
    // array_push($jsonarray, $item);
    // $item ['item'] = "Monitor";
    // $item ['value'] = $data[4];
    // array_push($jsonarray, $item);
    // $item ['item'] = "Monitor Size";
    // $item ['value'] = $data[5];
    // array_push($jsonarray, $item);

    // array_push($item1, $jsonarray);

// echo json_encode($jsonarray)."<br>";
    // $item ['RAM'] = $data[1];
    // $item ['HDD'] = $data[2];
    // $item ['Display'] = $data[3];
    // $item ['Battery'] = $data[4];

    

    // echo "<pre>";
    // print_r($data);


    // print json_encode(fgetcsv($file));
		
		// $con =  mysqli_query($connect, "INSERT INTO  `db_inventory_mngt`.`inv_p_brand_info`(`brand`)
		// 			VALUES('$data[0]') ON DUPLICATE KEY UPDATE `brand` = '$data[0]'");
  //       echo "Affected rows: $c" . mysqli_affected_rows($connect);
	}


fclose($file);

    //redirect 
    // header('Location: csv_to_mysql.php?success=1'); die; 

} 

?> 

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd"> 
<html xmlns="http://www.w3.org/1999/xhtml"> 
<head> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /> 
<title>Import a CSV File with PHP and MySQL</title> 
</head> 

<body> 

<?php if (!empty(@$_GET[success])) { echo "<b>Your file has been imported.</b><br><br>"; } //generic success notice ?> 

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1"> 
  Choose your file: <br /> 
  <input name="csv" type="file" id="csv" /> 
  <input type="submit" name="Submit" value="Submit" /> 
</form> 

</body> 
</html> 