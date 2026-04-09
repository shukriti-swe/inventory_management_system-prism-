<?php  

//connect to the database 
// $connect = mysql_connect("localhost","username","password"); 
// mysql_select_db("mydatabase",$connect); //select the table 
// 

// $jsonarray = array();


$item1 = array();

    // online
    define("DB_HOST", "localhost");
    // define("DB_HOST", "172.17.4.154");
    define("DB_USER", "root");
    define("DB_PASSWORD", "1qaz21`");
    define("DB_DATABASE", "db_inventory_mngt");
    $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');



// define("DB_HOST", "localhost");
// define("DB_USER", "root");
// define("DB_PASSWORD", "");
// define("DB_DATABASE", "db_inventory_mngt");
// $connect=mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_DATABASE) or die('Database Not Connect');

if (@$_FILES[csv][size] > 0) { 

    //get the csv file 
    $file = @$_FILES[csv][tmp_name]; 
    $handle = fopen($file,"r"); 
    $c = 0;

$file = fopen($file,"r");
	while(! feof($file))
	{
        $c ++;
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
    echo $data[1];

    if($c > 1){
        // utlet ID    Location    Address Email   Contact No 1    Contact No 2    Designation Company

        $staffid = trim($data[0]);
    $Location = trim($data[1]);
    $Address = trim($data[2]);
    $Email = trim($data[3]);
    $Contact1 = trim($data[4]);
    $Designation = trim($data[5]);
    $Company = trim($data[6]);

    $con =  mysqli_query($connect, "INSERT INTO `inv_ls_location`(`location`,`country`,`address`,`status`,`added_by`)
             VALUES('$Location','1','$Address','1','37360') ON DUPLICATE KEY UPDATE `location` = '$Location', `country` = '1', `address` = '$Address',`status`='1',`added_by`='37360' ");

    echo "Affected rows Location: $c ------- " . mysqli_affected_rows($connect);
    echo "<br>";
    if($con){
            $con1 =  mysqli_query($connect, " INSERT INTO `inv_staff_info`
                                    (`id`,
                                    `fullname`,
                                    `email`,
                                    `contact1`,
                                    `desg`,
                                    `group`,
                                    `company`,
                                    `dept`,
                                    `country`,
                                    `location`,
                                    `building`,
                                    `status`,
                                    `added_by_id`)
                                    VALUES ('$staffid','$Location','$Email','$Contact1','Showroom/Outlet','3',
                                            (SELECT id FROM inv_os_company WHERE `company` = '$Company'),
                                            (SELECT id FROM inv_os_dept WHERE `dept` = 'Outlet'), '1',
                                            (SELECT id FROM inv_ls_location WHERE `location` = '$Location'),
                                            '0','1','37360')
                                    ON DUPLICATE KEY UPDATE `fullname` = '$staffid', `email`='$Email', `contact1`='$Contact1',
                                    `desg`='Showroom/Outlet',
                                    `group`='3',
                                    `company`=(SELECT id FROM inv_os_company WHERE `company` = '$Company'),
                                    `dept`=(SELECT id FROM inv_os_dept WHERE `dept` = 'Outlet'),
                                    `country`='1',
                                    `location`=(SELECT id FROM inv_ls_location WHERE `location` = '$Location'),
                                    `building`='0',
                                    `status`='1',
                                    `added_by_id`='37360'");
          echo " INSERT INTO `inv_staff_info`
                                    (`id`,
                                    `fullname`,
                                    `email`,
                                    `contact1`,
                                    `desg`,
                                    `group`,
                                    `company`,
                                    `dept`,
                                    `country`,
                                    `location`,
                                    `building`,
                                    `status`,
                                    `added_by_id`)
                                    VALUES ('$data[3]','$data[0]','$data[5]','$data[4]','Showroom/Outlet','3',
                                            (SELECT id FROM inv_os_company WHERE `company` = '$data[6]'),
                                            (SELECT id FROM inv_os_dept WHERE `dept` = 'Outlet'), '1',
                                            (SELECT id FROM inv_ls_location WHERE `location` = '$data[2]'),
                                            '0','1','37360')
                                    ON DUPLICATE KEY UPDATE `fullname` = '$data[0]', `email`='$data[5]', `contact1`='$data[4]',
                                    `desg`='Showroom/Outlet',
                                    `group`='3',
                                    `company`=(SELECT id FROM inv_os_company WHERE `company` = '$data[6]'),
                                    `dept`=(SELECT id FROM inv_os_dept WHERE `dept` = 'Outlet'),
                                    `country`='1',
                                    `location`=(SELECT id FROM inv_ls_location WHERE `location` = '$data[2]'),
                                    `building`='0',
                                    `status`='1',
                                    `added_by_id`='37360' <br>";

            if($con1){
                echo "ssddddAffected rows Otutlet: $c ------- " . mysqli_affected_rows($connect);
            echo "<br>";}

            else{
                echo mysqli_error();
            }

            
    }
    }

    

    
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