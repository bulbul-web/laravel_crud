@include('header')
    <main class="login-box">
      <div class="card card-outline card-primary">
        <div class="card-header">
          <a
            href="https://playvanaa.com/"
            class="link-dark text-center link-offset-2 link-opacity-100 link-opacity-50-hover"
            target="_blank"
          >
            <h1 class="mb-0"><b>Playvanaa</b></h1>
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Sign in to start your session</p>

          @if(session('error'))
              <p style="color: red;">
                  {{ session('error') }}
              </p>
          @endif

          <form action="{{ route('user.login') }}" method="post">
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="loginEmail" type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="" />
                <label for="loginEmail">Email</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
            </div>
            <div class="input-group mb-1">
              <div class="form-floating">
                <input id="loginPassword" type="password" name="password" class="form-control" placeholder="" />
                <label for="loginPassword">Password</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8 d-inline-flex align-items-center">
                
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-primary">Sign In</button>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>
        </div>
        <!-- /.login-card-body -->
      </div>
    </main>
    <!-- /.login-box -->
@include('footer')