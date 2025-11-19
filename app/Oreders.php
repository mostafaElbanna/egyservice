<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Oreders extends Model
{
  protected $table="orders";
protected $fillable=[
'user_id','id_second_service','day','month','year','name','email',
    'address','mobile1','mobile2','status','ssn'

];

public function clients()
{
  # code...
    return $this->belongsTo('App\Clients','user_id');
}
public function Secondservice()
{
  # code...
    return $this->belongsTo('App\SecondService','id_second_service');
}
public function ordersData()
{
  # code...
    return $this->hasMany('App\OrederData' ,'order_id');
}
}
