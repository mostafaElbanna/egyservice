{{ csrf_field() }}


        <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
         <label for="inputPassword" class="col-sm-2 control-label">Password</label>

<div class="col-sm-8">
                <input id="password" type="password" class="form-control1" name="password">

                @if ($errors->has('password'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password') }}</strong>
                    </span>
                @endif
              </div>

        </div>

        <div class="form-group{{ $errors->has('password_confirmation') ? ' has-error' : '' }}">
           <label for="inputPassword" class="col-sm-2 control-label"> Confirm Password</label>
<div class="col-sm-8">

                <input id="password-confirm" type="password" class="form-control1" name="password_confirmation">

                @if ($errors->has('password_confirmation'))
                    <span class="help-block">
                        <strong>{{ $errors->first('password_confirmation') }}</strong>
                    </span>
                @endif

        </div>
      </div>
