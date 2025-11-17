@extends('layout.layout')
@section('content')

  <main>
                    <div class="container-fluid px-4 main">
                        @include('alart.message')
                        <h1 class="mt-4">Card Page</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.page') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Card</li>
                        </ol>
                          <form action="{{ route('store.card') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-4">
                                    <div>
                                        <div> <h3>Main Image</h3></div>
                                          <img style="height: 30vh" src="{{ asset('img/player-1.png') }}" class="img-thumbnail m-2" id="bigimage" >
                                         <input  class="mt-3" type="file" name="card_image" oninput="bigimage.src=window.URL.createObjectURL(this.files[0])">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control">
                                    </div>
                                    <div>
                                        <label for="sub_title">Sub Title</label>
                                        <input type="text" name="sub_title" id="sub_title" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <input type="submit" class="btn btn-primary m-5">
                        </form>
                       
                </main>
@endsection