<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
 **/

namespace app\components;

use yii\rest\Controller;
use yii\web\Response;
use yii\web\BadRequestHttpException;

class ApiController extends Controller {
  public function init() {
    parent::init();

    // Force all responses to be JSON
    \Yii::$app->response->format = Response::FORMAT_JSON;
  }

  /**
   * Standardized success response
   * @param mixed $data
   * @param string $message
   * @param int $statusCode
   * @return array
   */
  protected function successResponse($data = null, $message = 'Request successful', $statusCode = 200) {
    \Yii::$app->response->statusCode = $statusCode;
    return [
      'success' => true,
      'message' => $message,
      'statusCode' => $statusCode,
      'data' => $data,
      'error' => null,
    ];
  }

  /**
   * Standardized error response
   * @param string $message
   * @param int $statusCode
   * @param array|null $errorDetails (optional extra error info)
   * @return array
   */
  protected function errorResponse($message = 'An error occurred', $statusCode = 400, $errorDetails = null) {
    \Yii::$app->response->statusCode = $statusCode;
    return [
      'success' => false,
      'message' => $message,
      'statusCode' => $statusCode,
      'data' => null,
      'error' => [
        'code' => $statusCode,
        'message' => $message,
        'details' => $errorDetails,
      ],
    ];
  }

  /**
   * Override to format all successful responses
   * @param mixed $data
   * @return array
   */
  // public function serializeData($data) {
  //   // Wrap your response into a standard format
  //   return [
  //     'success' => true,
  //     'data' => $data,
  //     'error' => null,
  //   ];
  // }

  /**
   * Override beforeAction to catch exceptions and format errors uniformly
   */
  public function beforeAction($action) {
    try {
      return parent::beforeAction($action);
    } catch (UnauthorizedHttpException $e) {
      \Yii::$app->response->statusCode = 401;
      \Yii::$app->response->format = Response::FORMAT_JSON;
      \Yii::$app->response->data = $this->errorResponse('Invalid credentials.', 401);
      return false;
    } catch (HttpException $e) {
      \Yii::$app->response->statusCode = $e->statusCode;
      \Yii::$app->response->format = Response::FORMAT_JSON;
      \Yii::$app->response->data = $this->errorResponse($e->getMessage(), $e->statusCode);
      return false;
    } catch (\Exception $e) {
      \Yii::$app->response->statusCode = 500;
      \Yii::$app->response->format = Response::FORMAT_JSON;
      \Yii::$app->response->data = $this->errorResponse('Internal Server Error', 500);
      return false;
    }
  }
}
