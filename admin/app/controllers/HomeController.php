<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Dashboard;


 class HomeController extends Controller
 {
  

    public function index()
    {   
        $id =  Session::get('user_id');
        $email = Session::get('email');
        $admin_name = Session::get('first_name'); 
        $parts = explode(" ", trim($admin_name));
        $firstName = $parts[0];
        $first_parts = substr($firstName, 0, 2);
        $stats  = Dashboard::getDashboardStats();
        $roles = Dashboard::getUsersByRole();
        $recentUsers = Dashboard::getRecentUsers(5);


        // i configure the id in the sms database to make it dup, make it fk
       
        $this->render('/home',
        ['name' => $admin_name,
        'first_two' => $first_parts,
        'email'=>$email,
        'stats' => $stats,
        'roles' =>$roles ,
        'recentUsers' => $recentUsers
        ]);

    }

  

    
 }
 