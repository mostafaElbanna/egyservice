<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Clients extends Model
{
  protected $table="user";
protected $fillable=[
'name','password','email','address','phone',

];

public function orders()
{
  # code...
    return $this->hasMany('App\Oreders');
}
public function Phones()
{
  # code...
    return $this->hasMany('App\Phones');
}
}
