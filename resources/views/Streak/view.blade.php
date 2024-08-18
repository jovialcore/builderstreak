@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">

            <div class="alert alert-secondary " id="alert">
                <h6 class="alert-heading mb-1" id="time-note">You are in time 🥳</h6>
                <p class="mb-0" id="timing">Time remaining: </p>
                <a class="btn btn-secondary btn-sm mt-3 disabled" id="tool-tipp" href="{{route('streak.generate-story')}}" style="color: white"
                  ">Generate Streak Story 🤌
                </a>
                <span style="vertical-align: bottom; cursor:pointer;" data-bs-toggle="tooltip" data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                title="<i class='bx bx-bell bx-xs' ></i> <span>Generates an animated story for your current streak. When your streak is complete, this button will be active </span>">❓ </span>
               
            </div>

            <div class="card mb-4">
                <h5 class="card-header">All time recorded stats for engagments for this Streak : {{$streak->name}}
                </h5>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Days</h6>

                            <h3 class="card-title text-nowrap mb-1">20</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Tweets </h6>

                            <h3 class="card-title text-nowrap mb-1">13</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Retweets </h6>

                            <h3 class="card-title text-nowrap mb-1">7</h3>

                        </div>
                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Comments</h6>

                            <h3 class="card-title text-nowrap mb-1">4</h3>

                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light"> Quotes </h6>

                            <h3 class="card-title text-nowrap mb-1">17</h3>
                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Impressions </h6>

                            <h3 class="card-title text-nowrap mb-1">2.0k</h3>
                        </div>

                        <div class="col-xl-3 col-4">
                            <h6 class="text-light">Follower counts</h6>

                            <h3 class="card-title text-nowrap mb-1">19</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Tweets -->
    <div class="card">
        <h5 class="card-header">Top Tweets for " {{$streak->name}}"</h5>
        <div class="table-responsive text-nowrap">
            <table class="table table-borderless">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Comments</th>
                        <th>Retweets</th>
                        <th>The tweet </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <i class="bx bxl-twitter bx-sm text-dark me-3"></i>
                            <span class="fw-medium"> I started programming ...</span>
                        </td>
                        <td>5</td>
                        <td>
                            12
                        </td>
                        <td><span class="badge bg-label-primary me-1">View on X</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <!--/ Borderless Table -->

    <!-- Display the countdown timer in an element -->

    <script>
        // Set the date we're counting down to

    
        var countDownDate = new Date("{{ $streak->end_date }}").getTime();


        // Update the count down every 1 second
        var x = setInterval(function() {

            // Get today's date and time
            var now = new Date().getTime();

            // Find the distance between now and the count down date
            var distance = countDownDate - now;

            // Time calculations for days, hours, minutes and seconds
            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Display the result in the element with id="demo"
            document.getElementById("timing").innerHTML = "Time remaining : " + days + "d " + hours + "h " +
                minutes + "m " + seconds + "s ";

            // If the count down is finished, write some text
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("timing").innerHTML = "Streak Duration Elapsed! 🙂";
                document.getElementById('time-note').remove();
                document.getElementById('alert').classList.remove('alert-success');
                document.getElementById('tool-tipp').classList.remove('disabled');
                
                document.getElementById('alert').classList.add('alert-danger');
            }
        }, 1000);
    </script>
@endsection
