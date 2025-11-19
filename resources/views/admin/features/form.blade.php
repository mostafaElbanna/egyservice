


  <div class="box-body" style="text-align:right">

                                                         {{ csrf_field() }}
                      <div   id="table-car">
        <table style="overflow-x: scroll;" class="table table-bordered" style="direction: rtl">
      <thead>
      <tr>

      <th style="text-align:center">نوع الحقل</th>
        <th style="text-align:center">ملاحظه</th>
      <th style="text-align:center">أسم الخاصيه</th>
        </tr>
  </thead>
    <tbody>
                                                <tr>


  <td>
       {!!  Form::select('kind[]',kind() ,null ,['class' => ' select2 form-control ','placeholder' => 'نوع الحقل','required'=>'required' ])!!}

    </td>

  <td>    {!!  Form::text('hint[]', null ,['class' => 'form-control' ,'required'=>'required' ,'placeholder' => 'ملاحظه','id'=>'name'])!!}
</td>

      <td>  {!!  Form::text('name[]', null ,['class' => 'form-control' ,'required'=>'required' ,'placeholder' => ' أسم الخاصيه','id'=>'name'])!!}
</td>
                                                </tr>
                                              </tbody>
                                            </table>
                                            <p id="car0" style="color:orange"></p>
                                          </div>
                                              @if(!isset($Features))
    <button type="button" onclick="addMoreCar()" style="float:left; margin-right:5px" class="btn btn-success"> <i class="fa fa-plus"> </i></button>
    <button id="removeMore" type="button" onclick="removeMoreCar()" style="float:left" class="btn btn-danger"> <i class="fa fa-minus"> </i></button>

@endif

      </div>

      <script type="text/javascript">
       $(document).ready(function() {
       $(function () {
         $('#removeMore').hide();
       });
       });
       function addMoreCar(){
              var j = $('#table-car table').length;
              $('#table-car').append('<table  class="table table-bordered " style="direction: rtl"><thead><tr><th style="text-align:center">أسم الخاصيه</th><th style="text-align:center">ملاحظه</th><th style="text-align:center">نوع الحقل</th></tr></thead><tbody><tr><td>  <input type="text" class="form-control"  id="car_number'+j+'" placeholder="  أسم الخاصيه" name="name[]"></td>  <td>  <input type="text" class="form-control" id="stand'+j+'" placeholder=" ملاحظه" name="hint[]"></td>  <td>   {!!  Form::select('kind[]',kind() ,null ,['class' => ' select2 form-control ','placeholder' => 'نوع الحقل','required'=>'required' ])!!} </td></tr></tbody></table><p id="car'+j+'" style="color:orange"></p>');
              $('#removeMore').show();
            }

            function removeMoreCar(){
              $('#table-car table').last().remove();
              if ($('#table-car table').length < 2) {
                $('#removeMore').hide();
              }
            }
      </script>
