<?php
require("config.php");
$error="";
if(isset($_GET['email']) && isset($_GET['v_code']))
{
    $query = "SELECT * from user WHERE uemail='$_GET[email]' AND verification_code = '$_GET[v_code]'";

    $result = mysqli_query($con,$query);
    

    if($result)
    {
       if(mysqli_num_rows($result)==1 )
       {
        $result_fetch=mysqli_fetch_assoc($result);
        if ($result_fetch['is_verified']==0)
        {
            $update = "UPDATE user SET is_verified='1' WHERE uemail='{$_GET['email']}'";
            if(mysqli_query($con,$update))
            {
                echo"
                <script>
                alert('Email Verified Successful');
                   window.location.href = 'login.php';
                </script>
                ";
            }
            else
            {
                echo"
                <script>
                alert('Cannot run query');
                   window.location.href = 'register.php';
                </script>
                ";
            }
        }
        else
        {
            echo"
        <script>
                alert('Email Already Verifired');
                   window.location.href = 'login.php';
                </script>
                ";
        }
       }
    }
    else
    {
        echo"
        <script>
                alert('Cannot run query');
                   window.location.href = 'register.php';
                </script>
                ";
    }
}
?>