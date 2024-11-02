@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-xxl">
            <div class="alert alert-secondary  alert-dismissible fade show" role="alert">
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
                <div class="card-body ">
                    <form action="{{ route('streak.store') }}" method="POST" class="" id="streakForm">

                        @csrf()
                        <div class="row mb-3 ">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Streak Name</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="basic-default-name"
                                    placeholder="Build a payment platform" name="name" value="{{ old('name') }}" required/>
                                <div class="form-text text-secondary">Your Streak name should be as short as possible. <span
                                        class="text-danger">Max no of characters is 15 </span></div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-company">Social Media to use</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="exampleFormControlSelect1"
                                    aria-label="Default select example" name="social_media_platform"
                                    value="{{ old('social_media_platform') }}" required>
                                    <option selected>Pick one...</option>
                                    <option value="twitter" selected>X (formerly Twitter )</option>
                                    <option value="linkedin" disabled style="font-style:italic">Linkedin *coming soon
                                    </option>y
                                    <option value="facebook" disabled style="font-style:italic">Facebook *coming soon
                                    </option>
                                </select>
                                <div class="form-text text-secondary">Select the social media app to use. <i>We feature only
                                        <span class="text-dark">X (fromerly twitter) </span>
                                        for now</i></div>

                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="start-date" class="col-sm-2 col-form-label">Start date
                                ?</label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <div class="col-md-12">
                                        <input class="form-control" type="date" id="start-date" name="start_date"
                                            value="{{ old('start_date') }}" required/>
                                    </div>
                                </div>
                                <div class="form-text text-secondary">Let's get you started
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="end-date" class="col-sm-2 col-form-label">End date ? </label>
                            <div class="col-sm-10">
                                <div class="input-group input-group-merge">
                                    <div class="col-md-12">
                                        <input class="form-control" type="date" id="end-date" name="end_date"
                                            value="{{ old('end_date') }}" required/>
                                    </div>
                                </div>
                                <div class="form-text text-secondary">Select the date you plan to end the streak from today.
                                    <span class="text-danger"><i> Min of 1
                                            week.</i></span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-company">Hashtag to use</label>
                            <div class="col-sm-10">
                                <select class="form-select" id="exampleFormControlSelect1"
                                    aria-label="Default select example" name="hashtags" value="{{ old('hashtags') }}"
                                    required>
                                    <option selected>Pick one...</option>
                                    <option value="#buildInPublic" selected>#buildInPublic</option>
                                </select>
                                <div class="form-text text-secondary">Select the hashtag you want to monitor. <span
                                        class="text-warning"><i> We adding more hashtags soonest.</i></span></div>

                            </div>
                        </div>


                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-message">Description</label>
                            <div class="col-sm-10">
                                <textarea id="basic-default-message" class="form-control"
                                    placeholder="(optional) I started this streak to keep track of my build in public progress..."
                                    aria-label="Hi, Do you have a moment to talk Joe?" aria-describedby="basic-icon-default-message2"
                                    name="description" value="{{ old('description') }}"></textarea>
                            </div>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-sm-10">
                                <button type="submit" class="btn btn-secondary">Let's go ✌️</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('Streak.tweet.modal.create')


    @push('scripts')
        <script>
            dayjs.extend(window.dayjs_plugin_relativeTime)
            // Set minimum date to today
            const today = new Date();
            const formattedToday = today.toISOString().split('T')[0];
            document.getElementById('start-date').setAttribute('min', formattedToday);

            // Get end date input and disable it initially
            const endDateDiv = document.getElementById('end-date');
            endDateDiv.disabled = true;

            document.getElementById('start-date').addEventListener('change', function() {
                const startDate = new Date(this.value);
                const endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + 7);

                // Enable end date input and set its minimum and initial value
                endDateDiv.disabled = false;

                // Format dates for the input
                const formattedEndDate = endDate.toISOString().split('T')[0];

                // Set minimum date for end date input (7 days after start date)
                endDateDiv.setAttribute('min', formattedEndDate);

                // Set the default value to 7 days after
                endDateDiv.value = formattedEndDate;
            });

            // Add validation for end date selection
            endDateDiv.addEventListener('change', function() {
                const startDate = new Date(document.getElementById('start-date').value);
                const selectedEndDate = new Date(this.value);
                const minEndDate = new Date(startDate);
                minEndDate.setDate(startDate.getDate() + 7);

                // If selected date is less than 7 days from start date, reset to minimum allowed date
                if (selectedEndDate < minEndDate) {
                    alert('End date must be at least 7 days after the start date');
                    this.value = minEndDate.toISOString().split('T')[0];
                }
            });


            // I want to add a modal with little discription in boostrap 5 that should pop before the form is finally submiited 

            const form = document.getElementById('streakForm')

            const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));

            form.addEventListener('submit', function(e) {

                e.preventDefault()

                const startDate = dayjs(document.getElementById('start-date').value)
                const endDate = dayjs(document.getElementById('end-date').value)

                const formattedStartDate = startDate.format('MMMM D, YYYY')
                const formattedEndDate = endDate.format('MMMM D, YYYY')


                const durationInText = startDate.from(endDate, true)

                document.getElementById('m-streak-notice-start-date').textContent = formattedStartDate

                document.getElementById('m-streak-notice-end-date').textContent = formattedEndDate
                document.getElementById('m-streak-duration').textContent = durationInText

                modal.show()

            })

            document.getElementById('confirmSubmission').addEventListener('click', function() {

                modal.hide()
                form.submit()

            })
        </script>
    @endpush
@endsection
