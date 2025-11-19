<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MainService extends Model
{
     protected $table="main_service";
protected $fillable=[
'name','logo',

];

public function secondService()
{
  return $this->hasMany('App\SecondService','id_main_service');
}
}
