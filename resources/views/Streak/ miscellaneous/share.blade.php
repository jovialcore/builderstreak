<div class="d-inline-block float-end">

    <form action="{{ route('streak.toggle-sharable') }}" method="post" id="sharable-form">
        @csrf

        <input type="hidden" name="urlSlug" value="{{ request()->urlSlug }}">

        <div class="btn-group" id="hover-dropdown-demo">
            <button type="button" class="btn btn-secondary dropdown-toggle" data-bs-toggle="dropdown"
                data-trigger="hover">
                @if ($streak->sharable == 1)
                    <i class='me-2 bx bx-globe'></i> Public Streak
                @else
                    <i class='me-2 bx bx-lock'></i> Private Streak
                @endif
            </button>
            <ul class="dropdown-menu">
                @if ($streak->sharable == 1)
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="submitForm('make-private')">
                            <i class="me-2 bx bx-lock"></i> Make Private
                        </a>
                    </li>
                @else
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="submitForm('make-public')">
                            <i class="me-2 bx bx-globe"></i> Make Public
                        </a>
                    </li>
                @endif
            </ul>
        </div>

        <input type="hidden" name="action" id="streak-action" value="">
    </form>

    <script>
        function submitForm(action) {
            document.getElementById('streak-action').value = action;
            document.getElementById('sharable-form').submit();
        }
    </script>


</div>
