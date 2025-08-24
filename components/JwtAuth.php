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
use yii\filters\auth\AuthMethod;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use yii\web\UnauthorizedHttpException;

class JwtAuth extends AuthMethod {
  public function authenticate($user, $request, $response) {
    $authHeader = $request->getHeaders()->get('Authorization');
    if (!$authHeader || !preg_match('/^Bearer\s+(.*?)$/', $authHeader, $matches)) {
      return null;
    }

    $token = $matches[1];

    try {
      $payload = JWT::decode($token, new Key(Yii::$app->params['jwtSecretKey'], 'HS256'));
    } catch (\Exception $e) {
      throw new UnauthorizedHttpException('Invalid token: ' . $e->getMessage());
    }

    return $user->loginByAccessToken($token, get_class($this));
  }
}
