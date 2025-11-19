<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SecondService extends Model
{

       protected $table="second_service";
  protected $fillable=[
  'name','logo','id_main_service','cost','cost_notes','delivery_duration','service_guidelines',



  ];

  public function mainService()
  {
    return $this->belongsTo('App\MainService');
  }
  public function features()
  {
    return $this->hasMany('App\Features');
  }

  public function Oreder()
  {
    return $this->hasMany('App\Oreders');
  }
  public function feature_Services()
  {
    # code...
      return $this->hasMany('App\FeatureService','id_second_service');
  }
}
