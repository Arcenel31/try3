@extends('layouts.app')
@section('content')
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">{{ __('Students Information') }}</h1>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

<!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">

                    <div class="alert alert-info">
                        This is the table for the students
                    </div>

                    <div class="card">
                        <div class="card-body p-0">

                            <table class="table">
                                <thead>
                                     <tr>
                                        <td><strong>  Name </strong></td>
                                        <td><strong> Email</strong></td>
                                    </tr>
                                </thead>

                                <tbody>

                                     <tr>
                                        <td>John Doe</td>
                                        <td>JohnDoe@sample.com</td>
                                    </tr>
                                    <tr>
                                        <td>Matthew Bartolomeo</td>
                                        <td>matthewbartolomeo@sample.com</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <button style="background-color: green ;width:200px ;color:white">Add Student Record</button>

                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
@endsection
