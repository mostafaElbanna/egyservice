


  <div class="box-body" style="text-align:right">

                                                         {{ csrf_field() }}


 <div class="item form-group {{ $errors->has('name') ? ' has-error' : '' }}">
           <label for="name"> <span class="required">*</span> أسم الخدمه الفرعيه
                     </label>
                     {!!  Form::text('name', null ,['class' => 'form-control' ,'required'=>'required' ,'id'=>'name'])!!}
                         @if ($errors->has('name'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('name') }}</strong>
                             </span>
                         @endif
                       </div>
                       <div class="item form-group{{ $errors->has('logo') ? ' has-error' : '' }}">
              <label for="name" ><span class="required">*</span>اللوجو</label>
                 @if(isset($SecondService))
              @if($SecondService->logo !='')
<img src="{{Request::root().'/images/'.$SecondService->logo}}"  style="float: left; display: block;"alt=""  width="100"/>
<div class="clearfix">
</div>
              @endif
                 @endif
{!!  Form::file('logo',null ,['class' => '  form-control ' ,'required'=>'required' ])!!}

                  @if ($errors->has('logo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('logo') }}</strong>
                      </span>
                  @endif

          </div>

          <div class="item form-group {{ $errors->has('delivery_duration') ? ' has-error' : '' }}">
                    <label for="delivery_duration"> <span class="required">*</span> مده التسليم
                              </label>
                              {!!  Form::text('delivery_duration', null ,['class' => 'form-control' ,'required'=>'required' ,'id'=>'delivery_duration'])!!}
                                  @if ($errors->has('delivery_duration'))
                                      <span class="help-block">
                                          <strong>{{ $errors->first('delivery_duration') }}</strong>
                                      </span>
                                  @endif
                                </div>

                                <div class="item form-group {{ $errors->has('cost') ? ' has-error' : '' }}">
                                          <label for="cost"> <span class="required">*</span>التكلفه
                                                    </label>
                                                    {!!  Form::text('cost', null ,['class' => 'form-control' ,'required'=>'required' ,'id'=>'cost'])!!}
                                                        @if ($errors->has('cost'))
                                                            <span class="help-block">
                                                                <strong>{{ $errors->first('cost') }}</strong>
                                                            </span>
                                                        @endif
                                                      </div>
            <div class="item form-group {{ $errors->has('cost_notes') ? ' has-error' : '' }}">
             <label for="cost_notes" >  <span class="required">*</span >  ملاحظات على التكلفه</label>

        {!!  Form::textarea('cost_notes', null ,['class' => 'form-control' ,'required'=>'required','rows' => '4'] )!!}


                 @if ($errors->has('cost_notes'))
                     <span class="help-block">
                         <strong>{{ $errors->first('cost_notes') }}</strong>
                     </span>
                 @endif
                 <br>

         </div>
         <div class="item form-group {{ $errors->has('service_guidelines') ? ' has-error' : '' }}">
          <label for="service_guidelines" >  <span class="required">*</span > أرشادات الخدمة</label>

     {!!  Form::textarea('service_guidelines', null ,['class' => 'form-control' ,'required'=>'required','rows' => '6'] )!!}


              @if ($errors->has('service_guidelines'))
                  <span class="help-block">
                      <strong>{{ $errors->first('service_guidelines') }}</strong>
                  </span>
              @endif
              <br>

      </div>
      </div>
