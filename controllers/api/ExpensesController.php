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
use app\components\CustomHttpBearerAuth;
use yii\web\UploadedFile;

class ExpensesController extends ApiController {
  public $modelClass = 'app\models\Expense'; // The model it will manage

  public function behaviors() {
    $behaviors = parent::behaviors();

    // unset($behaviors['authenticator']);

    // Add CORS filter first
    $behaviors['corsFilter'] = [
      'class' => \yii\filters\Cors::class,
      'cors' => [
        'Origin' => ['*'],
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

  public function actions() {
    $actions = parent::actions();

    // Customize the data provider preparation
    // $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

    return $actions;
  }

  public function actionIndex() {
    $dataProvider = new ActiveDataProvider([
      'query' => Expense::find(),
      'pagination' => ['pageSize' => 10],
      'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
    ]);

    $models = $dataProvider->getModels();
    $expensesArray = array_map(fn($model) => $model->toArray(), $models);

    return $this->successResponse([
      'data' => $expensesArray,
      'pagination' => [
        'totalCount' => $dataProvider->getTotalCount(),
        'pageCount' => $dataProvider->getPagination()->getPageCount(),
        'currentPage' => $dataProvider->getPagination()->getPage() + 1,
        'perPage' => $dataProvider->getPagination()->getPageSize(),
      ],
    ], 'Expenses retrieved successfully');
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

  public function actionUpdate($id) {
    $model = Expense::findOne($id);
    if (!$model) {
      return $this->errorResponse("Expense with ID $id not found.", 404);
    }

    $request = Yii::$app->request;

    // Load only fields present in the request
    $attributes = [];
    if ($title = $request->post('title', null)) {
      $attributes['title'] = $title;
    }
    if ($description = $request->post('description', null)) {
      $attributes['description'] = $description;
    }

    // Update attributes only if present in request
    if (!empty($attributes)) {
      $model->setAttributes($attributes);
    }

    // Handle optional file upload (if multipart/form-data used)
    $file = UploadedFile::getInstanceByName('receipt_file');
    if ($file) {
      // Validate file type (optional)
      if (!in_array($file->extension, ['jpg', 'jpeg', 'png', 'gif', 'pdf'])) {
        return $this->errorResponse('Invalid file type. Allowed: jpg, jpeg, png, gif, pdf', 422);
      }

      // Save file to desired location
      $fileName = 'receipt_' . time() . '.' . $file->extension;
      $filePath = Yii::getAlias('@webroot') . '/uploads/receipts/' . $model->receipt_file;
      if (!$file->saveAs($filePath)) {
        return $this->errorResponse('Failed to save uploaded file.', 500);
      }

      // Set new filename/path to model attribute
      $model->receipt_file = 'uploads/receipts/' . $fileName;
    }

    // Validate only the updated attributes + receipt_file if updated
    $validateAttributes = array_keys($attributes);
    if ($file) {
      $validateAttributes[] = 'receipt_file';
    }

    if (!$model->validate($validateAttributes)) {
      return $this->errorResponse($model->getFirstErrors(), 422);
    }

    if ($model->save(false)) { // false skips validation (already done)
      return $this->successResponse($model, 'Expense is updated successfully');
    } else {
      return $this->errorResponse('Failed to update expense.', 500);
    }
  }

  public function actionUpdateReceipt() {
    $request = Yii::$app->request;
    $exp_id = $request->post('expense_id');
    $file = \yii\web\UploadedFile::getInstanceByName('receipt_file');

    if (!$exp_id || !$file) {
      return $this->errorResponse('ID and receipt_file are required.', 422);
    }

    $model = Expense::findOne($exp_id);
    if (!$model) {
      return $this->errorResponse("Expense with ID $exp_id not found.", 404);
    }

    if (!empty($model->receipt_file)) { // Delete old file if exists
      $oldFilePath = Yii::getAlias('@webroot') . '/' . $model->receipt_file;
      if (file_exists($oldFilePath)) {
        @unlink($oldFilePath);
      }
    }

    if (!in_array($file->extension, ['jpg', 'jpeg', 'png'])) {
      return $this->errorResponse('Invalid file type is uploaded.', 422);
    }

    // Save new file
    $fileName = 'receipt_' . time() . '.' . $file->extension;
    $uploadPath = Yii::getAlias('@webroot') . '/uploads/receipts/' . $fileName;

    if (!$file->saveAs($uploadPath)) {
      return $this->errorResponse('Failed to save file.', 500);
    }

    $model->receipt_file = 'uploads/receipts/' . $fileName;

    if ($model->save(false)) {
      return $this->successResponse($model, 'Receipt is updated successfully.');
    } else {
      return $this->errorResponse('Failed to update expense receipt.', 500);
    }
  }

  public function actionDelete($id) {
    $model = Expense::findOne($id);

    if (!$model) {
      return $this->errorResponse("Expense with ID $id not found.", 404);
    }

    if (!empty($model->receipt_file)) { // Delete associated receipt file if it exists
      $filePath = Yii::getAlias('@webroot') . '/' . $model->receipt_file;
      if (file_exists($filePath)) {
        @unlink($filePath); // suppress warnings if file doesn't exist
      }
    }

    if ($model->delete()) {
      return $this->successResponse(null, "Expense is deleted successfully.");
    } else {
      return $this->errorResponse("Failed to delete expense.", 500);
    }
  }
}
