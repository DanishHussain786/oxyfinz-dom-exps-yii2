<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
 **/

namespace app\controllers\api;

use Yii;
use yii\rest\Controller;
use app\models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use yii\web\UnauthorizedHttpException;
use app\components\ApiController;

class LoginController extends ApiController {
  public $enableCsrfValidation = false;
  // public $modelClass = 'app\models\User'; // The model it will manage

  public function actionIndex() {
    // $request = Yii::$app->request->post();

    $email = Yii::$app->request->post('email');
    $password = Yii::$app->request->post('password');
    if (!$email || !$password) {
      return $this->errorResponse('Email and password are required.', 401);
    }

    $user = User::findOne(['email' => $request['email']]);
    if (!$user || !Yii::$app->getSecurity()->validatePassword($password, $user->password_hash)) {
      return $this->errorResponse('Invalid credentials.', 401);
    }

    // Build JWT
    $payload = [
      'uid' => $user->id,
      'email' => $user->email,
      'full_name' => $user->full_name,
      'iss' => 'localhost', // Issuer
      'aud' => 'localhost',
      'iat' => time(),       // Issued at
      'exp' => time() + 3600, // 1 hour expiration
    ];

    $jwt = JWT::encode($payload, Yii::$app->params['jwtSecretKey'], 'HS256');

    return $this->successResponse([
      'token' => $jwt,
      'expires_in' => 3600,
      'user' => [
        'id' => $user->id,
        'email' => $user->email,
        'username' => $user->username ?? null,
      ],
    ], 'User is logged-in successful.', 200);
  }
}
