<?php
namespace Controllers;

use Models\User\User;
use Cores\EngineCore;
use \Route as Route;
use \PostRoute as PostRoute;

/**
 * Provides routes for logging in/out and registering
 *
 * @author admin
 */
class AuthController
{
    #[PostRoute('login/default')]
    public static function UserLogIn()
    {
        User::LogIn(EngineCore::POST('username'),EngineCore::POST('password'));
	EngineCore::FromWhenceYouCame();
	die();
    }
    #[PostRoute('logout/default')]
    public static function UserLogOut()
    {
        User::LogOut();
	EngineCore::FromWhenceYouCame();
	die();
    }
}
