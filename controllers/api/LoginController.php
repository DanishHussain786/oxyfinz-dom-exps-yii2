<?php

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
    $request = Yii::$app->request->post();
    $user = User::findOne(['email' => $request['email']]);

    if (!$user || !Yii::$app->getSecurity()->validatePassword($request['password'], $user->password_hash)) {
      throw new UnauthorizedHttpException('Invalid credentials.');
    }

    $payload = [
      'iss' => 'localhost', // Issuer
      'aud' => 'localhost',
      'iat' => time(),       // Issued at
      'exp' => time() + 3600, // 1 hour expiration
      'uid' => $user->id,
    ];

    $jwt = JWT::encode($payload, Yii::$app->params['jwtSecretKey'], 'HS256');

    return ['token' => $jwt];
  }

  
}
