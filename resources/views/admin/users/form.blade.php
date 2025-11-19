


  <div class="box-body" style="text-align:right">

                                                         {{ csrf_field() }}


 <div class="item form-group {{ $errors->has('name') ? ' has-error' : '' }}">
           <label for="name"> <span class="required">*</span> أسم العضو
                     </label>
                     {!!  Form::text('name', null ,['class' => 'form-control' ,'required'=>'required' ,'data-validate-length-range'=>'3','data-validate-words'=>'1','id'=>'name'])!!}
                         @if ($errors->has('name'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('name') }}</strong>
                             </span>
                         @endif
                       </div>

        <div class="item form-group {{ $errors->has('email') ? ' has-error' : '' }}">
<label for="email"><span class="required">*</span> البريد الالكترونى
</label>

   {!!  Form::email('email', null ,['class' => 'form-control' ,'required'=>'required' ,'id'=>'email'])!!}
@if ($errors->has('email'))
    <span class="help-block">
        <strong>{{ $errors->first('email') }}</strong>
    </span>
@endif

</div>
  @if(isset($user))
 <div class="item form-group {{ $errors->has('password') ? ' has-error' : '' }}">
                       <label for="password"> <span class="required">*</span> الرقم السرى</label>

     <input id="password" type="password" name="password"  class="form-control" >
                         @if ($errors->has('password'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('password') }}</strong>
                             </span>
                         @endif

                     </div>
                     @endif
      @if(!isset($user))
<div class="item form-group">
<label for="email"> <span class="required">*</span> أعد كتابه البريد الالكترونى
</label>


{!!  Form::email('confirm_email', null ,['class' => 'form-control' , 'data-validate-linked'=>'email','required'=>'required' ,'id'=>'email2'])!!}
</div>


<div class="item form-group {{ $errors->has('password') ? ' has-error' : '' }}">
                       <label for="password"> <span class="required">*</span> الرقم السرى</label>

     <input id="password" type="password" name="password" data-validate-length="6,8" class="form-control" required="required">
                         @if ($errors->has('password'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('password') }}</strong>
                             </span>
                         @endif

                     </div>
  
                     <div class="item form-group {{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
                       <label for="password2" > <span class="required">*</span> اعد كتابه الرقم السرى</label>

                         <input id="password2" type="password" name="password2" data-validate-linked="password" class="form-control" required="required">
                         @if ($errors->has('password_confirmation'))
                             <span class="help-block">
                                 <strong>{{ $errors->first('password_confirmation') }}</strong>
                             </span>
                         @endif


                     </div>


                                                                 @endif


                     @if(!isset($showforuser))
             <div class=" item form-group {{ $errors->has('name') ? ' has-error' : '' }}">
               <label for="selector1" class=" control-label">نوع العضو</label>

               {!!  Form::select('admin', ['0' =>'Read','1' =>'Write','2' =>'Edit'], null ,['class' => ' select2 form-control select22','required'=>'required' ])!!}



           @if ($errors->has('admin'))
           <span class="help-block">
                              <strong>{{ $errors->first('admin') }}</strong>
                </span>
                                                                 @endif

                                                         </div>
                                                     @endif



</div>
