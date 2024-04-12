<?php
include("connect.php");
if(isset($_GET['id_doctor']))
{
$id = mysqli_real_escape_string($connection, $_GET['id_doctor']);
$query  = "DELETE FROM doctor ";
$query .= "WHERE Doctor_id = '{$id}'";
$query .= "LIMIT 1";
$result = mysqli_query($connection, $query);
        
       if ($result && mysqli_affected_rows($connection) == 1) 
            {
        // Success
        // redirect_to("somepage.php");
        header('location: ../backend_admin/shwo_docktor.php');
            } else {
        // Failure
        // $message = "Subject delete failed";
        die("Database query failed. " .
 mysqli_error($connection));
            		}
   		 };
		 
if(isset($_GET['id_st']))
{
$idst = mysqli_real_escape_string($connection, $_GET['id_st']);
$query2  = "DELETE FROM student ";
$query2.= "WHERE id_Student = '{$idst}'";
$query2.= "LIMIT 1";
$result2= mysqli_query($connection, $query2);
        
       if ($result2 && mysqli_affected_rows($connection) == 1) 
            {
        // Success
        // redirect_to("somepage.php");
        header('location: ../backend_admin/shwo_studen.php');
            } else {
        // Failure
        // $message = "Subject delete failed";
        die("Database query failed. " .
 mysqli_error($connection));
            		}
   		 };
		 

if(isset($_GET['id_newo']))
{
$id_nwo = mysqli_real_escape_string($connection, $_GET['id_newo']);
$query3  = "DELETE FROM newos_privet_usr ";
$query3.= "WHERE id_newos = '{$id_nwo}'";
$query3.= "LIMIT 1";
$result3= mysqli_query($connection, $query3);
        
       if ($result3 && mysqli_affected_rows($connection) == 1) 
            {
        // Success
        // redirect_to("somepage.php");
        header('location: ../backend_doctor/hostory_newos.php');
            } else {
        // Failure
        // $message = "Subject delete failed";
        die("Database query failed. " .
 mysqli_error($connection));
            		}
   		 }






?>