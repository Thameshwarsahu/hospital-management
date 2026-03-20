@extends('users.admin.layouts.master')

@section('content')

<div class="kt-content kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor" id="kt_content">

    <!-- Subheader -->
    <div class="kt-subheader kt-grid__item" id="kt_subheader">
        <div class="kt-container kt-container--fluid">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">Dashboard</h3>
                <span class="kt-subheader__separator kt-subheader__separator--v"></span>
                <span class="kt-subheader__desc">Admin Panel Overview</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="kt-container kt-container--fluid kt-grid__item kt-grid__item--fluid">

        <!-- Stats Cards -->
        <div class="row">

            <div class="col-md-4">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body text-center">
                        <h4>Total Users</h4>
                        <h2>{{ $totalUsers ?? 0 }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body text-center">
                        <h4>Total Doctors</h4>
                        <h2>{{ $totalDoctors ?? 0 }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="kt-portlet kt-portlet--height-fluid">
                    <div class="kt-portlet__body text-center">
                        <h4>Total Appointments</h4>
                        <h2>{{ $totalAppointments ?? 0 }}</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Table -->
        <div class="kt-portlet mt-4">
            <div class="kt-portlet__head">
                <h3 class="kt-portlet__head-title">Latest Users</h3>
            </div>

            <div class="kt-portlet__body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users ?? [] as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No Data Found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>

@endsection