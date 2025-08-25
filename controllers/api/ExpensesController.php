<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
 **/

namespace app\controllers\api;

use app\components\JwtAuth;
use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\data\ActiveDataProvider;
use app\models\Expense;
use app\components\ApiController;
use yii\web\UploadedFile;

class ExpensesController extends ApiController {
  public $modelClass = 'app\models\Expense'; // The model it will manage

  public function behaviors() {
    $behaviors = parent::behaviors();

    // Remove authentication filter for public APIs (optional)
    // unset($behaviors['authenticator']);

    // Add CORS support
    $behaviors['cors'] = [
      'class' => Cors::class,
      'cors' => [
        'Origin' => ['*'],
        'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],
        'Access-Control-Request-Headers' => ['*'],
        'Access-Control-Allow-Credentials' => null,
        'Access-Control-Max-Age' => 86400,
        'Access-Control-Expose-Headers' => [],
      ],
    ];

    // Content negotiator
    $behaviors['contentNegotiator'] = [
      'class' => ContentNegotiator::class,
      'formats' => [
        'application/json' => Response::FORMAT_JSON,
      ],
    ];

    // Add authentication filter (optional)
    // $behaviors['authenticator'] = [
    //   'class' => HttpBearerAuth::class,
    //   'except' => ['options', 'index', 'view'], // Public actions
    // ];

    $behaviors['authenticator'] = [
      'class' => JwtAuth::class,
      'except' => ['options', 'index', 'view'], // Allow unauthenticated access to GET
    ];

    return $behaviors;
  }

  public function actions() {
    $actions = parent::actions();

    // Customize the data provider preparation
    $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

    return $actions;
  }

  public function prepareDataProvider() {
    return new ActiveDataProvider([
      'query' => Expense::find(),
      'pagination' => [
        'pageSize' => 10,
      ],
      'sort' => [
        'defaultOrder' => [
          'created_at' => SORT_DESC,
        ]
      ],
    ]);
  }

  // Custom action example
  public function actionSearch($keyword) {
    return new ActiveDataProvider([
      'query' => Expense::find()
        ->where(['like', 'title', $keyword])
        ->orWhere(['like', 'description', $keyword]),
    ]);
  }

  public function actionIndex() {
    $expenses = Expense::find()->all();
    return $this->successResponse($expenses, 'Expenses retrieved successfully');
  }

  public function actionCreate() {
    $model = new Expense();

    $model->load(Yii::$app->request->post(), '');
    $model->receipt_file_upload = UploadedFile::getInstanceByName('receipt_file');

    if (!$model->receipt_file_upload) {
      return $this->errorResponse('Receipt file is required.', 422);
    }

    if (!$model->validate()) { // Validate model (title, description, file)
      return $this->errorResponse($model->getErrors(), 422);
    }

    $filePath = $model->uploadReceiptFile(); // Upload file
    if (!$filePath) {
      return $this->errorResponse('Failed to upload receipt file.', 500);
    }

    $model->receipt_file = $filePath; // Save file path in the model

    // Save record to DB
    if ($model->save(false)) {  // skip validation, already validated
      return $this->successResponse($model, 'Expense is created successfully.');
    }

    return $this->errorResponse('Failed to save expense.', 500);
  }

  // Override action to customize response
  // public function actionCreate() {
  //   $model = new Expense();
  //   $model->load(\Yii::$app->request->post(), '');

  //   if ($model->save()) {
  //     \Yii::$app->response->setStatusCode(201);
  //     return $model;
  //   } else {
  //     \Yii::$app->response->setStatusCode(422);
  //     return $model->errors;
  //   }
  // }

  // public function actionCreate() {
  //   $model = new Expense();
  //   $model->load(\Yii::$app->request->post(), '');
  //   if ($model->save()) {
  //     \Yii::$app->response->setStatusCode(201);
  //     return $model;  // success response format applied
  //   } else {
  //     // validation failed
  //     \Yii::$app->response->statusCode = 422;
  //     return [
  //       'success' => false,
  //       'data' => null,
  //       'error' => $model->errors,
  //     ];
  //   }
  // }
}
