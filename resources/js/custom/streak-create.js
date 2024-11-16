// Set minimum date to today
document.addEventListener('DOMContentLoaded', function () {
    const today = new Date();
    const formattedToday = today.toISOString().split('T')[0];
    document.getElementById('start-date').setAttribute('min', formattedToday);

    // Get end date input and disable it initially
    const endDateDiv = document.getElementById('end-date');
    endDateDiv.disabled = true;

    document.getElementById('start-date').addEventListener('change', function () {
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
    endDateDiv.addEventListener('change', function () {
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

    form.addEventListener('submit', function (e) {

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

    document.getElementById('confirmSubmission').addEventListener('click', function () {

        modal.hide()
        form.submit()

    })
})