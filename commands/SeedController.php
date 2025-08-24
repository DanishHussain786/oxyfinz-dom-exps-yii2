<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
**/

namespace app\commands;

use Yii;
use yii\console\Controller;
use app\models\User;

class SeedController extends Controller {
  public function actionUsers() {
    $users = [
      [
        'full_name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => '12345678@9',
      ],
      [
        'full_name' => 'Test User',
        'email' => 'test@example.com',
        'password' => '12345678@9',
      ],
    ];

    foreach ($users as $usr) {
      if (!User::findOne(['email' => $usr['email']])) {
        $user = new User();
        $user->full_name = $usr['full_name'];
        $user->email = $usr['email'];
        $user->password = Yii::$app->getSecurity()->generatePasswordHash($usr['password']);
        if ($user->save()) {
          echo " ✅ Seeded: {$usr['email']}\n";
        } else {
          echo " ❌ Failed: {$usr['email']}\n";
          print_r($user->getErrors());
        }
      }
    }
  }
}