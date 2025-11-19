<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FeatureData extends Model
{
  protected $table="feature_data";
protected $fillable=[
'data','id_feature','id_order_data'

];

public function OrdersData()
{
  # code...
    return $this->belongsTo('App\OrederData','id_order_data');
}
public function Features()
{
  # code...
    return $this->belongsTo('App\Features','id_feature');
}
/*public function FeatureData()
{
  # code...
    return $this->hasMany('App\FeatureData');
}*/

}
