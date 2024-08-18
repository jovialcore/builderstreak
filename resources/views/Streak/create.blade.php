@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-xxl">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <span style="vertical-align: bottom; cursor:pointer;" data-bs-toggle="tooltip" data-bs-offset="0,4"
                    data-bs-placement="top" data-bs-html="true">
                    <ul>
                        Hi👋, Please note the following:
                        <li>Select an Ideal title for your streak. <i>E.g Launch an app </i></li>
                        <li>We will use the #buildInPublic hashtag to monitor your streaks. <a href="www.google.com"> Learn
                                more.</a></li>
                    </ul>
                </span>
            </div>

            <div class="card mb-4">


                @if ($errors->any())
                    {!! implode('', $errors->all('<div class="alert alert-danger">:message</div>')) !!}
                @endif

                @if (session('msg'))
                    <div class="alert alert-warning  alert-dismissible fade show" role="alert">
                        {{ session('msg') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">Create a Streak</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('streak.store') }}" method="POST">

                        @csrf()
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Streak Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="basic-default-name"
                                    placeholder="Build a payment platform" name="name"
                                    value="{{ old('name') }}" />
                                <div class="form-text">Your Streak name should be as short as possible. <span
                                        class="text-danger">Max no of characters is 15 </span></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-company">Social Media to use</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="exampleFormControlSelect1"
                                    aria-label="Default select example" name="social_media_platform" value="{{ old('social_media_platform') }}" required>
                                    <option selected>Pick one...</option>
                                    <option value="twitter" selected>X (formerly Twitter )</option>
                                    <option value="linkedin" disabled style="font-style:italic">Linkedin *coming soon</option>
                                    <option value="facebook" disabled style="font-style:italic">Facebook *coming soon</option>
                                </select>
                                <div class="form-text">Select the social media app to use. <i>We feature only <span
                                            class="text-dark">X (fromerly twitter) </span>
                                        for now</i></div>

                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="html5-date-input" class="col-sm-2 col-form-label">Duration: start today, end when
                                ?</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <div class="col-md-12">
                                        <input class="form-control" type="date" id="html5-date-input" name="end_date"
                                            value="{{ old('end_date') }}" />
                                    </div>
                                </div>
                                <div class="form-text">Select the date you plan to end the streak from today. <span
                                        class="text-danger"><i> Min of 1
                                            week.</i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-message">Description</label>
                            <div class="col-sm-10">
                                <textarea id="basic-default-message" class="form-control"
                                    placeholder="(optional) I started this streak to keep track of my build in public progress..."
                                    aria-label="Hi, Do you have a moment to talk Joe?" aria-describedby="basic-icon-default-message2" name="description"
                                    value="{{ old('description') }}"></textarea>
                            </div>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-primary">Let's go 💪</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dateInput = document.getElementById("html5-date-input");
            const today = new Date();
            const minDate = new Date(today.setDate(today.getDate() + 7)).toISOString().split("T")[0];
            dateInput.setAttribute("min", minDate);
        });
    </script>
@endsection
