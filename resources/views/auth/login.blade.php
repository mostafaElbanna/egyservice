@extends('layouts.app')

@section('content')
<h1></h1>
<div class="w3layoutscontaineragileits">
	<h2>تسجيل الدخول</h2>
                    <form class="form-horizontal" method="POST" action="{{ route('login') }}">
                        {{ csrf_field() }}


                                <input id="email" type="email" class="form-control" placeholder="البريد الالكترونى" name="email" value="{{ old('email') }}" required autofocus>

                                @if ($errors->has('email'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif



                                <input id="password" type="password" class="form-control"  placeholder="الرقم السري" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif

                      <div class="aitssendbuttonw3ls">
				<input type="submit" value="تسجيل الدخول">

				<div class="clear"></div>
			</div>


                    </form>

</div>
@endsection
