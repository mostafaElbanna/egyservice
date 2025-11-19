


  <div class="box-body" style="text-align:right">

                                                         {{ csrf_field() }}

                      <div id="table-feature">
        <table style="overflow-x: scroll;" class="table table-bordered" style="direction: rtl">
      <thead>
      <tr>
      <th style="text-align:center">نص المحتوى</th>
        </tr>
  </thead>
    <tbody>
                                                <tr>




      <td>  {!!  Form::text('name[]', null ,['class' => 'form-control' ,'required'=>'required','placeholder' => 'نص المحتوى' ])!!}
</td>
                                                </tr>
                                              </tbody>
                                            </table>

                                          </div>
                                              @if(!isset($FeaturesSpinnerData))
    <button type="button" onclick="addMoreFeature()" style="float:left; margin-right:5px" class="btn btn-success"> <i class="fa fa-plus"> </i></button>
    <button id="removeMorefeature" type="button" onclick="removeMorefeatureCar()" style="float:left" class="btn btn-danger"> <i class="fa fa-minus"> </i></button>

@endif

      </div>
