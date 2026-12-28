
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    {{-- Content Header --}}
    <div class="app-content-header">

        <div class="container-fluid">

            <div class="row">

                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Dashboard</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            Dashboard
                        </li>

                    </ol>
                </div>

            </div>

        </div>

    </div>


    {{-- Main Content --}}
    <div class="app-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-primary">

                        <div class="inner">
                            <h3>150</h3>
                            <p>New Orders</p>
                        </div>

                        <div class="icon">
    <i class="bi bi-cart-fill"></i>
</div>

                        <a href="#" class="small-box-footer">
                            More info
                            <i class="bi bi-link-45deg"></i>
                        </a>

                    </div>

                </div>


                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-success">

                        <div class="inner">
                            <h3>53%</h3>
                            <p>Bounce Rate</p>
                        </div>

                        <div class="icon">
                            <i class="bi bi-bar-chart"></i>
                        </div>

                        <a href="#" class="small-box-footer">
                            More info
                            <i class="bi bi-link-45deg"></i>
                        </a>

                    </div>

                </div>


                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-warning">

                        <div class="inner">
                            <h3>44</h3>
                            <p>User Registrations</p>
                        </div>

                        <div class="icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <a href="#" class="small-box-footer">
                            More info
                            <i class="bi bi-link-45deg"></i>
                        </a>

                    </div>

                </div>


                <div class="col-lg-3 col-6">

                    <div class="small-box text-bg-danger">

                        <div class="inner">
                            <h3>65</h3>
                            <p>Unique Visitors</p>
                        </div>

                        <div class="icon">
                            <i class="bi bi-pie-chart"></i>
                        </div>

                        <a href="#" class="small-box-footer">
                            More info
                            <i class="bi bi-link-45deg"></i>
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
