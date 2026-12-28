@include('header')
    <main class="login-box">
      <div class="card card-outline card-primary">
        <div class="card-header">
          <a
            href="{{ url('/') }}"
            class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover"
          >
            <h4 class="mb-0"><b>Go To Login</b></h4>
          </a>
        </div>
        <div class="card-body login-card-body">

			@if($errors->any())
		        <div style="color: red;">
		            @foreach($errors->all() as $error)
		                <p>{{ $error }}</p>
		            @endforeach
		        </div>
		    @endif

		    @if(session('success'))
		        <p style="color: green;">
		            {{ session('success') }}
		        </p>
		    @endif

			<form action="{{ route('regi.store') }}" method="POST">
				@csrf

		        <div class="input-group mb-1">
	              <div class="form-floating">
	                <input id="regiName" type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="" />
	                <label for="regiName">Name</label>
	              </div>
	              <div class="input-group-text">
	                <span class="bi bi-person"></span>
	              </div>
	            </div>

		        <div class="input-group mb-1">
	              <div class="form-floating">
	                <input id="regiEmail" type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="" />
	                <label for="regiEmail">Email</label>
	              </div>
	              <div class="input-group-text">
	                <span class="bi bi-envelope"></span>
	              </div>
	            </div>

		        
		        <div class="input-group mb-1">
	              <div class="form-floating">
	                <input id="regiPassword" type="password" name="password" class="form-control" placeholder="" />
	                <label for="regiPassword">Password</label>
	              </div>
	              <div class="input-group-text">
	                <span class="bi bi-lock-fill"></span>
	              </div>
	            </div>

		        <div class="input-group mb-1">
	              <div class="form-floating">
	                <input id="regicPassword" type="password" name="password_confirmation" class="form-control" placeholder="" />
	                <label for="regicPassword">Confirm Password</label>
	              </div>
	              <div class="input-group-text">
	                <span class="bi bi-lock-fill"></span>
	              </div>
	            </div>

		        <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Register</button>
                </div>
              </div>
			</form>
		 </div>
        <!-- /.login-card-body -->
      </div>
    </main>
    <!-- /.login-box -->
@include('footer')