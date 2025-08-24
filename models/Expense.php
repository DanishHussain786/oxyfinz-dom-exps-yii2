<?php

namespace app\models;

use yii\db\ActiveRecord;

class Expense extends ActiveRecord {
  public static function tableName() {
    return 'expenses'; // or your custom table
  }

  // You can customize fields exposed by the API:
  public function fields() {
    return ['id', 'title', 'description', 'receipt_url'];
  }
}
