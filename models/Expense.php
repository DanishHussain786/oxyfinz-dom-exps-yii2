<?php

/**
 *  @author  DANISH HUSSAIN <danishhussain9525@hotmail.com>
 *  @link    Author Github: https://github.com/DanishHussain786
 *  @link    Author Website: https://danish-hussain.vercel.app/
 *  @link    Author LinkedIn: https://pk.linkedin.com/in/danish-hussain-285345123
 *  @since   2024-04-01
 **/

namespace app\models;

use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

class Expense extends ActiveRecord {
  public static function tableName() {
    return '{{%expenses}}'; // or your custom table
  }

  public function behaviors() {
    return [
      [
        'class' => TimestampBehavior::class,
        'createdAtAttribute' => 'created_at',
        'updatedAtAttribute' => 'updated_at',
        'value' => new Expression('NOW()'),
      ],
    ];
  }

  // You can customize fields exposed by the API:
  public function fields() {
    return [
      'id',
      'title',
      'description',
      'receipt_file',
      'created_at',
      'updated_at',
    ];
  }

  /**
   * @var UploadedFile
   */
  public $receipt_file_upload;

  public function rules() {
    return [
      [['title', 'description'], 'required'],
      [['title'], 'string', 'max' => 100],
      [['description'], 'string', 'max' => 200],
      [['receipt_file_upload'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg'],
    ];
  }

  public function attributeLabels() {
    return [
      'receipt_file_upload' => 'Receipt File',
    ];
  }

  /**
   * Upload the file and save it to public directory
   * @return bool|string File path or false on failure
   */
  public function uploadReceiptFile() {
    if ($this->validate(['receipt_file_upload'])) {
      $dir = \Yii::getAlias('@webroot/uploads/receipts/');
      if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
      }

      $fileName = uniqid('receipt_') . '.' . $this->receipt_file_upload->extension;
      $filePath = $dir . $fileName;
      if ($this->receipt_file_upload->saveAs($filePath)) {
        // Save relative path for DB (adjust as needed)
        return 'uploads/receipts/' . $fileName;
      }
    }
    return false;
  }
}
