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
use yii\helpers\Url;
use app\components\CustomHttpBearerAuth;

class AuthController extends ApiController {
  public $enableCsrfValidation = false;
  // public $modelClass = 'app\models\User'; // The model it will manage

  // Use Bearer Token Authentication (JWT)
  public function behaviors() {
    $behaviors = parent::behaviors();

    unset($behaviors['authenticator']);

    // Add CORS filter first
    $behaviors['corsFilter'] = [
      'class' => \yii\filters\Cors::class,
      'cors' => [
        'Origin' => ['http://localhost:8000'],
        'Access-Control-Allow-Credentials' => true,
        'Access-Control-Request-Method' => ['GET', 'POST', 'OPTIONS', 'PUT', 'DELETE'],
        'Access-Control-Request-Headers' => ['*'],
        'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type', 'X-Requested-With', 'X-CSRF-TOKEN'],
      ],
    ];

    $behaviors['authenticator'] = [
      'class' => CustomHttpBearerAuth::class,
      'except' => ['options', 'index'],
    ];
    return $behaviors;
  }

  public function actionIndex() {
    $email = Yii::$app->request->post('email');
    $password = Yii::$app->request->post('password');
    if (!$email || !$password) {
      return $this->errorResponse('Email and password are required.', 401);
    }

    $user = User::findOne(['email' => $email]);
    if (!$user || !Yii::$app->getSecurity()->validatePassword($password, $user->password)) {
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
      'redirect_url' => Url::to(['/api/expense'], true),
    ], 'User is logged-in successful.', 200);
  }

  public function actionOptions($id = null) {
    return $this->asJson(['status' => 'ok']);
  }
}
