<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FeatureService extends Model
{
  protected $table="feature_service";
protected $fillable=[
'id_feature','id_second_service'
];

public function secondServices()
{
return $this->belongsTo('App\SecondService','id_second_service');
}
public function Featuress()
{
return $this->belongsTo('App\Features','id_feature');
}
}
