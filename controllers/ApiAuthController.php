<?php

namespace app\controllers;

use yii\rest\ActiveController;

class ApiUserController extends ActiveController {
  public $modelClass = 'app\models\User'; // The model it will manage
}
