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
use app\components\ApiController;
use app\components\CustomHttpBearerAuth;

class UserController extends ApiController {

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
        'Access-Control-Allow-Headers' => ['Authorization', 'Content-Type', 'X-Requested-With'],
      ],
    ];

    $behaviors['authenticator'] = [
      'class' => CustomHttpBearerAuth::class,
      'except' => ['options', 'login'],
    ];
    return $behaviors;
  }

  public function actionProfile() {
    if (Yii::$app->user->isGuest || Yii::$app->user->identity === null) {
      return $this->errorResponse('Unauthorized', 401);
    }
    return $this->successResponse(Yii::$app->user->identity, 'User profile is successfully retrieved.');
  }
}
