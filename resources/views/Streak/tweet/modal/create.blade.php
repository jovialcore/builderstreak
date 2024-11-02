<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmationModalLabel">Confirm Your Streak Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Hi there! Before you submit your streak, please note the following:</p>
                <ul>
                    <li>Select an Ideal title for your streak. E.g. "Launch an app"</li>
                    <li>We will use the #buildInPublic hashtag to monitor your streaks. <a href="www.google.com">Learn
                            more.</a></li>
                </ul>
                <p>Are you ready to start your streak? 🚀</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-secondary" id="confirmSubmission">Submit ✌️</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>

    const form = document.getElementById('streakForm')


    const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));


    form.addEventListener('submit', function(e) {
        e.preventDefault()
        modal.show()
    })

    document.getElementById('confirmSubmission').addEventListener('click', function() {

        modal.hide()
        form.submit()

    })
</script>

@endpush