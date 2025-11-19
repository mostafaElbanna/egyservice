<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Phones extends Model
{
  protected $table="phones";
protected $fillable=[
'name','user_id','phone',

];

    //
    public function users()
    {
      # code...
        return $this->belongsTo('App\Clients','user_id');
    }
}
