<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
 **/

namespace app\components;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\web\UnauthorizedHttpException;

class CustomHttpBearerAuth extends HttpBearerAuth {
  public function handleFailure($response) {
    $response->setStatusCode(401);
    $response->data = [
      'success' => false,
      'message' => 'Invalid or missing token.',
      'statusCode' => 401,
      'data' => null,
      'error' => [
        'code' => 401,
        'message' => 'Your token is missing or not valid.',
        'details' => [],
      ]
    ];

    $response->send();
    Yii::$app->end();
  }
}
