 <?php
$host = "localhost";
$username = "root";
$password = "";
$database_name = "test ";

$conn = new mysqli($host,$username,$password,$database_name);

if(isset($_POST["login"])){
    $email_from = $_POST["email"];
    $password_from = $_POST["password"];
    
    $sql_select ="SELECT * FROM users where email = '$email_form'";
    $result = $conn->query($sql_select);
    if($result->num_rows>=1);{
        $hased_password = $result-> fetch_assoc()["password"];
        if( password_verify ($password_from,$hased_password)){
              each "lgin data true";
        }else{
            echo"login data false";
        }

    }
     
       
    

}