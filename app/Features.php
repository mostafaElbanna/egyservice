<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Features extends Model
{
  protected $table="features";
protected $fillable=[
'name','hint','id_second_service','kind'

];

/*public function second_Service()
{
return $this->belongsTo('App\SecondService','id_second_service');
}*/
public function featuresServices()
{
  # code...
    return $this->hasMany('App\FeatureService','id_feature');
}
public function featuresSpinnerData()
{
  # code...
    return $this->hasMany('App\FeaturesSpinnerData');
}
public function FeatureData()
{
  # code...
    return $this->hasMany('App\FeatureData');
}

}
