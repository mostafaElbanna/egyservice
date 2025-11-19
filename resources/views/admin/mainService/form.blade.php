


  <div class="box-body" style="text-align:right">

                                                         {{ csrf_field() }}


 <div class="item form-group {{ $errors->has('name') ? ' has-error' : '' }}">
           <label for="name"> <span class="required">*</span>أسم الخدمه
                     </label>
                     {!!  Form::text('name', null ,['class' => 'form-control' ,'required'=>'required' ,'id'=>'name'])!!}
                         @if ($errors->has('name'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('name') }}</strong>
                             </span>
                         @endif
                       </div>
                       <div class=" item form-group{{ $errors->has('logo') ? ' has-error' : '' }}">
              <label for="name" ><span class="required">*</span>اللوجو</label>
                 @if(isset($MainService))
              @if($MainService->logo !='')
<img src="{{Request::root().'/images/'.$MainService->logo}}" alt=""  width="100"/>
<div class="clearfix">
</div>
              @endif
                 @endif
{!!  Form::file('logo',null ,['class' => '  form-control ' ,'required' ])!!}

                  @if ($errors->has('logo'))
                      <span class="help-block">
                          <strong>{{ $errors->first('logo') }}</strong>
                      </span>
                  @endif

          </div>
      </div>
