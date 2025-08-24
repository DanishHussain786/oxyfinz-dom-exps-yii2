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

  public function rules() {
    return [
      [['title', 'description', 'receipt_file'], 'required'],
      [['title'], 'string', 'max' => 100],
      [['description'], 'string', 'max' => 200],
      [['receipt_file'], 'image'],
      [['due_date'], 'date', 'format' => 'php:Y-m-d'],

      //   return $rules = array(
      //   'update_id'     => [$mode == 'create' ? 'nullable' : 'required', 'exists:expenses,id'],
      //   'title'         => [$mode == 'create' ? 'required' : 'nullable', 'string', 'max:100'],
      //   'description'   => [$mode == 'create' ? 'required' : 'nullable', 'string', 'max:200'],
      //   'receipt_file'  => [$mode == 'create' ? 'required' : 'nullable', 'image', 'mimes:jpeg,png,jpg,svg', 'max:2048'],
      // );
    ];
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

  // public function extraFields() {
  //   return [
  //     'creator' => function ($model) {
  //       return $model->creator->username; // Example of relation
  //     },
  //   ];
  // }
}
