<?php

// $ldapConnection = ldap_connect("prgdc01.prangroup.com");
// echo $ldapBind = ldap_connect($ldapConnection, 'property', '209567');

// echo $ad = ldap_connect("prgdc01.prangroup.com") or
//                   die("Couldn't connect to AD!");
//      ldap_set_option($ad, LDAP_OPT_PROTOCOL_VERSION, 3);
// echo $bd = ldap_bind($ad,"209567@prgdc01.prangroup.com","209567")
//           or die("Couldn't bind to AD!");
// echo gethostbyaddr($_SERVER['REMOTE_ADDR']);
// $username = 'prangroup.com\20475';
// $password = 'caoclclh2so4~';
// $server = '172.17.4.3';
// $domain = '@prangroup.com';
// $port = 389;

// $ldap_connection = ldap_connect($server, $port);
// if (!$ldap_connection) {
//     exit('Connection failed');
// }

// // Help talking to AD
// ldap_set_option($ldap_connection, LDAP_OPT_PROTOCOL_VERSION, 3);
// ldap_set_option($ldap_connection, LDAP_OPT_REFERRALS, 0);

// $bind = @ldap_bind($connection, $username, $password);
// if (!$bind) {
//     exit('Binding failed');
// }

// This is where you can do your work
// echo 'Hello from LDAP';

// ldap_close($ldap_connection);

    // echo "<br>";
    // echo "<pre>";
    // print_r($array);


function getRealIpAddr()
{
    if (!empty($_SERVER['HTTP_CLIENT_IP']))   //check ip from share internet
    {
      $ip=$_SERVER['HTTP_CLIENT_IP'];
    }
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR']))   //to check ip is pass from proxy
    {
      $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
      $ip=$_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}


$user_ip = getRealIpAddr();

echo $user_ip;


// $dn = "CN=CS-MIS-HW-System-SM-Ataur,OU=CS,OU=PRC_Users,DC=prangroup,DC=com";
	// $dn = "OU=CS,OU=PRC_Users,DC=prangroup,DC=com"; //CS PRC PASSWORD
// echo 'Name ' . get_current_user();
// $username = getenv('USERNAME') ?: getenv('USER');
// echo $username; // e.g. root or www-data
// echo $ip = getenv('REMOTE_ADDR', true) ?: getenv('REMOTE_ADDR');

// echo $a;

$username=shell_exec("echo %username%" );
echo ("username : $username" );

$dn = "OU=CS,OU=PRC_Users,DC=prangroup,DC=com";

    $attributes = array("displayname", "name", "E-Mail Address");

    $filter = "(cn=*)";

    echo $ad = ldap_connect("ldap://prgdc01.prangroup.com")
          or die("Couldn't connect to AD!");

	ldap_set_option($ad, LDAP_OPT_PROTOCOL_VERSION, 3);

    echo $bd = @ldap_bind($ad,"CN=CS-MIS-HW-System-SM-Ataur,OU=CS,OU=PRC_Users,DC=prangroup,DC=com",base64_decode("Y2FvY2xjbGgyc280fg=="))
          or die("Couldn't bind to AD!");

    $result = ldap_search($ad, $dn, $filter, $attributes);

    $entries = ldap_get_entries($ad, $result);
$i=0;
    for ($i=0; $i<$entries["count"]; $i++)
    {
        echo @$entries[$i]["name"]
             [0]."(".@$entries[$i]["E-Mail Address"][0].")<br />";
    }
echo $i;

    ldap_unbind($ad);

/**
 * Created by Joe of ExchangeCore.com
 */
// if(isset($_POST['username']) && isset($_POST['password'])){

//     $adServer = "ldap://prgdc01.prangroup.com";
	
//     $ldap = ldap_connect($adServer);
//     $username = $_POST['username'];
//     $password = $_POST['password'];

//     $ldaprdn = 'mydomain' . "\\" . $username;

//     ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
//     ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);

//     $bind = @ldap_bind($ldap, '209567', '');


//     if ($bind) {
//         $filter="(sAMAccountName=$username)";
//         $result = ldap_search($ldap,"dc=MYDOMAIN,dc=COM",$filter);
//         ldap_sort($ldap,$result,"sn");
//         $info = ldap_get_entries($ldap, $result);
//         for ($i=0; $i<$info["count"]; $i++)
//         {
//             if($info['count'] > 1)
//                 break;
//             echo "<p>You are accessing <strong> ". $info[$i]["sn"][0] .", " . $info[$i]["givenname"][0] ."</strong><br /> (" . $info[$i]["samaccountname"][0] .")</p>\n";
//             echo '<pre>';
//             var_dump($info);
//             echo '</pre>';
//             $userDn = $info[$i]["distinguishedname"][0]; 
//         }
//         @ldap_close($ldap);
//     } else {
//         $msg = "Invalid email address / password";
//         echo $msg;
//     }

// }else{
?>

<script type="text/javascript">
	function getUserName(){
    var wmi = GetObject("winmgmts:{impersonationLevel=Impersonate}\\\\.\\root\\cimv2");
    var query = "Select * From win32_computersystem";
    e = new Enumerator(wmi.ExecQuery(query));
    var data = e.item();
    alert("UserName is" + data.UserName);
    var username = data.UserName;
    document.foo.engineer.value = username;
    document.foo.engineerName.value = username; 
}

</script>
<input type="text" onchange="getUserName();" />
    <!-- <form action="#" method="POST">
        <label for="username">Username: </label><input id="username" type="text" name="username" /> 
        <label for="password">Password: </label><input id="password" type="password" name="password" />        <input type="submit" name="submit" value="Submit" />
    </form> -->
