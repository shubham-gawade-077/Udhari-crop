$(document).ready(function() {
    $('#staff-profile-form').validate({
        rules: {
            full_name: { required: true, minlength: 2 },
            username: { required: true, minlength: 3 },
            password: { required: true, minlength: 6 },
            password_confirmation: { required: true, minlength: 6, equalTo: '#password' },
            email: { required: true, email: true },
            phone: { required: true, minlength: 10 },
            designation: { required: true },
            company: { required: true, minlength: 2 },
            position: { required: true, minlength: 2 },
            city: { required: false },
            exp_description: { required: false },
            experience_from: { required: false },
            experience_to: { required: false },
            school: { required: true, minlength: 2 },
            degree: { required: true, minlength: 2 },
            field: { required: false },
            edu_from: { required: false },
            edu_to: { required: false }
        },
        messages: {
            full_name: { required: "Full name is required", minlength: "At least 2 characters" },
            username: { required: "Username is required", minlength: "At least 3 characters" },
            password: { required: "Password is required", minlength: "At least 6 characters" },
            password_confirmation: {
                required: "Confirm password",
                minlength: "At least 6 characters",
                equalTo: "Passwords do not match"
            },
            email: { required: "Email is required", email: "Invalid email" },
            phone: { required: "Phone is required", minlength: "Must be 10 digits" },
            designation: { required: "Designation is required" },
            company: { required: "Company is required", minlength: "At least 2 characters" },
            position: { required: "Position is required", minlength: "At least 2 characters" },
            city: { required: "City is required" },
            exp_description: { required: "Description is required" },
            experience_from: { required: "Start date is required" },
            experience_to: { required: "End date is required" },
            school: { required: "School is required", minlength: "At least 2 characters" },
            degree: { required: "Degree is required", minlength: "At least 2 characters" },
            field: { required: "Field is required" },
            edu_from: { required: "Start date is required" },
            edu_to: { required: "End date is required" }
        },
        errorElement: 'span',
        errorClass: 'text-danger',
        highlight: function(element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            form.submit(); // <-- critical fix
        }
    });
});
