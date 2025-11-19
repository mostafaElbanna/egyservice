<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FeaturesSpinnerData extends Model
{
  protected $table="features_spinner_data";
protected $fillable=[
'name','id_feature','id_feature_spinner_data',

];

public function features()
{
return $this->belongsTo('App\Features','id_feature');
}
}
