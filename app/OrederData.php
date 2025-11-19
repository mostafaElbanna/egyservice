<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class OrederData extends Model
{
  protected $table="order_data";
protected $fillable=[
'order_id',

];

public function Orders()
{
  # code...
    return $this->belongsTo('App\Oreders','order_id');
}

public function FeatureData()
{
  # code...
    return $this->hasMany('App\FeatureData','id_order_data');
}
}
