document.addEventListener('DOMContentLoaded', function() {
    // Handle reaction button clicks
    document.querySelectorAll('.reaction-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const activityId = this.dataset.activityId;
            const reactionType = this.dataset.reaction;
            const counter = this.querySelector('.reaction-count');
            
            // Toggle active state
            this.classList.toggle('active');
            
            // Update counter
            let count = parseInt(counter.textContent) || 0;
            count = this.classList.contains('active') ? count + 1 : Math.max(0, count - 1);
            counter.textContent = count > 0 ? count : '';
            
            // In a real app, you would make an AJAX call here to save the reaction
            // fetch(`/api/activities/${activityId}/react`, {
            //     method: 'POST',
            //     headers: {
            //         'Content-Type': 'application/json',
            //         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            //     },
            //     body: JSON.stringify({ reaction: reactionType })
            // });
        });
    });
});
